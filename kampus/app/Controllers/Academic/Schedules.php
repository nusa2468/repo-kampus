<?php 

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Academic\ScheduleModel;
use App\Models\Academic\YearModel;
use App\Models\Learning\SubjectModel;
use App\Models\Employee\EmployeeModel;
use App\Models\Employee\TeachingAssignmentModel;
use App\Models\Asset\RoomModel;
use App\Models\Institution\ProgramModel;
use App\Models\Student\StudentModel;

class Schedules extends BaseController {
    protected $schModel, $yearModel, $subModel, $empModel, $teachModel, $roomModel, $progModel, $stdModel, $db;

    public function __construct() {
        $this->schModel   = new ScheduleModel();
        $this->yearModel  = new YearModel();
        $this->subModel   = new SubjectModel();
        $this->empModel   = new EmployeeModel();
        $this->teachModel = new TeachingAssignmentModel(); 
        $this->roomModel  = new RoomModel();
        $this->progModel  = new ProgramModel();
        $this->stdModel   = new StudentModel();
        $this->db         = \Config\Database::connect();
        
        helper(['form', 'url']);
    }

    public function index() {
        $role = session()->get('role');

        if ($role === 'dosen') {
            return $this->indexDosen();
        }

        if ($role === 'mahasiswa') {
            return $this->indexStudent();
        }

        // --- ADMIN / STAFF ---
        $activeYear = $this->yearModel->where('is_active', 1)->first();
        $yearId = $activeYear ? $activeYear['id'] : null;

        $search = $this->request->getGet('search');
        $prodi  = $this->request->getGet('prodi_id'); 
        $day    = $this->request->getGet('day');

        $builder = $this->schModel->getSchedulesBuilder($yearId);
        
        if ($search) {
            $builder->groupStart()
                    ->like('ls.name', $search) 
                    ->orLike('ls.code', $search)
                    ->orLike('emp.name', $search)
                    ->groupEnd();
        }
        if ($prodi) {
            $builder->where('acad_schedules.prodi_id', $prodi);
        }
        if ($day) {
            $builder->where('acad_schedules.day', $day);
        }

        $schedules = $builder->paginate(15, 'schedules');

        $dayStats = [];
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        foreach($days as $d) {
            $dayStats[] = $this->db->table('acad_schedules')
                            ->where('acad_year_id', $yearId)
                            ->where('day', $d)
                            ->where('deleted_at', null)
                            ->countAllResults();
        }

        $data = [
            'title'      => 'Manajemen Jadwal Kuliah',
            'activeYear' => $activeYear,
            'schedules'  => $schedules,
            'pager'      => $this->schModel->pager,
            'prodi_list' => $this->progModel->orderBy('level', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'day_stats'  => $dayStats,
            'f_search'   => $search,
            'f_prodi'    => $prodi,
            'f_day'      => $day
        ];
        
        return view('academic/schedules/index', $data);
    }

    private function indexDosen() {
        $userId = session()->get('userId');
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        
        if (!$lecturer) {
            return redirect()->to('/dashboard')->with('error', 'Data Identitas Dosen tidak ditemukan.');
        }

        $activeYear = $this->yearModel->where('is_active', 1)->first();
        $yearId = $activeYear ? $activeYear['id'] : null;

        // =========================================================================
        // SMART FIX: SINKRONISASI DOSEN GANDA
        // =========================================================================
        // Jika ada profil Dosen dengan NAMA yang sama akibat pengeditan via Auth, 
        // sistem akan menyatukan (merger) jadwal mereka dalam satu tampilan ini.
        $lecturerIds = $this->empModel->where('name', trim($lecturer['name']))->findColumn('id');
        
        // Fallback keamanan jika findColumn gagal mengembalikan array
        if (empty($lecturerIds)) {
            $lecturerIds = [$lecturer['id']];
        }

        // Ambil jadwal HANYA milik dosen yang login (berdasarkan Kumpulan ID yang Namanya Sama)
        $schedules = $this->schModel->getSchedulesBuilder($yearId)
                                    ->whereIn('acad_schedules.lecturer_id', $lecturerIds)
                                    ->findAll(); 

        $data = [
            'title'      => 'Jadwal Mengajar Dosen',
            'activeYear' => $activeYear,
            'schedules'  => $schedules,
            'lecturer'   => $lecturer
        ];

        return view('employee/schedule_view', $data);
    }

    private function indexStudent() {
        $userId = session()->get('userId');
        $student = $this->stdModel->where('user_id', $userId)->first();
        
        if (!$student) {
            return redirect()->to('/dashboard')->with('error', 'Data Identitas Mahasiswa tidak ditemukan.');
        }

        $activeYear = $this->yearModel->where('is_active', 1)->first();
        $yearId = $activeYear ? $activeYear['id'] : null;

        $schedules = $this->schModel->getSchedulesBuilder($yearId)
                                    ->where('acad_schedules.prodi_id', $student['program_id'] ?? $student['prodi_id'])
                                    ->findAll(); 

        $data = [
            'title'      => 'Jadwal Kelas (Katalog Mahasiswa)',
            'activeYear' => $activeYear,
            'schedules'  => $schedules,
            'student'    => $student
        ];

        return view('academic/schedules/student_view', $data);
    }

    // =========================================================================
    // FITUR AUTO GENERATE & LOAD BALANCING (PEMERATAAN DOSEN MAKS 14 SKS)
    // =========================================================================
    public function autoGenerate() {
        $activeYear = $this->yearModel->where('is_active', 1)->first();
        if (!$activeYear) return redirect()->back()->with('error', 'Tahun akademik aktif belum diatur.');

        $semesterType = strtolower($activeYear['semester']);
        
        // 1. Ambil Semua Mata Kuliah sesuai Ganjil/Genap
        $subBuilder = $this->db->table('learning_subjects')->where('deleted_at', null);
        if ($semesterType == 'ganjil') {
            $subBuilder->where('MOD(semester, 2) =', 1);
        } elseif ($semesterType == 'genap') {
            $subBuilder->where('MOD(semester, 2) =', 0);
        }
        $subjects = $subBuilder->get()->getResultArray();

        // 2. Load Balancing: Ambil Dosen Aktif & Hitung Beban SKS Saat Ini
        $lecturers = $this->empModel->where('type', 'Dosen')->where('status', 'Aktif')->findAll();
        
        if (empty($lecturers)) {
            return redirect()->back()->with('error', 'Gagal generate. Tidak ada satupun dosen aktif di database pegawai.');
        }

        $lecturerLoads = [];
        foreach ($lecturers as $l) {
            $currentLoad = $this->db->table('hr_teaching_assignments')
                                    ->selectSum('sks_load')
                                    ->where('employee_id', $l['id'])
                                    ->where('academic_year', $activeYear['name'])
                                    ->where('semester', $activeYear['semester'])
                                    ->get()->getRow()->sks_load ?? 0;

            $lecturerLoads[$l['id']] = [
                'id'          => $l['id'],
                'homebase_id' => $l['homebase_id'],
                'load'        => (int) $currentLoad
            ];
        }

        $count = 0;
        $overloadCount = 0;

        // 3. Proses Distribusi
        foreach ($subjects as $s) {
            $exists = $this->schModel->where('acad_year_id', $activeYear['id'])
                                     ->where('subject_id', $s['id'])
                                     ->where('prodi_id', $s['prodi_id'])
                                     ->countAllResults();

            if ($exists == 0) {
                $sks = (int) $s['credits'];
                $assignedLecturerId = null;

                // A. Filter dosen sesuai homebase prodi
                $candidates = array_filter($lecturerLoads, function($l) use ($s) {
                    if (!empty($s['prodi_id'])) return $l['homebase_id'] == $s['prodi_id'];
                    return true;
                });

                // Jika prodi tersebut belum punya dosen sama sekali, gunakan seluruh dosen kampus sbg fallback
                if (empty($candidates)) {
                    $candidates = $lecturerLoads;
                }

                // Re-index array agar bisa diambil index [0]-nya
                $candidates = array_values($candidates);

                // B. Urutkan berdasarkan beban terkecil (Pemerataan / Fair Distribution)
                usort($candidates, function($a, $b) {
                    return $a['load'] <=> $b['load'];
                });

                // C. Tentukan Dosen (Ambil paksa dosen dengan beban paling kecil saat ini)
                $bestCandidate = $candidates[0];
                $assignedLecturerId = $bestCandidate['id'];
                
                // Update tracking di memory agar iterasi selanjutnya akurat
                $lecturerLoads[$assignedLecturerId]['load'] += $sks;

                // Cek apakah dengan penambahan SKS ini, dosen melampaui 14 SKS (Overload)
                if ($lecturerLoads[$assignedLecturerId]['load'] > 14) {
                    $overloadCount++;
                }

                // D. Simpan Jadwal (Dijamin lecturer_id tidak akan NULL)
                $this->schModel->insert([
                    'acad_year_id'    => $activeYear['id'],
                    'prodi_id'        => $s['prodi_id'],
                    'subject_id'      => $s['id'],
                    'lecturer_id'     => $assignedLecturerId, 
                    'class_name'      => 'Reguler A',
                    'day'             => 'Senin', 
                    'start_time'      => '08:00:00', 
                    'end_time'        => '10:00:00',
                    'quota'           => 40,
                    'weight_presence' => 10,
                    'weight_task'     => 20,
                    'weight_mid'      => 30,
                    'weight_final'    => 40,
                ]);

                // E. Sinkronisasi ke Modul HR Kepegawaian (Beban Mengajar Dosen)
                $this->teachModel->insert([
                    'employee_id'   => $assignedLecturerId,
                    'subject_id'    => $s['id'],
                    'academic_year' => $activeYear['name'],
                    'semester'      => $activeYear['semester'],
                    'class_name'    => 'Reguler A',
                    'sks_load'      => $sks
                ]);

                $count++;
            }
        }

        if ($count > 0) {
            $msg = "Luar biasa! $count Mata Kuliah semester $semesterType telah terpasang secara otomatis.";
            if ($overloadCount > 0) {
                $msg .= " (Catatan HR: Terdapat $overloadCount kelas yang ditugaskan ke dosen hingga melebihi batas ideal 14 SKS akibat kekurangan rasio jumlah dosen).";
            }
            return redirect()->to('/academic/schedules')->with('success', $msg);
        } else {
            return redirect()->to('/academic/schedules')->with('error', "Semua Mata Kuliah semester $semesterType sudah memiliki jadwal. Tidak ada kelas baru yang digenerate.");
        }
    }

    public function new() {
        $activeYear = $this->yearModel->where('is_active', 1)->first();

        // SMART LOGIC: Dropdown form hanya memunculkan MK yang sesuai dengan Semester Aktif
        $subBuilder = clone $this->subModel;
        if ($activeYear) {
            if (strtolower($activeYear['semester']) == 'ganjil') {
                $subBuilder->where('MOD(semester, 2) =', 1);
            } elseif (strtolower($activeYear['semester']) == 'genap') {
                $subBuilder->where('MOD(semester, 2) =', 0);
            }
        }

        $data = [
            'title'      => 'Buat Jadwal Baru',
            'years'      => $this->yearModel->orderBy('name', 'DESC')->findAll(),
            'subjects'   => $subBuilder->orderBy('semester', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'lecturers'  => $this->empModel->where('type', 'Dosen')->orderBy('name', 'ASC')->findAll(),
            'rooms'      => $this->roomModel->orderBy('name', 'ASC')->findAll(),
            'prodis'     => $this->progModel->orderBy('level', 'ASC')->orderBy('name', 'ASC')->findAll(), 
            'activeYear' => $activeYear,
            'schedule'   => [] 
        ];
        return view('academic/schedules/form', $data);
    }

    public function create() {
        if (!$this->validate([
            'acad_year_id' => 'required',
            'prodi_id'     => 'required',
            'subject_id'   => 'required',
            'lecturer_id'  => 'required',
            'day'          => 'required',
            'start_time'   => 'required',
            'end_time'     => 'required',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Mohon lengkapi data wajib (Tahun, Prodi, MK, Dosen, Waktu).');
        }

        $data = $this->request->getPost();
        
        if(empty($data['room_id'])) $data['room_id'] = null;
        if(empty($data['quota'])) $data['quota'] = 40;

        $this->schModel->insert($data);

        // SINKRONISASI KE HR PENUGASAN DOSEN
        $this->syncHrTeachingAssignment($data['acad_year_id'], $data['subject_id'], $data['lecturer_id'], $data['class_name']);

        return redirect()->to('/academic/schedules')->with('success', 'Jadwal perkuliahan berhasil diterbitkan. Kelas otomatis terbuka di E-Learning.');
    }

    public function edit($id) {
        $schedule = $this->schModel->find($id);
        if (!$schedule) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $activeYear = $this->yearModel->where('is_active', 1)->first();

        // Saat Edit, biarkan semua MK muncul agar bisa pindah antar semester (jika ada kasus SP)
        $data = [
            'title'      => 'Edit Jadwal Kuliah',
            'years'      => $this->yearModel->orderBy('name', 'DESC')->findAll(),
            'subjects'   => $this->subModel->orderBy('semester', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'lecturers'  => $this->empModel->where('type', 'Dosen')->orderBy('name', 'ASC')->findAll(),
            'rooms'      => $this->roomModel->orderBy('name', 'ASC')->findAll(),
            'prodis'     => $this->progModel->orderBy('level', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'activeYear' => $activeYear,
            'schedule'   => $schedule
        ];
        return view('academic/schedules/form', $data);
    }

    public function update($id) {
        if (!$this->validate([
            'acad_year_id' => 'required',
            'prodi_id'     => 'required',
            'subject_id'   => 'required',
            'lecturer_id'  => 'required',
            'day'          => 'required',
            'start_time'   => 'required',
            'end_time'     => 'required',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Mohon lengkapi data wajib.');
        }

        $data = $this->request->getPost();
        if(empty($data['room_id'])) $data['room_id'] = null;
        
        $this->schModel->update($id, $data);

        // SINKRONISASI KE HR PENUGASAN DOSEN
        $this->syncHrTeachingAssignment($data['acad_year_id'], $data['subject_id'], $data['lecturer_id'], $data['class_name']);
        
        return redirect()->to('/academic/schedules')->with('success', 'Perubahan jadwal dan plotting dosen berhasil disimpan.');
    }

    public function delete($id) {
        $schedule = $this->schModel->find($id);
        if ($schedule) {
            // Hapus juga data sinkronisasi di HR Mengajar
            $this->syncHrTeachingAssignment($schedule['acad_year_id'], $schedule['subject_id'], null, $schedule['class_name']);
            $this->schModel->delete($id);
        }
        return redirect()->to('/academic/schedules')->with('success', 'Jadwal telah dihapus. Harap informasikan kepada mahasiswa yang mungkin telah KRS.');
    }

    /**
     * PRIVATE HELPER: Menjaga Sinkronisasi antara Akademik dan Modul HR (Penggajian)
     */
    private function syncHrTeachingAssignment($acadYearId, $subjectId, $lecturerId, $className) {
        $activeYear = $this->yearModel->find($acadYearId);
        $subject    = $this->subModel->find($subjectId);
        
        if ($activeYear && $subject) {
            // 1. Bersihkan data lama untuk kelas ini (mencegah duplikasi saat update/delete)
            $this->db->table('hr_teaching_assignments')
                     ->where('subject_id', $subjectId)
                     ->where('academic_year', $activeYear['name'])
                     ->where('semester', $activeYear['semester'])
                     ->where('class_name', $className)
                     ->delete();
                     
            // 2. Insert penugasan baru jika dosen dipilih
            if (!empty($lecturerId)) {
                $this->teachModel->insert([
                    'employee_id'   => $lecturerId,
                    'subject_id'    => $subjectId,
                    'academic_year' => $activeYear['name'],
                    'semester'      => $activeYear['semester'],
                    'class_name'    => $className,
                    'sks_load'      => $subject['credits'] ?? 0
                ]);
            }
        }
    }
}