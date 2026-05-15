<?php

namespace App\Controllers\Finance;

use App\Controllers\BaseController;
use App\Models\Finance\BillModel;
use App\Models\Finance\TransactionModel;
use App\Models\Finance\PaymentTypeModel;
use App\Models\Student\StudentModel;

class Finance extends BaseController
{
    protected $billModel, $transModel, $typeModel, $stdModel, $db;

    public function __construct()
    {
        $this->billModel  = new BillModel();
        $this->transModel = new TransactionModel();
        $this->typeModel  = new PaymentTypeModel();
        $this->stdModel   = new StudentModel();
        $this->db         = \Config\Database::connect();
        helper(['form', 'url', 'number', 'text']);
    }

    public function index()
    {
        $role = session()->get('role');
        $userId = session()->get('userId');

        if ($role == 'mahasiswa') {
            return $this->studentDashboard($userId);
        } else {
            return $this->adminDashboard();
        }
    }

    // =========================================================================
    // --- AREA MAHASISWA ---
    // =========================================================================
    
    private function studentDashboard($userId)
    {
        $student = $this->stdModel->where('user_id', $userId)->first();
        if (!$student) return redirect()->to('/dashboard')->with('error', 'Data mahasiswa tidak ditemukan.');

        $bills = $this->billModel->getBills(['student_id' => $student['id']])->findAll();
        
        foreach($bills as &$b) {
            $b['transaction'] = $this->transModel->where('bill_id', $b['id'])->orderBy('id', 'DESC')->first();
        }

        $data = [
            'title'   => 'Keuangan & Pembayaran',
            'student' => $student,
            'bills'   => $bills
        ];

        return view('finance/student_index', $data);
    }

    public function pay($billId)
    {
        $file = $this->request->getFile('proof_file');
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            if (!is_dir('uploads/finance')) {
                mkdir('uploads/finance', 0777, true);
            }
            $file->move('uploads/finance', $newName);

            $refCode = 'TRX-' . date('YmdHis') . '-' . rand(1000, 9999);

            $this->transModel->insert([
                'reference_code' => $refCode,
                'bill_id'        => $billId,
                'payment_date'   => date('Y-m-d H:i:s'),
                'amount_paid'    => $this->request->getPost('amount'),
                'payment_method' => 'Transfer Bank',
                'proof_file'     => $newName,
                'status'         => 'Pending'
            ]);
            
            $this->billModel->update($billId, ['status' => 'Pending']);

            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi BAUK.');
        }
        
