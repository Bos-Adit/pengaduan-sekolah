<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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

    // Relasi ke aspirasi (untuk siswa)
    public function aspirations() { 
        return $this->hasMany(Aspiration::class, 'user_id'); 
    }
    
    // Relasi ke aspirasi yang ditangani (untuk admin)
    public function handledAspirations() { 
        return $this->hasMany(Aspiration::class, 'admin_id'); 
    }

    // Helper cek role
    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isStudent() {
        return $this->role === 'siswa';
    }
}
