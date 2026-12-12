<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $activeList   = $activeCourses ?? [];
    $archivedList = $archivedCourses ?? [];

    if (empty($activeList) && empty($archivedList) && !empty($courses)) {
        foreach ($courses as $item) {
            if (strtoupper((string) ($item['status'] ?? 'ACTIVE')) === 'ARCHIVED') {
                $archivedList[] = $item;
            } else {
                $activeList[] = $item;
            }
        }
    }

    $showArchivedTab = (($_GET['tab'] ?? '') === 'archived');
?>

<style>
    .dosen-course-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        padding: 1.15rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: visible;
        transition: all 0.22s ease;
    }

    .dosen-course-card:hover {
        border-color: #07513F;
        box-shadow: 0 12px 26px rgba(7, 81, 63, 0.08);
        transform: translateY(-2px);
        z-index: 20;
    }

    .dosen-course-card.popover-open {
        z-index: 50;
    }

    .dosen-course-card.is-archived {
        background: #F8FAFC;
        border-style: dashed;
        border-color: #CBD5E1;
    }

    /* Segmented Tabs Kelas Aktif & Diarsipkan */
    .dosen-courses-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        padding: 5px;
        border-radius: 14px;
        margin-bottom: 1.5rem;
    }

    .dosen-courses-tabs .nav-link {
        color: #475569;
        background: transparent;
        border: none;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        padding: 0.52rem 1.05rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.18s ease;
    }

    .dosen-courses-tabs .nav-link:hover {
        color: #07513F;
        background: rgba(255, 255, 255, 0.65);
    }

    .dosen-courses-tabs .nav-link.active {
        background-color: #FFFFFF;
        color: #07513F;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }

    .dosen-courses-tabs .tab-badge-count {
        background: #E2E8F0;
        color: #334155;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 999px;
    }

    .dosen-courses-tabs .nav-link.active .tab-badge-count {
        background: #DDF3EC;
        color: #07513F;
    }

    /* Wrapper Cover + Popover (Popover di luar overflow:hidden agar tidak pernah terpotong) */
    .course-cover-container {
        position: relative;
        margin-bottom: 1rem;
    }

    .course-cover-wrap {
        position: relative;
        height: 145px;
        border-radius: 13px;
        background: linear-gradient(135deg, #E6F4F0 0%, #D1EDE5 100%);
        color: #07513F;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.35rem;
        overflow: hidden;
    }

    .course-cover-wrap img.cover-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .dosen-course-card.is-archived .course-cover-wrap img.cover-photo {
        filter: grayscale(85%);
    }

    /* Tombol Titik Tiga (•••) di Pojok Kanan Atas Cover */
    .popover-trigger-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: rgba(255, 255, 255, 0.96);
        color: #1E293B;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
        transition: all 0.18s ease;
        z-index: 25;
    }

    .popover-trigger-btn:hover,
    .popover-trigger-btn.active {
        background: #0F172A;
        color: #FFFFFF;
        border-color: #0F172A;
        box-shadow: 0 0 0 4px rgba(7, 81, 63, 0.22);
    }

    /* Anchored Popover Menu */
    .anchored-popover-menu {
        position: absolute;
        top: 50px;
        right: 6px;
        width: 190px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 14px;
        padding: 0.45rem;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.22);
        z-index: 1050;
        display: none;
        animation: popoverFadeIn 0.15s ease-out;
    }

    .anchored-popover-menu.show {
        display: block !important;
    }

    .anchored-popover-menu::before {
        content: '';
        position: absolute;
        top: -6px;
        right: 14px;
        width: 11px;
        height: 11px;
        background: #FFFFFF;
        border-left: 1px solid #CBD5E1;
        border-top: 1px solid #CBD5E1;
        transform: rotate(45deg);
    }

    @keyframes popoverFadeIn {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .popover-action-item {
        width: 100%;
        border: none;
        background: transparent;
        border-radius: 9px;
        padding: 0.52rem 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #1E293B;
        text-align: left;
        cursor: pointer;
        transition: background 0.14s ease;
    }

    .popover-action-item:hover { background: #F1F5F9; }
    .popover-action-item.text-archive { color: #B45309; }
    .popover-action-item.text-archive:hover { background: #FEF3C7; color: #92400E; }
    .popover-action-item.text-unarchive { color: #07513F; }
    .popover-action-item.text-unarchive:hover { background: #E6F4F0; }

    .popover-divider {
        height: 1px;
        background: #E2E8F0;
        margin: 0.3rem 0.4rem;
    }

    /* Pill Kode Unik Gabung Kelas */
    .kode-unik-box {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: #F8FAFC;
        border: 1px dashed #94A3B8;
        border-radius: 9px;
        padding: 0.32rem 0.65rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #07513F;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .kode-unik-box:hover {
        background: #E6F4F0;
        border-color: #07513F;
    }

    /* Box Preview Foto di Side Drawer */
    .drawer-photo-preview {
        width: 100%;
        height: 140px;
        border-radius: 12px;
        border: 2px dashed #CBD5E1;
        background: #F8FAFC;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 0.65rem;
        color: #64748B;
        font-size: 0.82rem;
    }

    .drawer-photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <h3 class="page-sheet-title">Mata Kuliah Diampu</h3>
            <p class="text-muted small mb-0">
                Bagikan <strong>Kode Unik</strong> kelas kepada mahasiswa agar mereka dapat bergabung ke mata kuliah Anda.
            </p>
        </div>
        <button type="button"
                class="btn btn-stack px-3 py-2 rounded-3"
                data-bs-toggle="offcanvas"
                data-bs-target="#drawerTambahMk"
                aria-controls="drawerTambahMk">
            <i class="bi bi-plus-lg me-1"></i> Buat Mata Kuliah
        </button>
    </div>

    <!-- TAB NAVIGASI KELAS AKTIF & DIARSIPKAN -->
    <ul class="nav nav-pills dosen-courses-tabs" id="dosenCourseTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= !$showArchivedTab ? 'active' : '' ?>"
                    id="tab-active-courses"
                    data-bs-toggle="pill"
                    data-bs-target="#pane-active-courses"
                    type="button"
                    role="tab">
                <i class="bi bi-journal-bookmark-fill"></i>
                <span>Kelas Aktif</span>
                <span class="tab-badge-count"><?= count($activeList) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $showArchivedTab ? 'active' : '' ?>"
                    id="tab-archived-courses"
                    data-bs-toggle="pill"
                    data-bs-target="#pane-archived-courses"
                    type="button"
                    role="tab">
                <i class="bi bi-archive-fill"></i>
                <span>Diarsipkan</span>
                <span class="tab-badge-count"><?= count($archivedList) ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="dosenCourseTabContent">
        <!-- =============================================================== -->
        <!-- PANE 1: KELAS AKTIF                                             -->
        <!-- =============================================================== -->
        <div class="tab-pane fade <?= !$showArchivedTab ? 'show active' : '' ?>" id="pane-active-courses" role="tabpanel">
            <?php if (empty($activeList)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-journal-x fs-1 d-block mb-2 opacity-50"></i>
                    <p class="mb-2">Belum ada mata kuliah aktif yang sedang Anda ampu.</p>
                    <button type="button"
                            class="btn btn-sm btn-outline-success rounded-3 px-3"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#drawerTambahMk">
                        <i class="bi bi-plus-circle me-1"></i> Buat Mata Kuliah Pertama
                    </button>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($activeList as $c): ?>
                        <?php
                            $cid      = (int) ($c['course_id'] ?? 0);
                            $kodeUnik = (string) ($c['kode_unik'] ?? ('STK-' . str_pad((string) $cid, 4, '0', STR_PAD_LEFT)));
                            $hasCover = !empty($c['cover_image']) && is_file(FCPATH . 'uploads/courses/' . $c['cover_image']);
                            $coverUrl = $hasCover ? base_url('uploads/courses/' . $c['cover_image']) : '';
                        ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="dosen-course-card">
                                <div>
                                    <div class="course-cover-container">
                                        <div class="course-cover-wrap">
                                            <a href="<?= base_url('dosen/courses/' . $cid) ?>" class="w-100 h-100 d-flex align-items-center justify-content-center text-decoration-none text-reset">
                                                <?php if ($hasCover): ?>
                                                    <img src="<?= esc($coverUrl) ?>" alt="<?= esc($c['nama_mata_kuliah'] ?? 'Cover MK') ?>" class="cover-photo">
                                                <?php else: ?>
                                                    <i class="bi bi-journal-code"></i>
                                                <?php endif; ?>
                                            </a>
                                        </div>

                                        <!-- Tombol Trigger Titik Tiga -->
                                        <button type="button"
                                                class="popover-trigger-btn"
                                                data-popover-target="popover-mk-<?= $cid ?>"
                                                title="Opsi Mata Kuliah">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <!-- Menu Popover Melayang (Di luar overflow:hidden) -->
                                        <div class="anchored-popover-menu" id="popover-mk-<?= $cid ?>">
                                            <button type="button"
                                                    class="popover-action-item btn-edit-mk"
                                                    data-bs-toggle="offcanvas"
                                                    data-bs-target="#drawerEditMk"
                                                    aria-controls="drawerEditMk"
                                                    data-id="<?= $cid ?>"
                                                    data-kode="<?= esc($c['kode_mk'] ?? '') ?>"
                                                    data-nama="<?= esc($c['nama_mata_kuliah'] ?? '') ?>"
                                                    data-deskripsi="<?= esc($c['deskripsi'] ?? '') ?>"
                                                    data-cover="<?= esc($coverUrl) ?>">
                                                <i class="bi bi-pencil-fill text-secondary"></i>
                                                <span>Edit</span>
                                            </button>

                                            <form action="<?= base_url('dosen/courses/duplicate/' . $cid) ?>" method="post" class="m-0">
                                                <?= csrf_field() ?>
                                                <button type="submit"
                                                        class="popover-action-item"
                                                        onclick="return confirm('Duplikat mata kuliah ini beserta foto dan modul materinya?')">
                                                    <i class="bi bi-copy text-secondary"></i>
                                                    <span>Duplikat</span>
                                                </button>
                                            </form>

                                            <div class="popover-divider"></div>

                                            <form action="<?= base_url('dosen/courses/archive/' . $cid) ?>" method="post" class="m-0">
                                                <?= csrf_field() ?>
                                                <button type="submit"
                                                        class="popover-action-item text-archive"
                                                        onclick="return confirm('Arsipkan mata kuliah ini? Kelas akan dipindahkan ke tab Diarsipkan dan disembunyikan dari daftar kelas aktif mahasiswa.')">
                                                    <i class="bi bi-archive-fill"></i>
                                                    <span>Arsipkan</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <div class="kode-unik-box btn-copy-code"
                                             data-code="<?= esc($kodeUnik) ?>"
                                             title="Klik untuk menyalin kode gabung kelas">
                                            <i class="bi bi-key-fill"></i>
                                            <span><?= esc($kodeUnik) ?></span>
                                            <i class="bi bi-clipboard small opacity-75"></i>
                                        </div>

                                        <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 0.68rem;">
                                            Aktif
                                        </span>
                                    </div>

                                    <h6 class="fw-bold mb-1" style="font-size: 0.98rem; color: #1E293B;">
                                        <a href="<?= base_url('dosen/courses/' . $cid) ?>" class="text-decoration-none text-reset">
                                            <?= esc($c['nama_mata_kuliah'] ?? 'Mata Kuliah') ?>
                                        </a>
                                    </h6>
                                    <p class="text-muted small mb-3" style="font-size: 0.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?= esc($c['deskripsi'] ?? 'Kelola materi pembelajaran, penugasan, dan evaluasi mahasiswa pada kelas ini.') ?>
                                    </p>
                                </div>

                                <div class="d-flex align-items-center justify-content-between pt-2 border-top gap-2">
                                    <a href="<?= base_url('dosen/courses/' . $cid) ?>" class="btn btn-sm btn-stack flex-grow-1 rounded-3" style="font-size: 0.78rem;">
                                        <i class="bi bi-door-open me-1"></i> Kelola Kelas
                                    </a>
                                    <a href="<?= base_url('dosen/materials') ?>" class="btn btn-sm btn-light border rounded-3 px-2" title="Semua Materi" style="font-size: 0.78rem;">
                                        <i class="bi bi-folder2-open"></i>
                                    </a>
                                    <form action="<?= base_url('dosen/courses/archive/' . $cid) ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-warning text-dark border rounded-3 px-2"
                                                title="Arsipkan Mata Kuliah"
                                                style="font-size: 0.78rem;"
                                                onclick="return confirm('Arsipkan mata kuliah ini? Kelas akan dipindahkan ke tab Diarsipkan.')">
                                            <i class="bi bi-archive"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- =============================================================== -->
        <!-- PANE 2: KELAS DIARSIPKAN                                        -->
        <!-- =============================================================== -->
        <div class="tab-pane fade <?= $showArchivedTab ? 'show active' : '' ?>" id="pane-archived-courses" role="tabpanel">
            <div class="alert alert-light border small text-muted d-flex align-items-center gap-2 mb-4" style="border-radius: 12px;">
                <i class="bi bi-info-circle-fill text-secondary fs-5"></i>
                <span>Mata kuliah yang diarsipkan tidak tampil di daftar kelas aktif mahasiswa, namun seluruh data materi, tugas, nilai, dan catatan admin tetap tersimpan aman.</span>
            </div>

            <?php if (empty($archivedList)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-archive fs-1 d-block mb-2 opacity-50"></i>
                    <p class="small mb-0">Tidak ada mata kuliah di dalam arsip.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($archivedList as $c): ?>
                        <?php
                            $cid      = (int) ($c['course_id'] ?? 0);
                            $kodeUnik = (string) ($c['kode_unik'] ?? ('STK-' . str_pad((string) $cid, 4, '0', STR_PAD_LEFT)));
                            $hasCover = !empty($c['cover_image']) && is_file(FCPATH . 'uploads/courses/' . $c['cover_image']);
                            $coverUrl = $hasCover ? base_url('uploads/courses/' . $c['cover_image']) : '';
                        ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="dosen-course-card is-archived">
                                <div>
                                    <div class="course-cover-container">
                                        <div class="course-cover-wrap">
                                            <a href="<?= base_url('dosen/courses/' . $cid) ?>" class="w-100 h-100 d-flex align-items-center justify-content-center text-decoration-none text-reset">
                                                <?php if ($hasCover): ?>
                                                    <img src="<?= esc($coverUrl) ?>" alt="<?= esc($c['nama_mata_kuliah'] ?? 'Cover MK') ?>" class="cover-photo">
                                                <?php else: ?>
                                                    <i class="bi bi-archive text-secondary"></i>
                                                <?php endif; ?>
                                            </a>
                                        </div>

                                        <button type="button"
                                                class="popover-trigger-btn"
                                                data-popover-target="popover-mk-<?= $cid ?>"
                                                title="Opsi Mata Kuliah">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <div class="anchored-popover-menu" id="popover-mk-<?= $cid ?>">
                                            <form action="<?= base_url('dosen/courses/archive/' . $cid) ?>" method="post" class="m-0">
                                                <?= csrf_field() ?>
                                                <button type="submit"
                                                        class="popover-action-item text-unarchive"
                                                        onclick="return confirm('Aktifkan kembali mata kuliah ini ke daftar kelas aktif?')">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                    <span>Aktifkan Kembali</span>
                                                </button>
                                            </form>

                                            <div class="popover-divider"></div>

                                            <form action="<?= base_url('dosen/courses/duplicate/' . $cid) ?>" method="post" class="m-0">
                                                <?= csrf_field() ?>
                                                <button type="submit"
                                                        class="popover-action-item"
                                                        onclick="return confirm('Duplikat mata kuliah ini menjadi kelas aktif baru?')">
                                                    <i class="bi bi-copy text-secondary"></i>
                                                    <span>Duplikat Kelas</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <span class="badge bg-light text-secondary border" style="font-size: 0.74rem;">
                                            <i class="bi bi-key me-1"></i><?= esc($kodeUnik) ?>
                                        </span>

                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill" style="font-size: 0.68rem;">
                                            <i class="bi bi-archive me-1"></i>Diarsipkan
                                        </span>
                                    </div>

                                    <h6 class="fw-bold mb-1" style="font-size: 0.98rem; color: #475569;">
                                        <a href="<?= base_url('dosen/courses/' . $cid) ?>" class="text-decoration-none text-reset">
                                            <?= esc($c['nama_mata_kuliah'] ?? 'Mata Kuliah') ?>
                                        </a>
                                    </h6>
                                    <p class="text-muted small mb-3" style="font-size: 0.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?= esc($c['deskripsi'] ?? 'Kelas ini sedang dalam status arsip.') ?>
                                    </p>
                                </div>

                                <div class="d-flex align-items-center justify-content-between pt-2 border-top gap-2">
                                    <a href="<?= base_url('dosen/courses/' . $cid) ?>" class="btn btn-sm btn-outline-secondary flex-grow-1 rounded-3 fw-semibold" style="font-size: 0.78rem;">
                                        <i class="bi bi-eye me-1"></i> Lihat Riwayat Kelas
                                    </a>
                                    <form action="<?= base_url('dosen/courses/archive/' . $cid) ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-success rounded-3 px-2 fw-semibold"
                                                title="Aktifkan Kembali"
                                                style="font-size: 0.78rem;"
                                                onclick="return confirm('Aktifkan kembali mata kuliah ini?')">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER KANAN 1: BUAT MATA KULIAH BARU (WAJIB FOTO COVER)             -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerTambahMk" aria-labelledby="drawerTambahMkLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerTambahMkLabel">Buat Mata Kuliah Baru</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Kode unik kelas akan dibuat otomatis setelah disimpan</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form action="<?= base_url('dosen/courses/store') ?>" method="post" enctype="multipart/form-data" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="mb-3">
                    <label class="form-label">Foto Sampul Mata Kuliah <span class="text-danger">*</span></label>
                    <div class="drawer-photo-preview" id="addCoverPreview">
                        <div class="text-center">
                            <i class="bi bi-image fs-3 d-block mb-1"></i>
                            <span>Pratinjau foto akan tampil di sini</span>
                        </div>
                    </div>
                    <input type="file"
                           name="cover_image"
                           id="addCoverInput"
                           class="form-control"
                           accept="image/png,image/jpeg,image/webp"
                           required>
                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">
                        Wajib diisi (JPG, PNG, atau WEBP) agar tampilan kartu kelas menarik.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Mata Kuliah (Opsional)</label>
                    <input type="text" name="kode_mk" class="form-control" placeholder="Contoh: TRPL-301">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                    <input type="text" name="nama_mata_kuliah" class="form-control" placeholder="Contoh: Pemrograman Web Lanjut" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3" class="form-control" placeholder="Deskripsi mata kuliah..."></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 10px; min-height: 44px; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-plus-circle me-1"></i> Buat Kelas
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- SIDE DRAWER KANAN 2: EDIT MATA KULIAH + GANTI FOTO SAMPUL                 -->
<!-- ========================================================================= -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerEditMk" aria-labelledby="drawerEditMkLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerEditMkLabel">Edit Mata Kuliah</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Perbarui informasi atau ganti foto sampul kelas</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form id="formEditMk" action="" method="post" enctype="multipart/form-data" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="mb-3">
                    <label class="form-label">Ganti Foto Sampul (Opsional)</label>
                    <div class="drawer-photo-preview" id="editCoverPreview">
                        <span>Belum ada foto sampul</span>
                    </div>
                    <input type="file"
                           name="cover_image"
                           id="editCoverInput"
                           class="form-control"
                           accept="image/png,image/jpeg,image/webp">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Mata Kuliah</label>
                    <input type="text" name="kode_mk" id="editKodeMk" class="form-control" placeholder="Contoh: TRPL-301">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                    <input type="text" name="nama_mata_kuliah" id="editNamaMk" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi" id="editDeskripsiMk" rows="3" class="form-control"></textarea>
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
        const triggers = document.querySelectorAll('.popover-trigger-btn');
        const menus    = document.querySelectorAll('.anchored-popover-menu');
        const cards    = document.querySelectorAll('.dosen-course-card');

        function closeAllPopovers() {
            menus.forEach(m => m.classList.remove('show'));
            triggers.forEach(t => t.classList.remove('active'));
            cards.forEach(c => c.classList.remove('popover-open'));
        }

        triggers.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const targetId = this.getAttribute('data-popover-target');
                const targetEl = document.getElementById(targetId);
                const isOpen   = targetEl.classList.contains('show');

                closeAllPopovers();

                if (!isOpen) {
                    targetEl.classList.add('show');
                    this.classList.add('active');
                    const parentCard = this.closest('.dosen-course-card');
                    if (parentCard) {
                        parentCard.classList.add('popover-open');
                    }
                }
            });
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.anchored-popover-menu') && !e.target.closest('.popover-trigger-btn')) {
                closeAllPopovers();
            }
        });

        // Salin Kode Unik ke Clipboard saat diklik
        document.querySelectorAll('.btn-copy-code').forEach(el => {
            el.addEventListener('click', function () {
                const code = this.getAttribute('data-code');
                navigator.clipboard.writeText(code).then(() => {
                    const origHtml = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-check2-all text-success"></i> <span>Tersalin!</span>';
                    setTimeout(() => { this.innerHTML = origHtml; }, 1600);
                });
            });
        });

        // Preview Foto saat Tambah MK
        document.getElementById('addCoverInput').addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('addCoverPreview').innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                };
                reader.readAsDataURL(file);
            }
        });

        // Preview Foto saat Edit MK
        document.getElementById('editCoverInput').addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('editCoverPreview').innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                };
                reader.readAsDataURL(file);
            }
        });

        // Isi otomatis form Side Drawer Edit saat diklik
        document.querySelectorAll('.btn-edit-mk').forEach(btn => {
            btn.addEventListener('click', function () {
                closeAllPopovers();
                const id        = this.getAttribute('data-id');
                const kode      = this.getAttribute('data-kode');
                const nama      = this.getAttribute('data-nama');
                const deskripsi = this.getAttribute('data-deskripsi');
                const coverUrl  = this.getAttribute('data-cover');

                document.getElementById('formEditMk').action     = '<?= base_url('dosen/courses/update') ?>/' + id;
                document.getElementById('editKodeMk').value      = kode;
                document.getElementById('editNamaMk').value      = nama;
                document.getElementById('editDeskripsiMk').value = deskripsi;
                document.getElementById('editCoverInput').value  = '';

                const previewBox = document.getElementById('editCoverPreview');
                if (coverUrl) {
                    previewBox.innerHTML = '<img src="' + coverUrl + '" alt="Cover Saat Ini">';
                } else {
                    previewBox.innerHTML = '<span>Belum ada foto sampul (unggah baru di bawah)</span>';
                }
            });
        });
    });
</script>

<?= $this->endSection() ?>