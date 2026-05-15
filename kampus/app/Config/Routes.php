<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------
// 1. PUBLIC PAGES (Halaman Depan & Portal)
// --------------------------------------------------------------------
$routes->get('/', 'Home::index');          // Landing Page Utama
$routes->get('home', 'Home::index');       // Alias Home
$routes->get('portal', 'Home::portal');    // Halaman Depan Portal

// Portal Repository (Katalog & Detail Publik)
// FILTER 'auth' MEMASTIKAN MAHASISWA BISA AKSES
$routes->group('portal', ['filter' => 'auth'], function($routes) {
    $routes->get('repository', 'PortalRepository::index');
    $routes->get('repository/detail/(:num)', 'PortalRepository::detail/$1');
});

// --------------------------------------------------------------------
// 2. AUTHENTICATION
// --------------------------------------------------------------------
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// --------------------------------------------------------------------
// 3. DASHBOARD UTAMA
// --------------------------------------------------------------------
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// --------------------------------------------------------------------
// 4. REPOSITORY MANAGEMENT (Admin/Dosen)
// --------------------------------------------------------------------
$routes->group('repository', ['filter' => 'auth:manage_repo'], function($routes) {
    $routes->get('/', 'Repository::index');
    $routes->get('index', 'Repository::index');
    $routes->get('detail/(:num)', 'Repository::detail/$1');
    $routes->get('new', 'Repository::new');
    $routes->post('create', 'Repository::create');
    $routes->get('edit/(:num)', 'Repository::edit/$1');
    $routes->post('update/(:num)', 'Repository::update/$1');
    $routes->get('delete/(:num)', 'Repository::delete/$1');
});

// --------------------------------------------------------------------
// 5. LEARNING MODULE (LMS & Akademik)
// --------------------------------------------------------------------
$routes->group('learning', ['filter' => 'auth:manage_learning', 'namespace' => 'App\Controllers\Learning'], function($routes) {
    
    // Dashboard Learning
    $routes->get('/', 'Dashboard::index'); 
    $routes->get('dashboard', 'Dashboard::index');

    /// Mata Kuliah
    $routes->get('subjects', 'Subjects::index');
    $routes->get('subjects/new', 'Subjects::new');
    $routes->post('subjects/create', 'Subjects::create');
    
    // --> RUTE BARU UNTUK FITUR CETAK MATA KULIAH <--
    $routes->get('subjects/printList', 'Subjects::printList'); 
    $routes->get('subjects/printRecap', 'Subjects::printRecap');
    
    $routes->get('subjects/edit/(:num)', 'Subjects::edit/$1');
    $routes->post('subjects/update/(:num)', 'Subjects::update/$1');
    $routes->get('subjects/delete/(:num)', 'Subjects::delete/$1');

    // Kurikulum
    $routes->get('curriculum', 'Curriculum::index');
    $routes->get('curriculum/new', 'Curriculum::new');
    $routes->post('curriculum/create', 'Curriculum::create');
    $routes->get('curriculum/edit/(:num)', 'Curriculum::edit/$1');
    $routes->post('curriculum/update/(:num)', 'Curriculum::update/$1');
    $routes->get('curriculum/delete/(:num)', 'Curriculum::delete/$1');

    // Bahan Ajar
    $routes->get('materials', 'Materials::index');
    $routes->get('materials/new', 'Materials::new');
    $routes->post('materials/create', 'Materials::create');
    $routes->get('materials/delete/(:num)', 'Materials::delete/$1');

    // RPS (Rencana Pembelajaran Semester)
    $routes->get('rps', 'Rps::index');
    $routes->get('rps/new', 'Rps::new');
    $routes->post('rps/create', 'Rps::create');
    $routes->get('rps/detail/(:num)', 'Rps::detail/$1');
    $routes->get('rps/edit/(:num)', 'Rps::edit/$1');
    $routes->post('rps/update/(:num)', 'Rps::update/$1');
    $routes->get('rps/delete/(:num)', 'Rps::delete/$1');
    $routes->get('rps/printList', 'Rps::printList');
    $routes->get('rps/printRecap', 'Rps::printRecap');

    // BANK SOAL (MASTER DATA)
    $routes->get('bank_soal', 'BankSoal::index');
    $routes->post('bank_soal/create', 'BankSoal::create');
    $routes->get('bank_soal/manage/(:num)', 'BankSoal::manage/$1');
    $routes->post('bank_soal/saveQuestion/(:num)', 'BankSoal::saveQuestion/$1');
    $routes->get('bank_soal/deleteQuestion/(:num)', 'BankSoal::deleteQuestion/$1');
    $routes->get('bank_soal/delete/(:num)', 'BankSoal::delete/$1');
    $routes->post('bank_soal/distribute/(:num)', 'BankSoal::distribute/$1');
    // -> RUTE CETAK BANK SOAL (DITAMBAHKAN) <-
    $routes->get('bank_soal/printList', 'BankSoal::printList');
    $routes->get('bank_soal/printRecap', 'BankSoal::printRecap');
});

