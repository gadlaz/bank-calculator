<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Calculation extends Model
{
    use HasFactory;

    protected $fillable = [
        'calculator_id',
        'user_id',
        'email',
        'input',
        'result',
        'monthly_payment',
        'sent_to_email',
    ];

    protected function casts(): array
    {
        return [
            'input'         => 'array',
            'result'        => 'array',
            'sent_to_email' => 'boolean',
        ];
    }

    public function calculator(): BelongsTo
    {
        return $this->belongsTo(Calculator::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
