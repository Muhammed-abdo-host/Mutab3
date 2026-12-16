<?php

namespace App\Http\Controllers;

use App\Enums\Priority;
use App\Enums\Role;
use App\Enums\Status;
use App\Http\Requests\AssignTicketRequest;
use App\Http\Requests\ChangeTicketPriorityRequest;
use App\Http\Requests\ChangeTicketStatusRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Category;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketAssignmentService;
use App\Services\TicketStatusService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Enum as EnumRule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Ticket::class);

        $filters = $request->validate([
            'status' => ['nullable', new EnumRule(Status::class)],
            'priority' => ['nullable', new EnumRule(Priority::class)],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        $query = Ticket::query()
            ->with(['requester', 'assignee', 'category', 'department']);

        match ($user->role) {
            Role::Employee => $query->where('requester_id', $user->id),
            Role::Technician => $query->where('assignee_id', $user->id),
            Role::TeamLead => $user->department_id
                ? $query->where('department_id', $user->department_id)
                : $query->whereRaw('1 = 0'),
            Role::Admin => $query,
            Role::Management => $query->whereRaw('1 = 0'),
        };

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function (Builder $query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tickets = $query
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $this->authorize('create', Ticket::class);

        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('department', fn (Builder $query) => $query->where('is_active', true))
            ->with('department')
            ->orderBy('name')
            ->get();

        return view('tickets.create', [
            'categories' => $categories,
            'priorities' => Priority::cases(),
            'selectedCategoryId' => request()->integer('category_id') ?: null,
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $category = Category::with('department')->findOrFail($data['category_id']);
        $department = $this->resolveDepartment($category);
        $storedPaths = [];

        try {
            $ticket = DB::transaction(function () use (
                $request,
                $data,
                $department,
                &$storedPaths
            ): Ticket {
                $ticket = new Ticket(Arr::only($data, [
                    'title',
                    'description',
                    'priority',
                    'category_id',
                ]));

                $ticket->requester()->associate($request->user());
                $ticket->department()->associate($department);
                $ticket->status = Status::Open;
                $ticket->save();

                $this->storeTicketAttachments(
                    $ticket,
                    $request->file('attachments', []),
                    $storedPaths
                );

                return $ticket;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);
            throw $exception;
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'تم إنشاء التذكرة.');
    }

    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'requester',
            'assignee',
            'category',
            'department',
            'comments.user',
            'attachments',
        ]);

        $technicians = collect();

        if (request()->user()->can('assign', $ticket)) {
            $technicians = User::query()
                ->where('is_active', true)
                ->where('role', Role::Technician->value)
                ->where('department_id', $ticket->department_id)
                ->orderBy('name')
                ->get();
        }

        return view('tickets.show', compact('ticket', 'technicians'));
    }

    public function edit(Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('department', fn (Builder $query) => $query->where('is_active', true))
            ->with('department')
            ->orderBy('name')
            ->get();

        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validated();

        if (isset($data['category_id'])) {
            $category = Category::with('department')->findOrFail($data['category_id']);
            $ticket->department()->associate($this->resolveDepartment($category));
        }

        $ticket->fill(Arr::only($data, [
            'title',
            'description',
            'category_id',
        ]));

        $ticket->save();

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'تم تحديث التذكرة.');
    }

    public function assign(
        AssignTicketRequest $request,
        Ticket $ticket,
        TicketAssignmentService $assignmentService
    ): RedirectResponse {
        $technician = User::query()
            ->findOrFail($request->validated('assignee_id'));

        $assignmentService->assign($ticket, $technician);

        return back()->with('success', 'تم تعيين الفني.');
    }

    public function updateStatus(
        ChangeTicketStatusRequest $request,
        Ticket $ticket,
        TicketStatusService $statusService
    ): RedirectResponse {
        $targetStatus = Status::from($request->validated('status'));

        $statusService->transition(
            $ticket,
            $targetStatus,
            $request->validated('closing_note')
        );

        return back()->with('success', 'تم تحديث حالة التذكرة.');
    }

    public function updatePriority(
        ChangeTicketPriorityRequest $request,
        Ticket $ticket
    ): RedirectResponse {
        $ticket->priority = Priority::from($request->validated('priority'));
        $ticket->save();

        return back()->with('success', 'تم تحديث أولوية التذكرة.');
    }

    private function resolveDepartment(Category $category): Department
    {
        $categoryDepartment = $category->department;

        if ($categoryDepartment?->is_active) {
            return $categoryDepartment;
        }

        $generalDepartment = Department::query()
            ->where('is_general', true)
            ->where('is_active', true)
            ->first();

        if (! $generalDepartment) {
            throw ValidationException::withMessages([
                'category_id' => 'القسم العام غير متاح حاليًا.',
            ]);
        }

        return $generalDepartment;
    }

    private function storeTicketAttachments(
        Ticket $ticket,
        array $files,
        array &$storedPaths
    ): void {
        foreach ($files as $file) {
            $path = Storage::disk('local')->putFile('ticket-attachments', $file);

            if (! $path) {
                throw new RuntimeException('تعذر حفظ المرفق.');
            }

            $storedPaths[] = $path;

            $ticket->attachments()->create([
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }
    }
}
