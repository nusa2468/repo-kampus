<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\Student\StudentModel;
use App\Models\Academic\KrsModel;

class Transcript extends BaseController
{
    protected $db;
    protected $studentModel;
    protected $krsModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->studentModel = new StudentModel();
        $this->krsModel = new KrsModel();
        helper(['number', 'date', 'url', 'form']);
    }

    public function index()
    {
        $userId = session()->get('userId');
        $role = session()->get('role');

        // --- 1. AMBIL DATA MAHASISWA ---
        $student = null;
        if ($role === 'mahasiswa') {
            $student = $this->db->table('std_students')
                ->select('std_students.*, org_programs.name as prodi_name, org_faculties.name as faculty_name')
                ->join('org_programs', 'org_programs.id = std_students.prodi_id', 'left')
                ->join('org_faculties', 'org_faculties.id = org_programs.faculty_id', 'left')
                ->where('std_students.user_id', $userId)
                ->get()->getRowArray();
        } else {
            // Mode Admin/Dosen
            $studentId = $this->request->getGet('student_id');
            $builder = $this->db->table('std_students')
                ->select('std_students.*, org_programs.name as prodi_name, org_faculties.name as faculty_name')
                ->join('org_programs', 'org_programs.id = std_students.prodi_id', 'left')
                ->join('org_faculties', 'org_faculties.id = org_programs.faculty_id', 'left');

            if ($studentId) {
                $student = $builder->where('std_students.id', $studentId)->get()->getRowArray();
            } else {
                $student = $builder->limit(1)->get()->getRowArray();
            }
        }

        if (!$student) {
            return redirect()->to('/dashboard')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        // --- 2. KONFIGURASI FILTER & MODE ---
        $type = $this->request->getGet('type') ?? 'official'; // 'official' atau 'temporary'
        $startSem = $this->request->getGet('start_sem');
        $endSem = $this->request->getGet('end_sem');
        $printMode = $this->request->getGet('print') === 'true';

        $transcripts = [];
        
        // --- 3. LOGIKA PENGAMBILAN DATA BERDASARKAN TIPE ---
        
        if ($type === 'temporary') {
            // === MODE TRANSKRIP SEMENTARA (100% KURIKULUM) ===
            // Ambil semua MK dari kurikulum Prodi + MKWU (Wajib Nasional)
            // Lalu LEFT JOIN dengan nilai mahasiswa
            
            $builder = $this->db->table('learning_subjects ls')
                ->select('
                    ls.code as subject_code,
                    ls.name as subject_name,
                    ls.credits as sks,
                    ls.semester as target_semester,
                    k.grade_letter,
                    k.grade_point,
                    ay.name as year_taken
                ')
                // Logika Join Nilai: Cari nilai terbaik jika ada pengulangan (MAX)
                // Disini kita join simple ke subquery atau join langsung ke KRS yang sudah dipublish
                ->join('acad_schedules sch', 'sch.subject_id = ls.id', 'left')
                ->join('acad_krs k', 'k.schedule_id = sch.id AND k.student_id = ' . $this->db->escape($student['id']) . ' AND k.is_published = 1', 'left')
                ->join('acad_years ay', 'ay.id = k.acad_year_id', 'left');

            // Filter Mata Kuliah berdasarkan Prodi Mahasiswa atau MK Umum
            $builder->groupStart()
                    ->where('ls.prodi_id', $student['prodi_id'])
                    ->orWhere('ls.prodi_id', null) // MKWU / Universitas
                    ->groupEnd();

            // Filter Rentang Semester (Berdasarkan Semester Paket MK)
            if ($startSem) {
                $builder->where('ls.semester >=', $startSem);
            }
            if ($endSem) {
                $builder->where('ls.semester <=', $endSem);
            }

            // Group By Subject agar jika mahasiswa mengulang, tidak muncul double baris (ambil yg ada nilai atau null)
            // Catatan: Logic deduping nilai terbaik idealnya lebih kompleks, ini versi simplifikasi
            $builder->groupBy('ls.id'); 
            
            $transcripts = $builder->orderBy('ls.semester', 'ASC')
                                   ->orderBy('ls.code', 'ASC')
                                   ->get()->getResultArray();

        } else {
            // === MODE TRANSKRIP NILAI (OFFICIAL - HANYA YANG DIAMBIL) ===
            $transcripts = $this->db->table('acad_krs k')
                ->select('
                    ls.code as subject_code,
                    ls.name as subject_name,
                    ls.credits as sks,
                    ls.semester as target_semester,
                    k.grade_letter,
                    k.grade_point,
                    ay.name as year_taken,
                    ay.semester as term
                ')
                ->join('acad_schedules s', 's.id = k.schedule_id')
                ->join('learning_subjects ls', 'ls.id = s.subject_id')
                ->join('acad_years ay', 'ay.id = k.acad_year_id')
                ->where('k.student_id', $student['id'])
                ->where('k.is_published', 1)
                ->orderBy('ay.id', 'ASC')
                ->orderBy('ls.code', 'ASC')
                ->get()->getResultArray();
        }

        // --- 4. KALKULASI IPK ---
        // IPK hanya dihitung dari mata kuliah yang SUDAH ada nilainya
        $totalSks = 0;
        $totalMutu = 0;
        $totalSksTaken = 0; // SKS yang sudah diambil (untuk Transkrip Sementara)

        foreach ($transcripts as $t) {
            // Cek apakah ada nilai angka (grade_point tidak null)
            if (isset($t['grade_point']) && is_numeric($t['grade_point'])) {
                $totalSks += $t['sks'];
                $totalMutu += ($t['sks'] * $t['grade_point']);
                $totalSksTaken += $t['sks'];
            }
        }
        
        $ipk = $totalSks > 0 ? $totalMutu / $totalSks : 0;

        // 5. Predikat
        $predikat = '-';
        if ($ipk >= 3.51) $predikat = 'Dengan Pujian (Cum Laude)';
        elseif ($ipk >= 3.01) $predikat = 'Sangat Memuaskan';
        elseif ($ipk >= 2.76) $predikat = 'Memuaskan';
        elseif ($ipk >= 2.00) $predikat = 'Cukup';

        $data = [
            'title'      => ($type == 'temporary' ? 'Transkrip Nilai Sementara' : 'Transkrip Nilai Akademik'),
            'student'    => $student,
            'transcripts'=> $transcripts,
            'ipk'        => $ipk,
            'totalSks'   => $totalSks, // Total SKS Lulus/Ada Nilai
            'totalMutu'  => $totalMutu,
            'predikat'   => $predikat,
            'printMode'  => $printMode,
            'type'       => $type,
            'startSem'   => $startSem,
            'endSem'     => $endSem,
            'isOwnData'  => ($role === 'mahasiswa')
        ];

        // Jika mode cetak
        if ($printMode) {
            return view('student/transcript_print', $data);
        }

        return view('student/transcript', $data);
    }
}