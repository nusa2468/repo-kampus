<?php

namespace App\Models\Finance;

use CodeIgniter\Model;

class BillModel extends Model {
    protected $table = 'fin_bills';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $protectFields = true; // Keamanan Ekstra
    
    protected $allowedFields = [
        'student_id', 
        'payment_type_id', 
        'acad_year_id', 
        'invoice_number', 
        'amount', 
        'due_date', 
        'status'
    ];
    
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Get Bills dengan Filter Fleksibel
     * @param array $filters ['student_id', 'prodi_id', 'faculty_id', 'keyword', 'status', 'month', 'year']
     */
    public function getBills($filters = []) {
        $builder = $this->select('fin_bills.*, pt.name as type_name, s.name as student_name, s.nim, ay.name as year_name, p.name as prodi_name, f.name as faculty_name')
                        ->join('fin_payment_types pt', 'pt.id = fin_bills.payment_type_id')
                        ->join('std_students s', 's.id = fin_bills.student_id')
                        ->join('org_programs p', 'p.id = s.prodi_id', 'left') // Sesuai dengan kolom di tabel std_students (prodi_id)
                        ->join('org_faculties f', 'f.id = p.faculty_id', 'left')
                        ->join('acad_years ay', 'ay.id = fin_bills.acad_year_id', 'left');
        
        // Filter Student ID
        if (isset($filters['student_id']) && $filters['student_id']) {
            $builder->where('fin_bills.student_id', $filters['student_id']);
        }

        // Filter Prodi
        if (isset($filters['prodi_id']) && $filters['prodi_id']) {
            $builder->where('s.prodi_id', $filters['prodi_id']);
        }

        // Filter Fakultas
        if (isset($filters['faculty_id']) && $filters['faculty_id']) {
            $builder->where('p.faculty_id', $filters['faculty_id']);
        }

        // Filter Status
        if (isset($filters['status']) && $filters['status']) {
            $builder->where('fin_bills.status', $filters['status']);
        }

        // Filter Bulan (Tagihan dibuat)
        if (isset($filters['month']) && $filters['month']) {
            $builder->where('MONTH(fin_bills.created_at)', $filters['month']);
        }

        // Filter Tahun (Tagihan dibuat)
        if (isset($filters['year']) && $filters['year']) {
            $builder->where('YEAR(fin_bills.created_at)', $filters['year']);
        }

        // Filter Pencarian (Keyword)
        if (isset($filters['keyword']) && $filters['keyword']) {
            $builder->groupStart()
                    ->like('s.name', $filters['keyword'])
                    ->orLike('s.nim', $filters['keyword'])
                    ->orLike('fin_bills.invoice_number', $filters['keyword'])
                    ->groupEnd();
        }

        return $builder->orderBy('fin_bills.created_at', 'DESC');
    }
}