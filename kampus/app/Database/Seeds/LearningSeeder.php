<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LearningSeeder extends Seeder
{
    public function run()
    {
        // =========================================================================
        // 0. AUTO-CLEANUP (SISTEM VAKUM ANTI DUPLIKASI SKS)
        // Menghapus data lama secara paksa agar SKS tidak menumpuk!
        // =========================================================================
        $this->db->disableForeignKeyChecks();
        $this->db->table('learning_questions')->truncate();
        $this->db->table('learning_question_banks')->truncate();
        $this->db->table('learning_rps_details')->truncate();
        $this->db->table('learning_rps')->truncate();
        $this->db->table('learning_materials')->truncate();
        $this->db->table('learning_subjects')->truncate();
        $this->db->enableForeignKeyChecks();

        // =========================================================================
        // 1. INSERT KURIKULUM 
        // =========================================================================
        $existCurr = $this->db->table('learning_curriculums')->where('name', 'Kurikulum Vokasi MBKM & SN-Dikti')->get()->getRow();
        
        $curriculumData = [
            'name'              => 'Kurikulum Vokasi MBKM & SN-Dikti',
            'year'              => '2026',
            'is_active'         => 1,
            'sk_number'         => 'SK-001/REK/KUR-MBKM/2026',
            'sk_date'           => '2026-01-15',
            'basis_regulation'  => 'Permendikbudristek No. 53 Tahun 2023 & SN-Dikti',
            'evaluation_cycle'  => 4,
            'total_minimum_sks' => 144, 
            'description'       => 'Kurikulum Terapan (KKNI 5 & 6). Pola Seimbang Maks 8 MK/Smt. D3 (110 SKS -> Sem 1-3=55, Sem 4-6=55) dan D4 (146 SKS -> Sem 1-4=73, Sem 5-8=73). Memuat MK Wajib Nasional & Metafisika.',
            'created_at'        => date('Y-m-d H:i:s')
        ];

        if ($this->db->fieldExists('min_sks_s2', 'learning_curriculums')) {
            $curriculumData['min_sks_d3']       = 110;
            $curriculumData['min_sks_d4']       = 146;
            $curriculumData['min_sks_s2']       = 54;
            $curriculumData['min_sks_s3']       = 72;
            $curriculumData['kkni_level_d3']    = 5;
            $curriculumData['kkni_level_d4']    = 6;
            $curriculumData['kkni_level_s2']    = 8;
            $curriculumData['kkni_level_s3']    = 9;
            $curriculumData['mbkm_flexibility'] = 'Sesuai jenjang dan SN-Dikti';
        }

        if (!$existCurr) {
            $this->db->table('learning_curriculums')->insert($curriculumData);
            $currId = $this->db->insertID();
        } else {
            $currId = $existCurr->id;
            $this->db->table('learning_curriculums')->where('id', $currId)->update($curriculumData);
        }

        // Helper ID Prodi Terbatas dan Presisi
        $getProdiId = function($code) {
            $row = $this->db->table('org_programs')->where('code', $code)->get()->getRow();
            return $row ? $row->id : null;
        };

        $idProdiMetalurgi = $getProdiId('43401'); 
        $idProdiLogistik  = $getProdiId('61402'); 
        $idProdiKimia     = $getProdiId('44401'); 
        $idProdiOtomasi   = $getProdiId('42401'); 
        $idProdiMesin     = $getProdiId('41301'); 

        // =========================================================================
        // 2. DATA MATA KULIAH DASAR UMUM (MKWM / MKDU)
        // PERBAIKAN: MKWM DITANAMKAN KE MASING-MASING PRODI AGAR TIDAK HILANG!
        // Total = 12 SKS (Sem 1: 4 SKS, Sem 2: 4 SKS, Sem 3: 4 SKS)
        // =========================================================================
        $mkdu = [
            // Semester 1 (4 SKS)
            ['code' => 'MKWM-101', 'name' => 'Pendidikan Agama', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MKDU', 'description' => 'Pendidikan karakter, spiritual, moral ketuhanan.'],
            ['code' => 'MKWM-102', 'name' => 'Kebudayaan Nusantara', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MKDU', 'description' => 'Pemahaman dan apresiasi terhadap kearifan lokal budaya nusantara.'],
            
            // Semester 2 (4 SKS)
            ['code' => 'MKWM-201', 'name' => 'Pendidikan Pancasila', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MKDU', 'description' => 'Pendidikan ideologi negara dan nilai-nilai Pancasila.'],
            ['code' => 'MKWM-202', 'name' => 'Ilmu Metafisika dan Teknologi', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MKDU', 'description' => 'Eksplorasi pemikiran dasar metafisika dan implikasi filosofis teknologi.'],
            
            // Semester 3 (4 SKS)
            ['code' => 'MKWM-301', 'name' => 'Pendidikan Kewarganegaraan', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MKDU', 'description' => 'Wawasan kebangsaan, hak-kewajiban warga negara, dan ketahanan nasional.'],
            ['code' => 'MKWM-302', 'name' => 'Bahasa Indonesia', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MKDU', 'description' => 'Tata bahasa, penulisan karya ilmiah, dan komunikasi profesional.'],
        ];

        $allSubjects = [];
        $prodiList = [
            ['id' => $idProdiMetalurgi, 'level' => 'D4'],
            ['id' => $idProdiLogistik,  'level' => 'D4'],
            ['id' => $idProdiKimia,     'level' => 'D3'],
            ['id' => $idProdiOtomasi,   'level' => 'D3'],
            ['id' => $idProdiMesin,     'level' => 'D3'],
        ];

        // MENDISTRIBUSIKAN MKWM KE SETIAP PRODI D3 & D4
        foreach ($prodiList as $p) {
            if (!$p['id']) continue;
            foreach ($mkdu as $mk) {
                $mk['prodi_id'] = $p['id'];
                $mk['level']    = $p['level'];
                // Kode tetap bersih (MKWM-101, dst) tanpa akhiran aneh
                $allSubjects[]  = $mk;
            }
        }

        // =========================================================================
        // 3. DAFTAR MATA KULIAH SPESIFIK (Keahlian & MBKM) - BALANCING MATEMATIS
        // =========================================================================
        $specificSubjects = [
            // ==========================================
            // A. D4 TEKNOLOGI REKAYASA METALURGI (MET) -> Total 146 SKS
            // ==========================================
            // SMT 1: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-102', 'name' => 'Kalkulus Teknik', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Matematika untuk analisis rekayasa.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-103', 'name' => 'Kimia Fisika Metalurgi', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Kinetika reaksi dan elektrokimia dasar.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-104', 'name' => 'Fisika Material', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Mekanika kuantum dasar dan material.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-105', 'name' => 'Bahasa Inggris Teknik', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Academic writing dan presentasi teknis.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-106', 'name' => 'K3 & HSE di Industri Smelter', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Regulasi K3LH.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-107', 'name' => 'Pengantar Ilmu Logam', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Klasifikasi logam.'],
            
            // SMT 2: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-201', 'name' => 'Kristalografi & Mineralogi', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Struktur kristal makroskopis.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-202', 'name' => 'Termodinamika Metalurgi', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Hukum termodinamika ekstraksi.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-203', 'name' => 'Mekanika Fluida & Perpindahan Panas', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Dinamika fluida furnace.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-204', 'name' => 'Metalurgi Fisik', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Korelasi struktur mikro logam.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-205', 'name' => 'Kimia Analitik Instrumen', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'XRF/XRD/SEM.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-206', 'name' => 'Praktikum Karakterisasi Material', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Uji metalografi.'],
            
            // SMT 3: 13 SKS (+ 4 MKDU = 17) | 7 MK
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-301', 'name' => 'Mineral Dressing', 'credits' => 3, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Kominusi, sizing, konsentrasi.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-302', 'name' => 'Pirometalurgi', 'credits' => 3, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Proses suhu tinggi.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-303', 'name' => 'Hidrometalurgi & Elektrometalurgi', 'credits' => 3, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Pemurnian berbasis larutan.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-304', 'name' => 'Mekanika Kekuatan Material', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Tegangan, regangan luluh.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-305', 'name' => 'Transformasi Fasa & Perlakuan Panas', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Diagram TTT, Annealing.'],
            
            // SMT 4: 16 SKS (+ 0 MKDU = 16) | 5 MK -- TOTAL SEM 1-4 = 73 SKS
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-401', 'name' => 'Desain Pabrik Metalurgi', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Flowsheeting (METSIM).'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-402', 'name' => 'Metalurgi Pengelasan & Pengecoran', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Teknologi casting.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-403', 'name' => 'Korosi & Proteksi Logam', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Degradasi material.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-404', 'name' => 'Manajemen Energi Metalurgi', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Efisiensi pembakaran.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-405', 'name' => 'Praktik Kerja Lapangan I', 'credits' => 4, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Pengenalan flow proses.'],
            
            // SMT 5: 20 SKS 
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-501', 'name' => 'Magang Industri: Operasi Smelter', 'credits' => 14, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Keterlibatan langsung shift operasi.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-502', 'name' => 'Pengendalian Mutu Logam', 'credits' => 4, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Penerapan standar ISO.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-503', 'name' => 'Etika Profesi & Kepemimpinan', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Leadership supervisor.'],
            
            // SMT 6: 20 SKS 
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-601', 'name' => 'Magang Industri: Optimasi Proses', 'credits' => 14, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Peningkatan yield pabrik.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-602', 'name' => 'Analisis Ekonomi Mineral', 'credits' => 4, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'CAPEX, OPEX, NPV.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-603', 'name' => 'Metodologi Penelitian', 'credits' => 2, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Penyusunan R&D plan.'],
            
            // SMT 7: 20 SKS
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-701', 'name' => 'Teknologi Material Baru', 'credits' => 4, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Superalloy, material baterai.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-702', 'name' => 'Metalurgi Serbuk & Aditif', 'credits' => 4, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Powder metallurgy.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-703', 'name' => 'Manajemen Proyek Industri', 'credits' => 4, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Perencanaan milestone.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-704', 'name' => 'Proposal Tugas Akhir', 'credits' => 2, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Penyusunan kerangka acuan.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-705', 'name' => 'Magang Inovasi Independen', 'credits' => 6, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Eksperimen mandiri.'],
            
            // SMT 8: 13 SKS -- TOTAL SEM 5-8 = 73 SKS
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-801', 'name' => 'Skripsi Terapan', 'credits' => 8, 'semester' => 8, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D4', 'description' => 'Implementasi solusi industri.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-802', 'name' => 'Seminar Hasil', 'credits' => 2, 'semester' => 8, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D4', 'description' => 'Pertanggungjawaban skripsi.'],
            ['prodi_id' => $idProdiMetalurgi, 'code' => 'MET-803', 'name' => 'Uji Kompetensi Metalurgi', 'credits' => 3, 'semester' => 8, 'category' => 'Wajib', 'subject_group' => 'Institusi', 'level' => 'D4', 'description' => 'Sertifikasi BNSP.'],


            // ==========================================
            // B. D4 MANAJEMEN LOGISTIK INDUSTRI MINERAL (LOG) -> Total 146 SKS
            // ==========================================
            // SMT 1: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-102', 'name' => 'Pengantar Industri Mineral', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Alur tambang hingga produk.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-103', 'name' => 'Ekonomi Manajerial', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Aplikasi teori ekonomi.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-104', 'name' => 'Matematika Bisnis', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Peramalan kuantitatif.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-105', 'name' => 'Bahasa Inggris Bisnis I', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Komunikasi korporat.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-106', 'name' => 'Hukum Komersial', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Regulasi kontrak.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-107', 'name' => 'Dasar Logistik & SCM', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Konsep Supply Chain.'],
            
            // SMT 2: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-201', 'name' => 'Akuntansi Biaya Industri', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Analisis COGS.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-202', 'name' => 'Manajemen Transportasi', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Rute optimal armada.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-203', 'name' => 'Pengadaan Strategis', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Pemilihan vendor.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-204', 'name' => 'Bahasa Inggris Bisnis II', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Teknik negosiasi.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-205', 'name' => 'Sistem Informasi Database', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Pengolahan data.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-206', 'name' => 'Prak Simulasi Logistik', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Simulasi keputusan.'],
            
            // SMT 3: 13 SKS (+ 4 MKDU = 17) | 7 MK
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-301', 'name' => 'Manajemen Logistik Tambang', 'credits' => 3, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Stockpile & blending.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-302', 'name' => 'Manajemen Pergudangan', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Kontrol stok FIFO.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-303', 'name' => 'Analisis Biaya & TCO', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Total Cost of Ownership.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-304', 'name' => 'Penanganan Material Curah', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Bulk material handling.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-305', 'name' => 'Teknologi ERP/SAP', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Modul MM/SD SAP.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-306', 'name' => 'Prak Administrasi Exim', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Dokumen ekspor-impor.'],
            
            // SMT 4: 16 SKS (+ 0 MKDU = 16) | 5 MK -- TOTAL SEM 1-4 = 73 SKS
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-401', 'name' => 'Chartering & Pelabuhan', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Operasional jetty.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-402', 'name' => 'Bursa Metal (LME)', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Hedging komoditas.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-403', 'name' => 'Asuransi Logistik', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Marine insurance.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-404', 'name' => 'Kepabeanan & INCOTERMS', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Customs clearance.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-405', 'name' => 'Praktik Kerja Lapangan I', 'credits' => 4, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Pengenalan SCM pabrik.'],
            
            // SMT 5: 20 SKS
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-501', 'name' => 'Magang: Stockpile & Kualitas', 'credits' => 14, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Mengelola penyimpanan.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-502', 'name' => 'Sistem Manajemen Mutu', 'credits' => 4, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Standar ISO.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-503', 'name' => 'Etika Profesi SCM', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Profesionalitas.'],
            
            // SMT 6: 20 SKS
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-601', 'name' => 'Magang: PPIC Industri', 'credits' => 14, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Perencanaan produksi.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-602', 'name' => 'Magang: Global Sourcing', 'credits' => 4, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Procurement barang impor.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-603', 'name' => 'Metodologi Riset Logistik', 'credits' => 2, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Riset operasional.'],
            
            // SMT 7: 20 SKS
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-701', 'name' => 'AI in Logistics', 'credits' => 4, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'IoT dan optimasi AI.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-702', 'name' => 'Strategi Industri Mineral', 'credits' => 4, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Daya saing korporasi.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-703', 'name' => 'Trade Finance', 'credits' => 4, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D4', 'description' => 'Letter of Credit.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-704', 'name' => 'Proposal Skripsi', 'credits' => 2, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D4', 'description' => 'Rencana skripsi.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-705', 'name' => 'Proyek Optimasi Rantai Pasok', 'credits' => 6, 'semester' => 7, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D4', 'description' => 'Studi independen SCM.'],
            
            // SMT 8: 13 SKS -- TOTAL SEM 5-8 = 73 SKS
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-801', 'name' => 'Skripsi Terapan', 'credits' => 8, 'semester' => 8, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D4', 'description' => 'Riset efisiensi logistik.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-802', 'name' => 'Seminar Hasil', 'credits' => 2, 'semester' => 8, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D4', 'description' => 'Ujian akhir.'],
            ['prodi_id' => $idProdiLogistik, 'code' => 'LOG-803', 'name' => 'Sertifikasi SCM / Exim', 'credits' => 3, 'semester' => 8, 'category' => 'Wajib', 'subject_group' => 'Institusi', 'level' => 'D4', 'description' => 'Sertifikasi profesi BNSP.'],


            // ==========================================
            // C. D3 TEKNIK KIMIA PENGOLAHAN MINERAL (TKP) -> Total 110 SKS
            // ==========================================
            // SMT 1: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-102', 'name' => 'Bahasa Inggris Teknik', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Bahasa Inggris operasional pabrik.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-103', 'name' => 'Kimia Dasar & Anorganik', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Sifat unsur anorganik.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-104', 'name' => 'Fisika Terapan', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Mekanika & fluida.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-105', 'name' => 'Matematika Teknik', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Kalkulus terapan.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-106', 'name' => 'K3 & Keselamatan Industri', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'HSE Smelter.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-107', 'name' => 'Pengantar Pengolahan Mineral', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Tahapan tambang-murni.'],
            
            // SMT 2: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-201', 'name' => 'Kimia Analitik Kuantitatif', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Titrasi, gravimetri.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-202', 'name' => 'Termodinamika Teknik Kimia', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Keseimbangan fasa.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-203', 'name' => 'Neraca Massa', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Material balance pabrik.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-204', 'name' => 'Instrumen Laboratorium', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'AAS, XRF.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-205', 'name' => 'Mikrobiologi Industri', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Bioleaching.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-206', 'name' => 'Prak Kimia Analitik', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Analisis lab.'],
            
            // SMT 3: 11 SKS (+ 4 MKDU = 15) | 7 MK -- TOTAL SEM 1-3 = 55 SKS
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-301', 'name' => 'Hidrometalurgi I (Leaching)', 'credits' => 3, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Ekstraksi pelarut cair.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-302', 'name' => 'Pemisahan Mekanik', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Crushing, Grinding.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-303', 'name' => 'Teknologi Pengolahan Limbah', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Netralisasi tailing.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-304', 'name' => 'Perpindahan Panas & Massa', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Heat exchanger.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-305', 'name' => 'Water Treatment', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Boiler & cooling tower.'],
            
            // SMT 4: 20 SKS
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-401', 'name' => 'Kontrol Proses Otomasi', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Ruang kendali pabrik.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-402', 'name' => 'Hidrometalurgi II', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Presipitasi & EW.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-403', 'name' => 'Analisis QC Industri', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Asisten lab QC.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-404', 'name' => 'Manajemen Limbah B3', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Tailing & Slag.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-405', 'name' => 'Praktik Kerja Lapangan I', 'credits' => 8, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Orientasi Plant.'],
            
            // SMT 5: 20 SKS
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-501', 'name' => 'Magang Industri', 'credits' => 14, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Kerja shift pabrik.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-502', 'name' => 'Etika Profesi', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Mentalitas kerja.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-503', 'name' => 'Kewirausahaan Mineral', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'By-product.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-504', 'name' => 'Metodologi Terapan', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Persiapan TA.'],
            
            // SMT 6: 15 SKS -- TOTAL SEM 4-6 = 55 SKS
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-601', 'name' => 'Tugas Akhir Laporan', 'credits' => 9, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D3', 'description' => 'Penyelesaian masalah teknis.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-602', 'name' => 'Seminar Hasil', 'credits' => 3, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D3', 'description' => 'Presentasi.'],
            ['prodi_id' => $idProdiKimia, 'code' => 'TKP-603', 'name' => 'Sertifikasi Profesi', 'credits' => 3, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Institusi', 'level' => 'D3', 'description' => 'Sertifikasi BNSP.'],


            // ==========================================
            // D. D3 TEKNOLOGI REKAYASA OTOMASI (OTO) -> Total 110 SKS
            // ==========================================
            // SMT 1: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-102', 'name' => 'Matematika Terapan', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Probabilitas.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-103', 'name' => 'Fisika Listrik', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Kelistrikan AC/DC.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-104', 'name' => 'Bahasa Inggris Teknik', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Manual alat.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-105', 'name' => 'Gambar CAD', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Desain panel.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-106', 'name' => 'Elektronika Dasar', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Komponen elektronika.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-107', 'name' => 'Algoritma & Pemrograman', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'C++/Python.'],
            
            // SMT 2: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-201', 'name' => 'Logika Digital', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Gerbang logika.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-202', 'name' => 'Elektronika Daya', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Inverter.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-203', 'name' => 'Sensor Industri', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Kalibrasi sensor.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-204', 'name' => 'Mikrokontroler', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'STM32.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-205', 'name' => 'Pneumatik & Hidrolik', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Aktuasi pabrik.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-206', 'name' => 'Prak Elektronika', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Troubleshooting board.'],
            
            // SMT 3: 11 SKS (+ 4 MKDU = 15) | 7 MK -- TOTAL SEM 1-3 = 55 SKS
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-301', 'name' => 'PLC I', 'credits' => 3, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Ladder Logic.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-302', 'name' => 'Sistem DCS', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Arsitektur Smelter.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-303', 'name' => 'HMI & SCADA', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Control Room.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-304', 'name' => 'Robotika Industri', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Handling material.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-305', 'name' => 'Jaringan Data IIoT', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Modbus/Profibus.'],
            
            // SMT 4: 20 SKS
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-401', 'name' => 'Instalasi Instrumen', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Perbaikan di lapangan.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-402', 'name' => 'Pemeliharaan Robotik', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Kalibrasi otomatis.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-403', 'name' => 'PLC II Lanjut', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'VFD & PID.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-404', 'name' => 'Keamanan K3 Listrik', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'LOTO.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-405', 'name' => 'PKL I Otomasi', 'credits' => 8, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Adaptasi alur kerja Smelter.'],
            
            // SMT 5: 20 SKS
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-501', 'name' => 'Magang: Tim Maintenance', 'credits' => 14, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Bekerja penuh waktu.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-502', 'name' => 'Manajemen Proyek', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Perbaikan pabrik.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-503', 'name' => 'Metodologi Otomasi', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Persiapan TA.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-504', 'name' => 'Analisis Data Sensor', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Big data.'],
            
            // SMT 6: 15 SKS -- TOTAL SEM 4-6 = 55 SKS
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-601', 'name' => 'TA: Rancang Bangun', 'credits' => 9, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D3', 'description' => 'Solusi lini produksi.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-602', 'name' => 'Seminar Otomasi', 'credits' => 3, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D3', 'description' => 'Presentasi karya.'],
            ['prodi_id' => $idProdiOtomasi, 'code' => 'OTO-603', 'name' => 'Sertifikasi Vendor', 'credits' => 3, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Institusi', 'level' => 'D3', 'description' => 'Siemens/Schneider.'],


            // ==========================================
            // E. D3 TEKNIK PERAWATAN MESIN INDUSTRI (MES) -> Total 110 SKS
            // ==========================================
            // SMT 1: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-102', 'name' => 'Bahasa Inggris Teknik', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Reading manuals.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-103', 'name' => 'Matematika Terapan', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Geometri.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-104', 'name' => 'Fisika Mekanika', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Perpindahan kalor.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-105', 'name' => 'Gambar CAD Suku Cadang', 'credits' => 3, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Membaca blueprint.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-106', 'name' => 'K3 Lingkungan Suhu Tinggi', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Prosedur LOTO.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-107', 'name' => 'Karakteristik Korosi', 'credits' => 2, 'semester' => 1, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Reaksi kimia korosi.'],
            
            // SMT 2: 16 SKS (+ 4 MKDU = 20) | 8 MK
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-201', 'name' => 'Material Teknik', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Paduan logam.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-202', 'name' => 'Statika & Tegangan', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Kekuatan beban dinamis.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-203', 'name' => 'Pengelasan & Fabrikasi', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Teknik welding.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-204', 'name' => 'Mesin Fluida', 'credits' => 3, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Pompa & kompresor.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-205', 'name' => 'Elemen Sambungan', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Poros, baut, roda gigi.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-206', 'name' => 'Prak Bengkel', 'credits' => 2, 'semester' => 2, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Perkakas dasar.'],
            
            // SMT 3: 11 SKS (+ 4 MKDU = 15) | 7 MK -- TOTAL SEM 1-3 = 55 SKS
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-301', 'name' => 'Teknologi Kiln & Furnace', 'credits' => 3, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Konstruksi peleburan.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-302', 'name' => 'Sistem Transmisi', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Conveyor & elevator.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-303', 'name' => 'Hidrolik Alat Berat', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Sirkuit alat berat pabrik.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-304', 'name' => 'Refraktori', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Batu tahan api.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-305', 'name' => 'Manajemen Pemeliharaan', 'credits' => 2, 'semester' => 3, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Predictive maintenance.'],
            
            // SMT 4: 20 SKS
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-401', 'name' => 'Pelihara Alat Penghancur', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Crusher & Mill.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-402', 'name' => 'Sistem Pelumasan', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Tribologi industri.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-403', 'name' => 'Analisis Getaran', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Vibration analysis.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-404', 'name' => 'Penanganan Material Panas', 'credits' => 3, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK Keahlian', 'level' => 'D3', 'description' => 'Perbaikan area slag.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-405', 'name' => 'PKL I Mesin', 'credits' => 8, 'semester' => 4, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Daily inspection logbook.'],
            
            // SMT 5: 20 SKS
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-501', 'name' => 'Magang: Overhaul', 'credits' => 14, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Turnaround pabrik.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-502', 'name' => 'Manajemen Suku Cadang', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Inventory sparepart.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-503', 'name' => 'Budaya 5S/Kaizen', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Disiplin kerja industri.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-504', 'name' => 'Laporan Teknis Mesin', 'credits' => 2, 'semester' => 5, 'category' => 'Wajib', 'subject_group' => 'MK MBKM', 'level' => 'D3', 'description' => 'Penyusunan logbook.'],
            
            // SMT 6: 15 SKS -- TOTAL SEM 4-6 = 55 SKS
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-601', 'name' => 'TA Perawatan Mesin', 'credits' => 9, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D3', 'description' => 'Efisiensi mesin.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-602', 'name' => 'Seminar Mesin', 'credits' => 3, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Tugas Akhir', 'level' => 'D3', 'description' => 'Pemaparan problem solving.'],
            ['prodi_id' => $idProdiMesin, 'code' => 'MES-603', 'name' => 'Sertifikasi Mesin', 'credits' => 3, 'semester' => 6, 'category' => 'Wajib', 'subject_group' => 'Institusi', 'level' => 'D3', 'description' => 'Mekanik/Juru Las.'],
        ];

        $allSubjects = array_merge($allSubjects, $specificSubjects);

        // =========================================================================
        // PROSES INSERT DENGAN SMART AUTO-DISTRIBUTION SKS
        // =========================================================================
        foreach ($allSubjects as $sub) {
            $existSub = $this->db->table('learning_subjects')
                                 ->where('code', $sub['code'])
                                 ->where('prodi_id', $sub['prodi_id'])
                                 ->countAllResults();
            if ($existSub == 0) {
                
                $sub['education_type'] = in_array($sub['level'], ['D3', 'D4', 'S2', 'S3']) ? 'Vokasi' : 'Akademik';
                $total = $sub['credits'];
                $nameLower = strtolower($sub['name']);
                
                if ($sub['subject_group'] == 'MK MBKM') {
                    $sub['credits_theory']    = 0;
                    $sub['credits_practicum'] = 0;
                    $sub['credits_field']     = $total;
                } elseif ($sub['subject_group'] == 'MKDU') {
                    $sub['credits_theory']    = $total;
                    $sub['credits_practicum'] = 0;
                    $sub['credits_field']     = 0;
                } else {
                    if (strpos($nameLower, 'praktikum') !== false || strpos($nameLower, 'tugas akhir') !== false || strpos($nameLower, 'skripsi') !== false || strpos($nameLower, 'tesis') !== false || strpos($nameLower, 'disertasi') !== false || strpos($nameLower, 'studi literatur') !== false || strpos($nameLower, 'publikasi') !== false) {
                        $sub['credits_theory']    = 0;
                        $sub['credits_practicum'] = $total;
                        $sub['credits_field']     = 0;
                    } else {
                        if (in_array($sub['level'], ['S2', 'S3'])) {
                            $teori = (int) ceil($total * 0.5); 
                        } else {
                            $teori = (int) round($total * 0.3);
                        }

                        if ($teori == 0 && $total > 0) $teori = 1; 
                        
                        $sub['credits_theory']    = $teori;
                        $sub['credits_practicum'] = $total - $teori;
                        $sub['credits_field']     = 0;
                    }
                }

                if (!isset($sub['cpl_reference'])) {
                    if (strpos($sub['code'], 'TKP-301') !== false) {
                        $sub['cpl_reference'] = 'CPL-04: Mampu mengaplikasikan teknik pemisahan kimia untuk mengekstraksi logam.';
                    } elseif (strpos($sub['code'], 'OTO-301') !== false) {
                        $sub['cpl_reference'] = 'CPL-05: Mampu mengonfigurasi dan memprogram sistem otomasi industri berbasis PLC.';
                    } elseif ($sub['subject_group'] == 'MKDU') {
                        $sub['cpl_reference'] = 'CPL-01: Menunjukkan sikap bertanggungjawab, wawasan kebangsaan, serta menjunjung tinggi nilai kemanusiaan.';
                    } elseif ($sub['subject_group'] == 'MK MBKM') {
                        $sub['cpl_reference'] = 'CPL-06: Mampu menunjukkan kinerja mandiri, bermutu, terukur di lingkungan industri.';
                    } elseif (in_array($sub['level'], ['S2', 'S3'])) {
                         $sub['cpl_reference'] = 'CPL-PASCA: Mampu mengembangkan keilmuan dan memecahkan masalah rekayasa secara inovatif melalui riset.';
                    } else {
                        $sub['cpl_reference'] = "CPL-02: Menguasai konsep teoritis dan prinsip operasional terkait " . strtoupper($sub['name']) . " secara mendalam.";
                    }
                }

                $sub['curriculum_id'] = $currId;
                $sub['created_at']    = date('Y-m-d H:i:s');
                $this->db->table('learning_subjects')->insert($sub);
            }
        }

        // =========================================================================
        // 3. SEED RPS & BANK SOAL (Hidrometalurgi I & PLC I)
        // =========================================================================
        $userDosen = $this->db->table('users')->where('username', 'dosen_tn')->get()->getRow();
        $idCreator = $userDosen ? $userDosen->id : 1;

        // A. Hidrometalurgi I
        $mkHidro = $this->db->table('learning_subjects')->where('code', 'TKP-301-TKP')->get()->getRow();
        if ($mkHidro) {
            $existRpsHidro = $this->db->table('learning_rps')->where('subject_id', $mkHidro->id)->countAllResults();
            if ($existRpsHidro == 0) {
                $rpsData = [
                    'subject_id'        => $mkHidro->id,
                    'semester_applied'  => 'Ganjil 2026/2027',
                    'cpl_prodi'         => $mkHidro->cpl_reference, 
                    'cpmk'              => 'CPMK-1: Mahasiswa mampu merancang parameter operasional optimal pada proses pelarutan (leaching) emas dan tembaga.',
                    'course_description'=> 'Mata kuliah inti yang mempelajari termodinamika dan kinetika pelarutan mineral, metode leaching (Heap, Agitated, Vat), dan pemisahan fasa organik-akuatik (Solvent Extraction).',
                    'references'        => 'Habashi, F. (1999). Textbook of Hydrometallurgy. Metallurgie Extractive Quebec.',
                    'created_by'        => $idCreator, 
                    'status'            => 'published',
                    'created_at'        => date('Y-m-d H:i:s')
                ];
                $this->db->table('learning_rps')->insert($rpsData);
                $rpsId = $this->db->insertID();

                $details = [];
                $topics = [
                    1 => "Pengantar Hidrometalurgi & Pemilihan Rute Proses", 2 => "Preparasi Bijih (Kominusi untuk Leaching)",
                    3 => "Termodinamika Pelarutan (Diagram Pourbaix)", 4 => "Kinetika Reaksi Leaching",
                    5 => "Leaching Suasana Asam (Ekstraksi Tembaga)", 6 => "Leaching Suasana Basa (Sianidasi Emas)",
                    7 => "Bakteri / Bioleaching", 8 => "Ujian Tengah Semester (UTS)",
                    9 => "Prinsip Dasar Solvent Extraction (SX)", 10 => "Jenis Ekstraktan, Diluen, dan Modifier",
                    11 => "Mekanisme Ekstraksi dan Stripping", 12 => "Ion Exchange (Pertukaran Ion)",
                    13 => "Adsorpsi Karbon Aktif (CIP / CIL)", 14 => "Peralatan Hidrometalurgi",
                    15 => "Keselamatan Kerja & Penanganan Reagen", 16 => "Ujian Akhir Semester (UAS)"
                ];

                for ($i = 1; $i <= 16; $i++) {
                    $details[] = [
                        'rps_id'             => $rpsId,
                        'week_number'        => $i,
                        'ability_final'      => ($i==8||$i==16) ? "Evaluasi Pemahaman Teori" : "Mampu menjelaskan konsep " . $topics[$i],
                        'learning_materials' => ($i==8||$i==16) ? "Review Materi" : "Modul: " . $topics[$i],
                        'methods'            => ($i==8 || $i==16) ? "Ujian Tertulis" : "Ceramah & Studi Kasus Pabrik",
                        'time_allocation'    => "3 x 50 Menit",
                        'experience'         => "Analisis parameter (pH, Suhu, Konsentrasi) pada studi kasus smelter",
                        'assessment_criteria'=> "Akurasi perhitungan neraca massa",
                        'bobot'              => ($i==8 || $i==16) ? 30 : 2.8, 
                        
                        'task_description'   => ($i == 3) ? "Buatlah makalah ringkas tentang pentingnya Diagram Pourbaix dalam penentuan pelarut!" : null,
                        'task_answer_key'    => ($i == 3) ? "Kunci jawaban harus memuat: 1. Penentuan area stabilitas. 2. Peran Eh dan pH." : null,
                    ];
                }
                $this->db->table('learning_rps_details')->insertBatch($details);
            }

            // Bank Soal PG (UTS) - Hidrometalurgi
            $existBankHidro = $this->db->table('learning_question_banks')->where('subject_id', $mkHidro->id)->where('type', 'UTS')->get()->getRow();
            if (!$existBankHidro) {
                $bankData = [
                    'subject_id'  => $mkHidro->id, 
                    'title'       => 'Bank Soal UTS - Hidrometalurgi I', 
                    'description' => 'Evaluasi penguasaan teori Leaching (Pilihan Ganda).',
                    'type'        => 'UTS', 
                    'created_by'  => $idCreator, 
                    'is_active'   => 1, 
                    'created_at'  => date('Y-m-d H:i:s')
                ];
                $this->db->table('learning_question_banks')->insert($bankData);
                $bankId = $this->db->insertID();

                $questions = [
                    [
                        'bank_id'        => $bankId, 
                        'question_type'  => 'PG',
                        'question_text'  => 'Tujuan utama dari proses Kominusi sebelum proses Leaching adalah...', 
                        'option_a'       => 'Mengubah sifat kimia', 
                        'option_b'       => 'Memperbesar ukuran butir', 
                        'option_c'       => 'Meningkatkan luas permukaan kontak (Liberasi)', 
                        'option_d'       => 'Menurunkan suhu reaktor', 
                        'option_e'       => 'Menghilangkan kandungan air', 
                        'correct_answer' => 'C', 
                        'difficulty'     => 'Easy'
                    ],
                    [
                        'bank_id'        => $bankId, 
                        'question_type'  => 'PG',
                        'question_text'  => 'Pelarut (Lixiviant) yang paling umum digunakan dalam industri ekstraksi Emas (Au) adalah...', 
                        'option_a'       => 'Asam Sulfat (H2SO4)', 
                        'option_b'       => 'Natrium Sianida (NaCN)', 
                        'option_c'       => 'Asam Klorida (HCl)', 
                        'option_d'       => 'Amonia (NH3)', 
                        'option_e'       => 'Natrium Hidroksida (NaOH)', 
                        'correct_answer' => 'B', 
                        'difficulty'     => 'Easy'
                    ]
                ];
                foreach($questions as &$q) { $q['created_at'] = date('Y-m-d H:i:s'); }
                $this->db->table('learning_questions')->insertBatch($questions);
            }

            // Bank Soal TUGAS (Esai)
            $existBankTugas = $this->db->table('learning_question_banks')->where('subject_id', $mkHidro->id)->where('type', 'Tugas')->get()->getRow();
            if (!$existBankTugas) {
                $bankTugasData = [
                    'subject_id'  => $mkHidro->id, 
                    'title'       => 'Tugas 1 - Pengantar Hidrometalurgi', 
                    'description' => 'Tugas essai untuk mengukur pemahaman konsep dasar (Auto-generated dari RPS).',
                    'type'        => 'Tugas', 
                    'created_by'  => $idCreator, 
                    'is_active'   => 1, 
                    'created_at'  => date('Y-m-d H:i:s')
                ];
                $this->db->table('learning_question_banks')->insert($bankTugasData);
                $bankTugasId = $this->db->insertID();

                $essayQuestion = [
                    'bank_id'        => $bankTugasId, 
                    'question_type'  => 'Essay',
                    'question_text'  => 'Jelaskan perbedaan utama antara proses pirometalurgi dan hidrometalurgi secara komprehensif!', 
                    'essay_answer'   => 'Pirometalurgi menggunakan suhu tinggi (panas) untuk mengekstrak logam, sedangkan hidrometalurgi menggunakan pelarut cair (aqueous solution) pada suhu yang relatif lebih rendah.',
                    'correct_answer' => null, 
                    'difficulty'     => 'Medium',
                    'created_at'     => date('Y-m-d H:i:s')
                ];
                $this->db->table('learning_questions')->insert($essayQuestion);
            }
        }

        // B. RPS & Bank Soal: PLC I (OTO-301)
        $mkPlc = $this->db->table('learning_subjects')->where('code', 'OTO-301-OTO')->get()->getRow();
        if ($mkPlc) {
            $existRpsPlc = $this->db->table('learning_rps')->where('subject_id', $mkPlc->id)->countAllResults();
            if ($existRpsPlc == 0) {
                $rpsData = [
                    'subject_id'        => $mkPlc->id,
                    'semester_applied'  => 'Ganjil 2026/2027',
                    'cpl_prodi'         => $mkPlc->cpl_reference, 
                    'cpmk'              => 'CPMK-1: Mahasiswa mampu merancang diagram Ladder Logic, melakukan wiring I/O.',
                    'course_description'=> 'Arsitektur hardware PLC, konsep wiring sink/source, instruksi bit logic, timer, counter.',
                    'references'        => 'Bolton, W. (2015). Programmable Logic Controllers.',
                    'created_by'        => $idCreator, 
                    'status'            => 'published',
                    'created_at'        => date('Y-m-d H:i:s')
                ];
                $this->db->table('learning_rps')->insert($rpsData);
                $rpsId = $this->db->insertID();

                $details = [];
                $topics = [
                    1 => "Pengantar Relay Logic & Evolusi PLC", 2 => "Arsitektur Hardware PLC",
                    3 => "Konsep Wiring Input/Output", 4 => "Dasar Pemrograman Ladder Logic",
                    5 => "Instruksi Latching & Interlock", 6 => "Instruksi Timer (TON, TOF)",
                    7 => "Instruksi Counter (CTU, CTD)", 8 => "Ujian Tengah Semester (Ujian Praktik)",
                    9 => "Pemrograman Sekuensial", 10 => "Instruksi Perbandingan",
                    11 => "Praktikum: Simulasi Motor Conveyor", 12 => "Praktikum: Sistem Sortir",
                    13 => "Integrasi PLC dengan Safety Relay", 14 => "Troubleshooting Hardware",
                    15 => "Persiapan Proyek Akhir PLC", 16 => "Ujian Akhir Semester"
                ];

                for ($i = 1; $i <= 16; $i++) {
                    $details[] = [
                        'rps_id'             => $rpsId,
                        'week_number'        => $i,
                        'ability_final'      => ($i==8||$i==16) ? "Evaluasi Keterampilan" : "Mampu mempraktikkan " . $topics[$i],
                        'learning_materials' => ($i==8||$i==16) ? "Jobsheet Ujian" : "Modul Praktikum: " . $topics[$i],
                        'methods'            => ($i==8 || $i==16) ? "Ujian Praktik" : "Demonstrasi & Latihan",
                        'time_allocation'    => "4 x 50 Menit",
                        'experience'         => "Wiring panel dan coding software",
                        'assessment_criteria'=> "Fungsi program berjalan sesuai deskripsi masalah",
                        'bobot'              => ($i==8 || $i==16) ? 25 : 3.57,
                    ];
                }
                $this->db->table('learning_rps_details')->insertBatch($details);
            }

            // Bank Soal PLC
            $existBankPlc = $this->db->table('learning_question_banks')->where('subject_id', $mkPlc->id)->get()->getRow();
            if (!$existBankPlc) {
                $bankData = [
                    'subject_id'  => $mkPlc->id, 
                    'title'       => 'Bank Soal Kuis Latihan - Pemrograman PLC Dasar', 
                    'description' => 'Evaluasi logika digital dan Ladder Diagram.',
                    'type'        => 'Kuis', 
                    'created_by'  => $idCreator, 
                    'is_active'   => 1, 
                    'created_at'  => date('Y-m-d H:i:s')
                ];
                $this->db->table('learning_question_banks')->insert($bankData);
                $bankId = $this->db->insertID();

                $questions = [
                    [
                        'bank_id'        => $bankId, 
                        'question_type'  => 'PG',
                        'question_text'  => 'Pada diagram Ladder, kontak yang akan mengalirkan arus jika saklar ditekan (ON) disebut...', 
                        'option_a'       => 'Normally Closed (NC)', 
                        'option_b'       => 'Normally Open (NO)', 
                        'option_c'       => 'Coil', 
                        'option_d'       => 'Positive Edge', 
                        'option_e'       => 'Timer', 
                        'correct_answer' => 'B', 
                        'difficulty'     => 'Easy'
                    ],
                    [
                        'bank_id'        => $bankId, 
                        'question_type'  => 'PG',
                        'question_text'  => 'Instruksi Timer yang mulai menghitung waktu ketika kondisi inputnya berubah dari ON menjadi OFF adalah...', 
                        'option_a'       => 'Timer On Delay (TON)', 
                        'option_b'       => 'Timer Off Delay (TOF)', 
                        'option_c'       => 'Retentive Timer (RTO)', 
                        'option_d'       => 'Pulse Timer (TP)', 
                        'option_e'       => 'Counter Up (CTU)', 
                        'correct_answer' => 'B', 
                        'difficulty'     => 'Medium'
                    ]
                ];
                foreach($questions as &$q) { $q['created_at'] = date('Y-m-d H:i:s'); }
                $this->db->table('learning_questions')->insertBatch($questions);
            }
        }
    }
}