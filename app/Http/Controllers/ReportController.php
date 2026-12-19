<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
        ]);

        $from = $data['from'] ?? now()->toDateString();
        $to = $data['to'] ?? now()->toDateString();

        $queues = Queue::with(['patient', 'doctor'])
            ->whereBetween('queue_date', [$from, $to])
            ->when($data['doctor_id'] ?? null, fn ($query, $doctorId) => $query->where('doctor_id', $doctorId))
            ->orderBy('queue_date')
            ->orderBy('doctor_id')
            ->orderBy('queue_number')
            ->get();

        return view('reports.index', [
            'queues' => $queues,
            'doctors' => Doctor::orderBy('name')->get(),
            'from' => $from,
            'to' => $to,
            'doctorId' => $data['doctor_id'] ?? null,
            'summary' => $queues->groupBy('status')->map->count(),
        ]);
    }
}