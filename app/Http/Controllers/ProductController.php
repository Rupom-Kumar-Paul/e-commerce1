<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'product updated successfully.');
    }

    public function destroy(product $product)
    {
        $product->delete();

        return redirect()
             ->route('products.index')
             ->with('success', 'product deleted successfully.');
    }

    public function edit(Product $product)
    {
    $categories = Category::orderBy('name')->get();

    return view(
        'products.edit',
        compact('product', 'categories')
    );

    }

    public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'description' => 'nullable|string',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
    ]);

    $product->update([
        'name' => $request->name,
        'price' => $request->price,
        'description' => $request->description,
        'stock' => $request->stock,
        'category_id' => $request->category_id,
    ]);

    return redirect()
        ->route('products.index')
        ->with('success', 'Product updated successfully.');
}

}
