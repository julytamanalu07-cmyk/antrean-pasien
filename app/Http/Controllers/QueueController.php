<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueController extends Controller
{
    private const DAYS = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];

    public function index(): View
    {
        $queues = Queue::with(['patient', 'doctor'])
            ->where('queue_date', now()->toDateString())
            ->orderBy('doctor_id')
            ->orderBy('queue_number')
            ->get();

        return view('queues.index', compact('queues'));
    }

    public function create(): View
    {
        $today = self::DAYS[now()->dayOfWeekIso];

        return view('queues.create', [
            'patients' => Patient::orderBy('name')->get(),
            'schedules' => Schedule::with('doctor')->where('day', $today)->get(),
            'today' => $today,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'schedule_id' => ['required', 'exists:schedules,id'],
        ]);

        $schedule = Schedule::findOrFail($data['schedule_id']);
        $date = now()->toDateString();

        if ($schedule->day !== self::DAYS[now()->dayOfWeekIso]) {
            return back()->withErrors(['schedule_id' => 'Jadwal ini bukan untuk hari ini.'])->withInput();
        }

        $base = Queue::where('schedule_id', $schedule->id)->where('queue_date', $date);

        if ((clone $base)->where('patient_id', $data['patient_id'])->where('status', '!=', 'batal')->exists()) {
            return back()->withErrors(['patient_id' => 'Pasien sudah punya antrean di jadwal ini hari ini.'])->withInput();
        }

        if ((clone $base)->where('status', '!=', 'batal')->count() >= $schedule->quota) {
            return back()->withErrors(['schedule_id' => 'Kuota jadwal ini sudah penuh.'])->withInput();
        }

        $number = ((clone $base)->max('queue_number') ?? 0) + 1;

        Queue::create([
            'patient_id' => $data['patient_id'],
            'doctor_id' => $schedule->doctor_id,
            'schedule_id' => $schedule->id,
            'queue_number' => $number,
            'queue_date' => $date,
            'status' => 'menunggu',
        ]);

        return redirect()->route('queues.index')->with('success', "Nomor antrean $number berhasil dibuat.");
    }

    public function updateStatus(Request $request, Queue $queue): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu,dipanggil,selesai,batal'],
        ]);

        $queue->update($data);

        return back()->with('success', 'Status antrean diperbarui.');
    }
}