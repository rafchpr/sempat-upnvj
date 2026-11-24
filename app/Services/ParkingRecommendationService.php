<?php

namespace App\Services;

use App\Models\Building;
use App\Models\ParkingArea;
use App\Models\ParkingRule;
use Carbon\Carbon;

class ParkingRecommendationService
{
    public function recommend(int $buildingId, string $vehicleMode, string $estimatedArrivalTime): array
    {
        $arrival = Carbon::parse($estimatedArrivalTime);
        $building = Building::find($buildingId);

        $vehicleColumn = $vehicleMode === 'mobil' ? 'supports_car' : 'supports_motor';

        $candidates = ParkingArea::where($vehicleColumn, true)
            ->with(['buildingDistances' => function ($query) use ($buildingId) {
                $query->where('building_id', $buildingId);
            }])
            ->get()
            ->map(function (ParkingArea $area) use ($arrival) {
                $distance = $area->buildingDistances->first();
                $walkingMinutes = $distance?->walking_minutes ?? 5;
                $distanceMeters = $distance?->distance_meters ?? 250;

                $isFull = false;
                if ($area->typical_full_time) {
                    $fullTime = Carbon::parse($arrival->toDateString() . ' ' . $area->typical_full_time);
                    $isFull = $arrival->greaterThanOrEqualTo($fullTime);
                }

                $isClosed = false;
                if ($area->open_time && $area->close_time) {
                    $open = Carbon::parse($arrival->toDateString() . ' ' . $area->open_time);
                    $close = Carbon::parse($arrival->toDateString() . ' ' . $area->close_time);
                    $isClosed = $arrival->lt($open) || $arrival->gt($close);
                }

                return [
                    'area' => $area,
                    'walking_minutes' => $walkingMinutes,
                    'distance_meters' => $distanceMeters,
                    'is_likely_full' => $isFull,
                    'is_closed' => $isClosed,
                ];
            })
            ->filter(fn (array $item) => ! $item['is_closed'])
            ->sortBy('walking_minutes')
            ->values();

        if ($candidates->isEmpty()) {
            return [
                'parking_area' => null,
                'walking_minutes' => 5,
                'distance_meters' => 0,
                'arrive_before_time' => null,
                'advice_text' => 'Belum ada data area parkir yang tersedia untuk kendaraan ini.',
                'is_likely_full' => false,
                'alternatives' => [],
            ];
        }

        $available = $candidates->firstWhere('is_likely_full', false);
        $chosen = $available ?? $candidates->first();
        $chosenArea = $chosen['area'];

        $rule = ParkingRule::where('parking_area_id', $chosenArea->id)
            ->where('vehicle_mode', $vehicleMode)
            ->where(function ($query) use ($buildingId) {
                $query->where('building_id', $buildingId)
                    ->orWhereNull('building_id');
            })
            ->orderByRaw('CASE WHEN building_id IS NOT NULL THEN 0 ELSE 1 END')
            ->orderBy('priority')
            ->first();

        $arriveBefore = $rule?->arrive_before_time
            ?? ($chosenArea->typical_full_time ? Carbon::parse($chosenArea->typical_full_time)->format('H:i') : null);

        $buildingCode = $building?->code ?? 'gedung tujuan';

        if ($chosen['is_likely_full']) {
            $adviceText = sprintf(
                'Parkiran terdekat (%s) biasanya sudah penuh sekitar pukul %s. Disarankan berangkat lebih awal atau gunakan parkir alternatif.',
                $chosenArea->name,
                $arriveBefore ?? 'jam sibuk'
            );
        } elseif ($rule?->recommendation_text) {
            $adviceText = $rule->recommendation_text;
        } else {
            $adviceText = sprintf(
                'Datang sebelum %s untuk parkir di %s (%d menit jalan kaki ke %s).',
                $arriveBefore ?? $arrival->format('H:i'),
                $chosenArea->name,
                $chosen['walking_minutes'],
                $buildingCode
            );
        }

        $alternatives = $candidates
            ->filter(fn (array $item) => $item['area']->id !== $chosenArea->id)
            ->take(2)
            ->map(fn (array $item) => [
                'parking_area' => $item['area'],
                'walking_minutes' => $item['walking_minutes'],
                'distance_meters' => $item['distance_meters'],
                'is_likely_full' => $item['is_likely_full'],
            ])
            ->values()
            ->all();

        return [
            'parking_area' => $chosenArea,
            'walking_minutes' => $chosen['walking_minutes'],
            'distance_meters' => $chosen['distance_meters'],
            'arrive_before_time' => $arriveBefore,
            'advice_text' => $adviceText,
            'is_likely_full' => $chosen['is_likely_full'],
            'alternatives' => $alternatives,
        ];
    }
}