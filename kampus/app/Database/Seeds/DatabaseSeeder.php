<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 0. Global Clean Up (Truncate semua tabel terkait modul)
        // Mematikan pemeriksaan foreign key agar truncate tidak error meski ada relasi
        $this->db->disableForeignKeyChecks();
        
        // --- M. Hapus data Attendance (Modul Absensi - NEW) ---
        if ($this->db->tableExists('hr_daily_attendance')) $this->db->table('hr_daily_attendance')->truncate();
        if ($this->db->tableExists('hr_attendance_logs')) $this->db->table('hr_attendance_logs')->truncate();
        if ($this->db->tableExists('sys_machines')) $this->db->table('sys_machines')->truncate();

        // --- L. Hapus data PMB (Penerimaan Mahasiswa Baru) ---
        if ($this->db->tableExists('pmb_commission_configs')) $this->db->table('pmb_commission_configs')->truncate(); 
        if ($this->db->tableExists('pmb_commissions')) $this->db->table('pmb_commissions')->truncate();
        if ($this->db->tableExists('pmb_applicants')) $this->db->table('pmb_applicants')->truncate();
        if ($this->db->tableExists('pmb_marketing_agents')) $this->db->table('pmb_marketing_agents')->truncate();
        if ($this->db->tableExists('pmb_periods')) $this->db->table('pmb_periods')->truncate();

        // --- K. Hapus data Payroll (Modul Penggajian) ---
        if ($this->db->tableExists('fin_payroll_items')) $this->db->table('fin_payroll_items')->truncate();
        if ($this->db->tableExists('fin_payrolls')) $this->db->table('fin_payrolls')->truncate();

        // --- J. Hapus data Finance (Modul Keuangan) ---
        if ($this->db->tableExists('fin_transactions')) $this->db->table('fin_transactions')->truncate();
        if ($this->db->tableExists('fin_bills')) $this->db->table('fin_bills')->truncate();
        if ($this->db->tableExists('fin_payment_types')) $this->db->table('fin_payment_types')->truncate();

        // --- A. Hapus data Akademik ---
        if ($this->db->tableExists('acad_gradings')) $this->db->table('acad_gradings')->truncate();
        if ($this->db->tableExists('acad_graduations')) $this->db->table('acad_graduations')->truncate();
        if ($this->db->tableExists('acad_project_logs')) $this->db->table('acad_project_logs')->truncate();
        if ($this->db->tableExists('acad_final_projects')) $this->db->table('acad_final_projects')->truncate();
        if ($this->db->tableExists('acad_attendance')) $this->db->table('acad_attendance')->truncate();
        if ($this->db->tableExists('acad_krs')) $this->db->table('acad_krs')->truncate();
        if ($this->db->tableExists('acad_schedules')) $this->db->table('acad_schedules')->truncate();
        if ($this->db->tableExists('acad_advisor_assignments')) $this->db->table('acad_advisor_assignments')->truncate();
        if ($this->db->tableExists('acad_calendars')) $this->db->table('acad_calendars')->truncate();
        if ($this->db->tableExists('acad_years')) $this->db->table('acad_years')->truncate();

        // --- B. Hapus data LMS (E-Learning) ---
        if ($this->db->tableExists('lms_quiz_answers')) $this->db->table('lms_quiz_answers')->truncate();
        if ($this->db->tableExists('lms_quiz_attempts')) $this->db->table('lms_quiz_attempts')->truncate();
        if ($this->db->tableExists('lms_quiz_questions')) $this->db->table('lms_quiz_questions')->truncate();
        if ($this->db->tableExists('lms_quizzes')) $this->db->table('lms_quizzes')->truncate();
        if ($this->db->tableExists('lms_submissions')) $this->db->table('lms_submissions')->truncate();
        if ($this->db->tableExists('lms_assignments')) $this->db->table('lms_assignments')->truncate();
        if ($this->db->tableExists('lms_comments')) $this->db->table('lms_comments')->truncate();
        if ($this->db->tableExists('lms_posts')) $this->db->table('lms_posts')->truncate();

        // --- C. Hapus data Learning (Kurikulum) ---
        if ($this->db->tableExists('learning_questions')) $this->db->table('learning_questions')->truncate();
        if ($this->db->tableExists('learning_question_banks')) $this->db->table('learning_question_banks')->truncate();
        if ($this->db->tableExists('learning_rps_details')) $this->db->table('learning_rps_details')->truncate();
        if ($this->db->tableExists('learning_rps')) $this->db->table('learning_rps')->truncate();
        if ($this->db->tableExists('learning_materials')) $this->db->table('learning_materials')->truncate();
        if ($this->db->tableExists('learning_subjects')) $this->db->table('learning_subjects')->truncate();
        if ($this->db->tableExists('learning_curriculums')) $this->db->table('learning_curriculums')->truncate();

        // --- D. Hapus data Asset ---
        if ($this->db->tableExists('asset_items')) $this->db->table('asset_items')->truncate();
        if ($this->db->tableExists('asset_rooms')) $this->db->table('asset_rooms')->truncate();
        if ($this->db->tableExists('asset_buildings')) $this->db->table('asset_buildings')->truncate();
        if ($this->db->tableExists('asset_lands')) $this->db->table('asset_lands')->truncate();

        // --- E. Hapus data Student & Employee ---
        if ($this->db->tableExists('std_semester_activities')) $this->db->table('std_semester_activities')->truncate();
        if ($this->db->tableExists('std_students')) $this->db->table('std_students')->truncate();
        if ($this->db->tableExists('hr_teaching_assignments')) $this->db->table('hr_teaching_assignments')->truncate();
        if ($this->db->tableExists('hr_employees')) $this->db->table('hr_employees')->truncate();

        // --- F. Hapus data Institution (TERMASUK TABEL JABATAN & UNIT BARU) ---
        if ($this->db->tableExists('org_positions')) $this->db->table('org_positions')->truncate();
        if ($this->db->tableExists('org_units')) $this->db->table('org_units')->truncate();
        if ($this->db->tableExists('org_programs')) $this->db->table('org_programs')->truncate();
        if ($this->db->tableExists('org_departments')) $this->db->table('org_departments')->truncate();
        if ($this->db->tableExists('org_faculties')) $this->db->table('org_faculties')->truncate();
        if ($this->db->tableExists('org_universities')) $this->db->table('org_universities')->truncate();
        if ($this->db->tableExists('org_foundations')) $this->db->table('org_foundations')->truncate();

        // --- G. Hapus data Repository ---
        if ($this->db->tableExists('repo_documents')) $this->db->table('repo_documents')->truncate();
        if ($this->db->tableExists('repo_categories')) $this->db->table('repo_categories')->truncate();
        
        // --- H. Hapus data Auth ---
        if ($this->db->tableExists('users')) $this->db->table('users')->truncate();
        if ($this->db->tableExists('role_permissions')) $this->db->table('role_permissions')->truncate();
        if ($this->db->tableExists('permissions')) $this->db->table('permissions')->truncate();
        if ($this->db->tableExists('roles')) $this->db->table('roles')->truncate();
        
        $this->db->enableForeignKeyChecks();

        // 1. Panggil seeder secara berurutan
        $this->call('AuthSeeder');          // 1. Users & Roles
        $this->call('InstitutionalSeeder'); // 2. Struktur Organisasi
        $this->call('LearningSeeder');      // 3. Kurikulum & Bank Soal
        $this->call('EmployeeSeeder');      // 4. Data Pegawai
        $this->call('StudentSeeder');       // 5. Data Mahasiswa
        $this->call('RepositorySeeder');    // 6. Repository
        $this->call('AssetSeeder');         // 7. Sarpras
        $this->call('AcademicSeeder');      // 8. Akademik (KRS, Jadwal)
        
        // CATATAN: QuizSeeder dinonaktifkan karena LMS menggunakan Auto-Sync dari Bank Soal!
        // $this->call('QuizSeeder');          // 9. LMS (Kuis Dummy) - DISABLED
        
        $this->call('FinanceSeeder');       // 10. Keuangan
        $this->call('PayrollSeeder');       // 11. Penggajian
        $this->call('PMBSeeder');           // 12. PMB (Termasuk Config)
        $this->call('AttendanceSeeder');    // 13. Absensi (NEW)
    }
}