<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    // GET /api/products
    public function index()
    {
        $products = Cache::remember('products', 60, function () {
            return Product::all();
        });

        return response()->json($products);
    }

    // POST /api/products
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'minio');
            $data['image'] = env('AWS_ENDPOINT') . '/' . env('AWS_BUCKET') . '/' . $path;
        }

        $product = Product::create($data);

        // hapus cache
        Cache::forget('products');

        return response()->json($product, 201);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        return Product::findOrFail($id);
    }

    // PUT /api/products/{id}
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update($request->all());

        // hapus cache
        Cache::forget('products');

        return response()->json($product);
    }

    // DELETE /api/products/{id}
    public function destroy($id)
    {
        Product::destroy($id);

        // hapus cache
        Cache::forget('products');

        return response()->json([
            'message' => 'Product deleted'
        ]);
    }

    // PATCH /api/products/{id}/stock
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        $product = Product::findOrFail($id);

        $product->stock = $request->stock;
        $product->save();

        // hapus cache
        Cache::forget('products');

        return response()->json([
            'message' => 'Stock updated successfully',
            'data' => $product
        ]);
    }
}
