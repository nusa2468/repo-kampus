<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah session login ada
        if (!session()->get('isLoggedIn')) {
            // Gunakan path absolut '/login' agar tidak error
            return redirect()->to('/login')->with('error', 'Sesi berakhir, silakan login kembali.');
        }

        // Cek Permission (Granular) jika argumen diberikan
        if ($arguments) {
            $userPermissions = session()->get('permissions') ?? [];
            $hasAccess = false;

            foreach ($arguments as $req) {
                if (in_array($req, $userPermissions)) {
                    $hasAccess = true;
                    break;
                }
            }

            if (!$hasAccess) {
                return redirect()->back()->with('error', 'Akses Ditolak: Anda tidak memiliki izin.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}