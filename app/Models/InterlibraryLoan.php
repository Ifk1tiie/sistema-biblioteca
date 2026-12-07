<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterlibraryLoan extends Model
{
    protected $fillable = [
        'user_id',
        'external_library_id',
        'book_title',
        'author',
        'isbn',
        'reason',
        'request_date',
        'loan_date',
        'return_date',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'date',
            'loan_date' => 'date',
            'return_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function externalLibrary(): BelongsTo
    {
        return $this->belongsTo(ExternalLibrary::class);
    }
}
