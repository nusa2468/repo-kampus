<?php

namespace App\Models\Academic;

use CodeIgniter\Model;

class GradingModel extends Model
{
    protected $table            = 'acad_gradings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    
    // Sesuai dengan struktur tabel terbaru di migrasi
    protected $allowedFields    = [
        'krs_id', 
        'score_presence', 
        'score_task_1', 
        'score_task_2', 
        'score_task_3', 
        'score_task_4', 
        'score_task_5',
        'score_mid', 
        'score_final', 
        'total_score'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Ambil Detail Nilai berdasarkan ID KRS
     * @param int $krsId
     * @return array|null
     */
    public function getByKrs($krsId)
    {
        return $this->where('krs_id', $krsId)->first();
    }

    /**
     * Hitung Total Score Berdasarkan Bobot
     * Helper function untuk kalkulasi di controller sebelum save
     */
    public function calculateTotal($presence, $tasks, $mid, $final, $weights)
    {
        // $tasks adalah array nilai tugas [t1, t2, t3, t4, t5]
        // $weights adalah array ['presence'=>10, 'task'=>20, 'mid'=>30, 'final'=>40]
        
        // 1. Hitung Rata-rata Tugas (Abaikan nilai 0 jika kebijakan membolehkan, tapi standar biasanya dibagi jumlah tugas yang ada/wajib)
        // Di sini kita asumsikan rata-rata dari tugas yang diinput (non-null/non-zero) atau fix bagi 5 tergantung kebijakan.
        // Untuk aman, kita ambil rata-rata dari inputan yang ada.
        $taskSum = array_sum($tasks);
        $taskCount = count(array_filter($tasks, fn($val) => $val > 0)); 
        $taskAvg = $taskCount > 0 ? $taskSum / $taskCount : 0;
        
        // Atau jika kebijakan: Rata-rata dari total 5 slot (div 5)
        // $taskAvg = $taskSum / 5; 

        $total = ($presence * ($weights['presence']/100)) + 
                 ($taskAvg * ($weights['task']/100)) + 
                 ($mid * ($weights['mid']/100)) + 
                 ($final * ($weights['final']/100));

        return round($total, 2);
    }
}