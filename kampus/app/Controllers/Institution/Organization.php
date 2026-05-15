<?php 

namespace App\Controllers\Institution;

use App\Controllers\BaseController;
use App\Models\Institution\UniversityModel;
use App\Models\Institution\FacultyModel;
use App\Models\Institution\FoundationModel;
use App\Models\Institution\DepartmentModel;
use App\Models\Institution\UnitModel;     // Load Model Unit
use App\Models\Institution\PositionModel; // Load Model Jabatan

class Organization extends BaseController
{
    protected $univModel;
    protected $facModel;
    protected $foundModel;
    protected $deptModel;
    protected $unitModel; // Property Baru untuk Unit
    protected $posModel;  // Property Baru untuk Jabatan

    public function __construct() {
        $this->univModel  = new UniversityModel();
        $this->facModel   = new FacultyModel();
        $this->foundModel = new FoundationModel();
        $this->deptModel  = new DepartmentModel();
        $this->unitModel  = new UnitModel();     // Init
        $this->posModel   = new PositionModel(); // Init
        helper(['form', 'url']);
    }

    public function index()
    {
        // Ambil Data Utama
        $university = $this->univModel->first();
        $foundation = $this->foundModel->first();
        
        // Ambil Fakultas (Di Politeknik ini mewakili Direktorat)
        $faculties  = $this->facModel->orderBy('sequence', 'ASC')->findAll();

        // SMART LOGIC: Eager Load Departments per Faculty
        // Agar di view kita bisa loop jurusan di dalam direktorat
        if (!empty($faculties)) {
            foreach ($faculties as &$fac) {
                $fac['departments'] = $this->deptModel->where('faculty_id', $fac['id'])
                                                      ->orderBy('sequence', 'ASC')
                                                      ->findAll();
            }
        }

        // Ambil Data Unit Kerja & Jabatan (Organ Yayasan & Politeknik)
        $units     = $this->unitModel->orderBy('sequence', 'ASC')->findAll();
        
        // Menggunakan method custom dari PositionModel untuk mendapatkan nama atasan & unit terkait
        $positions = $this->posModel->getPositionsWithDetails(); 

        $data = [
            'title'      => 'Struktur Organisasi',
            'foundation' => $foundation,
            'university' => $university,
            'faculties'  => $faculties,
            'units'      => $units,      // Kirim data unit ke view
            'positions'  => $positions   // Kirim data jabatan ke view
        ];
        
        return view('institution/organization/index', $data);
    }

    public function edit()
    {
        $data = [
            'title'      => 'Edit Identitas Institusi',
            'foundation' => $this->foundModel->first(),
            'university' => $this->univModel->first(),
        ];
        return view('institution/organization/form', $data);
    }

    public function update()
    {
        $foundId = $this->request->getPost('foundation_id');
        $univId  = $this->request->getPost('university_id');

        if (!$this->validate([
            'foundation_name' => 'required',
            'univ_name'       => 'required',
            'univ_code'       => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Mohon lengkapi nama Yayasan dan PT.');
        }

        // Update Yayasan
        $this->foundModel->update($foundId, [
            'name'      => $this->request->getPost('foundation_name'),
            'sk_number' => $this->request->getPost('foundation_sk'),
            'address'   => $this->request->getPost('address'),
        ]);

        // Update Universitas / Politeknik
        $this->univModel->update($univId, [
            'code'                      => $this->request->getPost('univ_code'),
            'name'                      => $this->request->getPost('univ_name'),
            'type'                      => $this->request->getPost('type'),
            'accreditation'             => $this->request->getPost('accreditation'),
            'accreditation_sk_number'   => $this->request->getPost('accreditation_sk_number'),
            'accreditation_date'        => $this->request->getPost('accreditation_date'),
            'accreditation_expiry_date' => $this->request->getPost('accreditation_expiry_date'),
            'establishment_sk_number'   => $this->request->getPost('establishment_sk_number'),
            'establishment_date'        => $this->request->getPost('establishment_date'),
        ]);

        return redirect()->to('/institution/organization')->with('success', 'Data Institusi berhasil diperbarui.');
    }
}