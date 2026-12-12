<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::index');
$routes->post('login/process', 'AuthController::process');
$routes->get('logout', 'AuthController::logout');

// Dashboard utama (dilindungi filter auth)
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

// Route Khusus Mahasiswa (STACK)
$routes->group('mahasiswa', ['filter' => 'auth:Mahasiswa'], function ($routes) {
    $routes->get('courses', 'MahasiswaController::courses');
    $routes->post('courses/join', 'MahasiswaController::joinCourse');
    $routes->get('courses/(:num)', 'MahasiswaController::courseDetail/$1');
    $routes->get('courses/detail/(:num)', 'MahasiswaController::courseDetail/$1');
    $routes->get('materials', 'MahasiswaController::materials');
    $routes->get('materials/preview/(:num)', 'MahasiswaController::previewMaterial/$1');
    $routes->get('materials/download/(:num)', 'MahasiswaController::downloadMaterial/$1');
    $routes->get('assignments', 'MahasiswaController::assignments');
    $routes->get('assignments/detail/(:num)', 'MahasiswaController::assignmentDetail/$1');
    $routes->get('assignments/attachment/(:num)', 'MahasiswaController::downloadAssignmentAttachment/$1');
    $routes->post('assignments/submit', 'MahasiswaController::submitAssignment');
    $routes->post('assignments/submit/(:num)', 'MahasiswaController::submitAssignment/$1');
    $routes->get('grades', 'MahasiswaController::grades');
    $routes->get('bimbingan', 'MahasiswaController::bimbingan');
    $routes->post('bimbingan/ajukan', 'MahasiswaController::ajukanBimbingan');
    $routes->get('proposal-terbuka', 'MahasiswaController::proposalTerbuka');
    $routes->get('proposal-tertutup', 'MahasiswaController::proposalTertutup');
    $routes->get('sidang', 'MahasiswaController::sidang');
    $routes->get('notifications', 'MahasiswaController::notifications');
    $routes->get('profile', 'MahasiswaController::profile');
    $routes->post('profile/photo', 'MahasiswaController::updateProfilePhoto');

    // Fitur Private Chat Mahasiswa
    $routes->get('chat', 'ChatController::index');
    $routes->get('chat/with/(:num)', 'ChatController::startWith/$1');
    $routes->get('chat/fetch/(:num)', 'ChatController::fetchMessages/$1');
    $routes->post('chat/send', 'ChatController::sendMessage');
});

