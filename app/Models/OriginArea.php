<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'distance_km'])]
class OriginArea extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'distance_km' => 'decimal:2',
        ];
    }

    /**
     * @return HasMany<TravelProfile, $this>
     */
    public function travelProfiles(): HasMany
    {
        return $this->hasMany(TravelProfile::class);
    }

    /**
     * @return HasMany<TrafficPattern, $this>
     */
    public function trafficPatterns(): HasMany
    {
        return $this->hasMany(TrafficPattern::class);
    }
}
