<?php

namespace App\Controllers\MasterData;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\JurusanModel;
use App\Models\JenjangModel;
use App\Models\SiswaDemografiModel;
use App\Models\SiswaKeluargaModel;
use App\Models\Kesiswaan\EkskulModel;
use App\Models\Kesiswaan\PesertaEkskulModel;
use App\Models\Kesiswaan\PrestasiSiswaModel;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;

/**
 * Controller Siswa (Versi Enterprise - Robust Fix)
 * Status: FIXED (Status Normalization 'aktif' -> 'Aktif' & Prevent Double Hashing)
 */
class Siswa extends BaseController
{
    private $redirectBaseUrl = 'app/masterdata/siswa';
    private $globalIdentifiers = ['GLOBAL', 'YAYASAN', 'PUSAT'];
    
    // Property models
    protected $siswaModel;
    protected $jurusanModel;
    protected $siswaDemografiModel;
    protected $siswaKeluargaModel;
    protected $db;

    public function __construct()
    {
        // Inisialisasi Model
        $this->siswaModel          = new SiswaModel();
        $this->jurusanModel        = new JurusanModel();
        
        // Inisialisasi model tambahan dengan safety check
        $this->siswaDemografiModel = class_exists(SiswaDemografiModel::class) ? new SiswaDemografiModel() : null;
        $this->siswaKeluargaModel  = class_exists(SiswaKeluargaModel::class) ? new SiswaKeluargaModel() : null;
        
        $this->db                  = \Config\Database::connect();
    }

    public function index(): string
    {
        $userJenjang  = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        $isSuperAdmin = in_array($userJenjang, $this->globalIdentifiers);

        $filterUnit = $this->request->getGet('unit');
        $search     = $this->request->getGet('search');
        $perPage    = $this->request->getGet('per_page') ?? 10;

        if (!$isSuperAdmin) {
            $filterUnit = $userJenjang;
        }

        $unitParam = (empty($filterUnit) || in_array(strtoupper($filterUnit), $this->globalIdentifiers)) ? null : $filterUnit;

        $model = $this->siswaModel;
        
        // Join manual untuk index agar performa optimal saat pagination & pencarian
        $model->select('siswa.*, d.nama_ayah, d.nama_ibu, d.telepon as telepon_ortu, d.alamat as alamat_demografi');
        $model->join('siswa_demografi d', 'd.id_siswa = siswa.id', 'left');

        // Filter Scope Unit
        if ($unitParam) {
            $model->where('siswa.kode_jenjang', $unitParam);
        }

        // Pencarian
        if (!empty($search)) {
            $model->groupStart()
                  ->like('siswa.nama_lengkap', $search)
                  ->orLike('siswa.nis', $search)
                  ->orLike('siswa.nisn', $search)
                  ->orLike('siswa.nik', $search)
                  ->groupEnd();
        }

        $model->orderBy('siswa.nama_lengkap', 'ASC');

        // Pagination explicit group 'siswa'
        $siswaData = $model->paginate((int)$perPage, 'siswa');

        // --- Handling Robust ID & Enrollment ---
        foreach ($siswaData as &$siswa) {
            // Deteksi ID dengan aman (Support Array & Object)
            $idSiswa = null;
            if (is_object($siswa)) {
                $idSiswa = $siswa->id ?? $siswa->id_siswa ?? null;
            } elseif (is_array($siswa)) {
                $idSiswa = $siswa['id'] ?? $siswa['id_siswa'] ?? null;
            }

            if (empty($idSiswa)) continue;

            // Mengambil data kelas aktif terakhir
            $enrollData = null;
            if ($this->db->tableExists('siswa_enrollment')) {
                $enrollData = $this->db->table('siswa_enrollment')
                    ->select('kelas.nama_kelas, tahun_ajaran.tahun_ajaran')
                    ->join('kelas', 'kelas.id = siswa_enrollment.id_kelas', 'left')
                    ->join('tahun_ajaran', 'tahun_ajaran.id = siswa_enrollment.id_tahun_ajaran', 'left')
                    ->where('id_siswa', $idSiswa)
                    ->where('siswa_enrollment.status_akademik', 'Aktif')
                    ->orderBy('siswa_enrollment.id', 'DESC')
                    ->get()
                    ->getRowArray();
            }

            $valKelas = $enrollData['nama_kelas'] ?? null;
            $valTahun = $enrollData['tahun_ajaran'] ?? '-';

            if (is_object($siswa)) {
                $siswa->nama_kelas = $valKelas;
                $siswa->tahun_ajaran = $valTahun;
                $siswa->akademik   = $enrollData;
            } else {
                $siswa['nama_kelas'] = $valKelas;
                $siswa['tahun_ajaran'] = $valTahun;
                $siswa['akademik']   = $enrollData;
            }
        }

        // Siapkan Jenjang List
        $jenjangList = [];
        if ($this->db->tableExists('jenjang')) {
            $jenjangModel = new JenjangModel();
            $allJenjangs = method_exists($jenjangModel, 'getDropdownOptions') 
                ? $jenjangModel->getDropdownOptions() 
                : $jenjangModel->findAll();
            
            $jenjangList = array_filter($allJenjangs, function($j) use ($isSuperAdmin, $userJenjang) {
                $kode = is_object($j) ? ($j->kode_jenjang ?? '') : ($j['kode_jenjang'] ?? '');
                $kode = strtoupper($kode);
                
                if (in_array($kode, $this->globalIdentifiers)) return false;
                return $isSuperAdmin || $kode === $userJenjang;
            });
        }
        
        $jurusanList = [];
        if ($this->db->tableExists('jurusan')) {
             $jurusanList = $this->jurusanModel->findAll();
        }

        $data = [
            'title'          => 'Master Siswa - ' . ($unitParam ? 'Unit '.strtoupper($unitParam) : 'Seluruh Unit'),
            'siswa_data'     => $siswaData,
            'pager'          => $model->pager,
            'jenjang_list'   => $jenjangList,
            'jurusan_list'   => $jurusanList,
            'is_restricted'  => !$isSuperAdmin,
            'current_filter' => [
                'unit'     => $filterUnit ?? ($isSuperAdmin ? 'GLOBAL' : $userJenjang),
                'per_page' => $perPage,
                'search'   => $search,
                'jurusan'  => $this->request->getGet('jurusan') ?? ''
            ]
        ];

        return view('masterdata/siswa/index', $data);
    }

