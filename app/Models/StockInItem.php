<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class StockInItem extends Model
{
    protected $fillable = ['stock_in_id', 'item_id', 'quantity'];
    public function product()
    {
        return $this->belongsTo(Product::class, 'item_id');
    }
}
