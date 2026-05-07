<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('category_id', 'asc')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categories' => 'required|array|min:1',
            'categories.*.category_name' => 'required|string|max:255|unique:categories,category_name'
        ]);

        foreach ($request->categories as $category) {
            Category::create([
                'category_name' => $category['category_name']
            ]);
        }

        return redirect()->back()->with('success', count($request->categories) . ' Categories added successfully!');


    }
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories,category_name,' . $category->category_id . ',category_id'
        ]);
        $category->update(['category_name' => $request->category_name]);
        return redirect()->back()->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
}