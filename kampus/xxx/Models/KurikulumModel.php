<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model Kurikulum (Enterprise Edition)
 * Mengelola standar kurikulum pendidikan per unit.
 * Fitur: Scope Unit (Sinkron dengan Modul Pembelajaran), Status Eksklusif per Unit, & Soft Deletes.
 */
class KurikulumModel extends Model
{
    // Flag untuk mencegah loop tak terbatas saat memperbarui status secara massal
    private static bool $isUpdatingStatus = false; 

    protected $table            = 'kurikulum';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Sinkronisasi Enterprise: Mengaktifkan Soft Deletes agar data tidak hilang permanen
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'kode_jenjang', 
        'kode_kurikulum',
        'nama_kurikulum', 
        'deskripsi', 
        'keterangan', 
        'status'
    ];

    // Otomatisasi Timestamps
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Callbacks untuk Integritas Data
    protected $beforeInsert  = ['setExclusiveStatus'];
    protected $beforeUpdate  = ['setExclusiveStatus'];

    /**
     * Aturan Validasi Sinkron dengan Database
     */
    protected $validationRules = [
        'id'             => 'permit_empty|integer', 
        'kode_jenjang'   => 'required|max_length[20]',
        'kode_kurikulum' => 'required|max_length[20]|is_unique[kurikulum.kode_kurikulum,id,{id}]',
        'nama_kurikulum' => 'required|max_length[100]',
        'status'         => 'required|in_list[aktif,tidak aktif]', 
    ];

    protected $validationMessages = [
        'kode_kurikulum' => [
            'is_unique' => 'Kode kurikulum ini sudah terdaftar dalam sistem.'
        ],
        'kode_jenjang'   => [
            'required' => 'Unit jenjang sekolah wajib ditentukan.'
        ]
    ];

    /**
     * Scope Unit (kode_jenjang)
     * Sinkron dengan filter pada Modul Pembelajaran dan Master Data lainnya.
     */
    public function filterByUnit(?string $kode_jenjang)
    {
        if ($kode_jenjang && !in_array(strtoupper($kode_jenjang), ['GLOBAL', 'YAYASAN'])) {
            $this->where('kurikulum.kode_jenjang', $kode_jenjang);
        }
        return $this;
    }

    /**
     * Mengambil data kurikulum lengkap dengan informasi nama unit/jenjang.
     * @param string|null $kode_jenjang Filter unit
     */
    public function getKurikulumWithJenjang(?string $kode_jenjang = null)
    {
        $builder = $this->select('kurikulum.*, js.nama_jenjang as unit_sekolah');
        $builder->join('jenjang_sekolah js', 'js.kode_jenjang = kurikulum.kode_jenjang', 'left');
        
        $this->filterByUnit($kode_jenjang);
        
        // Urutkan berdasarkan urutan jenjang dan status aktif terlebih dahulu
        return $builder->orderBy('js.urutan', 'ASC')
                       ->orderBy('kurikulum.status', 'ASC') 
                       ->orderBy('kurikulum.nama_kurikulum', 'ASC')
                       ->findAll();
    }

    /**
     * Mendapatkan kurikulum yang sedang aktif untuk unit tertentu.
     */
    public function getAktifByUnit(string $kode_jenjang)
    {
        return $this->where('kode_jenjang', $kode_jenjang)
                    ->where('status', 'aktif')
                    ->first();
    }

    /**
     * Business Logic Callback: 
     * Memastikan hanya ada SATU kurikulum berstatus 'aktif' untuk setiap Jenjang.
     */
    protected function setExclusiveStatus(array $data): array
    {
        // Jika sedang dalam proses update massal atau status bukan 'aktif', lewati
        if (self::$isUpdatingStatus || ($data['data']['status'] ?? '') !== 'aktif') {
            return $data;
        }

        $currentId = $data['id'][0] ?? null;
        $targetUnit = $data['data']['kode_jenjang'] ?? null;

        // Jika kode_jenjang tidak ada (biasanya saat update), ambil dari database
        if (!$targetUnit && $currentId) {
            $dbRow = $this->db->table($this->table)->select('kode_jenjang')->where('id', $currentId)->get()->getRow();
            if ($dbRow) $targetUnit = $dbRow->kode_jenjang;
        }

        // Jalankan pembersihan status aktif lainnya untuk jenjang yang sama
        if ($targetUnit) {
            self::$isUpdatingStatus = true;
            
            try {
                $this->db->table($this->table)
                         ->where('kode_jenjang', $targetUnit)
                         ->where('status', 'aktif')
                         ->update(['status' => 'tidak aktif', 'updated_at' => date('Y-m-d H:i:s')]);
            } catch (\Throwable $e) {
                log_message('error', 'KurikulumModel setExclusiveStatus Error: ' . $e->getMessage());
            } finally {
                self::$isUpdatingStatus = false;
            }
        }

        return $data;
    }
}