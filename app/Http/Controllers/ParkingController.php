<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\ParkingArea;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParkingController extends Controller
{
    /**
     * Tampilkan halaman Katalog & Info Parkir sekitar kampus UPNVJ Pondok Labu (Fitur 5).
     */
    public function index(Request $request): View
    {
        $buildings = Building::query()->orderBy('id')->get();
        $parkingAreas = ParkingArea::query()
            ->with([
                'buildingDistances.building',
                'parkingRules' => fn ($query) => $query->orderBy('priority'),
            ])
            ->orderBy('tariff_idr')
            ->orderBy('name')
            ->get();

        $profile = $request->user()?->travelProfile;

        $requestedVehicle = $request->query('vehicle');
        $defaultVehicle = in_array($requestedVehicle, ['all', 'motor', 'mobil'], true)
            ? (string) $requestedVehicle
            : ($profile?->vehicle_mode ?? 'all');

        $requestedBuilding = $request->query('building');
        $defaultBuildingId = $requestedBuilding && $buildings->contains('id', (int) $requestedBuilding)
            ? (string) (int) $requestedBuilding
            : '';

        $formattedAreas = $parkingAreas->map(function (ParkingArea $area) {
            $distancesByBuilding = [];
            foreach ($area->buildingDistances as $dist) {
                $distancesByBuilding[(string) $dist->building_id] = [
                    'building_id' => $dist->building_id,
                    'building_code' => $dist->building?->code ?? '',
                    'building_name' => $dist->building?->name ?? '',
                    'walking_minutes' => $dist->walking_minutes,
                    'distance_meters' => $dist->distance_meters,
                ];
            }

            return [
                'id' => $area->id,
                'name' => $area->name,
                'location_desc' => $area->location_desc,
                'image_url' => $area->imageUrl(),
                'tariff_idr' => $area->tariff_idr,
                'car_tariff_idr' => $area->car_tariff_idr,
                'open_time' => $area->open_time ? Carbon::parse($area->open_time)->format('H:i') : '-',
                'close_time' => $area->close_time ? Carbon::parse($area->close_time)->format('H:i') : '-',
                'typical_full_time' => $area->typical_full_time ? Carbon::parse($area->typical_full_time)->format('H:i') : null,
                'supports_motor' => (bool) $area->supports_motor,
                'supports_car' => (bool) $area->supports_car,
                'capacity_estimate' => $area->capacity_estimate,
                'distances' => $distancesByBuilding,
                'rules' => $area->parkingRules->map(fn ($rule) => [
                    'building_id' => $rule->building_id,
                    'vehicle_mode' => $rule->vehicle_mode,
                    'arrive_before_time' => $rule->arrive_before_time ? Carbon::parse($rule->arrive_before_time)->format('H:i') : null,
                    'recommendation_text' => $rule->recommendation_text,
                    'priority' => $rule->priority,
                ])->values()->all(),
            ];
        })->values();

        return view('parking.index', [
            'buildings' => $buildings,
            'parkingAreasJson' => $formattedAreas,
            'defaultVehicle' => $defaultVehicle,
            'defaultBuildingId' => $defaultBuildingId,
        ]);
    }

    /**
     * Endpoint JSON daftar area parkir beserta jarak jalan kaki ke gedung.
     */
    public function data(Request $request): JsonResponse
    {
        $vehicle = $request->query('vehicle');

        $query = ParkingArea::query()->with('buildingDistances.building');

        if ($vehicle === 'motor') {
            $query->where('supports_motor', true);
        } elseif ($vehicle === 'mobil') {
            $query->where('supports_car', true);
        }

        $areas = $query->orderBy('tariff_idr')->orderBy('name')->get();

        return response()->json([
            'data' => $areas,
        ]);
    }
}
