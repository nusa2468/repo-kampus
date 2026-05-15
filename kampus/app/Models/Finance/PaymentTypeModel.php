<?php

namespace App\Models\Finance;

use CodeIgniter\Model;

class PaymentTypeModel extends Model 
{
    protected $table            = 'fin_payment_types';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true; // Keamanan ekstra untuk mencegah mass-assignment vulnerability
    
    protected $allowedFields    = [
        'name', 
        'amount', 
        'type', 
        'description'
    ];
    
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
}