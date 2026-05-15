<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;

class StudentProject extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'text', 'date']);
    }

    /**
     * Halaman Utama Project Mahasiswa
     */
    public function index()
    {
        $userId = session()->get('userId');
        
        // 1. Ambil Data Mahasiswa
        $student = $this->db->table('std_students')->where('user_id', $userId)->get()->getRowArray();
        
        if (!$student) {
            return redirect()->to('/dashboard')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        // 2. Cek Data Project
        // Menggunakan alias 'p' untuk tabel utama agar p.* terbaca jelas
        $project = $this->db->table('acad_final_projects p')
            ->select('p.*, 
                      e1.name as advisor1_name, e1.name_prefix as adv1_pre, e1.name_suffix as adv1_suf,
                      e2.name as advisor2_name, e2.name_prefix as adv2_pre, e2.name_suffix as adv2_suf')
            ->join('hr_employees e1', 'e1.id = p.advisor_1_id', 'left')
            ->join('hr_employees e2', 'e2.id = p.advisor_2_id', 'left')
            ->where('p.student_id', $student['id'])
            ->get()->getRowArray();

        // 3. Ambil Log Bimbingan
        $logs = [];
        if ($project) {
            $logs = $this->db->table('acad_project_logs')
                ->where('project_id', $project['id'])
                ->orderBy('date', 'DESC')
                ->orderBy('created_at', 'DESC')
                ->get()->getResultArray();
        }

        $data = [
            'title'   => 'Tugas Akhir / Skripsi',
            'student' => $student,
            'project' => $project,
            'logs'    => $logs
        ];

        return view('student/project_index', $data);
    }

    /**
     * Proses Pengajuan Judul Baru
     */
    public function create()
    {
        $userId = session()->get('userId');
        $student = $this->db->table('std_students')->where('user_id', $userId)->get()->getRowArray();

        $data = [
            'student_id' => $student['id'],
            'prodi_id'   => $student['prodi_id'],
            'type'       => $this->request->getPost('type'),
            'title'      => $this->request->getPost('title'),
            'description'=> $this->request->getPost('description'),
            'status'     => 'Pengajuan',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('acad_final_projects')->insert($data);

        return redirect()->to('/student/project')->with('success', 'Judul berhasil diajukan. Menunggu persetujuan Prodi.');
    }

    /**
     * Halaman Edit Project (Opsional / Helper)
     */
    public function edit($id)
    {
        return redirect()->to('/student/project');
    }

    /**
     * Proses Update Judul/Deskripsi
     */
    public function update($projectId)
    {
        $status = $this->request->getPost('current_status');
        
        if (!in_array($status, ['Pengajuan', 'Revisi'])) {
            return redirect()->back()->with('error', 'Tidak dapat mengubah data yang sedang diproses atau sudah disetujui.');
        }

        $data = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'updated_at'  => date('Y-m-d H:i:s')
        ];

        $this->db->table('acad_final_projects')->where('id', $projectId)->update($data);
        return redirect()->back()->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Tambah Log Bimbingan
     */
    public function add_log()
    {
        $projectId = $this->request->getPost('project_id');
        
        $file = $this->request->getFile('attachment');
        $fileName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/projects', $fileName);
        }

        $data = [
            'project_id' => $projectId,
            'date'       => $this->request->getPost('date'),
            'discussion' => $this->request->getPost('discussion'),
            'file_path'  => $fileName,
            'status'     => 'Pending',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('acad_project_logs')->insert($data);

        return redirect()->back()->with('success', 'Catatan bimbingan berhasil dikirim.');
    }
}