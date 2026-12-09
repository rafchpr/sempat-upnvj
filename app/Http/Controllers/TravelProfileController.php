<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateTravelProfileRequest;
use App\Models\OriginArea;
use App\Models\TravelProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TravelProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = $request->user()->travelProfile;
        $originAreas = OriginArea::orderBy('name')->get();

        return view('profile.edit', compact('profile', 'originAreas'));
    }

    public function update(UpdateTravelProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        TravelProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'origin_area_id' => $validated['origin_area_id'],
                'vehicle_mode' => $validated['vehicle_mode'],
                'buffer_minutes' => $validated['buffer_minutes'] ?? 15,
            ]
        );

        return redirect()->route('travel-profile.edit')
            ->with('status', 'Profil perjalanan berhasil disimpan.');
    }
}
