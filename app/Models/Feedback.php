<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI UNTUK MEMAKSA NAMA TABEL
    protected $table = 'feedbacks';

    protected $fillable = ['branch_id', 'customer_name', 'rating', 'message'];

    public function branch() 
    { 
        return $this->belongsTo(Branch::class); 
    }
}