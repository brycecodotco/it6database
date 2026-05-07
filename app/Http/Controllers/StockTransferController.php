<?php

namespace App\Http\Controllers;

use App\Models\StockTransfer;
use App\Models\Product;
use App\Models\Branch;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransferController extends Controller
{
   public function index() {
    $products = Product::all();
    $branches = Branch::all();
    $transfers = StockTransfer::with(['fromBranch', 'toBranch', 'items.product'])->latest()->get();
    return view('inventory.stock-out', compact('products', 'branches', 'transfers'));
}

public function store(Request $request) {
    DB::beginTransaction();
    try {
        // Create Parent Record
        $transfer = StockTransfer::create([
            'from_branch_id' => $request->from_branch_id,
            'to_branch_id' => $request->to_branch_id,
            'notes' => $request->notes
        ]);

        foreach ($request->items as $item) {
            // Check stock availability
            $sourceInv = Inventory::where('item_id', $item['id'])->where('branch_id', $request->from_branch_id)->first();
            if (!$sourceInv || $sourceInv->quantity < $item['qty']) {
                throw new \Exception('Not enough stock for one or more items in the source branch!');
            }

            // Deduct from Source
            $sourceInv->decrement('quantity', $item['qty']);

            // Add to Destination
            $destInv = Inventory::firstOrCreate(
                ['item_id' => $item['id'], 'branch_id' => $request->to_branch_id],
                ['quantity' => 0]
            );
            $destInv->increment('quantity', $item['qty']);

            // Attach to Parent Log
            $transfer->items()->create([
                'item_id' => $item['id'],
                'quantity' => $item['qty']
            ]);
        }

        DB::commit();
        return redirect()->back()->with('success', 'Stock Transfer completed successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withErrors($e->getMessage());
    }
}
}