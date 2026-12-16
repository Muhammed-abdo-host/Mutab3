<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Category::class);
        $this->authorize('viewAny', Department::class);

        $categories = Category::query()
            ->with('department')
            ->orderBy('name')
            ->get();

        $departments = Department::query()
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories', 'departments'));
    }

    public function create(): View
    {
        $this->authorize('create', Category::class);

        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.categories.create', compact('departments'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create([
            ...$request->validated(),
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم إنشاء التصنيف.');
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        $departments = Department::query()
            ->where(function ($query) use ($category) {
                $query->where('is_active', true)
                    ->orWhereKey($category->department_id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.categories.edit', compact('category', 'departments'));
    }

    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): RedirectResponse {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم تحديث التصنيف.');
    }
}
