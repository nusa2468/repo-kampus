<?php 

namespace App\Models\Learning;

use CodeIgniter\Model;

class RpsModel extends Model 
{
    protected $table            = 'learning_rps';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Keamanan ekstra
    protected $protectFields    = true;
    
    // PASTIKAN 'subject_id' ADA DI SINI AGAR TIDAK DITOLAK CI4
    protected $allowedFields    = [
        'subject_id', 'semester_applied', 'cpl_prodi', 'cpmk', 
        'course_description', 'references', 'authorized_by', 'created_by', 'status'
    ];
    
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';

    /**
     * SMART QUERY: SINKRONISASI MATA KULIAH -> RPS
     * Mengambil SEMUA Mata Kuliah dari tabel subjects,
     * lalu JOIN ke tabel RPS untuk melihat statusnya (Ada/Belum).
     * SINKRON: Menarik data T-P-L dan subject_group
     */
    public function getAllSubjectsWithRpsStatus() 
    {
        $db = \Config\Database::connect();
        
        return $db->table('learning_subjects s')
                  ->select('
                        s.id as subject_id, 
                        s.code as mk_code, 
                        s.name as mk_name, 
                        s.credits as sks,
                        s.credits_theory, s.credits_practicum, s.credits_field,
                        s.subject_group,
                        s.semester as default_semester,
                        
                        r.id as rps_id, 
                        r.semester_applied, 
                        r.status as rps_status, 
                        r.updated_at as rps_date,
                        
                        u.fullname as dosen_name
                  ')
                  // PERBAIKAN PENTING:
                  // Tambahkan pengecekan r.deleted_at IS NULL agar RPS yang sudah dihapus tidak ikut terbaca
                  ->join('learning_rps r', 'r.subject_id = s.id AND r.deleted_at IS NULL', 'left')
                  ->join('users u', 'u.id = r.created_by', 'left')
                  ->where('s.deleted_at', null)
                  ->orderBy('s.semester', 'ASC') // Urutkan berdasarkan semester agar rapi
                  ->orderBy('s.code', 'ASC')
                  ->get()->getResultArray();
    }

    /**
     * Mengambil data lengkap sebuah RPS untuk halaman Detail
     * SINKRON: Menarik data CPL dan Rincian SKS dari master Mata Kuliah
     */
    public function getRpsFull($id) 
    {
        return $this->select('learning_rps.*, 
                              ls.name as mk_name, ls.code as mk_code, 
                              ls.credits as sks, ls.credits_theory, ls.credits_practicum, ls.credits_field,
                              ls.semester as semester, ls.subject_group, ls.cpl_reference as mk_cpl,
                              users.fullname as dosen_name')
                    ->join('learning_subjects ls', 'ls.id = learning_rps.subject_id')
                    ->join('users', 'users.id = learning_rps.created_by', 'left')
                    ->where('learning_rps.id', $id)
                    ->first();
    }
}