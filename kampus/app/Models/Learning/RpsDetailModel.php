<?php

namespace App\Models\Learning;

use CodeIgniter\Model;

class RpsDetailModel extends Model 
{
    protected $table            = 'learning_rps_details';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // PERBAIKAN PENTING: Tambahkan 'task_description' dan 'task_answer_key'
    protected $allowedFields    = [
        'rps_id', 
        'week_number', 
        'ability_final', 
        'learning_materials', 
        'methods', 
        'time_allocation', 
        'experience', 
        'assessment_criteria', 
        'bobot', 
        'attachment_file', 
        'attachment_link',
        'task_description', // <-- WAJIB ADA: Untuk menyimpan soal Esai/Tugas
        'task_answer_key'   // <-- WAJIB ADA: Untuk menyimpan kunci jawaban Esai
    ];

    protected $useTimestamps = false; // Detail RPS mengikuti timestamp Parent-nya

    public function getDetailsByRps($rpsId) 
    {
        return $this->where('rps_id', $rpsId)
                    ->orderBy('week_number', 'ASC')
                    ->findAll();
    }
}