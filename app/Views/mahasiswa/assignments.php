<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listAssignments = $assignments ?? [];
    $courseOptions   = [];
    foreach ($listAssignments as $item) {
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

    /* Kartu Tugas Clickable (Selaras dengan Ruang Kelas) */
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
    .mhs-task-main {
        display: flex;
        align-items: flex-start;
        gap: 0.9rem;
        min-width: 0;
        flex: 1 1 auto;
    }
    .mhs-task-icon-box {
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
    .mhs-task-body {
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
    .mhs-task-desc {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        max-width: 650px;
        line-height: 1.45;
    }
    .mhs-task-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }
    .btn-mhs-task-info,
    .btn-mhs-task-submit {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    /* =========================================================================
       FULL-SCREEN LMS VIEWER MODAL (SAMA PERSIS DENGAN HALAMAN DOSEN)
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
        background: #F8FAFC;
        padding: 0;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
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
            font-size: 16px !important;
            min-height: 44px;
        }
        .mhs-course-select {
            width: 100% !important;
            max-width: 100% !important;
            font-size: 16px !important;
            min-height: 44px;
        }
        #mhsAssignmentResetFilterBtn {
            width: 100%;
            justify-content: center;
        }
        #mhsAssignmentCounterText {
            font-size: 0.78rem !important;
            padding-top: 0.15rem;
        }

        /* Kartu Tugas Rapi di Mobile */
        .mhs-stream-card {
            flex-direction: column;
            align-items: stretch;
            padding: 1rem !important;
            gap: 0.85rem;
        }
        .mhs-task-main {
            gap: 0.75rem;
        }
        .mhs-task-icon-box {
            width: 42px;
            height: 42px;
            font-size: 1.15rem;
            border-radius: 10px;
        }
        .mhs-task-meta {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
            font-size: 0.76rem !important;
        }
        .mhs-meta-dot {
            display: none;
        }

        /* Tombol Aksi Terbagi 2 Kolom Sejajar di Mobile */
        .mhs-task-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            width: 100%;
            padding-top: 0.7rem;
            border-top: 1px dashed #E2E8F0;
        }
        .btn-mhs-task-info,
        .btn-mhs-task-submit {
            width: 100%;
            padding-left: 0.65rem !important;
            padding-right: 0.65rem !important;
            font-size: 0.8rem !important;
        }

        /* Header & Konten Full-Screen Modal di Mobile */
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
        #fsMhsTaskCourseBadge {
            display: none !important;
        }
        #fsMhsTaskHeaderTitle {
            font-size: 0.88rem;
        }
        .btn-modal-primary-pro {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            min-height: 38px;
        }
        #fsMhsTaskTitle {
            font-size: 1.25rem !important;
            line-height: 1.35;
        }
        #fsMhsTaskBottomActionBtn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <h4 class="page-sheet-title">Daftar Tugas &amp; Pengumpulan</h4>
            <p class="text-muted small mb-0">Ketuk kartu tugas untuk membaca instruksi lengkap dalam layar penuh atau mengumpulkan jawaban.</p>
        </div>
    </div>

    <?php if (empty($listAssignments)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-journal-check fs-1 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Belum ada tugas perkuliahan pada kelas yang Anda ikuti.</p>
        </div>
    <?php else: ?>
        <!-- TOOLBAR PENCARIAN & KATEGORI MATA KULIAH -->
        <div class="mhs-filter-toolbar">
            <div class="mhs-filter-controls">
                <div class="mhs-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="mhsAssignmentSearchInput"
                           class="form-control mhs-search-input"
                           placeholder="Cari judul tugas, instruksi, atau dosen...">
                </div>

                <select id="mhsAssignmentCourseFilter" class="form-select mhs-course-select">
                    <option value="all">Semua Mata Kuliah</option>
                    <?php foreach ($courseOptions as $cid => $cname): ?>
                        <option value="<?= esc($cid) ?>"><?= esc($cname) ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="button"
                        id="mhsAssignmentResetFilterBtn"
                        class="btn btn-sm btn-light border d-none fw-semibold px-3"
                        style="min-height: 42px; border-radius: 11px;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>

            <div class="text-muted small fw-semibold" id="mhsAssignmentCounterText">
                Menampilkan <?= count($listAssignments) ?> tugas
            </div>
        </div>

        <!-- DAFTAR TUGAS (CLICKABLE + FULL-SCREEN MODAL) -->
        <div class="d-flex flex-column gap-3" id="mhsAssignmentListContainer">
            <?php foreach ($listAssignments as $a): ?>
                <?php
                    $assignId    = (int) ($a['assignment_id'] ?? 0);
                    $courseId    = (string) ($a['course_id'] ?? '');
                    $namaMk      = (string) ($a['nama_mata_kuliah'] ?? 'Mata Kuliah');
                    $judulTugas  = (string) ($a['judul_tugas'] ?? 'Tugas Perkuliahan');
                    $deskripsiT  = trim((string) ($a['deskripsi'] ?? ''));
                    $namaDosen   = (string) ($a['nama_dosen'] ?? '-');
                    $isSubmitted = !empty($a['submission_id']);
                    $isGraded    = isset($a['nilai']) && $a['nilai'] !== null;
                    $rawDl       = (string) ($a['deadline'] ?? '');
                    $dlTime      = $rawDl !== '' ? strtotime($rawDl) : 0;
                    $isOverdue   = ($dlTime > 0 && time() > $dlTime && !$isSubmitted);
                    $dlFormatted = $dlTime > 0 ? date('d M Y, H:i', $dlTime) . ' WITA' : '-';
                    $detailUrl   = base_url('mahasiswa/assignments/detail/' . $assignId);
                    $courseUrl   = base_url('mahasiswa/courses/' . $courseId);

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

                    $searchHay = strtolower(
                        $judulTugas . ' ' .
                        $deskripsiT . ' ' .
                        $namaMk . ' ' .
                        $namaDosen
                    );
                ?>
                <div class="card-modern mhs-stream-card mhs-assignment-item open-mhs-assignment-fullscreen"
                     data-course="<?= esc($courseId) ?>"
                     data-search="<?= esc($searchHay) ?>"
                     data-matkul="<?= esc($namaMk) ?>"
                     data-course-url="<?= esc($courseUrl) ?>"
                     data-dosen="<?= esc($namaDosen) ?>"
                     data-judul="<?= esc($judulTugas) ?>"
                     data-deskripsi="<?= esc($deskripsiT) ?>"
                     data-deadline="<?= esc($dlFormatted) ?>"
                     data-status-label="<?= esc($statusLabel) ?>"
                     data-status-tone="<?= esc($statusTone) ?>"
                     data-submitted="<?= $isSubmitted ? '1' : '0' ?>"
                     data-detail-url="<?= esc($detailUrl) ?>">
                    <div class="mhs-task-main">
                        <div class="mhs-task-icon-box">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div class="mhs-task-body">
                            <div class="d-flex align-items-center flex-wrap gap-1 mb-1">
                                <a href="<?= $courseUrl ?>"
                                   onclick="event.stopPropagation();"
                                   class="badge bg-success-subtle text-success fw-bold text-decoration-none mhs-course-badge-link">
                                    <?= esc($namaMk) ?>
                                </a>
                                <?php if ($isGraded): ?>
                                    <span class="badge bg-primary-subtle text-primary fw-bold" style="font-size: 0.72rem;">
                                        Nilai: <?= esc($a['nilai']) ?>
                                    </span>
                                <?php elseif ($isSubmitted): ?>
                                    <span class="badge bg-success text-white fw-bold" style="font-size: 0.72rem;">
                                        <i class="bi bi-check-circle me-1"></i>Terkumpul
                                    </span>
                                <?php elseif ($isOverdue): ?>
                                    <span class="badge bg-danger text-white fw-bold" style="font-size: 0.72rem;">
                                        Melewati Tenggat
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis fw-bold" style="font-size: 0.72rem;">
                                        Belum Dikumpulkan
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h6 class="fw-bold mb-1" style="color: #0F172A; font-size: 0.96rem; line-height: 1.35;">
                                <?= esc($judulTugas) ?>
                            </h6>

                            <?php if ($deskripsiT !== ''): ?>
                                <p class="small text-muted mhs-task-desc mb-1">
                                    <?= esc($deskripsiT) ?>
                                </p>
                            <?php endif; ?>

                            <div class="small text-muted mhs-task-meta">
                                <span>Dosen: <strong><?= esc($namaDosen) ?></strong></span>
                                <span class="mhs-meta-dot">•</span>
                                <span>
                                    Tenggat:
                                    <strong class="<?= $isOverdue ? 'text-danger' : 'text-dark' ?>">
                                        <?= $dlFormatted ?>
                                    </strong>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mhs-task-actions">
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold px-3 btn-mhs-task-info">
                            <i class="bi bi-eye"></i>
                            <span>Instruksi</span>
                        </button>

                        <a href="<?= $detailUrl ?>"
                           onclick="event.stopPropagation();"
                           class="btn btn-stack btn-mhs-task-submit">
                            <i class="bi bi-upload"></i>
                            <span><?= $isSubmitted ? 'Revisi' : 'Kumpul' ?></span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="emptyMhsAssignmentFilter" class="text-center py-5 text-muted d-none">
            <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Tidak ditemukan tugas yang sesuai dengan pencarian atau mata kuliah yang dipilih.</p>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- FULL-SCREEN MODAL: DETAIL TUGAS MAHASISWA (SAMA PERSIS DENGAN DOSEN)      -->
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
                    <span class="badge bg-success flex-shrink-0 text-truncate" style="max-width: 220px;" id="fsMhsTaskCourseBadge">Mata Kuliah</span>
                    <h6 class="modal-title fw-bold mb-0 text-truncate" id="fsMhsTaskHeaderTitle">-</h6>
                </div>

                <div class="lms-header-right">
                    <a href="#" id="fsMhsTaskOpenCourseBtn" class="btn btn-sm btn-outline-light rounded-3 fw-semibold px-3 d-none d-md-inline-flex align-items-center gap-1" style="min-height: 42px;">
                        <i class="bi bi-journal-bookmark"></i> <span>Buka Kelas</span>
                    </a>
                    <a href="#" id="fsMhsTaskSubmitBtn" class="btn-modal-primary-pro">
                        <i class="bi bi-upload"></i> <span id="fsMhsTaskSubmitBtnText">Kumpul</span>
                    </a>
                </div>
            </div>

            <div class="modal-body">
                <div class="container py-3 py-md-4" style="max-width: 860px;">
                    <div class="bg-white border rounded-4 p-3 p-md-5 shadow-sm">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                            <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success fw-bold" id="fsMhsTaskStatusBadge">
                                Status
                            </span>
                            <span class="badge rounded-pill px-3 py-2 bg-light text-dark border fw-semibold" id="fsMhsTaskDeadlineBadge">
                                <i class="bi bi-clock me-1"></i> <span id="fsMhsTaskDeadlineText">-</span>
                            </span>
                        </div>

                        <h3 class="fw-bold mb-2" style="color: #0F172A;" id="fsMhsTaskTitle">-</h3>
                        <div class="text-muted small mb-4 pb-3 border-bottom">
                            Dosen Pengampu: <strong id="fsMhsTaskDosen">-</strong>
                        </div>

                        <label class="form-label small text-uppercase text-muted fw-bold mb-2">Instruksi &amp; Ketentuan Lengkap Tugas</label>
                        <div class="lms-rich-text-box mb-4" id="fsMhsTaskDescription">-</div>

                        <div class="d-flex justify-content-end">
                            <a href="#" id="fsMhsTaskBottomActionBtn" class="btn btn-stack px-4" style="min-height: 44px;">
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
    // 1. Filter & Pencarian Tugas Mahasiswa
    const searchInput  = document.getElementById('mhsAssignmentSearchInput');
    const courseSelect = document.getElementById('mhsAssignmentCourseFilter');
    const resetBtn     = document.getElementById('mhsAssignmentResetFilterBtn');
    const items        = Array.from(document.querySelectorAll('.mhs-assignment-item'));
    const emptyNotice  = document.getElementById('emptyMhsAssignmentFilter');
    const counterText  = document.getElementById('mhsAssignmentCounterText');

    function filterMhsAssignments() {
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
            counterText.textContent = 'Menampilkan ' + visibleCount + ' tugas';
        }
    }

    if (searchInput)  searchInput.addEventListener('input', filterMhsAssignments);
    if (courseSelect) courseSelect.addEventListener('change', filterMhsAssignments);
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (courseSelect) courseSelect.value = 'all';
            filterMhsAssignments();
        });
    }

    // 2. Full-Screen Modal Detail Tugas Mahasiswa (Sama Persis dengan Halaman Dosen)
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

    const modalTaskMhsEl = document.getElementById('modalFullTugasMahasiswa');
    const modalTaskMhs   = modalTaskMhsEl ? new bootstrap.Modal(modalTaskMhsEl) : null;

    document.querySelectorAll('.open-mhs-assignment-fullscreen').forEach(card => {
        card.addEventListener('click', function () {
            if (!modalTaskMhs) return;

            const matkul      = this.getAttribute('data-matkul') || 'Mata Kuliah';
            const courseUrl   = this.getAttribute('data-course-url') || '#';
            const dosen       = this.getAttribute('data-dosen') || '-';
            const judul       = this.getAttribute('data-judul') || '-';
            const deskripsi   = this.getAttribute('data-deskripsi') || '';
            const deadline    = this.getAttribute('data-deadline') || '-';
            const statusLabel = this.getAttribute('data-status-label') || 'Belum Dikumpulkan';
            const statusTone  = this.getAttribute('data-status-tone') || 'warning';
            const isSubmitted = this.getAttribute('data-submitted') === '1';
            const detailUrl   = this.getAttribute('data-detail-url') || '#';

            document.getElementById('fsMhsTaskCourseBadge').textContent  = matkul;
            document.getElementById('fsMhsTaskHeaderTitle').textContent  = judul;
            document.getElementById('fsMhsTaskTitle').textContent        = judul;
            document.getElementById('fsMhsTaskDosen').textContent        = dosen;
            document.getElementById('fsMhsTaskDeadlineText').textContent = 'Tenggat: ' + deadline;
            document.getElementById('fsMhsTaskDescription').innerHTML    = deskripsi !== ''
                ? formatRichTextWithLinks(deskripsi)
                : '<span class="text-muted">Belum ada instruksi tertulis tambahan pada penugasan ini.</span>';

            const statusBadge = document.getElementById('fsMhsTaskStatusBadge');
            statusBadge.textContent = statusLabel;
            statusBadge.className   = 'badge rounded-pill px-3 py-2 fw-bold bg-' + statusTone + '-subtle text-' + statusTone;

            const isMobile = window.innerWidth < 768;
            const topBtnText = isSubmitted ? (isMobile ? 'Revisi' : 'Detail & Revisi') : (isMobile ? 'Kumpul' : 'Kumpul Tugas');
            const bottomBtnText = isSubmitted ? 'Detail & Revisi Jawaban' : 'Kumpulkan Tugas Sekarang';

            document.getElementById('fsMhsTaskOpenCourseBtn').href       = courseUrl;
            document.getElementById('fsMhsTaskSubmitBtn').href           = detailUrl;
            document.getElementById('fsMhsTaskSubmitBtnText').textContent = topBtnText;
            document.getElementById('fsMhsTaskBottomActionBtn').href     = detailUrl;
            document.getElementById('fsMhsTaskBottomBtnText').textContent = bottomBtnText;

            modalTaskMhs.show();
        });
    });
});
</script>

<?= $this->endSection() ?>