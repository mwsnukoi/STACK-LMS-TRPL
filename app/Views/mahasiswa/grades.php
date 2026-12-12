<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listGrades     = $grades ?? [];
    $totalDinilai   = 0;
    $totalMenunggu  = 0;
    $sumNilai       = 0.0;
    $nilaiTertinggi = 0.0;
    $courseOptions  = [];

    foreach ($listGrades as $item) {
        $mk = trim((string) ($item['nama_mata_kuliah'] ?? 'Mata Kuliah'));
        if ($mk !== '' && !in_array($mk, $courseOptions, true)) {
            $courseOptions[] = $mk;
        }

        if (isset($item['nilai']) && $item['nilai'] !== null && $item['nilai'] !== '') {
            $numVal = (float) $item['nilai'];
            $totalDinilai++;
            $sumNilai += $numVal;
            if ($numVal > $nilaiTertinggi) {
                $nilaiTertinggi = $numVal;
            }
        } else {
            $totalMenunggu++;
        }
    }

    sort($courseOptions);
    $rataRata = $totalDinilai > 0 ? round($sumNilai / $totalDinilai, 1) : 0;
?>

<style>
    /* =========================================================================
       SUMMARY KPI CARDS (PERFORMA NILAI AKADEMIK)
       ========================================================================= */
    .grade-kpi-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 1rem 1.2rem;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        transition: all 0.2s ease;
    }
    .grade-kpi-card:hover {
        border-color: #CBD5E1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
    }
    .grade-kpi-card.is-primary {
        background: linear-gradient(135deg, #064435 0%, #07513F 55%, #0B8067 100%);
        border-color: transparent;
        color: #FFFFFF;
        box-shadow: 0 8px 20px rgba(7, 81, 63, 0.14);
    }
    .grade-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .grade-kpi-label {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
        line-height: 1.25;
    }
    .grade-kpi-value {
        font-size: 1.4rem;
        line-height: 1.2;
        font-weight: 800;
    }

    /* =========================================================================
       TOOLBAR PENCARIAN & FILTER MATA KULIAH
       ========================================================================= */
    .grade-filter-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 0.7rem 0.9rem;
        margin-bottom: 1.35rem;
    }
    .grade-filter-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.65rem;
        flex: 1 1 auto;
    }
    .grade-search-box {
        position: relative;
        flex: 1 1 250px;
        max-width: 360px;
    }
    .grade-search-box i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 0.88rem;
        pointer-events: none;
    }
    .grade-search-input {
        width: 100%;
        min-height: 40px;
        background: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 10px !important;
        padding: 0.4rem 0.9rem 0.4rem 2.3rem !important;
        font-size: 0.84rem !important;
        color: #1E293B !important;
    }
    .grade-search-input:focus {
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.1) !important;
    }
    .grade-filter-select {
        min-height: 40px;
        background-color: #FFFFFF !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 10px !important;
        padding: 0.4rem 2.1rem 0.4rem 0.85rem !important;
        font-size: 0.83rem !important;
        font-weight: 600;
        color: #1E293B !important;
        cursor: pointer;
    }
    .grade-filter-select:focus {
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.1) !important;
    }

    /* =========================================================================
       KARTU EVALUASI NILAI (GRID CARD PROPORSIONAL)
       ========================================================================= */
    .grade-grid-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        padding: 1.25rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.2s ease;
    }
    .grade-grid-card:hover {
        border-color: #0B8067;
        box-shadow: 0 10px 24px rgba(7, 81, 63, 0.07);
        transform: translateY(-2px);
    }

    .grade-course-badge {
        font-size: 0.69rem;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
    }

    /* Kotak Skor */
    .score-showcase-box {
        min-width: 76px;
        padding: 0.45rem 0.65rem;
        border-radius: 12px;
        text-align: center;
        flex-shrink: 0;
        border: 1px solid transparent;
    }
    .score-showcase-box .score-label {
        font-size: 0.58rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        opacity: 0.75;
    }
    .score-showcase-box .score-number {
        font-size: 1.3rem;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.02em;
        margin: 1px 0;
    }
    .score-showcase-box .score-max {
        font-size: 0.62rem;
        font-weight: 600;
        opacity: 0.7;
    }

    /* Variasi Warna Lembut */
    .tone-excellent {
        background: #ECFDF5;
        border-color: #A7F3D0;
        color: #065F46;
    }
    .tone-good {
        background: #EFF6FF;
        border-color: #BFDBFE;
        color: #1E40AF;
    }
    .tone-average {
        background: #FFFBEB;
        border-color: #FDE68A;
        color: #92400E;
    }
    .tone-low {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #991B1B;
    }
    .tone-pending {
        background: #F8FAFC;
        border-color: #E2E8F0;
        color: #64748B;
    }

    /* Progress Bar Tipis */
    .grade-progress-track {
        height: 4px;
        background: #F1F5F9;
        border-radius: 999px;
        overflow: hidden;
        margin: 0.85rem 0;
    }
    .grade-progress-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    /* Kotak Feedback / Catatan Dosen */
    .lecturer-feedback-bubble {
        background: #F8FAFC;
        border-left: 3px solid #0B8067;
        border-radius: 0 10px 10px 0;
        padding: 0.55rem 0.8rem;
        word-break: break-word;
    }
    .lecturer-feedback-bubble.is-empty {
        border-left-color: #CBD5E1;
    }
    .feedback-caption {
        font-size: 0.64rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748B;
        margin-bottom: 2px;
    }

    /* =========================================================================
       PERBAIKAN RESPONSIVE MOBILE (<= 767.98px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        /* KPI 2x2 Padat di Ponsel */
        .grade-kpi-card {
            padding: 0.85rem 0.9rem;
            border-radius: 14px;
            gap: 0.65rem;
        }
        .grade-kpi-icon {
            width: 36px;
            height: 36px;
            font-size: 1rem;
            border-radius: 10px;
        }
        .grade-kpi-label {
            font-size: 0.62rem;
        }
        .grade-kpi-value {
            font-size: 1.15rem;
        }

        /* Toolbar Filter Melebar Penuh di Ponsel */
        .grade-filter-toolbar {
            flex-direction: column;
            align-items: stretch;
            padding: 0.8rem;
            gap: 0.6rem;
        }
        .grade-filter-controls {
            flex-direction: column;
            align-items: stretch;
            width: 100%;
            gap: 0.55rem;
        }
        .grade-search-box {
            max-width: 100%;
            flex: 1 1 auto;
            width: 100%;
        }
        .grade-search-input {
            font-size: 16px !important; /* Mencegah auto-zoom di iOS/Android */
            min-height: 44px;
        }
        .grade-filter-select {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            font-size: 16px !important;
            min-height: 44px;
        }
        #mhsGradeResetBtn {
            width: 100%;
            min-height: 42px;
        }
        #mhsGradeCounterText {
            font-size: 0.78rem !important;
            padding-top: 0.15rem;
        }

        /* Kartu Nilai Rapi di Ponsel */
        .grade-grid-card {
            padding: 1rem;
            border-radius: 15px;
        }
        .score-showcase-box {
            min-width: 68px;
            padding: 0.4rem 0.55rem;
        }
        .score-showcase-box .score-number {
            font-size: 1.18rem;
        }
    }
