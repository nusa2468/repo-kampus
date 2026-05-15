<?php 

namespace App\Controllers\Employee;

use App\Controllers\BaseController;
use App\Models\Employee\EmployeeModel;
use App\Models\Institution\ProgramModel;
use App\Models\UserModel;

class Staff extends BaseController
{
    protected $empModel;
    protected $prodiModel;
    protected $userModel;
    protected $db;

    public function __construct() {
        $this->empModel   = new EmployeeModel();
        $this->prodiModel = new ProgramModel();
        $this->userModel  = new UserModel();
        $this->db         = \Config\Database::connect();
        helper(['form', 'url']);
    }

    public function index() {
        // 1. Tangkap Parameter Filter
        $type   = $this->request->getGet('type');
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $prodi  = $this->request->getGet('prodi');

        $builder = $this->empModel->select('hr_employees.*, org_programs.name as homebase_name')
                                  ->join('org_programs', 'org_programs.id = hr_employees.homebase_id', 'left')
                                  ->where('hr_employees.deleted_at', null);

        // 2. Terapkan Filter Query
        if ($type) $builder->where('hr_employees.type', $type);
        if ($status) $builder->where('hr_employees.status', $status);
        if ($prodi) $builder->where('hr_employees.homebase_id', $prodi);

        if ($search) {
            $builder->groupStart()
                    ->like('hr_employees.name', $search)
                    ->orLike('hr_employees.nik', $search)
                    ->orLike('hr_employees.nidn', $search)
                    ->groupEnd();
        }

        // =====================================================================
        // STATISTIK KPI REALTIME DINAMIS BERDASARKAN FILTER TAB
        // =====================================================================
        $buildStatQuery = function($statStatus = null) use ($type) {
             $b = $this->db->table('hr_employees')->where('deleted_at', null);
             if ($type) $b->where('type', $type);
             if ($statStatus) $b->where('status', $statStatus);
             return $b->countAllResults();
        };

        $stats = [
            'total'  => $buildStatQuery(),
            'aktif'  => $buildStatQuery('Aktif'),
            'cuti'   => $buildStatQuery('Cuti'),
            'resign' => $buildStatQuery('Resign'),
        ];

        // Jika Tab "Semua", tambahkan hitungan Dosen & Tendik
        if (empty($type)) {
            $stats['dosen']  = $this->db->table('hr_employees')->where('deleted_at', null)->where('type', 'Dosen')->countAllResults();
            $stats['tendik'] = $this->db->table('hr_employees')->where('deleted_at', null)->where('type', 'Tendik')->countAllResults();
        }

        // Statistik Spesifik Dosen (Jafung & Pendidikan)
        $dosenStats = [];
        if (empty($type) || $type === 'Dosen') {
            $getDosenCount = function($field, $value, $isNotIn = false) {
                $b = $this->db->table('hr_employees')->where('deleted_at', null)->where('type', 'Dosen');
                if ($isNotIn) {
                    $b->groupStart()->whereNotIn($field, $value)->orWhere($field, null)->groupEnd();
                } else {
                    $b->where($field, $value);
                }
                return $b->countAllResults();
            };

            $dosenStats = [
                'jafung' => [
                    'Pengajar'     => $getDosenCount('functional_position', 'Tenaga Pengajar'),
                    'Asisten Ahli' => $getDosenCount('functional_position', 'Asisten Ahli'),
                    'Lektor'       => $getDosenCount('functional_position', 'Lektor'),
                    'Lektor K.'    => $getDosenCount('functional_position', 'Lektor Kepala'),
                    'Guru Besar'   => $getDosenCount('functional_position', 'Guru Besar'),
                ],
                'pendidikan' => [
                    'S2' => $getDosenCount('last_degree', 'S2'),
                    'S3' => $getDosenCount('last_degree', 'S3'),
                    'Lainnya' => $getDosenCount('last_degree', ['S2', 'S3'], true),
                ]
            ];
        }

        $data = [
            'title'       => 'Data Pegawai (PDDIKTI)',
            'employees'   => $builder->orderBy('hr_employees.name', 'ASC')->paginate(10, 'employees'),
            'pager'       => $this->empModel->pager,
            'prodis'      => $this->prodiModel->findAll(), // Kirim Data Prodi untuk Filter
            'filter_type' => $type,
            'f_search'    => $search,
            'f_status'    => $status,
            'f_prodi'     => $prodi,
            'stats'       => $stats,
            'dosenStats'  => $dosenStats
        ];
        return view('employee/index', $data);
    }

