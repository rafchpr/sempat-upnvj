<?php

namespace App\Services;

use App\Models\TrafficPattern;
use App\Models\User;
use Carbon\Carbon;

class DepartureRecommendationService
{
    public function __construct(
        protected ParkingRecommendationService $parkingService = new ParkingRecommendationService
    ) {}

    public function recommendForUser(User $user, ?string $date = null): array
    {
        $profile = $user->travelProfile()->with('originArea')->first();

        if (! $profile || ! $profile->originArea) {
            return ['status' => 'missing_profile'];
        }

        $scheduleQuery = $user->classSchedules()->with('building');

        if ($date) {
            $firstSchedule = (clone $scheduleQuery)
                ->whereDate('schedule_date', $date)
                ->orderBy('start_time')
                ->first();
        } else {
            $today = Carbon::today()->toDateString();
            $firstSchedule = (clone $scheduleQuery)
                ->whereDate('schedule_date', $today)
                ->orderBy('start_time')
                ->first()
                ?? (clone $scheduleQuery)
                    ->whereDate('schedule_date', '>', $today)
                    ->orderBy('schedule_date')
                    ->orderBy('start_time')
                    ->first();
        }

        if (! $firstSchedule) {
            return ['status' => 'no_schedule'];
        }

        $scheduleDate = Carbon::parse($firstSchedule->schedule_date)->toDateString();
        $classStart = Carbon::parse($scheduleDate . ' ' . $firstSchedule->start_time);
        $bufferMinutes = $profile->buffer_minutes ?? 15;

        $initialArrival = $classStart->copy()->subMinutes($bufferMinutes + 5);
        $initialParking = $this->parkingService->recommend(
            $firstSchedule->building_id,
            $profile->vehicle_mode,
            $initialArrival->format('H:i')
        );

        $walkingMinutes = $initialParking['walking_minutes'] ?? 5;
        $targetArrival = $classStart->copy()->subMinutes($bufferMinutes + $walkingMinutes);

        $parkingAdvice = $this->parkingService->recommend(
            $firstSchedule->building_id,
            $profile->vehicle_mode,
            $targetArrival->format('H:i')
        );

        $dayOfWeek = $classStart->dayOfWeekIso;
        if ($dayOfWeek === 7) {
            $dayOfWeek = 6;
        }

        $initialHour = max(6, min(19, $targetArrival->hour));
        $pattern = $this->findTrafficPattern($profile->origin_area_id, $profile->vehicle_mode, $dayOfWeek, $initialHour);
        $travelMinutes = $pattern?->avg_travel_minutes ?? 30;

        $estimatedDeparture = $targetArrival->copy()->subMinutes($travelMinutes);
        $refinedHour = max(6, min(19, $estimatedDeparture->hour));

        if ($refinedHour !== $initialHour) {
            $refinedPattern = $this->findTrafficPattern($profile->origin_area_id, $profile->vehicle_mode, $dayOfWeek, $refinedHour);
            if ($refinedPattern) {
                $pattern = $refinedPattern;
                $travelMinutes = $refinedPattern->avg_travel_minutes;
                $estimatedDeparture = $targetArrival->copy()->subMinutes($travelMinutes);
            }
        }

        return [
            'status' => 'ready',
            'schedule_date' => $scheduleDate,
            'first_schedule' => $firstSchedule,
            'origin_area' => $profile->originArea,
            'vehicle_mode' => $profile->vehicle_mode,
            'class_start_time' => $classStart->format('H:i'),
            'target_arrival_time' => $targetArrival->format('H:i'),
            'recommended_departure_time' => $estimatedDeparture->format('H:i'),
            'estimated_travel_minutes' => $travelMinutes,
            'walking_minutes' => $walkingMinutes,
            'buffer_minutes' => $bufferMinutes,
            'congestion_level' => $pattern?->congestion_level ?? 'padat',
            'parking_advice' => $parkingAdvice,
        ];
    }

    protected function findTrafficPattern(int $originAreaId, string $vehicleMode, int $dayOfWeek, int $hour): ?TrafficPattern
    {
        return TrafficPattern::where('origin_area_id', $originAreaId)
            ->where('vehicle_mode', $vehicleMode)
            ->where('day_of_week', $dayOfWeek)
            ->where('hour_of_day', $hour)
            ->first();
    }
}