<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $namaUser = (string) ($user['nama'] ?? 'Dosen');
    $initials = '';
    foreach (explode(' ', trim($namaUser)) as $part) {
        if ($part !== '' && strlen($initials) < 2) {
            $initials .= strtoupper(substr($part, 0, 1));
        }
    }
    if ($initials === '') {
        $initials = 'DS';
    }

    $hasPhoto = !empty($user['foto']) && is_file(FCPATH . 'uploads/profiles/' . $user['foto']);
    $photoUrl = $hasPhoto ? base_url('uploads/profiles/' . $user['foto']) : '';
    $tgLinked = !empty($user['telegram_chat_id']);
?>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <h4 class="page-sheet-title">Profil Saya</h4>
            <p class="text-muted small mb-0">Informasi akun dosen pengampu dan pengaturan foto profil pada sistem akademik STACK.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- KOLOM KIRI: KARTU IDENTITAS & FOTO PROFIL -->
        <div class="col-lg-5">
            <div class="card-modern text-center h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="mx-auto mb-3 position-relative" style="width: 112px; height: 112px;">
                        <?php if ($hasPhoto): ?>
                            <img src="<?= esc($photoUrl) ?>" alt="Foto Profil"
                                 class="rounded-circle object-fit-cover border border-3 border-success-subtle shadow-sm"
                                 style="width: 112px; height: 112px;">
                        <?php else: ?>
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width: 112px; height: 112px; background: linear-gradient(135deg, #07513F 0%, #0B8067 100%); color: #FFFFFF; font-size: 2.25rem; font-weight: 800;">
                                <?= esc($initials) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h5 class="fw-bold mb-1" style="color: #0F172A;"><?= esc($namaUser) ?></h5>
                    <span class="badge bg-success-subtle text-success fw-bold px-3 py-1 mb-3">
                        <i class="bi bi-person-badge me-1"></i><?= esc($user['role'] ?? 'Dosen') ?>
                    </span>
                </div>

                <form action="<?= base_url('dosen/profile/photo') ?>" method="post" enctype="multipart/form-data" class="text-start pt-3 border-top">
                    <?= csrf_field() ?>
                    <label class="form-label">Perbarui Foto Profil</label>
                    <input type="file" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" class="form-control mb-2" required>
                    <small class="text-muted d-block mb-3" style="font-size: 0.74rem;">
                        Format: JPG, JPEG, PNG, atau WEBP (Maks. 2 MB).
                    </small>
                    <button type="submit" class="btn btn-stack w-100">
                        <i class="bi bi-camera-fill me-2"></i>Simpan Foto Profil
                    </button>
                </form>
            </div>
        </div>

        <!-- KOLOM KANAN: DETAIL AKUN AKADEMIK -->
        <div class="col-lg-7">
            <div class="card-modern h-100">
                <h6 class="fw-bold mb-3" style="color: #07513F;">
                    <i class="bi bi-info-circle me-2"></i>Informasi Akun Akademik
                </h6>

                <div class="d-flex flex-column gap-3">
                    <div class="p-3 rounded-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                        <div class="small text-muted mb-1">Nama Lengkap &amp; Gelar</div>
                        <div class="fw-bold text-dark"><?= esc($namaUser) ?></div>
                    </div>

                    <div class="p-3 rounded-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                        <div class="small text-muted mb-1">Email Akademik</div>
                        <div class="fw-bold text-dark"><?= esc($user['email'] ?? '-') ?></div>
                    </div>

                    <?php if (!empty($user['nidn']) || !empty($user['nip'])): ?>
                        <div class="p-3 rounded-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                            <div class="small text-muted mb-1">NIDN / NIP</div>
                            <div class="fw-bold text-dark"><?= esc($user['nidn'] ?? ($user['nip'] ?? '-')) ?></div>
                        </div>
                    <?php endif; ?>

                    <div class="p-3 rounded-3 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                        <div>
                            <div class="small text-muted mb-1">Notifikasi Telegram Satu Arah</div>
                            <?php if ($tgLinked): ?>
                                <span class="badge bg-success text-white">
                                    <i class="bi bi-telegram me-1"></i>Terhubung<?= !empty($user['telegram_username']) ? ' (@' . esc($user['telegram_username']) . ')' : '' ?>
                                </span>
                            <?php else: ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis">Belum Terhubung</span>
                            <?php endif; ?>
                        </div>
                        <a href="<?= base_url('dosen/notifications') ?>" class="btn btn-sm btn-outline-success rounded-3 fw-semibold">
                            Kelola Notifikasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>