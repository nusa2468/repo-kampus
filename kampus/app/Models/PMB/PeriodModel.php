<?php

namespace App\Models\PMB;

use CodeIgniter\Model;

class PeriodModel extends Model
{
    protected $table            = 'pmb_periods';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['name', 'start_date', 'end_date', 'is_active', 'description'];
    protected $useTimestamps    = true;

    public function getActive()
    {
        return $this->where('is_active', 1)->first();
    }
}