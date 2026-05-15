<?php

namespace App\Models\PMB;

use CodeIgniter\Model;

class CommissionConfigModel extends Model
{
    protected $table            = 'pmb_commission_configs';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'base_fee', 'wave_1_bonus', 'wave_2_bonus', 
        'target_3_bonus', 'target_5_bonus', 'target_10_bonus', 'progressive_bonus', 
        'updated_at'
    ];

    /**
     * Ambil konfigurasi tunggal (karena hanya ada 1 row setting)
     */
    public function getConfig()
    {
        return $this->first() ?: [
            'base_fee' => 0, 'wave_1_bonus' => 0, 'wave_2_bonus' => 0,
            'target_3_bonus' => 0, 'target_5_bonus' => 0, 'target_10_bonus' => 0, 'progressive_bonus' => 0
        ];
    }
}