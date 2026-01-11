<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // <---- BARIS INI YANG HILANG!
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Ticket extends Model
{
    // Tambahkan baris ini
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'details',
        'location',
        'photo_path', // Untuk menyimpan path foto
        'status', // Status awal: Pending
    ];

    // Relasi yang sudah Anda buat
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    // ... (Fungsi atau properti lain)
}