<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    /* Kartu Mata Kuliah Mahasiswa Selaras dengan Kartu Dosen (Tanpa Titik Tiga) */
    .mhs-course-card {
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

    .mhs-course-card:hover {
        border-color: #07513F;
        box-shadow: 0 12px 26px rgba(7, 81, 63, 0.08);
        transform: translateY(-2px);
    }

    /* Area Cover Foto Kartu */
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

    /* Pill Kode Unik Kelas (Seragam dengan Dosen) */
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
       CENTERED LMS MODAL (DESKTOP) & BOTTOM SHEET (MOBILE) — GABUNG KELAS
       ========================================================================= */
    #modalGabungKelas .modal-dialog {
        max-width: 470px;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    #modalGabungKelas .modal-content {
        border-radius: 24px !important;
        border: 1px solid rgba(226, 232, 240, 0.95) !important;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22) !important;
        overflow: hidden;
    }

    .join-modal-top {
        background: linear-gradient(135deg, #07513F 0%, #0B8067 100%);
        color: #FFFFFF;
        padding: 1.5rem 1.65rem 1.35rem;
        position: relative;
        overflow: hidden;
    }
    .join-modal-top::before {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        top: -55px;
        right: -35px;
        pointer-events: none;
    }

    .join-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        cursor: pointer;
        transition: background 0.15s ease;
        z-index: 2;
    }
    .join-modal-close:hover {
        background: rgba(255, 255, 255, 0.26);
    }

    .join-modal-emblem {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 0.85rem;
    }

    .join-modal-body {
        padding: 1.5rem 1.65rem 1.25rem;
        background: #FFFFFF;
    }

    .join-code-box {
        background: #F8FAFC;
        border: 1.5px solid #E2E8F0;
        border-radius: 18px;
        padding: 1.15rem;
        transition: all 0.2s ease;
    }
    .join-code-box:focus-within {
        background: #FFFFFF;
        border-color: #0B8067;
        box-shadow: 0 10px 26px rgba(11, 128, 103, 0.12);
    }

    .join-code-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        margin-top: 0.5rem;
    }
    .join-code-input-wrap .leading-icon {
        position: absolute;
        left: 12px;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #E6F4F0;
        color: #07513F;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        pointer-events: none;
        transition: all 0.2s ease;
    }
    .join-code-box:focus-within .leading-icon {
        background: #07513F;
        color: #FFFFFF;
    }

    .join-code-input {
        width: 100%;
        height: 56px;
        background: #FFFFFF !important;
        border: 1.5px solid #CBD5E1 !important;
        border-radius: 14px !important;
        padding: 0.65rem 5.4rem 0.65rem 3.65rem !important;
        font-size: 1.12rem !important;
        font-weight: 800 !important;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #0F172A !important;
        transition: all 0.18s ease;
    }
    .join-code-input::placeholder {
        font-weight: 500;
        letter-spacing: 0.02em;
        text-transform: none;
        color: #94A3B8;
        font-size: 0.92rem;
    }
    .join-code-input:focus {
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 4px rgba(11, 128, 103, 0.12) !important;
        outline: none !important;
    }

    .btn-paste-kode {
        position: absolute;
        right: 8px;
        height: 40px;
        padding: 0 0.8rem;
        border-radius: 10px;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        color: #334155;
        font-size: 0.76rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-paste-kode:hover {
        background: #E6F4F0;
        border-color: #BCE8DA;
        color: #07513F;
    }

    .join-hint-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-top: 1rem;
    }
    .join-hint-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #F1F5F9;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
    }

    .join-modal-footer {
        padding: 0.95rem 1.65rem 1.35rem;
        background: #FFFFFF;
        display: grid;
        grid-template-columns: 1fr 1.4fr;
        gap: 0.65rem;
    }

    .sheet-drag-bar {
        display: none;
    }

    /* Pada Mobile: Muncul halus dari bawah layar (Bottom Sheet LMS) */
    @media (max-width: 575.98px) {
        #modalGabungKelas .modal-dialog {
            margin: 0;
            max-width: 100%;
            min-height: 100dvh;
            display: flex;
            align-items: flex-end;
        }
        #modalGabungKelas.fade .modal-dialog {
            transform: translateY(36px);
        }
        #modalGabungKelas.show .modal-dialog {
            transform: translateY(0);
        }
        #modalGabungKelas .modal-content {
            border-radius: 26px 26px 0 0 !important;
            border-bottom: none !important;
            width: 100%;
        }
        .sheet-drag-bar {
            display: block;
            width: 40px;
            height: 4px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.38);
            margin: -0.45rem auto 0.85rem;
        }
        .join-modal-top {
            padding: 1.15rem 1.25rem 1.2rem;
        }
        .join-modal-body {
            padding: 1.2rem 1.25rem 0.95rem;
        }
        .join-modal-footer {
            padding: 0.85rem 1.25rem calc(1.1rem + env(safe-area-inset-bottom, 0px));
        }
    }
