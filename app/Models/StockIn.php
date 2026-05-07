<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    protected $fillable = ['branch_id'];
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
    public function items()
    {
        return $this->hasMany(StockInItem::class);
    }
}
