<?php 

namespace App\Models\Institution;
use CodeIgniter\Model;

class FoundationModel extends Model 
{
    protected $table          = 'org_foundations';
    protected $primaryKey     = 'id';
    
    // PERBAIKAN: Set default return menjadi array agar langsung siap pakai di View
    protected $returnType     = 'array';
    protected $protectFields  = true; // Keamanan ekstra dari mass-assignment
    
    protected $allowedFields  = [
        'name', 
        'sk_number', 
        'address'
    ];
    
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
}