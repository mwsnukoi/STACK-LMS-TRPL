<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <h3 class="page-sheet-title"><?= esc($fitur ?? 'Fitur Bimbingan & Sidang TA') ?></h3>
            <p class="text-muted small mb-0">
                Modul pembimbingan dan pengujian Tugas Akhir Dosen Program Studi TRPL.
            </p>
        </div>
        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill">
            <i class="bi bi-hourglass-split me-1"></i> Segera Hadir
        </span>
    </div>

    <div class="text-center py-5 px-3 my-2">
        <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-4" 
             style="width: 80px; height: 80px; background: #E6F4F0; color: #07513F;">
            <i class="bi <?= esc($icon ?? 'bi-rocket-takeoff') ?> fs-1"></i>
        </div>
        
        <h4 class="fw-bold mb-2" style="color: #1E293B;">
            Modul <?= esc($fitur ?? 'Bimbingan & Sidang TA') ?> Sedang Dikembangkan
        </h4>
        <p class="text-muted mx-auto mb-4" style="max-width: 520px; font-size: 0.92rem; line-height: 1.6;">
            Fitur <strong><?= esc($fitur ?? 'Bimbingan & Sidang TA') ?></strong> untuk Dosen saat ini sedang dalam tahap penyempurnaan oleh tim pengembang STACK dan akan segera tersedia pada pembaruan berikutnya.
        </p>

        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="<?= base_url('dashboard') ?>" class="btn btn-stack px-4">
                <i class="bi bi-grid-1x2 me-1"></i> Kembali ke Dashboard
            </a>
            <a href="<?= base_url('dosen/courses') ?>" class="btn btn-light border px-4">
                Lihat Mata Kuliah Diampu
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>