<?php 

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\Student\StudentModel;
use App\Models\Student\StudentActivityModel;
use App\Models\Institution\ProgramModel;
use App\Models\Academic\KrsModel;
use App\Models\Academic\YearModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mahasiswa extends BaseController
{
    protected $stdModel;
    protected $activityModel;
    protected $prodiModel;
    protected $krsModel;
    protected $yearModel;
    protected $userModel;
    protected $db;

    public function __construct() {
        $this->stdModel      = new StudentModel();
        $this->activityModel = new StudentActivityModel();
        $this->prodiModel    = new ProgramModel();
        $this->krsModel      = new KrsModel();
        $this->yearModel     = new YearModel();
        $this->userModel     = new UserModel();
        $this->db            = \Config\Database::connect();
        helper(['form', 'url', 'number']);
    }

    /**
     * =========================================================================
     * 1. INDEX (PINTU MASUK CERDAS BERDASARKAN ROLE)
     * =========================================================================
     */
    public function index() {
        $role = session()->get('role');

        // Jika Mahasiswa, langsung arahkan ke KHS/Profil miliknya
        if ($role === 'mahasiswa') {
            return redirect()->to('/student/mahasiswa/khs');
        }

        // Jika Admin/Staff, tampilkan Tabel Daftar Mahasiswa
        $search   = $this->request->getGet('search');
        $prodi    = $this->request->getGet('prodi');
        $status   = $this->request->getGet('status');
        $angkatan = $this->request->getGet('angkatan');

        $builder = $this->stdModel->select('std_students.*, org_programs.name as prodi_name, org_programs.level as prodi_level')
            ->join('org_programs', 'org_programs.id = std_students.prodi_id', 'left')
            ->where('std_students.deleted_at', null);

        if ($search) {
            $builder->groupStart()
                    ->like('std_students.name', $search)
                    ->orLike('std_students.nim', $search)
                    ->groupEnd();
        }

        if ($prodi) $builder->where('std_students.prodi_id', $prodi);
        if ($status) $builder->where('std_students.status', $status);
        if ($angkatan) $builder->where('std_students.entry_year', $angkatan);

        // Hitung Statistik Realtime
        $stats = [
            'total'  => $this->db->table('std_students')->where('deleted_at', null)->countAllResults(),
            'aktif'  => $this->db->table('std_students')->where('deleted_at', null)->where('status', 'Aktif')->countAllResults(),
            'lulus'  => $this->db->table('std_students')->where('deleted_at', null)->where('status', 'Lulus')->countAllResults(),
            'cuti'   => $this->db->table('std_students')->where('deleted_at', null)->where('status', 'Cuti')->countAllResults(),
            'keluar' => $this->db->table('std_students')->where('deleted_at', null)->whereIn('status', ['Drop Out', 'Keluar'])->countAllResults(),
        ];

        $data = [
            'title'      => 'Data Pokok Mahasiswa',
            'students'   => $builder->orderBy('std_students.nim', 'DESC')->paginate(10, 'students'),
            'pager'      => $this->stdModel->pager,
            'prodis'     => $this->prodiModel->findAll(),
            'stats'      => $stats,
            'f_search'   => $search,
            'f_prodi'    => $prodi,
            'f_status'   => $status,
            'f_angkatan' => $angkatan
        ];

        return view('student/index', $data);
    }

    /**
     * =========================================================================
     * 2. CRUD: DETAIL, NEW, CREATE, EDIT, UPDATE, DELETE
     * =========================================================================
     */
    public function detail($id)
    {
        $student = $this->stdModel->getStudentDetail($id);
        if (!$student) throw PageNotFoundException::forPageNotFound('Data Mahasiswa Tidak Ditemukan');

        $userAccount = null;
        if ($student['user_id']) {
            $userAccount = $this->userModel->find($student['user_id']);
        }

        $data = [
            'title'   => 'Detail Mahasiswa',
            'student' => $student,
            'account' => $userAccount
        ];

        return view('student/detail', $data);
    }

    public function new()
    {
        $data = [
            'title'  => 'Tambah Mahasiswa',
            'prodis' => $this->prodiModel->findAll(),
            'std'    => [],
            'user'   => null
        ];
        return view('student/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'nim'  => 'required|is_unique[std_students.nim]',
            'name' => 'required',
            'nik'  => 'required|min_length[16]',
            'photo'=> 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Cek kembali form Anda (NIM harus unik).');
        }

        $this->db->transStart();

        // Fitur Auto-Sync Akun Login
        $newUserId = null;
        $username = $this->request->getPost('username');
        if (!empty($username)) {
            $roleMhs = $this->db->table('roles')->where('name', 'mahasiswa')->get()->getRow();
            $userData = [
                'username'   => $username,
                'password'   => password_hash($this->request->getPost('password') ?: '123456', PASSWORD_DEFAULT),
                'fullname'   => $this->request->getPost('name'),
                'role_id'    => $roleMhs ? $roleMhs->id : 3,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->userModel->insert($userData);
            $newUserId = $this->userModel->getInsertID();
        }

        // Upload Foto
        $filePhoto = $this->request->getFile('photo');
        $photoName = null;
        if($filePhoto && $filePhoto->isValid() && !$filePhoto->hasMoved()){
            $photoName = $filePhoto->getRandomName();
            $filePhoto->move('uploads/students', $photoName);
        }

        $stdData = $this->request->getPost();
        unset($stdData['username'], $stdData['password']);
        $stdData['user_id'] = $newUserId;
        $stdData['photo']   = $photoName;

        $this->stdModel->insert($stdData);
        
        $this->db->transComplete();

        return redirect()->to('/student/mahasiswa')->with('success', 'Data Mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $student = $this->stdModel->find($id);
        if (!$student) throw PageNotFoundException::forPageNotFound();

        $userAccount = null;
        if ($student['user_id']) {
            $userAccount = $this->userModel->find($student['user_id']);
        }

        $data = [
            'title'  => 'Edit Mahasiswa',
            'prodis' => $this->prodiModel->findAll(),
            'std'    => $student,
            'user'   => $userAccount
        ];
        return view('student/form', $data);
    }

    public function update($id)
    {
        $oldStd = $this->stdModel->find($id);
        if (!$oldStd) return redirect()->to('/student/mahasiswa')->with('error', 'Data tidak ditemukan.');

        $rules = [
            'name' => 'required',
            'nik'  => 'required|min_length[16]',
            'photo'=> 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]'
        ];

        // Validasi NIM unik jika berubah
        if ($oldStd['nim'] != $this->request->getPost('nim')) {
            $rules['nim'] = 'required|is_unique[std_students.nim]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Pastikan form diisi dengan benar.');
        }

        $this->db->transStart();

        // Fitur Auto-Sync Akun Login (Update/Create)
        $userId = $oldStd['user_id'];
        $username = $this->request->getPost('username');
        $newPass = $this->request->getPost('password');

        if (!empty($username)) {
            $roleMhs = $this->db->table('roles')->where('name', 'mahasiswa')->get()->getRow();
            $userData = [
                'username' => $username,
                'fullname' => $this->request->getPost('name'),
                'role_id'  => $roleMhs ? $roleMhs->id : 3
            ];

            if (!empty($newPass)) {
                $userData['password'] = password_hash($newPass, PASSWORD_DEFAULT);
            }

            if ($userId) {
                // Update
                $this->userModel->update($userId, $userData);
            } else {
                // Buat Baru jika admin baru menginputkan username
                if(empty($newPass)) $userData['password'] = password_hash('123456', PASSWORD_DEFAULT);
                $userData['created_at'] = date('Y-m-d H:i:s');
                $this->userModel->insert($userData);
                $userId = $this->userModel->getInsertID();
            }
        }

        // Upload Foto
        $filePhoto = $this->request->getFile('photo');
        $photoName = $oldStd['photo'];
        if($filePhoto && $filePhoto->isValid() && !$filePhoto->hasMoved()){
            if($photoName && file_exists('uploads/students/' . $photoName)){
                unlink('uploads/students/' . $photoName);
            }
            $photoName = $filePhoto->getRandomName();
            $filePhoto->move('uploads/students', $photoName);
        }

        $stdData = $this->request->getPost();
        unset($stdData['username'], $stdData['password']);
        $stdData['id']      = $id;
        $stdData['user_id'] = $userId;
        $stdData['photo']   = $photoName;

        $this->stdModel->save($stdData);

        $this->db->transComplete();

        return redirect()->to('/student/mahasiswa')->with('success', 'Data Mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->stdModel->delete($id);
        return redirect()->to('/student/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    /**
     * =========================================================================
     * 3. KARTU HASIL STUDI (KHS)
     * =========================================================================
     */
    public function khs()
    {
        $userId = session()->get('userId');
        $role = session()->get('role');

        $builder = $this->db->table('std_students')
            ->select('
                std_students.*, 
                org_programs.name as prodi_name, 
                org_faculties.name as faculty_name,
                advisor.name as advisor_name, 
                advisor.name_prefix, 
                advisor.name_suffix
            ')
            ->join('org_programs', 'org_programs.id = std_students.prodi_id', 'left')
            ->join('org_faculties', 'org_faculties.id = org_programs.faculty_id', 'left')
            ->join('acad_advisor_assignments adj', 'adj.student_id = std_students.id', 'left')
            ->join('hr_employees advisor', 'advisor.id = adj.lecturer_id', 'left');

        $student = null;
        if ($role === 'mahasiswa') {
            $student = $builder->where('std_students.user_id', $userId)->get()->getRowArray();
        } else {
            $studentId = $this->request->getGet('student_id');
            if ($studentId) {
                $student = $builder->where('std_students.id', $studentId)->get()->getRowArray();
            } else {
                return redirect()->to('/student/mahasiswa')->with('error', 'Silakan pilih mahasiswa dari tabel terlebih dahulu untuk melihat KHS.');
            }
        }

        if (!$student) {
            return redirect()->to('/dashboard')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        if (!empty($student['advisor_name'])) {
            $prefix = $student['name_prefix'] ? $student['name_prefix'] . ' ' : '';
            $suffix = $student['name_suffix'] ? ', ' . $student['name_suffix'] : '';
            $student['advisor_formatted'] = trim($prefix . $student['advisor_name'] . $suffix);
        } else {
            $student['advisor_formatted'] = '-';
        }

        $filterYearId = $this->request->getGet('year_id');
        $activeYear = $this->yearModel->getActive();
        $currentYearId = $filterYearId ? $filterYearId : ($activeYear['id'] ?? 0);
        $selectedYear = $this->yearModel->find($currentYearId);

        $historyYears = $this->db->table('acad_krs')
            ->select('acad_years.id, acad_years.name, acad_years.semester')
            ->join('acad_years', 'acad_years.id = acad_krs.acad_year_id')
            ->where('acad_krs.student_id', $student['id'])
            ->groupBy('acad_years.id')
            ->orderBy('acad_years.id', 'DESC')
            ->get()->getResultArray();

        $khsData = $this->krsModel->getStudentKrs($student['id'], $currentYearId);

        $totalSksSemester = 0;
        $totalBobotSemester = 0;
        
        foreach ($khsData as $k) {
            if (!empty($k['is_published']) && isset($k['grade_point'])) {
                $sks = intval($k['sks']);
                $point = floatval($k['grade_point']);
                $totalSksSemester += $sks;
                $totalBobotSemester += ($sks * $point);
            }
        }
        $ips = ($totalSksSemester > 0) ? round($totalBobotSemester / $totalSksSemester, 2) : 0.00;

        $allKrs = $this->db->table('acad_krs')
            ->select('grade_point, credits')
            ->join('acad_schedules', 'acad_schedules.id = acad_krs.schedule_id')
            ->join('learning_subjects', 'learning_subjects.id = acad_schedules.subject_id')
            ->where('acad_krs.student_id', $student['id'])
            ->where('acad_krs.is_published', 1)
            ->get()->getResultArray();

        $kumSks = 0;
        $kumBobot = 0;
        foreach($allKrs as $ak) {
            $ks = intval($ak['credits']);
            $kp = floatval($ak['grade_point']);
            $kumSks += $ks;
            $kumBobot += ($ks * $kp);
        }
        $ipk = ($kumSks > 0) ? round($kumBobot / $kumSks, 2) : 0.00;

        $groupedKhs = [];
        if (!empty($khsData)) {
            $label = ($selectedYear['name'] ?? '-') . ' ' . ($selectedYear['semester'] ?? '');
            $groupedKhs[$label] = $khsData;
        }

        $data = [
            'title'         => 'Kartu Hasil Studi',
            'student'       => $student,
            'khs'           => $groupedKhs,
            'selectedYear'  => $selectedYear,
            'historyYears'  => $historyYears,
            'activeYearId'  => $activeYear['id'] ?? 0,
            'ips'           => $ips,
            'ipk'           => $ipk,
            'totalSks'      => $totalSksSemester,
            'isOwnData'     => ($role === 'mahasiswa')
        ];

        return view('student/khs', $data);
    }
}