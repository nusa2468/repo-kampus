<?php 

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Academic\ScheduleModel;
use App\Models\Academic\KrsModel;
use App\Models\Academic\YearModel;
use App\Models\Student\StudentModel;

class Enrollment extends BaseController
{
    protected $schModel, $krsModel, $yearModel, $stdModel;
    protected $db;

    public function __construct()
    {
        $this->schModel = new ScheduleModel();
        $this->krsModel = new KrsModel();
        $this->yearModel = new YearModel();
        $this->stdModel = new StudentModel();
        $this->db = \Config\Database::connect(); // Load DB untuk Query Builder
        helper(['form', 'url']);
    }

    public function index()
    {
        // 1. Cek Tahun Akademik Aktif
        $activeYear = $this->yearModel->getActive();
        if (!$activeYear) {
            return redirect()->to('/dashboard')->with('error', 'Tahun akademik aktif belum diset oleh Admin.');
        }

        // 2. Ambil Data Mahasiswa
        $userId = session()->get('userId');
        $student = $this->stdModel->where('user_id', $userId)->first();
        
        // Fallback: Jika login sebagai Admin/Dosen (user_id tidak ada di tabel mahasiswa),
        // ambil mahasiswa pertama untuk keperluan testing/demo.
        if (!$student) {
            $student = $this->stdModel->first();
            if (!$student) {
                return redirect()->to('/dashboard')->with('error', 'Data mahasiswa tidak ditemukan.');
            }
        }

        // Simulasi Status Registrasi (Idealnya dari tabel pembayaran/registrasi)
        $student['registration_status'] = 'Done'; 

        $activeYearId = $activeYear['id'];

        // 3. Ambil Jadwal yang ditawarkan (Sesuai Prodi Mahasiswa)
        // PERBAIKAN: Gunakan 'acad_schedules.prodi_id' untuk menghindari ambiguitas kolom
        $schedules = $this->schModel->where('acad_schedules.acad_year_id', $activeYearId)
                                    ->where('acad_schedules.prodi_id', $student['prodi_id'])
                                    ->getSchedulesFull($activeYearId);

        // 4. Ambil KRS yang sudah diambil
        $myKrs = $this->krsModel->getStudentKrs($student['id'], $activeYearId);

        // 5. Ambil Nama Dosen Wali (Untuk Tampilan Dashboard)
        $advisor = $this->db->table('acad_advisor_assignments adj')
            ->select('e.name')
            ->join('hr_employees e', 'e.id = adj.lecturer_id')
            ->where('adj.student_id', $student['id'])
            ->orderBy('adj.id', 'DESC')
            ->get()->getRow();
        
        $student['advisor_name'] = $advisor ? $advisor->name : 'Belum ditentukan';

        $data = [
            'title'      => 'KRS Online',
            'student'    => $student,
            'activeYear' => $activeYear,
            'schedules'  => $schedules,
            'myKrs'      => $myKrs
        ];

        return view('academic/enrollment/index', $data);
    }

    /**
     * Proses Tambah MK ke Keranjang (Draft)
     * Route: /academic/enrollment/krs_save
     */
    public function saveKrs()
    {
        $userId = session()->get('userId');
        $scheduleId = $this->request->getPost('schedule_id');
        
        // Ambil mahasiswa (User login atau Fallback)
        $student = $this->stdModel->where('user_id', $userId)->first() ?: $this->stdModel->first();
        $activeYear = $this->yearModel->getActive();

        if (!$student || !$activeYear) {
            return redirect()->back()->with('error', 'Terjadi kesalahan data identitas atau tahun akademik.');
        }

        // Cek apakah jadwal valid
        $schedule = $this->schModel->find($scheduleId);
        if (!$schedule) {
            return redirect()->back()->with('error', 'Jadwal tidak ditemukan.');
        }

        // Cek Bentrok (Opsional: Logic cek hari & jam bisa ditambahkan di sini)

        // Cek Duplikasi (Sudah ambil MK ini?)
        $exists = $this->krsModel->where('student_id', $student['id'])
                                 ->where('schedule_id', $scheduleId)
                                 ->first();

        if ($exists) {
            return redirect()->back()->with('error', 'Mata kuliah ini sudah Anda ambil.');
        }

        // Simpan sebagai Draft
        $this->krsModel->save([
            'student_id'      => $student['id'],
            'schedule_id'     => $scheduleId,
            'acad_year_id'    => $activeYear['id'],
            'approval_status' => 'Draft',
            'is_published'    => 0
        ]);

        return redirect()->back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    /**
     * Proses Ajukan Approval (Draft -> Diajukan)
     * Route: /academic/enrollment/submit
     */
    public function submit()
    {
        $userId = session()->get('userId');
        $student = $this->stdModel->where('user_id', $userId)->first() ?: $this->stdModel->first();
        
        if (!$student) return redirect()->back()->with('error', 'Data mahasiswa tidak valid.');

        $activeYear = $this->yearModel->getActive();
        if (!$activeYear) return redirect()->back()->with('error', 'Tahun akademik tidak aktif.');

        // Update status semua Draft menjadi Diajukan
        $this->db->table('acad_krs')
            ->where('student_id', $student['id'])
            ->where('acad_year_id', $activeYear['id'])
            ->where('approval_status', 'Draft')
            ->update(['approval_status' => 'Diajukan']);

        return redirect()->to('/academic/enrollment')->with('success', 'KRS berhasil diajukan ke Dosen Wali. Mohon tunggu persetujuan.');
    }

    /**
     * Cetak Draft KRS
     * Route: /academic/enrollment/print
     */
    public function printDraft()
    {
        $userId = session()->get('userId');
        // Fallback untuk testing jika login bukan mahasiswa (misal admin view as student)
        $student = $this->stdModel->where('user_id', $userId)->first() ?: $this->stdModel->first();
        
        if (!$student) return redirect()->back()->with('error', 'Data mahasiswa tidak ditemukan.');

        $activeYear = $this->yearModel->getActive();
        if (!$activeYear) return redirect()->back()->with('error', 'Tahun akademik tidak aktif.');

        // Ambil Data KRS (Draft & Diajukan)
        $myKrs = $this->krsModel->getStudentKrs($student['id'], $activeYear['id']);

        // Ambil Data Prodi untuk Kop
        $prodi = $this->db->table('org_programs')->where('id', $student['prodi_id'])->get()->getRowArray();

        // Ambil Dosen Wali
        $advisor = $this->db->table('acad_advisor_assignments adj')
            ->select('e.name, e.nidn')
            ->join('hr_employees e', 'e.id = adj.lecturer_id')
            ->where('adj.student_id', $student['id'])
            ->orderBy('adj.id', 'DESC')
            ->get()->getRowArray();

        $data = [
            'student' => $student,
            'year'    => $activeYear,
            'krs'     => $myKrs,
            'prodi'   => $prodi,
            'advisor' => $advisor
        ];

        return view('academic/enrollment/print', $data);
    }
}