<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiSiswaModel extends Model
{
    protected $table            = 'absensi_siswa';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'kode_jenjang',
        'id_jadwal',
        'id_siswa',
        'tanggal',
        'status',
        'keterangan',
    ];

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'kode_jenjang' => 'required|max_length[20]',
        'id_jadwal'    => 'required|integer',
        'id_siswa'     => 'required|integer',
        'tanggal'      => 'required|valid_date',
        'status'       => 'required|in_list[hadir,sakit,izin,alpa,Hadir,H,Masuk,Present]',
        'keterangan'   => 'permit_empty|max_length[255]',
    ];

    /**
     * Scope: Filter berdasarkan unit/jenjang menggunakan kolom denormalisasi
     */
    public function scopeJenjang(string $kodeJenjang)
    {
        return $this->where($this->table . '.kode_jenjang', $kodeJenjang);
    }

    /**
     * Query utama untuk riwayat absensi (return Builder untuk pagination)
     */
    public function getAbsensiLengkap(string $kodeJenjang = null, ?string $tanggal = null, ?int $idGrup = null)
    {
        $builder = $this->select('
                absensi_siswa.*,
                siswa.nama_lengkap as nama_siswa,
                siswa.nis,
                jadwal_pelajaran.hari,
                jadwal_pelajaran.jam_mulai,
                mata_pelajaran.nama_mapel,
                grup_siswa.nama_grup,
                kelas.nama_kelas,
                kelas.id as id_kelas
            ')
            ->join('siswa', 'siswa.id = absensi_siswa.id_siswa', 'left')
            ->join('jadwal_pelajaran', 'jadwal_pelajaran.id = absensi_siswa.id_jadwal', 'left')
            ->join('mata_pelajaran', 'mata_pelajaran.id = jadwal_pelajaran.id_mata_pelajaran', 'left')
            ->join('grup_siswa', 'grup_siswa.id = jadwal_pelajaran.id_grup_siswa', 'left')
            ->join('kelas', 'kelas.id = grup_siswa.id_kelas', 'left')
            ->where('absensi_siswa.deleted_at', null);

        // Scope unit (Kecuali ALL atau Global)
        if ($kodeJenjang && !in_array($kodeJenjang, ['ALL', 'Global'])) {
            $builder->where('absensi_siswa.kode_jenjang', $kodeJenjang);
        }

        if ($tanggal) {
            $builder->where('absensi_siswa.tanggal', $tanggal);
        }

        // Filter per grup/rombel
        if ($idGrup) {
            $builder->where('jadwal_pelajaran.id_grup_siswa', $idGrup);
        }

        return $builder->orderBy('absensi_siswa.tanggal', 'DESC')
                       ->orderBy('jadwal_pelajaran.jam_mulai', 'ASC');
    }

    /**
     * Ambil absensi per jadwal & tanggal (untuk form input/edit guru)
     */
    public function getAbsensiByJadwalAndDate(int $idJadwal, string $tanggal): array
    {
        return $this->select('absensi_siswa.*, siswa.nama_lengkap as nama_siswa')
                    ->join('siswa', 'siswa.id = absensi_siswa.id_siswa', 'left')
                    ->where('absensi_siswa.id_jadwal', $idJadwal)
                    ->where('absensi_siswa.tanggal', $tanggal)
                    ->findAll();
    }

    /**
     * Rekap statistik kehadiran per siswa dalam satu grup & tahun ajaran
     */
    public function getAttendanceReportByGrup(int $idGrup, int $idTahunAjaran): array
    {
        return $this->select('
                absensi_siswa.id_siswa,
                siswa.nama_lengkap as nama_siswa,
                COUNT(*) as total_pertemuan,
                SUM(CASE WHEN absensi_siswa.status IN ("hadir", "Hadir", "H") THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN absensi_siswa.status = "sakit" THEN 1 ELSE 0 END) as total_sakit,
                SUM(CASE WHEN absensi_siswa.status = "izin"  THEN 1 ELSE 0 END) as total_izin,
                SUM(CASE WHEN absensi_siswa.status = "alpa"  THEN 1 ELSE 0 END) as total_alpa
            ')
            ->join('siswa', 'siswa.id = absensi_siswa.id_siswa', 'left')
            ->join('jadwal_pelajaran', 'jadwal_pelajaran.id = absensi_siswa.id_jadwal', 'left')
            ->where('jadwal_pelajaran.id_grup_siswa', $idGrup) // Koreksi: id_grup_siswa sesuai schema jadwal
            ->where('jadwal_pelajaran.id_tahun_ajaran', $idTahunAjaran)
            ->where('absensi_siswa.deleted_at', null)
            ->groupBy('absensi_siswa.id_siswa')
            ->orderBy('siswa.nama_lengkap', 'ASC')
            ->findAll();
    }

    /**
     * COMPATIBILITY METHOD: Menghitung skor kehadiran untuk modul Nilai.
     * Diadaptasi agar bekerja dengan tabel `absensi_siswa` yang berbasis `id_jadwal`.
     * * @param int $id_kelas
     * @param int $id_mapel
     * @param string $semester
     * @return array [id_siswa => skor_0_100]
     */
    public function getAttendanceScoreByClassMapelSemester($id_kelas, $id_mapel, $semester)
    {
        // 1. Hitung Kehadiran Siswa
        // Join ke Jadwal -> Grup -> Kelas untuk memfilter data yang benar
        $builder = $this->db->table($this->table)
            ->select('absensi_siswa.id_siswa, COUNT(absensi_siswa.id) as jumlah_hadir')
            ->join('jadwal_pelajaran', 'jadwal_pelajaran.id = absensi_siswa.id_jadwal')
            ->join('grup_siswa', 'grup_siswa.id = jadwal_pelajaran.id_grup_siswa')
            ->where('grup_siswa.id_kelas', $id_kelas)
            ->where('jadwal_pelajaran.id_mata_pelajaran', $id_mapel)
            // Filter Status Hadir (Support berbagai variasi string)
            ->groupStart()
                ->whereIn('absensi_siswa.status', ['hadir', 'Hadir', 'H', 'Present', 'Masuk'])
            ->groupEnd();
            
        // Opsional: Filter semester jika ada kolom semester di jadwal
        // $builder->where('jadwal_pelajaran.semester', $semester);

        $rows = $builder->groupBy('absensi_siswa.id_siswa')->get()->getResultArray();
        
        // 2. Hitung Total Pertemuan (Denominator) berdasarkan Tanggal Unik
        $totalPertemuan = $this->db->table($this->table)
            ->join('jadwal_pelajaran', 'jadwal_pelajaran.id = absensi_siswa.id_jadwal')
            ->join('grup_siswa', 'grup_siswa.id = jadwal_pelajaran.id_grup_siswa')
            ->where('grup_siswa.id_kelas', $id_kelas)
            ->where('jadwal_pelajaran.id_mata_pelajaran', $id_mapel)
            ->distinct()
            ->select('absensi_siswa.tanggal')
            ->countAllResults();

        if ($totalPertemuan <= 0) return [];

        $scores = [];
        foreach ($rows as $row) {
            $score = ($row['jumlah_hadir'] / $totalPertemuan) * 100;
            $scores[$row['id_siswa']] = round(max(0, min(100, $score)));
        }
        
        return $scores;
    }
}