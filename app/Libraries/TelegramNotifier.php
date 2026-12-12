<?php

namespace App\Libraries;

class TelegramNotifier
{
    private string $botToken;
    private string $botUsername;
    private string $lastError = '';

    public function __construct()
    {
        date_default_timezone_set('Asia/Makassar');
        $this->botToken    = trim((string) (env('TELEGRAM_BOT_TOKEN') ?? ''));
        $this->botUsername = ltrim(trim((string) (env('TELEGRAM_BOT_USERNAME') ?? '')), '@');
    }

    public function isConfigured(): bool
    {
        return $this->botToken !== '' && $this->botUsername !== '';
    }

    public function getBotUsername(): string
    {
        return $this->botUsername;
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }

    /**
     * Kirim pesan notifikasi satu arah ke Telegram
     */
    public function sendRawMessage(string $chatId, string $htmlMessage, ?string $actionUrl = null, string $actionLabel = 'Buka Aplikasi STACK'): bool
    {
        $this->lastError = '';

        if (!$this->isConfigured()) {
            $this->lastError = 'TELEGRAM_BOT_TOKEN atau TELEGRAM_BOT_USERNAME belum diisi di .env / Railway Variables';
            return false;
        }

        if (trim($chatId) === '') {
            $this->lastError = 'telegram_chat_id pengguna kosong';
            return false;
        }

        $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
        $payload = [
            'chat_id'                  => $chatId,
            'text'                     => $htmlMessage,
            'parse_mode'               => 'HTML',
            'disable_web_page_preview' => true,
        ];

        // Telegram API hanya mengizinkan inline_keyboard URL dengan HTTPS publik (bukan localhost/127.0.0.1)
        if ($actionUrl !== null && $actionUrl !== '' && preg_match('/^https:\/\/(?!localhost|127\.0\.0\.1)/i', $actionUrl)) {
            $payload['reply_markup'] = json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => $actionLabel, 'url' => $actionUrl],
                    ],
                ],
            ]);
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);
        $curlErr  = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            $this->lastError = 'cURL Error: ' . $curlErr;
            return false;
        }

        $decoded = json_decode($response, true);
        if ($httpCode !== 200 || empty($decoded['ok'])) {
            $this->lastError = 'Telegram API (' . $httpCode . '): ' . ($decoded['description'] ?? $response);
            return false;
        }

        return true;
    }

    /**
     * Hapus otomatis riwayat notifikasi internal web yang sudah lebih dari 30 hari (1 bulan).
     */
    public function purgeExpiredNotifications(int $days = 30): int
    {
        date_default_timezone_set('Asia/Makassar');
        $db = \Config\Database::connect();

        if (!$db->tableExists('notifications')) {
            return 0;
        }

        $notifFields = $db->getFieldNames('notifications');
        $dateCol     = '';
        foreach (['created_at', 'tanggal', 'waktu_kirim', 'tanggal_kirim', 'updated_at'] as $candidate) {
            if (in_array($candidate, $notifFields, true)) {
                $dateCol = $candidate;
                break;
            }
        }

        if ($dateCol === '') {
            return 0;
        }

        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        $db->table('notifications')
            ->where("{$dateCol} <", $cutoffDate)
            ->delete();

        return $db->affectedRows();
    }

    /**
     * Simpan riwayat notifikasi di web STACK & kirim notifikasi satu arah ke Telegram
     */
    public function notifyUser(int $userId, string $judul, string $pesan, string $tipe = 'INFO', ?string $link = null): bool
    {
        date_default_timezone_set('Asia/Makassar');
        $db = \Config\Database::connect();
        $this->ensureColumns($db);

        // 1. Selalu simpan ke tabel notifications web meskipun user belum menautkan Telegram
        if ($db->tableExists('notifications')) {
            $notifFields = $db->getFieldNames('notifications');
            $insertData  = ['user_id' => $userId];

            if (in_array('judul', $notifFields, true)) {
                $insertData['judul'] = $judul;
            } elseif (in_array('title', $notifFields, true)) {
                $insertData['title'] = $judul;
            }

            if (in_array('pesan', $notifFields, true)) {
                $insertData['pesan'] = $pesan;
            } elseif (in_array('message', $notifFields, true)) {
                $insertData['message'] = $pesan;
            } elseif (in_array('isi_pesan', $notifFields, true)) {
                $insertData['isi_pesan'] = $pesan;
            }

            if (in_array('tipe', $notifFields, true)) {
                $insertData['tipe'] = $tipe;
            } elseif (in_array('type', $notifFields, true)) {
                $insertData['type'] = $tipe;
            }

            if (in_array('link', $notifFields, true)) {
                $insertData['link'] = $link;
            } elseif (in_array('url', $notifFields, true)) {
                $insertData['url'] = $link;
            }

            if (in_array('is_read', $notifFields, true)) {
                $insertData['is_read'] = 0;
            }

            $nowStr = date('Y-m-d H:i:s');
            if (in_array('created_at', $notifFields, true)) {
                $insertData['created_at'] = $nowStr;
            } elseif (in_array('tanggal', $notifFields, true)) {
                $insertData['tanggal'] = $nowStr;
            }

            $db->table('notifications')->insert($insertData);
        }

        // 2. Kirim ke Telegram jika user sudah terhubung
        $user = $db->table('users')
            ->select('nama, role, telegram_chat_id')
            ->where('user_id', $userId)
            ->get()->getRowArray();

        if (!$user || empty($user['telegram_chat_id'])) {
            $this->lastError = 'Akun pengguna belum memiliki telegram_chat_id';
            return false;
        }

        $icon = match ($tipe) {
            'MATERI_BARU' => '📚',
            'TUGAS_BARU'  => '📘',
            'DEADLINE'    => '⏰',
            'SUBMIT'      => '✅',
            default       => '🔔',
        };

        $fullUrl      = $link ? base_url($link) : base_url('dashboard');
        $chatPath     = (($user['role'] ?? '') === 'Dosen') ? 'dosen/chat' : 'mahasiswa/chat';
        $chatUrl      = base_url($chatPath);
        $roleTag      = (($user['role'] ?? '') === 'Dosen') ? '👨‍🏫 AKUN DOSEN' : '🎓 AKUN MAHASISWA';
        $namaPenerima = htmlspecialchars((string) ($user['nama'] ?? ''), ENT_QUOTES, 'UTF-8');

        $tgText = "<b>[{$roleTag} • {$namaPenerima}]</b>\n"
                . "{$icon} <b>" . htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') . "</b>\n\n"
                . htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') . "\n\n"
                . "━━━━━━━━━━━━━━━━━━\n"
                . "<i>Bot ini hanya mengirimkan notifikasi otomatis (satu arah / no-reply). "
                . "Untuk berdiskusi, silakan buka menu Pesan Privat di aplikasi STACK ({$chatUrl}).</i>";

        return $this->sendRawMessage(
            (string) $user['telegram_chat_id'],
            $tgText,
            $fullUrl,
            'Buka di STACK'
        );
    }

    /**
     * Broadcast ke seluruh mahasiswa yang terdaftar pada mata kuliah tertentu
     */
    public function notifyCourseStudents(int $courseId, string $judul, string $pesan, string $tipe = 'INFO', ?string $link = null): int
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('course_enrollments')) {
            return 0;
        }

        $students = $db->table('course_enrollments')
            ->select('mahasiswa_id')
            ->where('course_id', $courseId)
            ->get()->getResultArray();

        $sent = 0;
        foreach ($students as $st) {
            $mhsId = (int) ($st['mahasiswa_id'] ?? 0);
            if ($mhsId > 0) {
                $this->notifyUser($mhsId, $judul, $pesan, $tipe, $link);
                $sent++;
            }
        }
        return $sent;
    }

    /**
     * Catat riwayat materi & tugas aktif ke menu Notifikasi saat mahasiswa baru bergabung ke kelas
     */
    public function syncCourseHistoryForNewStudent(int $mahasiswaId, int $courseId): void
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('notifications')) {
            return;
        }

        $course = $db->table('courses')->where('course_id', $courseId)->get()->getRowArray();
        $mkNama = (string) ($course['nama_mata_kuliah'] ?? 'Mata Kuliah');

        // Catat ringkasan materi yang sudah diunggah dosen di kelas ini
        if ($db->tableExists('materials')) {
            $materials = $db->table('materials')
                ->where('course_id', $courseId)
                ->orderBy('tanggal_upload', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            foreach ($materials as $mat) {
                $judul = (string) ($mat['judul_materi'] ?? 'Modul Materi');
                $waktu = !empty($mat['tanggal_upload']) ? date('d M Y, H:i', strtotime($mat['tanggal_upload'])) . ' WITA' : '-';
                $this->notifyUser(
                    $mahasiswaId,
                    "Materi Tersedia: {$judul}",
                    "Mata Kuliah: {$mkNama}\nDiunggah pada: {$waktu}\n\nDosen telah menyediakan modul materi di kelas ini. Silakan pelajari atau unduh berkasnya.",
                    'MATERI_BARU',
                    'mahasiswa/courses/detail/' . $courseId
                );
            }
        }

        // Catat ringkasan tugas yang sudah diterbitkan dosen di kelas ini
        if ($db->tableExists('assignments')) {
            $assignments = $db->table('assignments')
                ->where('course_id', $courseId)
                ->orderBy('deadline', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            foreach ($assignments as $task) {
                $judulTugas = (string) ($task['judul_tugas'] ?? 'Tugas Perkuliahan');
                $dlLabel    = !empty($task['deadline']) ? date('d M Y, H:i', strtotime($task['deadline'])) . ' WITA' : 'Sesuai jadwal kelas';
                $this->notifyUser(
                    $mahasiswaId,
                    "Tugas Kelas: {$judulTugas}",
                    "Mata Kuliah: {$mkNama}\nTenggat Waktu (Deadline): {$dlLabel}\n\nTerdapat tugas dari dosen pada mata kuliah ini. Segera periksa detail dan kumpulkan sebelum tenggat berakhir.",
                    'TUGAS_BARU',
                    'mahasiswa/courses/detail/' . $courseId
                );
            }
        }
    }

    /**
     * Mesin Otomatis Pengingat H-1 Deadline Tugas (24 Jam Sebelum Tenggat)
     */
    public function triggerAutomaticDeadlineReminders(): int
    {
        date_default_timezone_set('Asia/Makassar');
        $db = \Config\Database::connect();

        // Bersihkan otomatis notifikasi internal web yang sudah lewat 1 bulan (30 hari)
        $this->purgeExpiredNotifications(30);

        if (!$db->tableExists('assignments') || !$db->tableExists('notifications')) {
            return 0;
        }

        $assignFields = $db->getFieldNames('assignments');
        $dlCol = in_array('deadline', $assignFields, true)
            ? 'deadline'
            : (in_array('batas_waktu', $assignFields, true) ? 'batas_waktu' : '');

        if ($dlCol === '') {
            return 0;
        }

        $now       = time();
        $nowStr    = date('Y-m-d H:i:s', $now);
        $in24Hours = date('Y-m-d H:i:s', $now + 86400);

        $tasks = $db->table('assignments')
            ->select("assignments.*, courses.nama_mata_kuliah")
            ->join('courses', 'courses.course_id = assignments.course_id')
            ->where("assignments.{$dlCol} >", $nowStr)
            ->where("assignments.{$dlCol} <=", $in24Hours)
            ->get()->getResultArray();

        if (empty($tasks)) {
            return 0;
        }

        $notifFields = $db->getFieldNames('notifications');
        $titleCol    = in_array('judul', $notifFields, true) ? 'judul' : 'title';
        $typeCol     = in_array('tipe', $notifFields, true) ? 'tipe' : 'type';

        $remindedCount = 0;

        foreach ($tasks as $task) {
            $assignId   = (int) ($task['assignment_id'] ?? ($task['id'] ?? 0));
            $courseId   = (int) ($task['course_id'] ?? 0);
            $judulTugas = (string) ($task['judul_tugas'] ?? ($task['judul'] ?? 'Tugas Perkuliahan'));
            $mkNama     = (string) ($task['nama_mata_kuliah'] ?? 'Mata Kuliah');
            $dlRaw      = (string) $task[$dlCol];
            $dlLabel    = date('d M Y, H:i', strtotime($dlRaw)) . ' WITA';

            $students = $db->table('course_enrollments')
                ->select('mahasiswa_id')
                ->where('course_id', $courseId)
                ->get()->getResultArray();

            foreach ($students as $st) {
                $mhsId = (int) ($st['mahasiswa_id'] ?? 0);
                if ($mhsId <= 0) {
                    continue;
                }

                if ($db->tableExists('submissions')) {
                    $submitted = $db->table('submissions')
                        ->where(['assignment_id' => $assignId, 'mahasiswa_id' => $mhsId])
                        ->countAllResults() > 0;
                    if ($submitted) {
                        continue;
                    }
                }

                $marker = "[H1-TUGAS-{$assignId}]";
                $alreadySent = $db->table('notifications')
                    ->where('user_id', $mhsId)
                    ->where($typeCol, 'DEADLINE')
                    ->like($titleCol, $marker)
                    ->countAllResults() > 0;

                if ($alreadySent) {
                    continue;
                }

                $judul = "Pengingat H-1 Deadline: {$judulTugas} {$marker}";
                $pesan = "Mata Kuliah: {$mkNama}\n"
                       . "Tugas: {$judulTugas}\n"
                       . "Batas Pengumpulan: {$dlLabel} (Kurang dari 24 jam lagi)\n\n"
                       . "Segera unggah tugas Anda melalui aplikasi STACK sebelum waktu pengumpulan ditutup.";

                $this->notifyUser($mhsId, $judul, $pesan, 'DEADLINE', 'mahasiswa/courses/detail/' . $courseId);
                $remindedCount++;
            }
        }

        return $remindedCount;
    }

    /**
     * Sinkronisasi penautan akun & tolak pesan chat bebas yang masuk ke bot
     */
    public function syncIncomingUpdates(): int
    {
        if (!$this->isConfigured()) {
            return 0;
        }

        $delWhUrl = "https://api.telegram.org/bot{$this->botToken}/deleteWebhook";
        $chWh     = curl_init($delWhUrl);
        curl_setopt_array($chWh, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 5,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);
        curl_exec($chWh);
        curl_close($chWh);

        $url = "https://api.telegram.org/bot{$this->botToken}/getUpdates?limit=50";
        $ch  = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);
        $res = curl_exec($ch);
        curl_close($ch);

        if (!$res) {
            return 0;
        }

        $data = json_decode($res, true);
        if (empty($data['ok']) || empty($data['result'])) {
            return 0;
        }

        $db           = \Config\Database::connect();
        $this->ensureColumns($db);
        $linked       = 0;
        $lastUpdateId = 0;

        foreach ($data['result'] as $update) {
            $lastUpdateId = max($lastUpdateId, (int) ($update['update_id'] ?? 0));
            $msg          = $update['message'] ?? null;
            if (!$msg) {
                continue;
            }

            $text   = trim((string) ($msg['text'] ?? ''));
            $chatId = (string) ($msg['chat']['id'] ?? '');
            $tgUser = (string) ($msg['from']['username'] ?? ($msg['from']['first_name'] ?? 'Pengguna'));

            if ($chatId === '') {
                continue;
            }

            if (preg_match('/^\/start\s+([a-zA-Z0-9_-]{10,64})$/', $text, $m)) {
                $token = $m[1];
                $user  = $db->table('users')->where('telegram_token', $token)->get()->getRowArray();

                if ($user) {
                    $db->table('users')
                        ->where('user_id', (int) $user['user_id'])
                        ->update([
                            'telegram_chat_id'  => $chatId,
                            'telegram_username' => $tgUser,
                            'telegram_token'    => null,
                        ]);

                    $welcome = "🔔 <b>Notifikasi Akademik STACK Aktif</b>\n\n"
                             . "Halo <b>" . htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') . "</b> ({$user['role']}), akun Telegram Anda telah terhubung sebagai penerima pemberitahuan otomatis.\n\n"
                             . "<i>Catatan: Bot ini bersifat satu arah (no-reply). Gunakan menu Pesan di aplikasi STACK untuk berkomunikasi.</i>";

                    $this->sendRawMessage($chatId, $welcome, base_url('dashboard'), 'Buka Dashboard STACK');
                    $linked++;
                }
            } else {
                $noReplyNotice = "⛔ <b>Layanan Notifikasi Satu Arah</b>\n\n"
                               . "Bot ini tidak melayani percakapan atau balasan pesan. "
                               . "Silakan gunakan fitur <b>Pesan</b> di aplikasi STACK untuk menghubungi Dosen maupun Mahasiswa.";
                $this->sendRawMessage($chatId, $noReplyNotice, base_url('dashboard'), 'Buka Chat di STACK');
            }
        }

        if ($lastUpdateId > 0) {
            $ackUrl = "https://api.telegram.org/bot{$this->botToken}/getUpdates?offset=" . ($lastUpdateId + 1);
            $chAck  = curl_init($ackUrl);
            curl_setopt_array($chAck, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 5,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ]);
            curl_exec($chAck);
            curl_close($chAck);
        }

        return $linked;
    }

    public function ensureColumns($db): void
    {
        $fields = $db->getFieldNames('users');
        if (!in_array('telegram_chat_id', $fields, true)) {
            $db->query("ALTER TABLE `users` ADD COLUMN `telegram_chat_id` VARCHAR(64) NULL DEFAULT NULL");
        }
        if (!in_array('telegram_username', $fields, true)) {
            $db->query("ALTER TABLE `users` ADD COLUMN `telegram_username` VARCHAR(100) NULL DEFAULT NULL");
        }
        if (!in_array('telegram_token', $fields, true)) {
            $db->query("ALTER TABLE `users` ADD COLUMN `telegram_token` VARCHAR(64) NULL DEFAULT NULL");
        }
    }
}