// --------------------------------------------------------------------
// 6. INSTITUTIONAL MODULE (Kelembagaan)
// --------------------------------------------------------------------
$routes->group('institution', ['filter' => 'auth:manage_institution', 'namespace' => 'App\Controllers\Institution'], function($routes) {
    $routes->get('/', 'Organization::index');
    $routes->get('organization', 'Organization::index');
    $routes->get('organization/edit', 'Organization::edit');
    $routes->post('organization/update', 'Organization::update');
    
    $routes->get('program', 'Program::index');
    $routes->get('program/new', 'Program::new');
    $routes->post('program/create', 'Program::create');
    $routes->get('program/edit/(:num)', 'Program::edit/$1');
    $routes->post('program/update/(:num)', 'Program::update/$1');
    $routes->get('program/delete/(:num)', 'Program::delete/$1');

    // JABATAN / POSITIONS (FIX: Rute Baru Tambahan)
    $routes->get('position/new', 'Position::new');
    $routes->post('position/create', 'Position::create');
    $routes->get('position/detail/(:num)', 'Position::detail/$1'); // ROUTE BARU
    $routes->get('position/edit/(:num)', 'Position::edit/$1');
    $routes->post('position/update/(:num)', 'Position::update/$1');
    $routes->get('position/delete/(:num)', 'Position::delete/$1');

    // ... Routes sebelumnya
    
    // UNIT KERJA NON AKADEMIK (Tambahkan ini)
    $routes->get('unit/new', 'Unit::new');
    $routes->post('unit/create', 'Unit::create');
    $routes->get('unit/edit/(:num)', 'Unit::edit/$1');
    $routes->post('unit/update/(:num)', 'Unit::update/$1');
    $routes->get('unit/delete/(:num)', 'Unit::delete/$1');
});

// --------------------------------------------------------------------
// 7. EMPLOYEE MODULE (Kepegawaian)
// --------------------------------------------------------------------
$routes->group('employee', ['filter' => 'auth:manage_employees', 'namespace' => 'App\Controllers\Employee'], function($routes) {
    $routes->get('staff', 'Staff::index');
    $routes->get('staff/new', 'Staff::new');
    $routes->post('staff/create', 'Staff::create');
    $routes->get('staff/edit/(:num)', 'Staff::edit/$1');
    $routes->post('staff/update/(:num)', 'Staff::update/$1');
    $routes->get('staff/detail/(:num)', 'Staff::detail/$1');
    $routes->get('staff/delete/(:num)', 'Staff::delete/$1');
});

// --------------------------------------------------------------------
// 8. STUDENT MODULE (System)
// --------------------------------------------------------------------

