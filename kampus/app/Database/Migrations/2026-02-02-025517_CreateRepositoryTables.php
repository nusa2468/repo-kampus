<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRepositoryTables extends Migration
{
    public function up()
    {
        // 1. Kategori
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('repo_categories');

        // 2. Dokumen
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'category_id'   => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'author'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'abstract'      => ['type' => 'TEXT'],
            'year'          => ['type' => 'YEAR'],
            'file_path'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'document_link' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'keywords'      => ['type' => 'VARCHAR', 'constraint' => 255],
            
            // KOLOM BARU & TAMBAHAN PENTING
            'is_public'     => ['type' => 'BOOLEAN', 'default' => 1], // 1 = Bisa diakses mahasiswa/publik
            'cover_image'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true], // Untuk tampilan grid
            'uploaded_by'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Relasi ke uploader

            'status'        => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
            ],
            'published_at'  => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('category_id', 'repo_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('repo_documents');
    }

    public function down()
    {
        $this->forge->dropTable('repo_documents');
        $this->forge->dropTable('repo_categories');
    }
}