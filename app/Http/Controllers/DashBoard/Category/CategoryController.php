<?php

namespace App\Http\Controllers\DashBoard\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Category\CreateCategoryRequest;
use App\Http\Requests\Dashboard\Category\UpdateCategoryRequest;
use App\Models\Product\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with('admin')->get();

        $trashedCategories = Category::onlyTrashed()->with('admin')->get();
        return view('dashboard.category.index', ['data' => $categories, 'trashedData' => $trashedCategories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.category.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCategoryRequest $request)
    {
        $category = new Category;
        $category->name = $request->name;
        $category->coin_factor = $request->coin_factor;
        $category->created_by = auth()->guard('admin')->id();
        $category->save();
        return redirect()->route('category.index')->with(['success' => 'categrory created successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::FindOrFail($id);
        return view('dashboard.category.edit', ['data' => $category]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::FindOrFail($id);
        $category->name = $request->name;
        $category->coin_factor = $request->coin_factor;
        $category->save();

        return redirect()->route('category.index')->with(['success' => 'category updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::FindOrFail($id);
        $category->delete();

        return redirect()->route('category.index')->with(['success' => 'category deleted successfully']);
    }
    /**
     * Remove the specified resource permanently from storage.
     */
    public function forceDelete(string $id)
    {
        $category = Category::withTrashed()->findOrFail($id);

        $category->forceDelete();

        return redirect()->route('category.index')->with(['success' => 'Category permanently deleted successfully']);
    }
    public function restore(string $id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('category.index')->with(['success' => 'Category restored successfully']);
    }
}
