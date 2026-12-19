<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use App\Services\CaptchaService;
use App\Services\QueueService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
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

    public function takeForm(CaptchaService $captcha): View
    {
        $today = QueueService::todayName();

        return view('public.take', [
            'today' => $today,
            'schedules' => Schedule::with('doctor')->where('day', $today)->get(),
            'captcha' => $captcha->generate(),
        ]);
    }

    public function captcha(CaptchaService $captcha): JsonResponse
    {
        return response()->json(['question' => $captcha->generate()]);
    }

    public function take(Request $request, QueueService $service, CaptchaService $captcha): RedirectResponse
    {
        $data = $request->validate([
            'nik' => ['required', 'digits:16'],
            'schedule_id' => ['required', 'exists:schedules,id'],
            'captcha' => ['required', 'numeric'],
        ]);

        if (! $captcha->verify($data['captcha'])) {
            return back()->withErrors(['captcha' => 'Jawaban captcha salah. Coba lagi.'])->withInput();
        }

        $patient = Patient::where('nik', $data['nik'])->first();

        if (! $patient) {
            return back()->withErrors(['nik' => 'NIK belum terdaftar. Silakan daftar dulu ke petugas.'])->withInput();
        }

        try {
            $queue = $service->take($patient->id, Schedule::findOrFail($data['schedule_id']));
        } catch (DomainException $e) {
            return back()->withErrors(['schedule_id' => $e->getMessage()])->withInput();
        }

        return redirect()->route('public.status', ['nik' => $patient->nik])
            ->with('success', "Berhasil! Nomor antreanmu: {$queue->queue_number}.");
    }
}