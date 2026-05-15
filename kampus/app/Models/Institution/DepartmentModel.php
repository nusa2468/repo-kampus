<?php 

namespace App\Models\Institution;
use CodeIgniter\Model;

class DepartmentModel extends Model 
{
    protected $table          = 'org_departments';
    protected $primaryKey     = 'id';
    
    // PERBAIKAN: Set default return menjadi array agar langsung siap pakai di View
    protected $returnType     = 'array';
    protected $protectFields  = true; // Keamanan ekstra dari mass-assignment
    
    // PERBAIKAN: Menambahkan 'head_name' dan 'sequence' sesuai dengan struktur Migration
    protected $allowedFields  = [
        'faculty_id', 
        'code', 
        'name', 
        'head_name',
        'sequence'
    ];
    
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
}