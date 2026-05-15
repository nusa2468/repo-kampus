<?php 

namespace App\Models\Student;

use CodeIgniter\Model;

class StudentModel extends Model {
    protected $table = 'std_students';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        'user_id', 'prodi_id', 
        'nim', 'name', 'nik', 'gender', 'birth_place', 'birth_date', 
        'religion', 'mother_name', 
        'entry_year', 'entry_period', 'registration_type', 
        'status', 'current_semester', 'email', 'phone', 'photo',
        'thesis_title', 'graduation_date', 'diploma_number'
    ];
    
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    /**
     * Mendapatkan Data Mahasiswa dengan Filter
     * @param int|null $prodiId
     * @param string|null $status
     * @param string|null $keyword
     * @param int|null $angkatan
     */
    public function getStudentsFiltered($prodiId = null, $status = null, $keyword = null, $angkatan = null) {
        $builder = $this->select('std_students.*, org_programs.name as prodi_name, org_programs.level as prodi_level')
                        ->join('org_programs', 'org_programs.id = std_students.prodi_id', 'left');
        
        if ($prodiId) $builder->where('std_students.prodi_id', $prodiId);
        if ($status) $builder->where('std_students.status', $status);
        if ($angkatan) $builder->where('std_students.entry_year', $angkatan); // Filter Angkatan
        
        if ($keyword) {
            $builder->groupStart()
                    ->like('std_students.name', $keyword)
                    ->orLike('std_students.nim', $keyword)
                    ->groupEnd();
        }

        return $builder->orderBy('entry_year', 'DESC')->orderBy('name', 'ASC');
    }

    /**
     * Mendapatkan Detail Mahasiswa Lengkap (Termasuk Fakultas)
     */
    public function getStudentDetail($id) {
        return $this->select('std_students.*, org_programs.name as prodi_name, org_programs.level as prodi_level, org_faculties.name as faculty_name')
                    ->join('org_programs', 'org_programs.id = std_students.prodi_id', 'left')
                    // Asumsi: org_programs memiliki foreign key faculty_id
                    ->join('org_faculties', 'org_faculties.id = org_programs.faculty_id', 'left')
                    ->where('std_students.id', $id)
                    ->first();
    }
}