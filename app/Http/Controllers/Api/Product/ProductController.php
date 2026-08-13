<?php

namespace App\Http\Controllers\Api\Product;

use App\Http\Controllers\Controller;
use App\Models\Product\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('images', 'category:id,name', 'user')
            ->where('status', 'approved')
            ->latest()
            ->paginate(15);

        return $this->successResponse(ProductResource::collection($products), 'products retrevied successfully', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with(['images', 'category', 'user'])
            ->where('status', 'approved')
            ->find($id);

        if (!$product) {
            return $this->errorResponse('Product not found or not available.', null, 404);
        }

        return $this->successResponse(new ProductResource($product), 'Product details retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
