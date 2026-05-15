<?php

namespace App\Controllers\MasterData;

use App\Controllers\BaseMasterDataController; 
use App\Models\JenjangModel; 
use App\Models\KurikulumModel;
use App\Models\MataPelajaranModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;
use Throwable;

/**
 * Controller MataPelajaran (Enterprise Edition)
 * Mengelola data mata pelajaran dengan proteksi scope unit dan validasi bobot nilai.
 */
class MataPelajaran extends BaseMasterDataController
{
    private string $redirectBaseUrl = 'app/masterdata/matapelajaran'; 
    private array $globalIdentifiers = ['GLOBAL', 'YAYASAN', 'PUSAT'];

    /**
     * Menampilkan daftar Mata Pelajaran dengan dukungan Scoping Unit & Search.
     */
    public function index(): string
    {
        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        $isSuperAdmin = in_array($userJenjang, $this->globalIdentifiers);

        $filterUnit = $this->request->getGet('unit');
        $search     = $this->request->getGet('search');
        $perPage    = $this->request->getGet('per_page') ?? 10;

        if (!$isSuperAdmin) {
            $filterUnit = $userJenjang;
        }

        $unitParam = (empty($filterUnit) || in_array(strtoupper($filterUnit), $this->globalIdentifiers)) ? null : $filterUnit;

        $model = $this->mapelModel;
        $model->select('mata_pelajaran.*, kurikulum.nama_kurikulum, js.nama_jenjang as unit_sekolah');
        $model->join('kurikulum', 'kurikulum.id = mata_pelajaran.kurikulum_id', 'left');
        $model->join('jenjang_sekolah js', 'js.kode_jenjang = mata_pelajaran.kode_jenjang', 'left');

        if ($unitParam) {
            $model->where('mata_pelajaran.kode_jenjang', $unitParam);
        }

        if (!empty($search)) {
            $model->groupStart()
                  ->like('mata_pelajaran.nama_mapel', $search)
                  ->orLike('mata_pelajaran.kode_mapel', $search)
                  ->groupEnd();
        }

        // Updated Sorting: Sertakan Tingkat Kelas
        $model->orderBy('mata_pelajaran.kode_jenjang', 'ASC')
              ->orderBy('mata_pelajaran.tingkat', 'ASC') // Urutkan tingkat (1, 2, ... 12)
              ->orderBy('mata_pelajaran.kelompok', 'ASC')
              ->orderBy('mata_pelajaran.nama_mapel', 'ASC');

        $jenjangModel = new JenjangModel();
        $allJenjangs = $jenjangModel->getAktifForIdentitas();
        $jenjangFiltered = array_filter($allJenjangs, function($j) use ($isSuperAdmin, $userJenjang) {
            $kode = strtoupper(is_object($j) ? $j->kode_jenjang : $j['kode_jenjang']);
            if (in_array($kode, $this->globalIdentifiers)) return false;
            return $isSuperAdmin || $kode === $userJenjang;
        });

        $data = [
            'title'          => 'Master Mata Pelajaran - ' . ($unitParam ? 'Unit '.strtoupper($unitParam) : 'Seluruh Unit'),
            'mapel_list'     => $model->paginate((int)$perPage, 'mapel'),
            'pager'          => $model->pager,
            'jenjang_list'   => $jenjangFiltered,
            'is_restricted'  => !$isSuperAdmin,
            'current_filter' => [
                'unit'     => $filterUnit ?? ($isSuperAdmin ? 'GLOBAL' : $userJenjang),
                'per_page' => $perPage,
                'search'   => $search
            ]
        ];

        return view('masterdata/matapelajaran/index', $this->loadViewData($data));
    }
    
    /**
     * Form Tambah.
     */
    public function new(): string
    {
        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        $isSuperAdmin = in_array($userJenjang, $this->globalIdentifiers);

        $kurikulumModel = new KurikulumModel();
        $kurikulumBuilder = $kurikulumModel->where('status', 'aktif');
        if (!$isSuperAdmin) {
            $kurikulumBuilder->where('kode_jenjang', $userJenjang);
        }
        $kurikulumList = $kurikulumBuilder->findAll(); 

        $jenjangModel = new JenjangModel();
        $allJenjang = $jenjangModel->getAktifForIdentitas();
        $filteredJenjang = array_filter($allJenjang, function($j) use ($isSuperAdmin, $userJenjang) {
            $kode = strtoupper(is_object($j) ? $j->kode_jenjang : $j['kode_jenjang']);
            return $isSuperAdmin || $kode === $userJenjang;
        });

        $data = [
            'title'        => 'Tambah Mata Pelajaran',
            'mapel'        => [
                'tingkat'       => '', // Inisialisasi tingkat
                'bobot_tugas'   => 0.4,
                'bobot_uts'     => 0.2,
                'bobot_uas'     => 0.3,
                'bobot_absensi' => 0.1,
                'status'        => 'aktif',
                'kode_jenjang'  => $isSuperAdmin ? '' : $userJenjang
            ], 
            'validation'   => \Config\Services::validation(),
            'kurikulum'    => $kurikulumList, 
            'jenjang_list' => $filteredJenjang,
            'is_restricted'=> !$isSuperAdmin,
            'user_unit'    => $userJenjang
        ];
        
        return view('masterdata/matapelajaran/form', $this->loadViewData($data));
    }
    