</style>

<div class="page-sheet-card">
    <div class="page-sheet-header">
        <div>
            <h3 class="page-sheet-title">Mata Kuliah Diikuti</h3>
            <p class="text-muted small mb-0">
                Gunakan <strong>Kode Unik</strong> dari dosen pengampu untuk bergabung ke kelas mata kuliah baru.
            </p>
        </div>
        <button type="button"
                class="btn btn-stack px-3 py-2 rounded-3"
                data-bs-toggle="modal"
                data-bs-target="#modalGabungKelas">
            <i class="bi bi-key-fill me-1"></i> Gabung Kelas
        </button>
    </div>

    <?php if (empty($courses)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-journal-plus fs-1 d-block mb-2 opacity-50"></i>
            <p class="mb-2">Anda belum bergabung ke mata kuliah mana pun.</p>
            <button type="button"
                    class="btn btn-sm btn-outline-success rounded-3 px-3"
                    style="min-height: 40px;"
                    data-bs-toggle="modal"
                    data-bs-target="#modalGabungKelas">
                <i class="bi bi-key-fill me-1"></i> Masukkan Kode Kelas
            </button>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($courses as $c): ?>
                <?php
                    $cid          = (int) ($c['course_id'] ?? 0);
                    $namaDosen    = (string) ($c['nama_dosen'] ?? 'Dosen Pengampu');
                    $inisialDosen = strtoupper(substr($namaDosen, 0, 1));
                    $kodeUnik     = (string) ($c['kode_unik'] ?? ('STK-' . str_pad((string) $cid, 4, '0', STR_PAD_LEFT)));
                    $hasCover     = !empty($c['cover_image']) && is_file(FCPATH . 'uploads/courses/' . $c['cover_image']);
                ?>
                <div class="col-md-6 col-xl-4">
                    <div class="mhs-course-card">
                        <div>
                            <!-- Foto Sampul Kelas -->
                            <a href="<?= base_url('mahasiswa/courses/' . $cid) ?>" class="text-decoration-none text-reset d-block">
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

                            <!-- Kode Unik Kelas & Status Terdaftar -->
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <div class="kode-unik-box" title="Kode Unik Kelas">
                                    <i class="bi bi-key-fill"></i>
                                    <span><?= esc($kodeUnik) ?></span>
                                </div>
                                <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 0.68rem;">
                                    Terdaftar
                                </span>
                            </div>

                            <!-- Judul & Deskripsi -->
                            <h6 class="fw-bold mb-1" style="font-size: 0.98rem; color: #1E293B;">
                                <a href="<?= base_url('mahasiswa/courses/' . $cid) ?>" class="text-decoration-none text-reset">
                                    <?= esc($c['nama_mata_kuliah'] ?? 'Mata Kuliah') ?>
                                </a>
                            </h6>
                            <p class="text-muted small mb-3" style="font-size: 0.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= esc($c['deskripsi'] ?? 'Ruang belajar digital untuk mengakses materi perkuliahan, tugas, dan evaluasi.') ?>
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
                            <a href="<?= base_url('mahasiswa/courses/' . $cid) ?>" class="btn btn-sm btn-stack rounded-3 px-3 flex-shrink-0" style="font-size: 0.78rem;">
                                Masuk <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- CENTERED MODAL / BOTTOM SHEET: GABUNG KELAS DENGAN KODE UNIK              -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalGabungKelas" tabindex="-1" aria-labelledby="modalGabungKelasLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('mahasiswa/courses/join') ?>" method="post">
                <?= csrf_field() ?>

                <!-- Header Bergradasi Hijau STACK -->
                <div class="join-modal-top">
                    <span class="sheet-drag-bar"></span>
                    <button type="button" class="join-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>

                    <div class="join-modal-emblem">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1" id="modalGabungKelasLabel" style="font-size: 1.15rem;">
                        Gabung ke Kelas Baru
                    </h5>
                    <p class="mb-0" style="font-size: 0.8rem; opacity: 0.9; line-height: 1.45;">
                        Masukkan kode unik kelas yang dibagikan oleh dosen pengampu mata kuliah.
                    </p>
                </div>

                <!-- Area Input Kode Kelas -->
                <div class="join-modal-body">
                    <div class="join-code-box">
                        <div class="d-flex align-items-center justify-content-between">
                            <label for="inputKodeUnikKelas" class="form-label mb-0" style="font-size: 0.84rem; font-weight: 700;">
                                Kode Kelas <span class="text-danger">*</span>
                            </label>
                            <span class="badge rounded-pill" id="kodeCharBadge" style="background: #E2E8F0; color: #475569; font-size: 0.68rem;">
                                0 karakter
                            </span>
                        </div>

                        <div class="join-code-input-wrap">
                            <span class="leading-icon">
                                <i class="bi bi-key-fill"></i>
                            </span>

                            <input type="text"
                                   id="inputKodeUnikKelas"
                                   name="kode_unik"
                                   class="join-code-input"
                                   placeholder="Contoh: STK-8A2F9"
                                   autocomplete="off"
                                   autocapitalize="characters"
                                   spellcheck="false"
                                   maxlength="24"
                                   required>

                            <button type="button" class="btn-paste-kode" id="btnPasteKodeKelas" title="Tempel Kode dari Clipboard">
                                <i class="bi bi-clipboard"></i>
                                <span>Tempel</span>
                            </button>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <small class="text-muted" style="font-size: 0.73rem;">
                                <i class="bi bi-check2-circle text-success me-1"></i>Huruf kapital otomatis tanpa spasi
                            </small>
                            <button type="button" class="btn btn-link p-0 text-decoration-none d-none" id="btnClearKodeKelas" style="font-size: 0.73rem; color: #DC2626; font-weight: 700;">
                                Bersihkan
                            </button>
                        </div>
                    </div>

                    <div class="join-hint-pills">
                        <span class="join-hint-pill">
                            <i class="bi bi-hash text-success"></i> Format: STK-XXXXX
                        </span>
                        <span class="join-hint-pill">
                            <i class="bi bi-lightning-charge-fill text-warning"></i> Akses materi &amp; tugas langsung aktif
                        </span>
                    </div>
                </div>

                <!-- Footer Tombol Aksi -->
                <div class="join-modal-footer">
                    <button type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal"
                            style="border-radius: 13px; min-height: 46px; font-weight: 700; font-size: 0.86rem; color: #475569;">
                        Batal
                    </button>
                    <button type="submit"
                            class="btn btn-stack"
                            style="border-radius: 13px; min-height: 46px; font-weight: 700; font-size: 0.88rem;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Gabung Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl   = document.getElementById('modalGabungKelas');
    const kodeInput = document.getElementById('inputKodeUnikKelas');
    const pasteBtn  = document.getElementById('btnPasteKodeKelas');
    const clearBtn  = document.getElementById('btnClearKodeKelas');
    const charBadge = document.getElementById('kodeCharBadge');

    if (!kodeInput) return;

    function syncKodeState() {
        const cleaned = kodeInput.value.replace(/\s+/g, '').toUpperCase();
        if (kodeInput.value !== cleaned) {
            kodeInput.value = cleaned;
        }
        const len = cleaned.length;
        if (charBadge) {
            charBadge.textContent = len + ' karakter';
            charBadge.style.background = len > 0 ? '#DDF3EC' : '#E2E8F0';
            charBadge.style.color      = len > 0 ? '#07513F' : '#475569';
        }
        if (clearBtn) {
            clearBtn.classList.toggle('d-none', len === 0);
        }
    }

    kodeInput.addEventListener('input', syncKodeState);

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            kodeInput.value = '';
            syncKodeState();
            kodeInput.focus();
        });
    }

    if (pasteBtn) {
        pasteBtn.addEventListener('click', async function () {
            try {
                const text = await navigator.clipboard.readText();
                if (text) {
                    kodeInput.value = text.trim();
                    syncKodeState();
                    kodeInput.focus();
                }
            } catch (err) {
                kodeInput.focus();
            }
        });
    }

    if (modalEl) {
        modalEl.addEventListener('shown.bs.modal', function () {
            kodeInput.focus();
        });
    }
});
</script>

<?= $this->endSection() ?>