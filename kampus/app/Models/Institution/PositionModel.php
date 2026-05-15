<?php

namespace App\Models\Institution;

use CodeIgniter\Model;

class PositionModel extends Model
{
    protected $table            = 'org_positions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    
    // PERBAIKAN: Standarisasi return dan keamanan
    protected $returnType       = 'array';
    protected $protectFields    = true; 
    protected $useSoftDeletes   = true;
    
    // Field 'official_name' sudah masuk di sini
    protected $allowedFields    = [
        'parent_id', 'faculty_id', 'program_id', 'unit_id', 
        'name', 'official_name', 'type', 'level', 'sequence', 'is_active'
    ]; 

    // PERBAIKAN: Deklarasi eksplisit untuk Timestamps
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    /**
     * Mengambil daftar jabatan lengkap dengan relasi Atasan, Unit, Prodi, dan Fakultas
     */
    public function getPositionsWithDetails()
    {
        return $this->select('org_positions.*, 
                              parent.name as parent_name, 
                              parent.official_name as parent_official_name,
                              unit.name as unit_name, 
                              prodi.name as program_name,
                              fac.name as faculty_name')
                    ->join('org_positions as parent', 'parent.id = org_positions.parent_id', 'left')
                    ->join('org_units as unit', 'unit.id = org_positions.unit_id', 'left')
                    ->join('org_programs as prodi', 'prodi.id = org_positions.program_id', 'left')
                    ->join('org_faculties as fac', 'fac.id = org_positions.faculty_id', 'left')
                    ->orderBy('org_positions.level', 'ASC')
                    ->orderBy('org_positions.sequence', 'ASC')
                    ->findAll();
    }
}