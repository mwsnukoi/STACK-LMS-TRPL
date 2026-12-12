<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $namaDosen = (string) (session()->get('nama') ?? 'Dosen');

    // Mempertahankan kompatibilitas variabel dari DashboardController untuk role Dosen
    $daftarMk          = $courses ?? ($my_courses ?? []);
    $daftarMateri      = $materials ?? ($recent_materials ?? []);
    $daftarTugas       = $assignments ?? ($active_assignments ?? []);
    $daftarPengumpulan = $recent_submissions ?? ($submissions ?? []);

    $totalMk           = (int) ($total_courses ?? count($daftarMk));
    $totalMateri       = (int) ($total_materials ?? count($daftarMateri));
    $totalTugas        = (int) ($total_assignments ?? count($daftarTugas));

    // Hitung pengumpulan tugas yang belum dinilai
    $perluDinilai = 0;
    if (isset($pending_grading)) {
        $perluDinilai = (int) $pending_grading;
    } else {
        foreach ($daftarPengumpulan as $sub) {
            if (($sub['status'] ?? '') !== 'Dinilai' && empty($sub['nilai'])) {
                $perluDinilai++;
            }
        }
    }

    // Urutkan kelas diampu berdasarkan interaksi terbaru (materi, tugas, pengumpulan masuk, atau update kelas)
    $daftarMkTerurut = $daftarMk;
    if (count($daftarMkTerurut) > 1) {
        $dbSort   = \Config\Database::connect();
        $lastHits = [];

        foreach ($daftarMkTerurut as $item) {
            $cid = (int) ($item['course_id'] ?? 0);
            $ts  = 0;
            foreach (['last_interaction', 'updated_at', 'created_at'] as $col) {
                if (!empty($item[$col])) {
                    $ts = max($ts, (int) strtotime((string) $item[$col]));
                }
            }
            $lastHits[$cid] = $ts;
        }

        $courseIds = array_values(array_filter(array_keys($lastHits)));
        if (!empty($courseIds)) {
            if ($dbSort->tableExists('materials')) {
                $matRows = $dbSort->table('materials')
                    ->select('course_id, MAX(tanggal_upload) AS last_ts')
                    ->whereIn('course_id', $courseIds)
                    ->groupBy('course_id')
                    ->get()->getResultArray();
                foreach ($matRows as $r) {
                    $cid = (int) ($r['course_id'] ?? 0);
                    if (!empty($r['last_ts'])) {
                        $lastHits[$cid] = max($lastHits[$cid] ?? 0, (int) strtotime((string) $r['last_ts']));
                    }
                }
            }

            if ($dbSort->tableExists('assignments')) {
                $asgFields = $dbSort->getFieldNames('assignments');
                $asgCol    = in_array('created_at', $asgFields, true)
                    ? 'created_at'
                    : (in_array('deadline', $asgFields, true) ? 'deadline' : '');
                if ($asgCol !== '') {
                    $asgRows = $dbSort->table('assignments')
                        ->select("course_id, MAX({$asgCol}) AS last_ts")
                        ->whereIn('course_id', $courseIds)
                        ->groupBy('course_id')
                        ->get()->getResultArray();
                    foreach ($asgRows as $r) {
                        $cid = (int) ($r['course_id'] ?? 0);
                        if (!empty($r['last_ts'])) {
                            $lastHits[$cid] = max($lastHits[$cid] ?? 0, (int) strtotime((string) $r['last_ts']));
                        }
                    }
                }

                if ($dbSort->tableExists('submissions')) {
                    $subRows = $dbSort->table('submissions')
                        ->select('assignments.course_id, MAX(submissions.tanggal_kumpul) AS last_ts')
                        ->join('assignments', 'assignments.assignment_id = submissions.assignment_id')
                        ->whereIn('assignments.course_id', $courseIds)
                        ->groupBy('assignments.course_id')
                        ->get()->getResultArray();
                    foreach ($subRows as $r) {
                        $cid = (int) ($r['course_id'] ?? 0);
                        if (!empty($r['last_ts'])) {
                            $lastHits[$cid] = max($lastHits[$cid] ?? 0, (int) strtotime((string) $r['last_ts']));
                        }
                    }
                }
            }
        }

        usort($daftarMkTerurut, static function (array $a, array $b) use ($lastHits): int {
            $idA = (int) ($a['course_id'] ?? 0);
            $idB = (int) ($b['course_id'] ?? 0);
            $cmp = ($lastHits[$idB] ?? 0) <=> ($lastHits[$idA] ?? 0);
            return $cmp !== 0 ? $cmp : ($idB <=> $idA);
        });
    }

    // Tampilkan maksimal 2 kelas diampu dengan interaksi terakhir di Dashboard
    $daftarMkTampil = array_slice($daftarMkTerurut, 0, 2);
    $sisaMk         = max(0, count($daftarMkTerurut) - count($daftarMkTampil));
