<?php

namespace App\Models\Academic;

use CodeIgniter\Model;

class ScheduleModel extends Model
{
    protected $table            = 'acad_schedules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    
    // Penambahan field bobot nilai (Grading Weights) dan prodi_id
    protected $allowedFields    = [
        'acad_year_id', 'prodi_id', 'subject_id', 'lecturer_id', 'room_id', 
        'class_name', 'day', 'start_time', 'end_time', 'quota',
        'weight_presence', 'weight_task', 'weight_mid', 'weight_final'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Mengembalikan Builder (Query Object) agar bisa di-chain di Controller
     * Dilengkapi relasi tabel yang lengkap dan sorting Hari yang cerdas.
     */
    public function getSchedulesBuilder($yearId = null, $prodiId = null)
    {
        $builder = $this->select('
                    acad_schedules.*, 
                    ls.code as subject_code, ls.name as subject_name, ls.credits as sks, ls.semester as mk_semester,
                    emp.name as lecturer_name, 
                    ar.name as room_name, ar.code as room_code,
                    ay.name as year_name, ay.semester as year_semester,
                    op.name as prodi_name, op.code as prodi_code, op.level as prodi_level
                ')
                ->join('learning_subjects ls', 'ls.id = acad_schedules.subject_id')
                ->join('hr_employees emp', 'emp.id = acad_schedules.lecturer_id', 'left')
                ->join('asset_rooms ar', 'ar.id = acad_schedules.room_id', 'left')
                ->join('acad_years ay', 'ay.id = acad_schedules.acad_year_id')
                ->join('org_programs op', 'op.id = ls.prodi_id', 'left');

        // Filter Tahun Akademik
        if (!empty($yearId)) {
            $builder->where('acad_schedules.acad_year_id', $yearId);
        }
        
        // Filter Program Studi
        if (!empty($prodiId)) {
            $builder->where('ls.prodi_id', $prodiId);
        }

        // Pengurutan ganda: Tahun -> Jenjang -> Prodi -> Semester -> Hari (Senin-Minggu) -> Jam
        return $builder->orderBy('ay.name', 'DESC')
                       ->orderBy('op.level', 'ASC')
                       ->orderBy('op.name', 'ASC')
                       ->orderBy('ls.semester', 'ASC')
                       ->orderBy('FIELD(acad_schedules.day, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu")')
                       ->orderBy('acad_schedules.start_time', 'ASC');
    }

    /**
     * Alias untuk mengembalikan Builder (Mendukung Controller Schedules yang sudah ada)
     */
    public function getFullSchedules($yearId = null, $prodiId = null) 
    {
        return $this->getSchedulesBuilder($yearId, $prodiId);
    }

    /**
     * Mengembalikan Data Array (Sudah dieksekusi)
     * Sangat berguna untuk dropdown filter atau modul Grading di masa depan.
     */
    public function getSchedulesFull($yearId = null, $prodiId = null) 
    {
        return $this->getSchedulesBuilder($yearId, $prodiId)->findAll();
    }

    /**
     * Mengambil satu baris detail jadwal spesifik
     */
    public function getScheduleDetail($id) 
    {
        return $this->getSchedulesBuilder()->where('acad_schedules.id', $id)->first();
    }

    /* * CATATAN ARSITEKTUR:
     * Fungsi deployTemplate() telah DIHAPUS dari Model ini.
     * Sesuai arsitektur "World-Class LMS", fitur inisiasi kelas tidak lagi mem-push tugas
     * dummy secara membabi buta. Tugas dan Kuis secara cerdas ditarik (Sync) dari Master 
     * Bank Soal di Controller App\Controllers\Elearning\Classroom::syncMasterData().
     */
}