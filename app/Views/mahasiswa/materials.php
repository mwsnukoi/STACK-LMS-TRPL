<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listMaterials = $materials ?? [];
    $courseOptions = [];
    foreach ($listMaterials as $item) {
        $cid   = (string) ($item['course_id'] ?? '');
        $cname = trim((string) ($item['nama_mata_kuliah'] ?? ''));
        if ($cid !== '' && $cname !== '' && !isset($courseOptions[$cid])) {
            $courseOptions[$cid] = $cname;
        }
    }
    asort($courseOptions);
?>

<style>
    .mhs-filter-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 0.75rem 0.95rem;
        margin-bottom: 1.25rem;
    }
    .mhs-filter-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.65rem;
        flex: 1 1 auto;
    }
    .mhs-search-box {
        position: relative;
        flex: 1 1 250px;
        max-width: 360px;
    }
    .mhs-search-box i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 0.92rem;
        pointer-events: none;
    }
    .mhs-search-input {
        width: 100%;
        min-height: 42px;
        background: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 11px !important;
        padding: 0.45rem 0.9rem 0.45rem 2.35rem !important;
        font-size: 0.85rem !important;
        color: #1E293B !important;
    }
    .mhs-search-input:focus {
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.12) !important;
    }
    .mhs-course-select {
        min-height: 42px;
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 11px !important;
        padding: 0.45rem 2.1rem 0.45rem 0.85rem !important;
        font-size: 0.84rem !important;
        font-weight: 600;
        color: #1E293B !important;
        cursor: pointer;
        width: auto;
        max-width: 260px;
    }
    .mhs-course-select:focus {
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.12) !important;
    }

    /* Kartu Materi Clickable (Selaras dengan Ruang Kelas) */
    .mhs-stream-card {
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }
    .mhs-stream-card:hover {
        border-color: #0B8067;
        background: #FAFFFE;
        box-shadow: 0 8px 20px rgba(7, 81, 63, 0.06);
        transform: translateY(-1px);
    }
    .mhs-material-main {
        display: flex;
        align-items: flex-start;
        gap: 0.9rem;
        min-width: 0;
        flex: 1 1 auto;
    }
    .mhs-material-icon-box {
        width: 48px;
        height: 48px;
        background: #E6F4F0;
        color: #07513F;
        font-size: 1.35rem;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mhs-material-body {
        min-width: 0;
        flex: 1 1 auto;
    }
    .mhs-course-badge-link {
        font-size: 0.72rem;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
    }
    .mhs-material-desc {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        max-width: 650px;
        line-height: 1.45;
    }
    .mhs-material-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }
    .btn-mhs-preview {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }
    .btn-mhs-download {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    /* =========================================================================
       FULL-SCREEN LMS VIEWER MODAL (IDENTIK DENGAN RUANG KELAS)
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
    }
    .lms-rich-text-box a {
        color: #07513F;
        font-weight: 700;
        text-decoration: underline;
    }

    @media (max-width: 991.98px) {
        .lms-fullscreen-modal .modal-body { overflow-y: auto; -webkit-overflow-scrolling: touch; }
        .lms-split-layout { display: flex; flex-direction: column; height: auto; min-height: 100%; }
        .lms-sidebar-pane { border-right: none; border-bottom: 1px solid #E2E8F0; overflow-y: visible; flex: 0 0 auto; }
        .lms-viewer-stage { flex: 1 0 auto; width: 100%; height: 78dvh; min-height: 480px; }
    }

    /* =========================================================================
       PERBAIKAN RESPONSIVE MOBILE (<= 767.98px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        .mhs-filter-toolbar {
            flex-direction: column;
            align-items: stretch;
            padding: 0.8rem;
            gap: 0.6rem;
        }
        .mhs-filter-controls {
            flex-direction: column;
            align-items: stretch;
            width: 100%;
            gap: 0.55rem;
        }
        .mhs-search-box {
            max-width: 100%;
            flex: 1 1 auto;
            width: 100%;
        }
        .mhs-search-input {
            font-size: 16px !important; /* Mencegah auto-zoom browser ponsel */
            min-height: 44px;
        }
        .mhs-course-select {
            width: 100% !important;
            max-width: 100% !important;
            font-size: 16px !important;
            min-height: 44px;
        }
        #mhsMaterialResetFilterBtn {
            width: 100%;
            justify-content: center;
        }
        #mhsMaterialCounterText {
            font-size: 0.78rem !important;
            padding-top: 0.15rem;
        }

        /* Kartu Materi Rapi & Proporsional di Mobile */
        .mhs-stream-card {
            flex-direction: column;
            align-items: stretch;
            padding: 1rem !important;
            gap: 0.85rem;
        }
        .mhs-material-main {
            gap: 0.75rem;
        }
        .mhs-material-icon-box {
            width: 42px;
            height: 42px;
            font-size: 1.15rem;
            border-radius: 10px;
        }
        .mhs-material-meta {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
            font-size: 0.76rem !important;
        }
        .mhs-meta-dot {
            display: none;
        }

        /* Tombol Aksi Terbagi 2 Kolom Sejajar di Mobile */
        .mhs-material-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            width: 100%;
            padding-top: 0.7rem;
            border-top: 1px dashed #E2E8F0;
        }
        .btn-mhs-preview,
        .btn-mhs-download {
            width: 100%;
            padding-left: 0.65rem !important;
            padding-right: 0.65rem !important;
            font-size: 0.8rem !important;
        }

        /* Header Full-Screen Modal Mobile */
        .lms-fullscreen-modal .modal-header {
            padding: 0.6rem 0.85rem;
            min-height: 58px;
            gap: 0.5rem;
        }
        .lms-header-left {
            gap: 0.5rem;
        }
        .btn-modal-back-pro {
            padding: 0.4rem 0.75rem;
            font-size: 0.8rem;
            min-height: 38px;
        }
        .lms-header-divider,
        #fsMhsMatCourseBadge {
            display: none !important;
        }
        #fsMhsMatHeaderTitle {
            font-size: 0.88rem;
        }
        .btn-modal-primary-pro {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            min-height: 38px;
        }
        .lms-sidebar-pane {
            padding: 1rem;
        }
    }
