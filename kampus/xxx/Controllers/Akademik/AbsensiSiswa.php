<?php

namespace App\Controllers\Akademik;

use App\Controllers\BaseAkademikController;
use CodeIgniter\I18n\Time;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Controller AbsensiSiswa
 * Mengelola presensi harian siswa per kelas dan mata pelajaran.
 * REFAKTOR: Menggunakan aturan Role Scoping dari HakAksesModel (Anti-Hardcode).
 */
class AbsensiSiswa extends BaseAkademikController
{
    /**
     * Halaman utama: Riwayat Absensi + Filter Unit Dinamis
     */
    public function index(): string
    {
        // 1. Identifikasi Otoritas Berdasarkan Standar HakAksesModel
        $sessionUnit = session()->get('kode_jenjang');
        
        // Aturan: User dianggap Global jika session kosong atau bernilai 'GLOBAL'
        $isGlobal = (empty($sessionUnit) || strtoupper($sessionUnit) === 'GLOBAL');
        
        // 2. Tangkap Filter dari Request GET
        $unitParam     = $this->request->getGet('unit');
        $filterKelas   = $this->request->getGet('kelas');
        $filterTanggal = $this->request->getGet('filter_tanggal'); 
        $search        = trim($this->request->getGet('search') ?? '');

        // 3. Penentuan Scope Jenjang (Logika Dinamis)
        if (!$isGlobal) {
            // Jika Admin Unit, kunci ke unit miliknya sendiri (Force Scope)
            $kodeJenjang = strtoupper($sessionUnit);
        } else {
            // Jika Superadmin/Global, ambil dari parameter atau default null (Semua Unit)
            $kodeJenjang = (!empty($unitParam) && strtoupper($unitParam) !== 'GLOBAL') ? strtoupper($unitParam) : null;
        }

        // 4. Ambil Data Kelas Berdasarkan Scope yang Berlaku
        $kelasBuilder = $this->kelasModel->where('id_tahun_ajaran', $this->tahunAjaranAktif['id'] ?? 0);
        if ($kodeJenjang) {
            $kelasBuilder->where('kode_jenjang', $kodeJenjang);
        }
        $listKelas = $kelasBuilder->orderBy('nama_kelas', 'ASC')->findAll();

        // 5. Query Riwayat Absensi
        // Jika $kodeJenjang adalah null, maka model akan menampilkan semua data (Akses Global)
        $builder = $this->absensiSiswaModel->getAbsensiLengkap(
            $kodeJenjang, 
            $filterTanggal,
            $filterKelas ? (int)$filterKelas : null
        );

        if ($search !== '') {
            $builder->groupStart()
                    ->like('siswa.nama_lengkap', $search)
                    ->orLike('siswa.nis', $search)
                    ->groupEnd();
        }

        $perPage = 25;
        $absensi = $builder->paginate($perPage, 'default');

        // 6. Siapkan Data untuk View
        $data = $this->loadViewData([
            'title'              => 'Manajemen Presensi Siswa',
            'current_module'     => 'akademik',
            'kelas'              => $listKelas,
            'absensi'            => $absensi,
            'pager'              => $this->absensiSiswaModel->pager,
            'kodeJenjang'        => $kodeJenjang ?? 'GLOBAL', // Untuk status visual di View
            'session_unit'       => $sessionUnit,             // Digunakan View untuk lock UI
            'search'             => $search,
            'filterTanggal'      => $filterTanggal,
            'filterKelas'        => $filterKelas,
            'tahun_ajaran_aktif' => $this->tahunAjaranAktif,
        ]);

        return view('akademik/absensi_siswa/index', $data);
    }

