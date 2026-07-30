<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product\Product;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    use ApiResponse;

    /**
     * show all products 
     */
    public function index()
    {
        $products = Product::with(['user', 'category'])->latest()->paginate(15);
        return $this->successResponse($products, 'Products retrieved successfully');
    }

    /**
     *  Trashed 
     */
    public function trashed()
    {
        $trashedProducts = Product::with('category', 'images')->onlyTrashed()->latest()->paginate(15);;
        return $this->successResponse($trashedProducts, 'Trashed products retrieved successfully.');
    }

    /**
     * show product details 
     */
    public function show($id)
    {
        $product = Product::withTrashed()->with(['images', 'category', 'user'])->findOrFail($id);
        return $this->successResponse($product, 'Product retreived successfully', 200);
    }

    /**
     *
     */
    public function approve(Product $product)
    {
        if ($product->status === 'pending') {
            $product->update([
                'status' => 'approved',
                'reviewed_by' => Auth::guard('admin-api')->id()
            ]);
            return $this->successResponse($product, "Product approved successfully", 200);
        }

        return $this->errorResponse('Cannot approve. This product is already ' . $product->status, null, 400);
    }

    /**
     * 
     */
    public function reject(Product $product)
    {
        if ($product->status === 'pending') {
            $product->update([
                'status' => 'rejected',
                'reviewed_by' => Auth::guard('admin-api')->id()
            ]);
            return $this->successResponse($product, "Product rejected successfully", 200);
        }

        return $this->errorResponse('Cannot reject. This product is already ' . $product->status, null, 400);
    }

    /**
     * Soft Delete
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return $this->successResponse(null, 'Product deleted successfuuly', 200);
    }

    public function force($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        if ($product->images) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        $product->forceDelete();
        return $this->successResponse(null, 'Product permanently deleted successfully', 200);
    }
}