// A. MANAJEMEN DATA (CRUD) - Butuh Izin Khusus (Admin/Staff)
$routes->group('student', ['filter' => 'auth:manage_students', 'namespace' => 'App\Controllers\Student'], function($routes) {
    $routes->get('mahasiswa', 'Mahasiswa::index'); // CRUD Data Mahasiswa (Admin)
    $routes->get('mahasiswa/new', 'Mahasiswa::new');
    $routes->post('mahasiswa/create', 'Mahasiswa::create');
    $routes->get('mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
    $routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
    $routes->get('mahasiswa/detail/(:num)', 'Mahasiswa::detail/$1');
    $routes->get('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');
});

// B. PORTAL AKADEMIK (KHS, Transkrip) - Akses Umum Login (Mahasiswa, Dosen, Admin)
$routes->group('student', ['filter' => 'auth', 'namespace' => 'App\Controllers\Student'], function($routes) {
    // Fitur Portal (Self Service & Monitoring)
    $routes->get('khs', 'Mahasiswa::khs'); 
    $routes->get('transcript', 'Transcript::index');
    
    // Project / Skripsi
    $routes->get('project', 'StudentProject::index');
    $routes->get('project/apply', 'StudentProject::new');
    $routes->post('project/create', 'StudentProject::create');
    $routes->get('project/edit/(:num)', 'StudentProject::edit/$1');
    $routes->post('project/update/(:num)', 'StudentProject::update/$1');
    $routes->post('project/log', 'StudentProject::add_log');
});

// --------------------------------------------------------------------
// 9. ASSET MODULE (Sarana Prasarana)
// --------------------------------------------------------------------
$routes->group('asset', ['filter' => 'auth', 'namespace' => 'App\Controllers\Asset'], function($routes) { 
    $routes->get('assets', 'Assets::index');
    
    // Generic New & Edit Form
    $routes->get('assets/new/(:segment)', 'Assets::new/$1');
    $routes->get('assets/edit/(:segment)/(:num)', 'Assets::edit/$1/$2'); 

    // Land
    $routes->post('assets/create_land', 'Assets::create_land');
    $routes->post('assets/update_land/(:num)', 'Assets::update_land/$1'); 
    $routes->get('assets/delete_land/(:num)', 'Assets::delete_land/$1');
    
    // Building
    $routes->post('assets/create_building', 'Assets::create_building');
    $routes->post('assets/update_building/(:num)', 'Assets::update_building/$1'); 
    $routes->get('assets/delete_building/(:num)', 'Assets::delete_building/$1');
    
    // Room
    $routes->post('assets/create_room', 'Assets::create_room');
    $routes->post('assets/update_room/(:num)', 'Assets::update_room/$1'); 
    $routes->get('assets/delete_room/(:num)', 'Assets::delete_room/$1');
    
    // Item
    $routes->post('assets/create_item', 'Assets::create_item');
    $routes->post('assets/update_item/(:num)', 'Assets::update_item/$1'); 
    $routes->get('assets/delete_item/(:num)', 'Assets::delete_item/$1');
});

// --------------------------------------------------------------------
// 10. ACADEMIC MODULE (Siklus Perkuliahan)
// --------------------------------------------------------------------
$routes->group('academic', ['filter' => 'auth', 'namespace' => 'App\Controllers\Academic'], function($routes) {
    // Konfigurasi & Kalender

    $routes->get('config', 'Configuration::index');
    $routes->get('config/new_year', 'Configuration::new_year'); 
    $routes->post('config/create_year', 'Configuration::create_year'); 
    $routes->post('config/set_active/(:num)', 'Configuration::setActive/$1');
    $routes->post('config/setup_elearning/(:num)', 'Configuration::setup_elearning/$1');
    $routes->get('config/calendar', 'Configuration::calendar');
    $routes->post('config/create_event', 'Configuration::create_event');
    $routes->post('config/update_event', 'Configuration::update_event');
    $routes->get('config/delete_event/(:num)', 'Configuration::delete_event/$1');
    
    // Perwalian & KRS
    $routes->get('advising', 'Advising::index');
    $routes->post('advising/assign', 'Advising::assign');
    $routes->get('advising/krs_review/(:num)', 'Advising::krs_review/$1');
    $routes->post('advising/approve_krs', 'Advising::approve_krs');
    
    $routes->get('enrollment', 'Enrollment::index');
    $routes->post('enrollment/krs_save', 'Enrollment::saveKrs');
    $routes->post('enrollment/submit', 'Enrollment::submit');
    $routes->get('enrollment/print', 'Enrollment::printDraft');
    
    // Jadwal
    $routes->get('schedules', 'Schedules::index');
    $routes->get('schedules/new', 'Schedules::new');
    $routes->post('schedules/create', 'Schedules::create');

    // -> PERBAIKAN: PENAMBAHAN RUTE AUTO-GENERATE JADWAL <-
    $routes->post('schedules/autoGenerate', 'Schedules::autoGenerate');

    $routes->get('schedules/edit/(:num)', 'Schedules::edit/$1');
    $routes->post('schedules/update/(:num)', 'Schedules::update/$1');
    $routes->get('schedules/delete/(:num)', 'Schedules::delete/$1');

    // Grading
    $routes->get('grading', 'Grading::index');
    $routes->get('grading/input/(:num)', 'Grading::input/$1');
    $routes->post('grading/save/(:num)', 'Grading::save/$1');
    $routes->post('grading/publish/(:num)', 'Grading::publish/$1');
    $routes->post('grading/updateWeights/(:num)', 'Grading::updateWeights/$1'); 
    $routes->post('grading/syncElearning/(:num)', 'Grading::syncElearning/$1');

    // Akhir Studi
    $routes->get('final-project', 'FinalProject::index');
    $routes->get('final-project/new', 'FinalProject::new');
    $routes->post('final-project/create', 'FinalProject::create');
    $routes->get('final-project/guidance/(:num)', 'FinalProject::guidance/$1');
    $routes->post('final-project/add_log/(:num)', 'FinalProject::add_log/$1');
    $routes->post('final-project/assign_advisor/(:num)', 'FinalProject::assign_advisor/$1');

    // Yudisium & Wisuda
    $routes->get('graduation', 'Graduation::index');
    $routes->post('graduation/process/(:num)', 'Graduation::process/$1');
});

// --------------------------------------------------------------------
// 11. PORTAL DOSEN / LECTURER MODULE (Root Level)
// --------------------------------------------------------------------
$routes->group('lecturer', ['filter' => 'auth', 'namespace' => 'App\Controllers\Academic'], function($routes) {
    $routes->get('bimbingan', 'LecturerProject::index');
    $routes->get('bimbingan/(:num)', 'LecturerProject::detail/$1');
    $routes->post('bimbingan/approve_log/(:num)', 'LecturerProject::approve_log/$1');
    $routes->post('bimbingan/update_status/(:num)', 'LecturerProject::update_status/$1');
    $routes->post('bimbingan/add_log_lecturer/(:num)', 'LecturerProject::add_log_lecturer/$1');
});

// --------------------------------------------------------------------
// 12. GRADUATION MODULE (Shortcut)
// --------------------------------------------------------------------
$routes->group('graduation', ['filter' => 'auth', 'namespace' => 'App\Controllers\Academic'], function($routes) {
    $routes->get('/', 'Graduation::index');
    $routes->post('process/(:num)', 'Graduation::process/$1');
});

// --------------------------------------------------------------------
// 13. E-LEARNING MODULE (LMS Integrasi)
// --------------------------------------------------------------------
$routes->group('elearning', ['filter' => 'auth', 'namespace' => 'App\Controllers\Elearning'], function($routes) {
    $routes->get('/', 'Classroom::index');
    $routes->get('class/(:num)', 'Classroom::view/$1');
    
    // Fitur Stream
    $routes->post('class/postStream/(:num)', 'Classroom::postStream/$1');
    $routes->get('class/deletePost/(:num)', 'Classroom::deletePost/$1');

    // Fitur Classwork
    $routes->post('class/create_assignment/(:num)', 'Classroom::createAssignment/$1');
    $routes->post('class/upload_material/(:num)', 'Classroom::uploadMaterial/$1');
    $routes->post('class/initialize/(:num)', 'Classroom::initializeClass/$1');
    // Tambahkan di dalam group 'elearning'
    $routes->post('class/create_quiz/(:num)', 'Classroom::createQuiz/$1');

    // Detail Tugas
    $routes->get('assignment/(:num)', 'Assignments::view/$1');
    $routes->post('assignment/submit/(:num)', 'Assignments::submit/$1');
    $routes->post('assignment/grade/(:num)', 'Assignments::grade/$1');

    // Fitur Kuis & Ujian
    $routes->post('quiz/create', 'Quiz::create');
    $routes->get('quiz/manage/(:num)', 'Quiz::manage/$1');
    $routes->post('quiz/importFromBank', 'Quiz::importFromBank');
    $routes->post('quiz/saveQuestion/(:num)', 'Quiz::saveQuestion/$1');
    $routes->get('quiz/deleteQuestion/(:num)', 'Quiz::deleteQuestion/$1');

    $routes->get('quiz/start/(:num)', 'Quiz::start/$1');
    $routes->get('quiz/attempt/(:num)', 'Quiz::attempt/$1');
    $routes->post('quiz/submitAnswer', 'Quiz::submitAnswer');
    $routes->post('quiz/finish/(:num)', 'Quiz::finish/$1');
    $routes->get('quiz/result/(:num)', 'Quiz::result/$1');



});

// --------------------------------------------------------------------
// 14. FINANCE MODULE
// --------------------------------------------------------------------
$routes->group('finance', ['filter' => 'auth', 'namespace' => 'App\Controllers\Finance'], function($routes) {
    $routes->get('/', 'Finance::index');
    $routes->post('pay/(:num)', 'Finance::pay/$1');     
    $routes->post('verify/(:num)', 'Finance::verify/$1'); 
    $routes->post('generate', 'Finance::generate');

    // TAMBAHKAN BARIS INI UNTUK MENGATASI 404 KWITANSI
    $routes->get('print/(:num)', 'Finance::print/$1');    
    
    // Payroll Routes
    $routes->get('payroll', 'Payroll::index'); // Admin View
    $routes->get('payroll/me', 'Payroll::lecturer_slip'); // Dosen View
    $routes->post('payroll/generate', 'Payroll::generate');
    $routes->get('payroll/print/(:num)', 'Payroll::print/$1');
    // ... rute finance lainnya ...
    $routes->get('payroll/printList', 'Payroll::printList');
    $routes->get('payroll/printRecap', 'Payroll::printRecap');

});

// --------------------------------------------------------------------
// 15. PMB MODULE (Penerimaan Mahasiswa Baru)
// --------------------------------------------------------------------
$routes->group('pmb', ['namespace' => 'App\Controllers\PMB'], function($routes) {
    // Public Web
    $routes->get('/', 'Web::index');
    $routes->post('register', 'Web::register');
    $routes->get('success/(:any)', 'Web::success/$1');
    $routes->get('check', 'Web::check');
    
    // Public Agent Registration (NEW)
    $routes->get('mitra', 'AgentArea::landing'); 
    $routes->get('agent/register', 'AgentArea::register');
    $routes->post('agent/register', 'AgentArea::process_register');

    // Agent Portal (Protected)
    $routes->group('agent', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'AgentArea::index');
    });

    // Admin Area (Protected by permission)
    $routes->group('admin', ['filter' => 'auth:manage_pmb'], function($routes) {
        $routes->get('/', 'Admin::index');
        $routes->post('update_status/(:num)', 'Admin::update_status/$1');
        
        // Agent Management
        $routes->get('agents', 'Agents::index');
        $routes->get('agents/new', 'Agents::new');
        $routes->post('agents/create', 'Agents::create');
        $routes->get('agents/detail/(:num)', 'Agents::detail/$1');
        $routes->get('agents/edit/(:num)', 'Agents::edit/$1');
        $routes->post('agents/update/(:num)', 'Agents::update/$1');

        // Commission Config
        $routes->get('commission', 'Commission::index');
        $routes->post('commission/update', 'Commission::update');
    });
});

