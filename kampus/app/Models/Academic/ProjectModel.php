<?php

namespace App\Models\Academic;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table            = 'acad_final_projects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'student_id', 'prodi_id', 'type', 'title', 'company_name', 
        'status', 'advisor_1_id', 'advisor_2_id', 'sk_number'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $deletedField  = 'deleted_at';

    /**
     * Mengambil daftar tugas akhir dengan detail mahasiswa dan pembimbing
     */
    public function getProjectsFull($prodiId = null, $status = null)
    {
        $builder = $this->select('
                acad_final_projects.*,
                s.nim, s.name as student_name,
                p.name as prodi_name, p.code as prodi_code,
                e1.name as advisor1_name, e1.name_prefix as adv1_pre, e1.name_suffix as adv1_suf,
                e2.name as advisor2_name, e2.name_prefix as adv2_pre, e2.name_suffix as adv2_suf
            ')
            ->join('std_students s', 's.id = acad_final_projects.student_id')
            ->join('org_programs p', 'p.id = s.prodi_id', 'left')
            ->join('hr_employees e1', 'e1.id = acad_final_projects.advisor_1_id', 'left')
            ->join('hr_employees e2', 'e2.id = acad_final_projects.advisor_2_id', 'left');

        if ($prodiId) {
            $builder->where('s.prodi_id', $prodiId);
        }

        if ($status) {
            $builder->where('acad_final_projects.status', $status);
        }

        return $builder->orderBy('acad_final_projects.created_at', 'DESC');
    }
}