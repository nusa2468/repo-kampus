<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $userId = session()->get('userId');
        $role   = session()->get('role');

        // Statistik Dasar untuk Dashboard
        $stats = [
            // Statistik Repository
            'total_docs' => $this->db->table('repo_documents')->where('status', 'active')->countAllResults(),
            'my_docs'    => $this->db->table('repo_documents')->where('uploaded_by', $userId)->countAllResults(),
            
            // Statistik Tambahan (Bisa dikembangkan sesuai Role)
            'total_mhs'  => $this->db->table('std_students')->where('status', 'Aktif')->countAllResults(),
            'total_dosen'=> $this->db->table('hr_employees')->where('type', 'Dosen')->countAllResults(),
        ];

        // Data tambahan spesifik per role (jika diperlukan nanti)
        // Misal untuk Dosen: Jadwal hari ini
        // Misal untuk Mahasiswa: SKS diambil

        $data = [
            'title' => 'Dashboard ERP POLMET SUMATRA', // Diubah menjadi POLMET SUMATRA
            'stats' => $stats,
            'role'  => $role
        ];

        return view('dashboard/index', $data);
    }
}