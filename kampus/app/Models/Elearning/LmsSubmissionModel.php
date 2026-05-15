<?php

namespace App\Models\Elearning;

use CodeIgniter\Model;

class LmsSubmissionModel extends Model
{
    protected $table            = 'lms_submissions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true; // Keamanan ekstra
    
    protected $allowedFields    = [
        'assignment_id', 
        'student_id', 
        'file_path', 
        'link_url', 
        'submitted_at', 
        'score', 
        'feedback', 
        'status'
    ];
    
    /**
     * Helper: Cek apakah mahasiswa sudah mengumpulkan tugas ini
     * Berguna untuk View agar tombol "Kumpulkan" bisa berubah menjadi "Lihat Nilai"
     */
    public function hasSubmitted($assignmentId, $studentId) 
    {
        return $this->where('assignment_id', $assignmentId)
                    ->where('student_id', $studentId)
                    ->first();
    }
}