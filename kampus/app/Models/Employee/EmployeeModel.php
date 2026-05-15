<?php 

namespace App\Models\Employee;

use CodeIgniter\Model;

class EmployeeModel extends Model {
    protected $table = 'hr_employees';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        // Identitas
        'user_id', 'name_prefix', 'name', 'name_suffix', 'nik', 'gender', 
        'birth_place', 'birth_date', 'email_campus', 'phone_number',
        'photo', // PERBAIKAN: Field foto ditambahkan
        
        // Kepegawaian
        'type', 'status', 'employment_status', 
        
        // Akademik Dosen
        'nidn', 'homebase_id', 'functional_position', 'rank_group', 
        'structural_position', 
        
        // Kualifikasi
        'last_degree', 'last_institution', 'last_grad_year', 'expertise',
        
        // Tendik
        'job_position'
    ];
    
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    public function getEmployeesFiltered($type = null) {
        // Mengembalikan instance Model agar bisa di-chain dengan paginate() di Controller
        $builder = $this->select('hr_employees.*, org_programs.name as homebase_name')
                        ->join('org_programs', 'org_programs.id = hr_employees.homebase_id', 'left');
        
        if ($type) {
            $builder->where('hr_employees.type', $type);
        }
        
        return $builder->orderBy('name', 'ASC');
    }
    
    public function getEmployeeDetail($id) {
        return $this->select('hr_employees.*, org_programs.name as homebase_name')
                    ->join('org_programs', 'org_programs.id = hr_employees.homebase_id', 'left')
                    ->where('hr_employees.id', $id)
                    ->first();
    }
}