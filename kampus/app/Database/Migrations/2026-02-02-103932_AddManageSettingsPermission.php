<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddManageSettingsPermission extends Migration
{
    public function up()
    {
        // 1. Tambahkan Permission Baru
        $this->db->table('permissions')->insert([
            'name'        => 'manage_settings',
            'description' => 'Mengelola User, Role, dan Permission'
        ]);

        $permissionId = $this->db->insertID();

        // 2. Cari Role Admin (Biasanya ID 1, tapi kita cari by name agar aman)
        $adminRole = $this->db->table('roles')->where('name', 'admin')->get()->getRow();

        if ($adminRole && $permissionId) {
            // 3. Berikan Permission ke Admin
            $this->db->table('role_permissions')->insert([
                'role_id'       => $adminRole->id,
                'permission_id' => $permissionId
            ]);
        }
    }

    public function down()
    {
        // Rollback: Hapus permission (Cascade akan menghapus data di role_permissions otomatis)
        $this->db->table('permissions')->where('name', 'manage_settings')->delete();
    }
}