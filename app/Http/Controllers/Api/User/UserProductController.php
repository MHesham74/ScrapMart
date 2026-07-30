<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Product\CreateProductRequest;
use App\Http\Requests\Dashboard\Product\UpdateProductRequest;
use App\Models\Product\Image;
use App\Models\Product\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserProductController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category', 'images')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return $this->successResponse($products, "Prodcuts retrieved successfully");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['user_id'] = Auth::id();

        $product = Product::create($validatedData);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path  = $image->store('products', 'public');
                $imageModel = new Image;
                $imageModel->image_path = $path;
                $imageModel->product_id = $product->id;
                $imageModel->save();
            }
        }
        return $this->successResponse($product->load('images'), 'Product created successfully and is pending approval.', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {

        if ($product->user_id != Auth::id()) {
            return $this->errorResponse('Unauthorized access.', null, 403);
        }
        $product->load(['images', 'category']);
        return $this->successResponse($product, 'Product details retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product) // Route Model Binding
    {
        if ($product->user_id != Auth::id()) {
            return $this->errorResponse('Unauthorized access', null, 403);
        }

        if ($product->status !== 'pending') {
            return $this->errorResponse('Cannot update. Product is ' . $product->status, null, 403);
        }

        $validatedData = $request->validated();

        $product->update($validatedData);

        if ($request->hasFile('images')) {
            foreach ($product->images as $oldImage) {
                Storage::disk('public')->delete($oldImage->image_path);
                $oldImage->delete();
            }

            foreach ($request->file('images') as $image) {
                $path  = $image->store('products', 'public');
                $imageModel = new Image;
                $imageModel->image_path = $path;
                $imageModel->product_id = $product->id;
                $imageModel->save();
            }
        }
        return $this->successResponse($product->load('images'), 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->user_id != Auth::id()) {
            return $this->errorResponse('Unauthorized access.', null, 403);
        }
        if ($product->status != 'pending') {
            return $this->errorResponse('Cannot delete. Product is' . $product->status, null, 403);
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return $this->successResponse(null, 'Product deleted successfully.');
    }
}
