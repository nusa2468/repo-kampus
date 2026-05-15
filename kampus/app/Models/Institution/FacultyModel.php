<?php 

namespace App\Models\Institution;
use CodeIgniter\Model;

class FacultyModel extends Model 
{
    protected $table          = 'org_faculties';
    protected $primaryKey     = 'id';
    
    // PERBAIKAN: Set default return menjadi array agar langsung siap pakai di View
    protected $returnType     = 'array';
    protected $protectFields  = true; // Keamanan ekstra dari mass-assignment
    
    // PERBAIKAN: Menambahkan kolom 'sequence' sesuai dengan struktur Migration
    protected $allowedFields  = [
        'university_id', 
        'code', 
        'name', 
        'dean_name',
        'sequence'
    ];
    
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
}