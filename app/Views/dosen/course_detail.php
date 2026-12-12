<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $courseId     = (int) ($course['course_id'] ?? 0);
    $totalMateri  = count($materials ?? []);
    $totalTugas   = count($assignments ?? []);
    $totalMhs     = count($students ?? []);
    $kodeUnik     = (string) ($course['kode_unik'] ?? ('STK-' . str_pad((string) $courseId, 4, '0', STR_PAD_LEFT)));
    $isArchived   = strtoupper((string) ($course['status'] ?? 'ACTIVE')) === 'ARCHIVED';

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
        margin-bottom: 1.5rem;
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
        padding: 0.4rem 0.9rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .btn-hero-back:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
    }
    .hero-code-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(209, 250, 229, 0.16);
        border: 1px solid rgba(167, 243, 208, 0.32);
        color: #D1FAE5;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 0.34rem 0.78rem;
        border-radius: 9px;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .hero-code-pill:hover {
        background: rgba(209, 250, 229, 0.28);
    }
    .hero-course-title {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.25;
        color: #FFFFFF;
        margin: 0.65rem 0 0.45rem;
    }
    .hero-course-desc {
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.88rem;
        line-height: 1.6;
        max-width: 680px;
        margin-bottom: 1.15rem;
    }
    .hero-quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
    }
    .btn-hero-action-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: #FFFFFF;
        color: #07513F;
        border: none;
        border-radius: 11px;
        padding: 0.56rem 1.05rem;
        min-height: 42px;
        font-size: 0.82rem;
        font-weight: 800;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.16);
        transition: all 0.18s ease;
    }
    .btn-hero-action-primary:hover {
        background: #ECFDF5;
        color: #064435;
    }
    .btn-hero-action-glass {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.28);
        backdrop-filter: blur(6px);
        border-radius: 11px;
        padding: 0.56rem 1.05rem;
        min-height: 42px;
        font-size: 0.82rem;
        font-weight: 700;
        transition: all 0.18s ease;
    }
    .btn-hero-action-glass:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #FFFFFF;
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

    /* Segmented Tabs 3 Menu Dosen */
    .course-segmented-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        padding: 5px;
        border-radius: 14px;
    }
    .course-segmented-tabs .nav-link {
        color: #475569;
        background: transparent;
        border: none;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        padding: 0.55rem 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.18s ease;
    }
    .course-segmented-tabs .nav-link:hover {
        color: #07513F;
        background: rgba(255, 255, 255, 0.65);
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

    /* Kartu Item Dosen */
    .dosen-stream-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        transition: all 0.2s ease;
    }
    .dosen-stream-card:hover {
        border-color: #0B8067;
        background: #FAFFFE;
        box-shadow: 0 8px 20px rgba(7, 81, 63, 0.06);
    }
    .dosen-stream-info {
        display: flex;
        align-items: flex-start;
        gap: 0.9rem;
        min-width: 0;
        flex: 1 1 320px;
    }
    .dosen-stream-icon {
        width: 48px;
        height: 48px;
        background: #E6F4F0;
        color: #07513F;
        font-size: 1.35rem;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .dosen-stream-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .student-avatar-pill {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #E6F4F0;
        color: #07513F;
        font-size: 0.78rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Dropzone Upload di Side Drawer Kanan (Selaras dengan Sidebar Materi & Tugas) */
    .attachment-dropzone {
        border: 1.5px dashed #CBD5E1;
        border-radius: 12px;
        padding: 0.9rem 1rem;
        background-color: #F8FAFC;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .attachment-dropzone:hover {
        border-color: #0B8067;
        background-color: #F0FDF9;
    }

    .drawer-course-pill {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        background: #F0FDF9;
        border: 1px solid #B7E4D6;
        border-radius: 12px;
        padding: 0.65rem 0.9rem;
        margin-bottom: 1rem;
        color: #07513F;
        font-size: 0.82rem;
        font-weight: 700;
    }

    /* Fullscreen Preview Modal */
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
        background: #0F172A !important;
        color: #FFFFFF !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.14) !important;
        padding: 0.7rem 1.25rem !important;
        min-height: 64px;
    }
    .lms-fullscreen-modal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        padding: 0 !important;
        background: #1E293B !important;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .lms-fullscreen-modal iframe {
        width: 100%;
        height: 100%;
        border: none;
        background: #FFFFFF;
    }

    /* =========================================================================
       OPTIMASI TAMPILAN MOBILE RAPI & SIMETRIS (<= 767.98px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        .course-hero-banner {
            padding: 1.15rem 1rem;
            border-radius: 16px;
            margin-bottom: 1.15rem;
        }
        .btn-hero-back {
            padding: 0.35rem 0.75rem;
            font-size: 0.74rem;
        }
        .hero-code-pill {
            padding: 0.3rem 0.65rem;
            font-size: 0.7rem;
        }
        .hero-course-title {
            font-size: 1.22rem;
            margin: 0.55rem 0 0.35rem;
        }
        .hero-course-desc {
            font-size: 0.8rem;
            line-height: 1.5;
            margin-bottom: 0.9rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .hero-quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            width: 100%;
        }
        .hero-quick-actions > *:nth-child(3) {
            grid-column: 1 / -1;
        }
        .btn-hero-action-primary,
        .btn-hero-action-glass {
            width: 100%;
            padding: 0.5rem 0.65rem;
            font-size: 0.78rem;
            min-height: 42px;
        }

        .hero-stats-box {
            width: 100%;
            min-width: 0;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.3rem;
            padding: 0.65rem 0.45rem;
            border-radius: 13px;
        }
        .hero-stat-item {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 2px;
            padding: 0.2rem;
            font-size: 0.8rem;
        }
        .hero-stat-item span.small {
            font-size: 0.68rem !important;
        }
        .hero-stat-item:not(:last-child) {
            border-bottom: none;
            border-right: 1px solid rgba(255, 255, 255, 0.16);
        }

        .dosen-tabs-toolbar {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.65rem !important;
        }
        .course-segmented-tabs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            width: 100%;
            padding: 4px;
            border-radius: 12px;
        }
        .course-segmented-tabs .nav-link {
            justify-content: center;
            padding: 0.5rem 0.25rem;
            font-size: 0.74rem;
            gap: 4px;
        }
        .course-segmented-tabs .tab-count-pill {
            font-size: 0.66rem;
            padding: 1px 6px;
        }
        .dosen-contextual-btns {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            gap: 0.5rem !important;
        }
        .dosen-contextual-btns .btn {
            width: 100%;
            min-height: 42px;
            font-size: 0.8rem;
        }

        .dosen-stream-card {
            flex-direction: column;
            align-items: stretch;
            padding: 0.95rem !important;
            gap: 0.75rem;
        }
        .dosen-stream-info {
            flex: 1 1 auto;
            gap: 0.75rem;
        }
        .dosen-stream-icon {
            width: 40px;
            height: 40px;
            font-size: 1.15rem;
            border-radius: 11px;
        }
        .dosen-stream-actions {
            display: grid;
            grid-template-columns: 1fr auto;
            width: 100%;
            gap: 0.5rem;
            padding-top: 0.65rem;
            border-top: 1px solid #F1F5F9;
        }
        .dosen-stream-actions > a,
        .dosen-stream-actions > button {
            width: 100%;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .dosen-stream-actions form button {
            min-width: 44px;
            min-height: 42px;
        }

        .dosen-students-table thead {
            display: none;
        }
        .dosen-students-table,
        .dosen-students-table tbody,
        .dosen-students-table tr,
        .dosen-students-table td {
            display: block;
            width: 100%;
        }
        .dosen-students-table tr {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 0.85rem 0.95rem;
            margin-bottom: 0.65rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
        .dosen-students-table td {
            border: none !important;
            padding: 0.18rem 0 !important;
            text-align: left !important;
        }
        .dosen-students-table td:last-child {
            margin-top: 0.6rem;
            padding-top: 0.6rem !important;
            border-top: 1px dashed #E2E8F0 !important;
        }
        .dosen-students-table td:last-child form,
        .dosen-students-table td:last-child button {
            width: 100%;
            min-height: 40px;
        }
    }
</style>

<div class="page-sheet-card">
    <!-- HERO HEADER KHUSUS DOSEN PENGAMPU -->
    <div class="course-hero-banner">
        <?php if ($hasCover): ?>
            <img src="<?= esc($coverUrl) ?>" alt="Sampul Kelas" class="course-hero-bg-img">
        <?php endif; ?>

        <div class="course-hero-inner">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 mb-md-3">
                <a href="<?= base_url('dosen/courses') ?>" class="btn-hero-back">
                    <i class="bi bi-arrow-left"></i>
                    <span>Daftar Kelas</span>
                </a>

                <div class="d-flex align-items-center flex-wrap gap-2">
                    <?php if (!empty($course['kode_mk'])): ?>
                        <span class="hero-code-pill" style="cursor: default;">
                            <i class="bi bi-bookmark-fill"></i> <?= esc($course['kode_mk']) ?>
                        </span>
                    <?php endif; ?>

                    <button type="button"
                            class="hero-code-pill btn-copy-hero-code"
                            data-code="<?= esc($kodeUnik) ?>"
                            title="Klik untuk menyalin kode gabung kelas">
                        <i class="bi bi-key-fill"></i>
                        <span><?= esc($kodeUnik) ?></span>
                        <i class="bi bi-clipboard"></i>
                    </button>

                    <?php if ($isArchived): ?>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">
                            <i class="bi bi-archive-fill me-1"></i> Diarsipkan
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 gap-lg-4">
                <div style="min-width: 0; flex: 1 1 430px;">
                    <div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-2 mb-1" style="background: rgba(255,255,255,0.14); font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em;">
                        <i class="bi bi-person-workspace"></i> MODE PENGELOLAAN DOSEN
                    </div>
                    <h1 class="hero-course-title"><?= esc($course['nama_mata_kuliah']) ?></h1>

                    <p class="hero-course-desc">
                        <?= !empty($course['deskripsi'])
                            ? esc($course['deskripsi'])
                            : 'Kelola modul materi perkuliahan, terbitkan penugasan baru, dan pantau mahasiswa yang tergabung dalam kelas ini.' ?>
                    </p>

                    <!-- TOMBOL AKSI CEPAT (MEMBUKA SIDE DRAWER KANAN) -->
                    <div class="hero-quick-actions">
                        <button type="button"
                                class="btn-hero-action-primary"
                                data-bs-toggle="offcanvas"
                                data-bs-target="#drawerUploadMateriCourse"
                                aria-controls="drawerUploadMateriCourse">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                            <span>Unggah Materi</span>
                        </button>

                        <button type="button"
                                class="btn-hero-action-glass"
                                data-bs-toggle="offcanvas"
                                data-bs-target="#drawerBuatTugasCourse"
                                aria-controls="drawerBuatTugasCourse">
                            <i class="bi bi-clipboard-plus-fill"></i>
                            <span>Buat Tugas</span>
                        </button>

                        <a href="<?= base_url('dosen/grading') ?>" class="btn-hero-action-glass text-decoration-none">
                            <i class="bi bi-check2-square"></i>
                            <span>Penilaian Tugas</span>
                        </a>
                    </div>
                </div>

                <!-- STATISTIK KELAS DOSEN -->
                <div class="hero-stats-box flex-shrink-0">
                    <div class="hero-stat-item">
                        <span class="small d-flex align-items-center gap-1 gap-md-2" style="color: rgba(255,255,255,0.85);">
                            <i class="bi bi-file-earmark-richtext"></i> Materi
                        </span>
                        <span class="fw-bold"><?= $totalMateri ?> Modul</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="small d-flex align-items-center gap-1 gap-md-2" style="color: rgba(255,255,255,0.85);">
                            <i class="bi bi-journal-check"></i> Tugas
                        </span>
                        <span class="fw-bold"><?= $totalTugas ?> Tugas</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="small d-flex align-items-center gap-1 gap-md-2" style="color: rgba(255,255,255,0.85);">
                            <i class="bi bi-people-fill text-warning"></i> Peserta
                        </span>
                        <span class="fw-bold text-warning"><?= $totalMhs ?> Mhs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS TAB + TOMBOL AKSI KONTEKSTUAL (MEMBUKA SIDE DRAWER KANAN) -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 dosen-tabs-toolbar">
        <ul class="nav nav-pills course-segmented-tabs mb-0" id="dosenCourseDetailTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-dosen-materi" data-bs-toggle="pill" data-bs-target="#pane-dosen-materi" type="button" role="tab">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Materi</span>
                    <span class="tab-count-pill"><?= $totalMateri ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-dosen-tugas" data-bs-toggle="pill" data-bs-target="#pane-dosen-tugas" type="button" role="tab">
                    <i class="bi bi-journal-check"></i>
                    <span>Tugas</span>
                    <span class="tab-count-pill"><?= $totalTugas ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-dosen-mahasiswa" data-bs-toggle="pill" data-bs-target="#pane-dosen-mahasiswa" type="button" role="tab">
                    <i class="bi bi-people"></i>
                    <span>Peserta</span>
                    <span class="tab-count-pill"><?= $totalMhs ?></span>
                </button>
            </li>
        </ul>

        <div class="d-flex align-items-center gap-2 dosen-contextual-btns">
            <button type="button"
                    class="btn btn-stack"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#drawerUploadMateriCourse"
                    aria-controls="drawerUploadMateriCourse">
                <i class="bi bi-plus-lg me-1"></i> Input Materi
            </button>
            <button type="button"
                    class="btn btn-outline-success fw-bold"
                    style="border-radius: 10px; min-height: 42px;"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#drawerBuatTugasCourse"
                    aria-controls="drawerBuatTugasCourse">
                <i class="bi bi-plus-lg me-1"></i> Input Tugas
            </button>
        </div>
    </div>

    <div class="tab-content" id="dosenCourseDetailTabContent">
        <!-- =============================================================== -->
        <!-- PANE 1: KELOLA MATERI PERKULIAHAN                               -->
        <!-- =============================================================== -->
        <div class="tab-pane fade show active" id="pane-dosen-materi" role="tabpanel">
            <?php if (empty($materials)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-cloud-upload fs-1 d-block mb-2 opacity-50"></i>
                    <p class="mb-2">Belum ada modul materi yang diunggah pada mata kuliah ini.</p>
                    <button type="button"
                            class="btn btn-stack px-4"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#drawerUploadMateriCourse">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Materi Pertama
                    </button>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($materials as $idx => $m): ?>
                        <?php
                            $matId       = (int) ($m['material_id'] ?? 0);
                            $judulMateri = (string) ($m['judul_materi'] ?? 'Materi Perkuliahan');
                            $deskMateri  = trim((string) ($m['deskripsi'] ?? ''));
                            $fileMateri  = (string) ($m['file_materi'] ?? '');
                            $linkRef     = (string) ($m['link_referensi'] ?? '');
                            $ext         = strtolower(pathinfo($fileMateri, PATHINFO_EXTENSION));
                            $isYoutube   = preg_match('/(youtube\.com|youtu\.be)/i', $linkRef) === 1;
                            $tglUpload   = !empty($m['tanggal_upload']) ? date('d M Y, H:i', strtotime($m['tanggal_upload'])) . ' WITA' : '-';
                            $previewUrl  = base_url('dosen/materials/preview/' . $matId);
                        ?>
                        <div class="card-modern dosen-stream-card">
                            <div class="dosen-stream-info">
                                <div class="dosen-stream-icon">
                                    <i class="bi bi-file-earmark-richtext-fill"></i>
                                </div>
                                <div style="min-width: 0; flex: 1 1 auto;">
                                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                        <span class="badge bg-success-subtle text-success fw-bold" style="font-size: 0.7rem;">
                                            Modul #<?= $totalMateri - $idx ?>
                                        </span>
                                        <?php if ($ext !== ''): ?>
                                            <span class="badge bg-light text-secondary border text-uppercase fw-bold" style="font-size: 0.66rem;">
                                                <?= esc($ext) ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($linkRef !== ''): ?>
                                            <span class="badge <?= $isYoutube ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' ?> fw-bold" style="font-size: 0.66rem;">
                                                <i class="bi <?= $isYoutube ? 'bi-youtube' : 'bi-link-45deg' ?> me-1"></i><?= $isYoutube ? 'YouTube' : 'Tautan' ?>
                                            </span>
                                        <?php endif; ?>
                                        <small class="text-muted" style="font-size: 0.74rem;">
                                            <i class="bi bi-clock me-1"></i><?= $tglUpload ?>
                                        </small>
                                    </div>

                                    <h6 class="fw-bold mb-1" style="color: #0F172A; font-size: 0.96rem;">
                                        <?= esc($judulMateri) ?>
                                    </h6>

                                    <?php if ($deskMateri !== ''): ?>
                                        <p class="small text-muted mb-0" style="max-width: 680px;">
                                            <?= esc($deskMateri) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="dosen-stream-actions">
                                <?php if ($fileMateri !== ''): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold px-3 btn-preview-dosen-mat"
                                            data-judul="<?= esc($judulMateri) ?>"
                                            data-ext="<?= esc($ext) ?>"
                                            data-url="<?= esc($previewUrl) ?>">
                                        <i class="bi bi-eye me-1"></i> Pratinjau
                                    </button>
                                <?php elseif ($linkRef !== ''): ?>
                                    <a href="<?= esc($linkRef) ?>"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-danger rounded-3 fw-semibold px-3">
                                        <i class="bi <?= $isYoutube ? 'bi-youtube' : 'bi-box-arrow-up-right' ?> me-1"></i> Buka Tautan
                                    </a>
                                <?php else: ?>
                                    <span class="small text-muted px-2">Tanpa berkas</span>
                                <?php endif; ?>

                                <form action="<?= base_url('dosen/materials/delete/' . $matId) ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-3 px-3 fw-semibold"
                                            data-confirm="Hapus modul materi '<?= esc($judulMateri) ?>' secara permanen?"
                                            data-confirm-title="Hapus Materi"
                                            data-confirm-ok="Ya, Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- =============================================================== -->
        <!-- PANE 2: KELOLA TUGAS PERKULIAHAN                                -->
        <!-- =============================================================== -->
        <div class="tab-pane fade" id="pane-dosen-tugas" role="tabpanel">
            <?php if (empty($assignments)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-clipboard-plus fs-1 d-block mb-2 opacity-50"></i>
                    <p class="mb-2">Belum ada penugasan yang dibuat pada mata kuliah ini.</p>
                    <button type="button"
                            class="btn btn-stack px-4"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#drawerBuatTugasCourse">
                        <i class="bi bi-plus-circle me-1"></i> Buat Tugas Pertama
                    </button>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($assignments as $a): ?>
                        <?php
                            $assignId    = (int) ($a['assignment_id'] ?? 0);
                            $totalSub    = (int) ($a['total_submissions'] ?? 0);
                            $rawDl       = (string) ($a['deadline'] ?? '');
                            $dlTime      = $rawDl !== '' ? strtotime($rawDl) : 0;
                            $isExpired   = ($dlTime > 0 && time() > $dlTime);
                            $dlFormatted = $dlTime > 0 ? date('d M Y, H:i', $dlTime) . ' WITA' : 'Tanpa batas waktu';
                        ?>
                        <div class="card-modern dosen-stream-card">
                            <div class="dosen-stream-info">
                                <div class="dosen-stream-icon">
                                    <i class="bi bi-journal-check"></i>
                                </div>
                                <div style="min-width: 0; flex: 1 1 auto;">
                                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                        <span class="badge bg-primary-subtle text-primary fw-bold" style="font-size: 0.7rem;">
                                            <i class="bi bi-people-fill me-1"></i><?= $totalSub ?> / <?= $totalMhs ?> Mengumpulkan
                                        </span>
                                        <?php if ($isExpired): ?>
                                            <span class="badge bg-secondary-subtle text-secondary fw-semibold" style="font-size: 0.68rem;">
                                                Tenggat Berakhir
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success fw-semibold" style="font-size: 0.68rem;">
                                                Aktif
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h6 class="fw-bold mb-1" style="color: #0F172A; font-size: 0.98rem;">
                                        <?= esc($a['judul_tugas']) ?>
                                    </h6>

                                    <?php if (!empty($a['deskripsi'])): ?>
                                        <p class="small text-muted mb-1" style="max-width: 680px;">
                                            <?= esc($a['deskripsi']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <div class="small text-muted">
                                        <i class="bi bi-clock me-1"></i>Tenggat:
                                        <strong class="<?= $isExpired ? 'text-danger' : 'text-dark' ?>"><?= $dlFormatted ?></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="dosen-stream-actions">
                                <a href="<?= base_url('dosen/grading') ?>" class="btn btn-sm btn-stack rounded-3 px-3">
                                    <i class="bi bi-check2-square me-1"></i> Periksa &amp; Nilai
                                </a>

                                <form action="<?= base_url('dosen/assignments/delete/' . $assignId) ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-3 px-3 fw-semibold"
                                            data-confirm="Hapus tugas '<?= esc($a['judul_tugas']) ?>' beserta seluruh pengumpulan mahasiswa?"
                                            data-confirm-title="Hapus Tugas"
                                            data-confirm-ok="Ya, Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- =============================================================== -->
        <!-- PANE 3: DAFTAR PESERTA MAHASISWA                                -->
        <!-- =============================================================== -->
        <div class="tab-pane fade" id="pane-dosen-mahasiswa" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 p-3 rounded-4" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                <div class="small text-muted">
                    Bagikan kode kelas <strong class="text-success"><?= esc($kodeUnik) ?></strong> agar mahasiswa dapat bergabung ke mata kuliah ini.
                </div>
                <button type="button" class="btn btn-sm btn-outline-success fw-bold rounded-3 btn-copy-hero-code" style="min-height: 38px;" data-code="<?= esc($kodeUnik) ?>">
                    <i class="bi bi-clipboard me-1"></i> Salin Kode Kelas
                </button>
            </div>

            <?php if (empty($students)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
                    <p class="small mb-0">Belum ada mahasiswa yang bergabung ke kelas ini.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 dosen-students-table">
                        <thead class="table-light">
                            <tr style="font-size: 0.78rem; text-transform: uppercase; color: #64748B;">
                                <th>Mahasiswa</th>
                                <th>Email</th>
                                <th>Tanggal Bergabung</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $s): ?>
                                <?php
                                    $mhsId   = (int) ($s['user_id'] ?? 0);
                                    $mhsNama = (string) ($s['nama'] ?? 'Mahasiswa');
                                    $inisial = strtoupper(substr($mhsNama, 0, 1));
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="student-avatar-pill"><?= esc($inisial) ?></span>
                                            <span class="fw-bold text-dark" style="font-size: 0.88rem;"><?= esc($mhsNama) ?></span>
                                        </div>
                                    </td>
                                    <td class="small text-muted">
                                        <i class="bi bi-envelope me-1 d-md-none"></i><?= esc($s['email'] ?? '-') ?>
                                    </td>
                                    <td class="small text-muted">
                                        <i class="bi bi-calendar-check me-1 d-md-none"></i><?= !empty($s['tanggal_gabung']) ? date('d M Y, H:i', strtotime($s['tanggal_gabung'])) : '-' ?>
                                    </td>
                                    <td class="text-end">
                                        <form action="<?= base_url('dosen/courses/remove-student/' . $courseId . '/' . $mhsId) ?>" method="post" class="m-0 d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-3"
                                                    data-confirm="Keluarkan mahasiswa '<?= esc($mhsNama) ?>' dari kelas ini?"
                                                    data-confirm-title="Keluarkan Mahasiswa"
                                                    data-confirm-ok="Ya, Keluarkan">
                                                <i class="bi bi-person-x me-1"></i> Keluarkan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER KANAN 1: UNGGAH MATERI BARU (SELARAS DENGAN SIDEBAR MATERI)   -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerUploadMateriCourse" aria-labelledby="drawerUploadMateriCourseLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerUploadMateriCourseLabel">Unggah Materi Baru</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Bagikan modul PDF, PPT, Word, maupun video YouTube ke kelas</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form action="<?= base_url('dosen/materials/upload') ?>"
              method="post"
              enctype="multipart/form-data"
              class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= $courseId ?>">

            <div>
                <div class="drawer-course-pill">
                    <i class="bi bi-journal-bookmark-fill fs-5"></i>
                    <div class="overflow-hidden">
                        <div class="text-muted fw-normal" style="font-size: 0.7rem;">Mata Kuliah Tujuan</div>
                        <div class="text-truncate"><?= esc($course['nama_mata_kuliah']) ?></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Materi <span class="text-danger">*</span></label>
                    <input type="text"
                           name="judul_materi"
                           class="form-control"
                           placeholder="Contoh: Pertemuan 04 - Arsitektur MVC"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ringkasan / Catatan Materi (Opsional)</label>
                    <textarea name="deskripsi"
                              rows="2"
                              class="form-control"
                              placeholder="Tuliskan pokok bahasan atau panduan belajar untuk mahasiswa..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Berkas Modul / Slide</label>
                    <label for="courseMatFileInput" class="attachment-dropzone d-block mb-0">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-cloud-arrow-up fs-5 text-success"></i>
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-dark text-truncate" id="courseMatFileLabel">
                                    Pilih file PDF, PPT, Word, Excel, Gambar, atau ZIP
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                    Mendukung .pdf, .ppt, .pptx, .doc, .docx, .xls, .xlsx, .jpg, .png, .zip
                                </small>
                            </div>
                        </div>
                    </label>
                    <input type="file"
                           name="file_materi"
                           id="courseMatFileInput"
                           class="d-none"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.txt,.jpg,.jpeg,.png,.webp,.zip,.rar">
                </div>

                <div class="mb-3">
                    <label class="form-label">Link Video YouTube / Tautan Materi (Opsional)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-danger">
                            <i class="bi bi-youtube"></i>
                        </span>
                        <input type="url"
                               name="link_referensi"
                               class="form-control border-start-0"
                               placeholder="https://www.youtube.com/watch?v=... atau tautan referensi">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-cloud-arrow-up me-1"></i> Simpan Materi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER KANAN 2: BUAT TUGAS BARU (SELARAS DENGAN SIDEBAR TUGAS)        -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerBuatTugasCourse" aria-labelledby="drawerBuatTugasCourseLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerBuatTugasCourseLabel">Buat Tugas Baru</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Lengkapi detail tugas, berkas materi pendukung, atau link YouTube</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form action="<?= base_url('dosen/assignments/store') ?>"
              method="post"
              enctype="multipart/form-data"
              class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= $courseId ?>">

            <div>
                <div class="drawer-course-pill">
                    <i class="bi bi-journal-bookmark-fill fs-5"></i>
                    <div class="overflow-hidden">
                        <div class="text-muted fw-normal" style="font-size: 0.7rem;">Mata Kuliah Tujuan</div>
                        <div class="text-truncate"><?= esc($course['nama_mata_kuliah']) ?></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Tugas <span class="text-danger">*</span></label>
                    <input type="text"
                           name="judul_tugas"
                           class="form-control"
                           placeholder="Contoh: Tugas Praktikum 02 - REST API"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Batas Waktu Pengumpulan <span class="text-danger">*</span></label>
                    <input type="datetime-local"
                           name="deadline"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instruksi / Deskripsi Tugas</label>
                    <textarea name="deskripsi"
                              rows="3"
                              class="form-control"
                              placeholder="Tuliskan ketentuan pengerjaan dan format berkas yang dikumpulkan..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lampirkan File Pendukung (Opsional)</label>
                    <label for="courseTaskFileInput" class="attachment-dropzone d-block mb-0">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-paperclip fs-5 text-success"></i>
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-dark text-truncate" id="courseTaskFileLabel">
                                    Pilih file PDF, Word, PPT, Excel, Gambar, atau ZIP
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                    Mendukung .pdf, .doc, .docx, .ppt, .pptx, .xls, .xlsx, .jpg, .png, .zip
                                </small>
                            </div>
                        </div>
                    </label>
                    <input type="file"
                           name="file_lampiran"
                           id="courseTaskFileInput"
                           class="d-none"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.txt,.jpg,.jpeg,.png,.webp,.zip,.rar">
                </div>

                <div class="mb-3">
                    <label class="form-label">Link YouTube / Tautan Referensi (Opsional)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-danger">
                            <i class="bi bi-youtube"></i>
                        </span>
                        <input type="url"
                               name="link_referensi"
                               class="form-control border-start-0"
                               placeholder="https://www.youtube.com/watch?v=... atau link materi">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-send me-1"></i> Terbitkan Tugas
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 3: PRATINJAU BERKAS MATERI DOSEN                                    -->
<!-- ========================================================================= -->
<div class="modal fade lms-fullscreen-modal" id="modalPreviewMateriDosen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3 min-width-0">
                    <button type="button" class="btn btn-light btn-sm fw-bold px-3 py-2 rounded-3" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </button>
                    <h6 class="modal-title text-white fw-bold mb-0 text-truncate" id="dosenPreviewTitle">Pratinjau Materi</h6>
                </div>
            </div>
            <div class="modal-body" id="dosenPreviewStage"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-copy-hero-code').forEach(btn => {
        btn.addEventListener('click', function () {
            const code = this.getAttribute('data-code') || '';
            navigator.clipboard.writeText(code).then(() => {
                const orig = this.innerHTML;
                this.innerHTML = '<i class="bi bi-check2-all"></i> <span>Tersalin!</span>';
                setTimeout(() => { this.innerHTML = orig; }, 1600);
            });
        });
    });

    // Update label file terpilih di Side Drawer Materi & Tugas
    const courseMatInput = document.getElementById('courseMatFileInput');
    if (courseMatInput) {
        courseMatInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                document.getElementById('courseMatFileLabel').textContent = this.files[0].name;
            }
        });
    }

    const courseTaskInput = document.getElementById('courseTaskFileInput');
    if (courseTaskInput) {
        courseTaskInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                document.getElementById('courseTaskFileLabel').textContent = this.files[0].name;
            }
        });
    }

    const previewModalEl = document.getElementById('modalPreviewMateriDosen');
    const previewModal   = previewModalEl ? new bootstrap.Modal(previewModalEl) : null;
    const previewStage   = document.getElementById('dosenPreviewStage');
    const previewTitle   = document.getElementById('dosenPreviewTitle');

    if (previewModalEl) {
        previewModalEl.addEventListener('hidden.bs.modal', function () {
            previewStage.innerHTML = '';
        });
    }

    document.querySelectorAll('.btn-preview-dosen-mat').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!previewModal) return;
            const judul = this.getAttribute('data-judul') || 'Pratinjau Materi';
            const ext   = (this.getAttribute('data-ext') || '').toLowerCase();
            const url   = this.getAttribute('data-url') || '';

            previewTitle.textContent = judul;
            if (ext === 'pdf') {
                previewStage.innerHTML = `<iframe src="${url}#toolbar=1&view=FitH" title="${judul}"></iframe>`;
            } else if (['mp4', 'webm', 'ogg', 'mov'].includes(ext)) {
                previewStage.innerHTML = `<video controls style="max-width:100%; max-height:100%;"><source src="${url}"></video>`;
            } else if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                previewStage.innerHTML = `<img src="${url}" alt="${judul}" style="max-width:95%; max-height:92%; object-fit:contain;">`;
            } else {
                previewStage.innerHTML = `
                    <div class="text-center text-white p-4">
                        <i class="bi bi-file-earmark-richtext fs-1 text-success d-block mb-2"></i>
                        <h5 class="fw-bold mb-1">${judul}</h5>
                        <p class="small text-white-50 mb-0">Format berkas .${ext || 'dokumen'} berhasil terunggah dan siap diunduh oleh mahasiswa.</p>
                    </div>`;
            }
            previewModal.show();
        });
    });
});
</script>

<?= $this->endSection() ?>