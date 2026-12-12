<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listAssignments = $assignments ?? [];
    $listCourses     = $courses ?? [];
    $totalTugas      = count($listAssignments);
    $avatarColors    = ['#07513F', '#2563EB', '#7C3AED', '#0D9488', '#D97706', '#E11D48', '#4F46E5'];
?>

<style>
    .assignment-sheet {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 1.75rem 2rem;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .title-accent-bar {
        width: 5px;
        height: 26px;
        border-radius: 999px;
        background: linear-gradient(180deg, #07513F 0%, #0B8067 100%);
        flex-shrink: 0;
    }

    .count-pill-badge {
        background-color: #DDF3EC;
        color: #07513F;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
    }

    /* Toolbar Search & Filter */
    .toolbar-search-box {
        position: relative;
        flex: 1 1 250px;
        max-width: 340px;
    }
    .toolbar-search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 0.9rem;
        pointer-events: none;
    }
    .toolbar-search-input {
        width: 100%;
        background: #F8FAFC !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        padding: 0.55rem 0.95rem 0.55rem 2.4rem !important;
        font-size: 0.85rem !important;
        color: #1E293B !important;
        transition: all 0.15s ease;
    }
    .toolbar-search-input:focus {
        background: #FFFFFF !important;
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.1) !important;
    }

    .toolbar-filter-control {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        padding: 0.52rem 0.9rem !important;
        font-size: 0.84rem !important;
        font-weight: 600;
        color: #334155 !important;
        cursor: pointer;
    }
    .toolbar-filter-control:focus {
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.1) !important;
    }

    /* Tabel Modern */
    .modern-bulk-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .modern-bulk-table thead th {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94A3B8;
        padding: 0.85rem 0.75rem;
        border-bottom: 1px solid #F1F5F9;
        white-space: nowrap;
    }
    .modern-bulk-table tbody tr {
        transition: background-color 0.15s ease;
    }
    .modern-bulk-table tbody tr:hover {
        background-color: #F8FAFC;
    }
    .modern-bulk-table tbody tr.row-selected {
        background-color: #F0FDF9;
    }
    .modern-bulk-table tbody td {
        padding: 0.95rem 0.75rem;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
        font-size: 0.86rem;
    }

    .bulk-checkbox {
        width: 18px;
        height: 18px;
        border-radius: 6px;
        border: 1.5px solid #CBD5E1;
        cursor: pointer;
        accent-color: #07513F;
        margin: 0;
        display: block;
    }

    .mk-circle-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        letter-spacing: 0.02em;
    }

    /* Status Pill Bertitik */
    .status-dot-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.32rem 0.75rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-dot-pill .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }
    .status-dot-pill.active-task {
        background-color: #DCFCE7;
        color: #15803D;
    }
    .status-dot-pill.active-task .dot {
        background-color: #16A34A;
    }
    .status-dot-pill.expired-task {
        background-color: #F1F5F9;
        color: #64748B;
    }
    .status-dot-pill.expired-task .dot {
        background-color: #94A3B8;
    }

    /* Badge Lampiran (File & YouTube) */
    .attach-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0.25rem 0.6rem;
        border-radius: 8px;
        font-size: 0.73rem;
        font-weight: 700;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }
    .attach-chip-file {
        background-color: #EFF6FF;
        color: #1D4ED8;
        border-color: #DBEAFE;
    }
    .attach-chip-file:hover {
        background-color: #DBEAFE;
        color: #1E40AF;
    }
    .attach-chip-yt {
        background-color: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }
    .attach-chip-yt:hover {
        background-color: #FEE2E2;
        color: #B91C1C;
    }

    /* Area Upload Lampiran di Drawer */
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

    /* Floating Bulk Action Bar */
    .floating-bulk-bar {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translate(-50%, 140%);
        background-color: #1E293B;
        color: #FFFFFF;
        padding: 0.65rem 1rem;
        border-radius: 16px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.32);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        z-index: 1045;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .floating-bulk-bar.visible {
        transform: translate(-50%, 0);
    }
    .bulk-count-circle {
        min-width: 28px;
        height: 28px;
        padding: 0 8px;
        border-radius: 50%;
        background-color: #0B8067;
        color: #FFFFFF;
        font-weight: 800;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-bulk-primary {
        background-color: #10B981;
        color: #FFFFFF;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.82rem;
        padding: 0.48rem 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s ease;
    }
    .btn-bulk-primary:hover {
        background-color: #059669;
        color: #FFFFFF;
    }
    .btn-bulk-danger {
        background-color: rgba(239, 68, 68, 0.16);
        color: #FCA5A5;
        border: 1px solid rgba(239, 68, 68, 0.35);
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.82rem;
        padding: 0.46rem 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .btn-bulk-danger:hover {
        background-color: #EF4444;
        color: #FFFFFF;
    }
    .btn-bulk-close {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.06);
        color: #CBD5E1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-bulk-close:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #FFFFFF;
    }

    /* =========================================================================
       MOBILE CARD & TOOLBAR OPTIMIZATION (<= 767.98px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        .assignment-sheet {
            padding: 1.15rem 0.9rem;
            border-radius: 18px;
        }
        .assignment-header-bar {
            align-items: stretch !important;
        }
        .assignment-header-bar > button {
            width: 100%;
            min-height: 44px;
        }

        .task-toolbar-grid {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem !important;
            width: 100%;
        }
        .task-toolbar-grid .toolbar-search-box {
            grid-column: 1 / -1;
            max-width: none;
            width: 100%;
        }
        .task-toolbar-grid #taskStatusFilter,
        .task-toolbar-grid #taskCourseFilter {
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            font-size: 0.8rem !important;
        }
        .task-toolbar-grid .task-date-filter-wrap {
            grid-column: 1 / -1;
            display: flex !important;
            width: 100%;
        }
        .task-toolbar-grid #taskDateFilter {
            flex: 1 1 auto;
            width: 100% !important;
        }

        /* Kartu Tugas Mobile Rapi & Simetris (Override CSS Global) */
        .tasks-bulk-table thead {
            display: flex !important;
            align-items: center;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.75rem;
        }
        .tasks-bulk-table thead tr {
            display: flex !important;
            align-items: center;
            width: 100%;
        }
        .tasks-bulk-table thead th:not(:first-child) {
            display: none !important;
        }
        .tasks-bulk-table thead th:first-child {
            display: flex !important;
            align-items: center;
            gap: 10px;
            padding: 0 !important;
            border: none !important;
            width: 100% !important;
            text-align: left !important;
        }
        .tasks-bulk-table thead th:first-child::after {
            content: "Pilih Semua Tugas";
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: none;
            letter-spacing: 0;
            color: #334155;
        }

        .tasks-bulk-table,
        .tasks-bulk-table tbody {
            display: block !important;
            width: 100% !important;
        }

        .tasks-bulk-table tbody tr {
            display: grid !important;
            grid-template-columns: 24px 1fr auto !important;
            grid-template-areas:
                "chk  code   status"
                "title title status"
                "mk    mk     mk"
                "att   att    att"
                "dl    dl     sub"
                "act   act    act" !important;
            align-items: center !important;
            column-gap: 0.55rem !important;
            row-gap: 0.55rem !important;
            background: #FFFFFF !important;
            border: 1px solid #E2E8F0 !important;
            border-radius: 16px !important;
            padding: 1rem !important;
            margin-bottom: 0.85rem !important;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04) !important;
        }
        .tasks-bulk-table tbody tr.row-selected {
            border-color: #0B8067 !important;
            background-color: #F0FDF9 !important;
        }
        .tasks-bulk-table tbody td {
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            width: auto !important;
            min-width: 0 !important;
            text-align: left !important;
            position: static !important;
        }

        /* Baris 1: Checkbox sejajar vertikal dengan Kode TSK-001 & Badge Status */
        .tasks-bulk-table tbody td:nth-child(1) {
            grid-area: chk;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }
        .tasks-bulk-table tbody td:nth-child(2) {
            grid-area: code;
            font-size: 0.78rem !important;
            font-weight: 800 !important;
            color: #64748B !important;
            letter-spacing: 0.03em;
            line-height: 1 !important;
        }
        .tasks-bulk-table tbody td:nth-child(7) {
            grid-area: status;
            justify-self: end;
        }
        .tasks-bulk-table tbody td:nth-child(7) .status-dot-pill {
            padding: 0.28rem 0.68rem;
            font-size: 0.72rem;
        }

        /* Baris 2: Judul Tugas & Deskripsi */
        .tasks-bulk-table tbody td:nth-child(3) {
            grid-area: title;
            margin-top: 0.1rem !important;
        }
        .tasks-bulk-table tbody td:nth-child(3) > div {
            font-size: 0.98rem !important;
            font-weight: 800 !important;
            color: #0F172A !important;
            line-height: 1.35 !important;
        }
        .tasks-bulk-table tbody td:nth-child(3) small {
            display: -webkit-box !important;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            white-space: normal !important;
            max-width: 100% !important;
            margin-top: 0.2rem;
            font-size: 0.78rem !important;
            line-height: 1.45 !important;
        }

        /* Baris 3: Box Mata Kuliah */
        .tasks-bulk-table tbody td:nth-child(4) {
            grid-area: mk;
            background: #F8FAFC !important;
            border: 1px solid #F1F5F9 !important;
            border-radius: 12px !important;
            padding: 0.55rem 0.7rem !important;
            margin-top: 0.15rem !important;
        }
        .tasks-bulk-table tbody td:nth-child(4) .mk-circle-avatar {
            width: 28px;
            height: 28px;
            font-size: 0.68rem;
        }

        /* Baris 4: Lampiran (Sembunyikan jika tidak ada lampiran agar tidak jadi tanda '-' menggantung) */
        .tasks-bulk-table tbody td:nth-child(5) {
            grid-area: att;
        }
        .tasks-bulk-table tbody td:nth-child(5).no-attachment-cell {
            display: none !important;
        }

        /* Baris 5: Tenggat 1 baris penuh di kiri + Pill Terkumpul di kanan */
        .tasks-bulk-table tbody td:nth-child(6) {
            grid-area: dl;
            white-space: nowrap !important;
            font-size: 0.8rem !important;
            font-weight: 600 !important;
            color: #475569 !important;
            display: flex !important;
            align-items: center;
            gap: 5px;
        }
        .tasks-bulk-table tbody td:nth-child(8) {
            grid-area: sub;
            justify-self: end;
            white-space: nowrap !important;
        }
        .tasks-bulk-table tbody td:nth-child(8) a.badge {
            padding: 0.35rem 0.7rem !important;
            font-size: 0.74rem !important;
            background-color: #E6F4F0 !important;
            color: #07513F !important;
        }

        /* Baris 6: Tombol Aksi Edit & Hapus 2 Kolom Simetris */
        .tasks-bulk-table tbody td:nth-child(9) {
            grid-area: act;
            padding-top: 0.7rem !important;
            margin-top: 0.15rem !important;
            border-top: 1px solid #F1F5F9 !important;
        }
        .tasks-bulk-table tbody td:nth-child(9) > div {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            gap: 0.55rem !important;
        }
        .tasks-bulk-table tbody td:nth-child(9) .btn {
            width: 100%;
            min-height: 40px;
            border-radius: 10px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.82rem;
            font-weight: 700;
        }
        .tasks-bulk-table tbody td:nth-child(9) .btn-open-edit-task {
            background: #F0FDF9 !important;
            border-color: #B7E4D6 !important;
            color: #07513F !important;
        }
        .tasks-bulk-table tbody td:nth-child(9) a.text-danger {
            background: #FEF2F2 !important;
            border-color: #FECACA !important;
            color: #DC2626 !important;
        }

        .floating-bulk-bar {
            width: calc(100% - 1.25rem);
            bottom: 14px;
            padding: 0.55rem 0.75rem;
            gap: 0.45rem;
            justify-content: space-between;
        }
        .btn-bulk-primary,
        .btn-bulk-danger {
            padding: 0.45rem 0.65rem;
            font-size: 0.75rem;
        }
    }
