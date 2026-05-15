<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AcademicSeeder extends Seeder
{
    public function run()
    {
        $this->db->disableForeignKeyChecks();

        // 1. TAHUN AKADEMIK (acad_years)
        $years = [
            [
                'name'       => '2025/2026',
                'semester'   => 'Genap',
                'is_active'  => 0,
                'status'     => 'Selesai',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name'       => '2026/2027',
                'semester'   => 'Ganjil',
                'is_active'  => 1,
                'status'     => 'Berjalan',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('acad_years')->insertBatch($years);
        
        // Ambil ID Tahun yang aktif
        $activeYear = $this->db->table('acad_years')->where('is_active', 1)->get()->getRow();
        $activeYearId = $activeYear ? $activeYear->id : null;

        if ($activeYearId) {
            // 2. KALENDER AKADEMIK (acad_calendars)
            $calendars = [
                ['acad_year_id' => $activeYearId, 'event_name' => 'Registrasi Ulang', 'start_date' => '2026-08-01', 'end_date' => '2026-08-14', 'created_at' => date('Y-m-d H:i:s')],
                ['acad_year_id' => $activeYearId, 'event_name' => 'Pengisian KRS Online', 'start_date' => '2026-08-15', 'end_date' => '2026-08-30', 'created_at' => date('Y-m-d H:i:s')],
                ['acad_year_id' => $activeYearId, 'event_name' => 'Awal Perkuliahan', 'start_date' => '2026-09-01', 'end_date' => '2026-09-01', 'created_at' => date('Y-m-d H:i:s')],
                ['acad_year_id' => $activeYearId, 'event_name' => 'Ujian Tengah Semester', 'start_date' => '2026-10-20', 'end_date' => '2026-10-31', 'created_at' => date('Y-m-d H:i:s')],
                ['acad_year_id' => $activeYearId, 'event_name' => 'Ujian Akhir Semester', 'start_date' => '2026-12-15', 'end_date' => '2026-12-30', 'created_at' => date('Y-m-d H:i:s')],
            ];
            $this->db->table('acad_calendars')->insertBatch($calendars);
        }

        // 3. AMBIL REFERENSI DATA DARI MODUL LAIN (SMART FALLBACK)
        // Jika data spesifik tidak ada, ambil baris pertama yang tersedia
        $student  = $this->db->table('std_students')->where('nim', '202361201001')->get()->getRow() ?? $this->db->table('std_students')->get()->getRow();
        $lecturer = $this->db->table('hr_employees')->where('type', 'Dosen')->get()->getRow();
        
        // POLMET: Gunakan MK Metalurgi (MET) atau Teknik Kimia Pengolahan (TKP)
        $subject  = $this->db->table('learning_subjects')->like('code', 'MET')->get()->getRow() ?? $this->db->table('learning_subjects')->get()->getRow();
        $room     = $this->db->table('asset_rooms')->get()->getRow();
        
        // POLMET: Gunakan Kode Prodi Teknologi Rekayasa Metalurgi (43401)
        $prodiMet = $this->db->table('org_programs')->where('code', '43401')->get()->getRow() ?? $this->db->table('org_programs')->get()->getRow();

        // 4. PENETAPAN DOSEN WALI (acad_advisor_assignments)
        if ($student && $lecturer) {
            $this->db->table('acad_advisor_assignments')->insert([
                'student_id'  => $student->id,
                'lecturer_id' => $lecturer->id,
                'assigned_at' => date('Y-m-d H:i:s'),
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        }

        // 5. JADWAL KULIAH (acad_schedules)
        $scheduleId = null;
        if ($subject && $lecturer && $activeYearId) {
            $this->db->table('acad_schedules')->insert([
                'acad_year_id' => $activeYearId,
                'prodi_id'     => $prodiMet ? $prodiMet->id : null,
                'subject_id'   => $subject->id,
                'lecturer_id'  => $lecturer->id,
                'room_id'      => $room ? $room->id : null,
                'class_name'   => 'Reguler A',
                'day'          => 'Senin',
                'start_time'   => '08:00:00',
                'end_time'     => '10:30:00',
                'quota'        => 40,
                
                // Konfigurasi Bobot Nilai (Total 100%)
                'weight_presence' => 10,
                'weight_task'     => 20,
                'weight_mid'      => 30,
                'weight_final'    => 40,

                'created_at'   => date('Y-m-d H:i:s')
            ]);
            $scheduleId = $this->db->insertID();

            // 6. KRS (acad_krs)
            $krsId = null;
            if ($student) {
                $this->db->table('acad_krs')->insert([
                    'student_id'      => $student->id,
                    'schedule_id'     => $scheduleId,
                    'acad_year_id'    => $activeYearId,
                    'approval_status' => 'Disetujui',
                    'grade_letter'    => 'A',
                    'grade_point'     => 4.00,
                    'is_published'    => 1,
                    'created_at'      => date('Y-m-d H:i:s')
                ]);
                $krsId = $this->db->insertID(); // Capture ID untuk Detail Nilai

                // 7. ABSENSI (acad_attendance)
                $attendances = [
                    [
                        'schedule_id'    => $scheduleId,
                        'student_id'     => $student->id,
                        'meeting_number' => 1,
                        'status'         => 'H',
                        'date'           => '2026-09-01',
                        'created_at'     => date('Y-m-d H:i:s')
                    ],
                    [
                        'schedule_id'    => $scheduleId,
                        'student_id'     => $student->id,
                        'meeting_number' => 2,
                        'status'         => 'H',
                        'date'           => '2026-09-08',
                        'created_at'     => date('Y-m-d H:i:s')
                    ]
                ];
                $this->db->table('acad_attendance')->insertBatch($attendances);
            
                // 11. DETAIL NILAI (acad_gradings)
                if ($krsId) {
                    $this->db->table('acad_gradings')->insert([
                        'krs_id'         => $krsId,
                        'score_presence' => 100.00, // Hadir terus
                        'score_task_1'   => 85.00,
                        'score_task_2'   => 90.00,
                        'score_task_3'   => 88.00,
                        'score_task_4'   => 0.00,
                        'score_task_5'   => 0.00,
                        'score_mid'      => 85.00, // UTS
                        'score_final'    => 92.00, // UAS
                        'total_score'    => 90.5,  // Contoh kalkulasi
                        'created_at'     => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }

        // 8. TUGAS AKHIR & PKL (acad_final_projects)
        // Diupdate sesuai konteks industri metalurgi/smelter
        if ($student) {
            $this->db->table('acad_final_projects')->insert([
                'student_id'    => $student->id,
                'prodi_id'      => $student->prodi_id ?? ($prodiMet ? $prodiMet->id : null),
                'type'          => 'Skripsi',
                'title'         => 'Optimasi Konsentrasi Pelarut Asam Sulfat pada Proses Leaching Bijih Tembaga di Smelter PT Mineral Corp',
                'status'        => 'Proses', // Sesuai ENUM Migrasi
                'advisor_1_id'  => $lecturer ? $lecturer->id : null,
                'created_at'    => date('Y-m-d H:i:s')
            ]);
            $projectId = $this->db->insertID();

            // 9. LOG BIMBINGAN (acad_project_logs)
            $this->db->table('acad_project_logs')->insert([
                'project_id' => $projectId,
                'date'       => date('Y-m-d'),
                'discussion' => 'Konsultasi Bab 1: Latar Belakang dan Rumusan Masalah. Mohon perbaiki variabel suhu reaksi.',
                'status'     => 'Approved',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        // 10. YUDISIUM & WISUDA (acad_graduations)
        $gradStudent = $this->db->table('std_students')->where('nim', '202062201050')->get()->getRow() ?? $this->db->table('std_students')->orderBy('id', 'DESC')->get()->getRow();
        
        if ($gradStudent) {
            $this->db->table('acad_graduations')->insert([
                'student_id'      => $gradStudent->id,
                'prodi_id'        => $gradStudent->prodi_id ?? null,
                'yudisium_date'   => '2024-08-30',
                'graduation_date' => '2024-09-15',
                'diploma_number'  => 'DN-031001-2024-0050',
                'total_credits'   => 144,
                'gpa'             => 3.85,
                'predicate'       => 'Cum Laude',
                'created_at'      => date('Y-m-d H:i:s')
            ]);
        }

        $this->db->enableForeignKeyChecks();
    }
}