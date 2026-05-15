<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run()
    {
        // 1. Tanah
        $this->db->table('asset_lands')->insert([
            'name' => 'Kampus Utama (Pusat)',
            'location' => 'Jl. Budhi No 21, Jakarta Timur',
            'surface_area' => 5000.00,
            'ownership_status' => 'Milik Sendiri',
            'certificate_no' => 'SHM-12345-2000',
            'acquisition_date' => '2000-01-01',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $landId = $this->db->insertID();

        // 2. Gedung
        $buildings = [
            [
                'land_id' => $landId, 'code' => 'G-A', 'name' => 'Gedung Rektorat & Akademik',
                'floor_count' => 4, 'building_area' => 2000.00, 'ownership_status' => 'Milik Sendiri',
                'condition' => 'Baik', 'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'land_id' => $landId, 'code' => 'G-B', 'name' => 'Gedung Perkuliahan',
                'floor_count' => 3, 'building_area' => 1500.00, 'ownership_status' => 'Milik Sendiri',
                'condition' => 'Baik', 'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('asset_buildings')->insertBatch($buildings);
        // Ambil ID Gedung B (Perkuliahan)
        $gdKuliah = $this->db->table('asset_buildings')->where('code', 'G-B')->get()->getRow();

        // 3. Ruangan
        if ($gdKuliah) {
            $rooms = [
                ['building_id' => $gdKuliah->id, 'code' => 'R-201', 'name' => 'Kelas Teori 1', 'floor_number' => 2, 'capacity' => 40, 'type' => 'Kelas'],
                ['building_id' => $gdKuliah->id, 'code' => 'LAB-KOM', 'name' => 'Lab Komputer', 'floor_number' => 3, 'capacity' => 30, 'type' => 'Laboratorium'],
            ];
            $this->db->table('asset_rooms')->insertBatch($rooms);
            
            // Ambil ID Lab
            $lab = $this->db->table('asset_rooms')->where('code', 'LAB-KOM')->get()->getRow();

            // 4. Inventaris
            if ($lab) {
                $items = [
                    ['room_id' => $lab->id, 'code' => 'PC-001', 'name' => 'PC Desktop Core i5', 'category' => 'Elektronik', 'brand' => 'Dell', 'condition' => 'Baik', 'price' => 8000000],
                    ['room_id' => $lab->id, 'code' => 'PC-002', 'name' => 'PC Desktop Core i5', 'category' => 'Elektronik', 'brand' => 'Dell', 'condition' => 'Baik', 'price' => 8000000],
                    ['room_id' => $lab->id, 'code' => 'INF-01', 'name' => 'Infocus Projector', 'category' => 'Elektronik', 'brand' => 'Epson', 'condition' => 'Rusak Ringan', 'price' => 5000000],
                ];
                $this->db->table('asset_items')->insertBatch($items);
            }
        }
    }
}
