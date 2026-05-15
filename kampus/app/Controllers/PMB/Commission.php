<?php

namespace App\Controllers\PMB;

use App\Controllers\BaseController;
use App\Models\PMB\CommissionConfigModel;

class Commission extends BaseController
{
    protected $configModel;

    public function __construct()
    {
        $this->configModel = new CommissionConfigModel();
        helper(['form', 'url', 'number']);
    }

    public function index()
    {
        $config = $this->configModel->getConfig();

        $data = [
            'title'  => 'Pengaturan Skema Komisi',
            'config' => $config
        ];

        return view('pmb/commission/index', $data);
    }

    public function update()
    {
        $data = [
            'base_fee'          => $this->request->getPost('base_fee'),
            'wave_1_bonus'      => $this->request->getPost('wave_1_bonus'),
            'wave_2_bonus'      => $this->request->getPost('wave_2_bonus'),
            'target_3_bonus'    => $this->request->getPost('target_3_bonus'),
            'target_5_bonus'    => $this->request->getPost('target_5_bonus'),
            'target_10_bonus'   => $this->request->getPost('target_10_bonus'),
            'progressive_bonus' => $this->request->getPost('progressive_bonus'),
            'updated_at'        => date('Y-m-d H:i:s')
        ];

        // Update row pertama (ID 1)
        $this->configModel->update(1, $data);

        return redirect()->to('/pmb/admin/commission')->with('success', 'Skema komisi berhasil diperbarui.');
    }
}