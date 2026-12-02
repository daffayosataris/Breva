<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable; // TAMBAHAN AUDIT

class Expense extends Model implements Auditable // TAMBAHAN AUDIT
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable; // TAMBAHAN AUDIT

    protected $fillable = ['branch_id', 'user_id', 'description', 'amount', 'date'];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function user() { return $this->belongsTo(User::class); }
}