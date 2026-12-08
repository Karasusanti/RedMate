<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Competency;
use App\Models\DutySchedule;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class KegiatanQuizSeeder extends Seeder
{
    public function run(): void
    {
        $pelatih = User::where('role', 'pelatih')->first();
        $murids = User::where('role', 'murid')->orderBy('id')->get();

        if ($pelatih && $murids->isNotEmpty()) {
            $sesi1 = AttendanceSession::firstOrCreate(
                ['session_name' => 'Latihan Rutin Pertolongan Pertama'],
                [
                    'activity_type' => 'Latihan Rutin',
                    'activity_points' => 10,
                    'date' => now()->subDays(7)->toDateString(),
                    'location' => 'Lapangan SMK Wikrama Bogor',
                    'created_by' => $pelatih->id,
                ]
            );

            $sesi2 = AttendanceSession::firstOrCreate(
                ['session_name' => 'Diklat Materi Dasar Kepalangmerahan'],
                [
                    'activity_type' => 'Diklat / Pelantikan',
                    'activity_points' => 25,
                    'date' => now()->subDays(2)->toDateString(),
                    'location' => 'Aula Utama Wikrama',
                    'created_by' => $pelatih->id,
                ]
            );

            $statuses = ['present', 'present', 'excused', 'present', 'sick'];
            foreach ($murids as $idx => $murid) {
                Attendance::firstOrCreate(
                    ['session_id' => $sesi1->id, 'user_id' => $murid->id],
                    [
                        'status' => $statuses[$idx % count($statuses)],
                        'notes' => 'Tercatat oleh pelatih',
                        'recorded_at' => now()->subDays(7),
                    ]
                );
                Attendance::firstOrCreate(
                    ['session_id' => $sesi2->id, 'user_id' => $murid->id],
                    [
                        'status' => 'present',
                        'notes' => 'Hadir tepat waktu',
                        'recorded_at' => now()->subDays(2),
                    ]
                );
            }

            $kompetensiPP = Competency::whereHas('material', fn ($q) => $q->where('material_code', 'PMR-03'))->first();
            $kompetensiGerakan = Competency::whereHas('material', fn ($q) => $q->where('material_code', 'PMR-01'))->first();

            if ($kompetensiPP && $kompetensiGerakan) {
                $scores = [92, 86, 78, 84, 90];
                foreach ($murids as $idx => $murid) {
                    $score = $scores[$idx % count($scores)];
                    Assessment::firstOrCreate(
                        ['user_id' => $murid->id, 'competency_id' => $kompetensiPP->id],
                        [
                            'score' => $score,
                            'grade_predicate' => Assessment::calculatePredicate($score),
                            'feedback' => 'Teknik balut mitella rapi dan evaluasi DRCAB sesuai prosedur.',
                            'assessed_by' => $pelatih->id,
                            'date' => now()->subDays(2)->toDateString(),
                        ]
                    );
                }

                Assessment::firstOrCreate(
                    ['user_id' => $murids->first()->id, 'competency_id' => $kompetensiGerakan->id],
                    [
                        'score' => 95,
                        'grade_predicate' => Assessment::calculatePredicate(95),
                        'feedback' => 'Menguasai 7 Prinsip Dasar dan sejarah PMI dengan sangat baik.',
                        'assessed_by' => $pelatih->id,
                        'date' => now()->subDays(5)->toDateString(),
                    ]
                );
            }

            // Seed Jadwal Piket UKS & Upacara (tb_duty_schedules)
            $dutyRows = [
                [
                    'user' => $murids[0] ?? null,
                    'duty_type' => 'ceremony',
                    'duty_date' => now()->next('Monday')->toDateString(),
                    'start_time' => '06:45:00',
                    'end_time' => '08:00:00',
                    'post_assignment' => 'Pos Lapangan Utama (Sayap Kanan)',
                    'status' => 'scheduled',
                    'notes' => 'Siapkan tandu, oksigen portabel, dan kotak P3K upacara.',
                ],
                [
                    'user' => $murids[1] ?? $murids[0],
                    'duty_type' => 'ceremony',
                    'duty_date' => now()->next('Monday')->toDateString(),
                    'start_time' => '06:45:00',
                    'end_time' => '08:00:00',
                    'post_assignment' => 'Pos Lapangan Utama (Sayap Kiri)',
                    'status' => 'scheduled',
                    'notes' => 'Pendampingan peserta upacara dan koordinasi evakuasi ke UKS.',
                ],
                [
                    'user' => $murids[0] ?? null,
                    'duty_type' => 'infirmary',
                    'duty_date' => now()->addDays(1)->toDateString(),
                    'start_time' => '09:30:00',
                    'end_time' => '12:30:00',
                    'post_assignment' => 'Ruang UKS Lantai 1',
                    'status' => 'scheduled',
                    'notes' => 'Jaga istirahat 1 & 2, cek stok obat dan buku kunjungan UKS.',
                ],
                [
                    'user' => $murids[2] ?? $murids[0],
                    'duty_type' => 'infirmary',
                    'duty_date' => now()->subDays(1)->toDateString(),
                    'start_time' => '09:30:00',
                    'end_time' => '12:30:00',
                    'post_assignment' => 'Ruang UKS Lantai 1',
                    'status' => 'present',
                    'notes' => 'Bertugas dengan baik, 3 kunjungan siswa tercatat.',
                ],
                [
                    'user' => $murids[3] ?? $murids[0],
                    'duty_type' => 'infirmary',
                    'duty_date' => now()->addDays(2)->toDateString(),
                    'start_time' => '12:30:00',
                    'end_time' => '15:00:00',
                    'post_assignment' => 'Ruang UKS Lantai 1',
                    'status' => 'scheduled',
                    'notes' => 'Piket siang dan pengecekan kebersihan ranjang UKS.',
                ],
            ];

            foreach ($dutyRows as $row) {
                if (! $row['user']) {
                    continue;
                }

                DutySchedule::firstOrCreate(
                    [
                        'user_id' => $row['user']->id,
                        'duty_type' => $row['duty_type'],
                        'duty_date' => $row['duty_date'],
                    ],
                    [
                        'start_time' => $row['start_time'],
                        'end_time' => $row['end_time'],
                        'post_assignment' => $row['post_assignment'],
                        'status' => $row['status'],
                        'notes' => $row['notes'],
                        'created_by' => $pelatih->id,
                    ]
                );
            }
        }

        $materiPP = Material::where('material_code', 'PMR-03')->first();
        if ($materiPP && $pelatih) {
            $quiz = Quiz::firstOrCreate(
                ['token_code' => 'PMR2026'],
                [
                    'material_id' => $materiPP->id,
                    'title' => 'Evaluasi Dasar Pertolongan Pertama',
                    'description' => 'Ujian kompetensi teori dasar Pertolongan Pertama PMR Wira SMK Wikrama Bogor.',
                    'duration_minutes' => 15,
                    'passing_score' => 75,
                    'start_time' => now()->subMinutes(10),
                    'end_time' => now()->addHours(4),
                    'session_status' => 'ongoing',
                    'is_active' => true,
                    'created_by' => $pelatih->id,
                ]
            );

            if ($quiz->questions()->count() === 0) {
                $soalSet = [
                    [
                        'q' => 'Apa urutan penilaian dini pada korban tidak sadarkan diri menurut prosedur Pertolongan Pertama?',
                        'points' => 25,
                        'option_a' => 'DRCAB (Danger, Response, Circulation, Airway, Breathing)',
                        'option_b' => 'ABCD (Airway, Breathing, Circulation, Danger)',
                        'option_c' => 'RICE (Rest, Ice, Compression, Elevation)',
                        'option_d' => 'SOP (Standar Operasional Penolong)',
                        'correct_answer' => 'A',
                    ],
                    [
                        'q' => 'Langkah pertama yang paling tepat untuk menghentikan perdarahan luar yang aktif adalah?',
                        'points' => 25,
                        'option_a' => 'Menaburkan bubuk kopi pada luka',
                        'option_b' => 'Penekanan langsung pada sumber perdarahan dengan kasa steril',
                        'option_c' => 'Mengikat torniket sekuat mungkin di leher',
                        'option_d' => 'Membiarkan darah mengalir hingga berhenti sendiri',
                        'correct_answer' => 'B',
                    ],
                    [
                        'q' => 'Dalam teknik pembidaian patah tulang, bidai harus dipasang melewati?',
                        'points' => 25,
                        'option_a' => 'Tepat di bagian yang patah saja',
                        'option_b' => 'Satu sendi di atas bagian yang patah',
                        'option_c' => 'Dua sendi yang mengapit tulang yang patah',
                        'option_d' => 'Seluruh bagian tubuh korban',
                        'correct_answer' => 'C',
                    ],
                    [
                        'q' => 'Siapakah tokoh penggagas Gerakan Palang Merah Internasional setelah Pertempuran Solferino?',
                        'points' => 25,
                        'option_a' => 'Jean Henry Dunant',
                        'option_b' => 'Florence Nightingale',
                        'option_c' => 'Robert Baden-Powell',
                        'option_d' => 'Dr. Bahder Djohan',
                        'correct_answer' => 'A',
                    ],
                ];

                foreach ($soalSet as $s) {
                    Question::create([
                        'quiz_id' => $quiz->id,
                        'question_text' => $s['q'],
                        'option_a' => $s['option_a'],
                        'option_b' => $s['option_b'],
                        'option_c' => $s['option_c'],
                        'option_d' => $s['option_d'],
                        'correct_answer' => $s['correct_answer'],
                        'points' => $s['points'],
                    ]);
                }
            }
        }
    }
}
