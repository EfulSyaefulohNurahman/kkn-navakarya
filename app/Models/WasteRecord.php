<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteRecord extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'waste_records';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'resident_id',
        'organic_kg',
        'inorganic_kg',
        'residue_kg',
        'photo_url',
        'tanggal_timbang',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'organic_kg' => 'decimal:2',
            'inorganic_kg' => 'decimal:2',
            'residue_kg' => 'decimal:2',
            'tanggal_timbang' => 'date',
        ];
    }

    /**
     * Get the resident that owns this waste record.
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * Helper accessor: Get total weight of all waste types in kg.
     */
    protected function totalKg(): Attribute
    {
        return Attribute::make(
            get: fn () => round(
                (float) ($this->organic_kg ?? 0) +
                (float) ($this->inorganic_kg ?? 0) +
                (float) ($this->residue_kg ?? 0),
                2
            )
        );
    }
}
