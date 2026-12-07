<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClassScheduleRequest;
use App\Models\Building;
use App\Models\ClassSchedule;

class ClassScheduleController extends Controller
{
    public function index()
    {
        $schedules = auth()->user()->classSchedules()
            ->with('building')
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->paginate(10);

        $buildings = Building::orderBy('code')->get();

        return view('schedules.index', compact('schedules', 'buildings'));
    }

    public function store(ClassScheduleRequest $request)
    {
        $request->user()->classSchedules()->create($request->validated());

        return redirect()->route('schedules.index')
            ->with('status', 'Jadwal kuliah berhasil ditambahkan.');
    }

    public function update(ClassScheduleRequest $request, ClassSchedule $schedule)
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);

        $schedule->update($request->validated());

        return redirect()->route('schedules.index')
            ->with('status', 'Jadwal kuliah berhasil diperbarui.');
    }

    public function destroy(ClassSchedule $schedule)
    {
        abort_unless($schedule->user_id === auth()->id(), 403);

        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('status', 'Jadwal kuliah berhasil dihapus.');
    }
}