<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\PermissionModel;

class Roles extends BaseController
{
    protected $roleModel;
    protected $permModel;
    protected $db;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
        $this->permModel = new PermissionModel();
        $this->db = \Config\Database::connect();
        // Memuat helper form dan url untuk kebutuhan view dan redirect
        helper(['form', 'url']); 
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Role & Izin',
            'roles' => $this->roleModel->findAll()
        ];
        return view('settings/roles/index', $data);
    }

    public function new()
    {
        $data = [
            'title'     => 'Buat Role Baru',
            'perms'     => $this->permModel->findAll(),
            'role'      => [],
            'rolePerms' => []
        ];
        return view('settings/roles/form', $data);
    }

    public function create()
    {
        // 1. Simpan Role Baru
        $roleData = [
            'name' => $this->request->getPost('name')
        ];
        $roleId = $this->roleModel->insert($roleData);
        
        // 2. Simpan Permissions (Relasi Many-to-Many)
        $perms = $this->request->getPost('permissions');
        if ($perms) {
            $data = [];
            foreach($perms as $pId) {
                $data[] = [
                    'role_id'       => $roleId, 
                    'permission_id' => $pId
                ];
            }
            $this->db->table('role_permissions')->insertBatch($data);
        }

        return redirect()->to('/settings/roles')->with('success', 'Role berhasil dibuat.');
    }

    public function edit($id)
    {
        // Ambil data role
        $role = $this->roleModel->find($id);
        if (!$role) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Ambil permission yg sudah dimiliki role ini dari tabel pivot
        $rolePermsRaw = $this->roleModel->getPermissions($id);
        $rolePerms = array_column($rolePermsRaw, 'permission_id');

        $data = [
            'title'     => 'Edit Role',
            'perms'     => $this->permModel->findAll(),
            'role'      => $role,
            'rolePerms' => $rolePerms
        ];
        return view('settings/roles/form', $data);
    }

    public function update($id)
    {
        // 1. Update Nama Role
        $this->roleModel->update($id, ['name' => $this->request->getPost('name')]);

        // 2. Reset Permissions Lama (Hapus semua permission role ini)
        $this->db->table('role_permissions')->where('role_id', $id)->delete();
        
        // 3. Insert Ulang Permissions Baru
        $perms = $this->request->getPost('permissions');
        if ($perms) {
            $data = [];
            foreach($perms as $pId) {
                $data[] = [
                    'role_id'       => $id, 
                    'permission_id' => $pId
                ];
            }
            $this->db->table('role_permissions')->insertBatch($data);
        }

        return redirect()->to('/settings/roles')->with('success', 'Role berhasil diperbarui.');
    }

    public function delete($id)
    {
        // Hapus role (Cascade di database akan otomatis menghapus data di role_permissions)
        $this->roleModel->delete($id);
        return redirect()->to('/settings/roles')->with('success', 'Role berhasil dihapus.');
    }
}