<?php

namespace App\Models\Institution;

use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table            = 'org_units';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true; // Karena di migration ada deleted_at
    protected $protectFields    = true;
    
    // Kolom yang diizinkan untuk diisi (fillable)
    protected $allowedFields    = [
        'university_id',
        'parent_id',
        'code',
        'name',
        'type',
        'sequence'
    ];

    // Pengaturan format tanggal otomatis (Timestamps)
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // (Opsional) Method tambahan untuk mengambil hirarki unit (jika diperlukan)
    public function getUnitsWithParent()
    {
        return $this->select('org_units.*, parent.name as parent_name')
                    ->join('org_units as parent', 'parent.id = org_units.parent_id', 'left')
                    ->orderBy('org_units.sequence', 'ASC')
                    ->findAll();
    }
}