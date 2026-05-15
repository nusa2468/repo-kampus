<?php

namespace App\Models\Learning;

use CodeIgniter\Model;

class CurriculumModel extends Model 
{
    protected $table            = 'learning_curriculums';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Keamanan ekstra untuk mencegah mass-assignment sembarangan
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'name', 
        'year', 
        'is_active', 
        'description',
        'sk_number', 
        'sk_date', 
        'basis_regulation', 
        'evaluation_cycle', 
        'total_minimum_sks'
    ];
    
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;
    
    // Deklarasi eksplisit field timestamp
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
}