<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) return redirect()->to('/dashboard');
        return view('auth/login', ['title' => 'Login SSO | POLMET']);
    }

    public function attemptLogin()
    {
        $db = \Config\Database::connect();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $db->table('users')
                   ->select('users.*, roles.name as role_name')
                   ->join('roles', 'roles.id = users.role_id')
                   ->where('username', $username)
                   ->get()->getRowArray();

        if ($user && password_verify($password, $user['password'])) {
            $permissions = $db->table('role_permissions')
                              ->select('permissions.name')
                              ->join('permissions', 'permissions.id = role_permissions.permission_id')
                              ->where('role_id', $user['role_id'])
                              ->get()->getResultArray();
            
            $permList = array_column($permissions, 'name');

            session()->set([
                'userId'      => $user['id'],
                'username'    => $user['username'],
                'fullname'    => $user['fullname'],
                'role'        => $user['role_name'],
                'permissions' => $permList,
                'isLoggedIn'  => true
            ]);

            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau Password salah.');
    }

    public function logout()
    {
        session()->destroy();
        // PERUBAHAN DI SINI: Redirect ke Landing Page (/) bukan ke Login
        return redirect()->to('/');
    }
}