    public function new() {
        $data = [
            'title'  => 'Tambah Pegawai Baru',
            'prodis' => $this->prodiModel->findAll(),
            'emp'    => [],
            'user'   => null
        ];
        return view('employee/form', $data);
    }

    public function create() {
        $rules = [
            'name' => 'required',
            'nik'  => 'required|min_length[16]|is_unique[hr_employees.nik]',
            'type' => 'required',
            'photo'=> 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]'
        ];

        if ($this->request->getPost('username')) {
            $rules['username'] = 'required|min_length[5]|is_unique[users.username]';
            $rules['password'] = 'required|min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Cek kembali NIK atau ketersediaan Username.');
        }

        $this->db->transStart();

        $newUserId = null;
        if ($this->request->getPost('username')) {
            $roleId = ($this->request->getPost('type') == 'Dosen') ? 2 : 4;
            
            $userData = [
                'username'   => $this->request->getPost('username'),
                'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'fullname'   => $this->request->getPost('name'),
                'role_id'    => $roleId,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->userModel->insert($userData);
            $newUserId = $this->userModel->getInsertID();
        }

        $filePhoto = $this->request->getFile('photo');
        $photoName = null;
        if($filePhoto && $filePhoto->isValid() && !$filePhoto->hasMoved()){
            $photoName = $filePhoto->getRandomName();
            $filePhoto->move('uploads/photos', $photoName);
        }

        $this->empModel->save([
            'user_id'             => $newUserId,
            'name_prefix'         => $this->request->getPost('name_prefix'),
            'name'                => $this->request->getPost('name'),
            'name_suffix'         => $this->request->getPost('name_suffix'),
            'nik'                 => $this->request->getPost('nik'),
            'gender'              => $this->request->getPost('gender'),
            'birth_place'         => $this->request->getPost('birth_place'),
            'birth_date'          => $this->request->getPost('birth_date'),
            'email_campus'        => $this->request->getPost('email_campus'),
            'phone_number'        => $this->request->getPost('phone_number'),
            'photo'               => $photoName,
            'type'                => $this->request->getPost('type'),
            'status'              => $this->request->getPost('status'),
            'employment_status'   => $this->request->getPost('employment_status'),
            'nidn'                => $this->request->getPost('nidn'),
            'homebase_id'         => $this->request->getPost('homebase_id') ?: null,
            'functional_position' => $this->request->getPost('functional_position'),
            'rank_group'          => $this->request->getPost('rank_group'),
            'structural_position' => $this->request->getPost('structural_position'),
            'last_degree'         => $this->request->getPost('last_degree'),
            'last_institution'    => $this->request->getPost('last_institution'),
            'last_grad_year'      => $this->request->getPost('last_grad_year'),
            'expertise'           => $this->request->getPost('expertise'),
            'job_position'        => $this->request->getPost('job_position'),
        ]);

        $this->db->transComplete();

        return redirect()->to('/employee/staff')->with('success', 'Data Pegawai berhasil ditambahkan.');
    }

    public function edit($id) {
        $emp = $this->empModel->find($id);
        if (!$emp) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $user = null;
        if ($emp['user_id']) {
            $user = $this->userModel->find($emp['user_id']);
        }

        $data = [
            'title'  => 'Edit Data Pegawai',
            'prodis' => $this->prodiModel->findAll(),
            'emp'    => $emp,
            'user'   => $user 
        ];
        return view('employee/form', $data);
    }

    public function update($id) {
        $oldEmp = $this->empModel->find($id);
        
        $rules = [
            'name' => 'required',
            'type' => 'required',
            'photo'=> 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]'
        ];

        if ($oldEmp['nik'] != $this->request->getPost('nik')) {
             $rules['nik'] = 'required|min_length[16]|is_unique[hr_employees.nik]';
        }

        $username = $this->request->getPost('username');
        if (!empty($username)) {
            if ($oldEmp['user_id']) {
                $rules['username'] = "required|min_length[5]|is_unique[users.username,id,{$oldEmp['user_id']}]";
            } else {
                $rules['username'] = "required|min_length[5]|is_unique[users.username]";
            }
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Cek kembali ketersediaan NIK atau Username.');
        }

        $this->db->transStart();

        $userId = $oldEmp['user_id'];
        $newPass = $this->request->getPost('password');

        if (!empty($username)) {
            $roleId = ($this->request->getPost('type') == 'Dosen') ? 2 : 4;
            
            $userData = [
                'username' => $username,
                'fullname' => $this->request->getPost('name'),
                'role_id'  => $roleId
            ];

            if (!empty($newPass)) {
                $userData['password'] = password_hash($newPass, PASSWORD_DEFAULT);
            }

            if ($userId) {
                $this->userModel->update($userId, $userData);
            } else {
                if (empty($newPass)) {
                    $userData['password'] = password_hash('123456', PASSWORD_DEFAULT);
                }
                $userData['created_at'] = date('Y-m-d H:i:s');
                $this->userModel->insert($userData);
                $userId = $this->userModel->getInsertID(); 
            }
        }

        $filePhoto = $this->request->getFile('photo');
        $photoName = $oldEmp['photo'];
        if($filePhoto && $filePhoto->isValid() && !$filePhoto->hasMoved()){
            if($photoName && file_exists('uploads/photos/' . $photoName)){
                unlink('uploads/photos/' . $photoName);
            }
            $photoName = $filePhoto->getRandomName();
            $filePhoto->move('uploads/photos', $photoName);
        }

        $data = [
            'id'                  => $id,
            'user_id'             => $userId,
            'name_prefix'         => $this->request->getPost('name_prefix'),
            'name'                => $this->request->getPost('name'),
            'name_suffix'         => $this->request->getPost('name_suffix'),
            'nik'                 => $this->request->getPost('nik'),
            'gender'              => $this->request->getPost('gender'),
            'birth_place'         => $this->request->getPost('birth_place'),
            'birth_date'          => $this->request->getPost('birth_date'),
            'email_campus'        => $this->request->getPost('email_campus'),
            'phone_number'        => $this->request->getPost('phone_number'),
            'photo'               => $photoName,
            'type'                => $this->request->getPost('type'),
            'status'              => $this->request->getPost('status'),
            'employment_status'   => $this->request->getPost('employment_status'),
            'nidn'                => $this->request->getPost('nidn'),
            'homebase_id'         => $this->request->getPost('homebase_id') ?: null,
            'functional_position' => $this->request->getPost('functional_position'),
            'rank_group'          => $this->request->getPost('rank_group'),
            'structural_position' => $this->request->getPost('structural_position'),
            'last_degree'         => $this->request->getPost('last_degree'),
            'last_institution'    => $this->request->getPost('last_institution'),
            'last_grad_year'      => $this->request->getPost('last_grad_year'),
            'expertise'           => $this->request->getPost('expertise'),
            'job_position'        => $this->request->getPost('job_position'),
        ];

        $this->empModel->save($data);
        
        $this->db->transComplete();

        return redirect()->to('/employee/staff')->with('success', 'Data Pegawai & Akun berhasil diperbarui.');
    }

    public function detail($id) {
        $emp = $this->empModel->select('hr_employees.*, org_programs.name as homebase_name')
                              ->join('org_programs', 'org_programs.id = hr_employees.homebase_id', 'left')
                              ->where('hr_employees.id', $id)
                              ->first();
                              
        if (!$emp) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        
        $userAccount = null;
        if ($emp['user_id']) {
            $userAccount = $this->userModel->find($emp['user_id']);
        }

        $teaching = $this->db->table('hr_teaching_assignments')
                             ->select('hr_teaching_assignments.*, learning_subjects.name as subject_name, learning_subjects.code as subject_code')
                             ->join('learning_subjects', 'learning_subjects.id = hr_teaching_assignments.subject_id', 'left')
                             ->where('employee_id', $id)
                             ->orderBy('academic_year', 'DESC')
                             ->orderBy('semester', 'ASC')
                             ->get()->getResultArray();

        $data = ['title' => 'Profil Pegawai', 'employee' => $emp, 'account' => $userAccount, 'teaching' => $teaching];
        return view('employee/detail', $data);
    }

    public function delete($id) {
        $this->empModel->delete($id);
        return redirect()->to('/employee/staff')->with('success', 'Data Pegawai dihapus.');
    }
}