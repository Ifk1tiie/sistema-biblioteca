<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class Teacher extends Model
{
    protected $fillable = ['employee_code', 'first_name', 'last_name', 'specialty', 'email', 'user_id'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function getFullNameAttribute(): string { return trim($this->first_name.' '.$this->last_name); }
}
