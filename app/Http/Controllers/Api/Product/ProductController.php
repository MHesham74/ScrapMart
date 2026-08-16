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
    public function index(Request $request)
    {

        $query = Product::with(['images', 'category:id,name', 'user'])->where('status', 'approved');
        $query->when($request->category_id, function ($q) use ($request) {
            return $q->where('category_id', $request->category_id);
        });
        $query->when($request->city, function ($q) use ($request) {
            return $q->whereHas('user', function ($userQuery) use ($request) {
                return $userQuery->where('city', $request->city);
            });
        });
        $query->when($request->name, function ($q) use ($request) {
            return $q->where('name', 'LIKE', '%' . $request->name . '%');
        });
        $products = $query->latest()->paginate(15);
        $products->appends($request->all());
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
