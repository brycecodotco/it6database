<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    public $timestamps = false; 
    protected $table = 'inventories'; 

    protected $fillable = ['item_id', 'branch_id', 'quantity'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'item_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
