<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\StoreAdminUserRequest;
use App\Http\Requests\UpdateAdminUserRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with('department')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.users.create', [
            'departments' => $departments,
            'roles' => Role::cases(),
        ]);
    }

    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = new User(Arr::only($data, [
            'name',
            'email',
            'password',
            'role',
        ]));

        $user->department()->associate(
            Department::findOrFail($data['department_id'])
        );
        $user->is_active = true;
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم إنشاء المستخدم.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $departments = Department::query()
            ->where(function ($query) use ($user): void {
                $query->where('is_active', true)
                    ->orWhereKey($user->department_id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.users.edit', [
            'user' => $user,
            'departments' => $departments,
            'roles' => Role::cases(),
        ]);
    }

    public function update(
        UpdateAdminUserRequest $request,
        User $user
    ): RedirectResponse {
        $data = $request->validated();

        if (
            $user->is_active
            && $user->role === Role::Admin
            && ($data['role'] !== Role::Admin->value || ! $data['is_active'])
        ) {
            $anotherActiveAdminExists = User::query()
                ->where('role', Role::Admin->value)
                ->where('is_active', true)
                ->whereKeyNot($user->getKey())
                ->exists();

            if (! $anotherActiveAdminExists) {
                throw ValidationException::withMessages([
                    'is_active' => 'لازم يفضل فيه أدمن نشط واحد على الأقل.',
                ]);
            }
        }

        $wasActive = $user->is_active;

        $userData = Arr::only($data, [
            'name',
            'email',
            'password',
            'role',
            'is_active',
        ]);

        if (empty($userData['password'])) {
            unset($userData['password']);
        }

        $user->fill($userData);
        $user->department()->associate(
            Department::findOrFail($data['department_id'])
        );
        $user->save();

        if ($wasActive && ! $user->is_active) {
            $user->tokens()->delete();
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم تحديث المستخدم.');
    }
}
