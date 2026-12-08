<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\ClassSchedule;
use App\Models\OriginArea;
use App\Models\TravelProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClassScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $originIds = OriginArea::query()->pluck('id', 'slug');
        $buildingIds = Building::query()->pluck('id', 'code');

        $students = [
            [
                'email' => 'mahasiswa@upnvj.ac.id',
                'name' => 'Mahasiswa Demo UPNVJ',
                'origin_slug' => 'cinere',
                'vehicle_mode' => 'motor',
                'buffer_minutes' => 15,
            ],
            [
                'email' => '2510512056@mahasiswa.upnvj.ac.id',
                'name' => 'Rafael Christian Pramuditya',
                'origin_slug' => 'depok-margonda',
                'vehicle_mode' => 'motor',
                'buffer_minutes' => 20,
            ],
            [
                'email' => '2510512048@mahasiswa.upnvj.ac.id',
                'name' => 'Ahmad Nafis Ridho',
                'origin_slug' => 'fatmawati',
                'vehicle_mode' => 'mobil',
                'buffer_minutes' => 25,
            ],
            [
                'email' => '2510512005@mahasiswa.upnvj.ac.id',
                'name' => 'Ardaffa Ihsan Sulus',
                'origin_slug' => 'ciputat',
                'vehicle_mode' => 'motor',
                'buffer_minutes' => 15,
            ],
            [
                'email' => '2510512113@mahasiswa.upnvj.ac.id',
                'name' => 'Edwardus Jonathan Immanuel',
                'origin_slug' => 'pamulang',
                'vehicle_mode' => 'mobil',
                'buffer_minutes' => 20,
            ],
            [
                'email' => '2510512114@mahasiswa.upnvj.ac.id',
                'name' => 'Shabrina Hikmah Shafiyyah',
                'origin_slug' => 'lebak-bulus',
                'vehicle_mode' => 'motor',
                'buffer_minutes' => 10,
            ],
            [
                'email' => '2510512087@mahasiswa.upnvj.ac.id',
                'name' => 'Yohanes Steven Hasiolan',
                'origin_slug' => 'ragunan',
                'vehicle_mode' => 'motor',
                'buffer_minutes' => 15,
            ],
        ];

        $usersByEmail = [];

        foreach ($students as $student) {
            $user = User::query()->updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => 'password',
                ]
            );

            $usersByEmail[$student['email']] = $user;

            $originId = $originIds[$student['origin_slug']] ?? null;

            if ($originId !== null) {
                TravelProfile::query()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'origin_area_id' => $originId,
                        'vehicle_mode' => $student['vehicle_mode'],
                        'buffer_minutes' => $student['buffer_minutes'],
                    ]
                );
            }
        }

        $baseMonday = now()->next('Monday')->startOfDay();

        $demoWeeklyTemplate = [
            [0, '08:00:00', 'FIK', 'Pemrograman Web'],
            [0, '13:00:00', 'FEB', 'Sistem Informasi Manajemen'],
            [1, '08:00:00', 'FIK', 'Basis Data'],
            [1, '10:30:00', 'FISIP', 'Komunikasi Bisnis'],
            [2, '08:00:00', 'FIK', 'Rekayasa Perangkat Lunak'],
            [2, '13:30:00', 'FH', 'Etika Profesi TI'],
            [3, '08:30:00', 'FEB', 'Manajemen Proyek SI'],
            [3, '13:00:00', 'FK', 'Informatika Kesehatan'],
            [4, '08:00:00', 'FIK', 'Jaringan Komputer'],
            [4, '14:00:00', 'REKTORAT', 'Pendidikan Bela Negara'],
        ];

        $demoUser = $usersByEmail['mahasiswa@upnvj.ac.id'];

        for ($week = 0; $week < 3; $week++) {
            foreach ($demoWeeklyTemplate as [$dayOffset, $startTime, $buildingCode, $courseName]) {
                $buildingId = $buildingIds[$buildingCode] ?? null;

                if ($buildingId === null) {
                    continue;
                }

                $scheduleDate = $baseMonday->copy()->addDays(($week * 7) + $dayOffset)->toDateString();

                $this->upsertSchedule(
                    $demoUser->id,
                    $scheduleDate,
                    $startTime,
                    $buildingId,
                    $courseName
                );
            }
        }

        $otherSchedules = [
            ['2510512056@mahasiswa.upnvj.ac.id', 0, '08:00:00', 'FIK', 'Struktur Data & Algoritma'],
            ['2510512056@mahasiswa.upnvj.ac.id', 1, '10:00:00', 'FIK', 'Sistem Operasi'],
            ['2510512056@mahasiswa.upnvj.ac.id', 2, '13:00:00', 'FEB', 'Pengantar Akuntansi'],
            ['2510512056@mahasiswa.upnvj.ac.id', 4, '09:00:00', 'REKTORAT', 'Kewarganegaraan'],

            ['2510512048@mahasiswa.upnvj.ac.id', 0, '09:00:00', 'FEB', 'Ekonomi Mikro'],
            ['2510512048@mahasiswa.upnvj.ac.id', 1, '13:00:00', 'FEB', 'Statistika Bisnis'],
            ['2510512048@mahasiswa.upnvj.ac.id', 3, '08:00:00', 'FISIP', 'Sosiologi Ekonomi'],
            ['2510512048@mahasiswa.upnvj.ac.id', 4, '10:30:00', 'REKTORAT', 'Bahasa Indonesia'],

            ['2510512005@mahasiswa.upnvj.ac.id', 0, '08:30:00', 'FH', 'Hukum Perdata'],
            ['2510512005@mahasiswa.upnvj.ac.id', 2, '10:00:00', 'FH', 'Hukum Pidana'],
            ['2510512005@mahasiswa.upnvj.ac.id', 3, '13:30:00', 'FISIP', 'Ilmu Politik'],
            ['2510512005@mahasiswa.upnvj.ac.id', 4, '08:00:00', 'FH', 'Hukum Siber'],

            ['2510512113@mahasiswa.upnvj.ac.id', 0, '07:30:00', 'FK', 'Anatomi Dasar'],
            ['2510512113@mahasiswa.upnvj.ac.id', 1, '09:30:00', 'FK', 'Fisiologi Manusia'],
            ['2510512113@mahasiswa.upnvj.ac.id', 2, '14:00:00', 'FK', 'Biokimia Kedokteran'],
            ['2510512113@mahasiswa.upnvj.ac.id', 3, '10:00:00', 'REKTORAT', 'Pancasila'],

            ['2510512114@mahasiswa.upnvj.ac.id', 1, '08:00:00', 'FISIP', 'Hubungan Internasional'],
            ['2510512114@mahasiswa.upnvj.ac.id', 2, '10:30:00', 'FISIP', 'Teori Komunikasi'],
            ['2510512114@mahasiswa.upnvj.ac.id', 3, '15:00:00', 'FIK', 'Literasi Digital'],
            ['2510512114@mahasiswa.upnvj.ac.id', 4, '13:00:00', 'FEB', 'Kewirausahaan'],

            ['2510512087@mahasiswa.upnvj.ac.id', 0, '10:00:00', 'FIK', 'Interaksi Manusia & Komputer'],
            ['2510512087@mahasiswa.upnvj.ac.id', 1, '14:00:00', 'FH', 'Hukum Bisnis'],
            ['2510512087@mahasiswa.upnvj.ac.id', 2, '08:30:00', 'FK', 'Kesehatan Masyarakat'],
            ['2510512087@mahasiswa.upnvj.ac.id', 4, '11:00:00', 'FISIP', 'Metodologi Penelitian'],
        ];

        foreach ($otherSchedules as [$email, $dayOffset, $startTime, $buildingCode, $courseName]) {
            $user = $usersByEmail[$email] ?? null;
            $buildingId = $buildingIds[$buildingCode] ?? null;

            if ($user === null || $buildingId === null) {
                continue;
            }

            $scheduleDate = $baseMonday->copy()->addDays($dayOffset)->toDateString();

            $this->upsertSchedule(
                $user->id,
                $scheduleDate,
                $startTime,
                $buildingId,
                $courseName
            );
        }
    }

    private function upsertSchedule(
        int $userId,
        string $scheduleDate,
        string $startTime,
        int $buildingId,
        string $courseName
    ): void {
        $existing = ClassSchedule::query()
            ->where('user_id', $userId)
            ->whereDate('schedule_date', $scheduleDate)
            ->where('start_time', $startTime)
            ->first();

        if ($existing !== null) {
            $existing->update([
                'building_id' => $buildingId,
                'course_name' => $courseName,
            ]);

            return;
        }

        ClassSchedule::query()->create([
            'user_id' => $userId,
            'schedule_date' => $scheduleDate,
            'start_time' => $startTime,
            'building_id' => $buildingId,
            'course_name' => $courseName,
        ]);
    }
}