</style>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <h3 class="page-sheet-title">Nilai &amp; Evaluasi Tugas</h3>
            <p class="text-muted small mb-0">Rekap nilai tugas yang telah dinilai beserta catatan evaluasi dari dosen pengampu.</p>
        </div>
    </div>

    <?php if (empty($listGrades)): ?>
        <div class="text-center py-5 text-muted">
            <h6 class="fw-bold text-dark mb-1">Belum Ada Rekap Nilai</h6>
            <p class="small mb-0">Nilai dan catatan evaluasi akan muncul di sini setelah dosen memeriksa tugas Anda.</p>
        </div>
    <?php else: ?>
        <!-- 1. RINGKASAN PERFORMA AKADEMIK (KPI CARDS: 2x2 DI MOBILE, 4 KOLOM DI DESKTOP) -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="grade-kpi-card is-primary">
                    <div class="grade-kpi-icon" style="background: rgba(255, 255, 255, 0.16); color: #FFFFFF;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div class="grade-kpi-label" style="opacity: 0.85;">
                            Rata-Rata
                        </div>
                        <div class="grade-kpi-value">
                            <?= $totalDinilai > 0 ? number_format($rataRata, 1) : '-' ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="grade-kpi-card">
                    <div class="grade-kpi-icon" style="background: #ECFDF5; color: #059669;">
                        <i class="bi bi-award"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div class="text-muted grade-kpi-label">
                            Tertinggi
                        </div>
                        <div class="text-dark grade-kpi-value">
                            <?= $totalDinilai > 0 ? rtrim(rtrim(number_format($nilaiTertinggi, 2), '0'), '.') : '-' ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="grade-kpi-card">
                    <div class="grade-kpi-icon" style="background: #EFF6FF; color: #2563EB;">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div class="text-muted grade-kpi-label">
                            Dinilai
                        </div>
                        <div class="text-dark grade-kpi-value">
                            <?= $totalDinilai ?> <span class="small fw-semibold text-muted" style="font-size: 0.72rem;">Tugas</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="grade-kpi-card">
                    <div class="grade-kpi-icon" style="background: #FEF3C7; color: #D97706;">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div class="text-muted grade-kpi-label">
                            Menunggu
                        </div>
                        <div class="text-dark grade-kpi-value">
                            <?= $totalMenunggu ?> <span class="small fw-semibold text-muted" style="font-size: 0.72rem;">Tugas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. TOOLBAR PENCARIAN & FILTER MATA KULIAH -->
        <div class="grade-filter-toolbar">
            <div class="grade-filter-controls">
                <div class="grade-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="mhsGradeSearchInput"
                           class="form-control grade-search-input"
                           placeholder="Cari tugas, mata kuliah, atau catatan...">
                </div>

                <select id="mhsGradeCourseFilter" class="form-select grade-filter-select" style="width: auto; max-width: 260px;">
                    <option value="all">Semua Mata Kuliah</option>
                    <?php foreach ($courseOptions as $mkName): ?>
                        <option value="<?= esc(strtolower($mkName)) ?>"><?= esc($mkName) ?></option>
                    <?php endforeach; ?>
                </select>

                <select id="mhsGradePredikatFilter" class="form-select grade-filter-select" style="width: auto; min-width: 170px;">
                    <option value="all">Semua Kategori</option>
                    <option value="excellent">Sangat Baik (≥ 85)</option>
                    <option value="good">Baik (75 – 84)</option>
                    <option value="average">Cukup (60 – 74)</option>
                    <option value="low">Perlu Perbaikan (&lt; 60)</option>
                </select>

                <button type="button"
                        id="mhsGradeResetBtn"
                        class="btn btn-sm btn-light border d-none fw-semibold px-3"
                        style="min-height: 40px; border-radius: 10px;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>

            <div class="text-muted fw-semibold" style="font-size: 0.78rem;" id="mhsGradeCounterText">
                Menampilkan <?= count($listGrades) ?> evaluasi
            </div>
        </div>

        <!-- 3. GRID KARTU EVALUASI NILAI (3 KOLOM DESKTOP, 2 TABLET, 1 MOBILE) -->
        <div class="row g-3" id="mhsGradeCardsContainer">
            <?php foreach ($listGrades as $g): ?>
                <?php
                    $namaMk      = (string) ($g['nama_mata_kuliah'] ?? 'Mata Kuliah');
                    $judulTugas  = (string) ($g['judul_tugas'] ?? 'Tugas Perkuliahan');
                    $waktuKumpul = !empty($g['tanggal_kumpul']) ? date('d M Y, H:i', strtotime($g['tanggal_kumpul'])) . ' WITA' : '-';
                    $catatan     = trim((string) ($g['catatan'] ?? ''));
                    $hasNilai    = isset($g['nilai']) && $g['nilai'] !== null && $g['nilai'] !== '';
                    $nilaiFloat  = $hasNilai ? (float) $g['nilai'] : 0.0;
                    $progressPct = $hasNilai ? max(0, min(100, $nilaiFloat)) : 0;

                    $toneClass    = 'tone-pending';
                    $predikatText = 'Menunggu';
                    $predikatKey  = 'pending';
                    $barColor     = '#94A3B8';

                    if ($hasNilai) {
                        if ($nilaiFloat >= 85) {
                            $toneClass    = 'tone-excellent';
                            $predikatText = 'A';
                            $predikatKey  = 'excellent';
                            $barColor     = '#10B981';
                        } elseif ($nilaiFloat >= 75) {
                            $toneClass    = 'tone-good';
                            $predikatText = 'B';
                            $predikatKey  = 'good';
                            $barColor     = '#3B82F6';
                        } elseif ($nilaiFloat >= 60) {
                            $toneClass    = 'tone-average';
                            $predikatText = 'C';
                            $predikatKey  = 'average';
                            $barColor     = '#F59E0B';
                        } else {
                            $toneClass    = 'tone-low';
                            $predikatText = 'D';
                            $predikatKey  = 'low';
                            $barColor     = '#EF4444';
                        }
                    }

                    $searchHay = strtolower($namaMk . ' ' . $judulTugas . ' ' . $catatan);
                ?>
                <div class="col-md-6 col-xl-4 mhs-grade-item"
                     data-course="<?= esc(strtolower($namaMk)) ?>"
                     data-predikat="<?= esc($predikatKey) ?>"
                     data-search="<?= esc($searchHay) ?>">
                    <div class="grade-grid-card">
                        <div>
                            <!-- BARIS ATAS: BADGE MATA KULIAH & KOTAK SKOR -->
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div style="min-width: 0; flex: 1 1 auto;">
                                    <div class="d-flex align-items-center flex-wrap gap-1 mb-2">
                                        <span class="badge bg-success-subtle text-success fw-semibold px-2 py-1 grade-course-badge" title="<?= esc($namaMk) ?>">
                                            <?= esc($namaMk) ?>
                                        </span>

                                        <span class="badge rounded-pill px-2 py-1 fw-bold <?= $toneClass ?>" style="font-size: 0.66rem;">
                                            <?= $hasNilai ? 'Mutu ' . $predikatText : $predikatText ?>
                                        </span>
                                    </div>

                                    <h6 class="fw-bold mb-1" style="color: #0F172A; font-size: 0.96rem; line-height: 1.35;">
                                        <?= esc($judulTugas) ?>
                                    </h6>
                                </div>

                                <div class="score-showcase-box <?= $toneClass ?>">
                                    <div class="score-label">Skor</div>
                                    <div class="score-number">
                                        <?= $hasNilai ? esc($g['nilai']) : '--' ?>
                                    </div>
                                    <div class="score-max">
                                        <?= $hasNilai ? '/ 100' : 'Proses' ?>
                                    </div>
                                </div>
                            </div>

                            <!-- WAKTU PENGUMPULAN -->
                            <div class="text-muted" style="font-size: 0.74rem;">
                                <i class="bi bi-calendar-check me-1"></i>Dikumpulkan <?= $waktuKumpul ?>
                            </div>

                            <!-- PROGRESS BAR TIPIS -->
                            <div class="grade-progress-track">
                                <div class="grade-progress-fill" style="width: <?= $progressPct ?>%; background-color: <?= $barColor ?>;"></div>
                            </div>
                        </div>

                        <!-- BAGIAN BAWAH: CATATAN DOSEN & TAUTAN DETAIL -->
                        <div>
                            <div class="lecturer-feedback-bubble <?= $catatan === '' ? 'is-empty' : '' ?>">
                                <div class="feedback-caption">Catatan Dosen</div>
                                <?php if ($catatan !== ''): ?>
                                    <p class="mb-0" style="color: #1E293B; font-size: 0.8rem; line-height: 1.45;">
                                        <?= esc($catatan) ?>
                                    </p>
                                <?php else: ?>
                                    <p class="text-muted fst-italic mb-0" style="font-size: 0.76rem;">
                                        Tidak ada catatan tambahan.
                                    </p>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($g['assignment_id'])): ?>
                                <div class="d-flex justify-content-end mt-2 pt-1">
                                    <a href="<?= base_url('mahasiswa/assignments/detail/' . $g['assignment_id']) ?>"
                                       class="text-decoration-none fw-semibold d-inline-flex align-items-center py-1"
                                       style="color: #07513F; font-size: 0.78rem;">
                                        Lihat detail tugas <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="emptyMhsGradeFilter" class="text-center py-5 text-muted d-none">
            <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Tidak ditemukan data nilai yang sesuai.</p>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput    = document.getElementById('mhsGradeSearchInput');
    const courseSelect   = document.getElementById('mhsGradeCourseFilter');
    const predikatSelect = document.getElementById('mhsGradePredikatFilter');
    const resetBtn       = document.getElementById('mhsGradeResetBtn');
    const items          = Array.from(document.querySelectorAll('.mhs-grade-item'));
    const emptyNotice    = document.getElementById('emptyMhsGradeFilter');
    const counterText    = document.getElementById('mhsGradeCounterText');

    function filterMhsGrades() {
        const keyword  = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const course   = courseSelect ? courseSelect.value : 'all';
        const predikat = predikatSelect ? predikatSelect.value : 'all';

        if (resetBtn) {
            resetBtn.classList.toggle('d-none', keyword === '' && course === 'all' && predikat === 'all');
        }

        let visibleCount = 0;
        items.forEach(item => {
            const itemCourse   = item.getAttribute('data-course') || '';
            const itemPredikat = item.getAttribute('data-predikat') || '';
            const itemSearch   = item.getAttribute('data-search') || '';

            const matchCourse   = course === 'all' || itemCourse === course;
            const matchPredikat = predikat === 'all' || itemPredikat === predikat;
            const matchSearch   = keyword === '' || itemSearch.includes(keyword);

            if (matchCourse && matchPredikat && matchSearch) {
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
            counterText.textContent = 'Menampilkan ' + visibleCount + ' evaluasi';
        }
    }

    if (searchInput)    searchInput.addEventListener('input', filterMhsGrades);
    if (courseSelect)   courseSelect.addEventListener('change', filterMhsGrades);
    if (predikatSelect) predikatSelect.addEventListener('change', filterMhsGrades);
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (courseSelect) courseSelect.value = 'all';
            if (predikatSelect) predikatSelect.value = 'all';
            filterMhsGrades();
        });
    }
});
</script>

<?= $this->endSection() ?>