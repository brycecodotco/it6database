<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::with('inventories')->get();
        $categories = Category::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function create(Request $request)
    {
        //
    }


    public function store(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Product added to catalog.');
    }


    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'ProductName' => 'required|string|max:100',
            'Category' => 'required|string|max:50',
            'UnitPrice' => 'required|numeric|min:0'
        ]);

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Product updated.');
    }


    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return back()->with('success', 'Product deleted!');
    }
}