// --------------------------------------------------------------------
// 16. SETTINGS MODULE
// --------------------------------------------------------------------
$routes->group('settings', ['filter' => 'auth:manage_settings', 'namespace' => 'App\Controllers\Settings'], function($routes) {
    // Users
    $routes->get('users', 'Users::index');
    $routes->get('users/new', 'Users::new');
    $routes->post('users/create', 'Users::create');
    $routes->get('users/edit/(:num)', 'Users::edit/$1');
    $routes->post('users/update/(:num)', 'Users::update/$1');
    $routes->get('users/delete/(:num)', 'Users::delete/$1');

    // Roles
    $routes->get('roles', 'Roles::index');
    $routes->get('roles/new', 'Roles::new');
    $routes->post('roles/create', 'Roles::create');
    $routes->get('roles/edit/(:num)', 'Roles::edit/$1');
    $routes->post('roles/update/(:num)', 'Roles::update/$1');
    $routes->get('roles/delete/(:num)', 'Roles::delete/$1');

    // DATA MANAGEMENT (BACKUP & RESTORE) - RUTE BARU
    // Menggunakan filter tambahan 'auth:manage_data' untuk keamanan ekstra
    $routes->group('data', ['filter' => 'auth:manage_data'], function($routes) {
        $routes->get('/', 'Data::index');
        $routes->get('backup', 'Data::backup');
        $routes->post('restore', 'Data::restore');
        $routes->get('export/(:any)', 'Data::export/$1');
        $routes->post('import/(:any)', 'Data::import/$1');
    });
});
// --------------------------------------------------------------------
// 17. HR / ATTENDANCE MODULE (NEW)
// --------------------------------------------------------------------
// Admin View
$routes->group('hr', ['filter' => 'auth:manage_attendance'], function($routes) {
    $routes->get('attendance', 'HR\Attendance::index');
    $routes->post('attendance/manual_entry', 'HR\Attendance::manual_entry');
    $routes->get('attendance/recap', 'HR\Attendance::recap'); // RUTE BARU
});

// API Mesin (Public/Token Protected inside controller)
$routes->post('api/attendance/push', 'API\AttendanceApi::push');