// Route Khusus Dosen (STACK)
$routes->group('dosen', ['filter' => 'auth:Dosen'], function ($routes) {
    $routes->get('courses', 'DosenController::courses');
    $routes->get('courses/(:num)', 'DosenController::courseDetail/$1');
    $routes->get('courses/detail/(:num)', 'DosenController::courseDetail/$1');
    $routes->post('courses/(:num)/remove-student/(:num)', 'DosenController::removeStudentFromCourse/$1/$2');
    $routes->post('courses/store', 'DosenController::storeCourse');
    $routes->post('courses/update/(:num)', 'DosenController::updateCourse/$1');
    $routes->post('courses/duplicate/(:num)', 'DosenController::duplicateCourse/$1');
    $routes->post('courses/archive/(:num)', 'DosenController::archiveCourse/$1');

    // Materi Pembelajaran
    $routes->get('materials', 'DosenController::materials');
    $routes->get('materials/preview/(:num)', 'DosenController::previewMaterial/$1');
    $routes->post('materials/store', 'DosenController::uploadMaterial');
    $routes->post('materials/upload', 'DosenController::uploadMaterial');
    $routes->get('materials/delete/(:num)', 'DosenController::deleteMaterial/$1');

    // Tugas Perkuliahan (Lengkap dengan edit, lampiran & aksi massal)
    $routes->get('assignments', 'DosenController::assignments');
    $routes->post('assignments/store', 'DosenController::storeAssignment');
    $routes->post('assignments/update/(:num)', 'DosenController::updateAssignment/$1');
    $routes->get('assignments/attachment/(:num)', 'DosenController::previewAssignmentAttachment/$1');
    $routes->post('assignments/bulk-delete', 'DosenController::bulkDeleteAssignments');
    $routes->post('assignments/bulk-deadline', 'DosenController::bulkUpdateDeadline');
    $routes->get('assignments/delete/(:num)', 'DosenController::deleteAssignment/$1');

    // Penilaian Tugas
    $routes->get('grading', 'DosenController::grading');
    $routes->get('grading/preview/(:num)', 'DosenController::previewSubmission/$1');
    $routes->get('grading/download/(:num)', 'DosenController::downloadSubmission/$1');
    $routes->post('grading/save/(:num)', 'DosenController::saveGrade/$1');

    // Bimbingan & Sidang
    $routes->get('availability', 'DosenController::availability');
    $routes->post('availability/store', 'DosenController::storeAvailability');
    $routes->get('availability/close/(:num)', 'DosenController::closeSlot/$1');
    $routes->get('bimbingan', 'DosenController::bimbingan');
    $routes->post('bimbingan/decide/(:num)', 'DosenController::decideBimbingan/$1');
    $routes->post('bimbingan/complete/(:num)', 'DosenController::completeBimbingan/$1');
    $routes->post('bimbingan/cancel/(:num)', 'DosenController::cancelBimbingan/$1');

    // Tahapan Ujian Tugas Akhir Dosen
    $routes->get('seminar-proposal', 'DosenController::seminarProposal');
    $routes->get('seminar-hasil', 'DosenController::seminarHasil');
    $routes->get('ujian-skripsi', 'DosenController::ujianSkripsi');
    $routes->get('proposal-terbuka', 'DosenController::seminarProposal');
    $routes->get('proposal-tertutup', 'DosenController::ujianSkripsi');

    $routes->get('sidang', 'DosenController::sidang');
    $routes->get('notifications', 'DosenController::notifications');
    $routes->get('profile', 'DosenController::profile');
    $routes->post('profile/photo', 'DosenController::updateProfilePhoto');

    // Fitur Private Chat Dosen
    $routes->get('chat', 'ChatController::index');
    $routes->get('chat/with/(:num)', 'ChatController::startWith/$1');
    $routes->get('chat/fetch/(:num)', 'ChatController::fetchMessages/$1');
    $routes->post('chat/send', 'ChatController::sendMessage');
});

// Route Khusus Admin (STACK)
$routes->group('admin', ['filter' => 'auth:Admin'], function ($routes) {
    $routes->get('users', 'AdminController::users');
    $routes->post('users/store', 'AdminController::storeUser');
    $routes->post('users/update/(:num)', 'AdminController::updateUser/$1');
    $routes->get('users/toggle-final/(:num)', 'AdminController::toggleFinalStudent/$1');
    $routes->get('users/toggle-status/(:num)', 'AdminController::toggleUserStatus/$1');
    $routes->post('users/bulk-action', 'AdminController::bulkUserAction');

    $routes->get('courses', 'AdminController::courses');
    $routes->post('courses/store', 'AdminController::storeCourse');
    $routes->post('courses/update/(:num)', 'AdminController::updateCourse/$1');
    $routes->get('courses/toggle-status/(:num)', 'AdminController::toggleCourseStatus/$1');
    $routes->post('courses/bulk-action', 'AdminController::bulkCourseAction');

    $routes->get('pembimbing', 'AdminController::pembimbing');
    $routes->post('pembimbing/store', 'AdminController::storePembimbing');

    $routes->get('sidang', 'AdminController::sidang');
    $routes->post('sidang/store', 'AdminController::storeSidang');

    $routes->get('audit-logs', 'AdminController::auditLogs');
    $routes->get('audit-logs/export', 'AdminController::exportAuditLogs');
});

// Route Integrasi Bot Telegram (Mendukung GET & POST agar verifikasi/tes tidak gagal)
$routes->group('telegram', ['filter' => 'auth:Mahasiswa,Dosen,Admin'], function ($routes) {
    $routes->get('connect', 'TelegramController::generateLink');
    $routes->match(['get', 'post'], 'verify', 'TelegramController::verifyConnection');
    $routes->match(['get', 'post'], 'test', 'TelegramController::testNotification');
    $routes->match(['get', 'post'], 'disconnect', 'TelegramController::disconnect');
});