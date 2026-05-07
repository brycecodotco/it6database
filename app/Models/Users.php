<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public $timestamps = false; 

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'emp_id', 'branch_id', 'name', 'username', 'password', 'role'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function employee() {
        return $this->belongsTo(Employee::class, 'emp_id');
    }

    public function branch() {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function transactions() {
        return $this->hasMany(Transaction::class, 'cashier_id', 'user_id');
    }
}