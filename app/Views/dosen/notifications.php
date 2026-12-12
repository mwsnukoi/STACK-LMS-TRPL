<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $db          = \Config\Database::connect();
    $uid         = (int) session()->get('user_id');
    $role        = (string) (session()->get('role') ?? 'Dosen');
    $userName    = (string) (session()->get('nama') ?? 'Dosen');
    $tgNotifier  = new \App\Libraries\TelegramNotifier();
    $tgNotifier->ensureColumns($db);

    $userRow     = $db->table('users')->where('user_id', $uid)->get()->getRowArray();
    $isConnected = !empty($userRow['telegram_chat_id']);
    $tgUsername  = (string) ($userRow['telegram_username'] ?? '');

    $botUsername  = $tgNotifier->getBotUsername();
    $previewToken = (string) ($userRow['telegram_token'] ?? '');
    if (!$isConnected && $previewToken === '' && $tgNotifier->isConfigured()) {
        $previewToken = bin2hex(random_bytes(16));
        $db->table('users')->where('user_id', $uid)->update(['telegram_token' => $previewToken]);
    }
    $deepLinkUrl = $botUsername !== '' ? "https://t.me/{$botUsername}?start={$previewToken}" : '#';
    $webLinkUrl  = $botUsername !== '' ? "https://web.telegram.org/k/#?tgaddr=" . urlencode("tg://resolve?domain={$botUsername}&start={$previewToken}") : '#';
    $qrImageUrl  = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($deepLinkUrl);

    $notifList = $notifications ?? [];
    if (empty($notifList) && $db->tableExists('notifications')) {
        $notifFields = $db->getFieldNames('notifications');
        $orderCol    = in_array('notification_id', $notifFields, true)
            ? 'notification_id'
            : (in_array('id', $notifFields, true) ? 'id' : $notifFields[0]);

        $notifList = $db->table('notifications')
            ->where('user_id', $uid)
            ->orderBy($orderCol, 'DESC')
            ->limit(50)
            ->get()->getResultArray();
    }
?>

