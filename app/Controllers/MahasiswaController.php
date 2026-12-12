<?php

namespace App\Controllers;

use App\Libraries\TelegramNotifier;

class MahasiswaController extends BaseController
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Makassar');
    }

    /**
     * Pencatat Audit Log aktivitas krusial Mahasiswa (mendukung variasi skema kolom audit_logs)
     */
    private function logMahasiswaActivity(string $action, string $detail): void
    {
        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('audit_logs')) {
                return;
            }

            $fields    = $db->getFieldNames('audit_logs');
            $uid       = (int) (session()->get('user_id') ?? 0);
            $actorName = (string) (session()->get('nama') ?? 'Mahasiswa');
            $actorRole = (string) (session()->get('role') ?? 'Mahasiswa');
            $nowStr    = date('Y-m-d H:i:s');
            $data      = [];

            if (in_array('user_id', $fields, true)) {
                $data['user_id'] = $uid;
            }
            if (in_array('actor_id', $fields, true)) {
                $data['actor_id'] = $uid;
            }
            if (in_array('actor_name', $fields, true)) {
                $data['actor_name'] = $actorName;
            }
            if (in_array('actor_role', $fields, true)) {
                $data['actor_role'] = $actorRole;
            }

            if (in_array('action', $fields, true)) {
                $data['action'] = $action;
            } elseif (in_array('aksi', $fields, true)) {
                $data['aksi'] = $action;
            }

            if (in_array('detail', $fields, true)) {
                $data['detail'] = $detail;
            } elseif (in_array('description', $fields, true)) {
                $data['description'] = $detail;
            } elseif (in_array('keterangan', $fields, true)) {
                $data['keterangan'] = $detail;
            }

            if (in_array('created_at', $fields, true)) {
                $data['created_at'] = $nowStr;
            } elseif (in_array('timestamp', $fields, true)) {
                $data['timestamp'] = $nowStr;
            } elseif (in_array('tanggal', $fields, true)) {
                $data['tanggal'] = $nowStr;
            }

            if (!empty($data)) {
                $db->table('audit_logs')->insert($data);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat audit log mahasiswa: ' . $e->getMessage());
        }
    }

    public function courses()
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        $courses = $db->table('course_enrollments')
            ->select('courses.*, users.nama as nama_dosen, course_enrollments.tanggal_gabung')
            ->join('courses', 'courses.course_id = course_enrollments.course_id')
            ->join('users', 'users.user_id = courses.dosen_id', 'left')
            ->where('course_enrollments.mahasiswa_id', $uid)
            ->where('courses.status', 'ACTIVE')
            ->orderBy('course_enrollments.tanggal_gabung', 'DESC')
            ->get()->getResultArray();

        return view('mahasiswa/courses', [
            'title'   => 'Mata Kuliah Saya - STACK',
            'courses' => $courses,
        ]);
    }

    public function joinCourse()
    {
        $db   = \Config\Database::connect();
        $uid  = session()->get('user_id');
        $kode = strtoupper(trim((string) $this->request->getPost('kode_unik')));

        if ($kode === '') {
            return redirect()->back()->with('error', 'Silakan masukkan kode unik mata kuliah.');
        }

        $course = $db->table('courses')
            ->where('UPPER(kode_unik)', $kode)
            ->get()->getRowArray();

        if (!$course) {
            return redirect()->back()->with('error', 'Kode mata kuliah "' . $kode . '" tidak ditemukan. Periksa kembali kode dari dosen Anda.');
        }

        if (strtoupper((string) ($course['status'] ?? 'ACTIVE')) !== 'ACTIVE') {
            return redirect()->back()->with('error', 'Mata kuliah tersebut sedang diarsipkan dan tidak menerima pendaftaran baru.');
        }

        $sudahGabung = $db->table('course_enrollments')
            ->where(['course_id' => $course['course_id'], 'mahasiswa_id' => $uid])
            ->countAllResults();

        if ($sudahGabung > 0) {
            return redirect()->back()->with('error', 'Anda sudah tergabung dalam mata kuliah "' . $course['nama_mata_kuliah'] . '".');
        }

        $db->table('course_enrollments')->insert([
            'course_id'      => $course['course_id'],
            'mahasiswa_id'   => $uid,
            'tanggal_gabung' => date('Y-m-d H:i:s'),
        ]);

        $this->logMahasiswaActivity(
            'CREATE_ENROLLMENT',
            "Bergabung ke mata kuliah \"{$course['nama_mata_kuliah']}\" menggunakan kode kelas {$kode}."
        );

        // Catat otomatis riwayat materi & tugas aktif di menu Notifikasi saat mahasiswa baru gabung kelas
        try {
            $notifier = new TelegramNotifier();
            $notifier->syncCourseHistoryForNewStudent((int) $uid, (int) $course['course_id']);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menyinkronkan riwayat notifikasi kelas baru: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Berhasil bergabung ke mata kuliah "' . $course['nama_mata_kuliah'] . '"!');
    }

    public function courseDetail($courseId)
    {
        $db  = \Config\Database::connect();
        $uid = (int) session()->get('user_id');

        $enrolled = $db->table('course_enrollments')
            ->where(['course_id' => $courseId, 'mahasiswa_id' => $uid])
            ->countAllResults();

        if ($enrolled === 0) {
            return redirect()->to('mahasiswa/courses')
                ->with('error', 'Anda belum tergabung di kelas ini. Silakan masukkan kode unik dari dosen terlebih dahulu.');
        }

        $course = $db->table('courses')
            ->select('courses.*, users.nama as nama_dosen')
            ->join('users', 'users.user_id = courses.dosen_id', 'left')
            ->where('courses.course_id', $courseId)
            ->get()->getRowArray();

        if (!$course) {
            return redirect()->to('mahasiswa/courses')->with('error', 'Mata kuliah tidak ditemukan.');
        }

        $materials = $db->table('materials')
            ->where('course_id', $courseId)
            ->orderBy('tanggal_upload', 'DESC')
            ->get()->getResultArray();

        $downloadedIds = [];
        if ($db->tableExists('material_downloads')) {
            $downloads     = $db->table('material_downloads')
                ->where('mahasiswa_id', $uid)
                ->get()->getResultArray();
            $downloadedIds = array_column($downloads, 'material_id');
        }

        foreach ($materials as &$m) {
            $m['sudah_unduh'] = in_array($m['material_id'], $downloadedIds, true);
        }
        unset($m);

        $assignments = $db->table('assignments')
            ->select('assignments.*, MAX(submissions.submission_id) as submission_id, MAX(submissions.file_submission) as file_submission, MAX(submissions.tanggal_kumpul) as tanggal_kumpul, MAX(submissions.status) as status_kumpul, MAX(grades.nilai) as nilai, MAX(grades.catatan) as catatan_dosen')
            ->join('submissions', 'submissions.assignment_id = assignments.assignment_id AND submissions.mahasiswa_id = ' . $uid, 'left')
            ->join('grades', 'grades.submission_id = submissions.submission_id', 'left')
            ->where('assignments.course_id', $courseId)
            ->groupBy('assignments.assignment_id')
            ->orderBy('assignments.deadline', 'ASC')
            ->get()->getResultArray();

        return view('mahasiswa/course_detail', [
            'title'       => $course['nama_mata_kuliah'] . ' - STACK',
            'course'      => $course,
            'materials'   => $materials,
            'assignments' => $assignments,
        ]);
    }

    public function materials()
    {
        $db  = \Config\Database::connect();
        $uid = (int) session()->get('user_id');

        $materials = $db->table('materials')
            ->select('materials.*, courses.nama_mata_kuliah, users.nama as nama_dosen')
            ->join('courses', 'courses.course_id = materials.course_id')
            ->join('users', 'users.user_id = courses.dosen_id', 'left')
            ->join('course_enrollments', 'course_enrollments.course_id = courses.course_id')
            ->where('course_enrollments.mahasiswa_id', $uid)
            ->where('courses.status', 'ACTIVE')
            ->groupBy('materials.material_id')
            ->orderBy('materials.tanggal_upload', 'DESC')
            ->get()->getResultArray();

        $downloadedIds = [];
        if ($db->tableExists('material_downloads')) {
            $downloads     = $db->table('material_downloads')
                ->where('mahasiswa_id', $uid)
                ->get()->getResultArray();
            $downloadedIds = array_column($downloads, 'material_id');
        }

        foreach ($materials as &$m) {
            $m['sudah_unduh'] = in_array($m['material_id'], $downloadedIds, true);
        }
        unset($m);

        return view('mahasiswa/materials', [
            'title'     => 'Modul Materi - STACK',
            'materials' => $materials,
        ]);
    }

    public function downloadMaterial($materialId)
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        $mat = $db->table('materials')->where('material_id', $materialId)->get()->getRowArray();
        if (!$mat) {
            return redirect()->back()->with('error', 'Materi tidak ditemukan.');
        }

        $enrolled = $db->table('course_enrollments')
            ->where(['course_id' => $mat['course_id'], 'mahasiswa_id' => $uid])
            ->countAllResults();

        if ($enrolled === 0) {
            return redirect()->to('mahasiswa/courses')->with('error', 'Anda tidak memiliki akses ke materi kelas ini.');
        }

        if ($db->tableExists('material_downloads')) {
            $already = $db->table('material_downloads')
                ->where(['material_id' => $materialId, 'mahasiswa_id' => $uid])
                ->countAllResults();

            if ($already === 0) {
                $dlFields = $db->getFieldNames('material_downloads');
                $dlData   = [
                    'material_id'  => $materialId,
                    'mahasiswa_id' => $uid,
                ];

                $nowStr = date('Y-m-d H:i:s');
                if (in_array('tanggal_unduh', $dlFields, true)) {
                    $dlData['tanggal_unduh'] = $nowStr;
                } elseif (in_array('downloaded_at', $dlFields, true)) {
                    $dlData['downloaded_at'] = $nowStr;
                } elseif (in_array('created_at', $dlFields, true)) {
                    $dlData['created_at'] = $nowStr;
                } elseif (in_array('tanggal', $dlFields, true)) {
                    $dlData['tanggal'] = $nowStr;
                }

                $db->table('material_downloads')->insert($dlData);
            }
        }

        $path = WRITEPATH . 'uploads/materials/' . ($mat['file_materi'] ?? '');
        if (!is_file($path)) {
            return redirect()->back()->with('error', 'Berkas fisik materi belum tersedia di server.');
        }

        return $this->response->download($path, null);
    }

    public function previewMaterial($materialId)
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        $mat = $db->table('materials')->where('material_id', $materialId)->get()->getRowArray();
        if (!$mat) {
            return $this->response->setStatusCode(404, 'Materi tidak ditemukan.');
        }

        $enrolled = $db->table('course_enrollments')
            ->where(['course_id' => $mat['course_id'], 'mahasiswa_id' => $uid])
            ->countAllResults();

        if ($enrolled === 0) {
            return $this->response->setStatusCode(403, 'Akses ditolak.');
        }

        $path = WRITEPATH . 'uploads/materials/' . ($mat['file_materi'] ?? '');
        if (!is_file($path)) {
            return $this->response->setStatusCode(404, 'Berkas fisik tidak ditemukan.');
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($path) . '"')
            ->setBody(file_get_contents($path));
    }

    public function assignments()
    {
        $db  = \Config\Database::connect();
        $uid = (int) session()->get('user_id');

        $assignments = $db->table('assignments')
            ->select('assignments.*, courses.nama_mata_kuliah, users.nama as nama_dosen, MAX(submissions.submission_id) as submission_id, MAX(submissions.file_submission) as file_submission, MAX(submissions.tanggal_kumpul) as tanggal_kumpul, MAX(submissions.status) as status_kumpul, MAX(grades.nilai) as nilai, MAX(grades.catatan) as catatan_dosen')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->join('users', 'users.user_id = courses.dosen_id', 'left')
            ->join('course_enrollments', 'course_enrollments.course_id = courses.course_id')
            ->join('submissions', 'submissions.assignment_id = assignments.assignment_id AND submissions.mahasiswa_id = ' . $uid, 'left')
            ->join('grades', 'grades.submission_id = submissions.submission_id', 'left')
            ->where('course_enrollments.mahasiswa_id', $uid)
            ->where('courses.status', 'ACTIVE')
            ->groupBy('assignments.assignment_id')
            ->orderBy('assignments.deadline', 'ASC')
            ->get()->getResultArray();

        return view('mahasiswa/assignments', [
            'title'       => 'Daftar Tugas - STACK',
            'assignments' => $assignments,
        ]);
    }

    public function assignmentDetail($assignmentId)
    {
        $db  = \Config\Database::connect();
        $uid = (int) session()->get('user_id');

        $task = $db->table('assignments')
            ->select('assignments.*, courses.nama_mata_kuliah, courses.kode_mk, users.nama as nama_dosen, submissions.submission_id, submissions.file_submission, submissions.tanggal_kumpul, submissions.status as status_kumpul, grades.nilai, grades.catatan as catatan_dosen')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->join('users', 'users.user_id = courses.dosen_id', 'left')
            ->join('submissions', 'submissions.assignment_id = assignments.assignment_id AND submissions.mahasiswa_id = ' . $uid, 'left')
            ->join('grades', 'grades.submission_id = submissions.submission_id', 'left')
            ->where('assignments.assignment_id', (int) $assignmentId)
            ->get()->getRowArray();

        if (!$task) {
            return redirect()->to('mahasiswa/assignments')->with('error', 'Detail tugas tidak ditemukan.');
        }

        $enrolled = $db->table('course_enrollments')
            ->where(['course_id' => $task['course_id'], 'mahasiswa_id' => $uid])
            ->countAllResults();

        if ($enrolled === 0) {
            return redirect()->to('mahasiswa/courses')->with('error', 'Anda tidak terdaftar pada mata kuliah ini.');
        }

        return view('mahasiswa/assignment_detail', [
            'title' => $task['judul_tugas'] . ' - Detail Tugas',
            'task'  => $task,
        ]);
    }

    public function submitAssignment($assignmentId = null)
    {
        $db           = \Config\Database::connect();
        $uid          = (int) session()->get('user_id');
        $assignmentId = (int) ($assignmentId ?: $this->request->getPost('assignment_id'));
        $file         = $this->request->getFile('file_submission');

        $assignment = $db->table('assignments')->where('assignment_id', $assignmentId)->get()->getRowArray();
        if (!$assignment) {
            return redirect()->back()->with('error', 'Tugas tidak ditemukan.');
        }

        $enrolled = $db->table('course_enrollments')
            ->where(['course_id' => $assignment['course_id'], 'mahasiswa_id' => $uid])
            ->countAllResults();

        if ($enrolled === 0) {
            return redirect()->to('mahasiswa/courses')->with('error', 'Anda tidak memiliki akses untuk mengumpulkan tugas pada kelas ini.');
        }

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'Berkas jawaban tidak valid atau belum dipilih.');
        }

        if (!is_dir(WRITEPATH . 'uploads/submissions')) {
            mkdir(WRITEPATH . 'uploads/submissions', 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/submissions', $newName);

        $existing = $db->table('submissions')
            ->where(['assignment_id' => $assignmentId, 'mahasiswa_id' => $uid])
            ->get()->getRowArray();

        $waktuKumpul = date('Y-m-d H:i:s');
        $isRevisi    = false;

        if ($existing) {
            $isRevisi = true;
            if (!empty($existing['file_submission']) && is_file(WRITEPATH . 'uploads/submissions/' . $existing['file_submission'])) {
                @unlink(WRITEPATH . 'uploads/submissions/' . $existing['file_submission']);
            }
            $db->table('submissions')->where('submission_id', $existing['submission_id'])->update([
                'file_submission' => $newName,
                'tanggal_kumpul'  => $waktuKumpul,
                'status'          => 'Terkumpul',
            ]);
        } else {
            $db->table('submissions')->insert([
                'assignment_id'   => $assignmentId,
                'mahasiswa_id'    => $uid,
                'file_submission' => $newName,
                'tanggal_kumpul'  => $waktuKumpul,
                'status'          => 'Terkumpul',
            ]);
        }

        $courseInfo = $db->table('courses')->where('course_id', $assignment['course_id'])->get()->getRowArray();
        $judulTugas = (string) ($assignment['judul_tugas'] ?? 'Tugas');
        $mkNama     = (string) ($courseInfo['nama_mata_kuliah'] ?? 'Mata Kuliah');
        $rawDl      = (string) ($assignment['deadline'] ?? '');
        $isLate     = ($rawDl !== '' && strtotime($waktuKumpul) > strtotime($rawDl));
        $statusTeks = $isLate ? 'Terlambat dari tenggat' : 'Tepat waktu';

        if ($isRevisi) {
            $this->logMahasiswaActivity(
                'UPDATE_SUBMISSION',
                "Memperbarui berkas jawaban tugas \"{$judulTugas}\" pada mata kuliah \"{$mkNama}\" ({$statusTeks})."
            );
        } else {
            $this->logMahasiswaActivity(
                'CREATE_SUBMISSION',
                "Mengumpulkan jawaban tugas \"{$judulTugas}\" pada mata kuliah \"{$mkNama}\" ({$statusTeks})."
            );
        }

        // Kirim notifikasi pengumpulan tugas ke Web STACK & Telegram Dosen pengampu
        try {
            if ($courseInfo && !empty($courseInfo['dosen_id'])) {
                $mhsRow     = $db->table('users')->select('nama')->where('user_id', $uid)->get()->getRowArray();
                $namaMhs    = (string) ($mhsRow['nama'] ?? (session()->get('nama') ?? 'Mahasiswa'));
                $ketKumpul  = $isRevisi ? 'Pembaruan / Revisi Berkas' : 'Pengumpulan Baru';

                $notifier = new TelegramNotifier();
                $notifier->syncIncomingUpdates();
                $notifier->notifyUser(
                    (int) $courseInfo['dosen_id'],
                    "Pengumpulan Tugas: {$judulTugas}",
                    "Mahasiswa: {$namaMhs}\nMata Kuliah: {$mkNama}\nJenis: {$ketKumpul}\nWaktu Submit: " . date('d M Y, H:i', strtotime($waktuKumpul)) . " WITA ({$statusTeks})",
                    'SUBMIT',
                    'dosen/grading'
                );
            }
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengirim notifikasi submit tugas: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Berkas jawaban tugas berhasil dikumpulkan.');
    }

    public function grades()
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        $grades = $db->table('grades')
            ->select('grades.*, submissions.tanggal_kumpul, submissions.file_submission, assignments.judul_tugas, courses.nama_mata_kuliah')
            ->join('submissions', 'submissions.submission_id = grades.submission_id')
            ->join('assignments', 'assignments.assignment_id = submissions.assignment_id')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->join('course_enrollments', 'course_enrollments.course_id = courses.course_id')
            ->where('submissions.mahasiswa_id', $uid)
            ->where('course_enrollments.mahasiswa_id', $uid)
            ->orderBy('submissions.tanggal_kumpul', 'DESC')
            ->get()->getResultArray();

        return view('mahasiswa/grades', [
            'title'  => 'Rekap Nilai - STACK',
            'grades' => $grades,
        ]);
    }

    // =========================================================================
    // MODUL TUGAS AKHIR & SIDANG MAHASISWA (COMING SOON)
    // =========================================================================

    public function proposalTerbuka()
    {
        return view('mahasiswa/coming_soon', [
            'title' => 'Proposal Terbuka (Coming Soon) - STACK',
            'fitur' => 'Proposal Terbuka',
            'icon'  => 'bi-file-earmark-text',
        ]);
    }

    public function proposalTertutup()
    {
        return view('mahasiswa/coming_soon', [
            'title' => 'Proposal Tertutup (Coming Soon) - STACK',
            'fitur' => 'Proposal Tertutup',
            'icon'  => 'bi-shield-lock',
        ]);
    }

    public function bimbingan()
    {
        return view('mahasiswa/coming_soon', [
            'title' => 'Bimbingan Tugas Akhir (Coming Soon) - STACK',
            'fitur' => 'Bimbingan Tugas Akhir',
            'icon'  => 'bi-chat-square-text',
        ]);
    }

    public function sidang()
    {
        return view('mahasiswa/coming_soon', [
            'title' => 'Seminar & Sidang TA (Coming Soon) - STACK',
            'fitur' => 'Seminar & Sidang Tugas Akhir',
            'icon'  => 'bi-mortarboard',
        ]);
    }

    public function notifications()
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        if ($db->tableExists('notifications')) {
            $fields  = $db->getFieldNames('notifications');
            $timeCol = in_array('created_at', $fields, true)
                ? 'created_at'
                : (in_array('tanggal', $fields, true) ? 'tanggal' : '');
            $idCol   = in_array('notification_id', $fields, true)
                ? 'notification_id'
                : (in_array('id', $fields, true) ? 'id' : $fields[0]);

            if ($timeCol !== '') {
                $batasSatuBulan = date('Y-m-d H:i:s', strtotime('-30 days'));
                $db->table('notifications')
                    ->where($timeCol . ' <', $batasSatuBulan)
                    ->delete();
            }

            $notifications = $db->table('notifications')
                ->where('user_id', $uid)
                ->orderBy($idCol, 'DESC')
                ->get()->getResultArray();
        } else {
            $notifications = [];
        }

        return view('mahasiswa/notifications', [
            'title'         => 'Notifikasi Mahasiswa - STACK',
            'notifications' => $notifications,
        ]);
    }

    // =========================================================================
    // PROFIL & GANTI FOTO PROFIL MAHASISWA
    // =========================================================================

    public function profile()
    {
        $db   = \Config\Database::connect();
        $uid  = session()->get('user_id');
        $user = $db->table('users')->where('user_id', $uid)->get()->getRowArray();

        if (!$user) {
            return redirect()->to('logout');
        }

        return view('mahasiswa/profile', [
            'title' => 'Profil Mahasiswa - STACK',
            'user'  => $user,
        ]);
    }

    public function updateProfilePhoto()
    {
        $db   = \Config\Database::connect();
        $uid  = session()->get('user_id');
        $user = $db->table('users')->where('user_id', $uid)->get()->getRowArray();

        if (!$user) {
            return redirect()->to('logout');
        }

        $file = $this->request->getFile('foto_profil');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'Silakan pilih file gambar yang valid untuk foto profil.');
        }

        $ext = strtolower($file->getExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return redirect()->back()->with('error', 'Format foto harus berupa JPG, JPEG, PNG, atau WEBP.');
        }

        if ($file->getSizeByUnit('mb') > 2) {
            return redirect()->back()->with('error', 'Ukuran foto profil maksimal 2 MB.');
        }

        $fields = $db->getFieldNames('users');
        if (!in_array('foto', $fields, true)) {
            $db->query("ALTER TABLE users ADD COLUMN foto VARCHAR(255) NULL");
        }

        $uploadDir = FCPATH . 'uploads/profiles';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newFileName = 'pp_' . $uid . '_' . $file->getRandomName();
        if (!$file->move($uploadDir, $newFileName)) {
            return redirect()->back()->with('error', 'Gagal menyimpan foto profil ke server.');
        }

        if (!empty($user['foto']) && is_file($uploadDir . '/' . $user['foto'])) {
            @unlink($uploadDir . '/' . $user['foto']);
        }

        $db->table('users')->where('user_id', $uid)->update([
            'foto' => $newFileName,
        ]);

        session()->set('foto', $newFileName);

        return redirect()->to('mahasiswa/profile')->with('success', 'Foto profil berhasil diperbarui.');
    }
}