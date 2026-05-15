<?php

namespace App\Models\Finance;

use CodeIgniter\Model;

class PayrollModel extends Model
{
    protected $table            = 'fin_payrolls';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true; // Keamanan Ekstra
    protected $useSoftDeletes   = true;
    
    protected $allowedFields    = [
        'employee_id', 
        'period', 
        'basic_salary', 
        'total_allowance', 
        'total_deduction', 
        'net_salary', 
        'payment_date', 
        'status'
    ];
    
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    /**
     * Ambil Data Gaji Lengkap dengan Info Pegawai
     * Mengembalikan instance Model ($this) agar bisa di-chain dengan ->paginate()
     */
    public function getPayrolls($month = null, $year = null)
    {
        $this->select('fin_payrolls.*, emp.name as employee_name, emp.nik, emp.type, emp.email_campus, emp.job_position, emp.structural_position')
             ->join('hr_employees emp', 'emp.id = fin_payrolls.employee_id', 'left');
        
        if ($month && $year) {
            // Memastikan bulan berformat 2 digit (misal: 04, bukan 4)
            $monthFormatted = str_pad($month, 2, '0', STR_PAD_LEFT);
            $period = "$year-$monthFormatted";
            $this->where('fin_payrolls.period', $period);
        }

        $this->orderBy('fin_payrolls.period', 'DESC')
             ->orderBy('emp.name', 'ASC');

        return $this; 
    }

    /**
     * Ambil Detail Item Gaji (Rincian Tunjangan/Potongan)
     */
    public function getItems($payrollId)
    {
        // Menggunakan koneksi DB bawaan Model ($this->db) agar lebih hemat memori
        return $this->db->table('fin_payroll_items')
                        ->where('payroll_id', $payrollId)
                        ->get()->getResultArray();
    }
}