    public function show($id = null): string
    {
        if (!$id) throw PageNotFoundException::forPageNotFound();

        $siswaDataRelasi = $this->siswaModel->getSiswaDataWithRelations(null, $id);
        
        if (empty($siswaDataRelasi)) throw PageNotFoundException::forPageNotFound();
        
        $dataSiswaFull = $siswaDataRelasi[0];
        $idSiswa = $dataSiswaFull['siswa']['id'] ?? $id;

        // Histori akademik
        $dataSiswaFull['akademik_histori'] = [];
        if ($this->db->tableExists('siswa_enrollment')) {
            $dataSiswaFull['akademik_histori'] = $this->db->table('siswa_enrollment')
                    ->select('siswa_enrollment.*, kelas.nama_kelas, ta.tahun_ajaran')
                    ->join('kelas', 'kelas.id = siswa_enrollment.id_kelas', 'left')
                    ->join('tahun_ajaran ta', 'ta.id = siswa_enrollment.id_tahun_ajaran', 'left')
                    ->where('id_siswa', $idSiswa)
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getResultArray();
        }

        // Data Penunjang (Kesiswaan)
        $dataSiswaFull['kesiswaan'] = [
            'ekskul' => [],
            'prestasi' => [],
            'organisasi' => []
        ];

        if (class_exists(EkskulModel::class)) {
            $ekskulModel = new EkskulModel();
            if (method_exists($ekskulModel, 'getKegiatanEkskulBySiswa')) {
                $dataSiswaFull['kesiswaan']['ekskul'] = $ekskulModel->getKegiatanEkskulBySiswa($idSiswa);
            }
        }
        
        if (class_exists(PrestasiSiswaModel::class)) {
            $prestasiModel = new PrestasiSiswaModel();
            $dataSiswaFull['kesiswaan']['prestasi'] = $prestasiModel
                    ->select('kesiswaan_prestasi.*, ta.tahun_ajaran as tahun_ajaran')
                    ->join('tahun_ajaran ta', 'ta.id = kesiswaan_prestasi.tahun_ajar_id', 'left')
                    ->where('kesiswaan_prestasi.siswa_id', $idSiswa)
                    ->orderBy('kesiswaan_prestasi.tanggal_prestasi', 'DESC') 
                    ->findAll();
        }
        
        if ($this->db->tableExists('osis_pengurus')) {
            $dataSiswaFull['kesiswaan']['organisasi'] = $this->db->table('osis_pengurus')
                ->select('osis_pengurus.*, op.tahun_ajaran as periode, op.nama_kabinet')
                ->join('osis_periode op', 'op.id = osis_pengurus.id_osis_periode', 'left')
                ->where('id_siswa', $idSiswa)
                ->orderBy('op.tahun_ajaran', 'DESC')
                ->get()
                ->getResultArray();
        }

        $data = [
            'title'        => 'Profil: ' . ($dataSiswaFull['siswa']['nama_lengkap'] ?? 'Siswa'),
            'siswa'        => $dataSiswaFull['siswa'],
            'siswa_relasi' => $dataSiswaFull,
            'jurusan_list' => $this->jurusanModel->findAll(),
        ];

        return view('masterdata/siswa/show', $data);
    }

