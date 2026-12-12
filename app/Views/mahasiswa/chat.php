<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $uid         = (int) ($currentUserId ?? session()->get('user_id') ?? 0);
    $listConv    = $conversations ?? [];
    $active      = $activeConv ?? null;
    $messages    = $activeMessages ?? [];
    $listContact = $contacts ?? [];
    $activeId    = (int) ($active['conversation_id'] ?? 0);

    if (!function_exists('stackChatInitials')) {
        function stackChatInitials(string $name): string
        {
            $parts = preg_split('/\s+/', trim($name));
            $init  = '';
            foreach (array_slice($parts, 0, 2) as $p) {
                if ($p !== '') {
                    $init .= strtoupper(mb_substr($p, 0, 1));
                }
            }
            return $init !== '' ? $init : 'U';
        }
    }
?>

<style>
    /* =========================================================================
       LAYOUT UTAMA CHAT WORKSPACE (ANTI TUMPANG TINDIH & RESPONSIF)
       ========================================================================= */
    .stack-chat-wrapper {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: row;
        width: 100%;
        height: calc(100vh - 96px);
        height: calc(100dvh - 96px);
        min-height: 540px;
        max-height: 860px;
        overflow: hidden;
        position: relative;
    }

    /* =========================================================================
       PANEL KIRI: DAFTAR KONTAK & PERCAKAPAN
       ========================================================================= */
    .stack-chat-sidebar {
        width: 320px;
        min-width: 290px;
        max-width: 340px;
        flex-shrink: 0;
        border-right: 1px solid #E2E8F0;
        background: #FFFFFF;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }

    .stack-chat-sidebar-top {
        padding: 1.15rem 1.2rem 1rem;
        border-bottom: 1px solid #F1F5F9;
        background: #FFFFFF;
        flex-shrink: 0;
    }

    .stack-chat-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.9rem;
    }

    .btn-new-chat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #07513F;
        color: #FFFFFF;
        border: none;
        border-radius: 11px;
        padding: 0.48rem 0.9rem;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        transition: background 0.16s ease, transform 0.12s ease;
    }
    .btn-new-chat:hover {
        background: #0B8067;
        color: #FFFFFF;
    }
    .btn-new-chat:active {
        transform: scale(0.97);
    }

    .stack-search-box {
        position: relative;
        width: 100%;
    }
    .stack-search-box i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 0.85rem;
        pointer-events: none;
    }
    .stack-search-box input {
        width: 100%;
        height: 40px;
        background: #F8FAFC !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        padding: 0.45rem 0.85rem 0.45rem 2.25rem !important;
        font-size: 0.83rem !important;
        color: #1E293B !important;
    }
    .stack-search-box input:focus {
        background: #FFFFFF !important;
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.1) !important;
        outline: none;
    }

    .stack-conv-scroll {
        flex: 1 1 auto;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        padding: 0.65rem;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .stack-conv-card {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.75rem 0.85rem;
        border-radius: 14px;
        text-decoration: none;
        color: #1E293B;
        border: 1px solid transparent;
        transition: background 0.15s ease, border-color 0.15s ease;
        min-width: 0;
    }
    .stack-conv-card:hover {
        background: #F8FAFC;
        color: #1E293B;
    }
    .stack-conv-card.active {
        background: #EDF9F5;
        border-color: #BCE8DA;
    }

    .stack-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #07513F 0%, #0B8067 100%);
        color: #FFFFFF;
        font-weight: 800;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
        letter-spacing: 0.02em;
    }
    .stack-avatar.is-dosen {
        background: linear-gradient(135deg, #0F172A 0%, #07513F 100%);
    }
    .stack-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .stack-conv-info {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .stack-conv-row1 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .stack-conv-name {
        font-size: 0.87rem;
        font-weight: 700;
        color: #0F172A;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .stack-conv-time {
        font-size: 0.69rem;
        color: #94A3B8;
        font-weight: 600;
        flex-shrink: 0;
    }
    .stack-conv-row2 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .stack-conv-preview {
        font-size: 0.77rem;
        color: #64748B;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        flex: 1 1 auto;
        min-width: 0;
    }
    .stack-unread-pill {
        background: #0B8067;
        color: #FFFFFF;
        font-size: 0.68rem;
        font-weight: 700;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .role-chip-mini {
        display: inline-block;
        font-size: 0.63rem;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 6px;
        letter-spacing: 0.02em;
    }
    .role-chip-mini.dosen {
        background: #E2E8F0;
        color: #0F172A;
    }
    .role-chip-mini.mhs {
        background: #DDF3EC;
        color: #07513F;
    }

    /* =========================================================================
       PANEL KANAN: RUANG OBROLAN UTAMA
       ========================================================================= */
    .stack-chat-stage {
        flex: 1 1 auto;
        min-width: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        background: #F4F7F9;
        overflow: hidden;
    }

    .stack-stage-header {
        background: #FFFFFF;
        border-bottom: 1px solid #E2E8F0;
        padding: 0.85rem 1.35rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-shrink: 0;
        min-height: 68px;
    }

    .stack-stage-partner {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        min-width: 0;
        flex: 1 1 auto;
    }

    .btn-mobile-back-chat {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        color: #0F172A;
        display: none;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex-shrink: 0;
        font-size: 1.05rem;
        transition: background 0.15s ease;
    }
    .btn-mobile-back-chat:hover {
        background: #E2E8F0;
        color: #0F172A;
    }

    .stack-privacy-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #EDF9F5;
        border: 1px solid #BCE8DA;
        color: #07513F;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0.35rem 0.8rem;
        border-radius: 999px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* AREA STREAM GELEMBUNG PESAN */
    .stack-messages-stream {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        padding: 1.35rem 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        background-color: #F4F7F9;
        background-image: radial-gradient(#CBD5E1 0.7px, transparent 0.7px);
        background-size: 20px 20px;
    }

    .chat-date-separator {
        align-self: center;
        background: #E2E8F0;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.25rem 0.85rem;
        border-radius: 999px;
        margin: 0.35rem 0;
    }

    .bubble-group {
        display: flex;
        flex-direction: column;
        max-width: 72%;
        min-width: 76px;
    }
    .bubble-group.mine {
        align-self: flex-end;
        align-items: flex-end;
    }
    .bubble-group.theirs {
        align-self: flex-start;
        align-items: flex-start;
    }

    .bubble-box {
        padding: 0.72rem 1rem;
        border-radius: 16px;
        font-size: 0.88rem;
        line-height: 1.52;
        word-wrap: break-word;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }
    .bubble-group.mine .bubble-box {
        background: #07513F;
        color: #FFFFFF;
        border-bottom-right-radius: 4px;
    }
    .bubble-group.theirs .bubble-box {
        background: #FFFFFF;
        color: #1E293B;
        border: 1px solid #E2E8F0;
        border-bottom-left-radius: 4px;
    }

    .bubble-time {
        font-size: 0.68rem;
        color: #64748B;
        margin-top: 4px;
        padding: 0 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* FOOTER FORM INPUT PESAN */
    .stack-chat-composer {
        background: #FFFFFF;
        border-top: 1px solid #E2E8F0;
        padding: 0.85rem 1.25rem;
        padding-bottom: calc(0.85rem + env(safe-area-inset-bottom, 0px));
        flex-shrink: 0;
    }
    .composer-form-row {
        display: flex;
        align-items: flex-end;
        gap: 0.65rem;
        width: 100%;
    }
    .composer-textarea {
        flex: 1 1 auto;
        min-height: 44px;
        max-height: 120px;
        resize: none;
        background: #F8FAFC !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 14px !important;
        padding: 0.62rem 1rem !important;
        font-size: 0.88rem !important;
        line-height: 1.45 !important;
        color: #1E293B !important;
        overflow-y: auto;
    }
    .composer-textarea:focus {
        background: #FFFFFF !important;
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.12) !important;
    }
    .btn-send-bubble {
        width: 46px;
        height: 44px;
        border-radius: 13px;
        background: #07513F;
        color: #FFFFFF;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
        cursor: pointer;
        transition: background 0.16s ease, transform 0.12s ease;
    }
    .btn-send-bubble:hover {
        background: #0B8067;
    }
    .btn-send-bubble:active {
        transform: scale(0.96);
    }

    /* MODAL KONTAK BARU */
    .modal-contact-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        padding: 0.75rem 0.9rem;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        background: #FFFFFF;
        text-decoration: none;
        color: #1E293B;
        transition: all 0.15s ease;
    }
    .modal-contact-card:hover {
        border-color: #0B8067;
        background: #F4FBF8;
        color: #1E293B;
    }

    /* =========================================================================
       RESPONSIF TABLET & MOBILE (< 992px)
       ========================================================================= */
    @media (max-width: 991.98px) {
        .stack-chat-wrapper {
            height: calc(100dvh - 118px);
            min-height: 440px;
            max-height: none;
            border-radius: 18px;
        }
        .stack-chat-sidebar {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            border-right: none;
        }
        .stack-chat-wrapper.mobile-chat-open .stack-chat-sidebar {
            display: none;
        }
        .stack-chat-wrapper:not(.mobile-chat-open) .stack-chat-stage {
            display: none;
        }
        .btn-mobile-back-chat {
            display: inline-flex;
        }
        .bubble-group {
            max-width: 84%;
        }
        .stack-messages-stream {
            padding: 1rem;
        }
    }

    /* =========================================================================
       OPTIMASI KHUSUS LAYAR PONSEL (< 768px & < 576px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        .stack-chat-wrapper {
            height: calc(100dvh - 104px);
            min-height: 400px;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        }

        /* Header Sidebar Daftar Percakapan */
        .stack-chat-sidebar-top {
            padding: 0.95rem 1rem 0.85rem;
        }
        .stack-chat-title-row {
            margin-bottom: 0.75rem;
        }
        .btn-new-chat {
            min-height: 38px;
            padding: 0.42rem 0.85rem;
            font-size: 0.79rem;
            border-radius: 10px;
        }
        .stack-search-box input {
            font-size: 16px !important; /* Mencegah auto-zoom di iOS Safari */
            height: 42px;
            border-radius: 11px !important;
        }

        /* Kartu Item Daftar Percakapan Mobile */
        .stack-conv-scroll {
            padding: 0.55rem 0.65rem;
            gap: 6px;
        }
        .stack-conv-card {
            padding: 0.72rem 0.8rem;
            gap: 0.75rem;
            border-radius: 14px;
            background: #FAFCFC;
            border-color: #F1F5F9;
        }
        .stack-conv-card.active {
            background: #EDF9F5;
            border-color: #BCE8DA;
        }
        .stack-conv-card:active {
            background: #F1F5F9;
        }
        .stack-avatar {
            width: 42px;
            height: 42px;
            font-size: 0.86rem;
        }
        .stack-conv-name {
            font-size: 0.88rem;
        }
        .stack-conv-preview {
            font-size: 0.78rem;
        }

        /* Header Ruang Obrolan Mobile */
        .stack-stage-header {
            padding: 0.65rem 0.85rem;
            min-height: 60px;
            gap: 0.65rem;
        }
        .stack-stage-partner {
            gap: 0.6rem;
        }
        .btn-mobile-back-chat {
            width: 38px;
            height: 38px;
            border-radius: 10px;
        }
        .stack-stage-partner .stack-avatar {
            width: 38px;
            height: 38px;
            font-size: 0.82rem;
        }

        /* Area Stream Gelembung Pesan Mobile */
        .stack-messages-stream {
            padding: 0.85rem 0.8rem;
            gap: 0.65rem;
            background-size: 18px 18px;
        }
        .chat-date-separator {
            font-size: 0.67rem;
            padding: 0.22rem 0.75rem;
        }
        .bubble-group {
            max-width: 86%;
        }
        .bubble-box {
            padding: 0.65rem 0.9rem;
            font-size: 0.87rem;
            line-height: 1.48;
            border-radius: 15px;
        }
        .bubble-group.mine .bubble-box {
            border-bottom-right-radius: 4px;
        }
        .bubble-group.theirs .bubble-box {
            border-bottom-left-radius: 4px;
        }
        .bubble-time {
            font-size: 0.65rem;
        }

        /* Composer Input Pesan Mobile */
        .stack-chat-composer {
            padding: 0.6rem 0.75rem;
            padding-bottom: calc(0.6rem + env(safe-area-inset-bottom, 0px));
        }
        .composer-form-row {
            gap: 0.5rem;
        }
        .composer-textarea {
            font-size: 16px !important; /* Mencegah auto-zoom di iOS Safari */
            padding: 0.58rem 0.88rem !important;
            min-height: 44px;
            max-height: 110px;
            border-radius: 12px !important;
        }
        .btn-send-bubble {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 1rem;
        }

        /* Modal Kontak Baru Responsif di Mobile */
        #modalKontakBaru .modal-dialog {
            margin: 0.65rem;
            max-width: calc(100% - 1.3rem) !important;
        }
        #modalKontakBaru .modal-content {
            border-radius: 18px;
        }
        #modalKontakBaru .modal-header {
            padding: 0.85rem 1rem;
        }
        #modalKontakBaru .modal-body {
            padding: 0.85rem !important;
        }
        .modal-contact-card {
            padding: 0.68rem 0.78rem;
            gap: 0.65rem;
            border-radius: 13px;
        }
    }

    @media (max-width: 399.98px) {
        .stack-chat-wrapper {
            height: calc(100dvh - 96px);
            border-radius: 14px;
        }
        .bubble-group {
            max-width: 90%;
        }
        .stack-stage-header {
            padding: 0.55rem 0.65rem;
        }
    }
