<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('apps')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'icon'        => 'nullable|string|max:10',
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = true;

        Category::create($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', "«{$data['name']}» kategoriyasi qo'shildi.");
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'icon'        => 'nullable|string|max:10',
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer',
        ]);

        $category->update($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Kategoriya yangilandi.');
    }

    public function destroy(Category $category)
    {
        if ($category->apps()->count() > 0) {
            return back()->with('error', 'Bu kategoriyada dasturlar mavjud. Avval ularni boshqa kategoriyaga ko\'chiring.');
        }

        $category->delete();
        return back()->with('success', 'Kategoriya o\'chirildi.');
    }

    public function toggle(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        return back()->with('success', 'Holat o\'zgartirildi.');
    }
}
