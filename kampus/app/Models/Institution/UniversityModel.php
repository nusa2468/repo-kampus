<?php 

namespace App\Models\Institution;
use CodeIgniter\Model;

class UniversityModel extends Model {
    protected $table          = 'org_universities';
    protected $primaryKey     = 'id';
    
    // PERBAIKAN: Set default return menjadi array agar langsung siap pakai di View
    protected $returnType     = 'array'; 
    protected $protectFields  = true; // Keamanan dari mass-assignment
    
    protected $allowedFields  = [
        'foundation_id', 'code', 'name', 'type', 
        'establishment_sk_number', 'establishment_date',
        'accreditation', 'accreditation_sk_number', 
        'accreditation_date', 'accreditation_expiry_date'
    ];
    
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true; 
    
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
}