<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'SKU_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false; 

    protected $fillable = [
        'SKU_ID', 
        'ProductName', 
        'Category', 
        'UnitPrice'
    ];

    public function inventories()
    {
        return $this->hasMany(Inventory::class, 'SKU_ID', 'SKU_ID');
    }
}
