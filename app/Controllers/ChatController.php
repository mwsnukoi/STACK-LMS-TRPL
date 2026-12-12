<?php

namespace App\Controllers;

class ChatController extends BaseController
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Makassar');
    }

    private function syncDatabaseTimezone($db): void
    {
        date_default_timezone_set('Asia/Makassar');
        try {
            $db->query("SET time_zone = '+08:00'");
        } catch (\Throwable $e) {
            // Abaikan jika driver database tidak mendukung SET time_zone
        }
    }

    private function getRolePrefix(): string
    {
        return (session()->get('role') === 'Dosen') ? 'dosen' : 'mahasiswa';
    }

    private function ensureChatTables($db): void
    {
        if (!$db->tableExists('conversations')) {
            $db->query("
                CREATE TABLE IF NOT EXISTS `conversations` (
                  `conversation_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `user_one_id` INT NOT NULL,
                  `user_two_id` INT NOT NULL,
                  `last_message_at` DATETIME NULL DEFAULT NULL,
                  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  PRIMARY KEY (`conversation_id`),
                  UNIQUE KEY `uniq_pair` (`user_one_id`, `user_two_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }

        if (!$db->tableExists('messages')) {
            $db->query("
                CREATE TABLE IF NOT EXISTS `messages` (
                  `message_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `conversation_id` INT UNSIGNED NOT NULL,
                  `sender_id` INT NOT NULL,
                  `message_text` TEXT NOT NULL,
                  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
                  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  PRIMARY KEY (`message_id`),
                  KEY `idx_conv_read` (`conversation_id`, `is_read`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }
    }

    private function getAcademicContacts($db, int $uid, string $role): array
    {
        $userFields = $db->getFieldNames('users');
        $selectCols = 'users.user_id, users.nama, users.email, users.role';
        if (in_array('foto', $userFields, true)) {
            $selectCols .= ', users.foto';
        }

        if ($role === 'Dosen') {
            $dosenCourses = $db->table('courses')
                ->select('course_id')
                ->where('dosen_id', $uid)
                ->where('status', 'ACTIVE')
                ->get()->getResultArray();

            $courseIds = array_values(array_unique(array_column($dosenCourses, 'course_id')));

            $mhsList = [];
            if (!empty($courseIds)) {
                $mhsList = $db->table('course_enrollments')
                    ->select($selectCols . ', GROUP_CONCAT(DISTINCT courses.nama_mata_kuliah SEPARATOR ", ") as konteks_kelas')
                    ->join('users', 'users.user_id = course_enrollments.mahasiswa_id')
                    ->join('courses', 'courses.course_id = course_enrollments.course_id')
                    ->whereIn('course_enrollments.course_id', $courseIds)
                    ->where('users.user_id !=', $uid)
                    ->where('users.role', 'Mahasiswa')
                    ->groupBy('users.user_id')
                    ->orderBy('users.nama', 'ASC')
                    ->get()->getResultArray();
            }

            $rekanDosen = $db->table('users')
                ->select($selectCols . ', "Rekan Dosen Program Studi" as konteks_kelas')
                ->where('role', 'Dosen')
                ->where('user_id !=', $uid)
                ->orderBy('nama', 'ASC')
                ->get()->getResultArray();

            return array_merge($mhsList, $rekanDosen);
        }

        $enrolledRows = $db->table('course_enrollments')
            ->select('course_id')
            ->where('mahasiswa_id', $uid)
            ->get()->getResultArray();

        $courseIds = array_values(array_unique(array_column($enrolledRows, 'course_id')));
        if (empty($courseIds)) {
            return [];
        }

        $dosenList = $db->table('courses')
            ->select($selectCols . ', GROUP_CONCAT(DISTINCT courses.nama_mata_kuliah SEPARATOR ", ") as konteks_kelas')
            ->join('users', 'users.user_id = courses.dosen_id')
            ->whereIn('courses.course_id', $courseIds)
            ->where('courses.status', 'ACTIVE')
            ->where('users.user_id !=', $uid)
            ->groupBy('users.user_id')
            ->orderBy('users.nama', 'ASC')
            ->get()->getResultArray();

        $temanList = $db->table('course_enrollments')
            ->select($selectCols . ', GROUP_CONCAT(DISTINCT courses.nama_mata_kuliah SEPARATOR ", ") as konteks_kelas')
            ->join('users', 'users.user_id = course_enrollments.mahasiswa_id')
            ->join('courses', 'courses.course_id = course_enrollments.course_id')
            ->whereIn('course_enrollments.course_id', $courseIds)
            ->where('courses.status', 'ACTIVE')
            ->where('users.user_id !=', $uid)
            ->where('users.role', 'Mahasiswa')
            ->groupBy('users.user_id')
            ->orderBy('users.nama', 'ASC')
            ->get()->getResultArray();

        return array_merge($dosenList, $temanList);
    }

    private function getOrCreateConversation($db, int $userA, int $userB): int
    {
        $u1 = min($userA, $userB);
        $u2 = max($userA, $userB);

        $existing = $db->table('conversations')
            ->where(['user_one_id' => $u1, 'user_two_id' => $u2])
            ->get()->getRowArray();

        if ($existing) {
            return (int) $existing['conversation_id'];
        }

        $now = date('Y-m-d H:i:s');
        $db->table('conversations')->insert([
            'user_one_id'     => $u1,
            'user_two_id'     => $u2,
            'last_message_at' => $now,
            'created_at'      => $now,
        ]);

        return (int) $db->insertID();
    }

    public function index()
    {
        $db     = \Config\Database::connect();
        $uid    = (int) session()->get('user_id');
        $role   = (string) session()->get('role');
        $prefix = $this->getRolePrefix();

        $this->syncDatabaseTimezone($db);
        $this->ensureChatTables($db);

        $userFields = $db->getFieldNames('users');
        $hasFoto    = in_array('foto', $userFields, true);

        $rawConvs = $db->table('conversations')
            ->where('user_one_id', $uid)
            ->orWhere('user_two_id', $uid)
            ->orderBy('last_message_at', 'DESC')
            ->orderBy('conversation_id', 'DESC')
            ->get()->getResultArray();

        $conversations = [];
        foreach ($rawConvs as $conv) {
            $convId      = (int) $conv['conversation_id'];
            $partnerId   = ((int) $conv['user_one_id'] === $uid) ? (int) $conv['user_two_id'] : (int) $conv['user_one_id'];
            $partnerCols = 'user_id, nama, email, role' . ($hasFoto ? ', foto' : '');
            $partner     = $db->table('users')->select($partnerCols)->where('user_id', $partnerId)->get()->getRowArray();

            if (!$partner) {
                continue;
            }

            $lastMsg = $db->table('messages')
                ->where('conversation_id', $convId)
                ->orderBy('message_id', 'DESC')
                ->get()->getRowArray();

            $unreadCount = $db->table('messages')
                ->where('conversation_id', $convId)
                ->where('sender_id !=', $uid)
                ->where('is_read', 0)
                ->countAllResults();

            $conversations[] = [
                'conversation_id' => $convId,
                'partner'         => $partner,
                'last_message'    => $lastMsg['message_text'] ?? 'Mulai percakapan...',
                'last_sender_id'  => (int) ($lastMsg['sender_id'] ?? 0),
                'last_time'       => $lastMsg['created_at'] ?? ($conv['last_message_at'] ?? $conv['created_at']),
                'unread_count'    => $unreadCount,
            ];
        }

        $activeConvId   = (int) $this->request->getGet('c');
        $activeConv     = null;
        $activeMessages = [];

        if ($activeConvId === 0 && !empty($conversations)) {
            $activeConvId = (int) $conversations[0]['conversation_id'];
        }

        if ($activeConvId > 0) {
            foreach ($conversations as &$cItem) {
                if ((int) $cItem['conversation_id'] === $activeConvId) {
                    $activeConv = $cItem;

                    $db->table('messages')
                        ->where('conversation_id', $activeConvId)
                        ->where('sender_id !=', $uid)
                        ->where('is_read', 0)
                        ->update(['is_read' => 1]);

                    $cItem['unread_count'] = 0;

                    $activeMessages = $db->table('messages')
                        ->where('conversation_id', $activeConvId)
                        ->orderBy('message_id', 'ASC')
                        ->get()->getResultArray();
                    break;
                }
            }
            unset($cItem);
        }

        $contacts = $this->getAcademicContacts($db, $uid, $role);

        return view($prefix . '/chat', [
            'title'          => ($role === 'Dosen' ? 'Pesan & Konsultasi Mahasiswa - STACK' : 'Pesan & Konsultasi Privat - STACK'),
            'currentUserId'  => $uid,
            'conversations'  => $conversations,
            'activeConv'     => $activeConv,
            'activeMessages' => $activeMessages,
            'contacts'       => $contacts,
        ]);
    }

    public function startWith($targetUserId)
    {
        $db       = \Config\Database::connect();
        $uid      = (int) session()->get('user_id');
        $targetId = (int) $targetUserId;
        $prefix   = $this->getRolePrefix();

        $this->syncDatabaseTimezone($db);
        $this->ensureChatTables($db);

        if ($targetId <= 0 || $targetId === $uid) {
            return redirect()->to($prefix . '/chat')->with('error', 'Tujuan percakapan tidak valid.');
        }

        $targetUser = $db->table('users')->where('user_id', $targetId)->get()->getRowArray();
        if (!$targetUser || ($targetUser['role'] ?? '') === 'Admin') {
            return redirect()->to($prefix . '/chat')->with('error', 'Pengguna tidak tersedia untuk percakapan.');
        }

        $convId = $this->getOrCreateConversation($db, $uid, $targetId);

        return redirect()->to($prefix . '/chat?c=' . $convId);
    }

    public function fetchMessages($conversationId)
    {
        $db     = \Config\Database::connect();
        $uid    = (int) session()->get('user_id');
        $convId = (int) $conversationId;
        $lastId = (int) $this->request->getGet('last_id');

        $this->syncDatabaseTimezone($db);

        $conv = $db->table('conversations')
            ->where('conversation_id', $convId)
            ->groupStart()
                ->where('user_one_id', $uid)
                ->orWhere('user_two_id', $uid)
            ->groupEnd()
            ->get()->getRowArray();

        if (!$conv) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error']);
        }

        $db->table('messages')
            ->where('conversation_id', $convId)
            ->where('sender_id !=', $uid)
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        $query = $db->table('messages')
            ->where('conversation_id', $convId)
            ->orderBy('message_id', 'ASC');

        if ($lastId > 0) {
            $query->where('message_id >', $lastId);
        }

        $rows = $query->get()->getResultArray();
        $formatted = [];
        foreach ($rows as $r) {
            $ts = strtotime($r['created_at']);
            $formatted[] = [
                'message_id'   => (int) $r['message_id'],
                'sender_id'    => (int) $r['sender_id'],
                'is_mine'      => ((int) $r['sender_id'] === $uid),
                'message_text' => (string) $r['message_text'],
                'is_read'      => (int) $r['is_read'],
                'time'         => date('H:i', $ts),
                'created_iso'  => date('c', $ts),
                'date_label'   => date('d M Y', $ts),
            ];
        }

        return $this->response->setJSON([
            'status'   => 'ok',
            'messages' => $formatted,
            'csrf'     => csrf_hash(),
        ]);
    }

    public function sendMessage()
    {
        $db     = \Config\Database::connect();
        $uid    = (int) session()->get('user_id');
        $convId = (int) $this->request->getPost('conversation_id');
        $text   = trim((string) $this->request->getPost('message_text'));

        $this->syncDatabaseTimezone($db);

        if ($convId <= 0 || $text === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Pesan tidak boleh kosong.',
                'csrf'    => csrf_hash(),
            ]);
        }

        $conv = $db->table('conversations')
            ->where('conversation_id', $convId)
            ->groupStart()
                ->where('user_one_id', $uid)
                ->orWhere('user_two_id', $uid)
            ->groupEnd()
            ->get()->getRowArray();

        if (!$conv) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akses ruang obrolan ditolak.',
                'csrf'    => csrf_hash(),
            ]);
        }

        $now = date('Y-m-d H:i:s');
        $db->table('messages')->insert([
            'conversation_id' => $convId,
            'sender_id'       => $uid,
            'message_text'    => $text,
            'is_read'         => 0,
            'created_at'      => $now,
        ]);

        $newMsgId = (int) $db->insertID();

        $db->table('conversations')
            ->where('conversation_id', $convId)
            ->update(['last_message_at' => $now]);

        $ts = strtotime($now);

        return $this->response->setJSON([
            'status' => 'ok',
            'csrf'   => csrf_hash(),
            'data'   => [
                'message_id'   => $newMsgId,
                'sender_id'    => $uid,
                'is_mine'      => true,
                'message_text' => $text,
                'is_read'      => 0,
                'time'         => date('H:i', $ts),
                'created_iso'  => date('c', $ts),
                'date_label'   => date('d M Y', $ts),
            ],
        ]);
    }
}