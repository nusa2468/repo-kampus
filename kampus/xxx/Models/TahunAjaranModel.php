<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

/**
 * Model TahunAjaran (Scoped per Unit)
 * Menyimpan referensi periode akademik.
 * Validasi keunikan dan status aktif dibatasi berdasarkan 'kode_jenjang'.
 */
class TahunAjaranModel extends Model
{
    protected $table            = 'tahun_ajaran';
    protected $primaryKey       = 'id';
    
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $useSoftDeletes   = false;
    
    protected $allowedFields = [
        'kode_jenjang', 
        'tahun_ajaran', 
        'semester', 
        'status', 
        'tanggal_mulai', 
        'tanggal_selesai', 
        'keterangan'
    ];

    protected $useTimestamps     = true;
    protected $createdField      = 'created_at';
    protected $updatedField      = 'updated_at';

    // Callbacks
    protected $beforeInsert      = ['checkUniqueComposite', 'setExclusiveStatus'];
    protected $beforeUpdate      = ['checkUniqueComposite', 'setExclusiveStatus'];

    /**
     * Aturan Validasi
     */
    protected $validationRules = [
        'id'              => 'permit_empty|integer', 
        'kode_jenjang'    => 'required', // Wajib untuk scoping
        'tahun_ajaran'    => 'required|max_length[50]',
        'semester'        => 'required|in_list[Ganjil,Genap]',
        'status'          => 'required|in_list[aktif,tidak aktif]',
        'tanggal_mulai'   => 'permit_empty|valid_date',
        'tanggal_selesai' => 'permit_empty|valid_date',
        'keterangan'      => 'permit_empty|max_length[255]',
    ];
    
    protected $validationMessages = [
        'tahun_ajaran' => [
            'required' => 'Tahun Ajaran wajib diisi (contoh: 2024/2025).'
        ],
        'semester' => [
            'required' => 'Semester wajib ditentukan.'
        ]
    ];

    protected $skipValidation = false;

    /**
     * Mengambil data Tahun Ajaran dengan opsi filter.
     */
    public function getTahunAjaranWithJenjang($id = null, ?string $kode_jenjang = null, ?string $search = null)
    {
        $builder = $this->select('tahun_ajaran.*');
        
        if ($id) {
            return $builder->where('tahun_ajaran.id', $id)->first();
        }

        if ($kode_jenjang) {
            $builder->where('tahun_ajaran.kode_jenjang', $kode_jenjang);
        }

        if ($search) {
            $builder->groupStart()
                    ->like('tahun_ajaran.tahun_ajaran', $search)
                    ->orLike('tahun_ajaran.keterangan', $search)
                    ->groupEnd();
        }

        return $builder->orderBy('tahun_ajaran.status', 'ASC')
                       ->orderBy('tahun_ajaran.tahun_ajaran', 'DESC')
                       ->findAll();
    }

    /**
     * Mendapatkan Tahun Ajaran yang sedang aktif berdasarkan Unit.
     */
    public function getAktifByUnit(string $kode_jenjang)
    {
        return $this->where('status', 'aktif')
                    ->where('kode_jenjang', $kode_jenjang)
                    ->first();
    }
    
    // Fallback global jika diperlukan
    public function getAktif()
    {
        return $this->where('status', 'aktif')->first();
    }

    /**
     * [FIXED] Memastikan kombinasi tahun dan semester tidak ganda PER UNIT.
     */
    protected function checkUniqueComposite(array $data)
    {
        if (!isset($data['data']['tahun_ajaran'], $data['data']['semester'])) {
            return $data;
        }

        $tahunAjaran  = $data['data']['tahun_ajaran'];
        $semester     = $data['data']['semester'];
        
        // Ambil ID dari data (untuk update)
        $id = $data['id'][0] ?? $data['data'][$this->primaryKey] ?? null;

        // Mulai Query Cek
        $check = $this->where('tahun_ajaran', $tahunAjaran)
                      ->where('semester', $semester);

        // [FIX SCOPING] Cek kode_jenjang
        // Jika kode_jenjang ada di data yang dikirim, gunakan itu.
        if (isset($data['data']['kode_jenjang'])) {
            $check->where('kode_jenjang', $data['data']['kode_jenjang']);
        } elseif ($id) {
            // Jika update tapi kode_jenjang tidak dikirim, ambil dari DB existing
            $existing = $this->find($id);
            if ($existing) {
                $check->where('kode_jenjang', $existing['kode_jenjang']);
            }
        }

        // Exclude diri sendiri saat update
        if ($id) {
            $check->where('id !=', $id);
        }

        if ($check->countAllResults() > 0) {
            $unitMsg = isset($data['data']['kode_jenjang']) ? " di unit " . $data['data']['kode_jenjang'] : "";
            throw new RuntimeException("Data Tahun Ajaran {$tahunAjaran} Semester {$semester} sudah ada{$unitMsg}.");
        }

        return $data;
    }

    /**
     * [FIXED] Memastikan hanya ada SATU status 'aktif' PER UNIT.
     */
    protected function setExclusiveStatus(array $data): array
    {
        // Hanya jalankan jika status yang disimpan adalah 'aktif'
        if (isset($data['data']['status']) && strtolower($data['data']['status']) === 'aktif') {
            
            $currentId = $data['id'][0] ?? $data['data'][$this->primaryKey] ?? 0;
            $jenjang   = null;

            // Cari tahu jenjang target
            if (isset($data['data']['kode_jenjang'])) {
                $jenjang = $data['data']['kode_jenjang'];
            } elseif ($currentId) {
                // Jika update tapi tidak kirim jenjang, ambil dari DB
                $existing = $this->find($currentId);
                $jenjang  = $existing['kode_jenjang'] ?? null;
            }

            if ($jenjang) {
                // Nonaktifkan tahun ajaran lain HANYA di unit yang sama
                $this->builder()
                     ->where('kode_jenjang', $jenjang) // Scoped Reset
                     ->where('id !=', $currentId)
                     ->update(['status' => 'tidak aktif', 'updated_at' => date('Y-m-d H:i:s')]);
            }
        }
        
        return $data;
    }
}