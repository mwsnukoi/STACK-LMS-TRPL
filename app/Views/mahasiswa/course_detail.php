<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $totalMateri     = count($materials);
    $totalTugas      = count($assignments);
    $tugasSelesai    = 0;
    foreach ($assignments as $tItem) {
        if (!empty($tItem['submission_id'])) {
            $tugasSelesai++;
        }
    }

    $namaDosen       = (string) ($course['nama_dosen'] ?? 'Dosen Pengampu');
    $initials        = '';
    foreach (explode(' ', trim($namaDosen)) as $part) {
        if ($part !== '' && strlen($initials) < 2) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
    }
    if ($initials === '') {
        $initials = 'DS';
    }

    $hasCover = !empty($course['cover_image']) && is_file(FCPATH . 'uploads/courses/' . $course['cover_image']);
    $coverUrl = $hasCover ? base_url('uploads/courses/' . $course['cover_image']) : '';
?>

<style>
    .course-hero-banner {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        background: linear-gradient(135deg, #064435 0%, #07513F 48%, #0B8067 100%);
        color: #FFFFFF;
        padding: 1.75rem 2rem;
        margin-bottom: 1.65rem;
        box-shadow: 0 12px 28px rgba(7, 81, 63, 0.14);
    }
    .course-hero-banner::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -40px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.13) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }
    .course-hero-banner::after {
        content: '';
        position: absolute;
        bottom: -80px;
        left: 28%;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(167, 243, 208, 0.12) 0%, rgba(167, 243, 208, 0) 70%);
        pointer-events: none;
    }
    .course-hero-bg-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.14;
        mix-blend-mode: luminosity;
        pointer-events: none;
    }
    .course-hero-inner {
        position: relative;
        z-index: 2;
    }
    .btn-hero-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: rgba(255, 255, 255, 0.92);
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(6px);
        padding: 0.38rem 0.85rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .btn-hero-back:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
        transform: translateX(-2px);
    }
    .hero-code-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(209, 250, 229, 0.16);
        border: 1px solid rgba(167, 243, 208, 0.32);
        color: #D1FAE5;
        font-size: 0.73rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 0.3rem 0.75rem;
        border-radius: 8px;
    }
    .hero-course-title {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.25;
        color: #FFFFFF;
        margin: 0.65rem 0 0.5rem;
    }
    .hero-course-desc {
        color: rgba(255, 255, 255, 0.84);
        font-size: 0.88rem;
        line-height: 1.6;
        max-width: 680px;
        margin-bottom: 1.15rem;
    }
    .hero-lecturer-chip {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(0, 0, 0, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.14);
        padding: 0.42rem 0.9rem 0.42rem 0.48rem;
        border-radius: 999px;
        max-width: 100%;
    }
    .hero-lecturer-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #D1FAE5;
        color: #064435;
        font-size: 0.74rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .hero-stats-box {
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 1rem 1.2rem;
        min-width: 245px;
    }
    .hero-stat-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.42rem 0;
    }
    .hero-stat-item:not(:last-child) {
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    /* Segmented Tabs Modern */
    .course-segmented-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        padding: 5px;
        border-radius: 14px;
        margin-bottom: 1.5rem;
    }
    .course-segmented-tabs .nav-link {
        color: #475569;
        background: transparent;
        border: none;
        border-radius: 10px;
        font-size: 0.86rem;
        font-weight: 700;
        padding: 0.58rem 1.15rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.18s ease;
    }
    .course-segmented-tabs .nav-link:hover {
        color: #07513F;
        background: rgba(255, 255, 255, 0.6);
    }
    .course-segmented-tabs .nav-link.active {
        background-color: #FFFFFF;
        color: #07513F;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    .course-segmented-tabs .tab-count-pill {
        background: #E2E8F0;
        color: #334155;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .course-segmented-tabs .nav-link.active .tab-count-pill {
        background: #DDF3EC;
        color: #07513F;
    }

    /* Kartu Item Materi & Tugas */
    .mhs-stream-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        padding: 1.15rem 1.25rem;
        cursor: pointer;
        transition: all 0.22s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .mhs-stream-card:hover {
        border-color: #07513F;
        background: #FAFFFE;
        box-shadow: 0 12px 26px rgba(7, 81, 63, 0.08);
        transform: translateY(-2px);
    }
    .mhs-stream-info {
        display: flex;
        align-items: flex-start;
        gap: 0.9rem;
        min-width: 0;
        flex: 1 1 320px;
    }
    .mhs-stream-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #E6F4F0 0%, #D1EDE5 100%);
        color: #07513F;
        font-size: 1.35rem;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mhs-stream-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    /* =========================================================================
       FULL-SCREEN LMS VIEWER MODAL
       ========================================================================= */
    .lms-fullscreen-modal .modal-dialog {
        width: 100vw;
        max-width: none;
        height: 100dvh;
        margin: 0;
    }
    .lms-fullscreen-modal .modal-content {
        height: 100dvh;
        border: 0;
        border-radius: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .lms-fullscreen-modal .modal-header {
        background: #0F172A;
        color: #FFFFFF;
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        padding: 0.7rem 1.25rem;
        min-height: 64px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
    }
    .lms-header-left {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        min-width: 0;
        flex: 1 1 auto;
    }
    .btn-modal-back-pro {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 42px;
        padding: 0.45rem 1.05rem;
        border-radius: 11px;
        background: #FFFFFF;
        border: 1px solid #FFFFFF;
        color: #0F172A;
        font-size: 0.84rem;
        font-weight: 800;
        cursor: pointer;
        flex-shrink: 0;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.25);
        transition: all 0.16s ease;
    }
    .btn-modal-back-pro:hover {
        background: #E2E8F0;
        color: #0F172A;
        transform: translateX(-2px);
    }
    .lms-header-divider {
        width: 1px;
        height: 26px;
        background: rgba(255, 255, 255, 0.22);
        flex-shrink: 0;
    }
    .lms-header-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.65rem;
        flex-shrink: 0;
    }
    .btn-modal-primary-pro {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 42px;
        padding: 0.45rem 1.15rem;
        border-radius: 11px;
        background: #10B981;
        border: 1px solid #059669;
        color: #FFFFFF;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.18s ease;
    }
    .btn-modal-primary-pro:hover {
        background: #059669;
        color: #FFFFFF;
    }
    .lms-fullscreen-modal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        background: #F1F5F9;
        padding: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .lms-split-layout {
        flex: 1 1 auto;
        min-height: 0;
        width: 100%;
        height: 100%;
        display: grid;
        grid-template-columns: 360px 1fr;
    }
    .lms-sidebar-pane {
        background: #FFFFFF;
        border-right: 1px solid #E2E8F0;
        padding: 1.35rem;
        overflow-y: auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .lms-viewer-stage {
        background: #1E293B;
        width: 100%;
        height: 100%;
        min-height: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .lms-viewer-stage iframe {
        width: 100%;
        height: 100%;
        flex: 1 1 auto;
        border: none;
        display: block;
        background: #FFFFFF;
    }
    .lms-viewer-stage video {
        width: 100%;
        height: 100%;
        max-height: 100%;
        background: #000000;
    }
    .lms-rich-text-box {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 1rem 1.15rem;
        font-size: 0.9rem;
        line-height: 1.65;
        color: #1E293B;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .lms-rich-text-box a {
        color: #07513F;
        font-weight: 700;
        text-decoration: underline;
    }

    @media (max-width: 991.98px) {
        .lms-fullscreen-modal .modal-body {
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        .lms-split-layout {
            display: flex;
            flex-direction: column;
            height: auto;
            min-height: 100%;
        }
        .lms-sidebar-pane {
            border-right: none;
            border-bottom: 1px solid #E2E8F0;
            overflow-y: visible;
            flex: 0 0 auto;
            padding: 1.15rem;
        }
        .lms-viewer-stage {
            flex: 1 0 auto;
            width: 100%;
            height: 65dvh;
            min-height: 380px;
        }
    }

    /* =========================================================================
       PENYELARASAN TAMPILAN MOBILE DENGAN HALAMAN DOSEN (<= 767.98px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        .page-sheet-card {
            padding: 1rem !important;
            border-radius: 16px !important;
        }

        .course-hero-banner {
            padding: 1.15rem 1rem;
            border-radius: 16px;
            margin-bottom: 1.15rem;
        }
        .btn-hero-back {
            min-height: 36px;
            padding: 0.35rem 0.8rem;
            font-size: 0.76rem;
        }
        .hero-code-pill {
            font-size: 0.69rem;
            padding: 0.28rem 0.62rem;
            border-radius: 8px;
        }
        .hero-course-title {
            font-size: 1.24rem;
            margin: 0.55rem 0 0.35rem;
        }
        .hero-course-desc {
            font-size: 0.8rem;
            line-height: 1.5;
            margin-bottom: 0.85rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .hero-lecturer-chip {
            padding: 0.36rem 0.8rem 0.36rem 0.42rem;
            gap: 8px;
        }
        .hero-lecturer-avatar {
            width: 28px;
            height: 28px;
            font-size: 0.7rem;
        }

        /* Ringkasan Aktivitas Kelas 3 Kolom Sejajar */
        .hero-stats-box {
            width: 100%;
            min-width: 0;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.25rem;
            padding: 0.65rem 0.45rem;
            border-radius: 14px;
        }
        .hero-stat-item {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 3px;
            padding: 0.2rem 0.25rem;
        }
        .hero-stat-item:not(:last-child) {
            border-bottom: none;
            border-right: 1px solid rgba(255, 255, 255, 0.16);
        }
        .hero-stat-label {
            font-size: 0.69rem !important;
            justify-content: center;
        }
        .hero-stat-value {
            font-size: 0.84rem;
        }

        /* Segmented Tabs Selaras dengan Tab Kelas Aktif & Arsip Dosen */
        .course-segmented-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            margin-bottom: 1.15rem;
            padding: 4px;
            border-radius: 12px;
            gap: 4px;
        }
        .course-segmented-tabs .nav-item {
            width: 100%;
        }
        .course-segmented-tabs .nav-link {
            width: 100%;
            min-height: 40px;
            justify-content: center;
            padding: 0.48rem 0.5rem;
            font-size: 0.8rem;
            gap: 6px;
            border-radius: 9px;
        }
        .course-segmented-tabs .tab-count-pill {
            font-size: 0.68rem;
            padding: 1px 7px;
        }

        /* Kartu Materi & Tugas Selaras dengan Kartu Mata Kuliah Dosen */
        .mhs-stream-card {
            flex-direction: column;
            align-items: stretch;
            padding: 1rem !important;
            gap: 0.85rem;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        }
        .mhs-stream-card:hover {
            transform: none;
        }
        .mhs-stream-info {
            flex: 1 1 auto;
            gap: 0.75rem;
        }
        .mhs-stream-icon {
            width: 42px;
            height: 42px;
            font-size: 1.15rem;
            border-radius: 12px;
        }
        .mhs-stream-title {
            font-size: 0.94rem !important;
            line-height: 1.35;
        }
        .mhs-stream-desc {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            white-space: normal !important;
            font-size: 0.79rem !important;
            line-height: 1.45;
        }
        .mhs-stream-meta {
            font-size: 0.74rem !important;
            line-height: 1.45;
        }

        /* Footer Tombol Aksi 2 Kolom Sejajar di Bawah Kartu */
        .mhs-stream-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            gap: 0.55rem;
            padding-top: 0.75rem;
            border-top: 1px solid #F1F5F9;
        }
        .mhs-stream-actions .btn {
            width: 100%;
            min-height: 42px;
            padding: 0.45rem 0.65rem;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 10px !important;
            justify-content: center;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Header Full-Screen Modal di Mobile */
        .lms-fullscreen-modal .modal-header {
            padding: 0.6rem 0.85rem;
            min-height: 58px;
            gap: 0.55rem;
        }
        .lms-header-left {
            gap: 0.55rem;
        }
        .lms-header-divider {
            display: none;
        }
        .btn-modal-back-pro {
            padding: 0.4rem 0.75rem;
            min-height: 38px;
            font-size: 0.79rem;
            border-radius: 10px;
        }
        .btn-modal-primary-pro {
            padding: 0.4rem 0.8rem;
            min-height: 38px;
            font-size: 0.79rem;
            border-radius: 10px;
        }
        #fsMhsMatModulBadge {
            display: none;
        }
        #fsMhsMatHeaderTitle,
        #fsMhsTaskHeaderTitle {
            font-size: 0.86rem;
        }
        .lms-rich-text-box {
            padding: 0.85rem 0.95rem;
            font-size: 0.85rem;
            border-radius: 12px;
        }
    }

    @media (max-width: 399.98px) {
        .mhs-stream-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-sheet-card">
    <!-- HERO HEADER MATA KULIAH -->
    <div class="course-hero-banner">
        <?php if ($hasCover): ?>
            <img src="<?= esc($coverUrl) ?>" alt="Sampul Kelas" class="course-hero-bg-img">
        <?php endif; ?>

        <div class="course-hero-inner">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 mb-md-3">
                <a href="<?= base_url('mahasiswa/courses') ?>" class="btn-hero-back">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>

                <div class="d-flex align-items-center flex-wrap gap-1 gap-md-2">
                    <?php if (!empty($course['kode_mk'])): ?>
                        <span class="hero-code-pill">
                            <i class="bi bi-bookmark-fill"></i> <?= esc($course['kode_mk']) ?>
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($course['kode_unik'])): ?>
                        <span class="hero-code-pill">
                            <i class="bi bi-key-fill"></i> <?= esc($course['kode_unik']) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 gap-lg-4">
                <div style="min-width: 0; flex: 1 1 420px;">
                    <h1 class="hero-course-title"><?= esc($course['nama_mata_kuliah']) ?></h1>

                    <?php if (!empty($course['deskripsi'])): ?>
                        <p class="hero-course-desc"><?= esc($course['deskripsi']) ?></p>
                    <?php else: ?>
                        <p class="hero-course-desc opacity-75">Ruang pembelajaran digital untuk akses modul materi, pengumpulan tugas, dan pemantauan evaluasi perkuliahan.</p>
                    <?php endif; ?>

                    <div class="hero-lecturer-chip">
                        <div class="hero-lecturer-avatar"><?= esc($initials) ?></div>
                        <div style="line-height: 1.25; min-width: 0;">
                            <div style="font-size: 0.64rem; color: rgba(255,255,255,0.72); text-transform: uppercase; letter-spacing: 0.04em; font-weight: 700;">
                                Dosen Pengampu
                            </div>
                            <div class="text-truncate" style="font-size: 0.82rem; font-weight: 700; color: #FFFFFF;">
                                <?= esc($namaDosen) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RINGKASAN AKTIVITAS KELAS -->
                <div class="hero-stats-box flex-shrink-0">
                    <div class="hero-stat-item">
                        <span class="small d-flex align-items-center gap-1 gap-md-2 hero-stat-label" style="color: rgba(255,255,255,0.85);">
                            <i class="bi bi-file-earmark-richtext"></i> Materi
                        </span>
                        <span class="fw-bold hero-stat-value"><?= $totalMateri ?> Berkas</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="small d-flex align-items-center gap-1 gap-md-2 hero-stat-label" style="color: rgba(255,255,255,0.85);">
                            <i class="bi bi-journal-check"></i> Tugas
                        </span>
                        <span class="fw-bold hero-stat-value"><?= $totalTugas ?> Tugas</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="small d-flex align-items-center gap-1 gap-md-2 hero-stat-label" style="color: rgba(255,255,255,0.85);">
                            <i class="bi bi-check-circle-fill text-warning"></i> Selesai
                        </span>
                        <span class="fw-bold text-warning hero-stat-value"><?= $tugasSelesai ?> / <?= $totalTugas ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NAVIGASI TAB SEGMENTED -->
    <ul class="nav nav-pills course-segmented-tabs" id="courseDetailTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-materi-btn" data-bs-toggle="pill" data-bs-target="#pane-materi" type="button" role="tab">
                <i class="bi bi-file-earmark-text"></i>
                <span>Materi</span>
                <span class="tab-count-pill"><?= $totalMateri ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-tugas-btn" data-bs-toggle="pill" data-bs-target="#pane-tugas" type="button" role="tab">
                <i class="bi bi-journal-check"></i>
                <span>Tugas</span>
                <span class="tab-count-pill"><?= $totalTugas ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="courseDetailTabContent">
        <!-- PANE MATERI -->
        <div class="tab-pane fade show active" id="pane-materi" role="tabpanel">
            <?php if (empty($materials)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-file-earmark-pdf fs-1 d-block mb-2 opacity-50"></i>
                    <p class="small mb-0">Belum ada materi yang diunggah pada mata kuliah ini.</p>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($materials as $idx => $m): ?>
                        <?php
                            $matId       = (int) ($m['material_id'] ?? 0);
                            $sudahUnduh  = !empty($m['sudah_unduh']);
                            $judulMateri = (string) ($m['judul_materi'] ?? 'Materi Perkuliahan');
                            $deskMateri  = trim((string) ($m['deskripsi'] ?? ''));
                            $fileMateri  = (string) ($m['file_materi'] ?? '');
                            $ext         = strtolower(pathinfo($fileMateri, PATHINFO_EXTENSION));
                            $tglUpload   = !empty($m['tanggal_upload']) ? date('d M Y, H:i', strtotime($m['tanggal_upload'])) . ' WITA' : '-';
                            $previewUrl  = base_url('mahasiswa/materials/preview/' . $matId);
                            $downloadUrl = base_url('mahasiswa/materials/download/' . $matId);
                        ?>
                        <div class="card-modern mhs-stream-card open-mhs-material-fullscreen"
                             data-modul="Modul #<?= $idx + 1 ?>"
                             data-judul="<?= esc($judulMateri) ?>"
                             data-deskripsi="<?= esc($deskMateri) ?>"
                             data-file="<?= esc($fileMateri) ?>"
                             data-ext="<?= esc($ext) ?>"
                             data-tanggal="<?= esc($tglUpload) ?>"
                             data-preview-url="<?= esc($previewUrl) ?>"
                             data-download-url="<?= esc($downloadUrl) ?>">
                            <div class="mhs-stream-info">
                                <div class="mhs-stream-icon">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                </div>
                                <div style="min-width: 0; flex: 1 1 auto;">
                                    <div class="d-flex align-items-center flex-wrap gap-1 gap-md-2 mb-1">
                                        <span class="badge bg-success-subtle text-success fw-bold" style="font-size: 0.7rem;">
                                            Modul #<?= $idx + 1 ?>
                                        </span>
                                        <?php if ($ext !== ''): ?>
                                            <span class="badge bg-light text-secondary border text-uppercase fw-bold" style="font-size: 0.66rem;">
                                                <?= esc($ext) ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($sudahUnduh): ?>
                                            <span class="badge bg-secondary-subtle text-secondary fw-semibold" style="font-size: 0.68rem;">
                                                <i class="bi bi-check2-all me-1"></i>Diunduh
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-info-subtle text-info-emphasis fw-bold" style="font-size: 0.68rem;">
                                                Baru
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h6 class="fw-bold mb-1 mhs-stream-title" style="color: #0F172A; font-size: 0.98rem;">
                                        <?= esc($judulMateri) ?>
                                    </h6>

                                    <?php if ($deskMateri !== ''): ?>
                                        <p class="small text-muted text-truncate mb-1 mhs-stream-desc" style="max-width: 650px;">
                                            <?= esc($deskMateri) ?>
                                        </p>
                                    <?php endif; ?>

                                    <div class="small text-muted mhs-stream-meta">
                                        <i class="bi bi-clock me-1"></i><?= $tglUpload ?>
                                    </div>
                                </div>
                            </div>

                            <div class="mhs-stream-actions">
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold px-3 d-inline-flex align-items-center gap-1"
                                        style="min-height: 42px;">
                                    <i class="bi bi-eye"></i>
                                    <span>Pratinjau</span>
                                </button>

                                <a href="<?= $downloadUrl ?>"
                                   onclick="event.stopPropagation();"
                                   class="btn btn-stack">
                                    <i class="bi bi-download me-1"></i>
                                    <span>Unduh</span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- PANE TUGAS -->
        <div class="tab-pane fade" id="pane-tugas" role="tabpanel">
            <?php if (empty($assignments)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-journal-check fs-1 d-block mb-2 opacity-50"></i>
                    <p class="small mb-0">Belum ada tugas pada mata kuliah ini.</p>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($assignments as $a): ?>
                        <?php
                            $assignId    = (int) ($a['assignment_id'] ?? 0);
                            $isSubmitted = !empty($a['submission_id']);
                            $isGraded    = isset($a['nilai']) && $a['nilai'] !== null;
                            $rawDl       = (string) ($a['deadline'] ?? '');
                            $dlTime      = $rawDl !== '' ? strtotime($rawDl) : 0;
                            $isOverdue   = ($dlTime > 0 && time() > $dlTime && !$isSubmitted);
                            $dlFormatted = $dlTime > 0 ? date('d M Y, H:i', $dlTime) . ' WITA' : '-';
                            $detailUrl   = base_url('mahasiswa/assignments/detail/' . $assignId . '?from=course');

                            $statusLabel = 'Belum Dikumpulkan';
                            $statusTone  = 'warning';
                            if ($isGraded) {
                                $statusLabel = 'Sudah Dinilai: ' . $a['nilai'];
                                $statusTone  = 'primary';
                            } elseif ($isSubmitted) {
                                $statusLabel = 'Sudah Terkumpul';
                                $statusTone  = 'success';
                            } elseif ($isOverdue) {
                                $statusLabel = 'Melewati Tenggat';
                                $statusTone  = 'danger';
                            }
                        ?>
                        <div class="card-modern mhs-stream-card open-mhs-assignment-fullscreen"
                             data-judul="<?= esc($a['judul_tugas'] ?? '-') ?>"
                             data-deskripsi="<?= esc($a['deskripsi'] ?? '') ?>"
                             data-deadline="<?= esc($dlFormatted) ?>"
                             data-status-label="<?= esc($statusLabel) ?>"
                             data-status-tone="<?= esc($statusTone) ?>"
                             data-overdue="<?= $isOverdue ? '1' : '0' ?>"
                             data-submitted="<?= $isSubmitted ? '1' : '0' ?>"
                             data-detail-url="<?= esc($detailUrl) ?>">
                            <div class="mhs-stream-info">
                                <div class="mhs-stream-icon">
                                    <i class="bi bi-journal-text"></i>
                                </div>
                                <div style="min-width: 0; flex: 1 1 auto;">
                                    <div class="d-flex align-items-center flex-wrap gap-1 gap-md-2 mb-1">
                                        <?php if ($isGraded): ?>
                                            <span class="badge bg-primary-subtle text-primary fw-bold" style="font-size: 0.7rem;">
                                                Nilai: <?= esc($a['nilai']) ?>
                                            </span>
                                        <?php elseif ($isSubmitted): ?>
                                            <span class="badge bg-success text-white fw-bold" style="font-size: 0.7rem;">
                                                <i class="bi bi-check-circle me-1"></i>Terkumpul
                                            </span>
                                        <?php elseif ($isOverdue): ?>
                                            <span class="badge bg-danger text-white fw-bold" style="font-size: 0.7rem;">
                                                Melewati Tenggat
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold" style="font-size: 0.7rem;">
                                                Belum Dikumpulkan
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h6 class="fw-bold mb-1 mhs-stream-title" style="color: #0F172A; font-size: 1rem;">
                                        <?= esc($a['judul_tugas']) ?>
                                    </h6>

                                    <?php if (!empty($a['deskripsi'])): ?>
                                        <p class="small text-muted text-truncate mb-1 mhs-stream-desc" style="max-width: 650px;">
                                            <?= esc($a['deskripsi']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <div class="small text-muted mhs-stream-meta">
                                        <i class="bi bi-clock me-1"></i>Tenggat:
                                        <strong class="<?= $isOverdue ? 'text-danger' : 'text-dark' ?>">
                                            <?= $dlFormatted ?>
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            <div class="mhs-stream-actions">
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold px-3 d-inline-flex align-items-center gap-1"
                                        style="min-height: 42px;">
                                    <i class="bi bi-eye"></i>
                                    <span>Instruksi</span>
                                </button>

                                <a href="<?= $detailUrl ?>"
                                   onclick="event.stopPropagation();"
                                   class="btn btn-stack">
                                    <i class="bi bi-upload me-1"></i>
                                    <span><?= $isSubmitted ? 'Revisi' : 'Kumpul' ?></span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- FULL-SCREEN MODAL 1: LMS READER MATERI MAHASISWA                          -->
<!-- ========================================================================= -->
<div class="modal fade lms-fullscreen-modal" id="modalFullMateriMahasiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <div class="lms-header-left">
                    <button type="button" class="btn-modal-back-pro" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left"></i> <span>Kembali</span>
                    </button>
                    <div class="lms-header-divider"></div>
                    <span class="badge bg-success flex-shrink-0" id="fsMhsMatModulBadge">Modul</span>
                    <h6 class="modal-title fw-bold mb-0 text-truncate" id="fsMhsMatHeaderTitle">-</h6>
                </div>

                <div class="lms-header-right">
                    <a href="#" id="fsMhsMatDownloadBtn" class="btn-modal-primary-pro">
                        <i class="bi bi-download"></i> <span>Unduh</span>
                    </a>
                </div>
            </div>

            <div class="modal-body">
                <div class="lms-split-layout">
                    <div class="lms-sidebar-pane">
                        <div>
                            <h5 class="fw-bold mb-2" style="color: #0F172A; line-height: 1.35;" id="fsMhsMatTitle">-</h5>
                            <div class="text-muted small mb-3 pb-3 border-bottom">
                                <i class="bi bi-calendar3 me-1"></i>Dipublikasikan pada <span id="fsMhsMatDate">-</span>
                            </div>

                            <div class="mb-3 mb-md-4">
                                <label class="form-label small text-uppercase text-muted fw-bold mb-2">Deskripsi, Catatan &amp; Tautan</label>
                                <div class="lms-rich-text-box" id="fsMhsMatDescription">-</div>
                            </div>

                            <div id="fsMhsMatYoutubeEmbedWrap" class="mb-3 mb-md-4 d-none">
                                <label class="form-label small text-uppercase text-muted fw-bold mb-2">Video Tautan Tersemat</label>
                                <div class="ratio ratio-16x9 rounded-4 overflow-hidden border">
                                    <iframe id="fsMhsMatYoutubeIframe" src="" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>

                        <div class="small text-muted border-top pt-3 d-none d-md-block">
                            Anda dapat membaca dokumen/menonton video langsung di layar penuh atau mengunduhnya untuk dipelajari secara luring.
                        </div>
                    </div>

                    <div class="lms-viewer-stage" id="fsMhsMatViewerStage"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- FULL-SCREEN MODAL 2: DETAIL TUGAS MAHASISWA                               -->
<!-- ========================================================================= -->
<div class="modal fade lms-fullscreen-modal" id="modalFullTugasMahasiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <div class="lms-header-left">
                    <button type="button" class="btn-modal-back-pro" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left"></i> <span>Kembali</span>
                    </button>
                    <div class="lms-header-divider"></div>
                    <span class="badge bg-success flex-shrink-0 d-none d-sm-inline-block">Penugasan</span>
                    <h6 class="modal-title fw-bold mb-0 text-truncate" id="fsMhsTaskHeaderTitle">-</h6>
                </div>

                <div class="lms-header-right">
                    <a href="#" id="fsMhsTaskSubmitBtn" class="btn-modal-primary-pro">
                        <i class="bi bi-upload"></i> <span id="fsMhsTaskSubmitBtnText">Kumpul</span>
                    </a>
                </div>
            </div>

            <div class="modal-body" style="overflow-y: auto; background: #F8FAFC;">
                <div class="container py-3 py-md-4" style="max-width: 860px;">
                    <div class="bg-white border rounded-4 p-3 p-sm-4 p-md-5 shadow-sm">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                            <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success fw-bold" id="fsMhsTaskStatusBadge">
                                Status
                            </span>
                            <span class="badge rounded-pill px-3 py-2 bg-light text-dark border fw-semibold" id="fsMhsTaskDeadlineBadge">
                                <i class="bi bi-clock me-1"></i> <span id="fsMhsTaskDeadlineText">-</span>
                            </span>
                        </div>

                        <h3 class="fw-bold mb-3 mb-md-4" style="color: #0F172A; font-size: clamp(1.15rem, 3vw, 1.5rem);" id="fsMhsTaskTitle">-</h3>

                        <label class="form-label small text-uppercase text-muted fw-bold mb-2">Instruksi &amp; Ketentuan Lengkap Tugas</label>
                        <div class="lms-rich-text-box mb-4" id="fsMhsTaskDescription">-</div>

                        <div class="d-grid d-sm-flex justify-content-sm-end">
                            <a href="#" id="fsMhsTaskBottomActionBtn" class="btn btn-stack px-4">
                                <i class="bi bi-upload me-1"></i> <span id="fsMhsTaskBottomBtnText">Buka Halaman Pengumpulan</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function formatRichTextWithLinks(rawText) {
        const div = document.createElement('div');
        div.textContent = rawText;
        const escaped = div.innerHTML;
        const withLinks = escaped.replace(
            /(https?:\/\/[^\s<]+)/g,
            '<a href="$1" target="_blank" rel="noopener noreferrer">$1 <i class="bi bi-box-arrow-up-right small"></i></a>'
        );
        return withLinks.replace(/\n/g, '<br>');
    }

    function extractYoutubeEmbedUrl(text) {
        const match = text.match(/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
        return match ? 'https://www.youtube.com/embed/' + match[1] : null;
    }

    // 1. Full-Screen LMS Reader Materi Mahasiswa
    const modalMatMhsEl = document.getElementById('modalFullMateriMahasiswa');
    const modalMatMhs   = modalMatMhsEl ? new bootstrap.Modal(modalMatMhsEl) : null;

    if (modalMatMhsEl) {
        modalMatMhsEl.addEventListener('hidden.bs.modal', function () {
            document.getElementById('fsMhsMatViewerStage').innerHTML = '';
            document.getElementById('fsMhsMatYoutubeIframe').src = '';
        });
    }

    document.querySelectorAll('.open-mhs-material-fullscreen').forEach(card => {
        card.addEventListener('click', function () {
            if (!modalMatMhs) return;

            const modul      = this.getAttribute('data-modul') || 'Modul';
            const judul      = this.getAttribute('data-judul') || '-';
            const deskripsi  = this.getAttribute('data-deskripsi') || '';
            const fileName   = this.getAttribute('data-file') || '';
            const ext        = (this.getAttribute('data-ext') || '').toLowerCase();
            const tanggal    = this.getAttribute('data-tanggal') || '-';
            const previewUrl = this.getAttribute('data-preview-url') || '';
            const dlUrl      = this.getAttribute('data-download-url') || '#';

            document.getElementById('fsMhsMatModulBadge').textContent  = modul;
            document.getElementById('fsMhsMatHeaderTitle').textContent = judul;
            document.getElementById('fsMhsMatTitle').textContent       = judul;
            document.getElementById('fsMhsMatDate').textContent        = tanggal;
            document.getElementById('fsMhsMatDownloadBtn').href        = dlUrl;
            document.getElementById('fsMhsMatDescription').innerHTML   = deskripsi !== ''
                ? formatRichTextWithLinks(deskripsi)
                : '<span class="text-muted">Tidak ada catatan tambahan pada modul ini.</span>';

            const ytEmbed = extractYoutubeEmbedUrl(deskripsi);
            const ytWrap  = document.getElementById('fsMhsMatYoutubeEmbedWrap');
            const ytFrame = document.getElementById('fsMhsMatYoutubeIframe');
            if (ytEmbed) {
                ytFrame.src = ytEmbed;
                ytWrap.classList.remove('d-none');
            } else {
                ytFrame.src = '';
                ytWrap.classList.add('d-none');
            }

            const stage = document.getElementById('fsMhsMatViewerStage');
            if (ext === 'pdf') {
                stage.innerHTML = `<iframe src="${previewUrl}#toolbar=1&navpanes=0&view=FitH" title="${judul}"></iframe>`;
            } else if (['mp4', 'webm', 'ogg', 'mov'].includes(ext)) {
                stage.innerHTML = `
                    <video controls playsinline preload="metadata">
                        <source src="${previewUrl}">
                        Browser Anda tidak mendukung pemutar video HTML5.
                    </video>`;
            } else if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                stage.innerHTML = `<img src="${previewUrl}" alt="${judul}" style="max-width: 95%; max-height: 92%; object-fit: contain; border-radius: 12px;">`;
            } else {
                stage.innerHTML = `
                    <div class="text-center text-white p-4" style="max-width: 440px;">
                        <div class="mb-3" style="font-size: 3.2rem; color: #34D399;">
                            <i class="bi bi-file-earmark-richtext"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="font-size: 1.05rem;">${fileName || 'Berkas Materi'}</h5>
                        <p class="small text-white-50 mb-3">
                            Format berkas <strong>.${ext || 'dokumen'}</strong> tidak mendukung pratinjau langsung di browser. Silakan unduh berkas untuk membukanya di perangkat Anda.
                        </p>
                        <a href="${dlUrl}" class="btn btn-modal-primary-pro">
                            <i class="bi bi-download"></i> <span>Unduh Berkas Sekarang</span>
                        </a>
                    </div>`;
            }

            modalMatMhs.show();
        });
    });

    // 2. Full-Screen Detail Tugas Mahasiswa
    const modalTaskMhsEl = document.getElementById('modalFullTugasMahasiswa');
    const modalTaskMhs   = modalTaskMhsEl ? new bootstrap.Modal(modalTaskMhsEl) : null;

    document.querySelectorAll('.open-mhs-assignment-fullscreen').forEach(card => {
        card.addEventListener('click', function () {
            if (!modalTaskMhs) return;

            const judul       = this.getAttribute('data-judul') || '-';
            const deskripsi   = this.getAttribute('data-deskripsi') || '';
            const deadline    = this.getAttribute('data-deadline') || '-';
            const statusLabel = this.getAttribute('data-status-label') || 'Belum Dikumpulkan';
            const statusTone  = this.getAttribute('data-status-tone') || 'warning';
            const isSubmitted = this.getAttribute('data-submitted') === '1';
            const detailUrl   = this.getAttribute('data-detail-url') || '#';

            document.getElementById('fsMhsTaskHeaderTitle').textContent   = judul;
            document.getElementById('fsMhsTaskTitle').textContent         = judul;
            document.getElementById('fsMhsTaskDeadlineText').textContent  = 'Tenggat: ' + deadline;
            document.getElementById('fsMhsTaskDescription').innerHTML     = deskripsi !== ''
                ? formatRichTextWithLinks(deskripsi)
                : '<span class="text-muted">Belum ada instruksi tertulis tambahan pada penugasan ini.</span>';

            const statusBadge = document.getElementById('fsMhsTaskStatusBadge');
            statusBadge.textContent = statusLabel;
            statusBadge.className   = 'badge rounded-pill px-3 py-2 fw-bold bg-' + statusTone + '-subtle text-' + statusTone;

            const btnText = isSubmitted ? 'Revisi Jawaban' : 'Kumpulkan Tugas';
            document.getElementById('fsMhsTaskSubmitBtn').href           = detailUrl;
            document.getElementById('fsMhsTaskSubmitBtnText').textContent = isSubmitted ? 'Revisi' : 'Kumpul';
            document.getElementById('fsMhsTaskBottomActionBtn').href     = detailUrl;
            document.getElementById('fsMhsTaskBottomBtnText').textContent = btnText;

            modalTaskMhs.show();
        });
    });
});
</script>

<?= $this->endSection() ?>