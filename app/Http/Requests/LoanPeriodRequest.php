<?php

namespace App\Http\Requests;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class LoanPeriodRequest extends FormRequest
{
    public const TIMEZONE = 'America/Panama';

    public function authorize(): bool
    {
        return $this->user()->hasPermission('gestionar_reservas');
    }

    public function rules(): array
    {
        $end = ['nullable', 'date_format:Y-m-d'];
        if ($this->filled('from')) {
            $end[] = 'after_or_equal:from';
        }

        return ['from' => ['nullable', 'date_format:Y-m-d'], 'to' => $end];
    }

    public function filterPeriod(Builder $query, string $column): Builder
    {
        if ($this->filled('from')) {
            $query->where($column, '>=', Carbon::parse($this->validated('from'), self::TIMEZONE)->startOfDay()->setTimezone(config('app.timezone')));
        }

        if ($this->filled('to')) {
            $query->where($column, '<', Carbon::parse($this->validated('to'), self::TIMEZONE)->addDay()->startOfDay()->setTimezone(config('app.timezone')));
        }

        return $query;
    }

    public function messages(): array
    {
        return [
            'from.date_format' => 'Indica una fecha inicial válida.',
            'to.date_format' => 'Indica una fecha final válida.',
            'to.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ];
    }
}
