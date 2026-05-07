<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    public $timestamps = false; 
    protected $fillable = [
        'transaction_id',
        'item_id',
        'item_name',
        'item_price',
        'quantity',
        'total_price'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'item_id');
    }
}
