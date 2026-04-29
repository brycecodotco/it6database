<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'Log_ID';

    public $timestamps = false; 

    protected $fillable = [
        'SKU_ID', 
        'BranchName', 
        'Old_StockLevel', 
        'New_StockLevel', 
        'ChangeDate'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'SKU_ID', 'SKU_ID');
    }
}
