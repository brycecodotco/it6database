<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    public $timestamps = false; 
    protected $fillable = ['name', 'location'];

    public function users() {
        return $this->hasMany(User::class, 'branch_id');
    }

    public function inventory() {
        return $this->hasMany(Inventory::class, 'branch_id');
    }

    public function transactions() {
        return $this->hasMany(Transaction::class, 'branch_id');
    }
}
