<?php

namespace App\Http\Controllers\Api\Category;

use App\Http\Controllers\Controller;
use App\Models\Product\Category;
use App\Traits\ApiResponse;

use App\Http\Requests\Dashboard\Category\CreateCategoryRequest;
use App\Http\Requests\Dashboard\Category\UpdateCategoryRequest;

class CategoryController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return $this->successResponse($categories, "All categories Retrieved Successfully");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCategoryRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->guard('admin-api')->id();
        $category = Category::create($data);

        return $this->successResponse($category, 'Category Created Successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        return $this->successResponse($category, "Category Retrieved Successfully", 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validated();

        $category->update($data);
        return $this->successResponse($category, "Category Updated Successfully", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return $this->successResponse(null, "Category deleted successfully");
    }

    public function forceDelete(string $id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->forceDelete();

        return $this->successResponse(null, "Category has been permanently deleted");
    }

    public function restore(string $id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();

        return $this->successResponse(null, 'Category has been restored successfully');
    }

    public function trashed()
    {
        $trashedCategories = Category::onlyTrashed()->get();
        return $this->successResponse($trashedCategories, 'Trashed Categories retrieved successfully');
    }
}
