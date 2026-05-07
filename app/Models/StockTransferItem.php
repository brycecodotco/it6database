<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransferItem extends Model
{
    protected $fillable = ['stock_transfer_id', 'item_id', 'quantity'];
    public function product() { return $this->belongsTo(Product::class, 'item_id'); }
}
