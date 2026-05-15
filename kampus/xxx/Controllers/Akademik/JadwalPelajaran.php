<?php

namespace App\Controllers\Akademik;

use App\Controllers\BaseAkademikController;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use App\Models\KurikulumModel;
use App\Models\Sapras\RuanganModel;

/**
 * Controller JadwalPelajaran
 * Mengelola matriks waktu belajar mengajar per unit.
 * REFAKTOR: Menggunakan aturan Role Scoping 'GLOBAL' (Anti-Hardcode & Anti-Bocor).
 */
class JadwalPelajaran extends BaseAkademikController
{
    protected ?KurikulumModel $kurikulumModel = null;
    protected ?RuanganModel $ruanganModel = null;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        $this->kurikulumModel = new KurikulumModel();
        
        // Fail-safe model ruangan jika modul Sapras belum terpasang
        if (class_exists('App\Models\Sapras\RuanganModel')) {
            $this->ruanganModel = new RuanganModel();
        } else {
            $this->ruanganModel = new class extends \CodeIgniter\Model {
                public function findAll(?int $limit = null, int $offset = 0) { return []; }
            };
        }
    }
    
    /**
     * Menampilkan daftar jadwal pelajaran dengan Filter Unit Dinamis.
     */
    public function index(): string
    {
        // 1. Identifikasi Otoritas (Sesuai HakAksesModel)
        $sessionUnit = session()->get('kode_jenjang');
        $isGlobal = (empty($sessionUnit) || strtoupper($sessionUnit) === 'GLOBAL');

        // 2. Tangkap Filter dari Request GET
        $unitParam     = $this->request->getGet('jenjang');
        $tahunAjaranId = $this->tahunAjaranAktif['id'] ?? null;

        // 3. Penentuan Scope Jenjang
        if (!$isGlobal) {
            // Admin Unit: Paksa filter ke unit sendiri
            $kodeJenjang = strtoupper($sessionUnit);
        } else {
            // Superadmin: Ambil dari dropdown/param, default ke NULL (Tampilkan Semua)
            $kodeJenjang = (!empty($unitParam) && strtoupper($unitParam) !== 'ALL' && strtoupper($unitParam) !== 'GLOBAL') ? strtoupper($unitParam) : null;
        }

        // 4. Bangun Query via Model
        $query = $this->jadwalPelajaranModel->getJadwalBuilder();

        if ($kodeJenjang) {
            $query->where('jadwal_pelajaran.kode_jenjang', $kodeJenjang);
        }

        if ($tahunAjaranId) {
            $query->where('jadwal_pelajaran.id_tahun_ajaran', $tahunAjaranId);
        }

        // 5. Implementasi Paginasi
        $page    = (int) ($this->request->getGet('page_default') ?? 1);
        $perPage = 25;
        $offset  = ($page - 1) * $perPage;

        $countQuery = clone $query;
        $totalRows  = $countQuery->countAllResults();

        $jadwalData = $query->orderBy('FIELD(jadwal_pelajaran.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")', 'ASC', false)
                            ->orderBy('jadwal_pelajaran.jam_mulai', 'ASC')
                            ->limit($perPage, $offset)
                            ->get()
                            ->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $totalRows, 0);

        // 6. Siapkan Data View
        $data = $this->loadViewData([
            'title'             => 'Penjadwalan Akademik',
            'current_module'    => 'akademik', 
            'jadwal'            => $jadwalData,
            'pager'             => $pager,
            'tahunAjaranInfo'   => ($this->tahunAjaranAktif['tahun_ajaran'] ?? 'TA N/A') . ' - ' . ($this->tahunAjaranAktif['semester'] ?? ''),
            'session_unit'      => $sessionUnit, // Penting untuk lock dropdown di View
            'filter_selected'   => $unitParam ?? ($kodeJenjang ?? 'ALL')
        ]);

        return view('akademik/jadwalpelajaran/index', $data);
    }

    /**
     * Form Jadwal Baru dengan Filter Data Sesuai Scope.
     */
    public function new(): string
    {
        $sessionUnit = session()->get('kode_jenjang');
        $isGlobal = (empty($sessionUnit) || strtoupper($sessionUnit) === 'GLOBAL');
        
        $kelasQuery = model('App\Models\GrupSiswaModel');
        $mapelQuery = $this->mapelModel;
        $guruQuery  = $this->guruModel->where('status_aktif', 'aktif');

        // Filter pilihan dropdown berdasarkan unit user
        if (!$isGlobal) {
            $kelasQuery->where('kode_jenjang', strtoupper($sessionUnit));
            $mapelQuery->where('kode_jenjang', strtoupper($sessionUnit));
            $guruQuery->where('kode_jenjang', strtoupper($sessionUnit));
        }

        $data = $this->loadViewData([
            'title'          => 'Buat Jadwal Baru',
            'current_module' => 'akademik', 
            'kelas'          => $kelasQuery->findAll(),
            'mapel'          => $mapelQuery->findAll(),
            'guru'           => $guruQuery->orderBy('nama_lengkap', 'ASC')->findAll(),
            'tahun_ajaran'   => $this->tahunAjaranModel->findAll(), 
            'active_ta_id'   => $this->tahunAjaranAktif['id'] ?? null, 
            'jadwal'         => null,
            'kurikulum'      => $this->kurikulumModel->findAll(),
            'list_ruangan'   => $this->ruanganModel->findAll(),
            'session_unit'   => $sessionUnit
        ]);
        
        return view('akademik/jadwalpelajaran/form', $data);
    }

    /**
     * Simpan Jadwal dengan Proteksi Unit.
     */
    public function create(): RedirectResponse
    {
        $sessionUnit = session()->get('kode_jenjang');
        $isGlobal = (empty($sessionUnit) || strtoupper($sessionUnit) === 'GLOBAL');
        
        $rules = [
            'id_grup_siswa'     => 'required|integer', 
            'id_mata_pelajaran' => 'required|integer',
            'id_guru'           => 'required|integer',
            'hari'              => 'required|in_list[Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu]',
            'jam_mulai'         => 'required', 
            'jam_selesai'       => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Tentukan Unit Target: Jika Admin Unit, abaikan input dan gunakan session.
        $unitTarget = !$isGlobal ? strtoupper($sessionUnit) : ($this->request->getPost('kode_jenjang') ?? 'GLOBAL');

        $idGrupSiswa = $this->request->getPost('id_grup_siswa');
        $grupData    = model('App\Models\GrupSiswaModel')->find($idGrupSiswa);

        $payload = [
            'kode_jenjang'      => $unitTarget,
            'id_grup_siswa'     => $idGrupSiswa,
            'id_kelas'          => $grupData['id_kelas'] ?? 0,
            'id_mata_pelajaran' => $this->request->getPost('id_mata_pelajaran'),
            'id_guru'           => $this->request->getPost('id_guru'),
            'id_tahun_ajaran'   => $this->request->getPost('id_tahun_ajaran') ?? $this->tahunAjaranAktif['id'],
            'id_kurikulum'      => $this->request->getPost('id_kurikulum'),
            'id_ruangan'        => $this->request->getPost('id_ruangan') ?: null,
            'hari'              => $this->request->getPost('hari'),
            'jam_mulai'         => $this->request->getPost('jam_mulai'),
            'jam_selesai'       => $this->request->getPost('jam_selesai'),
        ];

        try {
            if (!$this->jadwalPelajaranModel->insert($payload)) {
                return redirect()->back()->withInput()->with('errors', $this->jadwalPelajaranModel->errors());
            }
            return redirect()->to('/app/akademik/jadwalpelajaran')->with('message', 'Jadwal berhasil diterbitkan.');
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Edit Jadwal dengan Validasi Kepemilikan Data.
     */
    public function edit($id = null): string|RedirectResponse
    {
        $jadwal = $this->jadwalPelajaranModel->find($id);
        if (!$jadwal) {
            throw PageNotFoundException::forPageNotFound('Jadwal tidak ditemukan.');
        }

        $sessionUnit = session()->get('kode_jenjang');
        $isGlobal = (empty($sessionUnit) || strtoupper($sessionUnit) === 'GLOBAL');

        // Proteksi: Admin Unit dilarang mengedit jadwal unit lain
        if (!$isGlobal && $jadwal['kode_jenjang'] !== strtoupper($sessionUnit)) {
            return redirect()->to('/app/akademik/jadwalpelajaran')->with('error', 'Akses Ditolak: Anda dilarang mengubah jadwal di luar unit kerja.');
        }

        $data = $this->loadViewData([
            'title'          => 'Modifikasi Jadwal',
            'current_module' => 'akademik', 
            'jadwal'         => $jadwal,
            'kelas'          => model('App\Models\GrupSiswaModel')->findAll(),
            'mapel'          => $this->mapelModel->findAll(),
            'guru'           => $this->guruModel->where('status_aktif', 'aktif')->findAll(),
            'tahun_ajaran'   => $this->tahunAjaranModel->findAll(), 
            'kurikulum'      => $this->kurikulumModel->findAll(),
            'list_ruangan'   => $this->ruanganModel->findAll(),
            'session_unit'   => $sessionUnit
        ]);
        
        return view('akademik/jadwalpelajaran/form', $data); 
    }

    /**
     * Update Jadwal dengan Proteksi Unit.
     */
    public function update($id = null): RedirectResponse
    {
        $existing = $this->jadwalPelajaranModel->find($id);
        $sessionUnit = session()->get('kode_jenjang');
        $isGlobal = (empty($sessionUnit) || strtoupper($sessionUnit) === 'GLOBAL');

        if (!$existing) {
            return redirect()->to('/app/akademik/jadwalpelajaran')->with('error', 'Data tidak valid.');
        }

        if (!$isGlobal && $existing['kode_jenjang'] !== strtoupper($sessionUnit)) {
            return redirect()->to('/app/akademik/jadwalpelajaran')->with('error', 'Akses Ditolak.');
        }

        $unitTarget = !$isGlobal ? strtoupper($sessionUnit) : ($this->request->getPost('kode_jenjang') ?? 'GLOBAL');

        $payload = [
            'kode_jenjang'      => $unitTarget,
            'id_grup_siswa'     => $this->request->getPost('id_grup_siswa'),
            'id_mata_pelajaran' => $this->request->getPost('id_mata_pelajaran'),
            'id_guru'           => $this->request->getPost('id_guru'),
            'id_tahun_ajaran'   => $this->request->getPost('id_tahun_ajaran'),
            'id_kurikulum'      => $this->request->getPost('id_kurikulum'),
            'id_ruangan'        => $this->request->getPost('id_ruangan') ?: null,
            'hari'              => $this->request->getPost('hari'),
            'jam_mulai'         => $this->request->getPost('jam_mulai'),
            'jam_selesai'       => $this->request->getPost('jam_selesai'),
        ];

        try {
            if (!$this->jadwalPelajaranModel->update($id, $payload)) {
                return redirect()->back()->withInput()->with('errors', $this->jadwalPelajaranModel->errors());
            }
            return redirect()->to('/app/akademik/jadwalpelajaran')->with('message', 'Jadwal diperbarui.');
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Hapus Jadwal dengan Validasi Otoritas.
     */
    public function delete($id = null): RedirectResponse
    {
        $jadwal = $this->jadwalPelajaranModel->find($id);
        $sessionUnit = session()->get('kode_jenjang');
        $isGlobal = (empty($sessionUnit) || strtoupper($sessionUnit) === 'GLOBAL');

        if (!$isGlobal && $jadwal && $jadwal['kode_jenjang'] !== strtoupper($sessionUnit)) {
            return redirect()->to('/app/akademik/jadwalpelajaran')->with('error', 'Akses Ditolak.');
        }

        if ($this->jadwalPelajaranModel->delete($id)) {
            return redirect()->to('/app/akademik/jadwalpelajaran')->with('message', 'Jadwal dihapus secara permanen.');
        }
        return redirect()->to('/app/akademik/jadwalpelajaran')->with('error', 'Gagal menghapus data.');
    }
}