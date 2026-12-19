<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use App\Services\QueueService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueController extends Controller
{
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
        $today = QueueService::todayName();

        return view('queues.create', [
            'patients' => Patient::orderBy('name')->get(),
            'schedules' => Schedule::with('doctor')->where('day', $today)->get(),
            'today' => $today,
        ]);
    }

    public function store(Request $request, QueueService $service): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'schedule_id' => ['required', 'exists:schedules,id'],
        ]);

        try {
            $queue = $service->take($data['patient_id'], Schedule::findOrFail($data['schedule_id']));
        } catch (DomainException $e) {
            return back()->withErrors(['schedule_id' => $e->getMessage()])->withInput();
        }

        return redirect()->route('queues.index')
            ->with('success', "Nomor antrean {$queue->queue_number} berhasil dibuat.");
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