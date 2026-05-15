<?php 

namespace App\Models\Student;
use CodeIgniter\Model;

class StudentActivityModel extends Model {
    protected $table = 'std_semester_activities';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'academic_year', 'semester', 'status', 'ips', 'ipk', 'sks_semester', 'sks_total'];

    public function getActivities($studentId) {
        return $this->where('student_id', $studentId)
                    ->orderBy('academic_year', 'DESC')
                    ->orderBy('semester', 'DESC')
                    ->findAll();
    }
}