<?php 

namespace App\Controllers\Institution;

use App\Controllers\BaseController;
use App\Models\Institution\ProgramModel;
use App\Models\Institution\FacultyModel;
use App\Models\Institution\DepartmentModel;

class Program extends BaseController
{
    protected $progModel;
    protected $facModel;
    protected $deptModel;

    public function __construct() {
        $this->progModel = new ProgramModel();
        $this->facModel  = new FacultyModel();
        $this->deptModel = new DepartmentModel();
        helper(['form', 'url']);
    }

    public function index() {
        // Ambil Filter dari URL
        $facultyId = $this->request->getGet('faculty');
        $deptId    = $this->request->getGet('department');
        $search    = $this->request->getGet('search');

        $data = [
            'title' => 'Manajemen Program Studi',
            // Panggil query filter + pagination (10 data per halaman)
            'programs' => $this->progModel->getProgramsFiltered($facultyId, $deptId, $search)->paginate(10, 'programs'),
            'pager'    => $this->progModel->pager,
            
            // Data untuk Dropdown Filter (Fakultas mewakili Direktorat, Dept mewakili Jurusan di Politeknik)
            'faculties'   => $this->facModel->findAll(),
            'departments' => $this->deptModel->findAll(),
            
            // Simpan state filter agar form tidak reset
            'filter_faculty' => $facultyId,
            'filter_dept'    => $deptId,
            'filter_search'  => $search
        ];
        
        return view('institution/program/index', $data);
    }

    public function new() {
        $data = [
            'title'     => 'Tambah Program Studi',
            'faculties' => $this->facModel->findAll(),
            'depts'     => $this->deptModel->findAll(),
            'program'   => [] // Data kosong untuk form tambah
        ];
        return view('institution/program/form', $data);
    }

    public function create() {
        // Validasi
        if (!$this->validate([
            'code'       => 'required|is_unique[org_programs.code]',
            'name'       => 'required',
            'faculty_id' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi Gagal. Pastikan Kode Prodi unik dan Nama terisi.');
        }

        // Gunakan insert() alih-alih save() untuk memastikan data baru dibuat
        $this->progModel->insert([
            'code'                      => $this->request->getPost('code'),
            'name'                      => $this->request->getPost('name'),
            'level'                     => $this->request->getPost('level'),
            'science_family'            => $this->request->getPost('science_family'),
            'faculty_id'                => $this->request->getPost('faculty_id'),
            'department_id'             => $this->request->getPost('department_id') ?: null, // Konversi empty string ke NULL
            'accreditation'             => $this->request->getPost('accreditation'),
            'establishment_sk_number'   => $this->request->getPost('establishment_sk_number'),
            'establishment_date'        => $this->request->getPost('establishment_date') ?: null,
            'accreditation_sk_number'   => $this->request->getPost('accreditation_sk_number'),
            'accreditation_date'        => $this->request->getPost('accreditation_date') ?: null,
            'accreditation_expiry_date' => $this->request->getPost('accreditation_expiry_date') ?: null,
        ]);

        return redirect()->to('/institution/program')->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function edit($id) {
        $prog = $this->progModel->find($id);
        if (!$prog) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'title'     => 'Edit Program Studi',
            'faculties' => $this->facModel->findAll(),
            'depts'     => $this->deptModel->findAll(),
            'program'   => $prog
        ];
        return view('institution/program/form', $data);
    }

    public function update($id) {
        // Validasi: Kode prodi harus unik, KECUALI untuk ID prodi itu sendiri
        if (!$this->validate([
            'code'       => "required|is_unique[org_programs.code,id,{$id}]",
            'name'       => 'required',
            'faculty_id' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi Gagal. Pastikan data terisi dengan benar.');
        }

        $this->progModel->update($id, [
            'code'                      => $this->request->getPost('code'),
            'name'                      => $this->request->getPost('name'),
            'level'                     => $this->request->getPost('level'),
            'science_family'            => $this->request->getPost('science_family'),
            'faculty_id'                => $this->request->getPost('faculty_id'),
            'department_id'             => $this->request->getPost('department_id') ?: null,
            'accreditation'             => $this->request->getPost('accreditation'),
            'establishment_sk_number'   => $this->request->getPost('establishment_sk_number'),
            'establishment_date'        => $this->request->getPost('establishment_date') ?: null,
            'accreditation_sk_number'   => $this->request->getPost('accreditation_sk_number'),
            'accreditation_date'        => $this->request->getPost('accreditation_date') ?: null,
            'accreditation_expiry_date' => $this->request->getPost('accreditation_expiry_date') ?: null,
        ]);
        
        return redirect()->to('/institution/program')->with('success', 'Data Program Studi berhasil diperbarui.');
    }

    public function delete($id) {
        $this->progModel->delete($id);
        return redirect()->to('/institution/program')->with('success', 'Program Studi berhasil dihapus.');
    }
}