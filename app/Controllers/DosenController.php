<?php

namespace App\Controllers;

use App\Libraries\TelegramNotifier;

class DosenController extends BaseController
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Makassar');
    }

    /**
     * Pastikan kolom lampiran & link referensi tersedia di tabel assignments
     */
    private function ensureAssignmentColumns($db): void
    {
        if (!$db->tableExists('assignments')) {
            return;
        }
        $fields = $db->getFieldNames('assignments');
        if (!in_array('file_lampiran', $fields, true)) {
            $db->query("ALTER TABLE `assignments` ADD COLUMN `file_lampiran` VARCHAR(255) NULL DEFAULT NULL");
        }
        if (!in_array('link_referensi', $fields, true)) {
            $db->query("ALTER TABLE `assignments` ADD COLUMN `link_referensi` TEXT NULL DEFAULT NULL");
        }
    }

    /**
     * Pencatat Audit Log aktivitas krusial Dosen (mendukung variasi skema kolom audit_logs)
     */
    private function logDosenActivity(string $action, string $detail): void
    {
        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('audit_logs')) {
                return;
            }

            $fields    = $db->getFieldNames('audit_logs');
            $uid       = (int) (session()->get('user_id') ?? 0);
            $actorName = (string) (session()->get('nama') ?? 'Dosen');
            $actorRole = (string) (session()->get('role') ?? 'Dosen');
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
            log_message('error', 'Gagal mencatat audit log dosen: ' . $e->getMessage());
        }
    }

    private function generateUniqueCourseCode($db): string
    {
        do {
            $code   = 'STK-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $exists = $db->table('courses')->where('kode_unik', $code)->countAllResults();
        } while ($exists > 0);

        return $code;
    }

    public function courses()
    {
        $db         = \Config\Database::connect();
        $allCourses = $db->table('courses')
            ->where('dosen_id', session()->get('user_id'))
            ->orderBy('course_id', 'DESC')
            ->get()->getResultArray();

        $activeCourses   = [];
        $archivedCourses = [];

        foreach ($allCourses as $c) {
            if (strtoupper((string) ($c['status'] ?? 'ACTIVE')) === 'ARCHIVED') {
                $archivedCourses[] = $c;
            } else {
                $activeCourses[] = $c;
            }
        }

        return view('dosen/courses', [
            'title'           => 'Mata Kuliah Diampu - STACK',
            'courses'         => $allCourses,
            'activeCourses'   => $activeCourses,
            'archivedCourses' => $archivedCourses,
        ]);
    }

    public function courseDetail($courseId)
    {
        $db     = \Config\Database::connect();
        $uid    = session()->get('user_id');
        $course = $db->table('courses')
            ->where(['course_id' => $courseId, 'dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$course) {
            return redirect()->to('dosen/courses')
                ->with('error', 'Mata kuliah tidak ditemukan atau bukan wewenang Anda.');
        }

        $materials = $db->table('materials')
            ->where('course_id', $courseId)
            ->orderBy('tanggal_upload', 'DESC')
            ->get()->getResultArray();

        $assignments = $db->table('assignments')
            ->select('assignments.*, COUNT(submissions.submission_id) as total_submissions')
            ->join('submissions', 'submissions.assignment_id = assignments.assignment_id', 'left')
            ->where('assignments.course_id', $courseId)
            ->groupBy('assignments.assignment_id')
            ->orderBy('assignments.assignment_id', 'DESC')
            ->get()->getResultArray();

        $students = $db->table('course_enrollments')
            ->select('users.user_id, users.nama, users.email, course_enrollments.tanggal_gabung')
            ->join('users', 'users.user_id = course_enrollments.mahasiswa_id')
            ->where('course_enrollments.course_id', $courseId)
            ->orderBy('users.nama', 'ASC')
            ->get()->getResultArray();

        return view('dosen/course_detail', [
            'title'       => $course['nama_mata_kuliah'] . ' - Detail Kelas Dosen',
            'course'      => $course,
            'materials'   => $materials,
            'assignments' => $assignments,
            'students'    => $students,
        ]);
    }

    public function storeCourse()
    {
        $db     = \Config\Database::connect();
        $uid    = session()->get('user_id');
        $namaMk = trim((string) $this->request->getPost('nama_mata_kuliah'));
        $file   = $this->request->getFile('cover_image');

        if ($namaMk === '') {
            return redirect()->back()->with('error', 'Nama mata kuliah wajib diisi.');
        }

        if (!$file || !$file->isValid()) {
            $errMsg = $file ? $file->getErrorString() : 'Berkas foto tidak diterima server.';
            return redirect()->back()->with('error', 'Foto sampul gagal diunggah: ' . $errMsg);
        }

        $uploadDir = FCPATH . 'uploads/courses';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newFileName = $file->getRandomName();
        if (!$file->move($uploadDir, $newFileName)) {
            return redirect()->back()->with('error', 'Gagal memindahkan foto ke folder public/uploads/courses.');
        }

        $fields     = $db->getFieldNames('courses');
        $kodeUnik   = $this->generateUniqueCourseCode($db);
        $insertData = [
            'dosen_id'         => $uid,
            'nama_mata_kuliah' => $namaMk,
            'status'           => 'ACTIVE',
        ];

        if (in_array('cover_image', $fields, true)) {
            $insertData['cover_image'] = $newFileName;
        }
        if (in_array('kode_unik', $fields, true)) {
            $insertData['kode_unik'] = $kodeUnik;
        }
        if (in_array('kode_mk', $fields, true)) {
            $insertData['kode_mk'] = trim((string) $this->request->getPost('kode_mk'));
        }
        if (in_array('deskripsi', $fields, true)) {
            $insertData['deskripsi'] = trim((string) $this->request->getPost('deskripsi'));
        }

        $db->table('courses')->insert($insertData);

        $this->logDosenActivity(
            'CREATE_COURSE',
            "Membuat mata kuliah baru \"{$namaMk}\" dengan kode unik kelas {$kodeUnik}."
        );

        return redirect()->back()->with('success', 'Mata kuliah "' . $namaMk . '" berhasil dibuat. Kode Gabung: ' . $kodeUnik);
    }

    public function updateCourse($courseId)
    {
        $db     = \Config\Database::connect();
        $uid    = session()->get('user_id');
        $course = $db->table('courses')
            ->where(['course_id' => $courseId, 'dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$course) {
            return redirect()->back()->with('error', 'Mata kuliah tidak ditemukan atau bukan wewenang Anda.');
        }

        $namaMk = trim((string) $this->request->getPost('nama_mata_kuliah'));
        if ($namaMk === '') {
            return redirect()->back()->with('error', 'Nama mata kuliah wajib diisi.');
        }

        $fields     = $db->getFieldNames('courses');
        $updateData = ['nama_mata_kuliah' => $namaMk];

        if (in_array('kode_mk', $fields, true)) {
            $updateData['kode_mk'] = trim((string) $this->request->getPost('kode_mk'));
        }
        if (in_array('deskripsi', $fields, true)) {
            $updateData['deskripsi'] = trim((string) $this->request->getPost('deskripsi'));
        }

        $file = $this->request->getFile('cover_image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid()) {
                return redirect()->back()->with('error', 'Foto gagal diunggah: ' . $file->getErrorString());
            }

            if (!in_array('cover_image', $fields, true)) {
                return redirect()->back()->with('error', 'Kolom cover_image belum ada di tabel courses database.');
            }

            $uploadDir = FCPATH . 'uploads/courses';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $newFileName = $file->getRandomName();
            if ($file->move($uploadDir, $newFileName)) {
                if (!empty($course['cover_image']) && is_file($uploadDir . '/' . $course['cover_image'])) {
                    @unlink($uploadDir . '/' . $course['cover_image']);
                }
                $updateData['cover_image'] = $newFileName;
            }
        }

        $db->table('courses')->where('course_id', $courseId)->update($updateData);

        $this->logDosenActivity(
            'UPDATE_COURSE',
            "Memperbarui informasi mata kuliah \"{$namaMk}\" (ID Kelas: {$courseId})."
        );

        return redirect()->back()->with('success', 'Mata kuliah "' . $namaMk . '" berhasil diperbarui.');
    }

    public function duplicateCourse($courseId)
    {
        $db     = \Config\Database::connect();
        $uid    = session()->get('user_id');
        $course = $db->table('courses')
            ->where(['course_id' => $courseId, 'dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$course) {
            return redirect()->back()->with('error', 'Mata kuliah tidak ditemukan atau bukan wewenang Anda.');
        }

        $newCourse = $course;
        unset($newCourse['course_id']);
        $newCourse['nama_mata_kuliah'] = ($course['nama_mata_kuliah'] ?? 'Mata Kuliah') . ' (Salinan)';
        $newCourse['kode_unik']        = $this->generateUniqueCourseCode($db);
        $newCourse['status']           = 'ACTIVE';

        $uploadDir = FCPATH . 'uploads/courses';
        if (!empty($course['cover_image']) && is_file($uploadDir . '/' . $course['cover_image'])) {
            $ext     = pathinfo($course['cover_image'], PATHINFO_EXTENSION);
            $copyImg = uniqid('mk_', true) . ($ext ? '.' . $ext : '');
            if (@copy($uploadDir . '/' . $course['cover_image'], $uploadDir . '/' . $copyImg)) {
                $newCourse['cover_image'] = $copyImg;
            }
        }

        $db->table('courses')->insert($newCourse);
        $newCourseId = $db->insertID();

        $materials = $db->table('materials')->where('course_id', $courseId)->get()->getResultArray();
        foreach ($materials as $mat) {
            unset($mat['material_id']);
            $mat['course_id']      = $newCourseId;
            $mat['tanggal_upload'] = date('Y-m-d H:i:s');
            $db->table('materials')->insert($mat);
        }

        $this->logDosenActivity(
            'CREATE_COURSE_DUPLICATE',
            "Menduplikat mata kuliah \"{$course['nama_mata_kuliah']}\" menjadi \"{$newCourse['nama_mata_kuliah']}\" (Kode: {$newCourse['kode_unik']})."
        );

        return redirect()->back()->with('success', 'Mata kuliah diduplikat dengan kode unik baru: ' . $newCourse['kode_unik']);
    }

    public function archiveCourse($courseId)
    {
        $db     = \Config\Database::connect();
        $uid    = session()->get('user_id');
        $course = $db->table('courses')
            ->where(['course_id' => $courseId, 'dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$course) {
            return redirect()->back()->with('error', 'Mata kuliah tidak ditemukan atau bukan wewenang Anda.');
        }

        $wasActive = strtoupper((string) ($course['status'] ?? 'ACTIVE')) === 'ACTIVE';
        $newStatus = $wasActive ? 'ARCHIVED' : 'ACTIVE';
        $db->table('courses')->where('course_id', $courseId)->update(['status' => $newStatus]);

        if ($wasActive) {
            $this->logDosenActivity(
                'ARCHIVE_COURSE',
                "Mengarsipkan mata kuliah \"{$course['nama_mata_kuliah']}\" (ID: {$courseId})."
            );

            return redirect()->to('dosen/courses?tab=archived')
                ->with('success', 'Mata kuliah "' . $course['nama_mata_kuliah'] . '" berhasil dipindahkan ke bagian Diarsipkan.');
        }

        $this->logDosenActivity(
            'TOGGLE_COURSE_STATUS',
            "Mengaktifkan kembali mata kuliah \"{$course['nama_mata_kuliah']}\" dari arsip."
        );

        return redirect()->to('dosen/courses')
            ->with('success', 'Mata kuliah "' . $course['nama_mata_kuliah'] . '" berhasil diaktifkan kembali.');
    }

    public function removeStudentFromCourse($courseId, $mahasiswaId)
    {
        $db     = \Config\Database::connect();
        $uid    = session()->get('user_id');
        $course = $db->table('courses')
            ->where(['course_id' => $courseId, 'dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$course) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses pada kelas ini.');
        }

        $mhsRow  = $db->table('users')->select('nama')->where('user_id', (int) $mahasiswaId)->get()->getRowArray();
        $mhsNama = (string) ($mhsRow['nama'] ?? 'ID ' . $mahasiswaId);

        $db->table('course_enrollments')
            ->where(['course_id' => $courseId, 'mahasiswa_id' => $mahasiswaId])
            ->delete();

        $this->logDosenActivity(
            'REMOVE_ENROLLMENT',
            "Mengeluarkan mahasiswa \"{$mhsNama}\" dari mata kuliah \"{$course['nama_mata_kuliah']}\"."
        );

        return redirect()->back()->with('success', 'Mahasiswa berhasil dikeluarkan dari mata kuliah.');
    }

    public function materials()
    {
        $db        = \Config\Database::connect();
        $uid       = session()->get('user_id');
        $courses   = $db->table('courses')
            ->where('dosen_id', $uid)
            ->where('UPPER(status) !=', 'ARCHIVED')
            ->get()->getResultArray();
        $materials = $db->table('materials')
            ->select('materials.*, courses.nama_mata_kuliah')
            ->join('courses', 'courses.course_id = materials.course_id')
            ->where('courses.dosen_id', $uid)
            ->orderBy('materials.tanggal_upload', 'DESC')
            ->get()->getResultArray();

        return view('dosen/materials', [
            'title'     => 'Kelola Materi - STACK',
            'courses'   => $courses,
            'materials' => $materials,
        ]);
    }

    public function previewMaterial($materialId)
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        $mat = $db->table('materials')
            ->select('materials.*')
            ->join('courses', 'courses.course_id = materials.course_id')
            ->where(['materials.material_id' => $materialId, 'courses.dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$mat) {
            return $this->response->setStatusCode(404, 'Materi tidak ditemukan.');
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

    public function uploadMaterial()
    {
        $db        = \Config\Database::connect();
        $courseId  = (int) $this->request->getPost('course_id');
        $judul     = trim((string) $this->request->getPost('judul_materi'));
        $deskripsi = trim((string) $this->request->getPost('deskripsi'));
        $file      = $this->request->getFile('file_materi');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'Berkas materi tidak valid atau belum dipilih.');
        }

        if (!is_dir(WRITEPATH . 'uploads/materials')) {
            mkdir(WRITEPATH . 'uploads/materials', 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/materials', $newName);

        $fields     = $db->getFieldNames('materials');
        $insertData = [
            'course_id'      => $courseId,
            'judul_materi'   => $judul,
            'file_materi'    => $newName,
            'tanggal_upload' => date('Y-m-d H:i:s'),
        ];

        if (in_array('deskripsi', $fields, true)) {
            $insertData['deskripsi'] = $deskripsi;
        }

        $db->table('materials')->insert($insertData);

        $courseRow   = $db->table('courses')->where('course_id', $courseId)->get()->getRowArray();
        $mkNama      = (string) ($courseRow['nama_mata_kuliah'] ?? 'Mata Kuliah');
        $waktuUnggah = date('d M Y, H:i') . ' WITA';

        $this->logDosenActivity(
            'CREATE_MATERIAL',
            "Mengunggah modul materi \"{$judul}\" pada mata kuliah \"{$mkNama}\"."
        );

        try {
            $notifier = new TelegramNotifier();
            $notifier->syncIncomingUpdates();
            $totalMhsTerkirim = $notifier->notifyCourseStudents(
                $courseId,
                "Materi Baru: {$judul}",
                "Mata Kuliah: {$mkNama}\nWaktu Unggah: {$waktuUnggah}\n\nDosen telah mengunggah modul materi baru. Silakan pelajari atau unduh berkasnya di halaman kelas STACK.",
                'MATERI_BARU',
                'mahasiswa/courses/detail/' . $courseId
            );

            $dosenId = (int) session()->get('user_id');
            if ($dosenId > 0) {
                $notifier->notifyUser(
                    $dosenId,
                    "Materi Diterbitkan: {$judul}",
                    "Mata Kuliah: {$mkNama}\nWaktu Unggah: {$waktuUnggah}\nPenerima Aktif Saat Ini: {$totalMhsTerkirim} mahasiswa terdaftar.",
                    'MATERI_BARU',
                    'dosen/courses/detail/' . $courseId
                );
            }
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengirim notifikasi materi baru: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Materi pembelajaran berhasil diunggah dan notifikasi tercatat.');
    }

    public function deleteMaterial($materialId)
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        $mat = $db->table('materials')
            ->select('materials.*, courses.nama_mata_kuliah')
            ->join('courses', 'courses.course_id = materials.course_id')
            ->where(['materials.material_id' => (int) $materialId, 'courses.dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$mat) {
            return redirect()->back()->with('error', 'Materi tidak ditemukan atau bukan wewenang Anda.');
        }

        if ($db->tableExists('material_downloads')) {
            $db->table('material_downloads')->where('material_id', (int) $materialId)->delete();
        }

        $path = WRITEPATH . 'uploads/materials/' . ($mat['file_materi'] ?? '');
        if (!empty($mat['file_materi']) && is_file($path)) {
            @unlink($path);
        }

        $db->table('materials')->where('material_id', (int) $materialId)->delete();

        $this->logDosenActivity(
            'DELETE_MATERIAL',
            "Menghapus modul materi \"{$mat['judul_materi']}\" dari mata kuliah \"{$mat['nama_mata_kuliah']}\"."
        );

        return redirect()->back()->with('success', 'Materi "' . $mat['judul_materi'] . '" berhasil dihapus.');
    }

    public function assignments()
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');
        $this->ensureAssignmentColumns($db);

        $courses = $db->table('courses')
            ->where('dosen_id', $uid)
            ->where('UPPER(status) !=', 'ARCHIVED')
            ->orderBy('nama_mata_kuliah', 'ASC')
            ->get()->getResultArray();

        $assignments = $db->table('assignments')
            ->select('assignments.*, courses.nama_mata_kuliah, COUNT(submissions.submission_id) as total_kumpul')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->join('submissions', 'submissions.assignment_id = assignments.assignment_id', 'left')
            ->where('courses.dosen_id', $uid)
            ->groupBy('assignments.assignment_id')
            ->orderBy('assignments.assignment_id', 'DESC')
            ->get()->getResultArray();

        return view('dosen/assignments', [
            'title'       => 'Kelola Tugas - STACK',
            'courses'     => $courses,
            'assignments' => $assignments,
        ]);
    }

    public function storeAssignment()
    {
        $db         = \Config\Database::connect();
        $uid        = (int) session()->get('user_id');
        $courseId   = (int) $this->request->getPost('course_id');
        $judulTugas = trim((string) $this->request->getPost('judul_tugas'));
        $deskripsi  = trim((string) $this->request->getPost('deskripsi'));
        $linkRef    = trim((string) $this->request->getPost('link_referensi'));
        $rawDl      = trim((string) $this->request->getPost('deadline'));
        $deadline   = $rawDl !== '' ? date('Y-m-d H:i:s', strtotime($rawDl)) : null;

        if ($courseId <= 0 || $judulTugas === '') {
            return redirect()->back()->with('error', 'Mata kuliah dan judul tugas wajib diisi.');
        }

        $courseRow = $db->table('courses')
            ->where(['course_id' => $courseId, 'dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$courseRow) {
            return redirect()->back()->with('error', 'Mata kuliah tidak valid atau bukan kelas yang Anda ampu.');
        }

        $this->ensureAssignmentColumns($db);

        $fileLampiranName = null;
        $file = $this->request->getFile('file_lampiran');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid()) {
                return redirect()->back()->with('error', 'Lampiran gagal diunggah: ' . $file->getErrorString());
            }
            $dir = WRITEPATH . 'uploads/assignments';
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $fileLampiranName = $file->getRandomName();
            $file->move($dir, $fileLampiranName);
        }

        $insertData = [
            'course_id'      => $courseId,
            'judul_tugas'    => $judulTugas,
            'deskripsi'      => $deskripsi,
            'deadline'       => $deadline,
            'file_lampiran'  => $fileLampiranName,
            'link_referensi' => $linkRef !== '' ? $linkRef : null,
        ];

        if (!$db->table('assignments')->insert($insertData)) {
            $err = $db->error();
            return redirect()->back()->with('error', 'Gagal menyimpan tugas ke database: ' . ($err['message'] ?? 'Unknown DB error'));
        }

        $mkNama  = (string) ($courseRow['nama_mata_kuliah'] ?? 'Mata Kuliah');
        $dlLabel = $deadline ? date('d M Y, H:i', strtotime($deadline)) . ' WITA' : 'Sesuai jadwal kelas';

        $this->logDosenActivity(
            'CREATE_ASSIGNMENT',
            "Menerbitkan tugas \"{$judulTugas}\" pada mata kuliah \"{$mkNama}\" (Tenggat: {$dlLabel})."
        );

        try {
            $notifier = new TelegramNotifier();
            $notifier->syncIncomingUpdates();
            $totalMhsTerkirim = $notifier->notifyCourseStudents(
                $courseId,
                "Tugas Baru: {$judulTugas}",
                "Mata Kuliah: {$mkNama}\nTenggat Waktu (Deadline): {$dlLabel}\n\nDosen telah menerbitkan tugas baru. Anda juga akan mendapat pengingat otomatis pada H-1 sebelum tenggat berakhir.",
                'TUGAS_BARU',
                'mahasiswa/courses/detail/' . $courseId
            );

            if ($uid > 0) {
                $notifier->notifyUser(
                    $uid,
                    "Tugas Diterbitkan: {$judulTugas}",
                    "Mata Kuliah: {$mkNama}\nTenggat Waktu: {$dlLabel}\nPenerima Aktif Saat Ini: {$totalMhsTerkirim} mahasiswa terdaftar.",
                    'TUGAS_BARU',
                    'dosen/courses/detail/' . $courseId
                );
            }

            $notifier->triggerAutomaticDeadlineReminders();
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengirim notifikasi tugas baru: ' . $e->getMessage());
            return redirect()->to('dosen/assignments')->with('success', 'Tugas berhasil diterbitkan, namun notifikasi terkendala: ' . $e->getMessage());
        }

        return redirect()->to('dosen/assignments')->with('success', 'Tugas perkuliahan baru "' . $judulTugas . '" berhasil diterbitkan.');
    }

    public function updateAssignment($assignmentId)
    {
        $db  = \Config\Database::connect();
        $uid = (int) session()->get('user_id');
        $this->ensureAssignmentColumns($db);

        $assignment = $db->table('assignments')
            ->select('assignments.*, courses.nama_mata_kuliah')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where(['assignments.assignment_id' => (int) $assignmentId, 'courses.dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$assignment) {
            return redirect()->back()->with('error', 'Tugas tidak ditemukan atau bukan wewenang Anda.');
        }

        $courseId   = (int) $this->request->getPost('course_id');
        $judulTugas = trim((string) $this->request->getPost('judul_tugas'));
        $deskripsi  = trim((string) $this->request->getPost('deskripsi'));
        $linkRef    = trim((string) $this->request->getPost('link_referensi'));
        $rawDl      = trim((string) $this->request->getPost('deadline'));
        $deadline   = $rawDl !== '' ? date('Y-m-d H:i:s', strtotime($rawDl)) : null;

        if ($courseId <= 0 || $judulTugas === '') {
            return redirect()->back()->with('error', 'Mata kuliah dan judul tugas wajib diisi.');
        }

        $updateData = [
            'course_id'      => $courseId,
            'judul_tugas'    => $judulTugas,
            'deskripsi'      => $deskripsi,
            'deadline'       => $deadline,
            'link_referensi' => $linkRef !== '' ? $linkRef : null,
        ];

        $dir = WRITEPATH . 'uploads/assignments';
        if ($this->request->getPost('hapus_lampiran') === '1' && !empty($assignment['file_lampiran'])) {
            if (is_file($dir . '/' . $assignment['file_lampiran'])) {
                @unlink($dir . '/' . $assignment['file_lampiran']);
            }
            $updateData['file_lampiran'] = null;
        }

        $file = $this->request->getFile('file_lampiran');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid()) {
                return redirect()->back()->with('error', 'Lampiran gagal diunggah: ' . $file->getErrorString());
            }
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $newFileName = $file->getRandomName();
            if ($file->move($dir, $newFileName)) {
                if (!empty($assignment['file_lampiran']) && is_file($dir . '/' . $assignment['file_lampiran'])) {
                    @unlink($dir . '/' . $assignment['file_lampiran']);
                }
                $updateData['file_lampiran'] = $newFileName;
            }
        }

        $db->table('assignments')->where('assignment_id', (int) $assignmentId)->update($updateData);

        $this->logDosenActivity(
            'UPDATE_ASSIGNMENT',
            "Memperbarui tugas \"{$judulTugas}\" (ID: {$assignmentId})."
        );

        return redirect()->to('dosen/assignments')->with('success', 'Perubahan tugas "' . $judulTugas . '" berhasil disimpan.');
    }

    public function previewAssignmentAttachment($assignmentId)
    {
        $db  = \Config\Database::connect();
        $uid = (int) session()->get('user_id');

        $task = $db->table('assignments')
            ->select('assignments.*')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where(['assignments.assignment_id' => (int) $assignmentId, 'courses.dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$task || empty($task['file_lampiran'])) {
            return $this->response->setStatusCode(404, 'Lampiran tidak ditemukan.');
        }

        $path = WRITEPATH . 'uploads/assignments/' . $task['file_lampiran'];
        if (!is_file($path)) {
            return $this->response->setStatusCode(404, 'Berkas lampiran tidak ditemukan di server.');
        }

        if ($this->request->getGet('mode') === 'download') {
            return $this->response->download($path, null);
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($path) . '"')
            ->setBody(file_get_contents($path));
    }

    public function bulkDeleteAssignments()
    {
        $rawIds = trim((string) $this->request->getPost('assignment_ids'));
        $ids    = array_filter(array_map('intval', explode(',', $rawIds)));

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Tidak ada tugas yang dipilih.');
        }

        foreach ($ids as $id) {
            $this->deleteAssignment($id);
        }

        return redirect()->to('dosen/assignments')->with('success', count($ids) . ' tugas terpilih berhasil dihapus.');
    }

    public function bulkUpdateDeadline()
    {
        $db     = \Config\Database::connect();
        $uid    = (int) session()->get('user_id');
        $rawIds = trim((string) $this->request->getPost('assignment_ids'));
        $rawDl  = trim((string) $this->request->getPost('deadline'));
        $ids    = array_filter(array_map('intval', explode(',', $rawIds)));

        if (empty($ids) || $rawDl === '') {
            return redirect()->back()->with('error', 'Pilih minimal satu tugas dan tentukan tenggat waktu baru.');
        }

        $deadline = date('Y-m-d H:i:s', strtotime($rawDl));

        $owned = $db->table('assignments')
            ->select('assignments.assignment_id')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where('courses.dosen_id', $uid)
            ->whereIn('assignments.assignment_id', $ids)
            ->get()->getResultArray();

        $validIds = array_column($owned, 'assignment_id');
        if (!empty($validIds)) {
            $db->table('assignments')->whereIn('assignment_id', $validIds)->update([
                'deadline' => $deadline,
            ]);
        }

        return redirect()->to('dosen/assignments')->with('success', 'Tenggat waktu berhasil diperbarui untuk ' . count($validIds) . ' tugas.');
    }

    public function deleteAssignment($assignmentId)
    {
        $db  = \Config\Database::connect();
        $uid = (int) session()->get('user_id');

        $assignment = $db->table('assignments')
            ->select('assignments.*, courses.nama_mata_kuliah')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where(['assignments.assignment_id' => (int) $assignmentId, 'courses.dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$assignment) {
            return redirect()->back()->with('error', 'Tugas tidak ditemukan atau bukan wewenang Anda.');
        }

        $submissions = $db->table('submissions')
            ->where('assignment_id', (int) $assignmentId)
            ->get()->getResultArray();

        $totalSubDeleted = count($submissions);

        if (!empty($submissions)) {
            $subIds = array_column($submissions, 'submission_id');

            if ($db->tableExists('grades') && !empty($subIds)) {
                $db->table('grades')->whereIn('submission_id', $subIds)->delete();
            }

            foreach ($submissions as $sub) {
                $filePath = WRITEPATH . 'uploads/submissions/' . ($sub['file_submission'] ?? '');
                if (!empty($sub['file_submission']) && is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            $db->table('submissions')->where('assignment_id', (int) $assignmentId)->delete();
        }

        if (!empty($assignment['file_lampiran'])) {
            $attPath = WRITEPATH . 'uploads/assignments/' . $assignment['file_lampiran'];
            if (is_file($attPath)) {
                @unlink($attPath);
            }
        }

        $db->table('assignments')->where('assignment_id', (int) $assignmentId)->delete();

        $this->logDosenActivity(
            'DELETE_ASSIGNMENT',
            "Menghapus tugas \"{$assignment['judul_tugas']}\" pada mata kuliah \"{$assignment['nama_mata_kuliah']}\" ({$totalSubDeleted} pengumpulan ikut dihapus)."
        );

        return redirect()->back()->with('success', 'Tugas "' . $assignment['judul_tugas'] . '" beserta seluruh data pengumpulannya berhasil dihapus.');
    }

    public function grading()
    {
        $db          = \Config\Database::connect();
        $uid         = session()->get('user_id');
        $submissions = $db->table('submissions')
            ->select('submissions.*, users.nama as nama_mahasiswa, users.email, assignments.judul_tugas, courses.nama_mata_kuliah, grades.nilai, grades.catatan')
            ->join('users', 'users.user_id = submissions.mahasiswa_id')
            ->join('assignments', 'assignments.assignment_id = submissions.assignment_id')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->join('grades', 'grades.submission_id = submissions.submission_id', 'left')
            ->where('courses.dosen_id', $uid)
            ->orderBy('submissions.tanggal_kumpul', 'DESC')
            ->get()->getResultArray();

        return view('dosen/grading', [
            'title'       => 'Penilaian Tugas - STACK',
            'submissions' => $submissions,
        ]);
    }

    public function saveGrade($submissionId)
    {
        $db      = \Config\Database::connect();
        $dosenId = (int) session()->get('user_id');
        $nilai   = $this->request->getPost('nilai');
        $catatan = trim((string) $this->request->getPost('catatan'));

        $subInfo = $db->table('submissions')
            ->select('submissions.*, users.nama as nama_mahasiswa, assignments.judul_tugas, assignments.course_id, courses.nama_mata_kuliah')
            ->join('users', 'users.user_id = submissions.mahasiswa_id')
            ->join('assignments', 'assignments.assignment_id = submissions.assignment_id')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where('submissions.submission_id', (int) $submissionId)
            ->get()->getRowArray();

        if (!$subInfo) {
            return redirect()->back()->with('error', 'Data pengumpulan tugas tidak ditemukan.');
        }

        $gradeFields = $db->getFieldNames('grades');
        $gradeData   = [
            'nilai'   => $nilai,
            'catatan' => $catatan,
        ];

        if (in_array('dosen_id', $gradeFields, true)) {
            $gradeData['dosen_id'] = $dosenId;
        }

        $nowStr = date('Y-m-d H:i:s');
        if (in_array('tanggal_nilai', $gradeFields, true)) {
            $gradeData['tanggal_nilai'] = $nowStr;
        } elseif (in_array('updated_at', $gradeFields, true)) {
            $gradeData['updated_at'] = $nowStr;
        }

        $existing = $db->table('grades')->where('submission_id', (int) $submissionId)->get()->getRowArray();
        if ($existing) {
            $db->table('grades')->where('submission_id', (int) $submissionId)->update($gradeData);
            $this->logDosenActivity(
                'UPDATE_GRADE',
                "Memperbarui nilai tugas \"{$subInfo['judul_tugas']}\" untuk mahasiswa \"{$subInfo['nama_mahasiswa']}\" menjadi {$nilai} (MK: {$subInfo['nama_mata_kuliah']})."
            );
        } else {
            $gradeData['submission_id'] = (int) $submissionId;
            if (in_array('created_at', $gradeFields, true)) {
                $gradeData['created_at'] = $nowStr;
            }
            $db->table('grades')->insert($gradeData);
            $this->logDosenActivity(
                'CREATE_GRADE',
                "Memberikan nilai {$nilai} pada tugas \"{$subInfo['judul_tugas']}\" untuk mahasiswa \"{$subInfo['nama_mahasiswa']}\" (MK: {$subInfo['nama_mata_kuliah']})."
            );
        }

        $db->table('submissions')->where('submission_id', (int) $submissionId)->update([
            'status' => 'Dinilai',
        ]);

        try {
            $mhsId      = (int) ($subInfo['mahasiswa_id'] ?? 0);
            $judulTugas = (string) ($subInfo['judul_tugas'] ?? 'Tugas Perkuliahan');
            $mkNama     = (string) ($subInfo['nama_mata_kuliah'] ?? 'Mata Kuliah');
            $catatanTxt = $catatan !== '' ? $catatan : 'Tidak ada catatan tambahan.';

            if ($mhsId > 0) {
                $notifier = new TelegramNotifier();
                $notifier->notifyUser(
                    $mhsId,
                    "Nilai Tugas Keluar: {$judulTugas}",
                    "Mata Kuliah: {$mkNama}\nTugas: {$judulTugas}\nNilai Anda: {$nilai} / 100\nCatatan Dosen: {$catatanTxt}\n\nSilakan buka menu Nilai atau Detail Tugas di aplikasi STACK untuk melihat rincian evaluasi.",
                    'INFO',
                    'mahasiswa/assignments/detail/' . $subInfo['assignment_id']
                );
            }
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengirim notifikasi penilaian ke mahasiswa: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Nilai evaluasi berhasil disimpan dan notifikasi dikirim ke mahasiswa.');
    }

    public function previewSubmission($submissionId)
    {
        $db  = \Config\Database::connect();
        $uid = session()->get('user_id');

        $sub = $db->table('submissions')
            ->select('submissions.*')
            ->join('assignments', 'assignments.assignment_id = submissions.assignment_id')
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where(['submissions.submission_id' => $submissionId, 'courses.dosen_id' => $uid])
            ->get()->getRowArray();

        if (!$sub || empty($sub['file_submission'])) {
            return $this->response->setStatusCode(404, 'Data pengumpulan tidak ditemukan.');
        }

        $path = WRITEPATH . 'uploads/submissions/' . $sub['file_submission'];
        if (!is_file($path)) {
            return $this->response->setStatusCode(404, 'Berkas fisik jawaban tidak ditemukan di server.');
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($path) . '"')
            ->setBody(file_get_contents($path));
    }

    public function downloadSubmission($submissionId)
    {
        $db  = \Config\Database::connect();
        $sub = $db->table('submissions')->where('submission_id', $submissionId)->get()->getRowArray();

        if (!$sub || empty($sub['file_submission'])) {
            return redirect()->back()->with('error', 'Data pengumpulan tidak ditemukan.');
        }

        $path = WRITEPATH . 'uploads/submissions/' . $sub['file_submission'];
        if (!is_file($path)) {
            return redirect()->back()->with('error', 'Berkas jawaban fisik belum tersedia di server.');
        }

        return $this->response->download($path, null);
    }

    // =========================================================================
    // MODUL TUGAS AKHIR & SIDANG DOSEN (COMING SOON)
    // =========================================================================

    public function availability()
    {
        return view('dosen/coming_soon', [
            'title' => 'Ketersediaan Bimbingan (Coming Soon) - STACK',
            'fitur' => 'Ketersediaan Bimbingan Tugas Akhir',
            'icon'  => 'bi-calendar-plus',
        ]);
    }

    public function bimbingan()
    {
        return view('dosen/coming_soon', [
            'title' => 'Antrean & Riwayat Bimbingan TA (Coming Soon) - STACK',
            'fitur' => 'Antrean & Riwayat Bimbingan Tugas Akhir',
            'icon'  => 'bi-chat-square-text',
        ]);
    }

    public function seminarProposal()
    {
        return view('dosen/coming_soon', [
            'title' => 'Seminar Proposal (Coming Soon) - STACK',
            'fitur' => 'Seminar Proposal (Sempro)',
            'icon'  => 'bi-file-earmark-easel',
        ]);
    }

    public function seminarHasil()
    {
        return view('dosen/coming_soon', [
            'title' => 'Seminar Hasil (Coming Soon) - STACK',
            'fitur' => 'Seminar Hasil Penelitian (Semhas)',
            'icon'  => 'bi-clipboard-data',
        ]);
    }

    public function ujianSkripsi()
    {
        return view('dosen/coming_soon', [
            'title' => 'Ujian Skripsi / Sidang Akhir (Coming Soon) - STACK',
            'fitur' => 'Ujian Skripsi / Sidang Akhir',
            'icon'  => 'bi-mortarboard',
        ]);
    }

    public function jadwalSidang()
    {
        return view('dosen/coming_soon', [
            'title' => 'Jadwal Seminar & Sidang (Coming Soon) - STACK',
            'fitur' => 'Jadwal Seminar & Sidang',
            'icon'  => 'bi-calendar2-week',
        ]);
    }

    public function sidang()
    {
        return $this->jadwalSidang();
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

        return view('dosen/notifications', [
            'title'         => 'Notifikasi Dosen - STACK',
            'notifications' => $notifications,
        ]);
    }

    // =========================================================================
    // PROFIL & GANTI FOTO PROFIL DOSEN
    // =========================================================================

    public function profile()
    {
        $db   = \Config\Database::connect();
        $uid  = session()->get('user_id');
        $user = $db->table('users')->where('user_id', $uid)->get()->getRowArray();

        if (!$user) {
            return redirect()->to('logout');
        }

        return view('dosen/profile', [
            'title' => 'Profil Dosen - STACK',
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

        return redirect()->to('dosen/profile')->with('success', 'Foto profil berhasil diperbarui.');
    }
}