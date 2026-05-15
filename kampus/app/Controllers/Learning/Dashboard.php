<?php 

namespace App\Controllers\Learning;

use App\Controllers\BaseController;
use App\Models\Learning\SubjectModel;
use App\Models\Learning\CurriculumModel;
use App\Models\Learning\MaterialModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $subjectModel = new SubjectModel();
        $currModel = new CurriculumModel();
        $matModel = new MaterialModel();
        $db = \Config\Database::connect();

        // 1. Data KPI Statistik
        $activeCurriculum = $currModel->where('is_active', 1)->first();
        
        // Total SKS dari Kurikulum Aktif (jika ada)
        $totalSks = 0;
        if ($activeCurriculum) {
            $querySks = $db->table('learning_subjects')
                           ->selectSum('credits')
                           ->where('curriculum_id', $activeCurriculum['id'])
                           ->get()->getRow();
            $totalSks = $querySks->credits ?? 0;
        }

        $stats = [
            'total_subjects'  => $subjectModel->countAllResults(),
            'total_materials' => $matModel->countAllResults(),
            'total_sks'       => $totalSks,
            'curr_name'       => $activeCurriculum['name'] ?? 'Tidak ada aktif',
            'curr_year'       => $activeCurriculum['year'] ?? date('Y')
        ];

        // 2. Data Grafik Kategori Mata Kuliah (Doughnut Chart)
        $queryCat = $db->table('learning_subjects')
                       ->select('category, COUNT(id) as total')
                       ->groupBy('category')
                       ->get()->getResultArray();
        
        // 3. Data Grafik Sebaran Mata Kuliah per Semester (Bar Chart)
        $querySem = $db->table('learning_subjects')
                       ->select('semester, COUNT(id) as total_mk')
                       ->groupBy('semester')
                       ->orderBy('semester', 'ASC')
                       ->get()->getResultArray();

        $data = [
            'title' => 'Dashboard Akademik',
            'stats' => $stats,
            'charts' => [
                'category_labels' => json_encode(array_column($queryCat, 'category')),
                'category_data'   => json_encode(array_column($queryCat, 'total')),
                'semester_labels' => json_encode(array_map(function($x){ return 'Smt '.$x['semester']; }, $querySem)),
                'semester_data'   => json_encode(array_column($querySem, 'total_mk')),
            ]
        ];

        return view('learning/dashboard', $data);
    }
}