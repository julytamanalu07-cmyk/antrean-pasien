<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    private const DAY_ORDER = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function home(): View
    {
        return view('public.home');
    }

    public function schedules(): View
    {
        $schedules = Schedule::with('doctor')
            ->get()
            ->sortBy(fn ($schedule) => array_search($schedule->day, self::DAY_ORDER))
            ->groupBy('day');

        return view('public.schedules', compact('schedules'));
    }

    public function status(Request $request): View
    {
        $searched = $request->filled('nik');
        $patient = null;
        $queues = collect();

        if ($searched) {
            $request->validate(['nik' => ['digits:16']]);

            $patient = Patient::where('nik', $request->nik)->first();

            if ($patient) {
                $queues = Queue::with('doctor')
                    ->where('patient_id', $patient->id)
                    ->where('queue_date', now()->toDateString())
                    ->orderBy('queue_number')
                    ->get();
            }
        }

        return view('public.status', compact('searched', 'patient', 'queues'));
    }
}