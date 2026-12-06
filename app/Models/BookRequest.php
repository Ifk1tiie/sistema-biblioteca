<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class BookRequest extends Model
{
    protected $fillable = ['user_id', 'title', 'author', 'subject', 'reason', 'status', 'admin_notes'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
