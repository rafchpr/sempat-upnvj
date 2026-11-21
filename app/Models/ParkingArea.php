<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'location_desc',
    'tariff_idr',
    'open_time',
    'close_time',
    'typical_full_time',
    'supports_motor',
    'supports_car',
    'capacity_estimate',
])]
class ParkingArea extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tariff_idr' => 'integer',
            'supports_motor' => 'boolean',
            'supports_car' => 'boolean',
            'capacity_estimate' => 'integer',
        ];
    }

    /**
     * @return HasMany<BuildingParkingDistance, $this>
     */
    public function buildingDistances(): HasMany
    {
        return $this->hasMany(BuildingParkingDistance::class);
    }

    /**
     * @return HasMany<ParkingRule, $this>
     */
    public function parkingRules(): HasMany
    {
        return $this->hasMany(ParkingRule::class);
    }
}
