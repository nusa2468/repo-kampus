<?php

namespace App\Controllers\PMB;

use App\Controllers\BaseController;
use App\Models\PMB\PeriodModel;
use App\Models\PMB\ApplicantModel;
use App\Models\Institution\ProgramModel;

class Admin extends BaseController
{
    protected $periodModel, $applicantModel, $progModel;

    public function __construct()
    {
        $this->periodModel = new PeriodModel();
        $this->applicantModel = new ApplicantModel();
        $this->progModel = new ProgramModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        // 1. Ambil Parameter Filter
        $keyword = $this->request->getGet('search');
        $status  = $this->request->getGet('status');
        $prodi   = $this->request->getGet('prodi');

        // 2. Ambil Builder dari Model (sudah include Joins)
        $builder = $this->applicantModel->getApplicants(['keyword'=>$keyword, 'status'=>$status]);
        
        // 3. Tambahan Filter Prodi (Choice 1 atau 2)
        if ($prodi) {
            $builder->groupStart()
                    ->where('pmb_applicants.prodi_choice_1', $prodi)
                    ->orWhere('pmb_applicants.prodi_choice_2', $prodi)
                    ->groupEnd();
        }

        // 4. Data untuk View
        $data = [
            'title'      => 'Manajemen PMB',
            'applicants' => $builder->paginate(10, 'pmb'),
            'pager'      => $this->applicantModel->pager,
            
            // Statistik Header
            'stats'      => [
                'total'    => $this->applicantModel->countAllResults(),
                'verified' => $this->applicantModel->where('status', 'Verifikasi')->countAllResults(),
                'passed'   => $this->applicantModel->where('status', 'Lulus')->countAllResults()
            ],
            
            // Data Pendukung UI
            'activePeriod' => $this->periodModel->getActive(),
            'prodis'       => $this->progModel->orderBy('name', 'ASC')->findAll(),
            
            // Retain Filter Values
            'f_search'     => $keyword,
            'f_status'     => $status,
            'f_prodi'      => $prodi
        ];

        return view('pmb/admin/index', $data);
    }

    public function update_status($id)
    {
        $status = $this->request->getPost('status');
        $notes  = $this->request->getPost('notes');
        $score  = $this->request->getPost('score_test');

        $this->applicantModel->update($id, [
            'status'     => $status,
            'notes'      => $notes,
            'score_test' => $score
        ]);

        return redirect()->back()->with('success', 'Status pendaftar berhasil diperbarui.');
    }
}