</style>

<div class="stack-chat-wrapper <?= ($active && service('request')->getGet('c')) ? 'mobile-chat-open' : '' ?>" id="stackChatWrapper">
    <!-- ===================================================================== -->
    <!-- PANEL KIRI: DAFTAR PERCAKAPAN                                         -->
    <!-- ===================================================================== -->
    <aside class="stack-chat-sidebar">
        <div class="stack-chat-sidebar-top">
            <div class="stack-chat-title-row">
                <div style="min-width: 0;">
                    <h6 class="fw-bold mb-0 text-truncate" style="color: #0F172A; font-size: 1rem;">Pesan Privat</h6>
                    <small class="text-muted d-block text-truncate" style="font-size: 0.73rem;">Dosen Pengampu &amp; Teman Sekelas</small>
                </div>

                <button type="button"
                        class="btn-new-chat"
                        data-bs-toggle="modal"
                        data-bs-target="#modalKontakBaru">
                    <i class="bi bi-pencil-square"></i>
                    <span>Baru</span>
                </button>
            </div>

            <div class="stack-search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="searchConvInput" placeholder="Cari nama dosen atau mahasiswa...">
            </div>
        </div>

        <div class="stack-conv-scroll" id="convListContainer">
            <?php if (empty($listConv)): ?>
                <div class="text-center my-auto px-3 py-4 text-muted">
                    <div class="mx-auto mb-2 d-flex align-items-center justify-content-center"
                         style="width: 54px; height: 54px; border-radius: 16px; background: #F1F5F9; color: #64748B; font-size: 1.4rem;">
                        <i class="bi bi-chat-square-dots"></i>
                    </div>
                    <p class="small fw-semibold text-dark mb-1">Belum Ada Percakapan</p>
                    <p class="small text-muted mb-3" style="font-size: 0.76rem;">
                        Mulai obrolan untuk berkonsultasi mengenai materi atau tugas perkuliahan.
                    </p>
                    <button type="button"
                            class="btn btn-sm btn-outline-success rounded-3 fw-semibold px-3"
                            style="min-height: 38px;"
                            data-bs-toggle="modal"
                            data-bs-target="#modalKontakBaru">
                        <i class="bi bi-plus-lg me-1"></i> Mulai Chat Baru
                    </button>
                </div>
            <?php else: ?>
                <?php foreach ($listConv as $item): ?>
                    <?php
                        $cId       = (int) $item['conversation_id'];
                        $p         = $item['partner'];
                        $pName     = (string) ($p['nama'] ?? 'Pengguna');
                        $pRole     = (string) ($p['role'] ?? 'Mahasiswa');
                        $pFoto     = (string) ($p['foto'] ?? '');
                        $hasPFoto  = $pFoto !== '' && is_file(FCPATH . 'uploads/profiles/' . $pFoto);
                        $isCurrent = ($cId === $activeId);
                        $unread    = (int) ($item['unread_count'] ?? 0);
                        $timeLabel = !empty($item['last_time']) ? date('H:i', strtotime($item['last_time'])) : '';
                    ?>
                    <a href="<?= base_url('mahasiswa/chat?c=' . $cId) ?>"
                       class="stack-conv-card conv-filter-item <?= $isCurrent ? 'active' : '' ?>"
                       data-name="<?= esc(strtolower($pName . ' ' . $pRole)) ?>">
                        <div class="stack-avatar <?= $pRole === 'Dosen' ? 'is-dosen' : '' ?>">
                            <?php if ($hasPFoto): ?>
                                <img src="<?= esc(base_url('uploads/profiles/' . $pFoto)) ?>" alt="PP">
                            <?php else: ?>
                                <?= esc(stackChatInitials($pName)) ?>
                            <?php endif; ?>
                        </div>

                        <div class="stack-conv-info">
                            <div class="stack-conv-row1">
                                <span class="stack-conv-name"><?= esc($pName) ?></span>
                                <span class="stack-conv-time"><?= esc($timeLabel) ?></span>
                            </div>

                            <div>
                                <span class="role-chip-mini <?= $pRole === 'Dosen' ? 'dosen' : 'mhs' ?>">
                                    <?= esc($pRole) ?>
                                </span>
                            </div>

                            <div class="stack-conv-row2">
                                <span class="stack-conv-preview">
                                    <?= ((int) ($item['last_sender_id'] ?? 0) === $uid) ? 'Anda: ' : '' ?><?= esc($item['last_message']) ?>
                                </span>
                                <?php if ($unread > 0): ?>
                                    <span class="stack-unread-pill"><?= $unread ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </aside>

    <!-- ===================================================================== -->
    <!-- PANEL KANAN: RUANG OBROLAN                                            -->
    <!-- ===================================================================== -->
    <section class="stack-chat-stage">
        <?php if (!$active): ?>
            <div class="m-auto text-center p-4" style="max-width: 420px;">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width: 74px; height: 74px; border-radius: 22px; background: #DDF3EC; color: #07513F; font-size: 2rem;">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color: #0F172A;">Ruang Pesan Privat STACK</h5>
                <p class="text-muted small mb-4" style="line-height: 1.6;">
                    Pilih percakapan di daftar sebelah kiri atau klik tombol di bawah untuk mulai berdiskusi dengan dosen pengampu maupun teman sekelas Anda.
                </p>
                <button type="button"
                        class="btn btn-stack px-4"
                        data-bs-toggle="modal"
                        data-bs-target="#modalKontakBaru">
                    <i class="bi bi-plus-circle me-2"></i> Pilih Dosen / Teman Sekelas
                </button>
            </div>
        <?php else: ?>
            <?php
                $partner      = $active['partner'];
                $partnerName  = (string) ($partner['nama'] ?? 'Pengguna');
                $partnerRole  = (string) ($partner['role'] ?? 'Mahasiswa');
                $partnerEmail = (string) ($partner['email'] ?? '');
                $partnerFoto  = (string) ($partner['foto'] ?? '');
                $hasActFoto   = $partnerFoto !== '' && is_file(FCPATH . 'uploads/profiles/' . $partnerFoto);
            ?>
            <!-- Header Lawan Bicara -->
            <header class="stack-stage-header">
                <div class="stack-stage-partner">
                    <a href="<?= base_url('mahasiswa/chat') ?>" class="btn-mobile-back-chat" title="Kembali ke Daftar Chat">
                        <i class="bi bi-arrow-left"></i>
                    </a>

                    <div class="stack-avatar <?= $partnerRole === 'Dosen' ? 'is-dosen' : '' ?>">
                        <?php if ($hasActFoto): ?>
                            <img src="<?= esc(base_url('uploads/profiles/' . $partnerFoto)) ?>" alt="PP">
                        <?php else: ?>
                            <?= esc(stackChatInitials($partnerName)) ?>
                        <?php endif; ?>
                    </div>

                    <div style="min-width: 0; flex: 1 1 auto;">
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="fw-bold mb-0 text-truncate" style="color: #0F172A; font-size: 0.94rem;">
                                <?= esc($partnerName) ?>
                            </h6>
                            <span class="role-chip-mini <?= $partnerRole === 'Dosen' ? 'dosen' : 'mhs' ?> flex-shrink-0">
                                <?= esc($partnerRole) ?>
                            </span>
                        </div>
                        <small class="text-muted d-block text-truncate" style="font-size: 0.73rem;">
                            <?= esc($partnerEmail) ?>
                        </small>
                    </div>
                </div>

                <div class="stack-privacy-badge d-none d-sm-inline-flex">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Obrolan Privat</span>
                </div>
            </header>

            <!-- Stream Pesan -->
            <div class="stack-messages-stream" id="chatMessagesBox">
                <?php if (empty($messages)): ?>
                    <div class="text-center my-auto p-3" id="emptyChatPlaceholder">
                        <div class="d-inline-block bg-white border rounded-4 px-4 py-3 shadow-sm" style="max-width: 340px;">
                            <i class="bi bi-chat-heart-fill text-success fs-3 d-block mb-1"></i>
                            <div class="small text-dark fw-semibold mb-1">Mulai Percakapan</div>
                            <div class="small text-muted" style="font-size: 0.76rem;">
                                Kirim pesan pertama Anda kepada <strong><?= esc($partnerName) ?></strong>.
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <?php $lastDate = ''; ?>
                    <?php foreach ($messages as $m): ?>
                        <?php
                            $isMine  = ((int) $m['sender_id'] === $uid);
                            $msgDate = date('d M Y', strtotime($m['created_at']));
                        ?>
                        <?php if ($msgDate !== $lastDate): ?>
                            <div class="chat-date-separator"><?= esc($msgDate) ?></div>
                            <?php $lastDate = $msgDate; ?>
                        <?php endif; ?>

                        <div class="bubble-group <?= $isMine ? 'mine' : 'theirs' ?>" data-msg-id="<?= (int) $m['message_id'] ?>">
                            <div class="bubble-box"><?= esc($m['message_text']) ?></div>
                            <div class="bubble-time">
                                <span><?= date('H:i', strtotime($m['created_at'])) ?></span>
                                <?php if ($isMine): ?>
                                    <i class="bi <?= (int) $m['is_read'] === 1 ? 'bi-check2-all text-success' : 'bi-check2' ?>"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Composer Input Pesan -->
            <footer class="stack-chat-composer">
                <form id="formSendChatMessage" class="composer-form-row">
                    <input type="hidden" id="csrfTokenInput" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <input type="hidden" id="activeConversationId" value="<?= $activeId ?>">

                    <textarea id="chatMessageInput"
                              rows="1"
                              class="form-control composer-textarea"
                              placeholder="Ketik pesan...."
                              required></textarea>

                    <button type="submit" id="btnSendChat" class="btn-send-bubble" title="Kirim Pesan">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </form>
            </footer>
        <?php endif; ?>
    </section>
