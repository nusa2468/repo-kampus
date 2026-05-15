<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class JadwalPelajaranModel extends Model
{
    protected $table            = 'jadwal_pelajaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'kode_jenjang',
        'id_grup_siswa',     // Rombel (grup siswa)
        'id_kelas',          // Struktural kelas (bisa sama atau beda dengan grup)
        'id_mata_pelajaran',
        'id_guru',
        'id_tahun_ajaran',
        'id_kurikulum',
        'id_ruangan',
        'hari',
        'jam_mulai',
        'jam_selesai'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'kode_jenjang'       => 'required|max_length[10]',
        'id_grup_siswa'      => 'required|is_natural_no_zero',
        'id_kelas'           => 'required|is_natural_no_zero',
        'id_mata_pelajaran'  => 'required|is_natural_no_zero',
        'id_guru'            => 'required|is_natural_no_zero',
        'id_tahun_ajaran'    => 'required|is_natural_no_zero',
        'id_kurikulum'       => 'required|is_natural_no_zero',
        'id_ruangan'         => 'permit_empty|is_natural_no_zero',
        'hari'               => 'required|max_length[10]',
        'jam_mulai'          => 'required',
        'jam_selesai'        => 'required',
    ];

    protected $validationMessages = [
        'kode_jenjang' => [
            'required'   => 'Unit / Jenjang kerja wajib ditentukan.',
            'max_length' => 'Format kode jenjang tidak valid.'
        ],
        'id_kurikulum' => [
            'required'           => 'Kolom Kurikulum wajib diisi.',
            'is_natural_no_zero' => 'Kurikulum tidak valid.'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    protected $beforeInsert = ['checkJadwalConflict'];
    protected $beforeUpdate = ['checkJadwalConflict'];

    /**
     * Callback untuk mencegah konflik jadwal (guru, rombel, ruangan)
     */
    protected function checkJadwalConflict(array $data): array
    {
        if (!isset($data['data'])) {
            return $data;
        }

        $post = $data['data'];
        $id   = $data['id'][0] ?? null; // ID jadwal yang sedang diedit (jika ada)

        $idGrup     = $post['id_grup_siswa'] ?? null;
        $idGuru     = $post['id_guru'] ?? null;
        $idRuangan  = $post['id_ruangan'] ?? null;
        $hari       = $post['hari'] ?? null;
        $jamMulai   = $post['jam_mulai'] ?? null;
        $jamSelesai = $post['jam_selesai'] ?? null;
        $idTahun    = $post['id_tahun_ajaran'] ?? null;

        // Pastikan semua data krusial ada sebelum cek konflik
        if (!$idGrup || !$idGuru || !$hari || !$jamMulai || !$jamSelesai || !$idTahun) {
            return $data;
        }

        $builder = $this->db->table($this->table)
            ->where('hari', $hari)
            ->where('id_tahun_ajaran', $idTahun)
            ->where('deleted_at', null)
            ->groupStart()
                // Logika overlap waktu
                ->where('jam_mulai <', $jamSelesai)
                ->where('jam_selesai >', $jamMulai)
            ->groupEnd();

        // Jika sedang edit, jangan cek konflik dengan diri sendiri
        if ($id) {
            $builder->where('id !=', $id);
        }

        $existing = $builder->get()->getResultArray();

        foreach ($existing as $sched) {
            if ($sched['id_guru'] == $idGuru) {
                throw new RuntimeException("Konflik Guru: Guru ini sudah memiliki jadwal pada jam tersebut.");
            }
            if ($sched['id_grup_siswa'] == $idGrup) {
                throw new RuntimeException("Konflik Rombel: Rombongan belajar ini sudah memiliki jadwal pada jam tersebut.");
            }
            if (!empty($idRuangan) && $sched['id_ruangan'] == $idRuangan) {
                throw new RuntimeException("Konflik Ruangan: Ruangan ini sedang digunakan pada jam tersebut.");
            }
        }

        return $data;
    }

    /**
     * Scope unit/jenjang
     */
    public function scopeJenjang(string $kodeJenjang)
    {
        return $this->where($this->table . '.kode_jenjang', $kodeJenjang);
    }

    /**
     * Query dasar dengan join lengkap.
     * PERBAIKAN: Ubah jadi PUBLIC agar Controller bisa menggunakannya untuk pagination.
     * MENGGUNAKAN: join('pegawai as guru', ...) untuk fix error table guru doesn't exist.
     */
    public function getJadwalBuilder()
    {
        return $this->db->table($this->table)
            ->select('
                jadwal_pelajaran.*,
                grup_siswa.nama_grup,
                kelas.nama_kelas,
                mata_pelajaran.nama_mapel,
                guru.nama_lengkap as nama_guru,
                tahun_ajaran.tahun_ajaran,
                kurikulum.nama_kurikulum,
                sapras_ruangan.nama as nama_ruangan
            ')
            ->join('grup_siswa', 'grup_siswa.id = jadwal_pelajaran.id_grup_siswa', 'left')
            ->join('kelas', 'kelas.id = grup_siswa.id_kelas', 'left')
            ->join('mata_pelajaran', 'mata_pelajaran.id = jadwal_pelajaran.id_mata_pelajaran', 'left')
            // FIX: Menggunakan tabel "pegawai" dialiaskan sebagai "guru"
            ->join('pegawai as guru', 'guru.id = jadwal_pelajaran.id_guru', 'left')
            ->join('tahun_ajaran', 'tahun_ajaran.id = jadwal_pelajaran.id_tahun_ajaran', 'left')
            ->join('kurikulum', 'kurikulum.id = jadwal_pelajaran.id_kurikulum', 'left')
            ->join('sapras_ruangan', 'sapras_ruangan.id = jadwal_pelajaran.id_ruangan', 'left')
            ->where('jadwal_pelajaran.deleted_at', null);
    }

    /**
     * Ambil jadwal detail untuk absensi (per grup, hari, jenjang)
     */
    public function getJadwalDetail(?int $idGrup = null, ?string $hari = null, ?string $kodeJenjang = null): array
    {
        // Panggil getJadwalBuilder() yang sudah public dan fix
        $builder = $this->getJadwalBuilder();

        if ($idGrup) {
            $builder->where('jadwal_pelajaran.id_grup_siswa', $idGrup);
        }
        if ($hari) {
            $builder->where('jadwal_pelajaran.hari', $hari);
        }
        if ($kodeJenjang) {
            $builder->where('jadwal_pelajaran.kode_jenjang', $kodeJenjang);
        }

        return $builder->orderBy('FIELD(jadwal_pelajaran.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")')
                       ->orderBy('jadwal_pelajaran.jam_mulai', 'ASC')
                       ->get()
                       ->getResultArray();
    }

    /**
     * Jadwal berdasarkan tahun ajaran aktif
     */
    public function getJadwalDetailByTa(int $idTahunAjaran, ?int $idGrup = null, ?string $hari = null, ?string $kodeJenjang = null): array
    {
        $builder = $this->getJadwalBuilder()
                        ->where('jadwal_pelajaran.id_tahun_ajaran', $idTahunAjaran);

        if ($idGrup) {
            $builder->where('jadwal_pelajaran.id_grup_siswa', $idGrup);
        }
        if ($hari) {
            $builder->where('jadwal_pelajaran.hari', $hari);
        }
        if ($kodeJenjang) {
            $builder->where('jadwal_pelajaran.kode_jenjang', $kodeJenjang);
        }

        return $builder->orderBy('FIELD(jadwal_pelajaran.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")')
                       ->orderBy('jadwal_pelajaran.jam_mulai', 'ASC')
                       ->get()
                       ->getResultArray();
    }

    /**
     * Jadwal untuk portal guru
     */
    public function getJadwalByGuruIdAndTa(int $guruId, int $idTahunAjaran): array
    {
        return $this->getJadwalBuilder()
                    ->where('jadwal_pelajaran.id_guru', $guruId)
                    ->where('jadwal_pelajaran.id_tahun_ajaran', $idTahunAjaran)
                    ->orderBy('FIELD(jadwal_pelajaran.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")')
                    ->orderBy('jadwal_pelajaran.jam_mulai', 'ASC')
                    ->get()
                    ->getResultArray();
    }

    /**
     * Daftar rombel yang diajar guru
     */
    public function getKelasDiajarByGuru(int $idGuru, int $idTahunAjaran): array
    {
        return $this->db->table($this->table)
            ->select('jadwal_pelajaran.id_grup_siswa as grup_id, grup_siswa.nama_grup, kelas.nama_kelas')
            ->join('grup_siswa', 'grup_siswa.id = jadwal_pelajaran.id_grup_siswa')
            ->join('kelas', 'kelas.id = grup_siswa.id_kelas')
            ->where('jadwal_pelajaran.id_guru', $idGuru)
            ->where('jadwal_pelajaran.id_tahun_ajaran', $idTahunAjaran)
            ->where('jadwal_pelajaran.deleted_at', null)
            ->distinct()
            ->orderBy('kelas.nama_kelas', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Jadwal spesifik untuk absensi (grup + guru + hari)
     */
    public function getJadwalByKelasGuruHari(int $idGrup, int $idGuru, string $hari, int $idTahunAjaran): array
    {
        return $this->db->table($this->table)
            ->select('
                jadwal_pelajaran.id,
                jadwal_pelajaran.id_mata_pelajaran as id_mapel,
                jadwal_pelajaran.id_kurikulum,
                jadwal_pelajaran.id_ruangan,
                grup_siswa.nama_grup,
                kelas.nama_kelas,
                mata_pelajaran.nama_mapel,
                sapras_ruangan.nama as nama_ruangan
            ')
            ->join('grup_siswa', 'grup_siswa.id = jadwal_pelajaran.id_grup_siswa')
            ->join('kelas', 'kelas.id = grup_siswa.id_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.id = jadwal_pelajaran.id_mata_pelajaran')
            ->join('sapras_ruangan', 'sapras_ruangan.id = jadwal_pelajaran.id_ruangan', 'left')
            ->where('jadwal_pelajaran.id_grup_siswa', $idGrup)
            ->where('jadwal_pelajaran.id_guru', $idGuru)
            ->where('jadwal_pelajaran.hari', $hari)
            ->where('jadwal_pelajaran.id_tahun_ajaran', $idTahunAjaran)
            ->where('jadwal_pelajaran.deleted_at', null)
            ->get()
            ->getResultArray();
    }
}