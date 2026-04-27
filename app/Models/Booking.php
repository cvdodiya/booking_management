<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'treatment_id',
        'treatment_title',
        'treatment_duration',
        'treatment_price',
        'patient_name',
        'patient_email',
        'patient_phone_number',
        'start_date_time',
        'end_date_time',
        'is_cancelled',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'treatment_duration' => 'integer',
            'treatment_price' => 'decimal:2',
            'start_date_time' => 'datetime',
            'end_date_time' => 'datetime',
            'is_cancelled' => 'boolean',
            'cancelled_at' => 'datetime',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function treatment(): BelongsTo
    {
        return $this->belongsTo(Treatment::class, 'treatment_id');
    }
}