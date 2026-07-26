<?php

namespace App\Http\Controllers\DashBoard\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Product\CreateProductRequest;
use App\Http\Requests\Dashboard\Product\UpdateProductRequest;
use App\Models\Product\Category;
use App\Models\Product\Image;
use App\Models\Product\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['images', 'category', 'user'])->get();
        return view('dashboard.product.index', ['data' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('dashboard.product.add', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductRequest $request)
    {
        $product = new Product;
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->unit = $request->unit;
        $product->user_id = 1;
        $product->category_id = $request->category_id;
        $product->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads', 'public');
                $imageModel = new Image;
                $imageModel->image_path = $path;
                $imageModel->product_id = $product->id;
                $imageModel->save();
            }
        }

        return redirect()->route('product.index')->with(['success' => 'Product created successfully']);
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
        $categories = Category::all();
        $product = Product::FindOrFail($id);

        return view('dashboard.product.edit', ['product' => $product, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::FindOrFail($id);
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->unit = $request->unit;
        $product->user_id = 1;
        $product->category_id = $request->category_id;
        $product->save();

        if ($request->hasFile('images')) {

            if ($product->images) {
                foreach ($product->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage->image_path);
                }
                $product->images()->delete();
            }

            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads', 'public');
                $imageModel = new Image;
                $imageModel->image_path = $path;
                $imageModel->product_id = $product->id;
                $imageModel->save();
            }
        }

        return redirect()->route('product.index')->with(['success' => 'Product updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::With(['images'])->FindOrFail($id);

        if ($product->images) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        $product->delete();

        return redirect()->route('product.index')->with(['success' => 'product deleted successfully']);
    }
}
