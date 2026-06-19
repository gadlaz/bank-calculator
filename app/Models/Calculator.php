<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Calculator extends Model
{
    use HasFactory;

    public const TYPE_LOAN    = 'loan';
    public const TYPE_SAVINGS = 'savings';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'has_down_payment',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'has_down_payment' => 'boolean',
            'is_active'        => 'boolean',
            'sort_order'       => 'integer',
        ];
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(CalculatorParameter::class);
    }

    public function calculations(): HasMany
    {
        return $this->hasMany(Calculation::class);
    }

    public function param(string $key, $default = null)
    {
        $parameter = $this->parameters->firstWhere('key', $key);

        return $parameter ? $parameter->value : $default;
    }

    public function paramsArray(): array
    {
        return $this->parameters->pluck('value', 'key')->toArray();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
