<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        return view('dashboard', [
            'totalDoctors' => Doctor::count(),
            'totalPatients' => Patient::count(),
            'queuesToday' => Queue::where('queue_date', $today)->count(),
            'waitingToday' => Queue::where('queue_date', $today)->where('status', 'menunggu')->count(),
        ]);
    }
}