    public function new(): string
    {
        $userJenjang  = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        $isSuperAdmin = in_array($userJenjang, $this->globalIdentifiers);
        
        $jenjangList = [];
        if ($this->db->tableExists('jenjang')) {
            $jenjangModel = new JenjangModel();
            $allJenjangs = method_exists($jenjangModel, 'getDropdownOptions') 
                ? $jenjangModel->getDropdownOptions() 
                : $jenjangModel->findAll();
            
            $jenjangList = array_filter($allJenjangs, function($j) use ($isSuperAdmin, $userJenjang) {
                $kode = is_object($j) ? ($j->kode_jenjang ?? '') : ($j['kode_jenjang'] ?? '');
                $kode = strtoupper($kode);
                if (in_array($kode, $this->globalIdentifiers)) return false;
                return $isSuperAdmin || $kode === $userJenjang;
            });
        }

        $data = [
            'title'        => 'Registrasi Siswa Baru',
            'siswa'        => [], 
            'jurusan_list' => $this->jurusanModel->findAll(),
            'jenjang_list' => $jenjangList,
            'validation'   => \Config\Services::validation(),
        ];
        return view('masterdata/siswa/form', $data);
    }

    public function create(): RedirectResponse
    {
        $dataPost = $this->request->getPost();
        
        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        if ($userJenjang !== 'GLOBAL' && strtoupper($dataPost['kode_jenjang']) !== $userJenjang) {
            return redirect()->back()->withInput()->with('error', 'Otoritas Ditolak: Anda tidak dapat menambahkan siswa di unit lain.');
        }

        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'nisn'         => 'permit_empty|numeric|exact_length[10]|is_unique[siswa.nisn]',
            'nis'          => 'required|is_unique[siswa.nis]',
            'kode_jenjang' => 'required',
            'jenis_kelamin'=> 'required|in_list[L,P]',
            'angkatan'     => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->db->transBegin();
        try {
            $tempatLahir  = $dataPost['tempat_lahir'] ?? ($dataPost['demografi']['tempat_lahir'] ?? null);
            $tanggalLahir = $dataPost['tanggal_lahir'] ?? ($dataPost['demografi']['tanggal_lahir'] ?? null);
            $ibuKandung   = $dataPost['nama_ibu_kandung'] ?? ($dataPost['demografi']['nama_ibu'] ?? null); 
            $agama        = $dataPost['agama'] ?? ($dataPost['demografi']['agama'] ?? null);
            $alamat       = $dataPost['alamat'] ?? ($dataPost['demografi']['alamat'] ?? null);

            // --- FIX STATUS LOGIC ---
            // 1. Ambil status, default ke 'Aktif' (bukan terdaftar) agar bisa langsung login
            $rawStatus = $dataPost['status'] ?? 'Aktif';
            // 2. Normalisasi ke Title Case (aktif -> Aktif) untuk konsistensi DB Enum
            $fixedStatus = ucfirst(strtolower($rawStatus));

            $siswaData = [
                'kode_jenjang'      => $dataPost['kode_jenjang'],
                'nama_lengkap'      => $dataPost['nama_lengkap'],
                'nisn'              => $dataPost['nisn'] ?: null,
                'nis'               => $dataPost['nis'],
                'nik'               => $dataPost['nik'] ?? null,
                'jenis_kelamin'     => $dataPost['jenis_kelamin'],
                'angkatan'          => $dataPost['angkatan'],
                'id_jurusan'        => !empty($dataPost['id_jurusan']) ? $dataPost['id_jurusan'] : null,
                
                // PERBAIKAN DI SINI:
                'status'            => $fixedStatus, 
                
                'password'          => password_hash($dataPost['nis'], PASSWORD_DEFAULT),
                
                'tempat_lahir'      => $tempatLahir,
                'tanggal_lahir'     => $tanggalLahir,
                'nama_ibu_kandung'  => $ibuKandung,
                'agama'             => $agama,
                'alamat'            => $alamat
            ];
            
            // PERBAIKAN PENTING: Gunakan allowCallbacks(false) agar tidak double hash password
            // jika model memiliki callback beforeInsert yang melakukan hashing otomatis.
            $this->siswaModel->allowCallbacks(false)->insert($siswaData);
            $idSiswa = $this->siswaModel->getInsertID();
            
            // Simpan Demografi
            if (isset($dataPost['demografi']) && $this->siswaDemografiModel) {
                $demografiData = array_merge($dataPost['demografi'], ['id_siswa' => $idSiswa]);
                if(empty($demografiData['nama_ibu']) && $ibuKandung) $demografiData['nama_ibu'] = $ibuKandung;
                if(empty($demografiData['alamat']) && $alamat) $demografiData['alamat'] = $alamat;
                
                $this->siswaDemografiModel->insert($demografiData);
            }
            
            // Simpan Keluarga
            if (isset($dataPost['keluarga']) && $this->siswaKeluargaModel) {
                foreach ($dataPost['keluarga'] as $key => $k) {
                    if (empty($k['nama_lengkap'])) continue;
                    $this->siswaKeluargaModel->insert([
                        'id_siswa'     => $idSiswa,
                        'hubungan'     => $k['hubungan'] ?? ucfirst($key),
                        'nama_lengkap' => $k['nama_lengkap'],
                        'nik'          => $k['nik'] ?? null,
                        'pekerjaan'    => $k['pekerjaan'] ?? null,
                        'no_telepon'   => $k['no_telepon'] ?? null,
                    ]);
                }
            }

            $this->db->transCommit();
            return redirect()->to(base_url($this->redirectBaseUrl))->with('success', 'Siswa berhasil didaftarkan dengan status Aktif.');
        } catch (Throwable $e) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id = null): string
    {
        if (!$id) throw PageNotFoundException::forPageNotFound();
        
        $siswaMaster = $this->siswaModel->find($id);
        if (!$siswaMaster) throw PageNotFoundException::forPageNotFound();
        
        $kodeJenjang = is_object($siswaMaster) ? ($siswaMaster->kode_jenjang ?? '') : ($siswaMaster['kode_jenjang'] ?? '');
        $namaLengkap = is_object($siswaMaster) ? ($siswaMaster->nama_lengkap ?? '') : ($siswaMaster['nama_lengkap'] ?? '');

        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        if ($userJenjang !== 'GLOBAL' && strtoupper($kodeJenjang) !== $userJenjang) {
            throw PageNotFoundException::forPageNotFound("Akses Ditolak: Siswa berbeda unit.");
        }

        $jenjangList = [];
        $isSuperAdmin = in_array($userJenjang, $this->globalIdentifiers);

        if ($this->db->tableExists('jenjang')) {
            $jenjangModel = new JenjangModel();
            $allJenjangs = method_exists($jenjangModel, 'getDropdownOptions') 
                ? $jenjangModel->getDropdownOptions() 
                : $jenjangModel->findAll();
            
            $jenjangList = array_filter($allJenjangs, function($j) use ($isSuperAdmin, $userJenjang) {
                $kode = is_object($j) ? ($j->kode_jenjang ?? '') : ($j['kode_jenjang'] ?? '');
                $kode = strtoupper($kode);
                if (in_array($kode, $this->globalIdentifiers)) return false;
                return $isSuperAdmin || $kode === $userJenjang;
            });
        }

        $siswaDataRelasi = $this->siswaModel->getSiswaDataWithRelations(null, $id);
        
        $data = [
            'title'        => 'Sunting Profil: ' . $namaLengkap,
            'siswa'        => $siswaMaster,
            'siswa_relasi' => $siswaDataRelasi[0] ?? [],
            'jurusan_list' => $this->jurusanModel->findAll(),
            'jenjang_list' => $jenjangList,
            'validation'   => \Config\Services::validation(),
        ];
        return view('masterdata/siswa/form', $data);
    }

