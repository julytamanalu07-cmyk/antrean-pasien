<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    private const DAYS = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];

    public function run(): void
    {
        $doctors = $this->seedDoctors();
        $patients = $this->seedPatients();
        $this->seedSchedules($doctors);
        $this->seedTodayQueues($patients);
    }

    private function seedDoctors()
    {
        return collect([
            ['dr. Budi Santoso', 'Anak', '081234567890'],
            ['dr. Siti Aminah', 'Umum', '081234567891'],
            ['dr. Rahmat Hidayat', 'Penyakit Dalam', '081234567892'],
            ['dr. Dewi Lestari', 'Gigi', '081234567893'],
            ['dr. Andika Putra', 'Mata', '081234567894'],
        ])->map(fn ($d) => Doctor::firstOrCreate(
            ['name' => $d[0]],
            ['specialization' => $d[1], 'phone' => $d[2]]
        ));
    }

    private function seedPatients()
    {
        $names = [
            'Rina Marlina', 'Joko Widodo Putra', 'Sari Wulandari', 'Agus Setiawan',
            'Maya Anggraini', 'Dimas Prakoso', 'Lina Kurniawati', 'Fajar Nugroho',
            'Putri Handayani', 'Eko Prasetyo', 'Nadia Safitri', 'Rizky Ramadhan',
        ];

        return collect($names)->map(function ($name, $index) {
            $number = $index + 1;

            return Patient::firstOrCreate(
                ['nik' => '3171000000' . str_pad($number, 6, '0', STR_PAD_LEFT)],
                [
                    'name' => $name,
                    'birth_date' => now()->subYears(20 + $number)->toDateString(),
                    'phone' => '0812000000' . str_pad($number, 2, '0', STR_PAD_LEFT),
                    'address' => 'Jl. Contoh No. ' . $number . ', Jakarta',
                ]
            );
        });
    }

    private function seedSchedules($doctors): void
    {
        foreach ($doctors as $doctor) {
            foreach (self::DAYS as $day) {
                Schedule::firstOrCreate(
                    ['doctor_id' => $doctor->id, 'day' => $day],
                    ['start_time' => '08:00', 'end_time' => '12:00', 'quota' => 20]
                );
            }
        }
    }

    private function seedTodayQueues($patients): void
    {
        $today = self::DAYS[now()->dayOfWeekIso];
        $date = now()->toDateString();

        $schedules = Schedule::where('day', $today)->take(3)->get();
        $statuses = ['selesai', 'dipanggil', 'menunggu', 'menunggu'];

        foreach ($schedules as $scheduleIndex => $schedule) {
            foreach ($statuses as $number => $status) {
                $patient = $patients[($scheduleIndex * 4 + $number) % $patients->count()];

                Queue::firstOrCreate(
                    [
                        'schedule_id' => $schedule->id,
                        'queue_date' => $date,
                        'queue_number' => $number + 1,
                    ],
                    [
                        'patient_id' => $patient->id,
                        'doctor_id' => $schedule->doctor_id,
                        'status' => $status,
                    ]
                );
            }
        }
    }
}