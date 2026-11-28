<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AdoptionApplication extends Model
{
    protected $fillable = [
        'user_id',
        'pet_id',
        'status',
        'message',
        'housing_type',
        'has_other_pets',
        'experience',
        'observations',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'has_other_pets' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(AdoptionCertificate::class);
    }
}
