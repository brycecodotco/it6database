<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // Load the POS Screen
    public function create() 
    {
        $products = Product::all();
        $branches = Branch::all();
        return view('pos.index', compact('products', 'branches'));
    }

    // Process the Order
    public function store(Request $request) 
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'payment_method' => 'required|in:cash,card',
            'amount_tendered' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            // Calculate totals backend-side for security
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += ($item['quantity'] * $item['price']);
            }
            $vat_amount = $subtotal * 0.12; // 12% VAT
            $total_amount = $subtotal + $vat_amount;
            $change_amount = $request->amount_tendered - $total_amount;

            if ($change_amount < 0 && $request->payment_method == 'cash') {
                throw new \Exception("Amount tendered is less than the total amount!");
            }

            // Create Transaction
            $transaction = Transaction::create([
                'transaction_code' => 'TXN-' . strtoupper(uniqid()),
                'cashier_id' => 1, // Hardcoded until you add a Login System (Auth::id())
                'branch_id' => $request->branch_id,
                'subtotal' => $subtotal,
                'vat_amount' => $vat_amount,
                'total_amount' => $total_amount,
                'payment_method' => $request->payment_method,
                'amount_tendered' => $request->payment_method == 'cash' ? $request->amount_tendered : $total_amount,
                'change_amount' => $request->payment_method == 'cash' ? $change_amount : 0,
                'status' => 'completed',
            ]);

            // Add Items (Automatically triggers the Stock Triggers)
            foreach ($request->items as $item) {
                $product = Product::find($item['item_id']);
                $transaction->items()->create([
                    'item_id' => $item['item_id'],
                    'item_name' => $product->name,
                    'item_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total_price' => $item['quantity'] * $item['price']
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Order processed successfully! Transaction Code: ' . $transaction->transaction_code);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
}