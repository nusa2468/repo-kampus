<?php

namespace App\Controllers\Elearning;

use App\Controllers\BaseController;
use App\Models\Elearning\CourseModel;
use App\Models\JadwalPelajaranModel;

class CourseGeneratorController extends BaseController
{
    protected $courseModel;
    protected $jadwalModel;
    protected $db; 

    public function __construct()
    {
        $this->courseModel = new CourseModel();
        try {
            $this->jadwalModel = new JadwalPelajaranModel();
        } catch (\Throwable $e) {}
        
        $this->db = \Config\Database::connect(); 
        helper(['form', 'text', 'date']);
    }

    private function getCurrentRole()
    {
        $session = session();
        return strtolower(trim(
            $session->get('role') ?? $session->get('role_name') ?? $session->get('level') ?? $session->get('jabatan') ?? ''
        ));
    }

    // --------------------------------------------------------------------------
    // HALAMAN GENERATE (VIEW)
    // --------------------------------------------------------------------------
    public function generate()
    {
        $role = $this->getCurrentRole();
        $isAdmin = (strpos($role, 'admin') !== false) || ($role === 'superadmin') || ($role === 'yayasan');

        if (!$isAdmin) {
             return redirect()->back()->with('error', "Akses ditolak. Fitur khusus Admin.");
        }

        $jenjangAdmin = session()->get('kode_jenjang');
        
        // Cari Tahun Ajaran Aktif
        $taAktif = $this->db->table('tahun_ajaran')->groupStart()->where('status', '1')->orWhere('status', 'aktif')->groupEnd()->orderBy('id', 'DESC')->get()->getRow();
        $idTahun = $taAktif ? $taAktif->id : 1;

        // Query Jadwal Lengkap
        $builder = $this->jadwalModel->where('id_tahun_ajaran', $idTahun);
        
        if ($jenjangAdmin !== 'GLOBAL') {
            $builder->where('kode_jenjang', $jenjangAdmin);
        }

        $colUserId = $this->db->fieldExists('id_user', 'guru') ? 'id_user' : 'user_id';

        // Join ke sapras_ruangan untuk detail lokasi
        $builder->select("
            jadwal_pelajaran.*, 
            mata_pelajaran.nama_mapel, 
            grup_siswa.nama_grup, 
            guru.nama_lengkap as nama_guru,
            guru.{$colUserId} as guru_user_id,
            guru.id as guru_id_asli,
            sapras_ruangan.nama as nama_ruangan
        ")
        ->join('mata_pelajaran', 'mata_pelajaran.id = jadwal_pelajaran.id_mata_pelajaran')
        ->join('grup_siswa', 'grup_siswa.id = jadwal_pelajaran.id_grup_siswa')
        ->join('guru', 'guru.id = jadwal_pelajaran.id_guru')
        ->join('sapras_ruangan', 'sapras_ruangan.id = jadwal_pelajaran.id_ruangan', 'left') 
        ->where('jadwal_pelajaran.deleted_at', null);

        $rawJadwal = $builder->findAll();

        // Grouping & Filtering (Menghindari duplikasi kelas per hari)
        $candidates = [];
        $existingCourses = $this->courseModel->findAll();

        foreach ($rawJadwal as $j) {
            // Key unik kombinasi Mapel + Kelas + Guru
            $key = $j['id_mata_pelajaran'] . '-' . $j['id_grup_siswa'] . '-' . $j['id_guru'];

            if (!isset($candidates[$key])) {
                $isExists = false;
                $targetName = $j['nama_mapel'] . ' - ' . $j['nama_grup']; 

                // Cek apakah kelas sudah ada di el_courses
                foreach ($existingCourses as $ec) {
                    if ($ec['nama_kelas'] === $targetName && $ec['kode_jenjang'] == $j['kode_jenjang']) {
                        $isExists = true; 
                        break;
                    }
                }

                $candidates[$key] = [
                    'unique_key'    => $key, 
                    'kode_jenjang' => $j['kode_jenjang'],
                    'mapel'        => $j['nama_mapel'],
                    'grup'         => $j['nama_grup'],
                    'guru'         => $j['nama_guru'],
                    'guru_id'      => $j['guru_id_asli'], // Gunakan ID Guru (Tabel Guru)
                    'hari'         => $j['hari'],
                    'jam_mulai'    => $j['jam_mulai'],
                    'jam_selesai'  => $j['jam_selesai'],
                    'ruang'        => $j['nama_ruangan'] ?? 'Virtual',
                    'is_exists'    => $isExists,
                    'suggested_name'=> $targetName,
                    'id_grup_siswa' => $j['id_grup_siswa'] 
                ];
            }
        }

        $data = [
            'title'      => 'Generate Kelas E-learning',
            'candidates' => $candidates,
            'tahun_ajaran' => $taAktif ? $taAktif->tahun_ajaran : 'Tidak Diketahui'
        ];

        return view('elearning/admin_generate', $data);
    }

    // --------------------------------------------------------------------------
    // PROSES EKSEKUSI GENERATE (LOGIC BERAT)
    // --------------------------------------------------------------------------
    public function process_generate()
    {
        $role = $this->getCurrentRole();
        $isAdmin = (strpos($role, 'admin') !== false) || ($role === 'superadmin');

        if (!$isAdmin) return redirect()->back()->with('error', 'Akses ditolak.');

        $items = $this->request->getPost('items');
        if (empty($items)) return redirect()->back()->with('error', 'Tidak ada kelas yang dipilih.');

        $countSuccess = 0;
        $countFail = 0;
        $totalSiswa = 0; 

        foreach ($items as $jsonItem) {
            $item = json_decode($jsonItem, true);
            
            if (!$item || empty($item['suggested_name']) || empty($item['guru_id'])) {
                $countFail++;
                continue;
            }

            // Cek duplikasi lagi untuk keamanan
            $exists = $this->courseModel->where('nama_kelas', $item['suggested_name'])
                                        ->where('kode_jenjang', $item['kode_jenjang'])
                                        ->first();
            
            if (!$exists) {
                // Info Hybrid
                $deskripsiHybrid = "Kelas otomatis untuk mapel: " . $item['mapel'] . "\n";
                $deskripsiHybrid .= "Jadwal: " . ($item['hari'] ?? '-') . ", " . substr($item['jam_mulai']??'',0,5) . "-" . substr($item['jam_selesai']??'',0,5) . "\n";
                $deskripsiHybrid .= "Ruang: " . ($item['ruang'] ?? 'Virtual') . " (Hybrid/Onsite)";
                
                $kodeGabung = strtoupper(random_string('alnum', 6));
                $deskripsiHybrid .= "\nKode: " . $kodeGabung; 

                // Tentukan warna banner
                $banner = 'blue';
                if ($item['kode_jenjang'] == 'SD') $banner = 'green';
                if ($item['kode_jenjang'] == 'SMA') $banner = 'purple';

                $dataInsert = [
                    'nama_kelas'     => $item['suggested_name'],
                    'kode_jenjang'   => $item['kode_jenjang'],
                    'deskripsi'      => $deskripsiHybrid, 
                    'banner_color'   => $banner, 
                    'id_guru'        => $item['guru_id'], 
                    'kode_gabung'    => $kodeGabung, 
                    'is_active'      => 1,
                    'created_at'     => date('Y-m-d H:i:s')
                ];

                if ($this->courseModel->insert($dataInsert)) {
                    $newCourseId = $this->courseModel->getInsertID();
                    $countSuccess++;

                    // AUTO ENROLL SISWA DARI ROMBEL
                    $idGrupSiswa = $item['id_grup_siswa'] ?? 0;
                    if ($idGrupSiswa > 0) {
                        $totalSiswa += $this->enrollStudentsByGrup($newCourseId, $idGrupSiswa);
                    }
                } else {
                    $countFail++;
                }
            } else {
                $countFail++;
            }
        }

        return redirect()->to(base_url('app/elearning'))->with('success', "Proses selesai. Berhasil: $countSuccess Kelas ($totalSiswa Siswa Didaftarkan), Gagal/Skip: $countFail");
    }

    /**
     * Helper Private: Auto-Enroll Siswa
     * FIX: Menggunakan tabel el_enrollment dan kolom id_kelas/id_siswa yang benar
     */
    private function enrollStudentsByGrup($courseId, $grupId)
    {
        $db = \Config\Database::connect();
        
        // 1. Ambil Siswa dari Grup Tersebut
        // Kita ambil 'id' siswa, bukan 'user_id' (sesuai relasi di seeder)
        $siswaList = $db->table('siswa')
                        ->select('id as siswa_id') 
                        ->where('id_grup_siswa', $grupId) 
                        ->where('status', 'aktif') 
                        ->get()
                        ->getResultArray();

        if (empty($siswaList)) return 0;

        $enrolmentData = [];
        $now = date('Y-m-d H:i:s');

        // 2. Tentukan nama tabel enrolment yang benar (el_enrollment)
        $tblEnrol = 'el_enrollment';
        
        // Cek dulu apakah tabel ada, jika tidak, fallback ke el_enrolments
        if (!$db->tableExists($tblEnrol)) {
            if ($db->tableExists('el_enrolments')) {
                $tblEnrol = 'el_enrolments';
            } else {
                return 0; // Tabel tidak ditemukan
            }
        }

        // 3. Tentukan nama kolom (id_kelas vs id_course)
        $fields = $db->getFieldNames($tblEnrol);
        $colCourse = in_array('id_kelas', $fields) ? 'id_kelas' : 'id_course';
        // Siswa di tabel enrollment biasanya id_siswa
        $colSiswa = in_array('id_siswa', $fields) ? 'id_siswa' : 'user_id';

        foreach ($siswaList as $s) {
            if (!empty($s['siswa_id'])) {
                // Cek duplikasi
                $isExist = $db->table($tblEnrol)
                              ->where($colCourse, $courseId)
                              ->where($colSiswa, $s['siswa_id'])
                              ->countAllResults();
               
                if ($isExist == 0) {
                    $enrolmentData[] = [
                        $colCourse   => $courseId,
                        $colSiswa    => $s['siswa_id'],
                        'role'       => 'student',
                        'status'     => 1,
                        'joined_at'  => $now,
                        'created_at' => $now
                    ];
                }
            }
        }

        if (!empty($enrolmentData)) {
            try {
                $db->table($tblEnrol)->insertBatch($enrolmentData);
                return count($enrolmentData);
            } catch (\Exception $e) {
                // Log error jika perlu
                return 0;
            }
        }

        return 0;
    }
}