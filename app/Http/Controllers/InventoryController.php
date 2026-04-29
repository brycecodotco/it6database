<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Branch;
use Illuminate\Http\Request;


class InventoryController extends Controller
{

    public function index()
    {
        $inventories = Inventory::with('product')->get();

        $products = Product::all();
        $branches = Branch::all();
        return view('inventory.index', compact('inventories', 'products', 'branches'));
    }


    public function create()
    {

    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'SKU_ID' => 'required|exists:products,SKU_ID',
            'BranchName' => 'required|string|max:50',
            'StockLevel' => 'required|integer|min:0'
        ]);

        Inventory::create($validated);
        return redirect()->route('inventory.index')->with('success', 'Stock recorded.');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, string $id)
    {
        $inventory = Inventory::findOrFail($id);

        $inventory->update([
            'StockLevel' => $request->StockLevel
        ]);

        return back()->with('success', 'Stock updated successfully!');
    }


    public function destroy(string $id)
    {
        //
    }
}