    /**
     * Edit Mata Pelajaran.
     */
    public function edit($id): string
    {
        if (!$id) throw PageNotFoundException::forPageNotFound();

        $mapel = $this->mapelModel->find($id);
        if (!$mapel) throw PageNotFoundException::forPageNotFound();

        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        $isSuperAdmin = in_array($userJenjang, $this->globalIdentifiers);
        
        // Cek Otoritas Unit
        if (!$isSuperAdmin && strtoupper($mapel['kode_jenjang']) !== $userJenjang) {
            session()->setFlashdata('error', 'Akses Ditolak: Data ini milik unit lain.');
            header("Location: " . base_url($this->redirectBaseUrl));
            exit(); 
        }

        $kurikulumModel = new KurikulumModel();
        $kurikulumList = $kurikulumModel->groupStart()
                ->groupStart()
                    ->where('status', 'aktif')
                    ->where('kode_jenjang', $mapel['kode_jenjang'])
                ->groupEnd()
                ->orWhere('id', $mapel['kurikulum_id'])
            ->groupEnd()
            ->findAll();
        
        $jenjangModel = new JenjangModel();
        $allJenjang = $jenjangModel->getAktifForIdentitas();
        $filteredJenjang = array_filter($allJenjang, function($j) use ($isSuperAdmin, $userJenjang) {
            $kode = strtoupper(is_object($j) ? $j->kode_jenjang : $j['kode_jenjang']);
            return $isSuperAdmin || $kode === $userJenjang;
        });

        $data = [
            'title'        => 'Edit Mata Pelajaran: ' . $mapel['nama_mapel'],
            'mapel'        => $mapel,
            'validation'   => \Config\Services::validation(),
            'kurikulum'    => $kurikulumList,
            'jenjang_list' => $filteredJenjang,
            'is_restricted'=> !$isSuperAdmin,
            'user_unit'    => $userJenjang
        ];
        
        return view('masterdata/matapelajaran/form', $this->loadViewData($data));
    }

    /**
     * Menampilkan Detail Mata Pelajaran.
     */
    public function show($id = null)
    {
        if (!$id) throw PageNotFoundException::forPageNotFound();

        // Mengambil data lengkap dengan join untuk nama jenjang dan kurikulum
        $model = $this->mapelModel;
        $model->select('mata_pelajaran.*, kurikulum.nama_kurikulum, js.nama_jenjang as unit_sekolah');
        $model->join('kurikulum', 'kurikulum.id = mata_pelajaran.kurikulum_id', 'left');
        $model->join('jenjang_sekolah js', 'js.kode_jenjang = mata_pelajaran.kode_jenjang', 'left');
        
        $mapel = $model->find($id);

        if (!$mapel) throw PageNotFoundException::forPageNotFound();

        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        $isSuperAdmin = in_array($userJenjang, $this->globalIdentifiers);

        // Cek Otoritas Unit
        if (!$isSuperAdmin && strtoupper($mapel['kode_jenjang']) !== $userJenjang) {
            return redirect()->to(base_url($this->redirectBaseUrl))->with('error', 'Akses Ditolak: Data ini milik unit lain.');
        }

        $data = [
            'title' => 'Detail Mata Pelajaran',
            'mapel' => $mapel
        ];

        return view('masterdata/matapelajaran/detail', $this->loadViewData($data));
    }
    
    public function create(): RedirectResponse
    {
        $post = $this->request->getPost();
        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');

        if (!in_array($userJenjang, $this->globalIdentifiers)) {
            $post['kode_jenjang'] = $userJenjang;
        }

        try {
            if (!$this->mapelModel->insert($post)) {
                return redirect()->back()->withInput()->with('errors', $this->mapelModel->errors());
            }
        } catch (Throwable $t) {
            return redirect()->back()->withInput()->with('error', $t->getMessage());
        }

        return redirect()->to(base_url($this->redirectBaseUrl))->with('success', 'Mata Pelajaran berhasil ditambahkan.');
    }
    
    public function update($id = null): RedirectResponse
    {
        if (!$id) throw PageNotFoundException::forPageNotFound();

        $existing = $this->mapelModel->find($id);
        if (!$existing) throw PageNotFoundException::forPageNotFound();

        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        if (!in_array($userJenjang, $this->globalIdentifiers) && strtoupper($existing['kode_jenjang']) !== $userJenjang) {
            return redirect()->to(base_url($this->redirectBaseUrl))->with('error', 'Akses Ditolak.');
        }

        $post = $this->request->getPost();
        $post['id'] = $id; 

        try {
            if (!$this->mapelModel->save($post)) {
                return redirect()->back()->withInput()->with('errors', $this->mapelModel->errors());
            }
        } catch (Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(base_url($this->redirectBaseUrl))->with('success', 'Mata Pelajaran berhasil diperbarui.');
    }

    public function delete($id = null): RedirectResponse
    {
        if (!$id) throw PageNotFoundException::forPageNotFound();

        $mapel = $this->mapelModel->find($id);
        if (!$mapel) throw PageNotFoundException::forPageNotFound();

        $userJenjang = strtoupper(session()->get('kode_jenjang') ?? 'GLOBAL');
        if (!in_array($userJenjang, $this->globalIdentifiers) && strtoupper($mapel['kode_jenjang']) !== $userJenjang) {
             return redirect()->back()->with('error', 'Otoritas Ditolak.');
        }

        if ($this->mapelModel->delete($id)) {
            return redirect()->to(base_url($this->redirectBaseUrl))->with('success', 'Data Mata Pelajaran berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus data.');
    }
}