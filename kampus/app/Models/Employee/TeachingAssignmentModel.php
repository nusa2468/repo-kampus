<?php 

namespace App\Models\Employee;

use CodeIgniter\Model;

class TeachingAssignmentModel extends Model 
{
    protected $table = 'hr_teaching_assignments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['employee_id', 'subject_id', 'academic_year', 'semester', 'class_name', 'sks_load'];

    /**
     * Mengambil riwayat mengajar dosen berdasarkan ID Pegawai
     */
    public function getAssignmentsByEmployee($empId) 
    {
        return $this->select('hr_teaching_assignments.*, learning_subjects.name as mk_name, learning_subjects.code as mk_code')
                    ->join('learning_subjects', 'learning_subjects.id = hr_teaching_assignments.subject_id')
                    ->where('employee_id', $empId)
                    ->orderBy('academic_year', 'DESC')
                    ->findAll();
    }
}