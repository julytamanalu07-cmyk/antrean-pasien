<?php

namespace App\Services;

use App\Models\Queue;
use App\Models\Schedule;
use DomainException;
use Illuminate\Support\Facades\DB;

class QueueService
{
    public const DAYS = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];

    public static function todayName(): string
    {
        return self::DAYS[now()->dayOfWeekIso];
    }

    public function take(int $patientId, Schedule $schedule): Queue
    {
        if ($schedule->day !== self::todayName()) {
            throw new DomainException('Jadwal ini bukan untuk hari ini.');
        }

        return DB::transaction(function () use ($patientId, $schedule) {
            Schedule::whereKey($schedule->id)->lockForUpdate()->first();

            $date = now()->toDateString();
            $base = Queue::where('schedule_id', $schedule->id)->where('queue_date', $date);

            $alreadyTaken = (clone $base)
                ->where('patient_id', $patientId)
                ->where('status', '!=', 'batal')
                ->exists();

            if ($alreadyTaken) {
                throw new DomainException('Pasien sudah punya antrean di jadwal ini hari ini.');
            }

            $activeCount = (clone $base)->where('status', '!=', 'batal')->count();

            if ($activeCount >= $schedule->quota) {
                throw new DomainException('Kuota jadwal ini sudah penuh.');
            }

            return Queue::create([
                'patient_id' => $patientId,
                'doctor_id' => $schedule->doctor_id,
                'schedule_id' => $schedule->id,
                'queue_number' => ((clone $base)->max('queue_number') ?? 0) + 1,
                'queue_date' => $date,
                'status' => 'menunggu',
            ]);
        });
    }
}