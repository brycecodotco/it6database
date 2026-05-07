<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockIn;
use App\Models\Product;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $branches = Branch::all();
        $query = Inventory::with(['product', 'branch']);

        // Filter by Branch if selected
        if ($request->has('branch_id') && $request->branch_id != '') {
            $query->where('branch_id', $request->branch_id);
        }

        $inventory = $query->get();

        return view('inventory.index', compact('inventory', 'branches', 'request'));
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:0',
        ]);

        $updatedCount = 0;

        foreach ($request->quantities as $id => $newQty) {
            $inv = Inventory::find($id);


            if ($inv && $inv->quantity != $newQty) {
                $inv->update(['quantity' => $newQty]);
                $updatedCount++;

            }
        }

        return redirect()->back()->with('success', "Successfully updated $updatedCount items. Changes saved to Audit Log.");
    }

    public function destroy($id)
    {
        Inventory::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Inventory record deleted successfully.');
    }

    public function stockInIndex()
    {
        $products = Product::all();
        $branches = Branch::all();
        // Load parent stock-ins, with their related branch, items, and the products inside the items
        $stockIns = StockIn::with(['branch', 'items.product'])->latest()->get();
        return view('inventory.stock-in', compact('products', 'branches', 'stockIns'));
    }

    public function stockInStore(Request $request)
    {
        DB::beginTransaction();
        try {
            // 1 Create Parent Record
            $stockIn = StockIn::create(['branch_id' => $request->branch_id]);

            // 2 Loop through submitted items array
            foreach ($request->items as $item) {
                // Attach child item to parent
                $stockIn->items()->create([
                    'item_id' => $item['id'],
                    'quantity' => $item['qty']
                ]);

                // Update Master Inventory table
                $inventory = Inventory::firstOrCreate(
                    ['item_id' => $item['id'], 'branch_id' => $request->branch_id],
                    ['quantity' => 0]
                );
                $inventory->increment('quantity', $item['qty']);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Multiple items stocked in successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors('Error: ' . $e->getMessage());
        }
    }
}