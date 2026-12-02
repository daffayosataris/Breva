<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable; // TAMBAHAN AUDIT

class Menu extends Model implements Auditable // TAMBAHAN AUDIT
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable; // TAMBAHAN AUDIT

    protected $fillable = ['name', 'category', 'price', 'image', 'is_active'];

    public function branches() { return $this->belongsToMany(Branch::class)->withPivot('is_available')->withTimestamps(); }
}