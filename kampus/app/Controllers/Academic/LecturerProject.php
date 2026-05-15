<?php

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Student\StudentModel;
use App\Models\Employee\EmployeeModel;

class LecturerProject extends BaseController
{
    protected $db, $stdModel, $empModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->stdModel = new StudentModel();
        $this->empModel = new EmployeeModel();
        helper(['form', 'url', 'text', 'date']);
    }

    /**
     * Dashboard Bimbingan Dosen
     */
    public function index()
    {
        $userId = session()->get('userId');
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        
        if (!$lecturer) {
            return redirect()->to('/dashboard')->with('error', 'Akses khusus Dosen. Data dosen tidak ditemukan untuk akun ini.');
        }

        // Ambil mahasiswa yang dibimbing oleh dosen ini (Advisor 1 atau 2)
        $projects = $this->db->table('acad_final_projects p')
            ->select('p.*, s.name as student_name, s.nim, s.photo, prog.name as prodi_name')
            ->join('std_students s', 's.id = p.student_id')
            ->join('org_programs prog', 'prog.id = p.prodi_id')
            ->groupStart()
                ->where('p.advisor_1_id', $lecturer['id'])
                ->orWhere('p.advisor_2_id', $lecturer['id'])
            ->groupEnd()
            ->orderBy('p.updated_at', 'DESC')
            ->get()->getResultArray();

        // Hitung total log bimbingan yang pending per mahasiswa
        foreach ($projects as &$p) {
            $p['pending_logs'] = $this->db->table('acad_project_logs')
                ->where('project_id', $p['id'])
                ->where('status', 'Pending')
                ->countAllResults();
        }

        $data = [
            'title'    => 'Bimbingan Skripsi & PKL',
            'lecturer' => $lecturer,
            'projects' => $projects
        ];

        return view('academic/lecturer_project/index', $data);
    }

    /**
     * Detail Bimbingan & Logbook
     */
    public function detail($projectId)
    {
        $userId = session()->get('userId');
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        
        if (!$lecturer) return redirect()->to('/dashboard');

        // 1. Ambil Data Project & Validasi Kepemilikan (Advisor 1 atau 2)
        $project = $this->db->table('acad_final_projects p')
            ->select('p.*, s.name as student_name, s.nim, s.photo, s.phone, s.email, prog.name as prodi_name')
            ->join('std_students s', 's.id = p.student_id')
            ->join('org_programs prog', 'prog.id = p.prodi_id')
            ->where('p.id', $projectId)
            ->groupStart()
                ->where('p.advisor_1_id', $lecturer['id'])
                ->orWhere('p.advisor_2_id', $lecturer['id'])
            ->groupEnd()
            ->get()->getRowArray();

        if (!$project) {
            return redirect()->to('/lecturer/bimbingan')->with('error', 'Data bimbingan tidak ditemukan atau Anda bukan pembimbingnya.');
        }

        // 2. Ambil Log Bimbingan
        $logs = $this->db->table('acad_project_logs')
            ->where('project_id', $projectId)
            ->orderBy('date', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        $data = [
            'title'    => 'Detail Bimbingan: ' . $project['student_name'],
            'lecturer' => $lecturer,
            'project'  => $project,
            'logs'     => $logs
        ];

        return view('academic/lecturer_project/detail', $data);
    }

    /**
     * Proses Persetujuan Log Bimbingan
     */
    public function approve_log($logId)
    {
        $userId = session()->get('userId');
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        
        // Validasi Log
        $log = $this->db->table('acad_project_logs')->getWhere(['id' => $logId])->getRowArray();
        
        if (!$log) return redirect()->back()->with('error', 'Log tidak ditemukan.');
        
        // Cek Hak Akses Dosen terhadap Project
        $isAdvisor = $this->db->table('acad_final_projects')
            ->where('id', $log['project_id'])
            ->groupStart()
                ->where('advisor_1_id', $lecturer['id'])
                ->orWhere('advisor_2_id', $lecturer['id'])
            ->groupEnd()
            ->countAllResults();

        if (!$isAdvisor) return redirect()->back()->with('error', 'Akses ditolak.');

        // Update Status
        $status = $this->request->getPost('status') ?? 'Approved'; // Approved / Rejected
        
        $this->db->table('acad_project_logs')->where('id', $logId)->update([
            'status' => $status
        ]);

        $msg = ($status == 'Approved') ? 'Log bimbingan disetujui.' : 'Log bimbingan ditolak/revisi.';
        return redirect()->back()->with('success', $msg);
    }
    
    /**
     * Update Status Project (Progres Tahapan)
     * e.g. Dari 'Bimbingan' ke 'Seminar' atau 'Sidang'
     */
    public function update_status($projectId)
    {
        $userId = session()->get('userId');
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        
        $status = $this->request->getPost('status');
        
        // Validasi kepemilikan
        $exists = $this->db->table('acad_final_projects')
            ->where('id', $projectId)
            ->groupStart()
                ->where('advisor_1_id', $lecturer['id'])
                ->orWhere('advisor_2_id', $lecturer['id'])
            ->groupEnd()
            ->countAllResults();
            
        if ($exists && $status) {
            $this->db->table('acad_final_projects')->where('id', $projectId)->update([
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return redirect()->back()->with('success', 'Status progres tugas akhir diperbarui.');
        }
        
        return redirect()->back()->with('error', 'Gagal memperbarui status.');
    }

    /**
     * Dosen Menambahkan Log/Catatan Bimbingan
     * (Fitur Lembar Kontrol Dosen)
     */
    public function add_log_lecturer($projectId)
    {
        $userId = session()->get('userId');
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        
        if (!$lecturer) return redirect()->back()->with('error', 'Akses ditolak.');

        // Validasi kepemilikan
        $isAdvisor = $this->db->table('acad_final_projects')
            ->where('id', $projectId)
            ->groupStart()
                ->where('advisor_1_id', $lecturer['id'])
                ->orWhere('advisor_2_id', $lecturer['id'])
            ->groupEnd()
            ->countAllResults();

        if (!$isAdvisor) return redirect()->back()->with('error', 'Anda bukan pembimbing mahasiswa ini.');

        // Insert Log
        // Note: Status langsung 'Approved' karena diisi oleh Dosen
        $topic = $this->request->getPost('topic');
        $discussion = $this->request->getPost('discussion');
        
        $data = [
            'project_id' => $projectId,
            'date'       => $this->request->getPost('date'),
            'discussion' => "**[CATATAN DOSEN]**\n\n**Topik:** " . $topic . "\n**Catatan:** " . $discussion,
            'status'     => 'Approved', 
            'file_path'  => null,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('acad_project_logs')->insert($data);

        return redirect()->back()->with('success', 'Catatan bimbingan berhasil disimpan.');
    }
}