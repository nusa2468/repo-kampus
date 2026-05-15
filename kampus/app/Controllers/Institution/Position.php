<?php 

namespace App\Controllers\Institution;

use App\Controllers\BaseController;
use App\Models\Institution\PositionModel;
use App\Models\Institution\UnitModel;
use App\Models\Institution\ProgramModel;
use App\Models\Institution\FacultyModel;

class Position extends BaseController
{
    protected $posModel, $unitModel, $progModel, $facModel;

    public function __construct() {
        $this->posModel  = new PositionModel();
        $this->unitModel = new UnitModel();
        $this->progModel = new ProgramModel();
        $this->facModel  = new FacultyModel();
        helper(['form', 'url']);
    }

    private function cleanId($value) {
        return (is_numeric($value) && (int)$value > 0) ? (int)$value : null;
    }

    // --- METHOD BARU: DETAIL ---
    public function detail($id) {
        // Lakukan join manual untuk mengambil nama unit/atasan agar lengkap
        $pos = $this->posModel->select('org_positions.*, 
                    parent.name as parent_name, parent.official_name as parent_official_name,
                    unit.name as unit_name, unit.type as unit_type, 
                    prodi.name as program_name, 
                    fac.name as faculty_name')
            ->join('org_positions as parent', 'parent.id = org_positions.parent_id', 'left')
            ->join('org_units as unit', 'unit.id = org_positions.unit_id', 'left')
            ->join('org_programs as prodi', 'prodi.id = org_positions.program_id', 'left')
            ->join('org_faculties as fac', 'fac.id = org_positions.faculty_id', 'left')
            ->where('org_positions.id', $id)
            ->first();

        if (!$pos) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'title' => 'Detail Jabatan',
            'pos'   => $pos
        ];
        return view('institution/position/detail', $data);
    }

    public function create() {
        $data = [
            'parent_id'     => $this->cleanId($this->request->getPost('parent_id')),
            'unit_id'       => $this->cleanId($this->request->getPost('unit_id')),
            'program_id'    => $this->cleanId($this->request->getPost('program_id')),
            'faculty_id'    => $this->cleanId($this->request->getPost('faculty_id')),
            'name'          => $this->request->getPost('name'),
            'official_name' => $this->request->getPost('official_name'),
            'type'          => $this->request->getPost('type'),
            'level'         => (int)$this->request->getPost('level'),
            'sequence'      => (int)$this->request->getPost('sequence') ?: 0,
        ];

        $this->posModel->insert($data);
        return redirect()->to('/institution/organization')->with('success', 'Jabatan berhasil ditambah.');
    }

    public function update($id) {
        $data = [
            'parent_id'     => $this->cleanId($this->request->getPost('parent_id')),
            'unit_id'       => $this->cleanId($this->request->getPost('unit_id')),
            'program_id'    => $this->cleanId($this->request->getPost('program_id')),
            'faculty_id'    => $this->cleanId($this->request->getPost('faculty_id')),
            'name'          => $this->request->getPost('name'),
            'official_name' => $this->request->getPost('official_name'),
            'type'          => $this->request->getPost('type'),
            'level'         => (int)$this->request->getPost('level'),
            'sequence'      => (int)$this->request->getPost('sequence') ?: 0,
        ];

        if ($this->posModel->update($id, $data)) {
            return redirect()->to('/institution/organization')->with('success', 'Data diperbarui.');
        }
        return redirect()->back()->with('error', 'Gagal simpan.');
    }

    public function new() {
        $data = [
            'title'     => 'Tambah Jabatan',
            'positions' => $this->posModel->findAll(),
            'units'     => $this->unitModel->findAll(),
            'programs'  => $this->progModel->findAll(),
            'faculties' => $this->facModel->findAll(),
            'pos'       => [] 
        ];
        return view('institution/position/form', $data);
    }

    public function edit($id) {
        $pos = $this->posModel->find($id);
        if (!$pos) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $data = [
            'title'     => 'Edit Jabatan',
            'positions' => $this->posModel->where('id !=', $id)->findAll(),
            'units'     => $this->unitModel->findAll(),
            'programs'  => $this->progModel->findAll(),
            'faculties' => $this->facModel->findAll(),
            'pos'       => $pos
        ];
        return view('institution/position/form', $data);
    }

    public function delete($id) {
        $this->posModel->delete($id);
        return redirect()->to('/institution/organization')->with('success', 'Dihapus.');
    }
}