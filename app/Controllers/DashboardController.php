<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        $role = strtolower((string) session()->get('role'));

        return match ($role) {
            'admin'     => $this->adminDashboard(),
            'dosen'     => $this->dosenDashboard(),
            'mahasiswa' => $this->mahasiswaDashboard(),
            default     => redirect()->to('login'),
        };
    }

    private function adminDashboard()
    {
        $db = \Config\Database::connect();

        $totalUsers   = $db->tableExists('users') ? $db->table('users')->countAllResults() : 0;
        $totalCourses = $db->tableExists('courses') ? $db->table('courses')->countAllResults() : 0;
        $totalDosen   = $db->tableExists('users') ? $db->table('users')->where('role', 'Dosen')->countAllResults() : 0;
        $totalMhs     = $db->tableExists('users') ? $db->table('users')->where('role', 'Mahasiswa')->countAllResults() : 0;

        $totalMhsAkhir = 0;
        if ($db->tableExists('users') && in_array('is_final_student', $db->getFieldNames('users'), true)) {
            $totalMhsAkhir = $db->table('users')
                ->where(['role' => 'Mahasiswa', 'is_final_student' => 1])
                ->countAllResults();
        }

        $totalTheses = 0;
        if ($db->tableExists('theses')) {
            $totalTheses = $db->table('theses')->countAllResults();
        } elseif ($db->tableExists('guidance_sessions')) {
            $totalTheses = $db->table('guidance_sessions')->countAllResults();
        } else {
            $totalTheses = $totalMhsAkhir;
        }

        $recentUsers = $db->tableExists('users')
            ? $db->table('users')->orderBy('user_id', 'DESC')->limit(5)->get()->getResultArray()
            : [];

        $recentLogs = [];
        if ($db->tableExists('audit_logs')) {
            try {
                $logs = $db->table('audit_logs')
                    ->select('audit_logs.*, users.nama as actor_name')
                    ->join('users', 'users.user_id = audit_logs.actor_id', 'left')
                    ->get()->getResultArray();
                $recentLogs = array_slice(array_reverse($logs), 0, 6);
            } catch (\Throwable $e) {
                $recentLogs = [];
            }
        }

        return view('dashboard/admin', [
            'title'           => 'Dashboard Admin - STACK',
            'total_users'     => $totalUsers,
            'total_courses'   => $totalCourses,
            'total_dosen'     => $totalDosen,
            'total_mhs'       => $totalMhs,
            'total_mhs_akhir' => $totalMhsAkhir,
            'total_theses'    => $totalTheses,
            'recent_users'    => $recentUsers,
            'recent_logs'     => $recentLogs,
        ]);
    }

    private function dosenDashboard()
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        $courses = $db->table('courses')
            ->where('dosen_id', $uid)
            ->orderBy('course_id', 'DESC')
            ->get()->getResultArray();

        $materials = $db->table('materials')
            ->select('materials.*, courses.nama_mata_kuliah')
            ->join('courses', 'courses.course_id = materials.course_id')
            ->where('courses.dosen_id', $uid)
            ->orderBy('materials.tanggal_upload', 'DESC')
            ->get()->getResultArray();

        $assignments = $db->table('assignments')
            ->select('assignments.*, courses.nama_mata_kuliah')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where('courses.dosen_id', $uid)
            ->orderBy('assignments.deadline', 'ASC')
            ->get()->getResultArray();

        $recentSubmissions = $db->table('submissions')
            ->select('submissions.*, users.nama as nama_mahasiswa, assignments.judul_tugas, courses.nama_mata_kuliah, grades.nilai')
            ->join('users', 'users.user_id = submissions.mahasiswa_id')
            ->join('assignments', 'assignments.assignment_id = submissions.assignment_id')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->join('grades', 'grades.submission_id = submissions.submission_id', 'left')
            ->where('courses.dosen_id', $uid)
            ->orderBy('submissions.tanggal_kumpul', 'DESC')
            ->get()->getResultArray();

        $pendingGrading = 0;
        foreach ($recentSubmissions as $sub) {
            if (($sub['status'] ?? '') !== 'Dinilai' && empty($sub['nilai'])) {
                $pendingGrading++;
            }
        }

        return view('dashboard/dosen', [
            'title'              => 'Dashboard Dosen - STACK',
            'courses'            => $courses,
            'materials'          => $materials,
            'assignments'        => $assignments,
            'recent_submissions' => $recentSubmissions,
            'total_courses'      => count($courses),
            'total_materials'    => count($materials),
            'total_assignments'  => count($assignments),
            'pending_grading'    => $pendingGrading,
        ]);
    }

    private function mahasiswaDashboard()
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        if ($db->tableExists('course_enrollments')) {
            $courses = $db->table('course_enrollments')
                ->select('courses.*, users.nama as nama_dosen')
                ->join('courses', 'courses.course_id = course_enrollments.course_id')
                ->join('users', 'users.user_id = courses.dosen_id', 'left')
                ->where('course_enrollments.mahasiswa_id', $uid)
                ->where('courses.status', 'ACTIVE')
                ->orderBy('course_enrollments.tanggal_gabung', 'DESC')
                ->get()->getResultArray();
        } else {
            $courses = $db->table('courses')
                ->select('courses.*, users.nama as nama_dosen')
                ->join('users', 'users.user_id = courses.dosen_id', 'left')
                ->where('courses.status', 'ACTIVE')
                ->orderBy('courses.course_id', 'DESC')
                ->get()->getResultArray();
        }

        $courseIds = array_column($courses, 'course_id');

        if (!empty($courseIds)) {
            $recentMaterials = $db->table('materials')
                ->select('materials.*, courses.nama_mata_kuliah')
                ->join('courses', 'courses.course_id = materials.course_id')
                ->whereIn('materials.course_id', $courseIds)
                ->orderBy('materials.tanggal_upload', 'DESC')
                ->get()->getResultArray();

            $upcomingAssignments = $db->table('assignments')
                ->select('assignments.*, courses.nama_mata_kuliah')
                ->join('courses', 'courses.course_id = assignments.course_id')
                ->whereIn('assignments.course_id', $courseIds)
                ->orderBy('assignments.deadline', 'ASC')
                ->get()->getResultArray();
        } else {
            $recentMaterials     = [];
            $upcomingAssignments = [];
        }

        $recentGrades = $db->table('grades')
            ->select('grades.*, submissions.tanggal_kumpul, assignments.judul_tugas, courses.nama_mata_kuliah')
            ->join('submissions', 'submissions.submission_id = grades.submission_id')
            ->join('assignments', 'assignments.assignment_id = submissions.assignment_id')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where('submissions.mahasiswa_id', $uid)
            ->orderBy('submissions.tanggal_kumpul', 'DESC')
            ->get()->getResultArray();

        return view('dashboard/mahasiswa', [
            'title'                => 'Dashboard Mahasiswa - STACK',
            'courses'              => $courses,
            'recent_materials'     => $recentMaterials,
            'upcoming_assignments' => $upcomingAssignments,
            'recent_grades'        => $recentGrades,
        ]);
    }
}