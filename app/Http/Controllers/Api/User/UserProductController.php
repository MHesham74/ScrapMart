<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Product\CreateProductRequest;
use App\Http\Requests\Dashboard\Product\UpdateProductRequest;
use App\Models\Product\Image;
use App\Models\Product\Product;
use App\Models\Product\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ProductResource;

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

        return $this->successResponse(ProductResource::collection($products), "Prodcuts retrieved successfully");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['user_id'] = Auth::id();

        $category = Category::findOrFail($validatedData['category_id']);
        $validatedData['unlock_cost'] = $validatedData['quantity'] * $category->coin_factor;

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

        $categoryId = $validatedData['category_id'] ?? $product->category_id;
        $quantity = $validatedData['quantity'] ?? $product->quantity;

        $category = Category::findOrFail($categoryId);
        $validatedData['unlock_cost'] = $quantity * $category->coin_factor;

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

    public function unlock(Product $product)
    {
        $user = Auth::user();

        if ($user->id == $product->user_id) {
            return $this->errorResponse('You can not unlock your own product');
        }

        if ($user->unlockedProducts()->where('product_id', $product->id)->exists()) {
            return $this->errorResponse('You have unlocked this product before');
        }

        if ($user->coins < $product->unlock_cost) {
            return $this->errorResponse('Insufficient coins. Please recharge your wallet.', null, 402);
        }

        try {
            DB::transaction(function () use ($user, $product) {
                $user->decrement('coins', $product->unlock_cost);

                $user->unlockedProducts()->attach($product->id);
            });

            $product->load(['images', 'category', 'user']);
            return $this->successResponse(new ProductResource($product), 'Product unlocked successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('An error occurred while unlocking the product.', null, 500);
        }
    }
}
