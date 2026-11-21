<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'campus_zone'])]
class Building extends Model
{
    /**
     * @return HasMany<ClassSchedule, $this>
     */
    public function classSchedules(): HasMany
    {
        return $this->hasMany(ClassSchedule::class);
    }

    /**
     * @return HasMany<BuildingParkingDistance, $this>
     */
    public function parkingDistances(): HasMany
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
