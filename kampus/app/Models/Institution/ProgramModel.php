<?php 

namespace App\Models\Institution;

use CodeIgniter\Model;

class ProgramModel extends Model 
{
    protected $table            = 'org_programs';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true; // Keamanan ekstra CI4
    
    // PERBAIKAN: Menambahkan 'sequence' sesuai struktur Migration terbaru
    protected $allowedFields    = [
        'department_id', 'faculty_id', 'code', 'name', 'level', 'science_family', 
        'accreditation', 'establishment_sk_number', 'establishment_date', 
        'accreditation_sk_number', 'accreditation_date', 'accreditation_expiry_date',
        'sequence', 'is_active'
    ];
    
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true; 
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
    
    /**
     * Method 1: Untuk Pagination & Filter (Mengembalikan Builder)
     * Digunakan pada halaman Master Data (Tabel)
     */
    public function getProgramsFiltered($facultyId = null, $deptId = null, $keyword = null) 
    {
        $builder = $this->select('org_programs.*, org_faculties.name as faculty_name, org_departments.name as department_name')
                        ->join('org_faculties', 'org_faculties.id = org_programs.faculty_id', 'left')
                        ->join('org_departments', 'org_departments.id = org_programs.department_id', 'left');

        if ($facultyId) $builder->where('org_programs.faculty_id', $facultyId);
        if ($deptId) $builder->where('org_programs.department_id', $deptId);
        
        if ($keyword) {
            $builder->groupStart()
                    ->like('org_programs.name', $keyword)
                    ->orLike('org_programs.code', $keyword)
                    ->groupEnd();
        }

        // Terapkan urutan berjenjang: D3 -> D4 -> S1 dst.. lalu sesuai abjad
        return $builder->orderBy('org_programs.level', 'ASC')->orderBy('org_programs.name', 'ASC');
    }

    /**
     * Method 2: Untuk Dropdown List (Mengembalikan Array Result)
     * Digunakan pada Modul Jadwal, Modul Mahasiswa, KRS, dll.
     */
    public function getProgramsFull() 
    {
        return $this->select('org_programs.*, org_faculties.name as faculty_name')
                    ->join('org_faculties', 'org_faculties.id = org_programs.faculty_id', 'left')
                    ->orderBy('org_programs.level', 'ASC')
                    ->orderBy('org_programs.name', 'ASC')
                    ->findAll();
    }
}