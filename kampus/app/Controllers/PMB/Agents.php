<?php

namespace App\Controllers\PMB;

use App\Controllers\BaseController;

class Agents extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'number']); 
    }

    /**
     * Halaman Utama: Daftar Agen & Leaderboard
     */
    public function index()
    {
        $keyword = $this->request->getGet('search');

        $builder = $this->db->table('pmb_marketing_agents');
        if ($keyword) {
            $builder->like('name', $keyword)->orLike('code', $keyword);
        }
        
        $agents = $builder->orderBy('name', 'ASC')->get()->getResultArray();

        // Hitung Detail Performa & Komisi per Agen
        foreach ($agents as &$a) {
            $a = $this->_calculateStats($a);
        }

        // Sorting Leaderboard (Jika tidak sedang mencari)
        if (!$keyword) {
            usort($agents, function($a, $b) {
                return $b['total_income'] <=> $a['total_income'];
            });
        }

        return view('pmb/agents/index', [
            'title' => 'Manajemen Agen Marketing',
            'agents' => $agents,
            'f_search' => $keyword
        ]);
    }

    /**
     * Halaman Detail Agen
     */
    public function detail($id)
    {
        $agent = $this->db->table('pmb_marketing_agents')->where('id', $id)->get()->getRowArray();
        
        if (!$agent) {
            return redirect()->to('/pmb/admin/agents')->with('error', 'Agen tidak ditemukan.');
        }

        // Hitung Stats
        $agent = $this->_calculateStats($agent);

        // Ambil Daftar Referal
        $referrals = $this->db->table('pmb_applicants')
            ->select('name, registration_no, status, created_at')
            ->where('marketing_agent_id', $id)
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        // Ambil Riwayat Komisi
        $commissions = $this->db->table('pmb_commissions')
            ->where('agent_id', $id)
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        // Stats Sederhana untuk View
        $stats = [
            'total_leads' => $agent['total_leads'],
            'total_referral' => $agent['total_referral']
        ];

        return view('pmb/agents/detail', [
            'title' => 'Detail Agen: ' . $agent['name'],
            'agent' => $agent,
            'referrals' => $referrals,
            'commissions' => $commissions,
            'stats' => $stats
        ]);
    }

    /**
     * Form Tambah Agen Baru
     */
    public function new()
    {
        return view('pmb/agents/form', [
            'title' => 'Tambah Agen Baru',
            'agent' => [] // Kosong untuk mode tambah
        ]);
    }

    /**
     * Proses Simpan Agen Baru
     */
    public function create()
    {
        // Validasi Sederhana
        if (!$this->validate([
            'name' => 'required',
            'code' => 'required|is_unique[pmb_marketing_agents.code]',
            'type' => 'required',
            'email' => 'valid_email'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Cek kembali data Anda. Kode Agen harus unik.');
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'code' => strtoupper($this->request->getPost('code')),
            'type' => $this->request->getPost('type'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'bank_name' => $this->request->getPost('bank_name'),
            'bank_account' => $this->request->getPost('bank_account'),
            'status' => $this->request->getPost('status'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('pmb_marketing_agents')->insert($data);

        return redirect()->to('/pmb/admin/agents')->with('success', 'Agen berhasil ditambahkan.');
    }

    /**
     * Form Edit Agen
     */
    public function edit($id)
    {
        $agent = $this->db->table('pmb_marketing_agents')->where('id', $id)->get()->getRowArray();
        
        if (!$agent) {
            return redirect()->to('/pmb/admin/agents')->with('error', 'Agen tidak ditemukan.');
        }

        return view('pmb/agents/form', [
            'title' => 'Edit Agen',
            'agent' => $agent
        ]);
    }

    /**
     * Proses Update Agen
     */
    public function update($id)
    {
        // Validasi Code Unik (kecuali punya sendiri)
        $original = $this->db->table('pmb_marketing_agents')->where('id', $id)->get()->getRowArray();
        $codeRule = ($original['code'] == $this->request->getPost('code')) ? 'required' : 'required|is_unique[pmb_marketing_agents.code]';

        if (!$this->validate([
            'name' => 'required',
            'code' => $codeRule,
            'type' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid atau Kode Agen sudah dipakai.');
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'code' => strtoupper($this->request->getPost('code')),
            'type' => $this->request->getPost('type'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'bank_name' => $this->request->getPost('bank_name'),
            'bank_account' => $this->request->getPost('bank_account'),
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('pmb_marketing_agents')->where('id', $id)->update($data);

        return redirect()->to('/pmb/admin/agents')->with('success', 'Data agen berhasil diperbarui.');
    }

    // --- HELPER LOGIC: PERHITUNGAN KOMPENSASI & GAMIFIKASI ---
    private function _calculateStats($agent)
    {
        $baseFee = 500000;

        // 1. Ambil Referal Sukses (JOIN untuk cek Gelombang)
        $referrals = $this->db->table('pmb_applicants')
            ->select('pmb_applicants.id, pmb_periods.name as period_name')
            ->join('pmb_periods', 'pmb_periods.id = pmb_applicants.period_id')
            ->where('marketing_agent_id', $agent['id'])
            ->whereIn('pmb_applicants.status', ['Lulus', 'Daftar Ulang']) 
            ->get()->getResultArray();

        $agent['total_referral'] = count($referrals);
        
        // 2. Hitung Komisi Dasar + INSENTIF GELOMBANG
        $totalBaseCommission = 0;
        foreach ($referrals as $ref) {
            $fee = $baseFee; 
            if (stripos($ref['period_name'], 'Gelombang 1') !== false) {
                $fee += 150000; 
            } elseif (stripos($ref['period_name'], 'Gelombang 2') !== false) {
                $fee += 50000;
            }
            $totalBaseCommission += $fee;
        }
        $agent['commission_base'] = $totalBaseCommission;

        // 3. Hitung Total Leads
        $agent['total_leads'] = $this->db->table('pmb_applicants')
            ->where('marketing_agent_id', $agent['id'])
            ->countAllResults();

        // 4. Bonus Milestone
        $bonus = 0;
        $refCount = $agent['total_referral'];
        
        if ($refCount >= 3)  $bonus += 500000;
        if ($refCount >= 5)  $bonus += 1000000;
        if ($refCount >= 10) $bonus += 2500000;
        
        if ($refCount > 10) {
            $extraSteps = floor(($refCount - 10) / 5);
            $bonus += $extraSteps * 1500000; 
        }

        $agent['commission_bonus'] = $bonus;
        $agent['total_income'] = $agent['commission_base'] + $agent['commission_bonus'];

        // 5. Tier System
        if ($refCount >= 20) {
            $agent['tier'] = 'Platinum';
            $agent['badge_color'] = 'bg-slate-900 text-white border-slate-700 ring-2 ring-purple-500';
        } elseif ($refCount >= 10) {
            $agent['tier'] = 'Gold';
            $agent['badge_color'] = 'bg-yellow-100 text-yellow-800 border-yellow-300';
        } elseif ($refCount >= 5) {
            $agent['tier'] = 'Silver';
            $agent['badge_color'] = 'bg-slate-100 text-slate-600 border-slate-300';
        } else {
            $agent['tier'] = 'Bronze';
            $agent['badge_color'] = 'bg-orange-50 text-orange-700 border-orange-200';
        }

        return $agent;
    }
}