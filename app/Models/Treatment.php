<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Treatment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'duration',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'price' => 'decimal:2',
        ];
    }
 
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'treatment_user', 'treatment_id', 'user_id');
    }

    // public function doctors(): BelongsToMany
    // {
    //     return $this->belongsToMany(User::class)
    //         ->where('role', 'doctor')
    //         ->withTimestamps();
    // }
    

    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'treatment_user', 'treatment_id', 'user_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}