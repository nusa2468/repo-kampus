<?php

namespace App\Controllers\Finance;

use App\Controllers\BaseController;
use App\Models\Finance\PayrollModel;
use App\Models\Employee\EmployeeModel;
use App\Models\Institution\ProgramModel;
use App\Models\Institution\UnitModel;
use App\Models\Institution\UniversityModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Payroll extends BaseController
{
    protected $payrollModel, $empModel, $progModel, $unitModel, $db;

    public function __construct()
    {
        $this->payrollModel = new PayrollModel();
        $this->empModel     = new EmployeeModel();
        $this->progModel    = new ProgramModel();
        $this->unitModel    = new UnitModel();
        $this->db           = \Config\Database::connect();
        helper(['form', 'url', 'number', 'text']);
    }

    /**
     * Dashboard Penggajian & Daftar Gaji (TABULASI)
     */
    public function index()
    {
        $role = session()->get('role');
        if (!in_array($role, ['admin', 'karyawan', 'superadmin'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Halaman khusus pengelola keuangan.');
        }

        // 1. Filter Parameter Terlengkap
        $month  = $this->request->getGet('month') ?? date('m');
        $year   = $this->request->getGet('year') ?? date('Y');
        $search = $this->request->getGet('search');
        $type   = $this->request->getGet('type');   
        $status = $this->request->getGet('status'); 
        $prodi  = $this->request->getGet('prodi');  
        $unit   = $this->request->getGet('unit');   
        
        $monthFormatted = str_pad($month, 2, '0', STR_PAD_LEFT);
        $period = "$year-$monthFormatted";

        // 2. Smart Tab Routing
        $tab = $this->request->getGet('tab') ?? 'dashboard';
        if ($search || $type || $status || $prodi || $unit || $this->request->getGet('page_payrolls') || $this->request->getGet('month')) {
            $tab = 'list';
        }

        // 3. Query Data Tabel
        $builder = $this->payrollModel->getPayrolls($monthFormatted, $year);
        
        if ($search) {
            $builder->groupStart()
                    ->like('emp.name', $search)
                    ->orLike('emp.nik', $search)
                    ->groupEnd();
        }
        if ($type)   $builder->where('emp.type', $type);
        if ($status) $builder->where('fin_payrolls.status', $status);
        if ($prodi)  $builder->where('emp.homebase_id', $prodi);
        if ($unit)   $builder->where('emp.type', 'Tendik'); // Asumsi filter unit untuk Tendik

        $payrolls = $builder->paginate(10, 'payrolls'); 

        // 4. KPI Statistics
        $stats = $this->db->table('fin_payrolls')
            ->select('SUM(basic_salary) as total_basic, SUM(total_allowance) as total_allowance, SUM(total_deduction) as total_deduction, SUM(net_salary) as total_net, COUNT(id) as total_staff')
            ->where('period', $period)->where('deleted_at', null)
            ->get()->getRowArray();

        // 5. Data Grafik
        $chartType = $this->db->table('fin_payrolls p')
            ->select('e.type, SUM(p.net_salary) as total')
            ->join('hr_employees e', 'e.id = p.employee_id')
            ->where('p.period', $period)->where('p.deleted_at', null)
            ->groupBy('e.type')->get()->getResultArray();

        $chartTrend = $this->db->table('fin_payrolls')
            ->select("period, SUM(net_salary) as total")->where('deleted_at', null)
            ->groupBy("period")->orderBy("period", "ASC")->limit(6)
            ->get()->getResultArray();

        $data = [
            'title'        => 'Penggajian Pegawai',
            'activeTab'    => $tab,
            'payrolls'     => $payrolls,
            'pager'        => $this->payrollModel->pager,
            'stats'        => $stats,
            'chartType'    => $chartType,
            'chartTrend'   => $chartTrend,
            'prodis'       => $this->progModel->findAll(),
            'units'        => $this->unitModel->findAll(),
            'f_month'      => $monthFormatted,
            'f_year'       => $year,
            'f_search'     => $search,
            'f_type'       => $type,
            'f_status'     => $status,
            'f_prodi'      => $prodi,
            'f_unit'       => $unit,
            'totalExpense' => $stats['total_net'] ?? 0
        ];

        return view('finance/payroll/index', $data);
    }

    /**
     * FITUR CETAK DAFTAR GAJI (Berdasarkan Filter)
     */
    public function printList()
    {
        $role = session()->get('role');
        if (!in_array($role, ['admin', 'karyawan', 'superadmin'])) return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');

        $month  = $this->request->getGet('month') ?? date('m');
        $year   = $this->request->getGet('year') ?? date('Y');
        $search = $this->request->getGet('search');
        $type   = $this->request->getGet('type');
        $status = $this->request->getGet('status');
        $prodi  = $this->request->getGet('prodi');
        
        $period = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT);

        $builder = $this->payrollModel->getPayrolls(str_pad($month, 2, '0', STR_PAD_LEFT), $year);
        if ($search) $builder->groupStart()->like('emp.name', $search)->orLike('emp.nik', $search)->groupEnd();
        if ($type)   $builder->where('emp.type', $type);
        if ($status) $builder->where('fin_payrolls.status', $status);
        if ($prodi)  $builder->where('emp.homebase_id', $prodi);

        $payrolls = $builder->findAll();
        $univModel = new UniversityModel();

        // AMBIL NAMA PRODI UNTUK LABEL FILTER
        $prodiName = '';
        if (!empty($prodi)) {
            $pData = $this->progModel->find($prodi);
            $prodiName = $pData ? $pData['name'] : '';
        }

        $data = [
            'title'      => 'Daftar Gaji - ' . date('F Y', strtotime($period.'-01')),
            'payrolls'   => $payrolls,
            'period'     => $period,
            'university' => $univModel->first(),
            'filters'    => [
                'type'   => $type, 
                'status' => $status, 
                'prodi'  => $prodiName,
                'search' => $search
            ]
        ];

        return view('finance/payroll/print_list', $data);
    }

    public function printRecap()
    {
        $role = session()->get('role');
        if (!in_array($role, ['admin', 'karyawan', 'superadmin'])) return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');

        $month  = $this->request->getGet('month') ?? date('m');
        $year   = $this->request->getGet('year') ?? date('Y');
        $search = $this->request->getGet('search');
        $type   = $this->request->getGet('type');
        $status = $this->request->getGet('status');
        $prodi  = $this->request->getGet('prodi');
        $unit   = $this->request->getGet('unit');

        $period = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT);

        $builder = $this->db->table('fin_payrolls p')
            ->select('e.type, COUNT(p.id) as qty, SUM(p.basic_salary) as total_basic, SUM(p.total_allowance) as total_allowance, SUM(p.total_deduction) as total_deduction, SUM(p.net_salary) as total_net')
            ->join('hr_employees e', 'e.id = p.employee_id')
            ->where('p.period', $period)
            ->where('p.deleted_at', null);

        if ($search) {
            $builder->groupStart()->like('e.name', $search)->orLike('e.nik', $search)->groupEnd();
        }
        if ($type)   $builder->where('e.type', $type);
        if ($status) $builder->where('p.status', $status);
        if ($prodi)  $builder->where('e.homebase_id', $prodi);
        if ($unit)   $builder->where('e.type', 'Tendik');

        $recap = $builder->groupBy('e.type')->get()->getResultArray();
        $univModel = new UniversityModel();

        // AMBIL NAMA PRODI & UNIT UNTUK LABEL FILTER
        $prodiName = '';
        if (!empty($prodi)) {
            $pData = $this->progModel->find($prodi);
            $prodiName = $pData ? $pData['name'] : '';
        }
        $unitName = '';
        if (!empty($unit)) {
            $uData = $this->unitModel->find($unit);
            $unitName = $uData ? $uData['name'] : '';
        }

        $data = [
            'title'      => 'Rekapitulasi Gaji - ' . date('F Y', strtotime($period.'-01')),
            'recap'      => $recap,
            'period'     => $period,
            'university' => $univModel->first(),
            'filters'    => [
                'type'   => $type, 
                'status' => $status, 
                'prodi'  => $prodiName,
                'unit'   => $unitName,
                'search' => $search
            ]
        ];

        return view('finance/payroll/print_recap', $data);
    }

    /**
     * Slip Gaji Dosen/Tendik (PORTAL PEGAWAI MANDIRI)
     */
    public function lecturer_slip()
    {
        $userId = session()->get('userId');
        $role   = session()->get('role');

        if (!in_array($role, ['dosen', 'karyawan', 'admin', 'superadmin'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $employee = $this->empModel->where('user_id', $userId)->first();
        if (!$employee) {
            return redirect()->to('/dashboard')->with('error', 'Data kepegawaian Anda belum terhubung. Hubungi Admin HR.');
        }

        $payrolls = $this->payrollModel
                         ->where('employee_id', $employee['id'])
                         ->orderBy('period', 'DESC')
                         ->findAll();

        $univModel = new UniversityModel();

        $data = [
            'title'      => 'Riwayat Slip Gaji',
            'employee'   => $employee,
            'payrolls'   => $payrolls,
            'university' => $univModel->first()
        ];

        return view('finance/payroll/lecturer_slip', $data);
    }

    /**
     * ENGINE: Generate Gaji Bulanan Massal
     */
    public function generate()
    {
        $month = $this->request->getPost('month');
        $year  = $this->request->getPost('year');
        
        $monthFormatted = str_pad($month, 2, '0', STR_PAD_LEFT);
        $period = "$year-$monthFormatted";

        $employees = $this->empModel->where('status', 'Aktif')->findAll();
        $count = 0;
        $now = date('Y-m-d H:i:s');
        $paymentDate = date('Y-m-25 09:00:00'); // Asumsi gajian otomatis set tanggal 25

        foreach ($employees as $emp) {
            $exist = $this->payrollModel->where('employee_id', $emp['id'])->where('period', $period)->countAllResults();
            if ($exist > 0) continue;

            $items = [];
            $basicSalary = 0;
            $totalAllowance = 0;
            $totalDeduction = 0;

            // SKENARIO A: DOSEN
            if ($emp['type'] == 'Dosen') {
                $basicSalary = 4500000;
                
                $jabFungsional = $emp['functional_position'] ?? 'Asisten Ahli';
                $tunjFungsional = 1500000;
                if ($jabFungsional == 'Lektor') $tunjFungsional = 2500000;
                if ($jabFungsional == 'Lektor Kepala') $tunjFungsional = 3500000;
                if ($jabFungsional == 'Guru Besar') $tunjFungsional = 5500000;

                $items[] = ['name' => 'Tunjangan Fungsional (' . $jabFungsional . ')', 'amount' => $tunjFungsional, 'type' => 'earning'];
                
                $teaching = $this->db->table('hr_teaching_assignments')
                                     ->selectSum('sks_load')
                                     ->where('employee_id', $emp['id'])
                                     ->get()->getRow();
                $sksCount = $teaching->sks_load ?? 0;
                
                if ($sksCount > 0) {
                    $items[] = ['name' => "Honor Mengajar ($sksCount SKS)", 'amount' => $sksCount * 150000, 'type' => 'earning'];
                }

                $items[] = ['name' => 'Tunjangan Riset Terapan & Inovasi', 'amount' => 1250000, 'type' => 'earning'];
                
                if (!empty($emp['structural_position'])) {
                    $items[] = ['name' => 'Tunj. Jabatan (' . $emp['structural_position'] . ')', 'amount' => 2500000, 'type' => 'earning'];
                }

                $items[] = ['name' => 'Iuran BPJS & Ketenagakerjaan', 'amount' => 250000, 'type' => 'deduction'];
                $items[] = ['name' => 'Pajak PPh 21', 'amount' => 300000, 'type' => 'deduction'];
            } 
            // SKENARIO B: TENDIK
            else {
                $basicSalary = 3200000;
                $items[] = ['name' => 'Tunjangan Transport & Uang Makan', 'amount' => 850000, 'type' => 'earning'];
                
                $jabatan = strtolower($emp['job_position'] ?? '');
                if (strpos($jabatan, 'lab') !== false || strpos($jabatan, 'teknisi') !== false) {
                    $items[] = ['name' => 'Tunjangan Risiko K3 / Laboratorium', 'amount' => 750000, 'type' => 'earning'];
                } elseif (strpos($jabatan, 'it') !== false || strpos($jabatan, 'programmer') !== false) {
                    $items[] = ['name' => 'Tunjangan Keahlian Khusus (IT)', 'amount' => 1000000, 'type' => 'earning'];
                } else {
                    $items[] = ['name' => 'Tunjangan Kinerja Administrasi', 'amount' => 600000, 'type' => 'earning'];
                }
                
                $items[] = ['name' => 'Iuran BPJS Kesehatan', 'amount' => 150000, 'type' => 'deduction'];
            }

            foreach ($items as $item) {
                if ($item['type'] == 'earning') $totalAllowance += $item['amount'];
                if ($item['type'] == 'deduction') $totalDeduction += $item['amount'];
            }
            $netSalary = $basicSalary + $totalAllowance - $totalDeduction;

            $this->payrollModel->insert([
                'employee_id'     => $emp['id'],
                'period'          => $period,
                'basic_salary'    => $basicSalary,
                'total_allowance' => $totalAllowance,
                'total_deduction' => $totalDeduction,
                'net_salary'      => $netSalary,
                'payment_date'    => $paymentDate,
                'status'          => 'Draft', // Set Draft sebelum disetujui
                'created_at'      => $now
            ]);
            $payrollId = $this->db->insertID();

            $insertItems = [];
            foreach ($items as $item) {
                $insertItems[] = [
                    'payroll_id' => $payrollId,
                    'name'       => $item['name'],
                    'amount'     => $item['amount'],
                    'type'       => $item['type']
                ];
            }
            $this->db->table('fin_payroll_items')->insertBatch($insertItems);
            
            $count++;
        }

        if ($count > 0) {
            return redirect()->to("/finance/payroll?tab=list&month=$monthFormatted&year=$year")->with('success', "Berhasil menerbitkan $count slip gaji baru untuk periode $period.");
        } else {
            return redirect()->to("/finance/payroll?tab=list&month=$monthFormatted&year=$year")->with('success', "Semua pegawai aktif sudah memiliki slip gaji pada periode $period.");
        }
    }

    /**
     * Cetak / Lihat Detail Slip Gaji (PDF View Format)
     */
    public function print($id)
    {
        $userId = session()->get('userId');
        $userRole = session()->get('role');

        $payroll = $this->payrollModel->select('fin_payrolls.*, emp.name, emp.name_prefix, emp.name_suffix, emp.nik, emp.type, emp.job_position, emp.structural_position, p.name as prodi, emp.rank_group, emp.functional_position, emp.user_id as emp_user_id')
                                      ->join('hr_employees emp', 'emp.id = fin_payrolls.employee_id')
                                      ->join('org_programs p', 'p.id = emp.homebase_id', 'left')
                                      ->where('fin_payrolls.id', $id)
                                      ->first();
        
        if (!$payroll) throw PageNotFoundException::forPageNotFound('Slip gaji tidak ditemukan.');

        if (!in_array($userRole, ['admin', 'superadmin', 'karyawan']) && $payroll['emp_user_id'] != $userId) {
            return redirect()->back()->with('error', 'Akses ilegal. Anda tidak berhak melihat slip gaji pegawai lain.');
        }

        $items = $this->payrollModel->getItems($id);
        $univModel = new UniversityModel();

        $data = [
            'title'      => 'Slip Gaji ' . $payroll['name'],
            'payroll'    => $payroll,
            'items'      => $items,
            'university' => $univModel->first()
        ];

        return view('finance/payroll/slip', $data);
    }
}