</style>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <h4 class="page-sheet-title">Modul Materi Perkuliahan</h4>
            <p class="text-muted small mb-0">Seluruh materi pembelajaran dari mata kuliah yang Anda ikuti. Ketuk materi untuk membaca pratinjau langsung atau mengunduh berkas.</p>
        </div>
    </div>

    <?php if (empty($listMaterials)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-file-earmark-pdf fs-1 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Belum ada materi perkuliahan yang diunggah dosen pada kelas Anda.</p>
        </div>
    <?php else: ?>
        <!-- TOOLBAR PENCARIAN & KATEGORI MATA KULIAH -->
        <div class="mhs-filter-toolbar">
            <div class="mhs-filter-controls">
                <div class="mhs-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="mhsMaterialSearchInput"
                           class="form-control mhs-search-input"
                           placeholder="Cari judul materi, deskripsi, atau dosen...">
                </div>

                <select id="mhsMaterialCourseFilter" class="form-select mhs-course-select">
                    <option value="all">Semua Mata Kuliah</option>
                    <?php foreach ($courseOptions as $cid => $cname): ?>
                        <option value="<?= esc($cid) ?>"><?= esc($cname) ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="button"
                        id="mhsMaterialResetFilterBtn"
                        class="btn btn-sm btn-light border d-none fw-semibold px-3"
                        style="min-height: 42px; border-radius: 11px;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>

            <div class="text-muted small fw-semibold" id="mhsMaterialCounterText">
                Menampilkan <?= count($listMaterials) ?> materi
            </div>
        </div>

        <!-- DAFTAR MATERI (CLICKABLE + FULL-SCREEN READER) -->
        <div class="d-flex flex-column gap-3" id="mhsMaterialListContainer">
            <?php foreach ($listMaterials as $m): ?>
                <?php
                    $matId       = (int) ($m['material_id'] ?? 0);
                    $sudahUnduh  = !empty($m['sudah_unduh']);
                    $courseId    = (string) ($m['course_id'] ?? '');
                    $namaMk      = (string) ($m['nama_mata_kuliah'] ?? 'Mata Kuliah');
                    $judulMateri = (string) ($m['judul_materi'] ?? 'Materi Perkuliahan');
                    $deskMateri  = trim((string) ($m['deskripsi'] ?? ''));
                    $fileMateri  = (string) ($m['file_materi'] ?? '');
                    $ext         = strtolower(pathinfo($fileMateri, PATHINFO_EXTENSION));
                    $namaDosen   = (string) ($m['nama_dosen'] ?? '-');
                    $tglUpload   = !empty($m['tanggal_upload']) ? date('d M Y, H:i', strtotime($m['tanggal_upload'])) . ' WITA' : '-';
                    $previewUrl  = base_url('mahasiswa/materials/preview/' . $matId);
                    $downloadUrl = base_url('mahasiswa/materials/download/' . $matId);
                    $courseUrl   = base_url('mahasiswa/courses/' . $courseId);

                    $searchHay   = strtolower(
                        $judulMateri . ' ' .
                        $deskMateri . ' ' .
                        $namaMk . ' ' .
                        $namaDosen
                    );
                ?>
                <div class="card-modern mhs-stream-card mhs-material-item open-mhs-material-fullscreen"
                     data-course="<?= esc($courseId) ?>"
                     data-search="<?= esc($searchHay) ?>"
                     data-matkul="<?= esc($namaMk) ?>"
                     data-course-url="<?= esc($courseUrl) ?>"
                     data-judul="<?= esc($judulMateri) ?>"
                     data-deskripsi="<?= esc($deskMateri) ?>"
                     data-file="<?= esc($fileMateri) ?>"
                     data-ext="<?= esc($ext) ?>"
                     data-dosen="<?= esc($namaDosen) ?>"
                     data-tanggal="<?= esc($tglUpload) ?>"
                     data-preview-url="<?= esc($previewUrl) ?>"
                     data-download-url="<?= esc($downloadUrl) ?>">
                    <div class="mhs-material-main">
                        <div class="mhs-material-icon-box">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <div class="mhs-material-body">
                            <div class="d-flex align-items-center flex-wrap gap-1 mb-1">
                                <a href="<?= $courseUrl ?>"
                                   onclick="event.stopPropagation();"
                                   class="badge bg-success-subtle text-success fw-bold text-decoration-none mhs-course-badge-link">
                                    <?= esc($namaMk) ?>
                                </a>
                                <?php if ($ext !== ''): ?>
                                    <span class="badge bg-light text-secondary border text-uppercase fw-bold" style="font-size: 0.68rem;">
                                        <?= esc($ext) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($sudahUnduh): ?>
                                    <span class="badge bg-secondary-subtle text-secondary fw-semibold" style="font-size: 0.7rem;">
                                        <i class="bi bi-check2-all me-1"></i>Sudah Diunduh
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-info-subtle text-info-emphasis fw-bold" style="font-size: 0.7rem;">
                                        Baru
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h6 class="fw-bold mb-1" style="color: #0F172A; font-size: 0.96rem; line-height: 1.35;">
                                <?= esc($judulMateri) ?>
                            </h6>

                            <?php if ($deskMateri !== ''): ?>
                                <p class="small text-muted mhs-material-desc mb-1">
                                    <?= esc($deskMateri) ?>
                                </p>
                            <?php endif; ?>

                            <div class="small text-muted mhs-material-meta">
                                <span>Dosen: <strong><?= esc($namaDosen) ?></strong></span>
                                <span class="mhs-meta-dot">•</span>
                                <span>Diunggah: <?= $tglUpload ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="mhs-material-actions">
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold px-3 btn-mhs-preview">
                            <i class="bi bi-eye"></i>
                            <span>Pratinjau</span>
                        </button>

                        <a href="<?= $downloadUrl ?>"
                           onclick="event.stopPropagation();"
                           class="btn btn-stack btn-mhs-download">
                            <i class="bi bi-download"></i>
                            <span>Unduh</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="emptyMhsMaterialFilter" class="text-center py-5 text-muted d-none">
            <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Tidak ditemukan materi yang sesuai dengan pencarian atau mata kuliah yang dipilih.</p>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- FULL-SCREEN MODAL: LMS READER MATERI MAHASISWA (SELARAS DENGAN MATKUL)    -->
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
                    <span class="badge bg-success flex-shrink-0 text-truncate" style="max-width: 220px;" id="fsMhsMatCourseBadge">Mata Kuliah</span>
                    <h6 class="modal-title fw-bold mb-0 text-truncate" id="fsMhsMatHeaderTitle">-</h6>
                </div>

                <div class="lms-header-right">
                    <a href="#" id="fsMhsMatOpenCourseBtn" class="btn btn-sm btn-outline-light rounded-3 fw-semibold px-3 d-none d-md-inline-flex align-items-center gap-1" style="min-height: 42px;">
                        <i class="bi bi-journal-bookmark"></i> <span>Buka Kelas</span>
                    </a>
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
                                <div class="mb-1"><i class="bi bi-person-badge me-1"></i>Dosen: <strong id="fsMhsMatDosen">-</strong></div>
                                <div><i class="bi bi-calendar3 me-1"></i>Dipublikasikan pada <span id="fsMhsMatDate">-</span></div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small text-uppercase text-muted fw-bold mb-2">Deskripsi, Catatan &amp; Tautan</label>
                                <div class="lms-rich-text-box" id="fsMhsMatDescription">-</div>
                            </div>

                            <div id="fsMhsMatYoutubeEmbedWrap" class="mb-4 d-none">
                                <label class="form-label small text-uppercase text-muted fw-bold mb-2">Video Tautan Tersemat</label>
                                <div class="ratio ratio-16x9 rounded-4 overflow-hidden border">
                                    <iframe id="fsMhsMatYoutubeIframe" src="" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>

                        <div class="small text-muted border-top pt-3">
                            Anda dapat membaca dokumen/menonton video langsung di layar penuh atau mengunduhnya untuk dipelajari secara luring.
                        </div>
                    </div>

                    <div class="lms-viewer-stage" id="fsMhsMatViewerStage"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Filter & Pencarian Materi Mahasiswa
    const searchInput  = document.getElementById('mhsMaterialSearchInput');
    const courseSelect = document.getElementById('mhsMaterialCourseFilter');
    const resetBtn     = document.getElementById('mhsMaterialResetFilterBtn');
    const items        = Array.from(document.querySelectorAll('.mhs-material-item'));
    const emptyNotice  = document.getElementById('emptyMhsMaterialFilter');
    const counterText  = document.getElementById('mhsMaterialCounterText');

    function filterMhsMaterials() {
        const keyword  = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const courseId = courseSelect ? courseSelect.value : 'all';

        if (resetBtn) {
            resetBtn.classList.toggle('d-none', keyword === '' && courseId === 'all');
        }

        let visibleCount = 0;
        items.forEach(item => {
            const itemCourse = item.getAttribute('data-course') || '';
            const itemSearch = item.getAttribute('data-search') || '';

            const matchCourse = courseId === 'all' || itemCourse === courseId;
            const matchSearch = keyword === '' || itemSearch.includes(keyword);

            if (matchCourse && matchSearch) {
                item.classList.remove('d-none');
                visibleCount++;
            } else {
                item.classList.add('d-none');
            }
        });

        if (emptyNotice) {
            emptyNotice.classList.toggle('d-none', visibleCount > 0);
        }
        if (counterText) {
            counterText.textContent = 'Menampilkan ' + visibleCount + ' materi';
        }
    }

    if (searchInput)  searchInput.addEventListener('input', filterMhsMaterials);
    if (courseSelect) courseSelect.addEventListener('change', filterMhsMaterials);
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (courseSelect) courseSelect.value = 'all';
            filterMhsMaterials();
        });
    }

    // 2. Full-Screen LMS Reader Materi (Selaras dengan Ruang Kelas)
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

            const matkul     = this.getAttribute('data-matkul') || 'Mata Kuliah';
            const courseUrl  = this.getAttribute('data-course-url') || '#';
            const judul      = this.getAttribute('data-judul') || '-';
            const deskripsi  = this.getAttribute('data-deskripsi') || '';
            const fileName   = this.getAttribute('data-file') || '';
            const ext        = (this.getAttribute('data-ext') || '').toLowerCase();
            const dosen      = this.getAttribute('data-dosen') || '-';
            const tanggal    = this.getAttribute('data-tanggal') || '-';
            const previewUrl = this.getAttribute('data-preview-url') || '';
            const dlUrl      = this.getAttribute('data-download-url') || '#';

            document.getElementById('fsMhsMatCourseBadge').textContent = matkul;
            document.getElementById('fsMhsMatHeaderTitle').textContent = judul;
            document.getElementById('fsMhsMatTitle').textContent       = judul;
            document.getElementById('fsMhsMatDosen').textContent       = dosen;
            document.getElementById('fsMhsMatDate').textContent        = tanggal;
            document.getElementById('fsMhsMatDownloadBtn').href        = dlUrl;
            document.getElementById('fsMhsMatOpenCourseBtn').href      = courseUrl;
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
                        <div class="mb-3" style="font-size: 3.5rem; color: #34D399;">
                            <i class="bi bi-file-earmark-richtext"></i>
                        </div>
                        <h5 class="fw-bold mb-2">${fileName || 'Berkas Materi'}</h5>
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
});
</script>

<?= $this->endSection() ?>