<?php

namespace App\Controllers;

class AdminController extends BaseController
{
    private function generateUniqueCourseCode($db): string
    {
        do {
            $code   = 'STK-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $exists = $db->table('courses')->where('kode_unik', $code)->countAllResults();
        } while ($exists > 0);

        return $code;
    }

    public function users()
    {
        $db    = \Config\Database::connect();
        $users = $db->table('users')->orderBy('user_id', 'DESC')->get()->getResultArray();

        return view('admin/users', [
            'title' => 'Data Pengguna & Akses - STACK',
            'users' => $users,
        ]);
    }

    public function storeUser()
    {
        $db    = \Config\Database::connect();
        $nama  = trim((string) $this->request->getPost('nama'));
        $email = trim((string) $this->request->getPost('email'));
        $role  = $this->request->getPost('role');

        if ($nama === '' || $email === '') {
            return redirect()->back()->with('error', 'Nama lengkap dan email wajib diisi.');
        }

        $exists = $db->table('users')->where('email', $email)->countAllResults();
        if ($exists > 0) {
            return redirect()->back()->with('error', 'Email "' . $email . '" sudah terdaftar pada akun lain.');
        }

        $fields = $db->getFieldNames('users');
        $data   = [
            'nama'             => $nama,
            'email'            => $email,
            'password'         => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'             => $role,
            'is_final_student' => ($role === 'Mahasiswa' && (string) $this->request->getPost('is_final_student') === '1') ? 1 : 0,
        ];

        if (in_array('status', $fields, true)) {
            $data['status'] = 'ACTIVE';
        } elseif (in_array('is_active', $fields, true)) {
            $data['is_active'] = 1;
        }

        $db->table('users')->insert($data);
        $this->logActivity('CREATE_USER', 'Menambahkan pengguna baru: ' . $data['nama'] . ' (' . $role . ')');

        return redirect()->back()->with('success', 'Pengguna baru "' . esc($nama) . '" berhasil ditambahkan.');
    }