        return redirect()->back()->with('error', 'Gagal mengunggah bukti pembayaran. Pastikan file valid.');
    }

    // =========================================================================
    // --- AREA ADMIN: DASHBOARD GABUNGAN (TABULASI) ---
    // =========================================================================
    
    private function adminDashboard()
    {
        $keyword   = $this->request->getGet('search');
        $status    = $this->request->getGet('status');
        $prodiId   = $this->request->getGet('prodi');
        $facultyId = $this->request->getGet('faculty');
        $month     = $this->request->getGet('month');
        $year      = $this->request->getGet('year'); 
        
        // Prioritaskan parameter 'tab' dari URL
        $tab = $this->request->getGet('tab') ?? 'dashboard';
        
        // Auto-switch ke tab list jika ada filter pencarian atau pindah halaman
        if ($keyword || $status || $prodiId || $facultyId || $month || $year || $this->request->getGet('page_bills')) {
            $tab = 'list';
        }

        $filters = [
            'keyword'    => $keyword,
            'status'     => $status,
            'prodi_id'   => $prodiId,
            'faculty_id' => $facultyId,
            'month'      => $month,
            'year'       => $year
        ];

        $faculties = $this->db->table('org_faculties')->orderBy('name', 'ASC')->get()->getResultArray();
        $prodis    = $this->db->table('org_programs')->orderBy('name', 'ASC')->get()->getResultArray();
        $payTypes  = $this->typeModel->findAll();
        $years     = $this->db->table('acad_years')->orderBy('id', 'DESC')->get()->getResultArray();

        $stats = [
            'unpaid'  => $this->billModel->where('status', 'Unpaid')->countAllResults(),
            'pending' => $this->billModel->where('status', 'Pending')->countAllResults(),
            'paid'    => $this->billModel->where('status', 'Paid')->countAllResults(),
            'total_billed' => $this->billModel->selectSum('amount')->get()->getRow()->amount ?? 0,
            'total_paid'   => $this->billModel->where('status', 'Paid')->selectSum('amount')->get()->getRow()->amount ?? 0,
        ];

        $chartFaculty = $this->db->table('fin_bills b')
            ->select('f.name, SUM(b.amount) as total_bill, SUM(CASE WHEN b.status="Paid" THEN b.amount ELSE 0 END) as total_paid')
            ->join('std_students s', 's.id = b.student_id')
            ->join('org_programs p', 'p.id = s.prodi_id', 'left')
            ->join('org_faculties f', 'f.id = p.faculty_id', 'left')
            ->groupBy('f.name')->get()->getResultArray();

        $chartProdi = $this->db->table('fin_bills b')
            ->select('p.name, SUM(b.amount) as total_bill, SUM(CASE WHEN b.status="Paid" THEN b.amount ELSE 0 END) as total_paid')
            ->join('std_students s', 's.id = b.student_id')
            ->join('org_programs p', 'p.id = s.prodi_id', 'left')
            ->groupBy('p.name')->get()->getResultArray();

        $chartEntry = $this->db->table('fin_bills b')
            ->select('s.entry_year, SUM(b.amount) as total_bill, SUM(CASE WHEN b.status="Paid" THEN b.amount ELSE 0 END) as total_paid')
            ->join('std_students s', 's.id = b.student_id')
            ->groupBy('s.entry_year')->orderBy('s.entry_year', 'ASC')->get()->getResultArray();
            
        $chartMonthly = $this->db->table('fin_bills')
            ->select("DATE_FORMAT(created_at, '%Y-%m') as period, SUM(amount) as total_bill, SUM(CASE WHEN status='Paid' THEN amount ELSE 0 END) as total_paid")
            ->groupBy("period")->orderBy("period", "ASC")->limit(12)->get()->getResultArray();

        $data = [
            'title'        => 'Dashboard Keuangan',
            'activeTab'    => $tab,
            'bills'        => $this->billModel->getBills($filters)->paginate(15, 'bills'),
            'pager'        => $this->billModel->pager,
            'stats'        => $stats,
            'activeYear'   => $this->db->table('acad_years')->where('is_active', 1)->get()->getRowArray(),
            'faculties'    => $faculties,
            'prodis'       => $prodis,
            'payTypes'     => $payTypes,
            'years'        => $years,
            'chartFaculty' => $chartFaculty,
            'chartProdi'   => $chartProdi,
            'chartEntry'   => $chartEntry,
            'chartMonthly' => $chartMonthly,
            'f_keyword'    => $keyword,
            'f_status'     => $status,
            'f_prodi'      => $prodiId,
            'f_faculty'    => $facultyId,
            'f_month'      => $month,
            'f_year'       => $year
        ];
        
        return view('finance/admin_index', $data);
    }

    public function verify($billId)
    {
        $status = $this->request->getPost('status');
        $userId = session()->get('userId');

        $bill = $this->billModel->find($billId);
        if (!$bill) return redirect()->to('/finance?tab=list')->with('error', 'Data tagihan tidak ditemukan.');

        $trans = $this->transModel->where('bill_id', $billId)
                                  ->where('status', 'Pending')
                                  ->orderBy('id', 'DESC')
                                  ->first();
        
        if ($trans) {
            $this->transModel->update($trans['id'], [
                'status'      => $status,
                'verified_by' => $userId,
                'updated_at'  => date('Y-m-d H:i:s')
            ]);
        } else {
            $this->transModel->insert([
                'reference_code' => 'MANUAL-' . date('YmdHis') . '-' . $billId,
                'bill_id'        => $billId,
                'payment_date'   => date('Y-m-d H:i:s'),
                'amount_paid'    => $bill['amount'],
                'payment_method' => 'Manual / Admin',
                'status'         => 'Verified',
                'verified_by'    => $userId,
                'notes'          => 'Diverifikasi langsung oleh Admin.'
            ]);
        }

        $this->billModel->update($billId, [
            'status'     => 'Paid',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // PERBAIKAN: Redirect spesifik ke tab list
        return redirect()->to('/finance?tab=list')->with('success', 'Pembayaran Berhasil Diverifikasi.');
    }

    public function generate()
    {
        $acadYearId = $this->request->getPost('acad_year_id');
        $typeId     = $this->request->getPost('payment_type_id');
        $target     = $this->request->getPost('target_scope'); 
        $amount     = $this->request->getPost('amount');
        $dueDate    = $this->request->getPost('due_date');

        $builder = $this->db->table('std_students')->where('status', 'Aktif');

        if (strpos($target, 'prodi_') === 0) {
            $prodiId = str_replace('prodi_', '', $target);
            $builder->where('prodi_id', $prodiId);
        } elseif (strpos($target, 'entry_') === 0) {
            $year = str_replace('entry_', '', $target);
            $builder->where('entry_year', $year);
        }

        $students = $builder->get()->getResultArray();
        if (empty($students)) return redirect()->to('/finance?tab=list')->with('error', 'Tidak ada mahasiswa aktif pada cakupan target.');

        $billsData = [];
        $count = 0;
        foreach ($students as $s) {
            $exists = $this->billModel->where('student_id', $s['id'])->where('payment_type_id', $typeId)->where('acad_year_id', $acadYearId)->countAllResults();
            if ($exists == 0) {
                $billsData[] = [
                    'student_id'      => $s['id'],
                    'payment_type_id' => $typeId,
                    'acad_year_id'    => $acadYearId,
                    'invoice_number'  => 'INV-' . date('Ymd') . '-' . $s['id'] . '-' . rand(100,999),
                    'amount'          => $amount,
                    'due_date'        => $dueDate,
                    'status'          => 'Unpaid',
                    'created_at'      => date('Y-m-d H:i:s')
                ];
                $count++;
            }
        }

        if (!empty($billsData)) $this->billModel->insertBatch($billsData);
        
        // PERBAIKAN: Redirect spesifik ke tab list
        return redirect()->to('/finance?tab=list')->with('success', "Berhasil menerbitkan tagihan untuk $count mahasiswa.");
    }

    public function print($billId)
    {
        $role = session()->get('role');
        $userId = session()->get('userId');

        $bill = $this->billModel->select('fin_bills.*, pt.name as type_name, s.name as student_name, s.nim, p.name as prodi_name, p.level as prodi_level')
                                ->join('fin_payment_types pt', 'pt.id = fin_bills.payment_type_id')
                                ->join('std_students s', 's.id = fin_bills.student_id')
                                ->join('org_programs p', 'p.id = s.prodi_id', 'left')
                                ->where('fin_bills.id', $billId)
                                ->first();

        if (!$bill) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Tagihan tidak ditemukan.");

        if ($role == 'mahasiswa') {
            $student = $this->stdModel->where('user_id', $userId)->first();
            if (!$student || $bill['student_id'] != $student['id']) {
                return redirect()->to('/finance')->with('error', 'Akses ditolak.');
            }
        }

        $transaction = $this->transModel->where('bill_id', $billId)
                                        ->where('status', 'Verified')
                                        ->orderBy('id', 'DESC')
                                        ->first();

        // PERBAIKAN: Gunakan asArray() agar View tidak error
        $univModel = new \App\Models\Institution\UniversityModel();

        $data = [
            'title'       => 'Kwitansi - ' . $bill['invoice_number'],
            'bill'        => $bill,
            'transaction' => $transaction,
            'university'  => $univModel->asArray()->first()
        ];

        return view('finance/print_invoice', $data);
    }
}