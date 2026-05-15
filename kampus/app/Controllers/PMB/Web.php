<?php

namespace App\Controllers\PMB;

use App\Controllers\BaseController;
use App\Models\PMB\PeriodModel;
use App\Models\PMB\ApplicantModel;
use App\Models\Institution\ProgramModel;

class Web extends BaseController
{
    protected $periodModel, $applicantModel, $progModel, $db;

    public function __construct()
    {
        $this->periodModel = new PeriodModel();
        $this->applicantModel = new ApplicantModel();
        $this->progModel = new ProgramModel();
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'text']);
    }

    public function index()
    {
        $activePeriod = $this->periodModel->getActive();
        $prodis = $this->progModel->findAll();

        // FITUR BARU: Tangkap Kode Referal dari URL (?ref=MKTxxx)
        $refCode = $this->request->getGet('ref');

        $data = [
            'title'        => 'Penerimaan Mahasiswa Baru',
            'activePeriod' => $activePeriod,
            'prodis'       => $prodis,
            'ref_code'     => $refCode // Kirim ke View untuk auto-fill
        ];

        return view('pmb/web/index', $data);
    }

    public function register()
    {
        $activePeriod = $this->periodModel->getActive();
        if (!$activePeriod) {
            return redirect()->to('/pmb')->with('error', 'Pendaftaran sedang ditutup.');
        }

        // 1. Handle Upload Dokumen
        $paymentProof = $this->request->getFile('payment_proof');
        $paymentName = null;
        if ($paymentProof && $paymentProof->isValid() && !$paymentProof->hasMoved()) {
            $paymentName = $paymentProof->getRandomName();
            $paymentProof->move('uploads/pmb/payments', $paymentName);
        }

        $academicDoc = $this->request->getFile('academic_document');
        $academicName = null;
        if ($academicDoc && $academicDoc->isValid() && !$academicDoc->hasMoved()) {
            $academicName = $academicDoc->getRandomName();
            $academicDoc->move('uploads/pmb/documents', $academicName);
        }

        // 2. Handle Kode Agen
        $agentCode = $this->request->getPost('agent_code');
        $agentId = null;
        if ($agentCode) {
            $agent = $this->db->table('pmb_marketing_agents')->where('code', $agentCode)->where('status', 'Active')->get()->getRow();
            if ($agent) {
                $agentId = $agent->id;
            }
        }

        // 3. Generate No Reg
        $count = $this->applicantModel->countAllResults() + 1; 
        $regNo = 'REG-' . date('Ym') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        // 4. Simpan Data
        $this->applicantModel->save([
            'period_id'          => $activePeriod['id'],
            'registration_no'    => $regNo,
            'nik'                => $this->request->getPost('nik'),
            'name'               => $this->request->getPost('name'),
            'email'              => $this->request->getPost('email'),
            'phone'              => $this->request->getPost('phone'),
            'gender'             => $this->request->getPost('gender'),
            'school_origin'      => $this->request->getPost('school_origin'),
            'graduation_year'    => $this->request->getPost('graduation_year'),
            'prodi_choice_1'     => $this->request->getPost('prodi1'),
            'prodi_choice_2'     => $this->request->getPost('prodi2') ?: null,
            'marketing_agent_id' => $agentId,
            'payment_proof'      => $paymentName,
            'academic_document'  => $academicName,
            'status'             => 'Baru',
            'created_at'         => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/pmb/success/' . $regNo);
    }

    public function success($regNo)
    {
        $applicant = $this->applicantModel->where('registration_no', $regNo)->first();
        if (!$applicant) return redirect()->to('/pmb');
        
        return view('pmb/web/success', ['applicant' => $applicant]);
    }

    public function check()
    {
        $regNo = $this->request->getGet('reg_no');
        if(!$regNo) return redirect()->to('/pmb');

        $applicant = $this->applicantModel->where('registration_no', $regNo)->first();
        
        if ($applicant) {
            return redirect()->to('/pmb')->with('search_result', $applicant);
        } else {
            return redirect()->to('/pmb')->with('error', 'Nomor pendaftaran tidak ditemukan.');
        }
    }
}