</style>

<div class="assignment-sheet">
    <!-- HEADER JUDUL + BADGE TOTAL + TOMBOL BUAT TUGAS -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 assignment-header-bar">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="title-accent-bar"></span>
            <h4 class="fw-bold mb-0" style="color: #1E293B; letter-spacing: -0.02em;">Kelola Tugas</h4>
            <span class="count-pill-badge ms-1"><?= $totalTugas ?> tugas</span>
        </div>

        <button type="button"
                class="btn btn-stack px-3 py-2 rounded-3"
                data-bs-toggle="offcanvas"
                data-bs-target="#drawerBuatTugas"
                aria-controls="drawerBuatTugas">
            <i class="bi bi-plus-lg me-1"></i> Buat Tugas Baru
        </button>
    </div>

    <?php if (empty($listAssignments)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-clipboard-x fs-1 d-block mb-2 opacity-50"></i>
            <p class="mb-2 small">Belum ada tugas yang diterbitkan untuk mahasiswa.</p>
            <button type="button"
                    class="btn btn-sm btn-outline-success rounded-3 px-3"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#drawerBuatTugas">
                <i class="bi bi-plus-circle me-1"></i> Terbitkan Tugas Pertama
            </button>
        </div>
    <?php else: ?>
        <!-- TOOLBAR: SEARCH, STATUS, MATA KULIAH & TANGGAL -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3 pb-2">
            <div class="d-flex align-items-center flex-wrap gap-2 flex-grow-1 task-toolbar-grid">
                <div class="toolbar-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="taskSearchInput"
                           class="form-control toolbar-search-input"
                           placeholder="Cari judul tugas, instruksi, atau MK...">
                </div>

                <select id="taskStatusFilter" class="form-select toolbar-filter-control" style="width: auto; min-width: 145px;">
                    <option value="all">Status: Semua</option>
                    <option value="active">Aktif</option>
                    <option value="expired">Berakhir</option>
                </select>

                <select id="taskCourseFilter" class="form-select toolbar-filter-control" style="width: auto; max-width: 210px;">
                    <option value="all">Mata Kuliah: Semua</option>
                    <?php foreach ($listCourses as $c): ?>
                        <option value="<?= esc($c['course_id']) ?>">
                            <?= esc($c['nama_mata_kuliah']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="d-inline-flex align-items-center gap-1 task-date-filter-wrap">
                    <input type="date"
                           id="taskDateFilter"
                           class="form-control toolbar-filter-control"
                           title="Filter berdasarkan tanggal tenggat"
                           style="width: auto;">
                    <button type="button"
                            id="resetTaskDateBtn"
                            class="btn btn-sm btn-light border d-none"
                            title="Hapus filter tanggal"
                            style="border-radius: 10px; padding: 0.5rem 0.65rem;">
                        <i class="bi bi-x-lg small"></i>
                    </button>
                </div>
            </div>

            <div class="text-muted small fw-semibold" id="taskVisibleCounterText" style="font-size: 0.8rem;">
                Menampilkan <?= $totalTugas ?> tugas
            </div>
        </div>

        <!-- TABEL MODERN -->
        <div class="table-responsive">
            <table class="modern-bulk-table tasks-bulk-table">
                <thead>
                    <tr>
                        <th style="width: 42px;" class="text-center">
                            <input type="checkbox" id="taskSelectAllCheckbox" class="bulk-checkbox" title="Pilih semua yang tampil">
                        </th>
                        <th style="width: 90px;">KODE</th>
                        <th>JUDUL TUGAS &amp; INSTRUKSI</th>
                        <th>MATA KULIAH</th>
                        <th style="width: 170px;">LAMPIRAN</th>
                        <th style="width: 135px;">TENGGAT</th>
                        <th style="width: 115px;">STATUS</th>
                        <th style="width: 95px;" class="text-center">TERKUMPUL</th>
                        <th style="width: 105px;" class="text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listAssignments as $i => $a): ?>
                        <?php
                            $taskId       = (int) ($a['assignment_id'] ?? 0);
                            $courseId     = (string) ($a['course_id'] ?? '');
                            $judulTugas   = (string) ($a['judul_tugas'] ?? '-');
                            $deskripsi    = (string) ($a['deskripsi'] ?? '');
                            $namaMk       = (string) ($a['nama_mata_kuliah'] ?? '-');
                            $totalKumpul  = (int) ($a['total_kumpul'] ?? 0);
                            $fileLampiran = (string) ($a['file_lampiran'] ?? '');
                            $linkRef      = (string) ($a['link_referensi'] ?? '');
                            $hasAttach    = ($fileLampiran !== '' || $linkRef !== '');
                            $fileExt      = $fileLampiran !== '' ? strtolower(pathinfo($fileLampiran, PATHINFO_EXTENSION)) : '';

                            $isYoutube = preg_match('/(youtube\.com|youtu\.be)/i', $linkRef) === 1;

                            $ts         = !empty($a['deadline']) ? strtotime($a['deadline']) : 0;
                            $lewat      = $ts > 0 && $ts < time();
                            $statusKey  = $lewat ? 'expired' : 'active';
                            $isoDate    = $ts > 0 ? date('Y-m-d', $ts) : '';
                            $dtLocalVal = $ts > 0 ? date('Y-m-d\TH:i', $ts) : '';
                            $shortDate  = $ts > 0 ? date('d M, H:i', $ts) : '-';

                            $parts   = preg_split('/\s+/', trim($namaMk));
                            $inisial = '';
                            foreach (array_slice($parts, 0, 2) as $p) {
                                if ($p !== '') {
                                    $inisial .= strtoupper(mb_substr($p, 0, 1));
                                }
                            }
                            if ($inisial === '') {
                                $inisial = 'MK';
                            }
                            $bgColor   = $avatarColors[$i % count($avatarColors)];
                            $searchStr = strtolower($judulTugas . ' ' . $deskripsi . ' ' . $namaMk . ' tsk-' . ($i + 1));

                            $docIcon = 'bi-file-earmark-text';
                            if ($fileExt === 'pdf') {
                                $docIcon = 'bi-file-earmark-pdf-fill text-danger';
                            } elseif (in_array($fileExt, ['doc', 'docx'], true)) {
                                $docIcon = 'bi-file-earmark-word-fill text-primary';
                            } elseif (in_array($fileExt, ['ppt', 'pptx'], true)) {
                                $docIcon = 'bi-file-earmark-ppt-fill text-warning';
                            } elseif (in_array($fileExt, ['xls', 'xlsx', 'csv'], true)) {
                                $docIcon = 'bi-file-earmark-excel-fill text-success';
                            } elseif (in_array($fileExt, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                                $docIcon = 'bi-file-earmark-image-fill text-info';
                            }
                        ?>
                        <tr class="task-row"
                            data-id="<?= $taskId ?>"
                            data-judul="<?= esc($judulTugas) ?>"
                            data-status="<?= $statusKey ?>"
                            data-course="<?= esc($courseId) ?>"
                            data-date="<?= esc($isoDate) ?>"
                            data-search="<?= esc($searchStr) ?>">
                            <td class="text-center">
                                <input type="checkbox" class="bulk-checkbox task-row-checkbox" value="<?= $taskId ?>">
                            </td>
                            <td class="fw-bold" style="color: #475569; font-size: 0.82rem;">
                                TSK-<?= str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT) ?>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #1E293B; line-height: 1.25;"><?= esc($judulTugas) ?></div>
                                <?php if ($deskripsi !== ''): ?>
                                    <small class="text-muted d-block text-truncate" style="max-width: 270px; font-size: 0.74rem;">
                                        <?= esc($deskripsi) ?>
                                    </small>
                                <?php else: ?>
                                    <small class="text-muted fst-italic" style="font-size: 0.73rem;">Tanpa instruksi tambahan</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mk-circle-avatar" style="background-color: <?= $bgColor ?>;">
                                        <?= esc($inisial) ?>
                                    </span>
                                    <span class="fw-semibold small" style="color: #334155;"><?= esc($namaMk) ?></span>
                                </div>
                            </td>
                            <td class="<?= !$hasAttach ? 'no-attachment-cell' : '' ?>">
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <?php if ($fileLampiran !== ''): ?>
                                        <button type="button"
                                                class="attach-chip attach-chip-file btn-preview-attachment"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalPreviewLampiran"
                                                data-type="file"
                                                data-id="<?= $taskId ?>"
                                                data-judul="<?= esc($judulTugas) ?>"
                                                data-ext="<?= esc($fileExt) ?>"
                                                title="Lihat berkas lampiran">
                                            <i class="bi <?= $docIcon ?>"></i>
                                            <?= strtoupper($fileExt ?: 'FILE') ?>
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($linkRef !== ''): ?>
                                        <button type="button"
                                                class="attach-chip <?= $isYoutube ? 'attach-chip-yt' : 'attach-chip-file' ?> btn-preview-attachment"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalPreviewLampiran"
                                                data-type="link"
                                                data-url="<?= esc($linkRef) ?>"
                                                data-judul="<?= esc($judulTugas) ?>"
                                                title="Buka tautan referensi / video">
                                            <i class="bi <?= $isYoutube ? 'bi-youtube' : 'bi-link-45deg' ?>"></i>
                                            <?= $isYoutube ? 'YouTube' : 'Tautan' ?>
                                        </button>
                                    <?php endif; ?>

                                    <?php if (!$hasAttach): ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-muted fw-medium" style="font-size: 0.82rem;">
                                <i class="bi bi-clock d-md-none text-success"></i>
                                <span><?= $shortDate ?></span>
                            </td>
                            <td>
                                <?php if ($lewat): ?>
                                    <span class="status-dot-pill expired-task">
                                        <span class="dot"></span> Berakhir
                                    </span>
                                <?php else: ?>
                                    <span class="status-dot-pill active-task">
                                        <span class="dot"></span> Aktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('dosen/grading') ?>"
                                   class="badge rounded-pill text-decoration-none px-2 py-1"
                                   style="background-color: #F1F5F9; color: #07513F; font-size: 0.74rem; font-weight: 700;"
                                   title="Lihat pengumpulan di halaman Penilaian">
                                    <?= $totalKumpul ?> berkas
                                </a>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-light border rounded-3 px-2 py-1 btn-open-edit-task"
                                            data-bs-toggle="offcanvas"
                                            data-bs-target="#drawerEditTugas"
                                            data-id="<?= $taskId ?>"
                                            data-course="<?= esc($courseId) ?>"
                                            data-judul="<?= esc($judulTugas) ?>"
                                            data-deadline="<?= esc($dtLocalVal) ?>"
                                            data-deskripsi="<?= esc($deskripsi) ?>"
                                            data-file="<?= esc($fileLampiran) ?>"
                                            data-link="<?= esc($linkRef) ?>"
                                            title="Edit Tugas">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-md-none">Edit</span>
                                    </button>
                                    <a href="<?= base_url('dosen/assignments/delete/' . $taskId) ?>"
                                       data-confirm="Hapus tugas &quot;<?= esc($judulTugas) ?>&quot;? Seluruh berkas pengumpulan dan nilai mahasiswa pada tugas ini juga akan ikut terhapus permanen."
                                       data-confirm-title="Hapus Tugas Perkuliahan"
                                       data-confirm-ok="Ya, Hapus Tugas"
                                       data-confirm-tone="danger"
                                       class="btn btn-sm btn-light border rounded-3 px-2 py-1 text-danger"
                                       title="Hapus Tugas">
                                        <i class="bi bi-trash3"></i>
                                        <span class="d-md-none">Hapus</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pesan Hasil Filter Kosong -->
        <div id="emptyTaskFilterState" class="text-center py-5 text-muted d-none">
            <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Tidak ditemukan tugas yang sesuai dengan filter atau kata kunci Anda.</p>
        </div>

        <!-- Footer Tabel -->
        <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top flex-wrap gap-2">
            <small class="text-muted" style="font-size: 0.78rem;">
                Tips: Klik lencana lampiran untuk pratinjau dokumen atau memutar video YouTube langsung.
            </small>
            <small class="fw-semibold text-muted" style="font-size: 0.78rem;">
                Total <?= $totalTugas ?> tugas diterbitkan
            </small>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- MODAL PRATINJAU LAMPIRAN TUGAS (PDF, GAMBAR, VIDEO YOUTUBE, DOKUMEN)      -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalPreviewLampiran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="overflow-hidden pe-3">
                    <h6 class="modal-title mb-0 text-truncate" id="lampiranModalTitle">Lampiran Pendukung Tugas</h6>
                    <small class="text-muted d-block text-truncate" id="lampiranModalSubtitle" style="font-size: 0.76rem;">
                        Pratinjau langsung tanpa mengunduh file ke perangkat
                    </small>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="#" id="lampiranOpenTabBtn" target="_blank" class="btn btn-sm btn-light border" style="border-radius: 8px; font-size: 0.78rem; font-weight: 600;">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Tab Baru
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
            </div>
            <div class="modal-body p-0" style="background-color: #0F172A;">
                <div id="lampiranIframeBox" style="height: 75vh; width: 100%; background: #FFFFFF;">
                    <iframe id="lampiranPreviewFrame"
                            src=""
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="width: 100%; height: 100%; border: none;"
                            title="Pratinjau Lampiran Tugas"></iframe>
                </div>

                <!-- Fallback untuk format Word (.doc/.docx) & PowerPoint (.ppt/.pptx) -->
                <div id="lampiranOfficeFallback" class="text-center py-5 px-4 d-none" style="background: #FFFFFF;">
                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                         style="width: 64px; height: 64px; background: #EFF6FF; color: #1D4ED8; font-size: 1.7rem;">
                        <i class="bi bi-file-earmark-word-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1" id="lampiranFallbackHeading">Dokumen Microsoft Office</h6>
                    <p class="text-muted small mx-auto mb-3" style="max-width: 450px;">
                        File format Word/PowerPoint/Excel tidak dapat dirender langsung di browser lokal. Anda dapat membuka atau mengunduhnya melalui tombol di bawah.
                    </p>
                    <a href="#" id="lampiranDownloadBtn" class="btn btn-stack btn-sm px-4">
                        <i class="bi bi-download me-1"></i> Unduh Berkas Lampiran
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- FLOATING BULK ACTION BAR                                                  -->
<!-- ========================================================================= -->
<div class="floating-bulk-bar" id="taskFloatingBulkBar">
    <div class="d-flex align-items-center gap-2">
        <span class="bulk-count-circle" id="taskSelectedCountNum">0</span>
        <span class="small fw-semibold">dipilih</span>
    </div>

    <button type="button"
            class="btn-bulk-primary"
            data-bs-toggle="offcanvas"
            data-bs-target="#drawerBulkDeadline">
        <i class="bi bi-calendar-event"></i> Ubah Tenggat
    </button>

    <form action="<?= base_url('dosen/assignments/bulk-delete') ?>"
          method="post"
          class="m-0">
        <?= csrf_field() ?>
        <input type="hidden" name="assignment_ids" id="bulkDeleteTaskIdsInput" value="">
        <button type="submit"
                class="btn-bulk-danger"
                data-confirm="Yakin ingin menghapus seluruh tugas yang dipilih beserta data pengumpulan mahasiswanya?"
                data-confirm-title="Hapus Banyak Tugas"
                data-confirm-ok="Ya, Hapus Semua"
                data-confirm-tone="danger">
            <i class="bi bi-trash3"></i> Hapus
        </button>
    </form>

    <button type="button" class="btn-bulk-close" id="taskClearSelectionBtn" title="Batalkan pilihan">
        <i class="bi bi-x-lg" style="font-size: 0.8rem;"></i>
    </button>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER 1: BUAT TUGAS BARU (DENGAN FILE & LINK YOUTUBE)               -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerBuatTugas" aria-labelledby="drawerBuatTugasLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerBuatTugasLabel">Buat Tugas Baru</h5>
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
            <div>
                <div class="mb-3">
                    <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach ($listCourses as $c): ?>
                            <option value="<?= esc($c['course_id']) ?>">
                                <?= esc($c['nama_mata_kuliah']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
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
                    <label for="createTaskFileInput" class="attachment-dropzone d-block mb-0">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-paperclip fs-5 text-success"></i>
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-dark text-truncate" id="createTaskFileLabel">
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
                           id="createTaskFileInput"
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
<!-- SIDE DRAWER 2: EDIT TUGAS & LAMPIRAN                                      -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerEditTugas" aria-labelledby="drawerEditTugasLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerEditTugasLabel">Edit Detail &amp; Lampiran Tugas</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Perbarui instruksi, tenggat, berkas pendukung, atau link YouTube.</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form id="formEditTugas"
              action=""
              method="post"
              enctype="multipart/form-data"
              class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="mb-3">
                    <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                    <select name="course_id" id="editTaskCourseId" class="form-select" required>
                        <?php foreach ($listCourses as $c): ?>
                            <option value="<?= esc($c['course_id']) ?>">
                                <?= esc($c['nama_mata_kuliah']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Tugas <span class="text-danger">*</span></label>
                    <input type="text"
                           name="judul_tugas"
                           id="editTaskJudul"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Batas Waktu Pengumpulan <span class="text-danger">*</span></label>
                    <input type="datetime-local"
                           name="deadline"
                           id="editTaskDeadline"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instruksi / Deskripsi Tugas</label>
                    <textarea name="deskripsi"
                              id="editTaskDeskripsi"
                              rows="3"
                              class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Berkas Lampiran Pendukung</label>

                    <div id="editExistingFileBox" class="d-none align-items-center justify-content-between p-2 px-3 rounded-3 mb-2" style="background: #EFF6FF; border: 1px solid #BFDBFE;">
                        <span class="small fw-semibold text-primary text-truncate" id="editExistingFileName">
                            <i class="bi bi-file-earmark-check me-1"></i> Lampiran terpasang
                        </span>
                        <div class="form-check m-0 ms-2">
                            <input class="form-check-input" type="checkbox" name="hapus_lampiran" value="1" id="hapusLampiranCheck">
                            <label class="form-check-label small text-danger fw-semibold" for="hapusLampiranCheck">
                                Hapus
                            </label>
                        </div>
                    </div>

                    <label for="editTaskFileInput" class="attachment-dropzone d-block mb-0">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-upload fs-5 text-success"></i>
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-dark text-truncate" id="editTaskFileLabel">
                                    Unggah berkas baru (PDF, Word, PPT, Excel, ZIP)
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                    Biarkan kosong jika tidak ingin mengganti berkas
                                </small>
                            </div>
                        </div>
                    </label>
                    <input type="file"
                           name="file_lampiran"
                           id="editTaskFileInput"
                           class="d-none"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.txt,.jpg,.jpeg,.png,.webp,.zip,.rar">
                </div>

                <div class="mb-3">
                    <label class="form-label">Link YouTube / Tautan Referensi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-danger">
                            <i class="bi bi-youtube"></i>
                        </span>
                        <input type="url"
                               name="link_referensi"
                               id="editTaskLink"
                               class="form-control border-start-0"
                               placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER 3: UBAH TENGGAT WAKTU MASSAL                                  -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerBulkDeadline" aria-labelledby="drawerBulkDeadlineLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerBulkDeadlineLabel">Ubah Tenggat Sekaligus</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Terapkan tenggat baru untuk seluruh tugas terpilih.</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form action="<?= base_url('dosen/assignments/bulk-deadline') ?>" method="post" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <input type="hidden" name="assignment_ids" id="bulkDeadlineTaskIdsInput" value="">

            <div>
                <div class="p-3 rounded-4 mb-4" style="background: #F0FDF9; border: 1px solid #B7E4D6;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-bold small" style="color: #07513F;">
                            <i class="bi bi-journal-check me-1"></i> Tugas Terpilih
                        </span>
                        <span class="badge rounded-pill px-2 py-1" style="background: #07513F; color: #FFFFFF; font-size: 0.72rem;" id="bulkTaskBadgeCount">
                            0 Tugas
                        </span>
                    </div>
                    <div id="bulkSelectedTasksList" class="small text-muted" style="max-height: 110px; overflow-y: auto; line-height: 1.55;"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Batas Waktu Pengumpulan Baru <span class="text-danger">*</span></label>
                    <input type="datetime-local"
                           name="deadline"
                           class="form-control"
                           required>
                    <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                        Seluruh tugas yang dicentang akan otomatis mengikuti jadwal tenggat ini.
                    </small>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-check2-all me-1"></i> Terapkan Tenggat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput   = document.getElementById('taskSearchInput');
    const statusFilter  = document.getElementById('taskStatusFilter');
    const courseFilter  = document.getElementById('taskCourseFilter');
    const dateFilter    = document.getElementById('taskDateFilter');
    const resetDateBtn  = document.getElementById('resetTaskDateBtn');
    const rows          = Array.from(document.querySelectorAll('.task-row'));
    const emptyState    = document.getElementById('emptyTaskFilterState');
    const visibleText   = document.getElementById('taskVisibleCounterText');
    const selectAllCb   = document.getElementById('taskSelectAllCheckbox');
    const floatingBar   = document.getElementById('taskFloatingBulkBar');
    const selectedNumEl = document.getElementById('taskSelectedCountNum');
    const clearSelBtn   = document.getElementById('taskClearSelectionBtn');

    function toYoutubeEmbedUrl(url) {
        const regExp = /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
        const match  = url.match(regExp);
        return match && match[1] ? 'https://www.youtube.com/embed/' + match[1] + '?autoplay=1' : null;
    }

    const inlineExt = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'txt'];

    document.querySelectorAll('.btn-preview-attachment').forEach(btn => {
        btn.addEventListener('click', function () {
            const type  = this.getAttribute('data-type');
            const judul = this.getAttribute('data-judul') || 'Lampiran Tugas';

            const iframeBox   = document.getElementById('lampiranIframeBox');
            const iframeEl    = document.getElementById('lampiranPreviewFrame');
            const fallbackBox = document.getElementById('lampiranOfficeFallback');
            const openTabBtn  = document.getElementById('lampiranOpenTabBtn');
            const dlBtn       = document.getElementById('lampiranDownloadBtn');

            document.getElementById('lampiranModalTitle').textContent = 'Lampiran: ' + judul;

            if (type === 'link') {
                const rawUrl   = this.getAttribute('data-url') || '';
                const embedUrl = toYoutubeEmbedUrl(rawUrl);

                openTabBtn.href = rawUrl;
                fallbackBox.classList.add('d-none');
                iframeBox.classList.remove('d-none');

                if (embedUrl) {
                    document.getElementById('lampiranModalSubtitle').textContent = 'Pemutar Video YouTube Tersemat';
                    iframeEl.src = embedUrl;
                } else {
                    document.getElementById('lampiranModalSubtitle').textContent = rawUrl;
                    iframeEl.src = rawUrl;
                }
            } else {
                const id         = this.getAttribute('data-id');
                const ext        = (this.getAttribute('data-ext') || '').toLowerCase();
                const previewUrl = '<?= base_url('dosen/assignments/attachment') ?>/' + id;
                const dlUrl      = previewUrl + '?mode=download';

                openTabBtn.href = previewUrl;
                dlBtn.href      = dlUrl;

                if (inlineExt.includes(ext)) {
                    document.getElementById('lampiranModalSubtitle').textContent = 'Pratinjau dokumen langsung di browser';
                    fallbackBox.classList.add('d-none');
                    iframeBox.classList.remove('d-none');
                    iframeEl.src = previewUrl;
                } else {
                    document.getElementById('lampiranModalSubtitle').textContent = 'Berkas format .' + ext.toUpperCase();
                    document.getElementById('lampiranFallbackHeading').textContent = 'Berkas Lampiran (.' + ext.toUpperCase() + ')';
                    iframeEl.src = '';
                    iframeBox.classList.add('d-none');
                    fallbackBox.classList.remove('d-none');
                }
            }
        });
    });

    const lampiranModalEl = document.getElementById('modalPreviewLampiran');
    if (lampiranModalEl) {
        lampiranModalEl.addEventListener('hidden.bs.modal', function () {
            document.getElementById('lampiranPreviewFrame').src = '';
        });
    }

    const createFileInput = document.getElementById('createTaskFileInput');
    if (createFileInput) {
        createFileInput.addEventListener('change', function () {
            const label = document.getElementById('createTaskFileLabel');
            if (this.files && this.files[0]) {
                label.textContent = this.files[0].name;
            }
        });
    }

    const editFileInput = document.getElementById('editTaskFileInput');
    if (editFileInput) {
        editFileInput.addEventListener('change', function () {
            const label = document.getElementById('editTaskFileLabel');
            if (this.files && this.files[0]) {
                label.textContent = this.files[0].name;
            }
        });
    }

    function applyTaskFilters() {
        const keyword  = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const status   = statusFilter ? statusFilter.value : 'all';
        const courseId = courseFilter ? courseFilter.value : 'all';
        const dateVal  = dateFilter ? dateFilter.value : '';

        if (resetDateBtn) {
            resetDateBtn.classList.toggle('d-none', dateVal === '');
        }

        let visibleCount = 0;

        rows.forEach(row => {
            const rowSearch = row.getAttribute('data-search') || '';
            const rowStatus = row.getAttribute('data-status') || '';
            const rowCourse = row.getAttribute('data-course') || '';
            const rowDate   = row.getAttribute('data-date') || '';

            const matchSearch = keyword === '' || rowSearch.includes(keyword);
            const matchStatus = status === 'all' || rowStatus === status;
            const matchCourse = courseId === 'all' || rowCourse === courseId;
            const matchDate   = dateVal === '' || rowDate === dateVal;

            if (matchSearch && matchStatus && matchCourse && matchDate) {
                row.classList.remove('d-none');
                visibleCount++;
            } else {
                row.classList.add('d-none');
                const cb = row.querySelector('.task-row-checkbox');
                if (cb && cb.checked) {
                    cb.checked = false;
                    row.classList.remove('row-selected');
                }
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount > 0);
        }
        if (visibleText) {
            visibleText.textContent = 'Menampilkan ' + visibleCount + ' tugas';
        }

        syncTaskSelectionUI();
    }

    if (searchInput)  searchInput.addEventListener('input', applyTaskFilters);
    if (statusFilter) statusFilter.addEventListener('change', applyTaskFilters);
    if (courseFilter) courseFilter.addEventListener('change', applyTaskFilters);
    if (dateFilter)   dateFilter.addEventListener('change', applyTaskFilters);
    if (resetDateBtn) {
        resetDateBtn.addEventListener('click', function () {
            dateFilter.value = '';
            applyTaskFilters();
        });
    }

    function syncTaskSelectionUI() {
        const visibleRows  = rows.filter(r => !r.classList.contains('d-none'));
        const checkedBoxes = visibleRows
            .map(r => r.querySelector('.task-row-checkbox'))
            .filter(cb => cb && cb.checked);

        const selectedIds    = [];
        const selectedTitles = [];

        rows.forEach(row => {
            const cb = row.querySelector('.task-row-checkbox');
            if (cb && cb.checked) {
                row.classList.add('row-selected');
                selectedIds.push(cb.value);
                selectedTitles.push(row.getAttribute('data-judul') || 'Tugas');
            } else {
                row.classList.remove('row-selected');
            }
        });

        if (selectAllCb) {
            selectAllCb.checked = visibleRows.length > 0 && checkedBoxes.length === visibleRows.length;
            selectAllCb.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < visibleRows.length;
        }

        if (selectedNumEl) {
            selectedNumEl.textContent = selectedIds.length;
        }

        if (floatingBar) {
            floatingBar.classList.toggle('visible', selectedIds.length > 0);
        }

        const joinedIds = selectedIds.join(',');
        const delInput  = document.getElementById('bulkDeleteTaskIdsInput');
        const dlInput   = document.getElementById('bulkDeadlineTaskIdsInput');
        const badgeCnt  = document.getElementById('bulkTaskBadgeCount');
        const listEl    = document.getElementById('bulkSelectedTasksList');

        if (delInput) delInput.value = joinedIds;
        if (dlInput)  dlInput.value  = joinedIds;
        if (badgeCnt) badgeCnt.textContent = selectedIds.length + ' Tugas';
        if (listEl) {
            listEl.innerHTML = selectedTitles.length > 0
                ? selectedTitles.map(t => '<span class="badge bg-white text-dark border me-1 mb-1">' + t + '</span>').join('')
                : '-';
        }
    }

    if (selectAllCb) {
        selectAllCb.addEventListener('change', function () {
            const checked = this.checked;
            rows.forEach(row => {
                if (!row.classList.contains('d-none')) {
                    const cb = row.querySelector('.task-row-checkbox');
                    if (cb) cb.checked = checked;
                }
            });
            syncTaskSelectionUI();
        });
    }

    document.querySelectorAll('.task-row-checkbox').forEach(cb => {
        cb.addEventListener('change', syncTaskSelectionUI);
    });

    if (clearSelBtn) {
        clearSelBtn.addEventListener('click', function () {
            document.querySelectorAll('.task-row-checkbox').forEach(cb => cb.checked = false);
            if (selectAllCb) selectAllCb.checked = false;
            syncTaskSelectionUI();
        });
    }

    document.querySelectorAll('.btn-open-edit-task').forEach(btn => {
        btn.addEventListener('click', function () {
            const id       = this.getAttribute('data-id');
            const courseId = this.getAttribute('data-course');
            const judul    = this.getAttribute('data-judul');
            const deadline = this.getAttribute('data-deadline');
            const desk     = this.getAttribute('data-deskripsi');
            const fileName = this.getAttribute('data-file') || '';
            const linkRef  = this.getAttribute('data-link') || '';

            document.getElementById('formEditTugas').action    = '<?= base_url('dosen/assignments/update') ?>/' + id;
            document.getElementById('editTaskCourseId').value  = courseId;
            document.getElementById('editTaskJudul').value     = judul;
            document.getElementById('editTaskDeadline').value  = deadline;
            document.getElementById('editTaskDeskripsi').value = desk;
            document.getElementById('editTaskLink').value      = linkRef;
            document.getElementById('editTaskFileLabel').textContent = 'Unggah berkas baru (PDF, Word, PPT, Excel, ZIP)';
            document.getElementById('hapusLampiranCheck').checked    = false;

            const existingBox  = document.getElementById('editExistingFileBox');
            const existingName = document.getElementById('editExistingFileName');
            if (fileName !== '') {
                existingBox.classList.remove('d-none');
                existingBox.classList.add('d-flex');
                existingName.innerHTML = '<i class="bi bi-file-earmark-check me-1"></i> ' + fileName;
            } else {
                existingBox.classList.add('d-none');
                existingBox.classList.remove('d-flex');
            }
        });
    });
});
</script>

<?= $this->endSection() ?>