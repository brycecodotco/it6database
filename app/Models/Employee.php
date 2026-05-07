<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public $timestamps = false; 
    protected $fillable = [
        'first_name',
        'last_name',
        'full_name',
        'position',
        'hire_date',
        'employment_status',
        'sss_number',
        'tin_number',
        'philhealth_number',
        'pagibig_number',
        'phone_number',
        'email_address',
        'address'
    ];

    public function user() {
        return $this->hasOne(User::class, 'emp_id');
    }
}
