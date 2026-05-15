<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name'];
    
    // Ambil ID permissions yang dimiliki role ini
    public function getPermissions($roleId)
    {
        $db = \Config\Database::connect();
        return $db->table('role_permissions')
                  ->select('permission_id')
                  ->where('role_id', $roleId)
                  ->get()->getResultArray();
    }
}