<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // WAJIB DITAMBAHKAN

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles; // TAMBAHKAN HasRoles DI SINI

    protected $fillable = [
        'name',
        'email',
        'password',
        'branch_id', // WAJIB DIDAFTARKAN AGAR BISA DISIMPAN
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi User/Karyawan bekerja di 1 Cabang
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}