<?php 

namespace App\Models\Learning;

use CodeIgniter\Model;

class MaterialModel extends Model 
{
    protected $table            = 'learning_materials';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'subject_id', 'type', 'title', 'file_path', 'link_url', 'uploaded_by',
        'meeting_sequence', 'learning_method', 
        'validation_status', 'verified_by', 'approved_by'
    ];
    
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';

    /**
     * Mengambil semua materi (Manual + RPS) dengan Filter & Sort
     */
    public function getMaterialsFiltered($keyword = null, $subjectId = null, $type = null, $sort = 'newest') 
    {
        $db = \Config\Database::connect();

        // 1. Query A: Upload Manual dari Menu Materi
        $builder1 = $db->table('learning_materials m')
            ->select('m.id, m.subject_id, m.type, m.title, m.meeting_sequence, m.file_path, m.link_url, m.validation_status, m.created_at, "manual" as source, s.name as matkul, s.code as kode_mk, u.fullname as uploader')
            ->join('learning_subjects s', 's.id = m.subject_id')
            ->join('users u', 'u.id = m.uploaded_by', 'left')
            ->where('m.deleted_at', null);

        // 2. Query B: Otomatis ditarik dari Form RPS (Hanya yang Status Published)
        $builder2 = $db->table('learning_rps_details d')
            ->select('d.id, r.subject_id, "material" as type, 
                      CONCAT("Materi RPS: Pertemuan ", d.week_number) as title, 
                      d.week_number as meeting_sequence, 
                      d.attachment_file as file_path, 
                      d.attachment_link as link_url, 
                      "approved" as validation_status, 
                      r.updated_at as created_at, 
                      "auto_rps" as source, 
                      s.name as matkul, 
                      s.code as kode_mk, 
                      u.fullname as uploader')
            ->join('learning_rps r', 'r.id = d.rps_id')
            ->join('learning_subjects s', 's.id = r.subject_id')
            ->join('users u', 'u.id = r.created_by', 'left')
            ->where('r.status', 'published')
            // PERBAIKAN: Validasi NULL & String kosong yang tepat untuk database MySQL
            ->where('( (d.attachment_file IS NOT NULL AND d.attachment_file != "") OR (d.attachment_link IS NOT NULL AND d.attachment_link != "") )');

        // Compile SQL menjadi Raw String
        $sql1 = $builder1->getCompiledSelect();
        $sql2 = $builder2->getCompiledSelect();

        // 3. Main Query Wrapper (Menggabungkan A & B)
        $mainSql = "SELECT * FROM (($sql1) UNION ($sql2)) AS combined_materials WHERE 1=1 ";
        $bindings = [];

        // Apply Filters
        if (!empty($keyword)) {
            $mainSql .= " AND (title LIKE ? OR matkul LIKE ? OR kode_mk LIKE ?) ";
            $bindings[] = "%$keyword%";
            $bindings[] = "%$keyword%";
            $bindings[] = "%$keyword%";
        }
        if (!empty($subjectId)) {
            $mainSql .= " AND subject_id = ? ";
            $bindings[] = $subjectId;
        }
        if (!empty($type)) {
            $mainSql .= " AND type = ? ";
            $bindings[] = $type;
        }

        // Apply Sort
        if ($sort == 'oldest') {
            $mainSql .= " ORDER BY created_at ASC";
        } elseif ($sort == 'title_asc') {
            $mainSql .= " ORDER BY title ASC";
        } elseif ($sort == 'meeting') {
            $mainSql .= " ORDER BY meeting_sequence ASC";
        } else {
            $mainSql .= " ORDER BY created_at DESC";
        }

        $query = $db->query($mainSql, $bindings);
        return $query->getResultArray();
    }
}