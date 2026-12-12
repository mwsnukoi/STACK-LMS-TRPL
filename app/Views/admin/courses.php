<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listCourses  = $courses ?? [];
    $listDosen    = $dosen_list ?? [];
    $totalCourses = count($listCourses);
    $avatarColors = ['#07513F', '#2563EB', '#7C3AED', '#0D9488', '#D97706', '#E11D48', '#4F46E5'];
?>

<style>
    .admin-courses-sheet {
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

    /* Toolbar Search + Tombol Filter ala Referensi */
    .search-filter-bar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
        width: 100%;
    }
    .toolbar-search-box {
        position: relative;
        flex: 1 1 220px;
    }
    .toolbar-search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 0.95rem;
        pointer-events: none;
    }
    .toolbar-search-input {
        width: 100%;
        min-height: 44px;
        background: #F8FAFC !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        padding: 0.55rem 0.95rem 0.55rem 2.45rem !important;
        font-size: 0.86rem !important;
        color: #1E293B !important;
        transition: all 0.15s ease;
    }
    .toolbar-search-input:focus {
        background: #FFFFFF !important;
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.1) !important;
    }

    .btn-toggle-filter-panel {
        min-height: 44px;
        padding: 0.5rem 1rem;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        color: #334155;
        font-size: 0.85rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .btn-toggle-filter-panel:hover,
    .btn-toggle-filter-panel.active {
        border-color: #07513F;
        color: #07513F;
        background: #F0FDF9;
    }

    .filter-dropdown-tray {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
        width: 100%;
        padding-top: 0.65rem;
    }
    @media (max-width: 767.98px) {
        .filter-dropdown-tray {
            display: none;
        }
        .filter-dropdown-tray.open {
            display: flex;
        }
        .filter-dropdown-tray .toolbar-filter-control {
            flex: 1 1 100% !important;
            max-width: 100% !important;
            min-height: 44px;
        }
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
    }

    .course-thumb-box {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        font-size: 0.76rem;
        font-weight: 800;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.1);
    }
    .course-thumb-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .dosen-circle-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        color: #FFFFFF;
        font-size: 0.66rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .join-code-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #07513F;
        font-family: monospace;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.28rem 0.65rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .join-code-pill:hover {
        background-color: #DDF3EC;
        border-color: #0B8067;
    }

    /* Status Pill Bertitik */
    .status-dot-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.3rem 0.72rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-dot-pill .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }
    .status-dot-pill.crs-active {
        background-color: #ECFDF5;
        color: #059669;
        border: 1px solid #A7F3D0;
    }
    .status-dot-pill.crs-active .dot {
        background-color: #10B981;
    }
    .status-dot-pill.crs-archived {
        background-color: #FFF1F2;
        color: #E11D48;
        border: 1px solid #FECDD3;
    }
    .status-dot-pill.crs-archived .dot {
        background-color: #F43F5E;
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
        gap: 0.65rem;
        flex-wrap: wrap;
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
    .btn-bulk-pill {
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.78rem;
        padding: 0.44rem 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-bulk-green {
        background-color: #10B981;
        color: #FFFFFF;
    }
    .btn-bulk-green:hover {
        background-color: #059669;
    }
    .btn-bulk-amber {
        background-color: rgba(245, 158, 11, 0.18);
        color: #FCD34D;
        border-color: rgba(245, 158, 11, 0.35);
    }
    .btn-bulk-amber:hover {
        background-color: #F59E0B;
        color: #FFFFFF;
    }
    .btn-bulk-close {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.06);
        color: #CBD5E1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
</style>

<!-- LEMBAR UTAMA DATA MATA KULIAH (TANPA KOTAK REKAPAN ATAS) -->
<div class="admin-courses-sheet">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="title-accent-bar"></span>
            <h4 class="fw-bold mb-0" style="color: #1E293B; letter-spacing: -0.02em;">Data Mata Kuliah</h4>
            <span class="count-pill-badge"><?= $totalCourses ?></span>
        </div>

        <button type="button"
                class="btn btn-stack px-3 py-2 rounded-3"
                data-bs-toggle="offcanvas"
                data-bs-target="#drawerTambahCourse"
                aria-controls="drawerTambahCourse">
            <i class="bi bi-plus-lg me-1"></i> Tambah MK
        </button>
    </div>

    <?php if (empty($listCourses)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-journal-x fs-1 d-block mb-2 opacity-50"></i>
            <p class="mb-2 small">Belum ada data mata kuliah yang terdaftar di sistem.</p>
            <button type="button"
                    class="btn btn-sm btn-outline-success rounded-3 px-3"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#drawerTambahCourse">
                <i class="bi bi-plus-circle me-1"></i> Tambah Mata Kuliah Pertama
            </button>
        </div>
    <?php else: ?>
        <!-- Toolbar Pencarian + Tombol Filter Mobile -->
        <div class="mb-3 pb-2">
            <div class="search-filter-bar">
                <div class="toolbar-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="courseSearchInput"
                           class="form-control toolbar-search-input"
                           placeholder="Cari mata kuliah, kode, atau dosen...">
                </div>

                <button type="button" class="btn-toggle-filter-panel d-md-none" id="toggleCourseFilterBtn">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>

            <div class="filter-dropdown-tray" id="courseFilterTray">
                <select id="courseStatusFilter" class="form-select toolbar-filter-control" style="width: auto; min-width: 160px;">
                    <option value="all">Status: Semua</option>
                    <option value="active">Aktif</option>
                    <option value="archived">Diarsipkan</option>
                </select>

                <select id="courseDosenFilter" class="form-select toolbar-filter-control" style="width: auto; max-width: 240px;">
                    <option value="all">Dosen: Semua Pengampu</option>
                    <option value="unassigned">Belum Ditentukan</option>
                    <?php foreach ($listDosen as $d): ?>
                        <option value="<?= esc($d['user_id']) ?>">
                            <?= esc($d['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="text-muted small fw-semibold ms-auto d-none d-md-block" id="courseVisibleCounterText" style="font-size: 0.8rem;">
                    Menampilkan <?= $totalCourses ?> mata kuliah
                </div>
            </div>
        </div>

        <!-- Tabel Desktop / Kartu Vertikal Mobile Ramah Jempol -->
        <div class="table-responsive">
            <table class="modern-bulk-table">
                <thead>
                    <tr>
                        <th style="width: 48px;" class="text-center">
                            <label class="touch-checkbox-wrap m-0" title="Pilih semua yang tampil">
                                <input type="checkbox" id="courseSelectAllCheckbox" class="bulk-checkbox">
                            </label>
                        </th>
                        <th style="width: 95px;">ID MK</th>
                        <th>MATA KULIAH</th>
                        <th style="width: 140px;">KODE GABUNG</th>
                        <th>DOSEN PENGAMPU</th>
                        <th style="width: 130px;">STATUS</th>
                        <th style="width: 145px;" class="text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listCourses as $i => $c): ?>
                        <?php
                            $courseId   = (int) ($c['course_id'] ?? 0);
                            $namaMk     = (string) ($c['nama_mata_kuliah'] ?? '-');
                            $deskripsi  = (string) ($c['deskripsi'] ?? '');
                            $kodeMk     = (string) ($c['kode_mk'] ?? '');
                            $kodeUnik   = (string) ($c['kode_unik'] ?? '');
                            $dosenId    = (string) ($c['dosen_id'] ?? '');
                            $namaDosen  = (string) ($c['nama_dosen'] ?? '');
                            $coverImg   = (string) ($c['cover_image'] ?? '');
                            $rawStatus  = strtoupper((string) ($c['status'] ?? 'ACTIVE'));
                            $isActive   = ($rawStatus === 'ACTIVE');
                            $statusKey  = $isActive ? 'active' : 'archived';
                            $dosenKey   = $dosenId !== '' ? $dosenId : 'unassigned';

                            $bgColor    = $avatarColors[$i % count($avatarColors)];

                            // Inisial Mata Kuliah (2 Huruf untuk lingkaran kartu ala referensi)
                            $mkParts    = preg_split('/\s+/', trim($namaMk));
                            $mkInisial  = '';
                            foreach (array_slice($mkParts, 0, 2) as $mp) {
                                if ($mp !== '') {
                                    $mkInisial .= strtoupper(mb_substr($mp, 0, 1));
                                }
                            }
                            if ($mkInisial === '') {
                                $mkInisial = 'MK';
                            }

                            // Inisial Dosen
                            $dosenInisial = '?';
                            if ($namaDosen !== '') {
                                $parts        = preg_split('/\s+/', trim($namaDosen));
                                $dosenInisial = '';
                                foreach (array_slice($parts, 0, 2) as $p) {
                                    if ($p !== '') {
                                        $dosenInisial .= strtoupper(mb_substr($p, 0, 1));
                                    }
                                }
                            }

                            $hasCoverFile = $coverImg !== '' && is_file(FCPATH . 'uploads/courses/' . $coverImg);
                            $kodeTampil   = $kodeMk !== '' ? $kodeMk : 'MK-' . str_pad((string) $courseId, 3, '0', STR_PAD_LEFT);
                            $searchStr    = strtolower($namaMk . ' ' . $deskripsi . ' ' . $kodeMk . ' ' . $kodeUnik . ' ' . $namaDosen . ' ' . $kodeTampil);
                        ?>
                        <tr class="course-row"
                            data-id="<?= $courseId ?>"
                            data-status="<?= $statusKey ?>"
                            data-dosen="<?= esc($dosenKey) ?>"
                            data-search="<?= esc($searchStr) ?>">
                            <td class="text-center">
                                <label class="touch-checkbox-wrap m-0">
                                    <input type="checkbox" class="bulk-checkbox course-row-checkbox" value="<?= $courseId ?>">
                                </label>
                            </td>
                            <td class="fw-bold" style="color: #64748B; font-size: 0.8rem;">
                                <?= esc($kodeTampil) ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="course-thumb-box" style="background-color: <?= $bgColor ?>;">
                                        <?php if ($hasCoverFile): ?>
                                            <img src="<?= base_url('uploads/courses/' . $coverImg) ?>" alt="<?= esc($namaMk) ?>">
                                        <?php else: ?>
                                            <?= esc($mkInisial) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div style="min-width: 0;">
                                        <div class="fw-bold" style="color: #1E293B; line-height: 1.25; font-size: 0.88rem;"><?= esc($namaMk) ?></div>
                                        <?php if ($deskripsi !== ''): ?>
                                            <small class="text-muted d-block text-truncate" style="max-width: 280px; font-size: 0.74rem;">
                                                <?= esc($deskripsi) ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="col-card-meta-right">
                                <?php if ($kodeUnik !== ''): ?>
                                    <button type="button"
                                            class="join-code-pill btn-copy-code"
                                            data-code="<?= esc($kodeUnik) ?>"
                                            title="Klik untuk menyalin kode gabung kelas">
                                        <span><?= esc($kodeUnik) ?></span>
                                        <i class="bi bi-clipboard small"></i>
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="col-card-meta-left">
                                <?php if ($namaDosen !== ''): ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="dosen-circle-avatar" style="background-color: <?= $bgColor ?>;">
                                            <?= esc($dosenInisial) ?>
                                        </span>
                                        <span class="fw-semibold small" style="color: #334155;"><?= esc($namaDosen) ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-2 py-1" style="background: #FEF3C7; color: #B45309; font-size: 0.72rem; font-weight: 700;">
                                        <i class="bi bi-exclamation-circle me-1"></i> Belum ditentukan
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="col-card-status">
                                <?php if ($isActive): ?>
                                    <span class="status-dot-pill crs-active">
                                        <span class="dot"></span> Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="status-dot-pill crs-archived">
                                        <span class="dot"></span> Arsip
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-light border rounded-3 px-2 py-1 btn-open-edit-course"
                                            data-bs-toggle="offcanvas"
                                            data-bs-target="#drawerEditCourse"
                                            data-id="<?= $courseId ?>"
                                            data-nama="<?= esc($namaMk) ?>"
                                            data-kodemk="<?= esc($kodeMk) ?>"
                                            data-deskripsi="<?= esc($deskripsi) ?>"
                                            data-dosen="<?= esc($dosenId) ?>"
                                            title="Edit Mata Kuliah & Dosen">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                        <span class="d-md-none ms-1 fw-semibold small">Edit</span>
                                    </button>

                                    <a href="<?= base_url('admin/courses/toggle-status/' . $courseId) ?>"
                                       onclick="return confirm('<?= $isActive ? 'Arsipkan' : 'Aktifkan kembali' ?> mata kuliah &quot;<?= esc($namaMk, 'js') ?>&quot;?')"
                                       class="btn btn-sm btn-light border rounded-3 px-2 py-1 <?= $isActive ? 'text-warning' : 'text-success' ?>"
                                       title="<?= $isActive ? 'Arsipkan Mata Kuliah' : 'Aktifkan Kembali' ?>">
                                        <i class="bi <?= $isActive ? 'bi-archive' : 'bi-arrow-counterclockwise' ?>"></i>
                                        <span class="d-md-none ms-1 fw-semibold small"><?= $isActive ? 'Arsipkan' : 'Aktifkan' ?></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="emptyCourseFilterState" class="text-center py-5 text-muted d-none">
            <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Tidak ditemukan mata kuliah yang sesuai dengan filter atau kata kunci Anda.</p>
        </div>

        <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top flex-wrap gap-2">
            <small class="text-muted" style="font-size: 0.78rem;">
                Ketuk kode gabung untuk menyalin, atau centang kartu untuk aksi massal.
            </small>
            <small class="fw-semibold text-muted" style="font-size: 0.78rem;">
                Total <?= $totalCourses ?> mata kuliah
            </small>
        </div>
    <?php endif; ?>
</div>

<!-- FLOATING BULK ACTION BAR -->
<div class="floating-bulk-bar" id="courseFloatingBulkBar">
    <div class="d-flex align-items-center gap-2 me-1">
        <span class="bulk-count-circle" id="courseSelectedCountNum">0</span>
        <span class="small fw-semibold">dipilih</span>
    </div>

    <form action="<?= base_url('admin/courses/bulk-action') ?>" method="post" class="m-0 d-inline-flex gap-2 flex-wrap">
        <?= csrf_field() ?>
        <input type="hidden" name="course_ids" id="bulkCourseIdsInput" value="">

        <button type="submit" name="bulk_action" value="activate" class="btn-bulk-pill btn-bulk-green">
            <i class="bi bi-check-circle"></i> Aktifkan
        </button>

        <button type="submit"
                name="bulk_action"
                value="archive"
                class="btn-bulk-pill btn-bulk-amber"
                onclick="return confirm('Arsipkan seluruh mata kuliah yang dipilih?');">
            <i class="bi bi-archive"></i> Arsipkan
        </button>
    </form>

    <button type="button" class="btn-bulk-close" id="courseClearSelectionBtn" title="Batalkan pilihan">
        <i class="bi bi-x-lg" style="font-size: 0.8rem;"></i>
    </button>
</div>

<!-- SIDE DRAWER 1: TAMBAH MATA KULIAH BARU -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerTambahCourse" aria-labelledby="drawerTambahCourseLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerTambahCourseLabel">Tambah Mata Kuliah Baru</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Daftarkan mata kuliah dan tetapkan dosen pengampunya</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form action="<?= base_url('admin/courses/store') ?>" method="post" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="mb-3">
                    <label class="form-label">Kode Mata Kuliah (Opsional)</label>
                    <input type="text" name="kode_mk" class="form-control" placeholder="Contoh: TRPL-302">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                    <input type="text" name="nama_mata_kuliah" class="form-control" placeholder="Contoh: Pemrograman Web Lanjut" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dosen Pengampu <span class="text-danger">*</span></label>
                    <select name="dosen_id" class="form-select" required>
                        <option value="">-- Pilih Dosen Pengampu --</option>
                        <?php foreach ($listDosen as $d): ?>
                            <option value="<?= esc($d['user_id']) ?>"><?= esc($d['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi / Silabus Singkat</label>
                    <textarea name="deskripsi" rows="4" class="form-control" placeholder="Tuliskan deskripsi singkat capaian pembelajaran..."></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 10px; min-height: 44px; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Mata Kuliah
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SIDE DRAWER 2: EDIT MATA KULIAH -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerEditCourse" aria-labelledby="drawerEditCourseLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerEditCourseLabel">Edit Mata Kuliah</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Perbarui informasi mata kuliah atau ubah dosen pengampu</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form id="formEditCourse" action="" method="post" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="mb-3">
                    <label class="form-label">Kode Mata Kuliah (Opsional)</label>
                    <input type="text" name="kode_mk" id="editCourseKodeMk" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                    <input type="text" name="nama_mata_kuliah" id="editCourseNama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dosen Pengampu <span class="text-danger">*</span></label>
                    <select name="dosen_id" id="editCourseDosenId" class="form-select" required>
                        <option value="">-- Pilih Dosen Pengampu --</option>
                        <?php foreach ($listDosen as $d): ?>
                            <option value="<?= esc($d['user_id']) ?>"><?= esc($d['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi / Silabus Singkat</label>
                    <textarea name="deskripsi" id="editCourseDeskripsi" rows="4" class="form-control"></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 10px; min-height: 44px; font-weight: 600;">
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
    const searchInput   = document.getElementById('courseSearchInput');
    const statusFilter  = document.getElementById('courseStatusFilter');
    const dosenFilter   = document.getElementById('courseDosenFilter');
    const toggleFltBtn  = document.getElementById('toggleCourseFilterBtn');
    const filterTray    = document.getElementById('courseFilterTray');
    const rows          = Array.from(document.querySelectorAll('.course-row'));
    const emptyState    = document.getElementById('emptyCourseFilterState');
    const visibleText   = document.getElementById('courseVisibleCounterText');
    const selectAllCb   = document.getElementById('courseSelectAllCheckbox');
    const floatingBar   = document.getElementById('courseFloatingBulkBar');
    const selectedNumEl = document.getElementById('courseSelectedCountNum');
    const clearSelBtn   = document.getElementById('courseClearSelectionBtn');

    if (toggleFltBtn && filterTray) {
        toggleFltBtn.addEventListener('click', function () {
            filterTray.classList.toggle('open');
            this.classList.toggle('active');
        });
    }

    function applyCourseFilters() {
        const keyword  = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const statVal  = statusFilter ? statusFilter.value : 'all';
        const dosenVal = dosenFilter ? dosenFilter.value : 'all';

        let visibleCount = 0;

        rows.forEach(row => {
            const rowSearch = row.getAttribute('data-search') || '';
            const rowStatus = row.getAttribute('data-status') || '';
            const rowDosen  = row.getAttribute('data-dosen') || '';

            const matchSearch = keyword === '' || rowSearch.includes(keyword);
            const matchStatus = statVal === 'all' || rowStatus === statVal;
            const matchDosen  = dosenVal === 'all' || rowDosen === dosenVal;

            if (matchSearch && matchStatus && matchDosen) {
                row.classList.remove('d-none');
                visibleCount++;
            } else {
                row.classList.add('d-none');
                const cb = row.querySelector('.course-row-checkbox');
                if (cb && cb.checked) {
                    cb.checked = false;
                    row.classList.remove('row-selected');
                }
            }
        });

        if (emptyState) emptyState.classList.toggle('d-none', visibleCount > 0);
        if (visibleText) visibleText.textContent = 'Menampilkan ' + visibleCount + ' mata kuliah';

        syncCourseSelectionUI();
    }

    if (searchInput)  searchInput.addEventListener('input', applyCourseFilters);
    if (statusFilter) statusFilter.addEventListener('change', applyCourseFilters);
    if (dosenFilter)  dosenFilter.addEventListener('change', applyCourseFilters);

    document.querySelectorAll('.btn-copy-code').forEach(btn => {
        btn.addEventListener('click', function () {
            const code = this.getAttribute('data-code');
            if (!code) return;
            navigator.clipboard.writeText(code).then(() => {
                const origHtml = this.innerHTML;
                this.innerHTML = '<span class="text-success">Tersalin!</span> <i class="bi bi-check2 text-success"></i>';
                setTimeout(() => { this.innerHTML = origHtml; }, 1400);
            });
        });
    });

    function syncCourseSelectionUI() {
        const visibleRows  = rows.filter(r => !r.classList.contains('d-none'));
        const checkedBoxes = visibleRows
            .map(r => r.querySelector('.course-row-checkbox'))
            .filter(cb => cb && cb.checked);

        const selectedIds = [];

        rows.forEach(row => {
            const cb = row.querySelector('.course-row-checkbox');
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
        if (selectedNumEl) selectedNumEl.textContent = selectedIds.length;
        if (floatingBar)   floatingBar.classList.toggle('visible', selectedIds.length > 0);

        const bulkInput = document.getElementById('bulkCourseIdsInput');
        if (bulkInput) bulkInput.value = selectedIds.join(',');
    }

    if (selectAllCb) {
        selectAllCb.addEventListener('change', function () {
            const checked = this.checked;
            rows.forEach(row => {
                if (!row.classList.contains('d-none')) {
                    const cb = row.querySelector('.course-row-checkbox');
                    if (cb) cb.checked = checked;
                }
            });
            syncCourseSelectionUI();
        });
    }

    document.querySelectorAll('.course-row-checkbox').forEach(cb => {
        cb.addEventListener('change', syncCourseSelectionUI);
    });

    if (clearSelBtn) {
        clearSelBtn.addEventListener('click', function () {
            document.querySelectorAll('.course-row-checkbox').forEach(cb => cb.checked = false);
            if (selectAllCb) selectAllCb.checked = false;
            syncCourseSelectionUI();
        });
    }

    document.querySelectorAll('.btn-open-edit-course').forEach(btn => {
        btn.addEventListener('click', function () {
            const id     = this.getAttribute('data-id');
            const nama   = this.getAttribute('data-nama');
            const kodeMk = this.getAttribute('data-kodemk') || '';
            const desk   = this.getAttribute('data-deskripsi') || '';
            const dosen  = this.getAttribute('data-dosen') || '';

            document.getElementById('formEditCourse').action     = '<?= base_url('admin/courses/update') ?>/' + id;
            document.getElementById('editCourseKodeMk').value    = kodeMk;
            document.getElementById('editCourseNama').value      = nama;
            document.getElementById('editCourseDosenId').value   = dosen;
            document.getElementById('editCourseDeskripsi').value = desk;
        });
    });
});
</script>

<?= $this->endSection() ?>