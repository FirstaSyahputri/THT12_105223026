<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = ['ticket_id', 'user_id', 'message'];

public function ticket(): BelongsTo
{
    // Komentar dimiliki oleh satu Ticket
    return $this->belongsTo(\App\Models\Ticket::class);
}

public function user(): BelongsTo
{
    // Komentar dimiliki oleh satu User
    return $this->belongsTo(\App\Models\User::class);
}

}
