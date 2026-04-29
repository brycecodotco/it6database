<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventory';
    protected $primaryKey = 'Inv_ID';
    public $timestamps = false;
    protected $fillable = [
        'SKU_ID',
        'BranchName',
        'StockLevel'
    ];


    public function product()
    {
        return $this->belongsTo(Product::class, 'SKU_ID', 'SKU_ID');
    }
}
