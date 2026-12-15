<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminDepartmentController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Department::class);

        $departments = Department::query()
            ->withCount(['users', 'categories'])
            ->orderBy('name')
            ->paginate(15);

        return view('admin.departments.index', compact('departments'));
    }

    public function create(): View
    {
        $this->authorize('create', Department::class);

        return view('admin.departments.create');
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        Department::create([
            'name' => $request->validated('name'),
            'is_active' => true,
            'is_general' => false,
        ]);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'تم إنشاء القسم.');
    }

    public function edit(Department $department): View
    {
        $this->authorize('update', $department);

        return view('admin.departments.edit', compact('department'));
    }

    public function update(
        UpdateDepartmentRequest $request,
        Department $department
    ): RedirectResponse {
        $data = $request->validated();

        if ($department->is_general && ! $data['is_active']) {
            throw ValidationException::withMessages([
                'is_active' => 'لا يمكن تعطيل القسم العام.',
            ]);
        }

        $department->update([
            'name' => $data['name'],
            'is_active' => (bool) $data['is_active'],
        ]);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'تم تحديث القسم.');
    }
}