<style>
    /* =========================================================================
       TELEGRAM HERO INTEGRATION CARD (SELARAS DENGAN PORTAL MAHASISWA)
       ========================================================================= */
    .tg-hero-shell {
        position: relative;
        border-radius: 20px;
        padding: 1.5rem;
        margin-bottom: 1.6rem;
        overflow: hidden;
        border: 1px solid #CBD5E1;
        background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 55%, #E0F2FE 100%);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }
    .tg-hero-shell.is-connected {
        border-color: #A7F3D0;
        background: linear-gradient(135deg, #064435 0%, #07513F 50%, #0A6E58 100%);
        color: #FFFFFF;
        box-shadow: 0 12px 28px rgba(7, 81, 63, 0.15);
    }
    .tg-hero-watermark {
        position: absolute;
        right: -20px;
        bottom: -30px;
        font-size: 9.5rem;
        line-height: 1;
        opacity: 0.06;
        pointer-events: none;
        transform: rotate(-12deg);
    }
    .tg-hero-shell.is-connected .tg-hero-watermark {
        color: #FFFFFF;
        opacity: 0.08;
    }

    .tg-brand-badge {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #0088CC 0%, #24A1DE 100%);
        color: #FFFFFF;
        font-size: 1.45rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(0, 136, 204, 0.25);
    }

    /* Live Status Pill */
    .status-live-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.26rem 0.72rem;
        border-radius: 999px;
        font-size: 0.71rem;
        font-weight: 700;
        max-width: 100%;
    }
    .status-live-pill.connected {
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(110, 231, 183, 0.45);
        color: #A7F3D0;
    }
    .status-live-pill.disconnected {
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: #475569;
    }
    .live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.28);
        flex-shrink: 0;
    }

    /* Feature Chips */
    .tg-feature-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-top: 0.75rem;
    }
    .tg-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.28rem 0.65rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.8);
        color: #1E293B;
        border: 1px solid rgba(203, 213, 225, 0.8);
    }
    .tg-hero-shell.is-connected .tg-chip {
        background: rgba(255, 255, 255, 0.12);
        color: #ECFDF5;
        border-color: rgba(255, 255, 255, 0.18);
    }

    /* Telegram Chat Bubble Preview */
    .tg-chat-preview-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        padding: 0.85rem 1rem;
        max-width: 330px;
        width: 100%;
    }
    .tg-bubble-sample {
        background: #FFFFFF;
        color: #0F172A;
        border-radius: 12px 12px 12px 4px;
        padding: 0.68rem 0.85rem;
        font-size: 0.75rem;
        line-height: 1.42;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Kotak QR & Tombol Connect */
    .tg-connect-box {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 0.9rem;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
        display: flex;
        align-items: center;
        gap: 0.9rem;
        width: 100%;
        max-width: 390px;
    }

    /* Tombol Aksi Telegram */
    .tg-connected-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.9rem;
    }
    .btn-tg-primary {
        background: linear-gradient(135deg, #0088CC 0%, #0099E6 100%);
        color: #FFFFFF;
        border: none;
        border-radius: 10px;
        padding: 0.48rem 0.95rem;
        min-height: 40px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0, 136, 204, 0.22);
        transition: all 0.18s ease;
    }
    .btn-tg-primary:hover {
        filter: brightness(1.06);
        color: #FFFFFF;
    }
    .btn-tg-glass-light {
        background: #FFFFFF;
        color: #07513F;
        border: none;
        border-radius: 10px;
        padding: 0.48rem 0.95rem;
        min-height: 40px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        transition: all 0.18s ease;
    }
    .btn-tg-glass-light:hover {
        background: #ECFDF5;
        color: #064435;
    }
    .btn-tg-glass-danger {
        background: rgba(239, 68, 68, 0.18);
        color: #FECACA;
        border: 1px solid rgba(252, 165, 165, 0.35);
        border-radius: 10px;
        padding: 0.48rem 0.9rem;
        min-height: 40px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.18s ease;
    }
    .btn-tg-glass-danger:hover {
        background: #DC2626;
        border-color: #DC2626;
        color: #FFFFFF;
    }

    /* =========================================================================
       FILTER PILLS & STREAM RIWAYAT NOTIFIKASI
       ========================================================================= */
    .notif-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.1rem;
        width: 100%;
    }
    .notif-filter-pills {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.4rem;
        max-width: 100%;
    }
    .notif-pill-btn {
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #475569;
        border-radius: 999px;
        padding: 0.36rem 0.82rem;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.16s ease;
    }
    .notif-pill-btn:hover {
        border-color: #CBD5E1;
        background: #F8FAFC;
        color: #0F172A;
    }
    .notif-pill-btn.active {
        background: #07513F;
        border-color: #07513F;
        color: #FFFFFF;
        box-shadow: 0 3px 10px rgba(7, 81, 63, 0.18);
    }

    .notif-stream-card {
        position: relative;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 15px;
        padding: 1rem 1.15rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        transition: all 0.18s ease;
        overflow: hidden;
    }
    .notif-stream-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--accent-stripe, #94A3B8);
    }
    .notif-stream-card:hover {
        border-color: #CBD5E1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        transform: translateY(-1px);
    }
    .notif-type-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .notif-card-body {
        min-width: 0;
        flex: 1 1 auto;
    }
    .notif-message-text {
        white-space: pre-line;
        line-height: 1.5;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    /* =========================================================================
       PERBAIKAN RESPONSIVE MOBILE (<= 767.98px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        .tg-hero-shell {
            padding: 1.1rem 0.95rem;
            border-radius: 16px;
            margin-bottom: 1.35rem;
        }
        .tg-hero-watermark {
            font-size: 6.5rem;
            right: -15px;
            bottom: -20px;
        }
        .tg-brand-badge {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            font-size: 1.25rem;
        }
        .tg-hero-head-row {
            gap: 0.65rem !important;
        }
        .tg-hero-title {
            font-size: 0.95rem !important;
            line-height: 1.3;
        }
        .tg-feature-chips {
            gap: 0.35rem;
            margin-top: 0.65rem;
        }
        .tg-chip {
            font-size: 0.68rem;
            padding: 0.25rem 0.58rem;
        }

        .tg-connected-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 0.45rem;
        }
        .tg-connected-actions form {
            width: 100%;
            display: block !important;
        }
        .btn-tg-glass-light,
        .btn-tg-glass-danger {
            width: 100%;
            min-height: 42px;
        }

        .tg-chat-preview-card {
            max-width: 100%;
            padding: 0.8rem;
        }

        .tg-connect-box {
            max-width: 100%;
            padding: 0.8rem;
            gap: 0.75rem;
        }
        .tg-qr-thumb img {
            width: 92px;
            height: 92px;
        }

        /* Filter Pills Rapi di Dalam Kotak (Wrap Aman Anti-Overflow) */
        .notif-toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 0.6rem;
            margin-bottom: 0.95rem;
        }
        .notif-filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.38rem;
            width: 100%;
        }
        .notif-pill-btn {
            padding: 0.35rem 0.75rem;
            font-size: 0.73rem;
        }

        /* Kartu Riwayat Notifikasi di Ponsel */
        .notif-stream-card {
            flex-direction: column;
            align-items: stretch;
            padding: 0.9rem 0.95rem 0.9rem 1.05rem;
            gap: 0.7rem;
            border-radius: 14px;
        }
        .notif-type-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            font-size: 1.05rem;
        }
        .notif-time-stamp {
            display: block;
            width: 100%;
            margin-top: 2px;
            font-size: 0.69rem !important;
        }
        .notif-time-dot {
            display: none;
        }
        .notif-stream-card .btn-open-notif {
            width: 100%;
            min-height: 38px;
            justify-content: center;
            background: #F8FAFC;
        }
    }

    @media (max-width: 400px) {
        .tg-connect-box {
            flex-direction: column;
            text-align: center;
        }
        .tg-connect-box .d-flex.flex-column {
            width: 100%;
        }
    }
