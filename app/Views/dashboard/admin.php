<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    .admin-hero-banner {
        background: linear-gradient(135deg, #07513F 0%, #0B8067 100%);
        border-radius: 18px;
        padding: 1.75rem 2rem;
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(7, 81, 63, 0.16);
    }
    .admin-hero-banner::after {
        content: "";
        position: absolute;
        right: -35px;
        top: -35px;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }
    .kpi-card-admin {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 1.25rem 1.35rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .kpi-card-admin:hover {
        transform: translateY(-3px);
        border-color: #0B8067;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
    }
    .kpi-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .quick-nav-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 1.1rem 1.2rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        text-decoration: none;
        color: #1E293B;
        transition: all 0.2s ease;
    }
    .quick-nav-card:hover {
        border-color: #07513F;
        background-color: #F8FAFC;
        transform: translateY(-2px);
        color: #07513F;
    }
    .avatar-circle-sm {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background-color: #DDF3EC;
        color: #07513F;
        font-weight: 700;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>

<?php
    $namaAdmin      = session()->get('nama') ?? 'Administrator';
    $totalUsers     = (int) ($total_users ?? 0);
    $totalCourses   = (int) ($total_courses ?? 0);
    $totalDosen     = (int) ($total_dosen ?? 0);
    $totalMhs       = (int) ($total_mhs ?? 0);
    $totalMhsAkhir  = (int) ($total_mhs_akhir ?? 0);
    $totalAdmin     = max(0, $totalUsers - $totalDosen - $totalMhs);

    $pctMhs   = $totalUsers > 0 ? round(($totalMhs / $totalUsers) * 100) : 0;
    $pctDosen = $totalUsers > 0 ? round(($totalDosen / $totalUsers) * 100) : 0;
    $pctAdmin = $totalUsers > 0 ? max(0, 100 - $pctMhs - $pctDosen) : 0;

    // Batasi maksimal 3 pengguna terbaru di halaman Dashboard Admin
    $recentUsersTop3 = array_slice($recent_users ?? [], 0, 3);
?>

<!-- HERO BANNER ADMINISTRATOR -->
<div class="admin-hero-banner mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 position-relative" style="z-index: 1;">
        <div>
            <span class="badge rounded-pill mb-2 px-3 py-1" style="background: rgba(255,255,255,0.16); font-size: 0.72rem; letter-spacing: 0.04em;">
                <i class="bi bi-shield-lock-fill me-1"></i> PANEL KENDALI SISTEM
            </span>
            <h4 class="fw-bold mb-1">Selamat Datang, <?= esc($namaAdmin) ?></h4>
            <p class="mb-0 opacity-75 small">
                Pantau statistik akademik, kelola akun dosen &amp; mahasiswa, serta atur akses Tugas Akhir dalam satu pusat kendali.
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= base_url('admin/users') ?>" class="btn btn-light btn-sm fw-semibold px-3 py-2" style="color: #07513F; border-radius: 10px;">
                <i class="bi bi-person-plus-fill me-1"></i> Kelola Pengguna
            </a>
            <a href="<?= base_url('admin/courses') ?>" class="btn btn-sm fw-semibold px-3 py-2 text-white" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.28); border-radius: 10px;">
                <i class="bi bi-journal-plus me-1"></i> Data Mata Kuliah
            </a>
        </div>
    </div>
</div>

<!-- 4 KARTU STATISTIK UTAMA -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card-admin h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Total Pengguna</div>
                    <h3 class="fw-bold mb-0 mt-1" style="color: #07513F;"><?= $totalUsers ?></h3>
                </div>
                <div class="kpi-icon-box" style="background-color: #DDF3EC; color: #07513F;">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="text-muted" style="font-size: 0.76rem;"><?= $totalDosen ?> Dosen &bull; <?= $totalMhs ?> Mhs</span>
                <a href="<?= base_url('admin/users') ?>" class="link-action">Detail →</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card-admin h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Mata Kuliah Aktif</div>
                    <h3 class="fw-bold mb-0 mt-1 text-primary"><?= $totalCourses ?></h3>
                </div>
                <div class="kpi-icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="text-muted" style="font-size: 0.76rem;">Kelas perkuliahan terdaftar</span>
                <a href="<?= base_url('admin/courses') ?>" class="link-action">Kelola →</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card-admin h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Mahasiswa Akhir</div>
                    <h3 class="fw-bold mb-0 mt-1 text-success"><?= $totalMhsAkhir ?></h3>
                </div>
                <div class="kpi-icon-box bg-success-subtle text-success">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="text-muted" style="font-size: 0.76rem;">Akses Bimbingan &amp; Sidang</span>
                <a href="<?= base_url('admin/users') ?>" class="link-action">Atur →</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card-admin h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small fw-semibold">Pengajuan TA</div>
                    <h3 class="fw-bold mb-0 mt-1 text-warning"><?= esc($total_theses ?? 0) ?></h3>
                </div>
                <div class="kpi-icon-box bg-warning-subtle text-warning">
                    <i class="bi bi-file-earmark-check-fill"></i>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="text-muted" style="font-size: 0.76rem;">Monitoring Tugas Akhir</span>
                <a href="<?= base_url('admin/pembimbing') ?>" class="link-action">Cek →</a>
            </div>
        </div>
    </div>
</div>

<!-- AKSES CEPAT MODUL ADMIN -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <a href="<?= base_url('admin/users') ?>" class="quick-nav-card h-100">
            <div class="kpi-icon-box" style="background-color: #DDF3EC; color: #07513F; width: 42px; height: 42px; font-size: 1.1rem;">
                <i class="bi bi-person-gear"></i>
            </div>
            <div>
                <div class="fw-bold small">Pengguna &amp; Akses</div>
                <div class="text-muted" style="font-size: 0.75rem;">Kelola role &amp; status akun</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="<?= base_url('admin/courses') ?>" class="quick-nav-card h-100">
            <div class="kpi-icon-box bg-primary-subtle text-primary" style="width: 42px; height: 42px; font-size: 1.1rem;">
                <i class="bi bi-book-half"></i>
            </div>
            <div>
                <div class="fw-bold small">Mata Kuliah</div>
                <div class="text-muted" style="font-size: 0.75rem;">Plotting kelas &amp; dosen</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="<?= base_url('admin/pembimbing') ?>" class="quick-nav-card h-100">
            <div class="kpi-icon-box bg-warning-subtle text-warning" style="width: 42px; height: 42px; font-size: 1.1rem;">
                <i class="bi bi-person-lines-fill"></i>
            </div>
            <div>
                <div class="fw-bold small">Pembimbing TA</div>
                <div class="text-muted" style="font-size: 0.75rem;">Penetapan dosen pembimbing</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="<?= base_url('admin/sidang') ?>" class="quick-nav-card h-100">
            <div class="kpi-icon-box bg-danger-subtle text-danger" style="width: 42px; height: 42px; font-size: 1.1rem;">
                <i class="bi bi-calendar2-week"></i>
            </div>
            <div>
                <div class="fw-bold small">Jadwal Sidang</div>
                <div class="text-muted" style="font-size: 0.75rem;">Atur jadwal &amp; penguji</div>
            </div>
        </a>
    </div>
</div>

<!-- RINGKASAN DISTRIBUSI PENGGUNA & 3 PENGGUNA TERBARU -->
<div class="row g-3 mb-0">
    <!-- Komposisi Akun -->
    <div class="col-lg-5">
        <div class="card-modern h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Komposisi Pengguna Sistem</h6>
                    <span class="badge bg-light text-dark border"><?= $totalUsers ?> Akun</span>
                </div>

                <!-- Stacked Progress Bar -->
                <div class="progress mb-3" style="height: 12px; border-radius: 999px; background-color: #F1F5F9;">
                    <div class="progress-bar" role="progressbar" style="width: <?= $pctMhs ?>%; background-color: #07513F;" title="Mahasiswa"></div>
                    <div class="progress-bar" role="progressbar" style="width: <?= $pctDosen ?>%; background-color: #0B8067;" title="Dosen"></div>
                    <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $pctAdmin ?>%;" title="Admin"></div>
                </div>

                <div class="d-flex flex-column gap-2 mt-3">
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background-color: #F8FAFC;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: #07513F;"></span>
                            <span class="small fw-semibold">Mahasiswa</span>
                        </div>
                        <span class="small fw-bold"><?= $totalMhs ?> <span class="text-muted fw-normal">(<?= $pctMhs ?>%)</span></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background-color: #F8FAFC;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: #0B8067;"></span>
                            <span class="small fw-semibold">Dosen Pengajar</span>
                        </div>
                        <span class="small fw-bold"><?= $totalDosen ?> <span class="text-muted fw-normal">(<?= $pctDosen ?>%)</span></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background-color: #F8FAFC;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-block bg-warning" style="width: 10px; height: 10px;"></span>
                            <span class="small fw-semibold">Administrator</span>
                        </div>
                        <span class="small fw-bold"><?= $totalAdmin ?> <span class="text-muted fw-normal">(<?= $pctAdmin ?>%)</span></span>
                    </div>
                </div>
            </div>

            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                <span class="text-muted" style="font-size: 0.78rem;">Mahasiswa Akhir Aktif: <strong class="text-dark"><?= $totalMhsAkhir ?></strong></span>
                <a href="<?= base_url('admin/users') ?>" class="link-action">Kelola Hak Akses →</a>
            </div>
        </div>
    </div>

    <!-- Pengguna Terbaru Terdaftar (Maksimal 3 Orang) -->
    <div class="col-lg-7">
        <div class="card-modern h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Pengguna Terbaru Terdaftar</h6>
                        <small class="text-muted" style="font-size: 0.75rem;">Menampilkan 3 akun yang terakhir dibuat</small>
                    </div>
                    <a href="<?= base_url('admin/users') ?>" class="link-action">Lihat Semua</a>
                </div>

                <?php if (empty($recentUsersTop3)): ?>
                    <div class="text-center text-muted py-4 small">Belum ada data pengguna terdaftar.</div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($recentUsersTop3 as $u): ?>
                            <?php
                                $uNama  = $u['nama'] ?? 'Pengguna';
                                $uRole  = $u['role'] ?? '-';
                                $uInit  = strtoupper(substr($uNama, 0, 1));
                                $isAkhr = (int) ($u['is_final_student'] ?? 0) === 1;
                            ?>
                            <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3 border" style="border-color: #F1F5F9 !important;">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-circle-sm"><?= esc($uInit) ?></span>
                                    <div>
                                        <div class="fw-semibold small lh-sm"><?= esc($uNama) ?></div>
                                        <div class="text-muted" style="font-size: 0.74rem;"><?= esc($u['email'] ?? '-') ?></div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <?php if ($uRole === 'Mahasiswa' && $isAkhr): ?>
                                        <span class="badge bg-success-subtle text-success" style="font-size: 0.68rem;">Mhs Akhir</span>
                                    <?php endif; ?>
                                    <span class="badge bg-light text-dark border" style="font-size: 0.7rem;"><?= esc($uRole) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                <span class="text-muted" style="font-size: 0.78rem;">Total terdaftar: <strong class="text-dark"><?= $totalUsers ?> pengguna</strong></span>
                <a href="<?= base_url('admin/audit-logs') ?>" class="link-action">Audit &amp; Log Aktivitas →</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>