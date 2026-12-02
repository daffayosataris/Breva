<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    protected $fillable = ['branch_id', 'customer_name', 'phone', 'reservation_time', 'guest_count', 'special_request', 'status'];

    public function branch() { return $this->belongsTo(Branch::class); }
}