</style>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <h4 class="page-sheet-title">Pusat Notifikasi &amp; Telegram</h4>
            <p class="text-muted small mb-0">
                Riwayat aktivitas kelas dan notifikasi otomatis Telegram saat tugas masuk atau bimbingan diajukan.
            </p>
        </div>
        <span class="badge bg-light text-muted border rounded-pill px-3 py-1 align-self-start align-self-md-center" style="font-size: 0.7rem;">
            <i class="bi bi-clock-history me-1"></i> Riwayat 30 hari
        </span>
    </div>

    <!-- ===================================================================== -->
    <!-- 1. TELEGRAM HERO INTEGRATION HUB                                      -->
    <!-- ===================================================================== -->
    <div class="tg-hero-shell <?= $isConnected ? 'is-connected' : '' ?>">
        <i class="bi bi-telegram tg-hero-watermark"></i>

        <div class="row g-3 align-items-center position-relative" style="z-index: 1;">
            <!-- KOLOM KIRI -->
            <div class="col-lg-7">
                <div class="d-flex align-items-start gap-3 tg-hero-head-row">
                    <div class="tg-brand-badge">
                        <i class="bi bi-telegram"></i>
                    </div>
                    <div style="min-width: 0; flex: 1 1 auto;">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                            <h5 class="fw-bold mb-0 tg-hero-title" style="font-size: 1.04rem;">
                                Bot Notifikasi STACK
                            </h5>
                            <?php if ($isConnected): ?>
                                <span class="status-live-pill connected">
                                    <span class="live-dot"></span>
                                    <span class="text-truncate">Terhubung (@<?= esc($tgUsername) ?>)</span>
                                </span>
                            <?php else: ?>
                                <span class="status-live-pill disconnected">
                                    <i class="bi bi-slash-circle text-muted"></i> Belum Terhubung
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if ($isConnected): ?>
                            <p class="small mb-2" style="color: rgba(255, 255, 255, 0.88); line-height: 1.55;">
                                Notifikasi otomatis aktif untuk <strong><?= esc($userName) ?></strong>. Laporan pengumpulan tugas mahasiswa dikirim langsung ke Telegram Anda.
                            </p>
                        <?php else: ?>
                            <p class="small text-muted mb-2" style="line-height: 1.55;">
                                Buka bot lewat <strong>Telegram Web</strong>, <strong>App Telegram</strong>, atau scan <strong>QR Code</strong>, tekan <strong>START</strong>, lalu klik <strong>Verifikasi Koneksi</strong>.
                            </p>
                        <?php endif; ?>

                        <!-- Chip Jenis Peringatan Dosen -->
                        <div class="tg-feature-chips">
                            <span class="tg-chip"><i class="bi bi-file-earmark-check"></i> Tugas Masuk</span>
                            <span class="tg-chip"><i class="bi bi-chat-square-text"></i> Bimbingan &amp; TA</span>
                            <span class="tg-chip"><i class="bi bi-bell"></i> Info Akademik</span>
                        </div>

                        <!-- Tombol Aksi Saat Sudah Terhubung -->
                        <?php if ($isConnected): ?>
                            <div class="tg-connected-actions">
                                <form action="<?= base_url('telegram/test') ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-tg-glass-light">
                                        <i class="bi bi-send-check-fill"></i>
                                        <span>Kirim Tes Pesan</span>
                                    </button>
                                </form>

                                <form action="<?= base_url('telegram/disconnect') ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                            class="btn-tg-glass-danger"
                                            data-confirm="Nonaktifkan notifikasi Telegram untuk akun dosen ini?"
                                            data-confirm-title="Putuskan Koneksi"
                                            data-confirm-ok="Ya, Putuskan"
                                            data-confirm-tone="danger"
                                            data-confirm-icon="bi-telegram">
                                        <i class="bi bi-x-circle"></i>
                                        <span>Putuskan</span>
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN -->
            <div class="col-lg-5 d-flex justify-content-lg-end">
                <?php if ($isConnected): ?>
                    <div class="tg-chat-preview-card">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="small fw-bold" style="color: #A7F3D0; font-size: 0.71rem;">
                                <i class="bi bi-telegram me-1"></i> Contoh Pesan
                            </span>
                            <span class="badge bg-white text-dark text-truncate" style="font-size: 0.63rem; max-width: 130px;">@<?= esc($botUsername ?: 'STACK_Bot') ?></span>
                        </div>
                        <div class="tg-bubble-sample">
                            <div class="fw-bold text-primary mb-1" style="font-size: 0.71rem;">
                                [👨‍🏫 DOSEN • <?= esc($userName) ?>]
                            </div>
                            <div class="fw-bold mb-1">
                                ✅ Tugas Baru Dikumpulkan
                            </div>
                            <div class="text-muted" style="font-size: 0.71rem;">
                                Mahasiswa telah mengunggah jawaban tugas pada kelas Anda. Klik untuk memeriksa dan memberi nilai.
                            </div>
                            <div class="text-end text-muted mt-1" style="font-size: 0.64rem;">
                                <?= date('H:i') ?> WITA ✓✓
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="tg-connect-box">
                        <div class="text-center flex-shrink-0 p-1 bg-light rounded-3 border tg-qr-thumb">
                            <img src="<?= esc($qrImageUrl) ?>" alt="QR Telegram" width="104" height="104" class="d-block rounded-2">
                            <span class="d-block text-muted mt-1" style="font-size: 0.64rem; font-weight: 700;">Scan QR</span>
                        </div>

                        <div class="d-flex flex-column gap-2 flex-grow-1" style="min-width: 0;">
                            <a href="<?= esc($webLinkUrl) ?>" target="_blank" class="btn-tg-primary">
                                <i class="bi bi-globe2"></i>
                                <span>Telegram Web</span>
                            </a>

                            <a href="<?= esc($deepLinkUrl) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-3 fw-bold" style="min-height: 38px; display: inline-flex; align-items: center; justify-content: center; gap: 6px; font-size: 0.79rem;">
                                <i class="bi bi-telegram"></i>
                                <span>App Telegram</span>
                            </a>

                            <a href="<?= base_url('telegram/verify') ?>" class="btn btn-sm btn-stack" style="min-height: 39px; font-size: 0.79rem;">
                                <i class="bi bi-check2-circle me-1"></i> Verifikasi Koneksi
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. FILTER KATEGORI & RIWAYAT PEMBERITAHUAN DOSEN                      -->
    <!-- ===================================================================== -->
    <div class="notif-toolbar">
        <div class="d-flex align-items-center gap-2">
            <h6 class="fw-bold mb-0" style="color: #0F172A;">Riwayat Pemberitahuan</h6>
            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 fw-bold" style="font-size: 0.72rem;" id="notifVisibleCounter">
                <?= count($notifList) ?>
            </span>
        </div>

        <?php if (!empty($notifList)): ?>
            <div class="notif-filter-pills" id="notifCategoryFilters">
                <button type="button" class="notif-pill-btn active" data-filter="ALL">Semua</button>
                <button type="button" class="notif-pill-btn" data-filter="SUBMIT">Pengumpulan Tugas</button>
                <button type="button" class="notif-pill-btn" data-filter="BIMBINGAN">Bimbingan &amp; TA</button>
                <button type="button" class="notif-pill-btn" data-filter="INFO">Info Sistem</button>
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($notifList)): ?>
        <div class="text-center py-5 text-muted bg-light rounded-4 border px-3">
            <i class="bi bi-bell-slash fs-1 d-block mb-2 opacity-50"></i>
            <h6 class="fw-bold text-dark mb-1">Belum Ada Notifikasi</h6>
            <p class="small mb-0">Pemberitahuan pengumpulan tugas mahasiswa dan aktivitas akademik akan muncul di sini.</p>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-2" id="notifStreamContainer">
            <?php foreach ($notifList as $n): ?>
                <?php
                    $tipeRaw    = strtoupper((string) ($n['tipe'] ?? ($n['type'] ?? 'INFO')));
                    $judulNotif = (string) ($n['judul'] ?? ($n['title'] ?? 'Pemberitahuan'));
                    $judulClean = trim((string) preg_replace('/\[H1-TUGAS-\d+\]/', '', $judulNotif));
                    $pesanNotif = (string) ($n['pesan'] ?? ($n['message'] ?? ($n['isi_pesan'] ?? '')));
                    $linkNotif  = (string) ($n['link'] ?? ($n['url'] ?? ''));

                    $rawTime = $n['created_at']
                        ?? ($n['tanggal']
                        ?? ($n['waktu_kirim']
                        ?? ($n['tanggal_kirim']
                        ?? ($n['updated_at'] ?? null))));
                    $timeFormatted = !empty($rawTime) ? date('d M Y, H:i', strtotime((string) $rawTime)) . ' WITA' : '';

                    $filterGroup = match ($tipeRaw) {
                        'SUBMIT'                        => 'SUBMIT',
                        'BIMBINGAN', 'SIDANG', 'TA'     => 'BIMBINGAN',
                        default                         => 'INFO',
                    };

                    $badgeBg = match ($tipeRaw) {
                        'SUBMIT'                    => 'bg-success-subtle text-success',
                        'BIMBINGAN', 'SIDANG', 'TA' => 'bg-primary-subtle text-primary',
                        'MATERI_BARU'               => 'bg-info-subtle text-info-emphasis',
                        'TUGAS_BARU'                => 'bg-primary-subtle text-primary',
                        'DEADLINE'                  => 'bg-warning-subtle text-warning-emphasis',
                        default                     => 'bg-secondary-subtle text-secondary',
                    };
                    $stripeColor = match ($tipeRaw) {
                        'SUBMIT'                    => '#10B981',
                        'BIMBINGAN', 'SIDANG', 'TA' => '#3B82F6',
                        'MATERI_BARU'               => '#0EA5E9',
                        'DEADLINE'                  => '#F59E0B',
                        default                     => '#64748B',
                    };
                    $iconCls = match ($tipeRaw) {
                        'SUBMIT'                    => 'bi-check2-circle',
                        'BIMBINGAN', 'SIDANG', 'TA' => 'bi-chat-square-text-fill',
                        'MATERI_BARU'               => 'bi-book-half',
                        'TUGAS_BARU'                => 'bi-journal-plus',
                        'DEADLINE'                  => 'bi-alarm-fill',
                        default                     => 'bi-bell-fill',
                    };
                    $tipeLabel = match ($tipeRaw) {
                        'SUBMIT'                    => 'Pengumpulan Tugas',
                        'BIMBINGAN', 'SIDANG', 'TA' => 'Bimbingan & TA',
                        'MATERI_BARU'               => 'Materi Perkuliahan',
                        'TUGAS_BARU'                => 'Penugasan',
                        'DEADLINE'                  => 'Tenggat Waktu',
                        default                     => 'Sistem',
                    };
                ?>
                <div class="notif-stream-card notif-filter-item"
                     data-type="<?= esc($filterGroup) ?>"
                     style="--accent-stripe: <?= $stripeColor ?>;">
                    <div class="d-flex align-items-start gap-2 gap-md-3" style="min-width: 0; flex: 1 1 auto;">
                        <div class="notif-type-icon <?= $badgeBg ?>">
                            <i class="bi <?= $iconCls ?>"></i>
                        </div>
                        <div class="notif-card-body">
                            <div class="d-flex align-items-center flex-wrap gap-1 gap-md-2 mb-1">
                                <span class="badge rounded-pill <?= $badgeBg ?>" style="font-size: 0.66rem;">
                                    <?= esc($tipeLabel) ?>
                                </span>
                                <span class="fw-bold" style="color: #0F172A; font-size: 0.89rem; line-height: 1.35;">
                                    <?= esc($judulClean) ?>
                                </span>
                                <?php if ($timeFormatted !== ''): ?>
                                    <span class="text-muted notif-time-stamp" style="font-size: 0.72rem;">
                                        <span class="notif-time-dot">• </span><?= esc($timeFormatted) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <p class="small text-muted notif-message-text mb-0">
                                <?= esc($pesanNotif) ?>
                            </p>
                        </div>
                    </div>

                    <?php if ($linkNotif !== ''): ?>
                        <a href="<?= base_url($linkNotif) ?>"
                           class="btn btn-sm btn-light border rounded-3 flex-shrink-0 btn-open-notif d-inline-flex align-items-center gap-1 px-3 fw-semibold"
                           style="min-height: 38px;">
                            <span>Periksa</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="emptyNotifCategoryNotice" class="text-center py-5 text-muted d-none">
            <p class="small mb-0">Tidak ada riwayat pemberitahuan pada kategori ini.</p>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('#notifCategoryFilters .notif-pill-btn');
    const notifItems    = Array.from(document.querySelectorAll('.notif-filter-item'));
    const counterBadge  = document.getElementById('notifVisibleCounter');
    const emptyNotice   = document.getElementById('emptyNotifCategoryNotice');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const selectedType = this.getAttribute('data-filter') || 'ALL';
            let visible = 0;

            notifItems.forEach(item => {
                const itemType = item.getAttribute('data-type') || 'INFO';
                if (selectedType === 'ALL' || itemType === selectedType) {
                    item.classList.remove('d-none');
                    visible++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (counterBadge) counterBadge.textContent = visible;
            if (emptyNotice) emptyNotice.classList.toggle('d-none', visible > 0);
        });
    });
});
</script>

<?= $this->endSection() ?>