<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no', 'branch_id', 'user_id', 
        'total_amount', 'pay_amount', 'return_amount', 'payment_method'
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // INI ADALAH RELASI YANG BARU DITAMBAHKAN
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}