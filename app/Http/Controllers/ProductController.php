<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $categories = Category::all(); 
        return view('products.index', compact('products', 'categories')); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'products' => 'required|array|min:1',
            'products.*.item_code' => 'required|string|max:100|unique:products,item_code',
            'products.*.name' => 'required|string|max:255',
            'products.*.category' => 'required|string|max:100',
            'products.*.price' => 'required|numeric',
        ]);

        foreach ($request->products as $productData) {
            Product::create($productData);
        }

        return redirect()->back()->with('success', count($request->products) . ' Products added successfully!');
    }

    public function update(Request $request, Product $product) 
    {
        $request->validate([
            'item_code' => 'required|string|max:100|unique:products,item_code,' . $product->id,
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric',
        ]);
        $product->update($request->all());
        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product) 
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}