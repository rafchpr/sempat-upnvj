<?php

namespace App\Http\Controllers;

use App\Services\DepartureRecommendationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama Dashboard berisi Kartu Rekomendasi Berangkat (Fitur 3)
     * dan Saran Waktu & Lokasi Parkir (Fitur 6).
     */
    public function index(Request $request, DepartureRecommendationService $recommendationService): View
    {
        $user = $request->user();
        $selectedDate = $request->query('date');

        if ($selectedDate !== null && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $selectedDate)) {
            $selectedDate = null;
        }

        $recommendation = $recommendationService->recommendForUser($user, $selectedDate);

        $profile = $user->travelProfile()->with('originArea')->first();

        $activeDate = $recommendation['schedule_date']
            ?? $selectedDate
            ?? Carbon::today()->toDateString();

        $daySchedules = $user->classSchedules()
            ->with('building')
            ->whereDate('schedule_date', $activeDate)
            ->orderBy('start_time')
            ->get();

        $upcomingDates = $user->classSchedules()
            ->whereDate('schedule_date', '>=', Carbon::today()->toDateString())
            ->orderBy('schedule_date')
            ->pluck('schedule_date')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->take(5)
            ->values();

        return view('dashboard', [
            'recommendation' => $recommendation,
            'profile' => $profile,
            'selectedDate' => $selectedDate,
            'activeDate' => $activeDate,
            'daySchedules' => $daySchedules,
            'upcomingDates' => $upcomingDates,
        ]);
    }
}
