<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'origin_area_id',
    'vehicle_mode',
    'day_of_week',
    'hour_of_day',
    'avg_travel_minutes',
    'congestion_level',
])]
class TrafficPattern extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'hour_of_day' => 'integer',
            'avg_travel_minutes' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<OriginArea, $this>
     */
    public function originArea(): BelongsTo
    {
        return $this->belongsTo(OriginArea::class);
    }
}
