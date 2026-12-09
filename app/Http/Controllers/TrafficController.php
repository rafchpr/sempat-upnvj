<?php

namespace App\Http\Controllers;

use App\Models\OriginArea;
use App\Models\TrafficPattern;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrafficController extends Controller
{
    /**
     * Tampilkan halaman Grafik Tren Kemacetan per jam dan hari (Fitur 4).
     */
    public function index(Request $request): View
    {
        $originAreas = OriginArea::query()->orderBy('distance_km')->get();
        $profile = $request->user()?->travelProfile;

        $defaultOriginId = (int) ($request->query('origin_area_id')
            ?? $profile?->origin_area_id
            ?? $originAreas->first()?->id
            ?? 1);

        $defaultVehicle = in_array($request->query('vehicle_mode'), ['motor', 'mobil'], true)
            ? (string) $request->query('vehicle_mode')
            : ($profile?->vehicle_mode ?? 'motor');

        $todayIso = Carbon::today()->dayOfWeekIso;
        $defaultDay = (int) ($request->query('day') ?? ($todayIso === 7 ? 1 : $todayIso));
        if ($defaultDay < 1 || $defaultDay > 6) {
            $defaultDay = 1;
        }

        $patterns = TrafficPattern::query()
            ->orderBy('origin_area_id')
            ->orderBy('vehicle_mode')
            ->orderBy('day_of_week')
            ->orderBy('hour_of_day')
            ->get([
                'origin_area_id',
                'vehicle_mode',
                'day_of_week',
                'hour_of_day',
                'avg_travel_minutes',
                'congestion_level',
            ]);

        return view('traffic.index', [
            'originAreas' => $originAreas,
            'patterns' => $patterns,
            'defaultOriginId' => $defaultOriginId,
            'defaultVehicle' => $defaultVehicle,
            'defaultDay' => $defaultDay,
        ]);
    }

    /**
     * Endpoint JSON data pola kemacetan berdasarkan filter asal, moda, dan hari.
     */
    public function data(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'origin_area_id' => ['required', 'integer', 'exists:origin_areas,id'],
            'vehicle_mode' => ['required', 'in:motor,mobil'],
            'day_of_week' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $patterns = TrafficPattern::query()
            ->where('origin_area_id', $validated['origin_area_id'])
            ->where('vehicle_mode', $validated['vehicle_mode'])
            ->where('day_of_week', $validated['day_of_week'])
            ->orderBy('hour_of_day')
            ->get([
                'hour_of_day',
                'avg_travel_minutes',
                'congestion_level',
            ]);

        return response()->json([
            'filters' => $validated,
            'data' => $patterns,
        ]);
    }
}
