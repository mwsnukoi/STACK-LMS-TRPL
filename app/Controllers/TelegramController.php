<?php

namespace App\Controllers;

use App\Libraries\TelegramNotifier;

class TelegramController extends BaseController
{
    public function generateLink()
    {
        $db       = \Config\Database::connect();
        $uid      = (int) session()->get('user_id');
        $role     = (string) session()->get('role');
        $redirect = ($role === 'Dosen') ? 'dosen/notifications' : 'mahasiswa/notifications';

        $notifier = new TelegramNotifier();
        $notifier->ensureColumns($db);

        if (!$notifier->isConfigured()) {
            return redirect()->to($redirect)->with('error', 'TELEGRAM_BOT_TOKEN dan TELEGRAM_BOT_USERNAME belum diisi di file .env.');
        }

        $token = bin2hex(random_bytes(16));
        $db->table('users')->where('user_id', $uid)->update([
            'telegram_token' => $token,
        ]);

        $botUrl = 'https://t.me/' . $notifier->getBotUsername() . '?start=' . $token;
        return redirect()->to($botUrl);
    }

    public function verifyConnection()
    {
        $role     = (string) session()->get('role');
        $redirect = ($role === 'Dosen') ? 'dosen/notifications' : 'mahasiswa/notifications';

        $notifier = new TelegramNotifier();
        $count    = $notifier->syncIncomingUpdates();

        if ($count > 0) {
            return redirect()->to($redirect)->with('success', 'Akun Telegram berhasil ditautkan! Pemberitahuan satu arah aktif.');
        }

        return redirect()->to($redirect)->with('error', 'Belum terdeteksi aktivasi baru. Pastikan Anda sudah klik tombol START pada bot di Telegram.');
    }

    public function testNotification()
    {
        $uid      = (int) session()->get('user_id');
        $role     = (string) session()->get('role');
        $redirect = ($role === 'Dosen') ? 'dosen/notifications' : 'mahasiswa/notifications';

        $notifier = new TelegramNotifier();
        $sent     = $notifier->notifyUser(
            $uid,
            'Uji Coba Notifikasi Telegram STACK',
            'Koneksi notifikasi satu arah Anda aktif. Anda akan menerima pemberitahuan tugas dan pengingat deadline secara real-time.',
            'INFO',
            $redirect
        );

        if ($sent) {
            return redirect()->to($redirect)->with('success', 'Notifikasi uji coba berhasil dikirim ke Telegram Anda!');
        }

        return redirect()->to($redirect)->with('error', 'Gagal mengirim notifikasi uji coba.');
    }

    public function disconnect()
    {
        $db       = \Config\Database::connect();
        $uid      = (int) session()->get('user_id');
        $role     = (string) session()->get('role');
        $redirect = ($role === 'Dosen') ? 'dosen/notifications' : 'mahasiswa/notifications';

        $db->table('users')->where('user_id', $uid)->update([
            'telegram_chat_id'  => null,
            'telegram_username' => null,
            'telegram_token'    => null,
        ]);

        return redirect()->to($redirect)->with('success', 'Tautan notifikasi Telegram berhasil diputuskan.');
    }
}