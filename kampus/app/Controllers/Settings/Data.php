<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;

class Data extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'filesystem', 'text', 'file']);
    }

    public function index()
    {
        return view('settings/data/index', [
            'title' => 'Manajemen Data & Backup'
        ]);
    }

    // =========================================================================
    // 1. BACKUP & RESTORE DATABASE (SQL)
    // =========================================================================

    public function backup()
    {
        $filename = 'backup_stietn_' . date('Y-m-d_H-i-s') . '.sql';
        
        // Menggunakan Utility Database CI4 (Jika support) atau Custom Dump
        // Custom Dump lebih aman di shared hosting tanpa exec()
        
        $tables = $this->db->listTables();
        $sql = "-- BACKUP DATABASE STIE TUNAS NUSANTARA\n";
        $sql .= "-- Date: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            // Structure
            $createTable = $this->db->query("SHOW CREATE TABLE `$table`")->getRowArray();
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $createTable['Create Table'] . ";\n\n";

            // Data
            $rows = $this->db->table($table)->get()->getResultArray();
            foreach ($rows as $row) {
                $values = array_map(function ($value) {
                    if ($value === null) return "NULL";
                    return "'" . $this->db->escapeString($value) . "'";
                }, $row);
                $sql .= "INSERT INTO `$table` VALUES (" . implode(", ", $values) . ");\n";
            }
            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return $this->response->download($filename, $sql);
    }

    public function restore()
    {
        $file = $this->request->getFile('backup_file');
        
        if ($file && $file->isValid() && $file->getExtension() === 'sql') {
            $sql = file_get_contents($file->getTempName());
            
            // Pecah statement berdasarkan ;
            $lines = explode(';', $sql);
            $count = 0;

            $this->db->transStart();
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line) && strpos($line, '--') === false) {
                    try {
                        $this->db->query($line);
                        $count++;
                    } catch (\Exception $e) {
                        // Continue on error for robustness during restore
                    }
                }
            }
            $this->db->transComplete();

            if ($this->db->transStatus() === FALSE) {
                return redirect()->back()->with('error', 'Terjadi kesalahan saat restore database.');
            }

            return redirect()->back()->with('success', "Database berhasil direstore ($count query dieksekusi).");
        }

        return redirect()->back()->with('error', 'File tidak valid. Harap upload file .sql');
    }

    // =========================================================================
    // 2. EXPORT & IMPORT DATA (CSV)
    // =========================================================================

    public function export($type)
    {
        $tableMap = [
            'employee' => 'hr_employees',
            'student'  => 'std_students',
            'subject'  => 'learning_subjects'
        ];

        if (!isset($tableMap[$type])) return redirect()->back();

        $table = $tableMap[$type];
        $data = $this->db->table($table)->get()->getResultArray();
        
        $filename = $type . '_data_' . date('Ymd') . '.csv';
        
        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$filename"); 
        header("Content-Type: application/csv; ");

        $file = fopen('php://output', 'w');
        
        // Header
        if (!empty($data)) {
            fputcsv($file, array_keys($data[0]));
        }

        // Body
        foreach ($data as $row) {
            fputcsv($file, $row);
        }

        fclose($file);
        exit;
    }

    public function import($type)
    {
        $tableMap = [
            'employee' => 'hr_employees',
            'student'  => 'std_students',
            'subject'  => 'learning_subjects'
        ];

        if (!isset($tableMap[$type])) return redirect()->back()->with('error', 'Tipe data tidak valid.');

        $file = $this->request->getFile('import_file');
        
        if ($file && $file->isValid() && $file->getExtension() === 'csv') {
            $csvFile = fopen($file->getTempName(), 'r');
            
            // Baca Header
            $headers = fgetcsv($csvFile);
            $count = 0;
            $table = $tableMap[$type];

            $this->db->transStart();
            // Matikan FK check sementara
            $this->db->query("SET FOREIGN_KEY_CHECKS=0");

            while (($row = fgetcsv($csvFile)) !== FALSE) {
                // Map data berdasarkan header
                $insertData = [];
                foreach ($headers as $index => $key) {
                    if (isset($row[$index])) {
                        $val = $row[$index];
                        // Handle NULL strings
                        $insertData[$key] = ($val === 'NULL' || $val === '') ? null : $val;
                    }
                }

                // Upsert (Insert or Update if ID exists)
                // Hapus ID jika kosong agar auto increment
                if (empty($insertData['id'])) unset($insertData['id']);

                if (isset($insertData['id'])) {
                     // Cek exist
                     $exists = $this->db->table($table)->where('id', $insertData['id'])->countAllResults();
                     if ($exists) {
                         $this->db->table($table)->where('id', $insertData['id'])->update($insertData);
                     } else {
                         $this->db->table($table)->insert($insertData);
                     }
                } else {
                    $this->db->table($table)->insert($insertData);
                }
                $count++;
            }
            
            $this->db->query("SET FOREIGN_KEY_CHECKS=1");
            $this->db->transComplete();
            fclose($csvFile);

            return redirect()->back()->with('success', "Berhasil import $count data $type.");
        }

        return redirect()->back()->with('error', 'File harus format .csv');
    }
}