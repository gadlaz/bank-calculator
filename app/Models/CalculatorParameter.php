<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalculatorParameter extends Model
{
    use HasFactory;

    protected $fillable = [
        'calculator_id',
        'key',
        'label',
        'value',
        'unit',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'float',
        ];
    }

    public function calculator(): BelongsTo
    {
        return $this->belongsTo(Calculator::class);
    }
}
