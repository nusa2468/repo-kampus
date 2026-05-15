<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PMBSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Config Komisi (Default)
        // Cek dulu biar tidak duplikat jika dijalankan tanpa truncate
        if ($this->db->table('pmb_commission_configs')->countAllResults() == 0) {
            $this->db->table('pmb_commission_configs')->insert([
                'base_fee'          => 500000,
                'wave_1_bonus'      => 150000,
                'wave_2_bonus'      => 50000,
                'target_3_bonus'    => 500000,
                'target_5_bonus'    => 1000000,
                'target_10_bonus'   => 2500000,
                'progressive_bonus' => 1500000,
                'updated_at'        => date('Y-m-d H:i:s')
            ]);
        }

        // 2. Buat Periode
        $periods = [
            [
                'name' => 'Gelombang 1 (Early Bird) 2026',
                'start_date' => date('Y-01-01'),
                'end_date' => date('Y-03-31'),
                'is_active' => 1,
                'description' => 'Jalur prestasi dan potongan biaya pendaftaran.',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Gelombang 2 (Reguler) 2026',
                'start_date' => date('Y-04-01'),
                'end_date' => date('Y-06-30'),
                'is_active' => 0,
                'description' => 'Jalur tes reguler.',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('pmb_periods')->insertBatch($periods);
        
        // Ambil ID Gelombang 1 untuk pendaftar
        $period1 = $this->db->table('pmb_periods')->where('name', 'Gelombang 1 (Early Bird) 2026')->get()->getRow();
        $periodId = $period1 ? $period1->id : $this->db->insertID(); 

        // 3. Buat Agen Marketing
        // Ambil User Agen yang dibuat di AuthSeeder agar bisa Login Portal Agen
        $userAgen = $this->db->table('users')->where('username', 'agen_asep')->get()->getRow();
        $userAgenId = $userAgen ? $userAgen->id : null;

        $agents = [
            [
                'user_id' => $userAgenId, // PENTING: Link ke User login
                'code' => 'MKT001',
                'name' => 'Pak Asep (Guru BK SMA 1)',
                'type' => 'Eksternal',
                'phone' => '081299998888',
                'email' => 'asep@sma1.sch.id',
                'bank_name' => 'BCA',
                'bank_account' => '1234567890',
                'status' => 'Active',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => null,
                'code' => 'MKT002',
                'name' => 'BEM STIE-TN',
                'type' => 'Internal',
                'phone' => '-',
                'email' => 'bem@stietn.ac.id',
                'bank_name' => null,
                'bank_account' => null,
                'status' => 'Active',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('pmb_marketing_agents')->insertBatch($agents);
        
        // Ambil ID Pak Asep secara spesifik untuk relasi
        $agentAsep = $this->db->table('pmb_marketing_agents')->where('code', 'MKT001')->get()->getRow();
        $agentId = $agentAsep ? $agentAsep->id : $this->db->insertID();

        // 4. Ambil Prodi
        $prodiMgt = $this->db->table('org_programs')->where('code', '61201')->get()->getRow();
        $prodiAkt = $this->db->table('org_programs')->where('code', '62201')->get()->getRow();
        $idMgt = $prodiMgt ? $prodiMgt->id : 1;
        $idAkt = $prodiAkt ? $prodiAkt->id : 1;

        // 5. Dummy Pendaftar
        // NOTE: Pastikan urutan dan jumlah key dalam array SAMA PERSIS untuk insertBatch
        $applicants = [
            [
                'period_id' => $periodId,
                'marketing_agent_id' => null, 
                'registration_no' => 'REG-202601001',
                'nik' => '3201010101010001',
                'name' => 'Calon Mahasiswa A',
                'email' => 'calon.a@example.com',
                'phone' => '081234567801',
                'gender' => 'L',
                'school_origin' => 'SMA Negeri 1 Jakarta',
                'graduation_year' => 2025,
                'prodi_choice_1' => $idMgt,
                'prodi_choice_2' => $idAkt,
                'status' => 'Baru',
                // Field nullable harus didefinisikan eksplisit
                'score_test' => null, 
                'notes' => null,
                'payment_proof' => null,
                'academic_document' => null,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'period_id' => $periodId,
                'marketing_agent_id' => $agentId,
                'registration_no' => 'REG-202601002',
                'nik' => '3201010101010002',
                'name' => 'Calon Mahasiswa B',
                'email' => 'calon.b@example.com',
                'phone' => '081234567802',
                'gender' => 'P',
                'school_origin' => 'SMA Swasta Bandung',
                'graduation_year' => 2025,
                'prodi_choice_1' => $idAkt,
                'prodi_choice_2' => null,
                'status' => 'Lulus',
                // Field nullable dengan isi
                'score_test' => 85,
                'notes' => 'Lulus Grade A',
                'payment_proof' => 'bukti_tf_dummy.jpg',
                'academic_document' => 'ijazah_dummy.pdf',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('pmb_applicants')->insertBatch($applicants);
        
        // Ambil ID pendaftar B (yang punya agen)
        $applicantB = $this->db->table('pmb_applicants')->where('registration_no', 'REG-202601002')->get()->getRow();
        $applicantId = $applicantB ? $applicantB->id : $this->db->insertID(); 

        // 6. Seed Komisi
        if ($agentId && $applicantId) {
            $this->db->table('pmb_commissions')->insert([
                'agent_id'     => $agentId,
                'applicant_id' => $applicantId,
                'amount'       => 650000.00, // 500rb Base + 150rb Gelombang 1
                'type'         => 'Fee',
                'description'  => 'Success Fee Pendaftaran Calon Mahasiswa B (Gelombang 1)',
                'status'       => 'Pending',
                'created_at'   => date('Y-m-d H:i:s')
            ]);
        }

        // Permission Assignment (Safety check)
        $permPMB = $this->db->table('permissions')->where('name', 'manage_pmb')->get()->getRow();
        $permAgent = $this->db->table('permissions')->where('name', 'access_agent_portal')->get()->getRow();
        
        // Role 1: Admin, 4: Karyawan, 5: Agen
        if ($permPMB) {
            $this->db->query("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (1, $permPMB->id), (4, $permPMB->id)");
        }
        if ($permAgent) {
            $this->db->query("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (5, $permAgent->id)");
        }
    }
}