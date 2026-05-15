<?php

namespace App\Models\Finance;

use CodeIgniter\Model;

class TransactionModel extends Model {
    protected $table = 'fin_transactions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $protectFields = true; // Keamanan Ekstra
    
    // PERBAIKAN: Menambahkan 'reference_code' agar bisa di-insert ke database
    protected $allowedFields = [
        'reference_code', 
        'bill_id', 
        'payment_date', 
        'amount_paid', 
        'payment_method', 
        'proof_file', 
        'status', 
        'verified_by', 
        'notes'
    ];
    
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}