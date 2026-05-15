<?php

namespace App\Models\Learning;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table            = 'learning_questions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    
    // PERBAIKAN PENTING: Tambahkan 'question_type' dan 'essay_answer'
    protected $allowedFields    = [
        'bank_id', 
        'question_type', // <-- WAJIB: Untuk membedakan Pilihan Ganda (PG) & Esai
        'question_text', 
        'option_a', 
        'option_b', 
        'option_c', 
        'option_d', 
        'option_e', 
        'correct_answer', 
        'essay_answer',  // <-- WAJIB: Untuk menyimpan kunci jawaban Esai/Tugas
        'difficulty'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}