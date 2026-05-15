<?php

namespace App\Models\Learning;

use CodeIgniter\Model;

class QuestionBankModel extends Model
{
    protected $table            = 'learning_question_banks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    
    // PERBAIKAN PENTING: Tambahkan 'rps_detail_id' agar sistem mengizinkan 
    // pembuatan bank soal otomatis dari form RPS
    protected $allowedFields    = [
        'subject_id', 
        'rps_detail_id', 
        'title', 
        'description', 
        'type', 
        'created_by', 
        'is_active'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Ambil daftar Bank Soal beserta Nama Mata Kuliah
     */
    public function getBanksWithSubject()
    {
        return $this->select('learning_question_banks.*, ls.name as subject_name, ls.code as subject_code, u.fullname as creator_name')
                    ->join('learning_subjects ls', 'ls.id = learning_question_banks.subject_id', 'left')
                    ->join('users u', 'u.id = learning_question_banks.created_by', 'left')
                    ->orderBy('learning_question_banks.created_at', 'DESC');
    }
}