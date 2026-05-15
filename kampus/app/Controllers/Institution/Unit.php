<?php 

namespace App\Controllers\Institution;

use App\Controllers\BaseController;
use App\Models\Institution\UnitModel;
use App\Models\Institution\UniversityModel;

class Unit extends BaseController
{
    protected $unitModel, $univModel;

    public function __construct() {
        $this->unitModel = new UnitModel();
        $this->univModel = new UniversityModel();
        helper(['form', 'url']);
    }

    public function new() {
        $data = [
            'title' => 'Tambah Unit Kerja Baru',
            'unit'  => []
        ];
        return view('institution/unit/form', $data);
    }

    public function create() {
        // Otomatis menautkan unit ke Perguruan Tinggi yang sedang aktif
        $university = $this->univModel->first();

        $this->unitModel->insert([
            'university_id' => $university['id'],
            'code'          => $this->request->getPost('code'),
            'name'          => $this->request->getPost('name'),
            'type'          => $this->request->getPost('type'),
        ]);

        return redirect()->to('/institution/organization')->with('success', 'Unit Kerja berhasil ditambahkan.');
    }

    public function edit($id) {
        $unit = $this->unitModel->find($id);
        if (!$unit) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'title' => 'Edit Unit Kerja',
            'unit'  => $unit
        ];
        return view('institution/unit/form', $data);
    }

    public function update($id) {
        $this->unitModel->update($id, [
            'code' => $this->request->getPost('code'),
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
        ]);

        return redirect()->to('/institution/organization')->with('success', 'Data Unit Kerja diperbarui.');
    }

    public function delete($id) {
        $this->unitModel->delete($id);
        return redirect()->to('/institution/organization')->with('success', 'Unit Kerja telah dihapus.');
    }
}