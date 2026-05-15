<?php

namespace App\Models\Elearning;

use CodeIgniter\Model;

class LmsAssignmentModel extends Model
{
    protected $table            = 'lms_assignments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true; // Keamanan ekstra
    
    protected $allowedFields    = [
        'schedule_id', 
        'rps_detail_id', 
        'title', 
        'description', 
        'due_date', 
        'max_score'
    ];
    
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
}