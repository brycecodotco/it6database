<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{

    protected $fillable = [
        'transaction_code',
        'cashier_id',
        'branch_id',
        'subtotal',
        'vat_amount',
        'total_amount',
        'payment_method',
        'amount_tendered',
        'change_amount',
        'status'
    ];

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id', 'user_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }
}
