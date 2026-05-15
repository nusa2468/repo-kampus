<?php

namespace App\Models\Academic;

use CodeIgniter\Model;

class GraduationModel extends Model
{
    protected $table            = 'acad_graduations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'student_id', 'prodi_id', 'yudisium_date', 'graduation_date', 
        'diploma_number', 'total_credits', 'gpa', 'predicate'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $deletedField  = 'deleted_at';

    public function getGraduates($prodiId = null)
    {
        $builder = $this->select('acad_graduations.*, s.name as student_name, s.nim, s.photo, p.name as prodi_name')
                        ->join('std_students s', 's.id = acad_graduations.student_id')
                        ->join('org_programs p', 'p.id = s.prodi_id');

        if ($prodiId) {
            $builder->where('s.prodi_id', $prodiId);
        }

        return $builder->orderBy('graduation_date', 'DESC');
    }
}