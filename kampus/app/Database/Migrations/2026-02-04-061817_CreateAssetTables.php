<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAssetTables extends Migration
{
    public function up()
    {
        // 1. Tabel Tanah (Lahan)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150], // Kampus A, Lahan Parkir B
            'location'       => ['type' => 'TEXT'],
            'surface_area'   => ['type' => 'DECIMAL', 'constraint' => '10,2'], // Luas m2
            'ownership_status'=> ['type' => 'ENUM', 'constraint' => ['Milik Sendiri', 'Sewa', 'Pinjam Pakai', 'Kerjasama'], 'default' => 'Milik Sendiri'],
            'certificate_no' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true], // No Sertifikat/AJB
            'acquisition_date'=> ['type' => 'DATE', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('asset_lands');

        // 2. Tabel Gedung (Bangunan)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'land_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 20], // GD-A
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'floor_count'    => ['type' => 'INT', 'constraint' => 2, 'default' => 1],
            'building_area'  => ['type' => 'DECIMAL', 'constraint' => '10,2'], // Luas Bangunan m2
            'ownership_status'=> ['type' => 'ENUM', 'constraint' => ['Milik Sendiri', 'Sewa', 'Pinjam Pakai'], 'default' => 'Milik Sendiri'],
            'condition'      => ['type' => 'ENUM', 'constraint' => ['Baik', 'Rusak Ringan', 'Rusak Berat'], 'default' => 'Baik'],
            'construction_year' => ['type' => 'YEAR', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('land_id', 'asset_lands', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('asset_buildings');

        // 3. Tabel Ruangan
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'building_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 20], // R-101
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'floor_number'   => ['type' => 'INT', 'constraint' => 2, 'default' => 1],
            'capacity'       => ['type' => 'INT', 'constraint' => 4],
            'type'           => ['type' => 'ENUM', 'constraint' => ['Kelas', 'Laboratorium', 'Kantor', 'Perpustakaan', 'Aula', 'Gudang', 'Lainnya'], 'default' => 'Kelas'],
            'facilities'     => ['type' => 'TEXT', 'null' => true], // AC, Proyektor (Simple text)
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('building_id', 'asset_buildings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('asset_rooms');

        // 4. Tabel Inventaris (Barang)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'room_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Bisa null jika belum ditempatkan
            'code'           => ['type' => 'VARCHAR', 'constraint' => 50], // Kode Barang / Barcode
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'category'       => ['type' => 'VARCHAR', 'constraint' => 100], // Elektronik, Mebel, Kendaraan
            'brand'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'purchase_date'  => ['type' => 'DATE', 'null' => true],
            'price'          => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'condition'      => ['type' => 'ENUM', 'constraint' => ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'], 'default' => 'Baik'],
            'photo'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('room_id', 'asset_rooms', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('asset_items');

        // Permission
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('manage_assets', 'Mengelola Sarana dan Prasarana')");
        // Auto assign ke Admin
        $this->db->query("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (1, (SELECT id FROM permissions WHERE name='manage_assets'))");
    }

    public function down()
    {
        $this->forge->dropTable('asset_items');
        $this->forge->dropTable('asset_rooms');
        $this->forge->dropTable('asset_buildings');
        $this->forge->dropTable('asset_lands');
        $this->db->query("DELETE FROM permissions WHERE name = 'manage_assets'");
    }
}