    public function update($id = null): RedirectResponse
    {
        if (!$id) throw PageNotFoundException::forPageNotFound();
        $dataPost = $this->request->getPost();
        
        $this->db->transBegin();
        try {
            $tempatLahir  = $dataPost['tempat_lahir'] ?? ($dataPost['demografi']['tempat_lahir'] ?? null);
            $tanggalLahir = $dataPost['tanggal_lahir'] ?? ($dataPost['demografi']['tanggal_lahir'] ?? null);
            $ibuKandung   = $dataPost['nama_ibu_kandung'] ?? ($dataPost['demografi']['nama_ibu'] ?? null);
            $agama        = $dataPost['agama'] ?? ($dataPost['demografi']['agama'] ?? null);
            $alamat       = $dataPost['alamat'] ?? ($dataPost['demografi']['alamat'] ?? null);

            // --- FIX STATUS LOGIC (UPDATE) ---
            $rawStatus = $dataPost['status'] ?? 'Aktif';
            $fixedStatus = ucfirst(strtolower($rawStatus));

            $updateData = [
                'kode_jenjang'      => $dataPost['kode_jenjang'],
                'nama_lengkap'      => $dataPost['nama_lengkap'],
                'nisn'              => $dataPost['nisn'] ?: null,
                'nis'               => $dataPost['nis'],
                'nik'               => $dataPost['nik'] ?? null,
                'jenis_kelamin'     => $dataPost['jenis_kelamin'],
                'angkatan'          => $dataPost['angkatan'],
                'id_jurusan'        => !empty($dataPost['id_jurusan']) ? $dataPost['id_jurusan'] : null,
                
                // PERBAIKAN DI SINI:
                'status'            => $fixedStatus,
                
                'tempat_lahir'      => $tempatLahir,
                'tanggal_lahir'     => $tanggalLahir,
                'nama_ibu_kandung'  => $ibuKandung,
                'agama'             => $agama,
                'alamat'            => $alamat
            ];

            $this->siswaModel->update($id, $updateData);

            if (isset($dataPost['demografi']) && $this->siswaDemografiModel) {
                $existingDemografi = $this->siswaDemografiModel->where('id_siswa', $id)->first();
                $idDemografi = null;
                if ($existingDemografi) {
                    if (is_object($existingDemografi)) {
                        $idDemografi = $existingDemografi->id ?? $existingDemografi->id_demografi ?? null;
                    } elseif (is_array($existingDemografi)) {
                        $idDemografi = $existingDemografi['id'] ?? $existingDemografi['id_demografi'] ?? null;
                    }
                }
                
                $demografiData = array_merge($dataPost['demografi'], ['id_siswa' => $id]);
                if(empty($demografiData['nama_ibu']) && $ibuKandung) $demografiData['nama_ibu'] = $ibuKandung;
                if(empty($demografiData['alamat']) && $alamat) $demografiData['alamat'] = $alamat;

                if ($idDemografi) {
                    $this->siswaDemografiModel->update($idDemografi, $demografiData);
                } else {
                    $this->siswaDemografiModel->insert($demografiData);
                }
            }

            if (isset($dataPost['keluarga']) && $this->siswaKeluargaModel) {
                foreach ($dataPost['keluarga'] as $key => $k) {
                    if (empty($k['nama_lengkap'])) continue;
                    
                    $prepData = [
                        'id_siswa'     => $id,
                        'hubungan'     => $k['hubungan'] ?? ucfirst($key),
                        'nama_lengkap' => $k['nama_lengkap'],
                        'nik'          => $k['nik'] ?? null,
                        'pekerjaan'    => $k['pekerjaan'] ?? null,
                        'no_telepon'   => $k['no_telepon'] ?? null,
                    ];

                    if (!empty($k['id'])) {
                        $this->siswaKeluargaModel->update($k['id'], $prepData);
                    } else {
                        $this->siswaKeluargaModel->insert($prepData);
                    }
                }
            }

            $this->db->transCommit();
            return redirect()->to(base_url($this->redirectBaseUrl))->with('success', 'Data siswa diperbarui.');
        } catch (Throwable $e) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id = null): RedirectResponse
    {
        if (!$id) throw PageNotFoundException::forPageNotFound();
        
        if ($this->siswaModel->delete($id)) {
            return redirect()->to(base_url($this->redirectBaseUrl))->with('success', 'Data siswa dihapus (Soft Delete).');
        }
        return redirect()->back()->with('error', 'Gagal menghapus data.');
    }
}