</div>

<!-- ========================================================================= -->
<!-- MODAL: MULAI PERCAKAPAN BARU                                              -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalKontakBaru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 500px;">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title mb-0">
                    <i class="bi bi-person-plus-fill text-success me-2"></i>Mulai Percakapan Baru
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-3">
                <div class="stack-search-box mb-3">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchModalContactInput" placeholder="Cari nama dosen, mahasiswa, atau mata kuliah...">
                </div>

                <?php if (empty($listContact)): ?>
                    <div class="text-center py-4 text-muted small">
                        Anda belum tergabung ke mata kuliah mana pun, sehingga daftar dosen &amp; teman sekelas belum tersedia.
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2" id="modalContactList">
                        <?php foreach ($listContact as $ct): ?>
                            <?php
                                $ctId     = (int) $ct['user_id'];
                                $ctName   = (string) ($ct['nama'] ?? '-');
                                $ctRole   = (string) ($ct['role'] ?? 'Mahasiswa');
                                $ctKelas  = (string) ($ct['konteks_kelas'] ?? '');
                                $ctFoto   = (string) ($ct['foto'] ?? '');
                                $hasCtImg = $ctFoto !== '' && is_file(FCPATH . 'uploads/profiles/' . $ctFoto);
                            ?>
                            <a href="<?= base_url('mahasiswa/chat/with/' . $ctId) ?>"
                               class="modal-contact-card modal-contact-item"
                               data-search="<?= esc(strtolower($ctName . ' ' . $ctRole . ' ' . $ctKelas)) ?>">
                                <div class="d-flex align-items-center gap-2 gap-sm-3" style="min-width: 0; flex: 1 1 auto;">
                                    <div class="stack-avatar <?= $ctRole === 'Dosen' ? 'is-dosen' : '' ?>" style="width: 40px; height: 40px; font-size: 0.84rem;">
                                        <?php if ($hasCtImg): ?>
                                            <img src="<?= esc(base_url('uploads/profiles/' . $ctFoto)) ?>" alt="PP">
                                        <?php else: ?>
                                            <?= esc(stackChatInitials($ctName)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div style="min-width: 0; flex: 1 1 auto;">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="fw-bold small text-truncate"><?= esc($ctName) ?></span>
                                            <span class="role-chip-mini <?= $ctRole === 'Dosen' ? 'dosen' : 'mhs' ?> flex-shrink-0">
                                                <?= esc($ctRole) ?>
                                            </span>
                                        </div>
                                        <small class="text-muted d-block text-truncate" style="font-size: 0.73rem;">
                                            <i class="bi bi-book me-1"></i><?= esc($ctKelas) ?>
                                        </small>
                                    </div>
                                </div>

                                <span class="btn btn-sm btn-light border rounded-3 flex-shrink-0 d-inline-flex align-items-center justify-content-center"
                                      style="width: 36px; height: 36px;">
                                    <i class="bi bi-chat-dots text-success"></i>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchConvInput = document.getElementById('searchConvInput');
    if (searchConvInput) {
        searchConvInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('.conv-filter-item').forEach(el => {
                const hay = el.getAttribute('data-name') || '';
                el.classList.toggle('d-none', q !== '' && !hay.includes(q));
            });
        });
    }

    const searchModalInput = document.getElementById('searchModalContactInput');
    if (searchModalInput) {
        searchModalInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('.modal-contact-item').forEach(el => {
                const hay = el.getAttribute('data-search') || '';
                el.classList.toggle('d-none', q !== '' && !hay.includes(q));
            });
        });
    }

    const chatWrapper = document.getElementById('stackChatWrapper');
    const msgBox      = document.getElementById('chatMessagesBox');
    const formSend    = document.getElementById('formSendChatMessage');
    const msgInput    = document.getElementById('chatMessageInput');
    const convIdInput = document.getElementById('activeConversationId');
    const csrfInput   = document.getElementById('csrfTokenInput');

    if (!msgBox || !convIdInput) return;

    function scrollToBottom() {
        msgBox.scrollTop = msgBox.scrollHeight;
    }
    scrollToBottom();

    // Penyesuaian tinggi area obrolan saat keyboard virtual mobile muncul
    if (window.visualViewport && chatWrapper) {
        const adjustViewportHeight = () => {
            if (window.innerWidth <= 991.98) {
                const offsetTop = chatWrapper.getBoundingClientRect().top;
                const availHeight = window.visualViewport.height - Math.max(offsetTop, 0) - 10;
                if (availHeight > 260) {
                    chatWrapper.style.height = availHeight + 'px';
                }
                scrollToBottom();
            } else {
                chatWrapper.style.height = '';
            }
        };
        window.visualViewport.addEventListener('resize', adjustViewportHeight);
    }

    // Auto-resize textarea
    if (msgInput) {
        msgInput.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
        msgInput.addEventListener('focus', function () {
            setTimeout(scrollToBottom, 250);
        });
    }

    function getLastMessageId() {
        const rows = msgBox.querySelectorAll('.bubble-group[data-msg-id]');
        if (rows.length === 0) return 0;
        return parseInt(rows[rows.length - 1].getAttribute('data-msg-id') || '0', 10);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function appendMessageBubble(msg) {
        if (msgBox.querySelector(`.bubble-group[data-msg-id="${msg.message_id}"]`)) {
            return;
        }
        const emptyPh = document.getElementById('emptyChatPlaceholder');
        if (emptyPh) emptyPh.remove();

        const row = document.createElement('div');
        row.className = 'bubble-group ' + (msg.is_mine ? 'mine' : 'theirs');
        row.setAttribute('data-msg-id', msg.message_id);

        const checkIcon = msg.is_mine
            ? `<i class="bi ${msg.is_read == 1 ? 'bi-check2-all text-success' : 'bi-check2'}"></i>`
            : '';

        row.innerHTML = `
            <div class="bubble-box">${escapeHtml(msg.message_text)}</div>
            <div class="bubble-time"><span>${escapeHtml(msg.time)}</span> ${checkIcon}</div>
        `;

        msgBox.appendChild(row);
        scrollToBottom();
    }

    if (formSend && msgInput) {
        msgInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                formSend.dispatchEvent(new Event('submit'));
            }
        });

        formSend.addEventListener('submit', async function (e) {
            e.preventDefault();
            const text = msgInput.value.trim();
            if (!text) return;

            const btnSend = document.getElementById('btnSendChat');
            btnSend.disabled = true;

            const formData = new FormData();
            formData.append(csrfInput.name, csrfInput.value);
            formData.append('conversation_id', convIdInput.value);
            formData.append('message_text', text);

            try {
                const res  = await fetch('<?= base_url('mahasiswa/chat/send') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const json = await res.json();
                if (json.csrf) csrfInput.value = json.csrf;

                if (json.status === 'ok' && json.data) {
                    msgInput.value = '';
                    msgInput.style.height = 'auto';
                    appendMessageBubble(json.data);
                }
            } catch (err) {
                console.error('Gagal mengirim pesan:', err);
            } finally {
                btnSend.disabled = false;
                msgInput.focus();
            }
        });
    }

    const convId = convIdInput.value;
    setInterval(async function () {
        if (document.hidden) return;
        const lastId = getLastMessageId();
        try {
            const res  = await fetch(`<?= base_url('mahasiswa/chat/fetch') ?>/${convId}?last_id=${lastId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const json = await res.json();
            if (json.csrf) csrfInput.value = json.csrf;

            if (json.status === 'ok' && Array.isArray(json.messages)) {
                json.messages.forEach(m => appendMessageBubble(m));
            }
        } catch (err) {
            // Abaikan gangguan jaringan sementara
        }
    }, 3500);
});
</script>

<?= $this->endSection() ?>