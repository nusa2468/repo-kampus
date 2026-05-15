<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'POLMET SUMATRA | Politeknik Metalurgi Sumatra',
            // Data prodi dummy untuk landing page
            'prodi' => [
                [
                    'nama' => 'D4 Teknologi Metalurgi', 
                    'akreditasi' => 'Baik Sekali', 
                    'gelar' => 'S.Tr.T',
                    'deskripsi' => 'Ekstraksi mineral, peleburan (smelting), dan pemurnian logam.'
                ],
                [
                    'nama' => 'D4 Teknologi Kimia Industri', 
                    'akreditasi' => 'Baik Sekali', 
                    'gelar' => 'S.Tr.T',
                    'deskripsi' => 'Pengolahan material menggunakan reaksi kimia dan kontrol kualitas laboratorium.'
                ],
                [
                    'nama' => 'D4 Teknologi Rekayasa Otomasi', 
                    'akreditasi' => 'Baik', 
                    'gelar' => 'S.Tr.T',
                    'deskripsi' => 'Sistem kontrol robotik dan instrumen digital di lini produksi.'
                ],
                [
                    'nama' => 'D3 Teknik Perawatan Mesin Industri', 
                    'akreditasi' => 'Baik', 
                    'gelar' => 'A.Md.T',
                    'deskripsi' => 'Perawatan alat-alat berat pengolah mineral (crusher, kiln, conveyor).'
                ],
                [
                    'nama' => 'D4 Logistik Pertambangan & Mineral', 
                    'akreditasi' => 'Baik Sekali', 
                    'gelar' => 'S.Tr.Log',
                    'deskripsi' => 'Manajemen rantai pasok dari tambang ke pabrik hingga pengiriman ekspor.'
                ]
            ]
        ];
        return view('pages/landing_page', $data);
    }

    // Method Baru untuk Portal Publik
    public function portal()
    {
        $data = [
            'title' => 'Portal Digital Library | POLMET SUMATRA'
        ];
        // Memanggil view yang baru saja kita buat/rename
        return view('pages/repository_public', $data);
    }
}