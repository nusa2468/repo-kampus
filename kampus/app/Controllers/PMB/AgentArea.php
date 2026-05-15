<?php

namespace App\Controllers\PMB;

use App\Controllers\BaseController;
use App\Models\PMB\CommissionConfigModel;

class AgentArea extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'number', 'text']);
    }

    public function index()
    {
        $userId = session()->get('userId');
        
        // 1. Identifikasi Agen
        $agent = $this->db->table('pmb_marketing_agents')->where('user_id', $userId)->get()->getRowArray();
        
        if (!$agent) {
            return redirect()->to('/dashboard')->with('error', 'Akun Anda tidak terdaftar sebagai Agen Marketing.');
        }

        // 2. Ambil Statistik Referal
        $referrals = $this->db->table('pmb_applicants')
            ->select('id, name, registration_no, status, created_at')
            ->where('marketing_agent_id', $agent['id'])
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        $stats = [
            'total'    => count($referrals),
            'verified' => 0,
            'passed'   => 0
        ];

        foreach ($referrals as $r) {
            if ($r['status'] == 'Verifikasi') $stats['verified']++;
            if ($r['status'] == 'Lulus' || $r['status'] == 'Daftar Ulang') $stats['passed']++;
        }

        // 3. Ambil Komisi
        $commissions = $this->db->table('pmb_commissions')
            ->where('agent_id', $agent['id'])
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        $totalCommission = 0;
        $pendingCommission = 0;
        foreach ($commissions as $c) {
            if ($c['status'] == 'Paid' && $c['type'] != 'Withdrawal') $totalCommission += $c['amount'];
            if ($c['status'] == 'Pending' && $c['type'] != 'Withdrawal') $pendingCommission += $c['amount'];
        }

        // 4. Ambil Konfigurasi Komisi
        $configModel = new CommissionConfigModel();
        $config = $configModel->getConfig();

        // 5. Data Grafik
        $chartData = $this->db->table('pmb_applicants')
            ->select("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('marketing_agent_id', $agent['id'])
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->limit(6)
            ->get()->getResultArray();

        // 6. Generate WA Scripts & Link Referal (FITUR BARU)
        // Link mengarah ke halaman PMB dengan parameter ?ref=KODEAGEN
        $referralLink = base_url('pmb?ref=' . $agent['code']);
        
        $waScripts = [
            'formal' => "Yth. Calon Mahasiswa,\n\nPerkenalkan saya {$agent['name']} dari Panitia PMB STIE Tunas Nusantara. Kami membuka pendaftaran mahasiswa baru Tahun Akademik 2026/2027.\n\nSilakan mendaftar melalui tautan resmi berikut untuk mendapatkan prioritas seleksi (Kode Referal otomatis terpasang):\n{$referralLink}\n\nTerima kasih.",
            
            'moderat' => "Halo Kak! 👋\nMasih bingung cari kampus berkualitas dengan biaya terjangkau? STIE Tunas Nusantara solusinya!\n\nYuk daftar sekarang lewat link khusus ini. Kode promo *{$agent['code']}* sudah otomatis aktif lho:\n{$referralLink}\n\nJangan sampai kehabisan kuota gelombang ini ya! Semangat! 💪",
            
            'genz' => "Bestie! 👋 Spill kampus keren nih: STIE Tunas Nusantara.\nValid no debat, lulusannya cepet kerja & fasilitasnya oke banget. 💯\n\nGas daftar pake link ini biar dapet jalur khusus:\n{$referralLink}\n\nBuruan klik sebelum linknya expired! 🚀🔥"
        ];

        $data = [
            'title'       => 'Portal Agen Marketing',
            'agent'       => $agent,
            'referrals'   => $referrals,
            'commissions' => $commissions,
            'stats'       => $stats,
            'wallet'      => ['paid' => $totalCommission, 'pending' => $pendingCommission],
            'config'      => $config,
            'chartData'   => $chartData,
            'waScripts'   => $waScripts // Kirim script ke view
        ];

        return view('pmb/agent_area/dashboard', $data);
    }

    /**
     * Halaman Landing Page Agen (Publik)
     */
    public function landing()
    {
        return view('pmb/agent_area/landing_page');
    }

    /**
     * Halaman Form Registrasi Agen (Publik)
     */
    public function register()
    {
        return view('pmb/agent_area/register', ['title' => 'Daftar Mitra Agen']);
    }

    /**
     * Proses Simpan Pendaftaran Agen
     */
    public function process_register()
    {
        // 1. Validasi Input
        if (!$this->validate([
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[pmb_marketing_agents.email]|is_unique[users.username]',
            'phone'    => 'required|min_length[10]',
            'password' => 'required|min_length[6]',
            'type'     => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid. Email mungkin sudah terdaftar.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // 2. Buat Akun User (Role ID 5 = Agen)
        $userData = [
            'username'   => $this->request->getPost('email'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'fullname'   => $this->request->getPost('name'),
            'role_id'    => 5, // Role Agen
            'created_at' => date('Y-m-d H:i:s')
        ];
        $db->table('users')->insert($userData);
        $userId = $db->insertID();

        // 3. Generate Kode Agen Unik
        $code = 'MKT' . date('ym') . rand(100, 999);

        // 4. Simpan Data Agen
        $agentData = [
            'user_id'      => $userId,
            'code'         => $code,
            'name'         => $this->request->getPost('name'),
            'type'         => $this->request->getPost('type'),
            'email'        => $this->request->getPost('email'),
            'phone'        => $this->request->getPost('phone'),
            'bank_name'    => $this->request->getPost('bank_name'),
            'bank_account' => $this->request->getPost('bank_account'),
            'status'       => 'Active',
            'created_at'   => date('Y-m-d H:i:s')
        ];
        $db->table('pmb_marketing_agents')->insert($agentData);

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            return redirect()->back()->withInput()->with('error', 'Gagal mendaftar. Silakan coba lagi.');
        }

        return redirect()->to('/login')->with('success', 'Pendaftaran Berhasil! Kode Referal Anda: ' . $code . '. Silakan Login.');
    }
}