<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'content',
        'status',
        'feedback',
        'admin_id',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function student() { 
        return $this->belongsTo(User::class, 'user_id'); 
    }

    public function category() { 
        return $this->belongsTo(Category::class); 
    }

    public function admin() { 
        return $this->belongsTo(User::class, 'admin_id'); 
    }

    // Helper status badge color
    public function getStatusBadgeClass() {
        return match($this->status) {
            'pending' => 'bg-warning',
            'proses' => 'bg-info',
            'selesai' => 'bg-success',
        };
    }
}
