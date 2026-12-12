<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $isSubmitted = !empty($task['submission_id']);
    $isGraded    = isset($task['nilai']) && $task['nilai'] !== null;
    $rawDl       = (string) ($task['deadline'] ?? '');
    $dlTime      = $rawDl !== '' ? strtotime($rawDl) : 0;
    $isOverdue   = ($dlTime > 0 && time() > $dlTime && !$isSubmitted);

    $fromCourse  = (($_GET['from'] ?? '') === 'course');
    $backUrl     = $fromCourse
        ? base_url('mahasiswa/courses/' . $task['course_id'])
        : base_url('mahasiswa/assignments');
    $backLabel   = $fromCourse
        ? 'Kembali ke Mata Kuliah ' . $task['nama_mata_kuliah']
        : 'Kembali ke Daftar Tugas';
?>

<style>
    .task-detail-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.35rem 0.6rem;
    }
    .task-submission-box {
        min-height: 46px;
        font-weight: 600;
    }
    @media (max-width: 767.98px) {
        .task-detail-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.2rem;
            font-size: 0.8rem !important;
        }
        .task-meta-sep {
            display: none;
        }
        .task-detail-title {
            font-size: 1.2rem !important;
            line-height: 1.35;
        }
        .task-detail-card {
            padding: 1rem !important;
        }
        .task-file-input {
            font-size: 16px !important;
            padding: 0.55rem 0.75rem;
        }
    }
</style>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <a href="<?= $backUrl ?>" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center gap-1 mb-2">
                <i class="bi bi-arrow-left"></i> <?= esc($backLabel) ?>
            </a>
            <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                <a href="<?= base_url('mahasiswa/courses/' . $task['course_id']) ?>" class="badge bg-success-subtle text-success fw-bold px-2.5 py-1 text-decoration-none">
                    <?= esc($task['nama_mata_kuliah']) ?>
                </a>
                <?php if ($isGraded): ?>
                    <span class="badge bg-primary-subtle text-primary fw-bold">Sudah Dinilai: <?= esc($task['nilai']) ?></span>
                <?php elseif ($isSubmitted): ?>
                    <span class="badge bg-success text-white fw-bold"><i class="bi bi-check-circle me-1"></i>Terkumpul</span>
                <?php elseif ($isOverdue): ?>
                    <span class="badge bg-danger text-white fw-bold"><i class="bi bi-exclamation-triangle me-1"></i>Melewati Tenggat</span>
                <?php else: ?>
                    <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">Belum Dikumpulkan</span>
                <?php endif; ?>
            </div>
            <h4 class="page-sheet-title task-detail-title mb-1"><?= esc($task['judul_tugas']) ?></h4>
            <div class="text-muted small task-detail-meta mb-0">
                <span>Dosen Pengampu: <strong><?= esc($task['nama_dosen'] ?? '-') ?></strong></span>
                <?php if ($dlTime > 0): ?>
                    <span class="task-meta-sep">•</span>
                    <span>Tenggat Waktu: <strong class="<?= $isOverdue ? 'text-danger' : 'text-dark' ?>"><?= date('d M Y, H:i', $dlTime) ?> WITA</strong></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row g-3 g-md-4">
        <div class="col-lg-7">
            <div class="card-modern task-detail-card h-100">
                <h6 class="fw-bold mb-3" style="color: #07513F;">
                    <i class="bi bi-file-text me-2"></i>Instruksi &amp; Deskripsi Tugas
                </h6>
                <div class="p-3 rounded-3" style="background: #F8FAFC; border: 1px solid #E2E8F0; min-height: 150px; word-break: break-word;">
                    <?php if (!empty(trim((string) ($task['deskripsi'] ?? '')))): ?>
                        <div style="white-space: pre-line; line-height: 1.7; font-size: 0.92rem; color: #1E293B;">
                            <?= esc($task['deskripsi']) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small fst-italic mb-0">Tidak ada catatan deskripsi tambahan dari dosen untuk tugas ini.</p>
                    <?php endif; ?>
                </div>

                <?php if ($isGraded): ?>
                    <div class="mt-3 mt-md-4 p-3 rounded-3" style="background: #ECFDF5; border: 1px solid #A7F3D0;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                            <span class="fw-bold text-success small"><i class="bi bi-award-fill me-1"></i>Hasil Penilaian Dosen</span>
                            <span class="badge bg-success fs-6 px-3"><?= esc($task['nilai']) ?> / 100</span>
                        </div>
                        <p class="small text-dark mb-0 mt-2" style="word-break: break-word;">
                            <strong>Catatan Evaluasi:</strong> <?= !empty($task['catatan_dosen']) ? esc($task['catatan_dosen']) : 'Tidak ada catatan tambahan.' ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-modern task-detail-card">
                <h6 class="fw-bold mb-3" style="color: #07513F;">
                    <i class="bi bi-cloud-arrow-up me-2"></i>Pengumpulan Jawaban
                </h6>

                <?php if ($isSubmitted): ?>
                    <div class="p-3 rounded-3 mb-3" style="background: #F0FDF4; border: 1px solid #BBF7D0;">
                        <div class="fw-bold text-success small mb-1">
                            <i class="bi bi-check-circle-fill me-1"></i>Berkas Jawaban Telah Diunggah
                        </div>
                        <div class="small text-muted">
                            Waktu Kumpul: <strong><?= date('d M Y, H:i', strtotime($task['tanggal_kumpul'])) ?> WITA</strong>
                        </div>
                        <div class="small text-muted text-break mt-1">
                            File: <code><?= esc($task['file_submission']) ?></code>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('mahasiswa/assignments/submit/' . $task['assignment_id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            <?= $isSubmitted ? 'Unggah Ulang / Revisi Berkas Jawaban' : 'Pilih Berkas Jawaban Tugas' ?>
                        </label>
                        <input type="file" name="file_submission" class="form-control task-file-input" required>
                        <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                            Format didukung: PDF, DOCX, ZIP, RAR, PPTX, atau gambar.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-stack w-100 task-submission-box">
                        <i class="bi bi-send-fill me-2"></i>
                        <?= $isSubmitted ? 'Perbarui Jawaban Tugas' : 'Kumpulkan Tugas Sekarang' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>