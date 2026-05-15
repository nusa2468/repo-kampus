<?php 

namespace App\Controllers\Learning;

use App\Controllers\BaseController;
use App\Models\Learning\CurriculumModel;

class Curriculum extends BaseController
{
    protected $currModel;

    public function __construct() {
        $this->currModel = new CurriculumModel();
        helper(['form', 'url']);
    }

    public function index() {
        $data = [
            'title' => 'Manajemen Kurikulum',
            'curriculums' => $this->currModel->findAll()
        ];
        return view('learning/curriculum/index', $data);
    }

    public function new() {
        $data = [
            'title' => 'Tambah Kurikulum',
            'curr' => [] 
        ];
        return view('learning/curriculum/form', $data);
    }

    public function create() {
        if (!$this->validate([
            'name' => 'required|min_length[5]',
            'year' => 'required|numeric|exact_length[4]',
            'basis_regulation' => 'required' // New field validation
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Mohon lengkapi data wajib.');
        }

        // Jika diset aktif, nonaktifkan kurikulum lain
        if ($this->request->getPost('is_active')) {
            $this->currModel->set('is_active', 0)->where('is_active', 1)->update();
        }

        $this->currModel->save([
            'name'             => $this->request->getPost('name'),
            'year'             => $this->request->getPost('year'),
            'sk_number'        => $this->request->getPost('sk_number'),
            'sk_date'          => $this->request->getPost('sk_date'),
            'basis_regulation' => $this->request->getPost('basis_regulation'),
            'evaluation_cycle' => $this->request->getPost('evaluation_cycle'),
            'total_minimum_sks'=> $this->request->getPost('total_minimum_sks'),
            'description'      => $this->request->getPost('description'),
            'is_active'        => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/learning/curriculum')->with('success', 'Kurikulum berhasil ditambahkan.');
    }

    public function edit($id) {
        $curr = $this->currModel->find($id);
        if (!$curr) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Kurikulum dengan ID $id tidak ditemukan.");
        }

        $data = [
            'title' => 'Edit Kurikulum',
            'curr' => $curr
        ];
        return view('learning/curriculum/form', $data);
    }

    public function update($id) {
        if (!$this->validate([
            'name' => 'required|min_length[5]',
            'year' => 'required|numeric|exact_length[4]'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal.');
        }

        // Jika diset aktif, nonaktifkan kurikulum lain
        if ($this->request->getPost('is_active')) {
            $this->currModel->set('is_active', 0)->where('id !=', $id)->update();
        }

        $this->currModel->update($id, [
            'name'             => $this->request->getPost('name'),
            'year'             => $this->request->getPost('year'),
            'sk_number'        => $this->request->getPost('sk_number'),
            'sk_date'          => $this->request->getPost('sk_date'),
            'basis_regulation' => $this->request->getPost('basis_regulation'),
            'evaluation_cycle' => $this->request->getPost('evaluation_cycle'),
            'total_minimum_sks'=> $this->request->getPost('total_minimum_sks'),
            'description'      => $this->request->getPost('description'),
            'is_active'        => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/learning/curriculum')->with('success', 'Data kurikulum berhasil diperbarui.');
    }

    public function delete($id) {
        $curr = $this->currModel->find($id);
        if ($curr) {
            $this->currModel->delete($id);
            return redirect()->to('/learning/curriculum')->with('success', 'Kurikulum berhasil dihapus.');
        }
        return redirect()->to('/learning/curriculum')->with('error', 'Data tidak ditemukan.');
    }
}