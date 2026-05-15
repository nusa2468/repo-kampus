<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RepositorySeeder extends Seeder
{
    public function run()
    {
        // Reset Data Repository
        $this->db->disableForeignKeyChecks();
        $this->db->table('repo_documents')->truncate();
        $this->db->table('repo_categories')->truncate();
        $this->db->enableForeignKeyChecks();

        // Kategori Standar Nasional Repositori
        $categories = [
            // A. TUGAS AKHIR MAHASISWA
            ['name' => 'Skripsi', 'slug' => 'skripsi', 'description' => 'Karya ilmiah akhir mahasiswa jenjang Sarjana (S1).'],
            ['name' => 'Tesis', 'slug' => 'tesis', 'description' => 'Karya ilmiah akhir mahasiswa jenjang Magister (S2).'],
            ['name' => 'Disertasi', 'slug' => 'disertasi', 'description' => 'Karya ilmiah akhir mahasiswa jenjang Doktoral (S3).'],
            ['name' => 'Tugas Akhir (Diploma)', 'slug' => 'tugas-akhir', 'description' => 'Karya akhir mahasiswa jenjang Diploma (D3/D4).'],
            ['name' => 'Laporan Magang / PKL', 'slug' => 'laporan-magang', 'description' => 'Laporan hasil kegiatan Praktek Kerja Lapangan atau Magang.'],
            ['name' => 'Laporan KKN', 'slug' => 'laporan-kkn', 'description' => 'Laporan kegiatan Kuliah Kerja Nyata.'],

            // B. PUBLIKASI ILMIAH & BUKU
            ['name' => 'Artikel Jurnal', 'slug' => 'artikel-jurnal', 'description' => 'Artikel penelitian yang dipublikasikan dalam jurnal ilmiah nasional/internasional.'],
            ['name' => 'Prosiding Seminar', 'slug' => 'prosiding-seminar', 'description' => 'Makalah yang dipresentasikan dan dimuat dalam buku prosiding konferensi.'],
            ['name' => 'Buku Ajar (Textbook)', 'slug' => 'buku-ajar', 'description' => 'Buku pegangan kuliah yang ditulis oleh dosen/pakar (ber-ISBN).'],
            ['name' => 'Monograf', 'slug' => 'monograf', 'description' => 'Karya tulis ilmiah dalam bentuk buku yang membahas satu topik secara spesifik.'],
            ['name' => 'Bagian Buku (Book Chapter)', 'slug' => 'book-chapter', 'description' => 'Tulisan ilmiah yang menjadi salah satu bab dalam sebuah buku bunga rampai.'],

            // C. PENELITIAN & PENGABDIAN
            ['name' => 'Laporan Penelitian', 'slug' => 'laporan-penelitian', 'description' => 'Laporan akhir hasil hibah penelitian dosen atau peneliti.'],
            ['name' => 'Laporan Pengabdian Masyarakat', 'slug' => 'pengabdian-masyarakat', 'description' => 'Laporan kegiatan pengabdian kepada masyarakat (PkM).'],
            ['name' => 'Naskah Akademik / Policy Brief', 'slug' => 'naskah-akademik', 'description' => 'Dokumen kajian akademis untuk dasar kebijakan.'],

            // D. PERANGKAT PEMBELAJARAN
            ['name' => 'Silabus / RPS', 'slug' => 'silabus-rps', 'description' => 'Rencana Pembelajaran Semester (RPS) atau Silabus mata kuliah.'],
            ['name' => 'RPP / SAP', 'slug' => 'rpp-sap', 'description' => 'Rencana Pelaksanaan Pembelajaran atau Satuan Acara Perkuliahan.'],
            ['name' => 'Modul / Bahan Ajar', 'slug' => 'bahan-ajar', 'description' => 'Diktat, handout, slide presentasi, atau modul ajar non-buku.'],

            // E. PENJAMINAN MUTU (SPMI)
            ['name' => 'Kebijakan Mutu (Policy)', 'slug' => 'kebijakan-mutu', 'description' => 'Dokumen induk kebijakan SPMI perguruan tinggi.'],
            ['name' => 'Manual Mutu (Manual)', 'slug' => 'manual-mutu', 'description' => 'Pedoman pelaksanaan sistem penjaminan mutu.'],
            ['name' => 'Standar Mutu (Standard)', 'slug' => 'standar-mutu', 'description' => 'Dokumen standar turunan (Pendidikan, Penelitian, PkM, dll).'],
            ['name' => 'Formulir Mutu / SOP', 'slug' => 'formulir-sop', 'description' => 'Formulir isian dan Standar Operasional Prosedur mutu.'],
            ['name' => 'Laporan Audit (AMI)', 'slug' => 'laporan-ami', 'description' => 'Laporan hasil Audit Mutu Internal (AMI).'],
            ['name' => 'Dokumen Akreditasi', 'slug' => 'dokumen-akreditasi', 'description' => 'Instrumen dan dokumen pendukung akreditasi prodi/institusi.'],

            // F. PRODUK HUKUM & PERATURAN
            ['name' => 'Statuta Perguruan Tinggi', 'slug' => 'statuta', 'description' => 'Dokumen dasar penyelenggaraan perguruan tinggi (Konstitusi Kampus).'],
            ['name' => 'Peraturan Pimpinan PT', 'slug' => 'peraturan-pimpinan', 'description' => 'Peraturan Rektor/Ketua/Direktur yang bersifat mengatur umum.'],
            ['name' => 'Surat Keputusan (SK)', 'slug' => 'surat-keputusan', 'description' => 'SK penetapan pejabat, kegiatan, atau kebijakan insidental.'],
            ['name' => 'Kode Etik Kampus', 'slug' => 'kode-etik', 'description' => 'Dokumen etika dosen, mahasiswa, dan tenaga kependidikan.'],

            // G. KEKAYAAN INTELEKTUAL & LAINNYA
            ['name' => 'Hak Kekayaan Intelektual (HKI)', 'slug' => 'hki', 'description' => 'Sertifikat Hak Cipta, Desain Industri, atau Merek.'],
            ['name' => 'Paten', 'slug' => 'paten', 'description' => 'Dokumen paten teknologi atau invensi yang terdaftar.'],
            ['name' => 'Pidato Pengukuhan', 'slug' => 'pidato-pengukuhan', 'description' => 'Naskah orasi ilmiah Guru Besar atau Dies Natalis.'],
            ['name' => 'Multimedia & Alat Peraga', 'slug' => 'multimedia', 'description' => 'Video pembelajaran, podcast, atau dokumentasi visual.'],
        ];
        
        $this->db->table('repo_categories')->insertBatch($categories);

        // Ambil User Admin untuk dummy uploader
        $admin = $this->db->table('users')->where('username', 'admin_stie')->get()->getRow();
        $uploaderId = $admin ? $admin->id : 1;

        // Contoh Dokumen
        $data = [
            [
                'title'         => 'Analisis Pemasaran Digital Vision 2035',
                'category_id'   => 1, // Skripsi
                'author'        => 'Mahasiswa Teladan',
                'abstract'      => 'Studi tentang efektivitas pemasaran digital dalam meningkatkan brand awareness di era Society 5.0.',
                'year'          => 2026,
                'file_path'     => null, // Simulasi file belum ada
                'document_link' => 'https://example.com/doc1',
                'keywords'      => 'Digital Marketing, Branding, Vision 2035',
                'is_public'     => 1,
                'uploaded_by'   => $uploaderId,
                'status'        => 'active',
                'published_at'  => date('Y-m-d H:i:s'),
                'created_at'    => date('Y-m-d H:i:s')
            ],
            [
                'title'         => 'Panduan Akademik Mahasiswa Baru 2026',
                'category_id'   => 19, // Peraturan Pimpinan (asumsi ID urut)
                'author'        => 'BAAK STIE-TN',
                'abstract'      => 'Buku panduan lengkap mengenai sistem akademik, tata tertib, dan layanan kemahasiswaan.',
                'year'          => 2026,
                'file_path'     => null,
                'document_link' => null,
                'keywords'      => 'Panduan, Akademik, Maba',
                'is_public'     => 1,
                'uploaded_by'   => $uploaderId,
                'status'        => 'active',
                'published_at'  => date('Y-m-d H:i:s'),
                'created_at'    => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('repo_documents')->insertBatch($data);
    }
}