<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listMaterials = $materials ?? [];
    $listCourses   = $courses ?? [];
    $totalMateri   = count($listMaterials);
    $avatarColors  = ['#07513F', '#2563EB', '#7C3AED', '#0D9488', '#D97706', '#E11D48', '#4F46E5'];
?>

<style>
    .material-sheet {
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

    /* Badge Tipe Materi */
    .attach-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 0.28rem 0.65rem;
        border-radius: 8px;
        font-size: 0.74rem;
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

    /* Dropzone Upload di Drawer */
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
    .btn-bulk-danger {
        background-color: rgba(239, 68, 68, 0.16);
        color: #FCA5A5;
        border: 1px solid rgba(239, 68, 68, 0.35);
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.82rem;
        padding: 0.46rem 0.95rem;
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
        .material-sheet {
            padding: 1.15rem 0.9rem;
            border-radius: 18px;
        }
        .material-header-bar {
            align-items: stretch !important;
        }
        .material-header-bar > button {
            width: 100%;
            min-height: 44px;
        }

        .mat-toolbar-grid {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem !important;
            width: 100%;
        }
        .mat-toolbar-grid .toolbar-search-box {
            grid-column: 1 / -1;
            max-width: none;
            width: 100%;
        }
        .mat-toolbar-grid #matCourseFilter,
        .mat-toolbar-grid #matTypeFilter {
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            font-size: 0.8rem !important;
        }
        .mat-toolbar-grid .mat-date-filter-wrap {
            grid-column: 1 / -1;
            display: flex !important;
            width: 100%;
        }
        .mat-toolbar-grid #matDateFilter {
            flex: 1 1 auto;
            width: 100% !important;
        }

        /* Baris "Pilih Semua Materi" di Mobile */
        .materials-bulk-table thead {
            display: flex !important;
            align-items: center;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.75rem;
        }
        .materials-bulk-table thead tr {
            display: flex !important;
            align-items: center;
            width: 100%;
        }
        .materials-bulk-table thead th:not(:first-child) {
            display: none !important;
        }
        .materials-bulk-table thead th:first-child {
            display: flex !important;
            align-items: center;
            gap: 10px;
            padding: 0 !important;
            border: none !important;
            width: 100% !important;
            text-align: left !important;
        }
        .materials-bulk-table thead th:first-child::after {
            content: "Pilih Semua Materi";
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: none;
            letter-spacing: 0;
            color: #334155;
        }

        .materials-bulk-table,
        .materials-bulk-table tbody {
            display: block !important;
            width: 100% !important;
        }

        /* Kartu Materi Mobile Rapi & Simetris (7 Kolom) */
        .materials-bulk-table tbody tr {
            display: grid !important;
            grid-template-columns: 24px 1fr auto !important;
            grid-template-areas:
                "chk   code  date"
                "title title title"
                "mk    mk    mk"
                "media media media"
                "act   act   act" !important;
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
        .materials-bulk-table tbody tr.row-selected {
            border-color: #0B8067 !important;
            background-color: #F0FDF9 !important;
        }
        .materials-bulk-table tbody td {
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            width: auto !important;
            min-width: 0 !important;
            text-align: left !important;
            position: static !important;
        }

        /* Baris 1: Checkbox sejajar Kode MTR-001 & Tanggal Unggah */
        .materials-bulk-table tbody td:nth-child(1) {
            grid-area: chk;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }
        .materials-bulk-table tbody td:nth-child(2) {
            grid-area: code;
            font-size: 0.78rem !important;
            font-weight: 800 !important;
            color: #64748B !important;
            letter-spacing: 0.03em;
            line-height: 1 !important;
        }
        .materials-bulk-table tbody td:nth-child(6) {
            grid-area: date;
            justify-self: end;
            white-space: nowrap !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            color: #64748B !important;
            background: #F8FAFC;
            border: 1px solid #E2E8F0 !important;
            padding: 0.22rem 0.6rem !important;
            border-radius: 999px;
            display: inline-flex !important;
            align-items: center;
            gap: 4px;
        }

        /* Baris 2: Judul Materi & Ringkasan */
        .materials-bulk-table tbody td:nth-child(3) {
            grid-area: title;
            margin-top: 0.1rem !important;
        }
        .materials-bulk-table tbody td:nth-child(3) > div {
            font-size: 0.98rem !important;
            font-weight: 800 !important;
            color: #0F172A !important;
            line-height: 1.35 !important;
        }
        .materials-bulk-table tbody td:nth-child(3) small {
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
        .materials-bulk-table tbody td:nth-child(4) {
            grid-area: mk;
            background: #F8FAFC !important;
            border: 1px solid #F1F5F9 !important;
            border-radius: 12px !important;
            padding: 0.55rem 0.7rem !important;
            margin-top: 0.15rem !important;
        }
        .materials-bulk-table tbody td:nth-child(4) .mk-circle-avatar {
            width: 28px;
            height: 28px;
            font-size: 0.68rem;
        }

        /* Baris 4: Lencana Modul / YouTube (Sembunyikan jika kosong agar tidak ada tanda '-' menggantung) */
        .materials-bulk-table tbody td:nth-child(5) {
            grid-area: media;
        }
        .materials-bulk-table tbody td:nth-child(5).no-media-cell {
            display: none !important;
        }

        /* Baris 5: Tombol Edit & Hapus 2 Kolom Simetris */
        .materials-bulk-table tbody td:nth-child(7) {
            grid-area: act;
            padding-top: 0.7rem !important;
            margin-top: 0.15rem !important;
            border-top: 1px solid #F1F5F9 !important;
        }
        .materials-bulk-table tbody td:nth-child(7) > div {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            gap: 0.55rem !important;
        }
        .materials-bulk-table tbody td:nth-child(7) .btn {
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
        .materials-bulk-table tbody td:nth-child(7) .btn-open-edit-mat {
            background: #F0FDF9 !important;
            border-color: #B7E4D6 !important;
            color: #07513F !important;
        }
        .materials-bulk-table tbody td:nth-child(7) a.text-danger {
            background: #FEF2F2 !important;
            border-color: #FECACA !important;
            color: #DC2626 !important;
        }

        /* Modal Preview & Floating Bar Mobile */
        #materiIframeBox {
            height: 68dvh !important;
        }
        .floating-bulk-bar {
            width: calc(100% - 1.25rem);
            bottom: 14px;
            padding: 0.55rem 0.75rem;
            gap: 0.5rem;
            justify-content: space-between;
        }
        .btn-bulk-danger {
            padding: 0.45rem 0.75rem;
            font-size: 0.76rem;
        }
    }
</style>

<div class="material-sheet">
    <!-- HEADER JUDUL + BADGE TOTAL + TOMBOL UNGGAH MATERI -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 material-header-bar">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="title-accent-bar"></span>
            <h4 class="fw-bold mb-0" style="color: #1E293B; letter-spacing: -0.02em;">Kelola Materi</h4>
            <span class="count-pill-badge ms-1"><?= $totalMateri ?> materi</span>
        </div>

        <button type="button"
                class="btn btn-stack px-3 py-2 rounded-3"
                data-bs-toggle="offcanvas"
                data-bs-target="#drawerUploadMateri"
                aria-controls="drawerUploadMateri">
            <i class="bi bi-plus-lg me-1"></i> Unggah Materi
        </button>
    </div>

    <?php if (empty($listMaterials)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-folder2-open fs-1 d-block mb-2 opacity-50"></i>
            <p class="mb-2 small">Belum ada materi pembelajaran yang dibagikan kepada mahasiswa.</p>
            <button type="button"
                    class="btn btn-sm btn-outline-success rounded-3 px-3"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#drawerUploadMateri">
                <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Materi Pertama
            </button>
        </div>
    <?php else: ?>
        <!-- TOOLBAR: SEARCH, MATA KULIAH, FORMAT & TANGGAL -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3 pb-2">
            <div class="d-flex align-items-center flex-wrap gap-2 flex-grow-1 mat-toolbar-grid">
                <div class="toolbar-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="matSearchInput"
                           class="form-control toolbar-search-input"
                           placeholder="Cari judul materi, ringkasan, atau MK...">
                </div>

                <select id="matCourseFilter" class="form-select toolbar-filter-control" style="width: auto; max-width: 220px;">
                    <option value="all">Mata Kuliah: Semua</option>
                    <?php foreach ($listCourses as $c): ?>
                        <option value="<?= esc($c['course_id']) ?>">
                            <?= esc($c['nama_mata_kuliah']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select id="matTypeFilter" class="form-select toolbar-filter-control" style="width: auto; min-width: 155px;">
                    <option value="all">Format: Semua</option>
                    <option value="pdf">Dokumen PDF</option>
                    <option value="office">Word / PPT / Excel</option>
                    <option value="youtube">Video YouTube</option>
                    <option value="other">Gambar / Arsip</option>
                </select>

                <div class="d-inline-flex align-items-center gap-1 mat-date-filter-wrap">
                    <input type="date"
                           id="matDateFilter"
                           class="form-control toolbar-filter-control"
                           title="Filter berdasarkan tanggal unggah"
                           style="width: auto;">
                    <button type="button"
                            id="resetMatDateBtn"
                            class="btn btn-sm btn-light border d-none"
                            title="Hapus filter tanggal"
                            style="border-radius: 10px; padding: 0.5rem 0.65rem;">
                        <i class="bi bi-x-lg small"></i>
                    </button>
                </div>
            </div>

            <div class="text-muted small fw-semibold" id="matVisibleCounterText" style="font-size: 0.8rem;">
                Menampilkan <?= $totalMateri ?> materi
            </div>
        </div>

        <!-- TABEL MODERN -->
        <div class="table-responsive">
            <table class="modern-bulk-table materials-bulk-table">
                <thead>
                    <tr>
                        <th style="width: 42px;" class="text-center">
                            <input type="checkbox" id="matSelectAllCheckbox" class="bulk-checkbox" title="Pilih semua yang tampil">
                        </th>
                        <th style="width: 90px;">KODE</th>
                        <th>JUDUL MATERI &amp; RINGKASAN</th>
                        <th>MATA KULIAH</th>
                        <th style="width: 190px;">MODUL / MEDIA</th>
                        <th style="width: 135px;">DIUNGGAH</th>
                        <th style="width: 105px;" class="text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listMaterials as $i => $m): ?>
                        <?php
                            $matId       = (int) ($m['material_id'] ?? 0);
                            $courseId    = (string) ($m['course_id'] ?? '');
                            $judulMateri = (string) ($m['judul_materi'] ?? '-');
                            $deskripsi   = (string) ($m['deskripsi'] ?? '');
                            $namaMk      = (string) ($m['nama_mata_kuliah'] ?? '-');
                            $fileMateri  = (string) ($m['file_materi'] ?? '');
                            $linkRef     = (string) ($m['link_referensi'] ?? '');
                            $hasMedia    = ($fileMateri !== '' || $linkRef !== '');
                            $fileExt     = $fileMateri !== '' ? strtolower(pathinfo($fileMateri, PATHINFO_EXTENSION)) : '';

                            $isYoutube   = preg_match('/(youtube\.com|youtu\.be)/i', $linkRef) === 1;

                            $tsUpload    = !empty($m['tanggal_upload']) ? strtotime($m['tanggal_upload']) : 0;
                            $isoDate     = $tsUpload > 0 ? date('Y-m-d', $tsUpload) : '';
                            $shortDate   = $tsUpload > 0 ? date('d M Y', $tsUpload) : '-';

                            // Kategorisasi filter tipe materi
                            $typeKey = 'other';
                            if ($fileExt === 'pdf') {
                                $typeKey = 'pdf';
                            } elseif (in_array($fileExt, ['doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx'], true)) {
                                $typeKey = 'office';
                            } elseif ($isYoutube) {
                                $typeKey = 'youtube';
                            }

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
                            $searchStr = strtolower($judulMateri . ' ' . $deskripsi . ' ' . $namaMk . ' ' . $fileExt . ' mtr-' . ($i + 1));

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
                        <tr class="mat-row"
                            data-id="<?= $matId ?>"
                            data-judul="<?= esc($judulMateri) ?>"
                            data-course="<?= esc($courseId) ?>"
                            data-type="<?= esc($typeKey) ?>"
                            data-date="<?= esc($isoDate) ?>"
                            data-search="<?= esc($searchStr) ?>">
                            <td class="text-center">
                                <input type="checkbox" class="bulk-checkbox mat-row-checkbox" value="<?= $matId ?>">
                            </td>
                            <td class="fw-bold" style="color: #475569; font-size: 0.82rem;">
                                MTR-<?= str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT) ?>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #1E293B; line-height: 1.25;"><?= esc($judulMateri) ?></div>
                                <?php if ($deskripsi !== ''): ?>
                                    <small class="text-muted d-block text-truncate" style="max-width: 280px; font-size: 0.74rem;">
                                        <?= esc($deskripsi) ?>
                                    </small>
                                <?php else: ?>
                                    <small class="text-muted fst-italic" style="font-size: 0.73rem;">Modul pembelajaran kelas</small>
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
                            <td class="<?= !$hasMedia ? 'no-media-cell' : '' ?>">
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <?php if ($fileMateri !== ''): ?>
                                        <button type="button"
                                                class="attach-chip attach-chip-file btn-preview-material"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalPreviewMateri"
                                                data-type="file"
                                                data-id="<?= $matId ?>"
                                                data-judul="<?= esc($judulMateri) ?>"
                                                data-ext="<?= esc($fileExt) ?>"
                                                title="Lihat berkas materi">
                                            <i class="bi <?= $docIcon ?>"></i>
                                            <?= strtoupper($fileExt ?: 'FILE') ?>
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($linkRef !== ''): ?>
                                        <button type="button"
                                                class="attach-chip <?= $isYoutube ? 'attach-chip-yt' : 'attach-chip-file' ?> btn-preview-material"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalPreviewMateri"
                                                data-type="link"
                                                data-url="<?= esc($linkRef) ?>"
                                                data-judul="<?= esc($judulMateri) ?>"
                                                title="Putar video atau buka tautan">
                                            <i class="bi <?= $isYoutube ? 'bi-youtube' : 'bi-link-45deg' ?>"></i>
                                            <?= $isYoutube ? 'YouTube' : 'Tautan' ?>
                                        </button>
                                    <?php endif; ?>

                                    <?php if (!$hasMedia): ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-muted fw-medium" style="font-size: 0.82rem;">
                                <i class="bi bi-calendar3 d-md-none text-success"></i>
                                <span><?= $shortDate ?></span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-light border rounded-3 px-2 py-1 btn-open-edit-mat"
                                            data-bs-toggle="offcanvas"
                                            data-bs-target="#drawerEditMateri"
                                            data-id="<?= $matId ?>"
                                            data-course="<?= esc($courseId) ?>"
                                            data-judul="<?= esc($judulMateri) ?>"
                                            data-deskripsi="<?= esc($deskripsi) ?>"
                                            data-file="<?= esc($fileMateri) ?>"
                                            data-link="<?= esc($linkRef) ?>"
                                            title="Edit Materi">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-md-none">Edit</span>
                                    </button>
                                    <a href="<?= base_url('dosen/materials/delete/' . $matId) ?>"
                                       onclick="return confirm('Hapus materi &quot;<?= esc($judulMateri, 'js') ?>&quot; dari kelas?');"
                                       class="btn btn-sm btn-light border rounded-3 px-2 py-1 text-danger"
                                       title="Hapus Materi">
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
        <div id="emptyMatFilterState" class="text-center py-5 text-muted d-none">
            <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Tidak ditemukan materi yang sesuai dengan filter atau kata kunci Anda.</p>
        </div>

        <!-- Footer Tabel -->
        <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top flex-wrap gap-2">
            <small class="text-muted" style="font-size: 0.78rem;">
                Tips: Klik lencana modul/video untuk pratinjau langsung tanpa menyimpan file ke perangkat Anda.
            </small>
            <small class="fw-semibold text-muted" style="font-size: 0.78rem;">
                Total <?= $totalMateri ?> materi dibagikan
            </small>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- MODAL PRATINJAU MATERI (PDF, GAMBAR, VIDEO YOUTUBE, DOKUMEN)              -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalPreviewMateri" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="overflow-hidden pe-3">
                    <h6 class="modal-title mb-0 text-truncate" id="materiModalTitle">Pratinjau Materi Pembelajaran</h6>
                    <small class="text-muted d-block text-truncate" id="materiModalSubtitle" style="font-size: 0.76rem;">
                        Ditampilkan langsung di browser tanpa menyimpan file ke perangkat Anda
                    </small>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="#" id="materiOpenTabBtn" target="_blank" class="btn btn-sm btn-light border" style="border-radius: 8px; font-size: 0.78rem; font-weight: 600;">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Tab Baru
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
            </div>
            <div class="modal-body p-0" style="background-color: #0F172A;">
                <div id="materiIframeBox" style="height: 75vh; width: 100%; background: #FFFFFF;">
                    <iframe id="materiPreviewFrame"
                            src=""
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="width: 100%; height: 100%; border: none;"
                            title="Pratinjau Materi"></iframe>
                </div>

                <!-- Fallback untuk format Word / PowerPoint / Excel / ZIP -->
                <div id="materiOfficeFallback" class="text-center py-5 px-4 d-none" style="background: #FFFFFF;">
                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                         style="width: 64px; height: 64px; background: #EFF6FF; color: #1D4ED8; font-size: 1.7rem;">
                        <i class="bi bi-file-earmark-slides-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1" id="materiFallbackHeading">Dokumen Presentasi / Office</h6>
                    <p class="text-muted small mx-auto mb-3" style="max-width: 450px;">
                        Format Word, PowerPoint, Excel, atau arsip ZIP tidak dapat ditampilkan langsung di pratinjau browser lokal. Gunakan tombol di bawah untuk mengunduhnya.
                    </p>
                    <a href="#" id="materiDownloadBtn" class="btn btn-stack btn-sm px-4">
                        <i class="bi bi-download me-1"></i> Unduh Berkas Materi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- FLOATING BULK ACTION BAR                                                  -->
<!-- ========================================================================= -->
<div class="floating-bulk-bar" id="matFloatingBulkBar">
    <div class="d-flex align-items-center gap-2">
        <span class="bulk-count-circle" id="matSelectedCountNum">0</span>
        <span class="small fw-semibold">dipilih</span>
    </div>

    <form action="<?= base_url('dosen/materials/bulk-delete') ?>"
          method="post"
          class="m-0"
          onsubmit="return confirm('Yakin ingin menghapus seluruh materi yang dipilih?');">
        <?= csrf_field() ?>
        <input type="hidden" name="material_ids" id="bulkDeleteMatIdsInput" value="">
        <button type="submit" class="btn-bulk-danger">
            <i class="bi bi-trash3"></i> Hapus Materi Terpilih
        </button>
    </form>

    <button type="button" class="btn-bulk-close" id="matClearSelectionBtn" title="Batalkan pilihan">
        <i class="bi bi-x-lg" style="font-size: 0.8rem;"></i>
    </button>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER 1: UNGGAH MATERI BARU (FILE + LINK YOUTUBE)                   -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerUploadMateri" aria-labelledby="drawerUploadMateriLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerUploadMateriLabel">Unggah Materi Baru</h5>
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
            <div>
                <div class="mb-3">
                    <label class="form-label">Mata Kuliah Tujuan <span class="text-danger">*</span></label>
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

                <!-- Upload Berkas Modul -->
                <div class="mb-3">
                    <label class="form-label">Berkas Modul / Slide</label>
                    <label for="createMatFileInput" class="attachment-dropzone d-block mb-0">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-cloud-arrow-up fs-5 text-success"></i>
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-dark text-truncate" id="createMatFileLabel">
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
                           id="createMatFileInput"
                           class="d-none"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.txt,.jpg,.jpeg,.png,.webp,.zip,.rar">
                </div>

                <!-- Link YouTube / Referensi -->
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
<!-- SIDE DRAWER 2: EDIT MATERI PEMBELAJARAN                                   -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerEditMateri" aria-labelledby="drawerEditMateriLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerEditMateriLabel">Edit Materi Pembelajaran</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Perbarui judul, ringkasan, berkas modul, atau link YouTube.</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form id="formEditMateri"
              action=""
              method="post"
              enctype="multipart/form-data"
              class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="mb-3">
                    <label class="form-label">Mata Kuliah Tujuan <span class="text-danger">*</span></label>
                    <select name="course_id" id="editMatCourseId" class="form-select" required>
                        <?php foreach ($listCourses as $c): ?>
                            <option value="<?= esc($c['course_id']) ?>">
                                <?= esc($c['nama_mata_kuliah']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Materi <span class="text-danger">*</span></label>
                    <input type="text"
                           name="judul_materi"
                           id="editMatJudul"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ringkasan / Catatan Materi</label>
                    <textarea name="deskripsi"
                              id="editMatDeskripsi"
                              rows="2"
                              class="form-control"></textarea>
                </div>

                <!-- File Eksisting + Upload Baru -->
                <div class="mb-3">
                    <label class="form-label">Berkas Modul / Slide</label>

                    <div id="editExistingMatFileBox" class="d-none align-items-center justify-content-between p-2 px-3 rounded-3 mb-2" style="background: #EFF6FF; border: 1px solid #BFDBFE;">
                        <span class="small fw-semibold text-primary text-truncate" id="editExistingMatFileName">
                            <i class="bi bi-file-earmark-check me-1"></i> Berkas terpasang
                        </span>
                        <div class="form-check m-0 ms-2">
                            <input class="form-check-input" type="checkbox" name="hapus_file_materi" value="1" id="hapusFileMateriCheck">
                            <label class="form-check-label small text-danger fw-semibold" for="hapusFileMateriCheck">
                                Hapus
                            </label>
                        </div>
                    </div>

                    <label for="editMatFileInput" class="attachment-dropzone d-block mb-0">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-upload fs-5 text-success"></i>
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-dark text-truncate" id="editMatFileLabel">
                                    Unggah berkas baru (PDF, PPT, Word, Excel, ZIP)
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                    Biarkan kosong jika tidak ingin mengganti berkas
                                </small>
                            </div>
                        </div>
                    </label>
                    <input type="file"
                           name="file_materi"
                           id="editMatFileInput"
                           class="d-none"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.txt,.jpg,.jpeg,.png,.webp,.zip,.rar">
                </div>

                <!-- Link YouTube / Referensi -->
                <div class="mb-3">
                    <label class="form-label">Link Video YouTube / Tautan Materi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-danger">
                            <i class="bi bi-youtube"></i>
                        </span>
                        <input type="url"
                               name="link_referensi"
                               id="editMatLink"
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput   = document.getElementById('matSearchInput');
    const courseFilter  = document.getElementById('matCourseFilter');
    const typeFilter    = document.getElementById('matTypeFilter');
    const dateFilter    = document.getElementById('matDateFilter');
    const resetDateBtn  = document.getElementById('resetMatDateBtn');
    const rows          = Array.from(document.querySelectorAll('.mat-row'));
    const emptyState    = document.getElementById('emptyMatFilterState');
    const visibleText   = document.getElementById('matVisibleCounterText');
    const selectAllCb   = document.getElementById('matSelectAllCheckbox');
    const floatingBar   = document.getElementById('matFloatingBulkBar');
    const selectedNumEl = document.getElementById('matSelectedCountNum');
    const clearSelBtn   = document.getElementById('matClearSelectionBtn');

    function toYoutubeEmbedUrl(url) {
        const regExp = /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
        const match  = url.match(regExp);
        return match && match[1] ? 'https://www.youtube.com/embed/' + match[1] + '?autoplay=1' : null;
    }

    const inlineExt = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'txt'];

    document.querySelectorAll('.btn-preview-material').forEach(btn => {
        btn.addEventListener('click', function () {
            const type  = this.getAttribute('data-type');
            const judul = this.getAttribute('data-judul') || 'Materi Pembelajaran';

            const iframeBox   = document.getElementById('materiIframeBox');
            const iframeEl    = document.getElementById('materiPreviewFrame');
            const fallbackBox = document.getElementById('materiOfficeFallback');
            const openTabBtn  = document.getElementById('materiOpenTabBtn');
            const dlBtn       = document.getElementById('materiDownloadBtn');

            document.getElementById('materiModalTitle').textContent = judul;

            if (type === 'link') {
                const rawUrl   = this.getAttribute('data-url') || '';
                const embedUrl = toYoutubeEmbedUrl(rawUrl);

                openTabBtn.href = rawUrl;
                fallbackBox.classList.add('d-none');
                iframeBox.classList.remove('d-none');

                if (embedUrl) {
                    document.getElementById('materiModalSubtitle').textContent = 'Pemutar Video YouTube Tersemat';
                    iframeEl.src = embedUrl;
                } else {
                    document.getElementById('materiModalSubtitle').textContent = rawUrl;
                    iframeEl.src = rawUrl;
                }
            } else {
                const id         = this.getAttribute('data-id');
                const ext        = (this.getAttribute('data-ext') || '').toLowerCase();
                const previewUrl = '<?= base_url('dosen/materials/preview') ?>/' + id;
                const dlUrl      = previewUrl + '?mode=download';

                openTabBtn.href = previewUrl;
                dlBtn.href      = dlUrl;

                if (inlineExt.includes(ext)) {
                    document.getElementById('materiModalSubtitle').textContent = 'Pratinjau dokumen langsung di browser';
                    fallbackBox.classList.add('d-none');
                    iframeBox.classList.remove('d-none');
                    iframeEl.src = previewUrl;
                } else {
                    document.getElementById('materiModalSubtitle').textContent = 'Berkas format .' + ext.toUpperCase();
                    document.getElementById('materiFallbackHeading').textContent = 'Berkas Materi (.' + ext.toUpperCase() + ')';
                    iframeEl.src = '';
                    iframeBox.classList.add('d-none');
                    fallbackBox.classList.remove('d-none');
                }
            }
        });
    });

    const materiModalEl = document.getElementById('modalPreviewMateri');
    if (materiModalEl) {
        materiModalEl.addEventListener('hidden.bs.modal', function () {
            document.getElementById('materiPreviewFrame').src = '';
        });
    }

    const createMatInput = document.getElementById('createMatFileInput');
    if (createMatInput) {
        createMatInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                document.getElementById('createMatFileLabel').textContent = this.files[0].name;
            }
        });
    }

    const editMatInput = document.getElementById('editMatFileInput');
    if (editMatInput) {
        editMatInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                document.getElementById('editMatFileLabel').textContent = this.files[0].name;
            }
        });
    }

    function applyMatFilters() {
        const keyword  = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const courseId = courseFilter ? courseFilter.value : 'all';
        const typeVal  = typeFilter ? typeFilter.value : 'all';
        const dateVal  = dateFilter ? dateFilter.value : '';

        if (resetDateBtn) {
            resetDateBtn.classList.toggle('d-none', dateVal === '');
        }

        let visibleCount = 0;

        rows.forEach(row => {
            const rowSearch = row.getAttribute('data-search') || '';
            const rowCourse = row.getAttribute('data-course') || '';
            const rowType   = row.getAttribute('data-type') || '';
            const rowDate   = row.getAttribute('data-date') || '';

            const matchSearch = keyword === '' || rowSearch.includes(keyword);
            const matchCourse = courseId === 'all' || rowCourse === courseId;
            const matchType   = typeVal === 'all' || rowType === typeVal;
            const matchDate   = dateVal === '' || rowDate === dateVal;

            if (matchSearch && matchCourse && matchType && matchDate) {
                row.classList.remove('d-none');
                visibleCount++;
            } else {
                row.classList.add('d-none');
                const cb = row.querySelector('.mat-row-checkbox');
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
            visibleText.textContent = 'Menampilkan ' + visibleCount + ' materi';
        }

        syncMatSelectionUI();
    }

    if (searchInput)  searchInput.addEventListener('input', applyMatFilters);
    if (courseFilter) courseFilter.addEventListener('change', applyMatFilters);
    if (typeFilter)   typeFilter.addEventListener('change', applyMatFilters);
    if (dateFilter)   dateFilter.addEventListener('change', applyMatFilters);
    if (resetDateBtn) {
        resetDateBtn.addEventListener('click', function () {
            dateFilter.value = '';
            applyMatFilters();
        });
    }

    function syncMatSelectionUI() {
        const visibleRows  = rows.filter(r => !r.classList.contains('d-none'));
        const checkedBoxes = visibleRows
            .map(r => r.querySelector('.mat-row-checkbox'))
            .filter(cb => cb && cb.checked);

        const selectedIds = [];

        rows.forEach(row => {
            const cb = row.querySelector('.mat-row-checkbox');
            if (cb && cb.checked) {
                row.classList.add('row-selected');
                selectedIds.push(cb.value);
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

        const delInput = document.getElementById('bulkDeleteMatIdsInput');
        if (delInput) {
            delInput.value = selectedIds.join(',');
        }
    }

    if (selectAllCb) {
        selectAllCb.addEventListener('change', function () {
            const checked = this.checked;
            rows.forEach(row => {
                if (!row.classList.contains('d-none')) {
                    const cb = row.querySelector('.mat-row-checkbox');
                    if (cb) cb.checked = checked;
                }
            });
            syncMatSelectionUI();
        });
    }

    document.querySelectorAll('.mat-row-checkbox').forEach(cb => {
        cb.addEventListener('change', syncMatSelectionUI);
    });

    if (clearSelBtn) {
        clearSelBtn.addEventListener('click', function () {
            document.querySelectorAll('.mat-row-checkbox').forEach(cb => cb.checked = false);
            if (selectAllCb) selectAllCb.checked = false;
            syncMatSelectionUI();
        });
    }

    document.querySelectorAll('.btn-open-edit-mat').forEach(btn => {
        btn.addEventListener('click', function () {
            const id       = this.getAttribute('data-id');
            const courseId = this.getAttribute('data-course');
            const judul    = this.getAttribute('data-judul');
            const desk     = this.getAttribute('data-deskripsi') || '';
            const fileName = this.getAttribute('data-file') || '';
            const linkRef  = this.getAttribute('data-link') || '';

            document.getElementById('formEditMateri').action    = '<?= base_url('dosen/materials/update') ?>/' + id;
            document.getElementById('editMatCourseId').value  = courseId;
            document.getElementById('editMatJudul').value     = judul;
            document.getElementById('editMatDeskripsi').value = desk;
            document.getElementById('editMatLink').value      = linkRef;
            document.getElementById('editMatFileLabel').textContent = 'Unggah berkas baru (PDF, PPT, Word, Excel, ZIP)';
            document.getElementById('hapusFileMateriCheck').checked = false;

            const existingBox  = document.getElementById('editExistingMatFileBox');
            const existingName = document.getElementById('editExistingMatFileName');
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