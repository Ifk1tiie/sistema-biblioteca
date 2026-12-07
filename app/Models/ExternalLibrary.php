<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExternalLibrary extends Model
{
    protected $fillable = [
        'name',
        'institution',
        'contact_person',
        'email',
        'phone',
        'address',
        'notes',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function interlibraryLoans(): HasMany
    {
        return $this->hasMany(InterlibraryLoan::class);
    }
}
