<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RoleModel;

class Users extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->db        = \Config\Database::connect();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Pengguna',
            'users' => $this->userModel->select('users.*, roles.name as role_name')
                                       ->join('roles', 'roles.id = users.role_id')
                                       ->findAll()
        ];
        return view('settings/users/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Pengguna Baru',
            'roles' => $this->roleModel->findAll(),
            'user'  => []
        ];
        return view('settings/users/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'username' => 'required|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'fullname' => 'required',
            'role_id'  => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Pastikan username unik dan password min 6 karakter.');
        }

        $fullname = $this->request->getPost('fullname');
        $roleId   = $this->request->getPost('role_id');

        // Gunakan Transaction agar sinkronisasi aman
        $this->db->transStart();

        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'fullname' => $fullname,
            'role_id'  => $roleId,
        ]);
        
        $newUserId = $this->userModel->getInsertID();

        // FITUR SINKRONISASI OTOMATIS: BUAT PROFIL IDENTITAS
        $this->syncProfile($newUserId, $roleId, $fullname);

        $this->db->transComplete();

        return redirect()->to('/settings/users')->with('success', 'User berhasil ditambahkan dan Profil Identitas otomatis dibuat.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Pengguna',
            'roles' => $this->roleModel->findAll(),
            'user'  => $this->userModel->find($id)
        ];
        return view('settings/users/form', $data);
    }

    public function update($id)
    {
        $rules = [
            'fullname' => 'required',
            'role_id'  => 'required',
            'username' => "required|is_unique[users.username,id,$id]"
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal.');
        }

        $fullname = $this->request->getPost('fullname');
        $roleId   = $this->request->getPost('role_id');

        $this->db->transStart();

        $data = [
            'id'       => $id,
            'username' => $this->request->getPost('username'),
            'fullname' => $fullname,
            'role_id'  => $roleId,
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->save($data);

        // FITUR SINKRONISASI OTOMATIS: UPDATE PROFIL IDENTITAS
        $this->syncProfile($id, $roleId, $fullname);

        $this->db->transComplete();

        return redirect()->to('/settings/users')->with('success', 'User berhasil diperbarui dan disinkronkan.');
    }

    public function delete($id)
    {
        if($id == session()->get('userId')) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        $this->userModel->delete($id);
        return redirect()->to('/settings/users')->with('success', 'User dihapus.');
    }

    /**
     * ===========================================================================
     * PRIVATE HELPER: SINKRONISASI AKUN LOGIN (USERS) KE TABEL PROFIL PEGAWAI/MHS
     * ===========================================================================
     * Mencegah adanya User "Hantu" yang bisa login tapi tidak terdaftar di sistem HR.
     */
    private function syncProfile($userId, $roleId, $fullname)
    {
        $role = $this->roleModel->find($roleId);
        if (!$role) return;

        $roleName = strtolower($role['name']);

        // 1. SINKRONISASI KE TABEL PEGAWAI (JIKA ROLE = DOSEN / KARYAWAN)
        if (in_array($roleName, ['dosen', 'karyawan'])) {
            $type = ($roleName == 'dosen') ? 'Dosen' : 'Tendik';
            
            $existingEmp = $this->db->table('hr_employees')->where('user_id', $userId)->get()->getRow();
            
            if ($existingEmp) {
                // Update nama dan tipe jabatan jika role berubah
                $this->db->table('hr_employees')->where('id', $existingEmp->id)->update([
                    'name' => $fullname,
                    'type' => $type,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                // Buat Profil Kosong agar Dosen tidak error saat klik menu Jadwal
                $dummyNik = date('YmdHis') . rand(10, 99); // NIK wajib diisikan
                $this->db->table('hr_employees')->insert([
                    'user_id'    => $userId,
                    'name'       => $fullname,
                    'nik'        => $dummyNik,
                    'gender'     => 'L', // Default
                    'type'       => $type,
                    'status'     => 'Aktif',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        // 2. SINKRONISASI KE TABEL MAHASISWA (JIKA ROLE = MAHASISWA)
        if ($roleName == 'mahasiswa') {
            $existingStd = $this->db->table('std_students')->where('user_id', $userId)->get()->getRow();
            
            if ($existingStd) {
                $this->db->table('std_students')->where('id', $existingStd->id)->update([
                    'name' => $fullname,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                $dummyNim = date('Y') . rand(10000, 99999);
                $dummyNik = date('YmdHis') . rand(10, 99);
                $this->db->table('std_students')->insert([
                    'user_id'    => $userId,
                    'name'       => $fullname,
                    'nim'        => $dummyNim,
                    'nik'        => $dummyNik,
                    'gender'     => 'L',
                    'status'     => 'Aktif',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }
}