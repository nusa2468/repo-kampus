<?php

namespace App\Models\Academic;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table            = 'acad_krs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    
    protected $allowedFields    = [
        'student_id', 'schedule_id', 'acad_year_id',
        'approval_status', 'grade_letter', 'grade_point', 'is_published'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Mendapatkan daftar KRS mahasiswa per semester tertentu (Portal Mahasiswa)
     */
    public function getStudentKrs($studentId, $yearId)
    {
        return $this->select('
                    acad_krs.*, 
                    ls.name as subject_name, ls.code as subject_code, ls.credits as sks, 
                    sch.class_name, sch.day, sch.start_time, sch.end_time, 
                    he.name as lecturer_name,
                    ar.name as room_name
                ')
            ->join('acad_schedules sch', 'sch.id = acad_krs.schedule_id')
            ->join('learning_subjects ls', 'ls.id = sch.subject_id')
            ->join('hr_employees he', 'he.id = sch.lecturer_id')
            ->join('asset_rooms ar', 'ar.id = sch.room_id', 'left')
            ->where('acad_krs.student_id', $studentId)
            ->where('acad_krs.acad_year_id', $yearId)
            ->findAll();
    }

    /**
     * Mendapatkan daftar Mahasiswa dalam satu Jadwal Kelas (Portal Dosen / Grading)
     * Mengambil data Mahasiswa + Nilai Akhir + Nilai Detail (Left Join ke acad_gradings)
     * Digunakan di Controller Grading::input
     */
    public function getStudentsBySchedule($scheduleId)
    {
        // PERBAIKAN: Menghapus komentar SQL '-- ...' di dalam string select agar tidak error
        return $this->select('
                acad_krs.id as krs_id, 
                acad_krs.student_id, 
                acad_krs.grade_letter, 
                acad_krs.grade_point, 
                acad_krs.is_published,
                s.nim, 
                s.name as student_name,
                g.id as grading_id,
                g.score_presence, 
                g.score_task_1, g.score_task_2, g.score_task_3, g.score_task_4, g.score_task_5,
                g.score_mid, 
                g.score_final, 
                g.total_score
            ')
            ->join('std_students s', 's.id = acad_krs.student_id')
            // Left Join agar mahasiswa yang belum punya detail nilai tetap muncul
            ->join('acad_gradings g', 'g.krs_id = acad_krs.id', 'left') 
            ->where('acad_krs.schedule_id', $scheduleId)
            ->orderBy('s.nim', 'ASC')
            ->findAll();
    }
}