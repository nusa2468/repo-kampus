<?php 

namespace App\Models\Learning;

use CodeIgniter\Model;

class SubjectModel extends Model 
{
    protected $table            = 'learning_subjects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // PERBAIKAN: Menambahkan 'education_type', 'level', Rincian SKS, dan Field SN-DIKTI terbaru
    protected $allowedFields    = [
        'curriculum_id', 
        'prodi_id', 
        'code', 
        'name', 
        'credits', 
        'credits_theory',     
        'credits_practicum',  
        'credits_field',      
        'semester', 
        'subject_group',      // <-- TAMBAHAN BARU (Standar SN-DIKTI)
        'cpl_reference',      // <-- TAMBAHAN BARU (Pemetaan CPL)
        'category', 
        'education_type', 
        'level', 
        'description'
    ];
    
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
    
    /**
     * Mengambil daftar mata kuliah beserta nama kurikulum dan nama prodinya.
     * Mengembalikan $this agar bisa di-chain dengan ->paginate() atau ->findAll()
     */
    public function getSubjectsWithCurriculum($prodiId = null, $level = null) 
    {
        $this->select('
                learning_subjects.*, 
                learning_curriculums.name as kurikulum, 
                org_programs.name as prodi_name, 
                org_programs.level as prodi_level
            ')
            // Menggunakan LEFT JOIN agar mata kuliah umum (tanpa prodi/kurikulum spesifik) tetap terbaca
            ->join('learning_curriculums', 'learning_curriculums.id = learning_subjects.curriculum_id', 'left')
            ->join('org_programs', 'org_programs.id = learning_subjects.prodi_id', 'left');

        if (!empty($prodiId)) {
            $this->where('learning_subjects.prodi_id', $prodiId);
        }

        if (!empty($level)) {
            $this->where('org_programs.level', $level);
        }

        // Pengurutan ganda agar rapi berdasarkan Prodi -> Semester -> Kode MK
        $this->orderBy('org_programs.name', 'ASC')
             ->orderBy('learning_subjects.semester', 'ASC')
             ->orderBy('learning_subjects.code', 'ASC');

        return $this; 
    }
}