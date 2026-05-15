<?php 

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Academic\YearModel;

class Configuration extends BaseController {
    protected $yearModel;

    public function __construct() {
        $this->yearModel = new YearModel();
        helper(['form', 'url']);
    }

    public function index() {
        $data = [
            'title' => 'Konfigurasi Tahun Akademik',
            'years' => $this->yearModel->orderBy('name', 'DESC')->findAll(),
        ];
        return view('academic/config/index', $data);
    }

    public function setActive($id) {
        $this->yearModel->set('is_active', 0)->where('is_active', 1)->update();
        $this->yearModel->update($id, ['is_active' => 1]);
        return redirect()->to('/academic/config')->with('success', 'Tahun akademik aktif berhasil diperbarui.');
    }
}