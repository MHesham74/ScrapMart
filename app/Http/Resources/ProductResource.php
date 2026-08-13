<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user('user-api');

        $isOwner = $user && $this->user_id === $user->id;
        $hasUnlocked = $user && $user->unlockedProducts()->where('product_id', $this->id)->exists();

        $canViewDetails = $isOwner || $hasUnlocked;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'price' => $this->price,
            'unlock_cost' => $this->unlock_cost,
            'status' => $this->status,
            'category_id' => $this->category_id,
            'created_at' => $this->created_at,
            'images' => $this->whenLoaded('images'), //

            'seller' => [
                'id' => $this->user->id ?? null,
                'name' => $this->user->name ?? 'Unknown',
                'city' => $this->user->city ?? null,
                'region' => $this->user->region ?? null,
                'phone' => $canViewDetails ? $this->user->phone : '***********',
                'address' => $canViewDetails ? $this->user->address : 'Locked (Unlock to view)',
            ]
        ];
    }
}
