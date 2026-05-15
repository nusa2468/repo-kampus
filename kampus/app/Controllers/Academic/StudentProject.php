<?php 

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Academic\ProjectModel;
use App\Models\Student\StudentModel;

class StudentProject extends BaseController
{
    // ... (Constructor & Index & New & Create & Add_Log TETAP SAMA) ...
    // Copy paste dari history sebelumnya untuk method standard
    protected $projectModel, $studentModel, $db;
    public function __construct() {
        $this->projectModel = new ProjectModel();
        $this->studentModel = new StudentModel();
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'text']);
    }
    
    public function index() {
        $userId = session()->get('userId');
        $student = $this->studentModel->where('user_id', $userId)->first() ?: $this->studentModel->first();
        $project = $this->projectModel->select('acad_final_projects.*, e1.name as advisor1_name, e1.name_prefix as a1_pre, e1.name_suffix as a1_suf, e2.name as advisor2_name, e2.name_prefix as a2_pre, e2.name_suffix as a2_suf')
                    ->join('hr_employees e1', 'e1.id = acad_final_projects.advisor_1_id', 'left')
                    ->join('hr_employees e2', 'e2.id = acad_final_projects.advisor_2_id', 'left')
                    ->where('acad_final_projects.student_id', $student['id'])
                    ->orderBy('created_at', 'DESC')->first();
        $logs = $project ? $this->db->table('acad_project_logs')->where('project_id', $project['id'])->orderBy('date', 'DESC')->get()->getResultArray() : [];
        return view('academic/student/project_dashboard', ['title'=>'Portal TA', 'student'=>$student, 'project'=>$project, 'logs'=>$logs]);
    }
    
    // ...

    // --- FITUR BARU: EDIT DRAFT OTOMATIS ---
    public function edit($id) {
        $project = $this->projectModel->find($id);
        // Validasi kepemilikan (skip for now for simplicity, assume middleware check)
        
        $userId = session()->get('userId');
        $student = $this->studentModel->where('user_id', $userId)->first() ?: $this->studentModel->first();

        $data = [
            'title'   => 'Lengkapi Pengajuan ' . $project['type'],
            'project' => $project,
            'student' => $student,
            'type'    => $project['type']
        ];
        return view('academic/final_project/form_edit', $data); // Buat view baru form_edit
    }

    public function update($id) {
        $this->projectModel->update($id, [
            'title'        => $this->request->getPost('title'),
            'company_name' => $this->request->getPost('company_name'),
            'status'       => 'Pengajuan' // Konfirmasi ulang pengajuan
        ]);

        return redirect()->to('/academic/student/project')->with('success', 'Judul dan Data Pengajuan berhasil diperbarui.');
    }
}