    /**
     * Form input absensi harian per kelas & tanggal
     */
    public function kelola(): string|RedirectResponse
    {
        $id_kelas = $this->request->getVar('id_kelas');
        $tanggal  = $this->request->getVar('tanggal');

        if (!$id_kelas || !$tanggal) {
            return redirect()->to('/app/akademik/absensi-siswa')->with('error', 'Silakan tentukan kelas dan tanggal.');
        }

        // --- PROTEKSI AKSES BERDASARKAN ROLE (SINKRON) ---
        $sessionUnit = session()->get('kode_jenjang');
        $isGlobal = (empty($sessionUnit) || strtoupper($sessionUnit) === 'GLOBAL');
        
        $detail_kelas = $this->kelasModel->find($id_kelas);
        
        if (!$isGlobal) {
            // Admin Unit dilarang mengelola kelas di luar unitnya
            if ($detail_kelas['kode_jenjang'] !== strtoupper($sessionUnit)) {
                return redirect()->to('/app/akademik/absensi-siswa')
                                 ->with('error', 'Akses Ditolak: Anda tidak memiliki otoritas pada unit ini.');
            }
        }

        $nama_hari = $this->getNamaHari($tanggal);
        $idTa      = $this->tahunAjaranAktif['id'] ?? null;

        // Ambil Jadwal di hari tersebut
        $jadwal_hari_ini = $this->jadwalPelajaranModel->getJadwalDetail($id_kelas, $nama_hari, $idTa);

        if (empty($jadwal_hari_ini)) {
            return redirect()->to('/app/akademik/absensi-siswa')
                             ->with('error', "Jadwal pelajaran tidak ditemukan untuk hari " . esc($nama_hari));
        }

        // Ambil Daftar Siswa Aktif via Enrollment
        $siswa_di_kelas = $this->siswaModel
            ->select('siswa.id, siswa.nis, siswa.nama_lengkap AS nama_siswa')
            ->join('siswa_enrollment se', 'se.id_siswa = siswa.id')
            ->where('se.id_kelas', $id_kelas)
            ->where('se.id_tahun_ajaran', $idTa)
            ->where('se.status_akademik', 'Aktif')
            ->orderBy('siswa.nama_lengkap', 'ASC')
            ->findAll();

        $data = $this->loadViewData([
            'title'              => 'Presensi: ' . ($detail_kelas['nama_kelas'] ?? ''),
            'current_module'     => 'akademik',
            'nama_kelas_display' => $detail_kelas['nama_kelas'],
            'siswa_di_kelas'     => $siswa_di_kelas,
            'jadwal_hari_ini'    => $jadwal_hari_ini,
            'id_kelas'           => $id_kelas,
            'tanggal'            => $tanggal,
            'kode_jenjang'       => $detail_kelas['kode_jenjang'],
            'absensi_tersimpan'  => $this->getAbsensiTersimpan($jadwal_hari_ini, $tanggal),
        ]);

        return view('akademik/absensi_siswa/kelola', $data);
    }

    /**
     * Simpan data absensi secara batch dengan validasi unit
     */
    public function simpan(): RedirectResponse
    {
        $absensi_data = $this->request->getPost('absensi');
        $tanggal      = $this->request->getPost('tanggal');
        $id_kelas     = $this->request->getPost('id_kelas');

        if (empty($absensi_data) || !$id_kelas) {
            return redirect()->back()->with('error', 'Payload data tidak lengkap.');
        }

        $kelas = $this->kelasModel->find($id_kelas);
        
        // Sinkronisasi data simpan
        $data_to_save = [];
        $jadwal_ids   = [];

        foreach ($absensi_data as $id_siswa => $per_jadwal) {
            foreach ($per_jadwal as $id_jadwal => $status) {
                if ($status) {
                    $data_to_save[] = [
                        'kode_jenjang' => $kelas['kode_jenjang'],
                        'id_jadwal'    => (int)$id_jadwal,
                        'id_siswa'     => (int)$id_siswa,
                        'tanggal'      => $tanggal,
                        'status'       => $status,
                        'keterangan'   => $this->request->getPost("keterangan[$id_siswa][$id_jadwal]") ?? '',
                        'updated_at'   => date('Y-m-d H:i:s')
                    ];
                    $jadwal_ids[] = (int)$id_jadwal;
                }
            }
        }

        if (empty($data_to_save)) {
            return redirect()->back()->with('error', 'Harap pilih setidaknya satu status kehadiran.');
        }

        // Hapus record lama untuk menjaga integritas data (Refresh Mode)
        $this->absensiSiswaModel->where('tanggal', $tanggal)
                                ->whereIn('id_jadwal', array_unique($jadwal_ids))
                                ->delete();

        if ($this->absensiSiswaModel->insertBatch($data_to_save)) {
            return redirect()->to('/app/akademik/absensi-siswa')
                             ->with('message', 'Data presensi berhasil diperbarui.');
        }

        return redirect()->back()->with('error', 'Gagal memproses penyimpanan data ke database.');
    }

    /**
     * Konversi tanggal ke nama hari Indonesia
     */
    private function getNamaHari(string $tanggal): string
    {
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        return $days[(int)Time::parse($tanggal)->format('w')];
    }

    /**
     * Mapping data absensi yang sudah ada untuk ditampilkan di form
     */
    private function getAbsensiTersimpan(array $jadwal, string $tanggal): array
    {
        $ids = array_column($jadwal, 'id');
        if (empty($ids)) return [];

        $records = $this->absensiSiswaModel->where('tanggal', $tanggal)->whereIn('id_jadwal', $ids)->findAll();
        $map = [];
        foreach ($records as $r) {
            $map[$r['id_siswa']][$r['id_jadwal']] = $r['status'];
        }
        return $map;
    }
}