?>

<style>
    /* =========================================================================
       1. BANNER HERO HIJAU STACK + FOTO TIM MENYATU DENGAN BACKGROUND
       ========================================================================= */
    .stack-hero-banner {
        background: linear-gradient(135deg, #07513F 0%, #0A6C54 60%, #0E8A6C 100%);
        border-radius: 20px;
        padding: 1.85rem 2.15rem 0 2.15rem;
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.6rem;
        box-shadow: 0 12px 28px rgba(7, 81, 63, 0.16);
    }

    .stack-hero-banner::before {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        top: -90px;
        right: 16%;
        pointer-events: none;
    }

    .hero-text-col {
        padding-bottom: 1.85rem;
    }

    .hero-photo-col {
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        position: relative;
    }

    .hero-founders-img {
        max-height: 205px;
        width: auto;
        object-fit: contain;
        display: block;
        -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 66%, rgba(0, 0, 0, 0) 100%);
        mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 66%, rgba(0, 0, 0, 0) 100%);
    }

    @media (max-width: 991.98px) {
        .hero-photo-col {
            justify-content: center;
        }
    }

    /* =========================================================================
       2. TATA LETAK DUA KOLOM UTAMA (IDENTIK DENGAN DASHBOARD MAHASISWA)
       ========================================================================= */
    .dash-wrapper {
        display: grid;
        grid-template-columns: 1fr 330px;
        gap: 1.5rem;
        align-items: start;
    }

    @media (max-width: 1199.98px) {
        .dash-wrapper {
            grid-template-columns: 1fr;
        }
    }

    /* Kartu Statistik Ringkas Atas */
    .stat-mini-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 1.1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        transition: all 0.2s;
        height: 100%;
    }

    .stat-mini-card:hover {
        border-color: #07513F;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(7, 81, 63, 0.06);
    }

    .stat-mini-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    /* Panel Section Putih */
    .dash-panel {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        padding: 1.4rem 1.5rem;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.025);
        margin-bottom: 1.4rem;
    }

    .dash-panel-title {
        font-size: 1.02rem;
        font-weight: 700;
        color: #1E293B;
        margin: 0;
    }

    /* =========================================================================
       3. KARTU MATA KULIAH DIAMPU (SERAGAM DENGAN DASHBOARD MAHASISWA)
       ========================================================================= */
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
        transition: all 0.22s ease;
    }

    .dosen-course-card:hover {
        border-color: #07513F;
        box-shadow: 0 12px 26px rgba(7, 81, 63, 0.08);
        transform: translateY(-2px);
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
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .course-cover-wrap img.cover-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .kode-unik-box {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #F8FAFC;
        border: 1px dashed #94A3B8;
        border-radius: 9px;
        padding: 0.3rem 0.65rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #07513F;
    }

    .dosen-mini-badge {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #E6F4F0;
        color: #07513F;
        font-size: 0.72rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* =========================================================================
       4. KALENDER BULANAN DI KOLOM KANAN
       ========================================================================= */
    .mini-calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
        text-align: center;
        font-size: 0.78rem;
    }

    .cal-day-name {
        font-weight: 700;
        color: #94A3B8;
        padding-bottom: 6px;
        font-size: 0.7rem;
        text-transform: uppercase;
    }

    .cal-date {
        aspect-ratio: 1 / 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #334155;
        font-weight: 500;
        position: relative;
    }

    .cal-date.today {
        background-color: #07513F;
        color: #FFFFFF;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(7, 81, 63, 0.25);
    }

    .cal-date.has-deadline::after {
        content: '';
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background-color: #EF4444;
        position: absolute;
        bottom: 4px;
    }

    .cal-date.today.has-deadline::after {
        background-color: #FFFFFF;
    }
</style>

<!-- ========================================================================= -->
<!-- BAGIAN 1: BANNER HIJAU STACK + FOTO TIM MENYATU DENGAN BACKGROUND         -->
<!-- ========================================================================= -->
<div class="stack-hero-banner">
    <div class="row align-items-end g-0">
        <div class="col-lg-8 hero-text-col">
            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 px-3 py-1 rounded-pill mb-2" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                <i class="bi bi-person-workspace me-1"></i> PORTAL DOSEN • PROGRAM STUDI TRPL
            </span>
            <h2 class="fw-extrabold mb-2" style="letter-spacing: -0.02em;">
                Selamat Datang, <?= esc($namaDosen) ?>!
            </h2>
            <p class="mb-3 text-white-50" style="max-width: 560px; font-size: 0.9rem; line-height: 1.55;">
                Kelola bahan ajar, terbitkan penugasan perkuliahan, dan evaluasi hasil belajar mahasiswa secara terintegrasi melalui <strong>STACK</strong>.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('dosen/materials') ?>" class="btn btn-light fw-semibold btn-sm px-3 py-2 rounded-3" style="color: #07513F;">
                    <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Materi
                </a>
                <a href="<?= base_url('dosen/grading') ?>" class="btn btn-outline-light btn-sm px-3 py-2 rounded-3">
                    <i class="bi bi-check2-square me-1"></i> Penilaian Tugas
                </a>
            </div>
        </div>
        <div class="col-lg-4 hero-photo-col">
            <img src="<?= base_url('assets/img/founders-stack.png') ?>"
                 alt="Tim Pengembang STACK"
                 class="img-fluid hero-founders-img">
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- TATA LETAK DUA KOLOM DI BAWAH BANNER                                      -->
<!-- ========================================================================= -->
<div class="dash-wrapper">
    <!-- KOLOM KIRI: STATISTIK RINGKAS & 2 KELAS TERAKHIR BERINTERAKSI -->
    <div>
        <!-- BAGIAN 2: 4 KARTU STATISTIK RINGKAS -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-mini-card">
                    <div class="stat-mini-icon" style="background: #E6F4F0; color: #07513F;">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <div>
                        <div class="fw-extrabold fs-5 lh-1 mb-1"><?= $totalMk ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;">Kelas Diampu</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-mini-card">
                    <div class="stat-mini-icon" style="background: #E0F2FE; color: #0369A1;">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <div>
                        <div class="fw-extrabold fs-5 lh-1 mb-1"><?= $totalMateri ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;">Modul Materi</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-mini-card">
                    <div class="stat-mini-icon" style="background: #FEF3C7; color: #B45309;">
                        <i class="bi bi-clipboard-check-fill"></i>
                    </div>
                    <div>
                        <div class="fw-extrabold fs-5 lh-1 mb-1"><?= $totalTugas ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;">Tugas Aktif</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-mini-card">
                    <div class="stat-mini-icon" style="background: #FEE2E2; color: #B91C1C;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="fw-extrabold fs-5 lh-1 mb-1"><?= $perluDinilai ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;">Perlu Dinilai</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BAGIAN 3: KELAS TERAKHIR BERINTERAKSI (MAKSIMAL 2 KARTU) -->
        <div class="dash-panel mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="dash-panel-title">Aktivitas Kelas Terakhir</h5>
                    <small class="text-muted" style="font-size: 0.76rem;">Menampilkan maksimal 2 kelas diampu dengan interaksi terbaru</small>
                </div>
                <a href="<?= base_url('dosen/courses') ?>" class="link-action">
                    <?= $sisaMk > 0 ? 'Semua Kelas (+' . $sisaMk . ')' : 'Semua Kelas' ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <?php if (empty($daftarMkTampil)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-journal-plus fs-1 d-block mb-2 opacity-50"></i>
                    <p class="mb-2">Anda belum memiliki kelas mata kuliah yang diampu.</p>
                    <a href="<?= base_url('dosen/courses') ?>" class="btn btn-sm btn-stack rounded-3 px-3">
                        <i class="bi bi-plus-lg me-1"></i> Kelola Kelas Mata Kuliah
                    </a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($daftarMkTampil as $c): ?>
                        <?php
                            $cid          = (int) ($c['course_id'] ?? 0);
                            $inisialDosen = strtoupper(substr($namaDosen, 0, 1));
                            $kodeUnik     = (string) ($c['kode_unik'] ?? ('STK-' . str_pad((string) $cid, 4, '0', STR_PAD_LEFT)));
                            $hasCover     = !empty($c['cover_image']) && is_file(FCPATH . 'uploads/courses/' . $c['cover_image']);
                            $isArchived   = ((string) ($c['status'] ?? 'Aktif')) === 'Arsip';
                            $courseUrl    = base_url('dosen/courses/' . $cid);
                        ?>
                        <div class="col-md-6">
                            <div class="dosen-course-card">
                                <div>
                                    <!-- Foto Sampul Kelas -->
                                    <a href="<?= $courseUrl ?>" class="text-decoration-none text-reset d-block">
                                        <div class="course-cover-wrap">
                                            <?php if ($hasCover): ?>
                                                <img src="<?= esc(base_url('uploads/courses/' . $c['cover_image'])) ?>"
                                                     alt="<?= esc($c['nama_mata_kuliah'] ?? 'Cover MK') ?>"
                                                     class="cover-photo">
                                            <?php else: ?>
                                                <i class="bi bi-journal-code"></i>
                                            <?php endif; ?>
                                        </div>
                                    </a>

                                    <!-- Kode Unik Kelas & Status -->
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <div class="kode-unik-box" title="Kode Unik Kelas untuk Mahasiswa">
                                            <i class="bi bi-key-fill"></i>
                                            <span><?= esc($kodeUnik) ?></span>
                                        </div>
                                        <?php if ($isArchived): ?>
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill" style="font-size: 0.68rem;">
                                                Diarsipkan
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 0.68rem;">
                                                Aktif
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Judul & Deskripsi -->
                                    <h6 class="fw-bold mb-1" style="font-size: 0.98rem; color: #1E293B;">
                                        <a href="<?= $courseUrl ?>" class="text-decoration-none text-reset">
                                            <?= esc($c['nama_mata_kuliah'] ?? 'Mata Kuliah') ?>
                                        </a>
                                    </h6>
                                    <p class="text-muted small mb-3" style="font-size: 0.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?= esc($c['deskripsi'] ?? 'Ruang belajar digital untuk mengelola materi perkuliahan, tugas, dan evaluasi mahasiswa.') ?>
                                    </p>
                                </div>

                                <!-- Footer Kartu: Dosen Pengampu & Tombol Masuk -->
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top gap-2">
                                    <div class="d-flex align-items-center gap-2 text-truncate">
                                        <span class="dosen-mini-badge"><?= esc($inisialDosen) ?></span>
                                        <small class="text-muted fw-medium text-truncate" style="font-size: 0.78rem;" title="<?= esc($namaDosen) ?>">
                                            <?= esc($namaDosen) ?>
                                        </small>
                                    </div>
                                    <a href="<?= $courseUrl ?>" class="btn btn-sm btn-stack rounded-3 px-3 flex-shrink-0" style="font-size: 0.78rem;">
                                        Masuk <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- KOLOM KANAN: KALENDER BULANAN (IDENTIK DENGAN DASHBOARD MAHASISWA) -->
    <div>
        <div class="dash-panel mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="dash-panel-title" id="calMonthTitle"><?= date('F Y') ?></h6>
                <div class="d-flex gap-1">
                    <button type="button" class="btn btn-sm btn-light border px-2 py-0" id="calPrevBtn" title="Bulan Sebelumnya">
                        <i class="bi bi-chevron-left small"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-light border px-2 py-0" id="calNextBtn" title="Bulan Berikutnya">
                        <i class="bi bi-chevron-right small"></i>
                    </button>
                </div>
            </div>

            <div class="mini-calendar-grid mb-2">
                <div class="cal-day-name">Min</div>
                <div class="cal-day-name">Sen</div>
                <div class="cal-day-name">Sel</div>
                <div class="cal-day-name">Rab</div>
                <div class="cal-day-name">Kam</div>
                <div class="cal-day-name">Jum</div>
                <div class="cal-day-name">Sab</div>
            </div>
            <div class="mini-calendar-grid" id="calDatesGrid"></div>
        </div>
    </div>
</div>

<?php
    $deadlineDates = [];
    foreach ($daftarTugas as $t) {
        if (!empty($t['deadline'])) {
            $deadlineDates[] = date('Y-m-d', strtotime($t['deadline']));
        }
    }
?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deadlineList = <?= json_encode(array_values(array_unique($deadlineDates))) ?>;
        const monthNames   = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const titleEl      = document.getElementById('calMonthTitle');
        const gridEl       = document.getElementById('calDatesGrid');
        const prevBtn      = document.getElementById('calPrevBtn');
        const nextBtn      = document.getElementById('calNextBtn');

        const now          = new Date();
        let currentYear    = now.getFullYear();
        let currentMonth   = now.getMonth();

        function renderCalendar(year, month) {
            titleEl.textContent = monthNames[month] + ' ' + year;
            gridEl.innerHTML    = '';

            const firstDay    = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {
                const emptyCell = document.createElement('div');
                gridEl.appendChild(emptyCell);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const cell       = document.createElement('div');
                cell.className   = 'cal-date';
                cell.textContent = day;

                const isoDate = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');

                if (year === now.getFullYear() && month === now.getMonth() && day === now.getDate()) {
                    cell.classList.add('today');
                }
                if (deadlineList.includes(isoDate)) {
                    cell.classList.add('has-deadline');
                    cell.title = 'Ada tenggat tugas pada tanggal ini';
                }

                gridEl.appendChild(cell);
            }
        }

        prevBtn.addEventListener('click', function () {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar(currentYear, currentMonth);
        });

        nextBtn.addEventListener('click', function () {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar(currentYear, currentMonth);
        });

        renderCalendar(currentYear, currentMonth);
    });
</script>

<?= $this->endSection() ?>