<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'item_code',
        'name',
        'description',
        'category',
        'price',
        'image_path'
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function inventory()
    {
        return $this->hasMany(Inventory::class, 'item_id');
    }

    public function stockInItems()
    {
        return $this->hasMany(StockInItem::class, 'item_id');
    }

    public function stockTransferItems()
    {
        return $this->hasMany(StockTransferItem::class, 'item_id');
    }
}