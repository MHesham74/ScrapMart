<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use App\Http\Resources\ProductResource;
use App\Models\Product\Product;

class FavoriteController extends Controller
{
    use ApiResponse;
    public function index()
    {
        $user = auth('user-api')->user();
        $favProducts = $user->favorites()->with(['images', 'category', 'user'])->latest()->paginate(15);

        return $this->successResponse(ProductResource::collection($favProducts), 'Favorites retrieved successfully');
    }
    public function toggle(Product $product)
    {
        $user = auth('user-api')->user();

        $result = $user->favorites()->toggle($product->id);

        $isAttached = count($result['attached']) > 0;

        $message = $isAttached ? 'Product added to favorites successfully.' : 'Product removed from favorites successfully.';

        return $this->successResponse(null, $message);
    }
}
