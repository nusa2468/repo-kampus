<?php 
namespace App\Controllers\Learning;

use App\Controllers\BaseController;
use App\Models\Learning\RpsModel;
use App\Models\Learning\RpsDetailModel;
use App\Models\Learning\SubjectModel;
use App\Models\Institution\UniversityModel;
use App\Models\Institution\ProgramModel;

class Rps extends BaseController
{
    protected $rpsModel, $detailModel, $subModel, $programModel, $db;

    public function __construct() {
        $this->rpsModel = new RpsModel();
        $this->detailModel = new RpsDetailModel();
        $this->subModel = new SubjectModel();
        $this->programModel = new ProgramModel();
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'text']);
    }

    public function index() {
        $search   = $this->request->getGet('search');
        $semester = $this->request->getGet('semester');
        $status   = $this->request->getGet('status');
        $prodi    = $this->request->getGet('prodi');

        $tab = $this->request->getGet('tab') ?? 'dashboard';
        if ($search || $semester || $status || $prodi || $this->request->getGet('page_rps')) {
            $tab = 'list';
        }

        $builder = $this->subModel->select('learning_subjects.id as subject_id, learning_subjects.name as mk_name, learning_subjects.code as mk_code, learning_subjects.credits as sks, learning_subjects.credits_theory, learning_subjects.credits_practicum, learning_subjects.credits_field, learning_subjects.subject_group, learning_subjects.semester as default_semester, learning_rps.id as rps_id, learning_rps.status as rps_status, learning_rps.semester_applied, users.fullname as dosen_name, org_programs.name as prodi_name')
            ->join('learning_rps', 'learning_rps.subject_id = learning_subjects.id AND learning_rps.deleted_at IS NULL', 'left')
            ->join('users', 'users.id = learning_rps.created_by', 'left')
            ->join('org_programs', 'org_programs.id = learning_subjects.prodi_id', 'left')
            ->where('learning_subjects.deleted_at', null);

        $this->applyFilters($builder, $search, $semester, $status, $prodi);

        // Kunci pengurutan selalu berdasarkan Semester MK lalu Kode MK
        $rps_list = $builder->orderBy('learning_subjects.semester', 'ASC')
                            ->orderBy('learning_subjects.code', 'ASC')
                            ->paginate(10, 'rps');

        $allStats = $this->db->table('learning_subjects ls')
                       ->select('r.id as rps_id, r.status as rps_status')
                       ->join('learning_rps r', 'r.subject_id = ls.id AND r.deleted_at IS NULL', 'left')
                       ->where('ls.deleted_at', null);
        
        if ($prodi) $allStats->where('ls.prodi_id', $prodi);
        $allStats = $allStats->get()->getResultArray();
        
        $published = count(array_filter($allStats, fn($i) => ($i['rps_status'] ?? '') == 'published'));
        $draft     = count(array_filter($allStats, fn($i) => ($i['rps_status'] ?? '') == 'draft'));
        $missing   = count(array_filter($allStats, fn($i) => empty($i['rps_id'])));
        $total     = count($allStats);

        $data = [
            'title'      => 'Monitoring & Evaluasi RPS',
            'activeTab'  => $tab,
            'rps_list'   => $rps_list,
            'pager'      => $this->subModel->pager,
            'prodis'     => $this->programModel->orderBy('level', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'published'  => $published,
            'draft'      => $draft,
            'missing'    => $missing,
            'coverage'   => $total > 0 ? round((($total - $missing) / $total) * 100) : 0,
            'total_mk'   => $total,
            'f_search'   => $search,
            'f_semester' => $semester,
            'f_status'   => $status,
            'f_prodi'    => $prodi
        ];
        return view('learning/rps/index', $data);
    }

    public function printList() {
        $search   = $this->request->getGet('search');
        $semester = $this->request->getGet('semester');
        $status   = $this->request->getGet('status');
        $prodi    = $this->request->getGet('prodi');

        $builder = $this->subModel->select('learning_subjects.id as subject_id, learning_subjects.name as mk_name, learning_subjects.code as mk_code, learning_subjects.credits as sks, learning_subjects.credits_theory, learning_subjects.credits_practicum, learning_subjects.credits_field, learning_subjects.semester as default_semester, learning_rps.id as rps_id, learning_rps.status as rps_status, learning_rps.semester_applied, users.fullname as dosen_name, org_programs.name as prodi_name, org_programs.level as prodi_level')
            ->join('learning_rps', 'learning_rps.subject_id = learning_subjects.id AND learning_rps.deleted_at IS NULL', 'left')
            ->join('users', 'users.id = learning_rps.created_by', 'left')
            ->join('org_programs', 'org_programs.id = learning_subjects.prodi_id', 'left')
            ->where('learning_subjects.deleted_at', null);

        $this->applyFilters($builder, $search, $semester, $status, $prodi);

        $prodiName = 'Semua Program Studi';
        if ($prodi) {
            $pData = $this->programModel->find($prodi);
            if ($pData) $prodiName = $pData['level'] . ' - ' . $pData['name'];
        }

        $univModel = new UniversityModel();
        $data = [
            'title'      => 'Daftar Monitoring RPS',
            'rps_list'   => $builder->orderBy('learning_subjects.semester', 'ASC')->orderBy('learning_subjects.code', 'ASC')->findAll(),
            'university' => $univModel->first(),
            'filters'    => ['prodi' => $prodiName, 'semester' => $semester ?: 'Semua', 'status' => $status ?: 'Semua', 'search' => $search]
        ];
        
        return view('learning/rps/print_list', $data);
    }

    public function printRecap() {
        $prodi = $this->request->getGet('prodi');

        $builder = $this->db->table('learning_subjects ls')
            ->select('ls.semester, 
                      COUNT(ls.id) as total_mk, 
                      SUM(CASE WHEN r.status = "published" THEN 1 ELSE 0 END) as published,
                      SUM(CASE WHEN r.status = "draft" THEN 1 ELSE 0 END) as draft,
                      SUM(CASE WHEN r.id IS NULL THEN 1 ELSE 0 END) as missing')
            ->join('learning_rps r', 'r.subject_id = ls.id AND r.deleted_at IS NULL', 'left')
            ->where('ls.deleted_at', null);

        $prodiName = 'Semua Program Studi';
        if ($prodi) {
            $pData = $this->programModel->find($prodi);
            if ($pData) {
                $prodiName = $pData['level'] . ' - ' . $pData['name'];
                $builder->where('ls.prodi_id', $prodi);
            }
        }

        $univModel = new UniversityModel();
        $data = [
            'title'      => 'Rekapitulasi Ketersediaan RPS',
            'recap'      => $builder->groupBy('ls.semester')->orderBy('ls.semester', 'ASC')->get()->getResultArray(),
            'university' => $univModel->first(),
            'filters'    => ['prodi' => $prodiName]
        ];
        
        return view('learning/rps/print_recap', $data);
    }

    private function applyFilters($builder, $search, $semester, $status, $prodi) {
        if (!empty($search)) {
            $builder->groupStart()
                    ->like('learning_subjects.name', $search)
                    ->orLike('learning_subjects.code', $search)
                    ->groupEnd();
        }
        
        // =================================================================
        // PERBAIKAN FATAL BUG CI4 ESCAPING: MENGGUNAKAN FUNGSI MOD() SQL
        // =================================================================
        if (!empty($semester)) {
            if ($semester === 'ganjil') {
                $builder->where('MOD(learning_subjects.semester, 2) =', 1);
            } elseif ($semester === 'genap') {
                $builder->where('MOD(learning_subjects.semester, 2) =', 0);
            } else {
                $builder->where('learning_subjects.semester', $semester);
            }
        }
        
        if (!empty($status)) {
            if ($status === 'empty') $builder->where('learning_rps.id IS NULL');
            else $builder->where('learning_rps.status', $status);
        }
        
        if (!empty($prodi)) {
            $builder->where('learning_subjects.prodi_id', $prodi);
        }
    }

    public function new() {
        $data = [
            'title' => 'Buat RPS Baru',
            'subjects' => $this->subModel->orderBy('name', 'ASC')->findAll(),
            'rps' => [], 'details' => [],
            'selected_subject' => $this->request->getGet('subject_id')
        ];
        return view('learning/rps/form', $data);
    }

    public function create() {
        try {
            $subjectId = $this->request->getPost('subject_id');
            if (empty($subjectId)) return redirect()->back()->withInput()->with('error', 'Gagal! Pilih Mata Kuliah.');

            $rpsId = $this->rpsModel->insert([
                'subject_id' => $subjectId,
                'semester_applied' => $this->request->getPost('semester_applied'),
                'cpl_prodi' => $this->request->getPost('cpl_prodi'),
                'cpmk' => $this->request->getPost('cpmk'),
                'course_description' => $this->request->getPost('course_description'),
                'references' => $this->request->getPost('references'),
                'created_by' => session()->get('userId') ?? 1,
                'status' => 'published'
            ]);

            if (!$rpsId) return redirect()->back()->withInput()->with('error', 'Gagal simpan header RPS. Pastikan allowedFields model RPS sudah benar.');

            $this->saveDetails($rpsId, $subjectId, $this->request->getPost('details'));

            return redirect()->to('/learning/rps')->with('success', 'RPS, Kuis, & Tugas berhasil disusun dan disinkronkan ke Bank Soal.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error Database: ' . $e->getMessage());
        }
    }

    public function edit($id) {
        $rps = $this->rpsModel->find($id);
        if (!$rps) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $detailsRaw = $this->detailModel->getDetailsByRps($id);
        $details = [];
        
        foreach($detailsRaw as $dt) {
            $idx = $dt['week_number'] - 1; 
            
            $quizzes = [];
            $bankKuis = $this->db->table('learning_question_banks')
                                 ->where('rps_detail_id', $dt['id'])->where('type', 'Kuis')->get()->getRowArray();
            if ($bankKuis) {
                $quizzes = $this->db->table('learning_questions')
                                    ->select('question_text as q, option_a as a, option_b as b, option_c as c, option_d as d, correct_answer as ans')
                                    ->where('bank_id', $bankKuis['id'])->get()->getResultArray();
            }

            $details[$idx] = [
                'id' => $dt['id'],
                'ability' => $dt['ability_final'],
                'material' => $dt['learning_materials'],
                'method' => $dt['methods'],
                'time' => $dt['time_allocation'],
                'assessment' => $dt['assessment_criteria'],
                'bobot' => $dt['bobot'],
                'link' => $dt['attachment_link'],
                'existing_file' => $dt['attachment_file'],
                'task_description' => $dt['task_description'],
                'task_answer_key' => $dt['task_answer_key'],
                'quizzes' => $quizzes
            ];
        }

        $data = [
            'title' => 'Edit RPS',
            'subjects' => $this->subModel->orderBy('name', 'ASC')->findAll(),
            'rps' => $rps, 'details' => $details
        ];
        return view('learning/rps/form', $data);
    }

    public function update($id) {
        try {
            $subjectId = $this->request->getPost('subject_id');
            if (empty($subjectId)) return redirect()->back()->withInput()->with('error', 'Gagal! ID Mata Kuliah tidak terbaca.');

            $this->rpsModel->update($id, [
                'subject_id' => $subjectId,
                'semester_applied' => $this->request->getPost('semester_applied'),
                'cpl_prodi' => $this->request->getPost('cpl_prodi'),
                'cpmk' => $this->request->getPost('cpmk'),
                'course_description' => $this->request->getPost('course_description'),
                'references' => $this->request->getPost('references'),
            ]);

            $oldDetails = $this->detailModel->getDetailsByRps($id);
            $existingFilesMap = [];
            $oldDetailIds = [];
            
            foreach($oldDetails as $od) {
                $existingFilesMap[$od['week_number']] = $od['attachment_file'];
                $oldDetailIds[] = $od['id'];
            }

            if (!empty($oldDetailIds)) {
                $banksToDelete = $this->db->table('learning_question_banks')
                    ->whereIn('rps_detail_id', $oldDetailIds)
                    ->get()->getResultArray();
                    
                if (!empty($banksToDelete)) {
                    $bankIds = array_column($banksToDelete, 'id');
                    $this->db->table('learning_questions')->whereIn('bank_id', $bankIds)->delete();
                    $this->db->table('learning_question_banks')->whereIn('id', $bankIds)->delete();
                }
            }

            $this->detailModel->where('rps_id', $id)->delete();
            $this->saveDetails($id, $subjectId, $this->request->getPost('details'), $existingFilesMap);

            return redirect()->to('/learning/rps')->with('success', 'RPS berhasil diperbarui dan disinkronkan ulang.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error Database: ' . $e->getMessage());
        }
    }

    public function delete($id) {
        $details = $this->detailModel->getDetailsByRps($id);
        $detailIds = array_column($details, 'id');

        if (!empty($detailIds)) {
            $banks = $this->db->table('learning_question_banks')->whereIn('rps_detail_id', $detailIds)->get()->getResultArray();
            if (!empty($banks)) {
                $bankIds = array_column($banks, 'id');
                $this->db->table('learning_questions')->whereIn('bank_id', $bankIds)->delete();
                $this->db->table('learning_question_banks')->whereIn('id', $bankIds)->delete();
            }
        }

        $this->rpsModel->delete($id);
        return redirect()->to('/learning/rps')->with('success', 'Dokumen RPS beserta Bank Soal otomatisnya telah dihapus.');
    }

    public function detail($id) {
        $rps = $this->rpsModel->getRpsFull($id);
        if (!$rps) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'title' => 'Detail RPS', 'rps' => $rps,
            'details' => $this->detailModel->getDetailsByRps($id)
        ];
        return view('learning/rps/detail', $data);
    }

    private function saveDetails($rpsId, $subjectId, $details, $existingFilesMap = []) {
        if (!$rpsId || empty($details)) return;

        foreach ($details as $weekIndex => $dt) {
            $weekNum = $weekIndex + 1;
            
            $file = $this->request->getFile("details.$weekIndex.attachment_file");
            $fileName = $existingFilesMap[$weekNum] ?? null; 
            
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $fileName = $file->getRandomName();
                if (!is_dir('uploads/materials')) mkdir('uploads/materials', 0777, true);
                $file->move('uploads/materials', $fileName);
            }

            $this->detailModel->insert([
                'rps_id' => $rpsId,
                'week_number' => $weekNum,
                'ability_final' => $dt['ability'] ?? '',
                'learning_materials' => $dt['material'] ?? '',
                'methods' => $dt['method'] ?? '',
                'time_allocation' => $dt['time'] ?? '',
                'assessment_criteria' => $dt['assessment'] ?? '',
                'bobot' => $dt['bobot'] ?? 0,
                'attachment_file' => $fileName,
                'attachment_link' => $dt['link'] ?? null,
                'task_description' => $dt['task_description'] ?? null,
                'task_answer_key' => $dt['task_answer_key'] ?? null,
            ]);
            $detailId = $this->db->insertID();

            if (!empty($dt['task_description'])) {
                $this->db->table('learning_question_banks')->insert([
                    'subject_id'    => $subjectId,
                    'rps_detail_id' => $detailId,
                    'title'         => "Tugas Esai RPS - Minggu Ke-$weekNum",
                    'description'   => "Dibuat otomatis dari pengisian RPS Mingguan.",
                    'type'          => 'Tugas',
                    'created_by'    => session()->get('userId') ?? 1,
                    'created_at'    => date('Y-m-d H:i:s')
                ]);
                $bankTugasId = $this->db->insertID();

                $this->db->table('learning_questions')->insert([
                    'bank_id'       => $bankTugasId,
                    'question_type' => 'Essay',
                    'question_text' => $dt['task_description'],
                    'essay_answer'  => $dt['task_answer_key'] ?? '',
                    'difficulty'    => 'Medium',
                    'created_at'    => date('Y-m-d H:i:s')
                ]);
            }

            if (!empty($dt['quizzes'])) {
                $hasValidQuestion = false;
                foreach ($dt['quizzes'] as $q) {
                    if (!empty($q['q'])) {
                        $hasValidQuestion = true;
                        break;
                    }
                }

                if ($hasValidQuestion) {
                    $this->db->table('learning_question_banks')->insert([
                        'subject_id'    => $subjectId,
                        'rps_detail_id' => $detailId,
                        'title'         => "Kuis Pilihan Ganda RPS - Minggu Ke-$weekNum",
                        'description'   => "Dibuat otomatis dari pengisian Kuis RPS.",
                        'type'          => 'Kuis',
                        'created_by'    => session()->get('userId') ?? 1,
                        'created_at'    => date('Y-m-d H:i:s')
                    ]);
                    $bankKuisId = $this->db->insertID();

                    $quizBatch = [];
                    foreach ($dt['quizzes'] as $q) {
                        if (empty($q['q'])) continue;
                        $quizBatch[] = [
                            'bank_id'        => $bankKuisId,
                            'question_type'  => 'PG',
                            'question_text'  => $q['q'],
                            'option_a'       => $q['a'] ?? '',
                            'option_b'       => $q['b'] ?? '',
                            'option_c'       => $q['c'] ?? '',
                            'option_d'       => $q['d'] ?? '',
                            'correct_answer' => $q['ans'] ?? 'A',
                            'difficulty'     => 'Medium',
                            'created_at'     => date('Y-m-d H:i:s')
                        ];
                    }
                    if (!empty($quizBatch)) {
                        $this->db->table('learning_questions')->insertBatch($quizBatch);
                    }
                }
            }
        }
    }
}