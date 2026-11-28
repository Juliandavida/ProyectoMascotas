<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalHistory extends Model
{
    protected $fillable = [
        'pet_id',
        'weight',
        'allergies',
        'medical_conditions',
        'vaccinations',
        'sterilized',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'sterilized' => 'boolean',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }
}
