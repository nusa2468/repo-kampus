<?php

namespace App\Models\PMB;

use CodeIgniter\Model;

class ApplicantModel extends Model
{
    protected $table            = 'pmb_applicants';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    
    // UPDATE: Menambahkan field baru
    protected $allowedFields    = [
        'period_id', 'marketing_agent_id', 'registration_no', 
        'nik', 'name', 'email', 'phone', 'gender',
        'school_origin', 'graduation_year', 
        'prodi_choice_1', 'prodi_choice_2',
        'payment_proof', 'academic_document', // Dokumen Upload
        'status', 'score_test', 'notes'
    ];
    
    protected $useTimestamps    = true;
    protected $deletedField     = 'deleted_at';

    public function getApplicants($filter = [])
    {
        $builder = $this->select('
                        pmb_applicants.*, 
                        p1.name as prodi1_name, 
                        p2.name as prodi2_name, 
                        per.name as period_name, 
                        mag.code as agent_code, 
                        mag.name as agent_name
                    ')
                    ->join('org_programs p1', 'p1.id = pmb_applicants.prodi_choice_1')
                    ->join('org_programs p2', 'p2.id = pmb_applicants.prodi_choice_2', 'left')
                    ->join('pmb_periods per', 'per.id = pmb_applicants.period_id')
                    ->join('pmb_marketing_agents mag', 'mag.id = pmb_applicants.marketing_agent_id', 'left');
        
        if (isset($filter['keyword']) && $filter['keyword']) {
            $builder->groupStart()
                    ->like('pmb_applicants.name', $filter['keyword'])
                    ->orLike('pmb_applicants.registration_no', $filter['keyword'])
                    ->orLike('mag.code', $filter['keyword'])
                    ->groupEnd();
        }
        
        if (isset($filter['status']) && $filter['status']) {
            $builder->where('pmb_applicants.status', $filter['status']);
        }

        return $builder->orderBy('pmb_applicants.created_at', 'DESC');
    }
}