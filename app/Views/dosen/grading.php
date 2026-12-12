<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listSubmissions = $submissions ?? [];
    $totalMasuk      = count($listSubmissions);
    $avatarColors    = ['#E11D48', '#7C3AED', '#2563EB', '#0D9488', '#D97706', '#059669', '#4F46E5'];
?>

<style>
    .grading-sheet {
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

    /* Toolbar Search, Status & Tanggal */
    .toolbar-search-box {
        position: relative;
        flex: 1 1 280px;
        max-width: 380px;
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

    /* Custom Checkbox */
    .bulk-checkbox {
        width: 18px;
        height: 18px;
        border-radius: 6px;
        border: 1.5px solid #CBD5E1;
        cursor: pointer;
        accent-color: #07513F;
    }

    /* Avatar Bulat Inisial */
    .student-circle-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        color: #FFFFFF;
        font-size: 0.74rem;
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
    .status-dot-pill.graded {
        background-color: #DCFCE7;
        color: #15803D;
    }
    .status-dot-pill.graded .dot {
        background-color: #16A34A;
    }
    .status-dot-pill.pending {
        background-color: #FEF3C7;
        color: #B45309;
    }
    .status-dot-pill.pending .dot {
        background-color: #F59E0B;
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
        gap: 0.85rem;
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
    .btn-bulk-grade-action {
        background-color: #10B981;
        color: #FFFFFF;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.82rem;
        padding: 0.48rem 1rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s ease;
    }
    .btn-bulk-grade-action:hover {
        background-color: #059669;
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

    .quick-score-chip {
        border: 1px solid #CBD5E1;
        background: #F8FAFC;
        color: #1E293B;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.35rem 0.7rem;
        transition: all 0.15s ease;
    }
    .quick-score-chip:hover {
        background: #DDF3EC;
        border-color: #07513F;
        color: #07513F;
    }

    /* =========================================================================
       MOBILE CARD & TOOLBAR OPTIMIZATION (<= 767.98px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        .grading-sheet {
            padding: 1.15rem 0.95rem;
            border-radius: 18px;
        }
        .grading-header-bar {
            align-items: flex-start !important;
            gap: 0.45rem !important;
        }
        .grading-header-tip {
            font-size: 0.74rem !important;
            line-height: 1.45;
        }

        /* Toolbar Filter Grid 2 Kolom Rapi */
        .grading-toolbar-grid {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem !important;
            width: 100%;
        }
        .grading-toolbar-grid .toolbar-search-box {
            grid-column: 1 / -1;
            max-width: none;
            width: 100%;
        }
        .grading-toolbar-grid #gradingStatusFilter {
            width: 100% !important;
            min-width: 0 !important;
            font-size: 0.8rem !important;
        }
        .grading-toolbar-grid .grading-date-wrap {
            display: flex !important;
            width: 100%;
        }
        .grading-toolbar-grid #gradingDateFilter {
            flex: 1 1 auto;
            min-width: 0;
            width: 100% !important;
            font-size: 0.8rem !important;
        }

        /* Baris Tabel Menjadi Kartu Terstruktur (8 Kolom) */
        .grading-bulk-table thead {
            display: none;
        }
        .grading-bulk-table,
        .grading-bulk-table tbody {
            display: block;
            width: 100%;
        }
        .grading-bulk-table tbody tr {
            display: grid !important;
            grid-template-columns: 30px 1fr auto !important;
            grid-template-areas:
                "chk  code    status"
                "chk  student student"
                "task task    task"
                "date score   score"
                "act  act     act" !important;
            align-items: center !important;
            gap: 0.45rem 0.5rem !important;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 0.95rem !important;
            margin-bottom: 0.75rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .grading-bulk-table tbody tr.row-selected {
            border-color: #0B8067;
            background-color: #F0FDF9;
        }
        .grading-bulk-table tbody td {
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            width: auto !important;
            text-align: left !important;
        }
        .grading-bulk-table tbody td:nth-child(1) {
            grid-area: chk;
            align-self: start;
            padding-top: 2px !important;
        }
        .grading-bulk-table tbody td:nth-child(2) {
            grid-area: code;
            font-size: 0.74rem !important;
        }
        .grading-bulk-table tbody td:nth-child(6) {
            grid-area: status;
            justify-self: end;
        }
        .grading-bulk-table tbody td:nth-child(3) {
            grid-area: student;
        }
        .grading-bulk-table tbody td:nth-child(3) small {
            display: block;
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .grading-bulk-table tbody td:nth-child(4) {
            grid-area: task;
            padding-top: 0.55rem !important;
            margin-top: 0.15rem !important;
            border-top: 1px dashed #E2E8F0 !important;
        }
        .grading-bulk-table tbody td:nth-child(5) {
            grid-area: date;
            font-size: 0.78rem !important;
        }
        .grading-bulk-table tbody td:nth-child(7) {
            grid-area: score;
            justify-self: end;
            font-size: 0.88rem !important;
        }
        .grading-bulk-table tbody td:nth-child(8) {
            grid-area: act;
            padding-top: 0.65rem !important;
            margin-top: 0.15rem !important;
            border-top: 1px solid #F1F5F9 !important;
        }
        .grading-bulk-table tbody td:nth-child(8) > div {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            gap: 0.5rem !important;
        }
        .grading-bulk-table tbody td:nth-child(8) .btn {
            width: 100%;
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 0.8rem;
        }

        /* Modal Preview & Floating Bar Mobile */
        #previewIframeWrapper {
            height: 68dvh !important;
        }
        .floating-bulk-bar {
            width: calc(100% - 1.25rem);
            bottom: 14px;
            padding: 0.55rem 0.8rem;
            gap: 0.5rem;
            justify-content: space-between;
        }
        .btn-bulk-grade-action {
            padding: 0.45rem 0.75rem;
            font-size: 0.76rem;
        }
    }
</style>

<div class="grading-sheet">
    <!-- HEADER JUDUL + BADGE TOTAL -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 grading-header-bar">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="title-accent-bar"></span>
            <h4 class="fw-bold mb-0" style="color: #1E293B; letter-spacing: -0.02em;">Pengumpulan Tugas</h4>
            <span class="count-pill-badge ms-1" id="headerTotalBadge"><?= $totalMasuk ?> pengumpulan</span>
        </div>
        <small class="text-muted grading-header-tip" style="font-size: 0.78rem;">
            Klik tombol <i class="bi bi-eye"></i> <strong>Lihat</strong> untuk pratinjau berkas langsung tanpa mengunduh
        </small>
    </div>

    <?php if (empty($listSubmissions)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
            <p class="mb-0 small">Belum ada berkas jawaban tugas yang dikumpulkan mahasiswa.</p>
        </div>
    <?php else: ?>
        <!-- TOOLBAR: SEARCH, STATUS & TANGGAL -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3 pb-2">
            <div class="d-flex align-items-center flex-wrap gap-2 flex-grow-1 grading-toolbar-grid">
                <div class="toolbar-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="gradingSearchInput"
                           class="form-control toolbar-search-input"
                           placeholder="Cari mahasiswa, tugas, atau mata kuliah...">
                </div>

                <select id="gradingStatusFilter" class="form-select toolbar-filter-control" style="width: auto; min-width: 155px;">
                    <option value="all">Status: Semua</option>
                    <option value="graded">Sudah Dinilai</option>
                    <option value="pending">Belum Dinilai</option>
                </select>

                <div class="d-inline-flex align-items-center gap-1 grading-date-wrap">
                    <input type="date"
                           id="gradingDateFilter"
                           class="form-control toolbar-filter-control"
                           title="Filter berdasarkan tanggal pengumpulan"
                           style="width: auto;">
                    <button type="button"
                            id="resetDateFilterBtn"
                            class="btn btn-sm btn-light border d-none"
                            title="Hapus filter tanggal"
                            style="border-radius: 10px; padding: 0.5rem 0.65rem;">
                        <i class="bi bi-x-lg small"></i>
                    </button>
                </div>
            </div>

            <div class="text-muted small fw-semibold" id="visibleCounterText" style="font-size: 0.8rem;">
                Menampilkan <?= $totalMasuk ?> berkas
            </div>
        </div>

        <!-- TABEL MODERN -->
        <div class="table-responsive">
            <table class="modern-bulk-table grading-bulk-table" id="gradingDataTable">
                <thead>
                    <tr>
                        <th style="width: 42px;" class="text-center">
                            <input type="checkbox" id="selectAllCheckbox" class="bulk-checkbox" title="Pilih semua yang tampil">
                        </th>
                        <th style="width: 95px;">KODE</th>
                        <th>MAHASISWA</th>
                        <th>TUGAS &amp; MATA KULIAH</th>
                        <th style="width: 115px;">TANGGAL</th>
                        <th style="width: 150px;">STATUS</th>
                        <th style="width: 85px;" class="text-end">NILAI</th>
                        <th style="width: 145px;" class="text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listSubmissions as $i => $s): ?>
                        <?php
                            $subId        = (int) ($s['submission_id'] ?? 0);
                            $sudahDinilai = ($s['status'] ?? '') === 'Dinilai' || ($s['nilai'] !== null && $s['nilai'] !== '');
                            $statusKey    = $sudahDinilai ? 'graded' : 'pending';
                            $namaMhs      = (string) ($s['nama_mahasiswa'] ?? 'Mahasiswa');
                            $judulTugas   = (string) ($s['judul_tugas'] ?? '-');
                            $namaMk       = (string) ($s['nama_mata_kuliah'] ?? '-');
                            $fileName     = (string) ($s['file_submission'] ?? '');
                            $fileExt      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                            $parts   = preg_split('/\s+/', trim($namaMhs));
                            $inisial = '';
                            foreach (array_slice($parts, 0, 2) as $p) {
                                if ($p !== '') {
                                    $inisial .= strtoupper(mb_substr($p, 0, 1));
                                }
                            }
                            if ($inisial === '') {
                                $inisial = 'MH';
                            }

                            $bgColor   = $avatarColors[$i % count($avatarColors)];
                            $tsKumpul  = !empty($s['tanggal_kumpul']) ? strtotime($s['tanggal_kumpul']) : null;
                            $isoDate   = $tsKumpul ? date('Y-m-d', $tsKumpul) : '';
                            $shortDate = $tsKumpul ? date('d M', $tsKumpul) : '-';
                            $searchStr = strtolower($namaMhs . ' ' . ($s['email'] ?? '') . ' ' . $judulTugas . ' ' . $namaMk . ' tgs-' . $subId);
                        ?>
                        <tr class="grading-row"
                            data-id="<?= $subId ?>"
                            data-nama="<?= esc($namaMhs) ?>"
                            data-status="<?= $statusKey ?>"
                            data-date="<?= esc($isoDate) ?>"
                            data-search="<?= esc($searchStr) ?>">
                            <td class="text-center">
                                <input type="checkbox" class="bulk-checkbox row-checkbox" value="<?= $subId ?>">
                            </td>
                            <td class="fw-bold" style="color: #475569; font-size: 0.82rem;">
                                TGS-<?= str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT) ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="student-circle-avatar" style="background-color: <?= $bgColor ?>;">
                                        <?= esc($inisial) ?>
                                    </span>
                                    <div class="min-width-0">
                                        <div class="fw-bold" style="color: #1E293B; line-height: 1.25;"><?= esc($namaMhs) ?></div>
                                        <small class="text-muted" style="font-size: 0.73rem;"><?= esc($s['email'] ?? '-') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold" style="color: #1E293B; line-height: 1.25;"><?= esc($judulTugas) ?></div>
                                <small class="text-muted" style="font-size: 0.74rem;"><?= esc($namaMk) ?></small>
                            </td>
                            <td class="text-muted fw-medium" style="font-size: 0.82rem;">
                                <i class="bi bi-calendar3 me-1 d-md-none"></i><?= $shortDate ?>
                            </td>
                            <td>
                                <?php if ($sudahDinilai): ?>
                                    <span class="status-dot-pill graded">
                                        <span class="dot"></span> Sudah Dinilai
                                    </span>
                                <?php else: ?>
                                    <span class="status-dot-pill pending">
                                        <span class="dot"></span> Belum Dinilai
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end fw-bold" style="color: #0F172A; font-size: 0.92rem;">
                                <span class="text-muted fw-normal small d-md-none me-1">Nilai:</span><?= $sudahDinilai ? esc($s['nilai']) : '<span class="text-muted fw-normal">-</span>' ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-light border rounded-3 px-2 py-1 btn-preview-file"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalPreviewBerkas"
                                            data-id="<?= $subId ?>"
                                            data-nama="<?= esc($namaMhs) ?>"
                                            data-tugas="<?= esc($judulTugas) ?>"
                                            data-ext="<?= esc($fileExt) ?>"
                                            title="Lihat Berkas Langsung">
                                        <i class="bi bi-eye text-success"></i> Lihat
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-stack rounded-3 px-2 py-1 btn-open-grade-drawer"
                                            data-bs-toggle="offcanvas"
                                            data-bs-target="#drawerPenilaian"
                                            data-id="<?= $subId ?>"
                                            data-nama="<?= esc($namaMhs) ?>"
                                            data-inisial="<?= esc($inisial) ?>"
                                            data-tugas="<?= esc($judulTugas) ?>"
                                            data-mk="<?= esc($namaMk) ?>"
                                            data-ext="<?= esc($fileExt) ?>"
                                            data-nilai="<?= esc($s['nilai'] ?? '') ?>"
                                            data-catatan="<?= esc($s['catatan'] ?? '') ?>"
                                            title="Beri / Edit Nilai">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-md-none">Beri Nilai</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pesan Jika Hasil Pencarian / Filter Kosong -->
        <div id="emptyFilterState" class="text-center py-5 text-muted d-none">
            <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Tidak ditemukan data pengumpulan yang cocok dengan filter Anda.</p>
        </div>

        <!-- Footer Ringkas Tabel -->
        <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top flex-wrap gap-2">
            <small class="text-muted" style="font-size: 0.78rem;">
                Tips: Gunakan kotak centang di sebelah kiri untuk menilai banyak mahasiswa sekaligus.
            </small>
            <small class="fw-semibold text-muted" style="font-size: 0.78rem;" id="footerTotalText">
                Total <?= $totalMasuk ?> pengumpulan
            </small>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- MODAL PRATINJAU BERKAS LANGSUNG (TANPA PERLU DOWNLOAD KE PERANGKAT)       -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalPreviewBerkas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="overflow-hidden pe-3">
                    <h6 class="modal-title mb-0 text-truncate" id="previewModalTitle">Pratinjau Jawaban Mahasiswa</h6>
                    <small class="text-muted d-block text-truncate" id="previewModalSubtitle" style="font-size: 0.76rem;">
                        Ditampilkan langsung di browser tanpa menyimpan file ke perangkat Anda
                    </small>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="#" id="previewOpenNewTabBtn" target="_blank" class="btn btn-sm btn-light border" style="border-radius: 8px; font-size: 0.78rem; font-weight: 600;">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Tab Baru
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
            </div>
            <div class="modal-body p-0" style="background-color: #F1F5F9 !important;">
                <div id="previewIframeWrapper" style="height: 75vh; width: 100%;">
                    <iframe id="previewFileFrame"
                            src=""
                            style="width: 100%; height: 100%; border: none; background: #FFFFFF;"
                            title="Pratinjau Berkas"></iframe>
                </div>

                <div id="previewUnsupportedBox" class="text-center py-5 px-4 d-none" style="background: #FFFFFF;">
                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                         style="width: 64px; height: 64px; background: #FEF3C7; color: #B45309; font-size: 1.65rem;">
                        <i class="bi bi-file-earmark-richtext"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Format Berkas Memerlukan Aplikasi Eksternal</h6>
                    <p class="text-muted small mx-auto mb-3" style="max-width: 440px;">
                        Browser hanya mendukung pratinjau langsung untuk file <strong>PDF, Gambar (JPG/PNG/WEBP), dan Teks</strong>. Untuk membuka berkas ini, silakan gunakan tombol unduh di bawah.
                    </p>
                    <a href="#" id="previewFallbackDownloadBtn" class="btn btn-stack btn-sm px-4">
                        <i class="bi bi-download me-1"></i> Unduh Berkas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- FLOATING BULK ACTION BAR (MUNCUL SAAT ADA BARIS YANG DICENTANG)           -->
<!-- ========================================================================= -->
<div class="floating-bulk-bar" id="floatingBulkBar">
    <div class="d-flex align-items-center gap-2">
        <span class="bulk-count-circle" id="selectedCountNumber">0</span>
        <span class="small fw-semibold">dipilih</span>
    </div>

    <button type="button"
            class="btn-bulk-grade-action"
            data-bs-toggle="offcanvas"
            data-bs-target="#drawerBulkPenilaian">
        <i class="bi bi-check2-all"></i> Beri Nilai Sekaligus
    </button>

    <button type="button" class="btn-bulk-close" id="clearSelectionBtn" title="Batalkan pilihan">
        <i class="bi bi-x-lg" style="font-size: 0.8rem;"></i>
    </button>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER 1: PENILAIAN SATUAN MAHASISWA                                 -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerPenilaian" aria-labelledby="drawerPenilaianLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerPenilaianLabel">Evaluasi &amp; Penilaian</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Penilaian individu mahasiswa.</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form id="formDrawerNilai" action="" method="post" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="p-3 rounded-4 mb-4" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div id="drawerMhsAvatar"
                             class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                             style="width: 46px; height: 46px; background: #07513F; font-size: 0.95rem;">
                            MH
                        </div>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-truncate" id="drawerMhsNama" style="color: #1E293B;">Nama Mahasiswa</div>
                            <small class="text-muted d-block text-truncate" id="drawerMhsTugas" style="font-size: 0.76rem;">Judul Tugas</small>
                        </div>
                    </div>
                    <button type="button"
                            id="drawerPreviewFileBtn"
                            class="btn btn-sm btn-outline-success w-100 fw-semibold"
                            style="border-radius: 10px; font-size: 0.8rem;"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPreviewBerkas">
                        <i class="bi bi-eye me-1"></i> Lihat Berkas Jawaban Mahasiswa
                    </button>
                </div>

                <div class="mb-3">
                    <label class="form-label">Skor / Nilai (0 – 100) <span class="text-danger">*</span></label>
                    <input type="number"
                           name="nilai"
                           id="drawerInputNilai"
                           min="0"
                           max="100"
                           step="0.01"
                           class="form-control mb-2"
                           placeholder="Masukkan nilai (contoh: 88.5)"
                           required>

                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <span class="text-muted me-1" style="font-size: 0.72rem;">Skor cepat:</span>
                        <button type="button" class="quick-score-chip single-preset" data-score="100">100</button>
                        <button type="button" class="quick-score-chip single-preset" data-score="90">90</button>
                        <button type="button" class="quick-score-chip single-preset" data-score="85">85</button>
                        <button type="button" class="quick-score-chip single-preset" data-score="80">80</button>
                        <button type="button" class="quick-score-chip single-preset" data-score="75">75</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan / Umpan Balik Dosen</label>
                    <textarea name="catatan"
                              id="drawerInputCatatan"
                              rows="4"
                              class="form-control"
                              placeholder="Tuliskan catatan evaluasi atau saran perbaikan untuk mahasiswa..."></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER 2: PENILAIAN MASSAL (BANYAK MAHASISWA SEKALIGUS)              -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerBulkPenilaian" aria-labelledby="drawerBulkLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerBulkLabel">Penilaian Massal</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Terapkan nilai yang sama ke semua mahasiswa terpilih.</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form action="<?= base_url('dosen/grading/bulk-save') ?>" method="post" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <input type="hidden" name="submission_ids" id="bulkSubmissionIdsInput" value="">

            <div>
                <div class="p-3 rounded-4 mb-4" style="background: #F0FDF9; border: 1px solid #B7E4D6;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-bold small" style="color: #07513F;">
                            <i class="bi bi-people-fill me-1"></i> Mahasiswa Terpilih
                        </span>
                        <span class="badge rounded-pill px-2 py-1" style="background: #07513F; color: #FFFFFF; font-size: 0.72rem;" id="bulkDrawerBadgeCount">
                            0 Mahasiswa
                        </span>
                    </div>
                    <div id="bulkSelectedNamesList" class="small text-muted" style="max-height: 95px; overflow-y: auto; line-height: 1.55;"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Skor / Nilai Seragam (0 – 100) <span class="text-danger">*</span></label>
                    <input type="number"
                           name="nilai"
                           id="bulkInputNilai"
                           min="0"
                           max="100"
                           step="0.01"
                           class="form-control mb-2"
                           placeholder="Masukkan nilai untuk semua terpilih..."
                           required>

                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <span class="text-muted me-1" style="font-size: 0.72rem;">Skor cepat:</span>
                        <button type="button" class="quick-score-chip bulk-preset" data-score="100">100</button>
                        <button type="button" class="quick-score-chip bulk-preset" data-score="90">90</button>
                        <button type="button" class="quick-score-chip bulk-preset" data-score="85">85</button>
                        <button type="button" class="quick-score-chip bulk-preset" data-score="80">80</button>
                        <button type="button" class="quick-score-chip bulk-preset" data-score="75">75</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan / Umpan Balik (Opsional)</label>
                    <textarea name="catatan"
                              rows="4"
                              class="form-control"
                              placeholder="Catatan ini akan diterapkan ke seluruh mahasiswa yang dipilih..."></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-check2-all me-1"></i> Terapkan Nilai
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput   = document.getElementById('gradingSearchInput');
    const statusFilter  = document.getElementById('gradingStatusFilter');
    const dateFilter    = document.getElementById('gradingDateFilter');
    const resetDateBtn  = document.getElementById('resetDateFilterBtn');
    const rows          = Array.from(document.querySelectorAll('.grading-row'));
    const emptyState    = document.getElementById('emptyFilterState');
    const visibleText   = document.getElementById('visibleCounterText');
    const selectAllCb   = document.getElementById('selectAllCheckbox');
    const floatingBar   = document.getElementById('floatingBulkBar');
    const selectedNumEl = document.getElementById('selectedCountNumber');
    const clearSelBtn   = document.getElementById('clearSelectionBtn');

    const inlineSupportedExt = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'txt', 'html', 'htm', 'css', 'js', 'json', 'xml', 'csv', 'php', 'py', 'java', 'c', 'cpp', 'sql', 'md'];

    function openFilePreviewModal(id, nama, tugas, ext) {
        const previewUrl  = '<?= base_url('dosen/grading/preview') ?>/' + id;
        const downloadUrl = '<?= base_url('dosen/grading/download') ?>/' + id;

        document.getElementById('previewModalTitle').textContent    = tugas + ' — ' + nama;
        document.getElementById('previewOpenNewTabBtn').href        = previewUrl;
        document.getElementById('previewFallbackDownloadBtn').href  = downloadUrl;

        const iframeWrapper  = document.getElementById('previewIframeWrapper');
        const iframeEl       = document.getElementById('previewFileFrame');
        const unsupportedBox = document.getElementById('previewUnsupportedBox');

        if (!ext || inlineSupportedExt.includes(ext.toLowerCase())) {
            unsupportedBox.classList.add('d-none');
            iframeWrapper.classList.remove('d-none');
            iframeEl.src = previewUrl;
        } else {
            iframeEl.src = '';
            iframeWrapper.classList.add('d-none');
            unsupportedBox.classList.remove('d-none');
        }
    }

    const previewModalEl = document.getElementById('modalPreviewBerkas');
    if (previewModalEl) {
        previewModalEl.addEventListener('hidden.bs.modal', function () {
            document.getElementById('previewFileFrame').src = '';
        });
    }

    document.querySelectorAll('.btn-preview-file').forEach(btn => {
        btn.addEventListener('click', function () {
            openFilePreviewModal(
                this.getAttribute('data-id'),
                this.getAttribute('data-nama'),
                this.getAttribute('data-tugas'),
                this.getAttribute('data-ext')
            );
        });
    });

    function applyFilters() {
        const keyword = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const status  = statusFilter ? statusFilter.value : 'all';
        const dateVal = dateFilter ? dateFilter.value : '';

        if (resetDateBtn) {
            resetDateBtn.classList.toggle('d-none', dateVal === '');
        }

        let visibleCount = 0;

        rows.forEach(row => {
            const rowSearch = row.getAttribute('data-search') || '';
            const rowStatus = row.getAttribute('data-status') || '';
            const rowDate   = row.getAttribute('data-date') || '';

            const matchSearch = keyword === '' || rowSearch.includes(keyword);
            const matchStatus = status === 'all' || rowStatus === status;
            const matchDate   = dateVal === '' || rowDate === dateVal;

            if (matchSearch && matchStatus && matchDate) {
                row.classList.remove('d-none');
                visibleCount++;
            } else {
                row.classList.add('d-none');
                const cb = row.querySelector('.row-checkbox');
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
            visibleText.textContent = 'Menampilkan ' + visibleCount + ' berkas';
        }

        syncBulkSelectionUI();
    }

    if (searchInput)  searchInput.addEventListener('input', applyFilters);
    if (statusFilter) statusFilter.addEventListener('change', applyFilters);
    if (dateFilter)   dateFilter.addEventListener('change', applyFilters);
    if (resetDateBtn) {
        resetDateBtn.addEventListener('click', function () {
            dateFilter.value = '';
            applyFilters();
        });
    }

    function syncBulkSelectionUI() {
        const visibleRows   = rows.filter(r => !r.classList.contains('d-none'));
        const checkedBoxes  = visibleRows
            .map(r => r.querySelector('.row-checkbox'))
            .filter(cb => cb && cb.checked);

        const selectedIds   = [];
        const selectedNames = [];

        rows.forEach(row => {
            const cb = row.querySelector('.row-checkbox');
            if (cb && cb.checked) {
                row.classList.add('row-selected');
                selectedIds.push(cb.value);
                selectedNames.push(row.getAttribute('data-nama') || 'Mahasiswa');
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

        const idsInput   = document.getElementById('bulkSubmissionIdsInput');
        const badgeCount = document.getElementById('bulkDrawerBadgeCount');
        const namesList  = document.getElementById('bulkSelectedNamesList');

        if (idsInput)   idsInput.value = selectedIds.join(',');
        if (badgeCount) badgeCount.textContent = selectedIds.length + ' Mahasiswa';
        if (namesList) {
            namesList.innerHTML = selectedNames.length > 0
                ? selectedNames.map(n => '<span class="badge bg-white text-dark border me-1 mb-1">' + n + '</span>').join('')
                : '-';
        }
    }

    if (selectAllCb) {
        selectAllCb.addEventListener('change', function () {
            const checked = this.checked;
            rows.forEach(row => {
                if (!row.classList.contains('d-none')) {
                    const cb = row.querySelector('.row-checkbox');
                    if (cb) cb.checked = checked;
                }
            });
            syncBulkSelectionUI();
        });
    }

    document.querySelectorAll('.row-checkbox').forEach(cb => {
        cb.addEventListener('change', syncBulkSelectionUI);
    });

    if (clearSelBtn) {
        clearSelBtn.addEventListener('click', function () {
            document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = false);
            if (selectAllCb) selectAllCb.checked = false;
            syncBulkSelectionUI();
        });
    }

    let activeDrawerFile = { id: '', nama: '', tugas: '', ext: '' };

    document.querySelectorAll('.btn-open-grade-drawer').forEach(btn => {
        btn.addEventListener('click', function () {
            const id      = this.getAttribute('data-id');
            const nama    = this.getAttribute('data-nama');
            const inisial = this.getAttribute('data-inisial');
            const tugas   = this.getAttribute('data-tugas');
            const mk      = this.getAttribute('data-mk');
            const ext     = this.getAttribute('data-ext');
            const nilai   = this.getAttribute('data-nilai');
            const catatan = this.getAttribute('data-catatan');

            activeDrawerFile = { id, nama, tugas, ext };

            document.getElementById('formDrawerNilai').action      = '<?= base_url('dosen/grading/save') ?>/' + id;
            document.getElementById('drawerMhsAvatar').textContent = inisial;
            document.getElementById('drawerMhsNama').textContent   = nama;
            document.getElementById('drawerMhsTugas').textContent  = tugas + ' • ' + mk;
            document.getElementById('drawerInputNilai').value      = nilai;
            document.getElementById('drawerInputCatatan').value    = catatan;
        });
    });

    const drawerPreviewBtn = document.getElementById('drawerPreviewFileBtn');
    if (drawerPreviewBtn) {
        drawerPreviewBtn.addEventListener('click', function () {
            openFilePreviewModal(
                activeDrawerFile.id,
                activeDrawerFile.nama,
                activeDrawerFile.tugas,
                activeDrawerFile.ext
            );
        });
    }

    document.querySelectorAll('.single-preset').forEach(chip => {
        chip.addEventListener('click', function () {
            document.getElementById('drawerInputNilai').value = this.getAttribute('data-score');
        });
    });

    document.querySelectorAll('.bulk-preset').forEach(chip => {
        chip.addEventListener('click', function () {
            document.getElementById('bulkInputNilai').value = this.getAttribute('data-score');
        });
    });
});
</script>

<?= $this->endSection() ?>