    public function updateUser($userId)
    {
        $db   = \Config\Database::connect();
        $user = $db->table('users')->where('user_id', $userId)->get()->getRowArray();

        if (!$user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $nama  = trim((string) ($this->request->getPost('nama') ?? $user['nama']));
        $email = trim((string) ($this->request->getPost('email') ?? $user['email']));
        $role  = $this->request->getPost('role') ?? $user['role'];

        $emailUsed = $db->table('users')
            ->where('email', $email)
            ->where('user_id !=', $userId)
            ->countAllResults();

        if ($emailUsed > 0) {
            return redirect()->back()->with('error', 'Email "' . $email . '" sudah digunakan oleh pengguna lain.');
        }

        $data = [
            'nama'             => $nama,
            'email'            => $email,
            'role'             => $role,
            'is_final_student' => ($role === 'Mahasiswa' && (string) $this->request->getPost('is_final_student') === '1') ? 1 : 0,
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $db->table('users')->where('user_id', $userId)->update($data);
        $this->logActivity('UPDATE_USER', 'Memperbarui data pengguna ID #' . $userId . ' (' . $nama . ')');

        return redirect()->back()->with('success', 'Data pengguna "' . esc($nama) . '" berhasil diperbarui.');
    }

    public function toggleFinalStudent($userId)
    {
        $db   = \Config\Database::connect();
        $user = $db->table('users')->where('user_id', $userId)->get()->getRowArray();

        if (!$user || $user['role'] !== 'Mahasiswa') {
            return redirect()->back()->with('error', 'Data mahasiswa tidak valid.');
        }

        $newFlag = ((int) ($user['is_final_student'] ?? 0) === 1) ? 0 : 1;
        $db->table('users')->where('user_id', $userId)->update(['is_final_student' => $newFlag]);

        $statusLabel = $newFlag === 1 ? 'Mahasiswa Tingkat Akhir (Akses TA/Sidang Aktif)' : 'Mahasiswa Reguler';
        $this->logActivity('TOGGLE_FINAL_STUDENT', 'Mengubah status ' . $user['nama'] . ' menjadi ' . $statusLabel);

        return redirect()->back()->with('success', 'Status mahasiswa berhasil diubah menjadi ' . $statusLabel . '.');
    }

    public function toggleUserStatus($userId)
    {
        $db   = \Config\Database::connect();
        $user = $db->table('users')->where('user_id', $userId)->get()->getRowArray();

        if (!$user) {
            return redirect()->back()->with('error', 'Data pengguna tidak ditemukan.');
        }

        if ((int) $userId === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        if (array_key_exists('status', $user)) {
            $current   = strtoupper((string) ($user['status'] ?? 'ACTIVE'));
            $newStatus = ($current === 'ACTIVE' || $current === 'AKTIF') ? 'INACTIVE' : 'ACTIVE';
            $db->table('users')->where('user_id', $userId)->update(['status' => $newStatus]);
            $label = $newStatus === 'ACTIVE' ? 'diaktifkan' : 'dinonaktifkan';
        } elseif (array_key_exists('is_active', $user)) {
            $newFlag = ((int) ($user['is_active'] ?? 1) === 1) ? 0 : 1;
            $db->table('users')->where('user_id', $userId)->update(['is_active' => $newFlag]);
            $label = $newFlag === 1 ? 'diaktifkan' : 'dinonaktifkan';
        } else {
            $db->query("ALTER TABLE users ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'ACTIVE'");
            $db->table('users')->where('user_id', $userId)->update(['status' => 'INACTIVE']);
            $label = 'dinonaktifkan';
        }

        $this->logActivity('TOGGLE_USER_STATUS', 'Akun ' . $user['nama'] . ' berhasil ' . $label . '.');

        return redirect()->back()->with('success', 'Akun ' . esc($user['nama']) . ' berhasil ' . $label . '.');
    }

    public function bulkUserAction()
    {
        $db        = \Config\Database::connect();
        $rawIds    = (string) $this->request->getPost('user_ids');
        $action    = (string) $this->request->getPost('bulk_action');
        $currentId = (int) session()->get('user_id');

        $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $rawIds)))));

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu pengguna terlebih dahulu.');
        }

        $fields   = $db->getFieldNames('users');
        $berhasil = 0;

        foreach ($ids as $id) {
            $user = $db->table('users')->where('user_id', $id)->get()->getRowArray();
            if (!$user) {
                continue;
            }

            if ($action === 'activate' || $action === 'deactivate') {
                if ($id === $currentId && $action === 'deactivate') {
                    continue;
                }
                $isAct = ($action === 'activate');
                if (in_array('status', $fields, true)) {
                    $db->table('users')->where('user_id', $id)->update(['status' => $isAct ? 'ACTIVE' : 'INACTIVE']);
                } elseif (in_array('is_active', $fields, true)) {
                    $db->table('users')->where('user_id', $id)->update(['is_active' => $isAct ? 1 : 0]);
                }
                $berhasil++;
            } elseif ($action === 'grant_final' || $action === 'revoke_final') {
                if (($user['role'] ?? '') === 'Mahasiswa') {
                    $db->table('users')->where('user_id', $id)->update([
                        'is_final_student' => ($action === 'grant_final') ? 1 : 0,
                    ]);
                    $berhasil++;
                }
            }
        }

        $labelMap = [
            'activate'     => 'diaktifkan',
            'deactivate'   => 'dinonaktifkan',
            'grant_final'  => 'diberikan akses Mahasiswa Akhir',
            'revoke_final' => 'dikembalikan menjadi Mahasiswa Reguler',
        ];
        $ket = $labelMap[$action] ?? 'diperbarui';

        $this->logActivity('BULK_USER_ACTION', 'Aksi massal (' . $action . ') diterapkan pada ' . $berhasil . ' akun.');

        return redirect()->back()->with('success', $berhasil . ' akun pengguna berhasil ' . $ket . '.');
    }

    public function deleteUser($userId)
    {
        $db = \Config\Database::connect();
        $db->table('users')->where('user_id', $userId)->delete();
        $this->logActivity('DELETE_USER', 'Menghapus pengguna ID #' . $userId);

        return redirect()->back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function courses()
    {
        $db      = \Config\Database::connect();
        $courses = $db->table('courses')
            ->select('courses.*, users.nama as nama_dosen')
            ->join('users', 'users.user_id = courses.dosen_id', 'left')
            ->orderBy('courses.course_id', 'DESC')
            ->get()->getResultArray();

        $dosenList = $db->table('users')->where('role', 'Dosen')->get()->getResultArray();

        return view('admin/courses', [
            'title'      => 'Data Mata Kuliah - STACK',
            'courses'    => $courses,
            'dosen_list' => $dosenList,
        ]);
    }

    public function storeCourse()
    {
        $db     = \Config\Database::connect();
        $fields = $db->getFieldNames('courses');
        $namaMk = trim((string) $this->request->getPost('nama_mata_kuliah'));

        if ($namaMk === '') {
            return redirect()->back()->with('error', 'Nama mata kuliah wajib diisi.');
        }

        $data = [
            'nama_mata_kuliah' => $namaMk,
            'dosen_id'         => $this->request->getPost('dosen_id') ?: null,
            'status'           => 'ACTIVE',
        ];

        if (in_array('deskripsi', $fields, true)) {
            $data['deskripsi'] = trim((string) $this->request->getPost('deskripsi'));
        }
        if (in_array('kode_mk', $fields, true)) {
            $data['kode_mk'] = trim((string) $this->request->getPost('kode_mk'));
        }
        if (in_array('kode_unik', $fields, true)) {
            $data['kode_unik'] = $this->generateUniqueCourseCode($db);
        }

        $db->table('courses')->insert($data);
        $this->logActivity('CREATE_COURSE', 'Menambahkan mata kuliah: ' . $namaMk);

        return redirect()->back()->with('success', 'Mata kuliah "' . esc($namaMk) . '" berhasil ditambahkan.');
    }

    public function updateCourse($courseId)
    {
        $db     = \Config\Database::connect();
        $course = $db->table('courses')->where('course_id', $courseId)->get()->getRowArray();

        if (!$course) {
            return redirect()->back()->with('error', 'Data mata kuliah tidak ditemukan.');
        }

        $fields = $db->getFieldNames('courses');
        $data   = [
            'nama_mata_kuliah' => trim((string) ($this->request->getPost('nama_mata_kuliah') ?? $course['nama_mata_kuliah'])),
            'dosen_id'         => $this->request->getPost('dosen_id') ?: null,
        ];

        if (in_array('deskripsi', $fields, true)) {
            $data['deskripsi'] = trim((string) ($this->request->getPost('deskripsi') ?? $course['deskripsi']));
        }
        if (in_array('kode_mk', $fields, true)) {
            $data['kode_mk'] = trim((string) ($this->request->getPost('kode_mk') ?? ($course['kode_mk'] ?? '')));
        }
        if (in_array('kode_unik', $fields, true) && empty($course['kode_unik'])) {
            $data['kode_unik'] = $this->generateUniqueCourseCode($db);
        }

        $db->table('courses')->where('course_id', $courseId)->update($data);
        $this->logActivity('UPDATE_COURSE', 'Memperbarui mata kuliah ID #' . $courseId . ' (' . $data['nama_mata_kuliah'] . ')');

        return redirect()->back()->with('success', 'Data mata kuliah "' . esc($data['nama_mata_kuliah']) . '" berhasil diperbarui.');
    }

    public function archiveCourse($courseId)
    {
        $db     = \Config\Database::connect();
        $course = $db->table('courses')->where('course_id', $courseId)->get()->getRowArray();

        if (!$course) {
            return redirect()->back()->with('error', 'Data mata kuliah tidak ditemukan.');
        }

        $currentStatus = strtoupper((string) ($course['status'] ?? 'ACTIVE'));
        $newStatus     = ($currentStatus === 'ACTIVE') ? 'ARCHIVED' : 'ACTIVE';

        $db->table('courses')
            ->where('course_id', $courseId)
            ->update(['status' => $newStatus]);

        $pesan = ($newStatus === 'ARCHIVED')
            ? 'Mata kuliah "' . $course['nama_mata_kuliah'] . '" berhasil diarsipkan.'
            : 'Mata kuliah "' . $course['nama_mata_kuliah'] . '" berhasil diaktifkan kembali.';

        $this->logActivity('ARCHIVE_COURSE', $pesan);

        return redirect()->back()->with('success', $pesan);
    }

    public function toggleCourseStatus($courseId)
    {
        return $this->archiveCourse($courseId);
    }

    public function bulkCourseAction()
    {
        $db     = \Config\Database::connect();
        $rawIds = (string) $this->request->getPost('course_ids');
        $action = (string) $this->request->getPost('bulk_action');

        $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $rawIds)))));

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu mata kuliah terlebih dahulu.');
        }

        $newStatus = ($action === 'archive') ? 'ARCHIVED' : 'ACTIVE';
        $berhasil  = 0;

        foreach ($ids as $id) {
            $exists = $db->table('courses')->where('course_id', $id)->countAllResults();
            if ($exists > 0) {
                $db->table('courses')->where('course_id', $id)->update(['status' => $newStatus]);
                $berhasil++;
            }
        }

        $label = ($newStatus === 'ARCHIVED') ? 'diarsipkan' : 'diaktifkan kembali';
        $this->logActivity('BULK_COURSE_ACTION', $berhasil . ' mata kuliah berhasil ' . $label . '.');

        return redirect()->back()->with('success', $berhasil . ' mata kuliah berhasil ' . $label . '.');
    }

    // =========================================================================
    // MODUL PENETAPAN PEMBIMBING & JADWAL SIDANG ADMIN (COMING SOON)
    // =========================================================================

    public function pembimbing()
    {
        return view('admin/coming_soon', [
            'title' => 'Penetapan Pembimbing TA (Coming Soon) - STACK',
            'fitur' => 'Penetapan Pembimbing TA',
            'icon'  => 'bi-person-badge',
        ]);
    }

    public function storePembimbing()
    {
        return redirect()->to('admin/pembimbing')->with('error', 'Fitur Penetapan Pembimbing sedang dalam pengembangan (Coming Soon).');
    }

    public function sidang()
    {
        return view('admin/coming_soon', [
            'title' => 'Manajemen Jadwal Sidang (Coming Soon) - STACK',
            'fitur' => 'Manajemen Jadwal Sidang',
            'icon'  => 'bi-calendar-event',
        ]);
    }

    public function storeSidang()
    {
        return redirect()->to('admin/sidang')->with('error', 'Fitur Manajemen Jadwal Sidang sedang dalam pengembangan (Coming Soon).');
    }

    public function auditLogs()
    {
        $db   = \Config\Database::connect();
        $logs = [];

        if ($db->tableExists('audit_logs')) {
            try {
                $logs = $db->table('audit_logs')
                    ->select('audit_logs.*, users.nama as actor_name, users.role as actor_role')
                    ->join('users', 'users.user_id = audit_logs.actor_id', 'left')
                    ->get()->getResultArray();

                $logs = array_reverse($logs);
            } catch (\Throwable $e) {
                $logs = [];
            }
        }

        return view('admin/audit_logs', [
            'title'      => 'Audit & Log Aktivitas - STACK',
            'logs'       => $logs,
            'audit_logs' => $logs,
        ]);
    }

    public function exportAuditLogs()
    {
        $db   = \Config\Database::connect();
        $logs = [];

        if ($db->tableExists('audit_logs')) {
            try {
                $logs = $db->table('audit_logs')
                    ->select('audit_logs.*, users.nama as actor_name, users.role as actor_role')
                    ->join('users', 'users.user_id = audit_logs.actor_id', 'left')
                    ->get()->getResultArray();
                $logs = array_reverse($logs);
            } catch (\Throwable $e) {
                $logs = [];
            }
        }

        $timeKeys   = ['created_at', 'timestamp', 'tanggal', 'waktu', 'logged_at'];
        $actionKeys = ['action', 'aksi', 'event', 'activity_type', 'jenis_aksi'];
        $detailKeys = ['detail', 'description', 'keterangan', 'deskripsi', 'message', 'activity', 'log_detail', 'info'];

        $pickValue = static function (array $row, array $candidates, string $fallback = '-'): string {
            foreach ($candidates as $key) {
                if (isset($row[$key]) && trim((string) $row[$key]) !== '') {
                    return trim((string) $row[$key]);
                }
            }
            return $fallback;
        };

        $xmlEsc = static function (string $val): string {
            return htmlspecialchars($val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        };

        // Bangun file Excel XML Native (.xls) agar otomatis terpisah rapi per kolom di semua versi Excel
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" '
              . 'xmlns:o="urn:schemas-microsoft-com:office:office" '
              . 'xmlns:x="urn:schemas-microsoft-com:office:excel" '
              . 'xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' . "\n";

        $xml .= '<Styles>'
              . '<Style ss:ID="Header">'
              . '<Font ss:Bold="1" ss:Color="#FFFFFF" ss:Size="11"/>'
              . '<Interior ss:Color="#07513F" ss:Pattern="Solid"/>'
              . '<Alignment ss:Vertical="Center" ss:Horizontal="Left"/>'
              . '<Borders>'
              . '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#053B2E"/>'
              . '</Borders>'
              . '</Style>'
              . '<Style ss:ID="CellCenter">'
              . '<Alignment ss:Vertical="Center" ss:Horizontal="Center"/>'
              . '<Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders>'
              . '</Style>'
              . '<Style ss:ID="CellText">'
              . '<Alignment ss:Vertical="Center" ss:Horizontal="Left" ss:WrapText="1"/>'
              . '<Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders>'
              . '</Style>'
              . '</Styles>' . "\n";

        $xml .= '<Worksheet ss:Name="Audit Log STACK">' . "\n";
        $xml .= '<Table>' . "\n";
        $xml .= '<Column ss:Width="45"/>'
              . '<Column ss:Width="135"/>'
              . '<Column ss:Width="165"/>'
              . '<Column ss:Width="95"/>'
              . '<Column ss:Width="165"/>'
              . '<Column ss:Width="360"/>' . "\n";

        // Baris Judul Kolom
        $headers = ['No', 'Waktu', 'Aktor', 'Peran', 'Kode Aksi', 'Detail Aktivitas'];
        $xml .= '<Row ss:Height="26">';
        foreach ($headers as $h) {
            $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">' . $xmlEsc($h) . '</Data></Cell>';
        }
        $xml .= '</Row>' . "\n";

        // Baris Data
        foreach ($logs as $idx => $log) {
            $waktu  = $pickValue($log, $timeKeys, '-');
            $aksi   = $pickValue($log, $actionKeys, 'SYSTEM_LOG');
            $detail = $pickValue($log, $detailKeys, '');

            if ($detail === '') {
                $ignoreKeys = ['id', 'log_id', 'audit_id', 'actor_id', 'user_id', 'actor_name', 'actor_role', 'ip_address', 'user_agent'];
                foreach ($log as $k => $v) {
                    if (!in_array($k, array_merge($timeKeys, $actionKeys, $ignoreKeys), true) && trim((string) $v) !== '') {
                        $detail = trim((string) $v);
                        break;
                    }
                }
            }

            $xml .= '<Row ss:Height="22">';
            $xml .= '<Cell ss:StyleID="CellCenter"><Data ss:Type="Number">' . ($idx + 1) . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="CellText"><Data ss:Type="String">' . $xmlEsc($waktu) . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="CellText"><Data ss:Type="String">' . $xmlEsc((string) ($log['actor_name'] ?? 'Sistem')) . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="CellText"><Data ss:Type="String">' . $xmlEsc((string) ($log['actor_role'] ?? 'System')) . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="CellText"><Data ss:Type="String">' . $xmlEsc($aksi) . '</Data></Cell>';
            $xml .= '<Cell ss:StyleID="CellText"><Data ss:Type="String">' . $xmlEsc($detail !== '' ? $detail : '-') . '</Data></Cell>';
            $xml .= '</Row>' . "\n";
        }

        $xml .= '</Table>' . "\n";
        $xml .= '</Worksheet>' . "\n";
        $xml .= '</Workbook>';

        $filename = 'audit_log_stack_' . date('Ymd_His') . '.xls';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($xml);
    }

    private function logActivity(string $action, string $detail): void
    {
        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('audit_logs')) {
                $db->table('audit_logs')->insert([
                    'actor_id'   => session()->get('user_id'),
                    'action'     => $action,
                    'detail'     => $detail,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        } catch (\Throwable $e) {
            // Abaikan jika skema log berbeda agar tidak mengganggu alur utama
        }
    }
}