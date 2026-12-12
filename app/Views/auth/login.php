<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Masuk — STACK Sistem Terpadu Akademik &amp; Perkuliahan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-dark: #07513F;
            --green-primary: #0B8067;
            --bg-page: #F3F6F8;
            --text-dark: #1E293B;
            --text-muted: #64748B;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-dark);
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            display: flex;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
        }

        /* =====================================================================
           PANEL KIRI DESKTOP: FOTO GEDUNG KAMPUS + OVERLAY HIJAU STACK
           ===================================================================== */
        .login-left {
            flex: 1.15;
            position: relative;
            background-color: var(--green-dark);
            background-image:
                linear-gradient(160deg, rgba(7, 81, 63, 0.88) 0%, rgba(11, 128, 103, 0.78) 55%, rgba(7, 81, 63, 0.94) 100%),
                url('<?= base_url('assets/img/gedung-ung.jpg') ?>');
            background-size: cover;
            background-position: center;
            color: #FFFFFF;
            padding: 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .left-content {
            position: relative;
            z-index: 2;
            max-width: 500px;
        }

        .feature-chip {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(6px);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            margin-top: 2rem;
        }

        /* =====================================================================
           PANEL KANAN: FORM LOGIN BERSIH
           ===================================================================== */
        .login-right {
            flex: 1;
            background-color: #FFFFFF;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap > i.field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 1rem;
            pointer-events: none;
            z-index: 4;
        }

        .form-control {
            border: 1px solid #CBD5E1;
            border-radius: 12px;
            padding: 0.72rem 0.95rem;
            min-height: 46px;
            font-size: 0.92rem;
            background-color: #F8FAFC;
            color: var(--text-dark);
            transition: all 0.18s ease;
        }

        .form-control.has-left-icon {
            padding-left: 2.55rem;
        }

        .form-control:focus {
            background-color: #FFFFFF;
            border-color: var(--green-primary);
            box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.12);
        }

        .btn-toggle-pass {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-left: none;
            border-radius: 0 12px 12px 0;
            padding: 0 0.95rem;
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-toggle-pass:hover,
        .btn-toggle-pass:focus {
            background-color: #F1F5F9;
            border-color: #CBD5E1;
        }

        .input-group:focus-within .btn-toggle-pass {
            background-color: #FFFFFF;
            border-color: var(--green-primary);
        }

        .btn-login {
            background-color: var(--green-dark);
            color: #FFFFFF;
            border: none;
            border-radius: 12px;
            padding: 0.78rem 1.25rem;
            min-height: 48px;
            font-weight: 700;
            font-size: 0.94rem;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 20px rgba(7, 81, 63, 0.18);
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background-color: var(--green-primary);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* =====================================================================
           TAMPILAN KHUSUS MOBILE & TABLET (<= 991.98px) — PROPORSIONAL & RAPI
           ===================================================================== */
        .mobile-hero-banner {
            display: none;
        }

        .mobile-footer-note {
            display: none;
        }

        @media (max-width: 991.98px) {
            .login-left {
                display: none;
            }

            .login-wrapper {
                flex-direction: column;
                background-color: var(--green-dark);
            }

            /* Header Kampus Proporsional (~28% tinggi layar) */
            .mobile-hero-banner {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 28vh;
                min-height: 28dvh;
                background-color: var(--green-dark);
                background-image:
                    linear-gradient(155deg, rgba(7, 81, 63, 0.92) 0%, rgba(11, 128, 103, 0.85) 65%, rgba(7, 81, 63, 0.96) 100%),
                    url('<?= base_url('assets/img/gedung-ung.jpg') ?>');
                background-size: cover;
                background-position: center;
                color: #FFFFFF;
                padding: 2rem 1.5rem 3.25rem 1.5rem;
                text-align: center;
                flex-shrink: 0;
            }

            .mobile-brand-stack {
                display: inline-flex;
                flex-direction: column;
                align-items: center;
                gap: 0.65rem;
            }

            .mobile-brand-icon {
                width: 54px;
                height: 54px;
                border-radius: 16px;
                background: rgba(255, 255, 255, 0.16);
                border: 1px solid rgba(255, 255, 255, 0.26);
                backdrop-filter: blur(8px);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.55rem;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
            }

            /* Sheet Form Putih Seimbang di Tengah Layar */
            .login-right {
                flex: 1 1 auto;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: space-between;
                background-color: #FFFFFF;
                border-radius: 30px 30px 0 0;
                margin-top: -1.85rem;
                padding: 2.25rem 1.5rem 1.5rem 1.5rem;
                position: relative;
                z-index: 3;
                box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.12);
            }

            .login-box {
                width: 100%;
                max-width: 400px;
                margin: auto 0;
            }

            .login-heading-wrap {
                text-align: center;
                margin-bottom: 1.85rem !important;
            }

            .login-heading-wrap h3 {
                font-size: 1.55rem !important;
                letter-spacing: -0.02em;
            }

            .form-label {
                margin-bottom: 0.45rem;
            }

            /* Mencegah Auto-Zoom pada Browser Ponsel saat Input Difokuskan */
            .form-control {
                font-size: 16px;
                min-height: 50px;
            }

            .btn-toggle-pass {
                min-height: 50px;
            }

            .btn-login {
                min-height: 52px;
                font-size: 0.96rem;
                margin-top: 0.35rem;
            }

            .mobile-footer-note {
                display: block;
                text-align: center;
                padding-top: 1.75rem;
                padding-bottom: env(safe-area-inset-bottom, 0px);
                font-size: 0.75rem;
                color: #94A3B8;
                flex-shrink: 0;
            }
        }

        @media (max-width: 380px) {
            .mobile-hero-banner {
                min-height: 25vh;
                padding: 1.65rem 1.15rem 2.85rem 1.15rem;
            }
            .login-right {
                padding: 1.85rem 1.25rem 1.25rem 1.25rem;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <!-- Sisi Kiri (Desktop): Foto Gedung Kampus + Identitas STACK -->
    <div class="login-left">
        <div class="brand-pill">
            <div class="brand-icon"><i class="bi bi-layers-fill"></i></div>
            <div>
                <div class="fw-bold fs-5 lh-1">STACK</div>
                <small class="opacity-75" style="font-size: 0.72rem;">Program Studi TRPL</small>
            </div>
        </div>

        <div class="left-content">
            <span class="badge bg-white text-dark fw-semibold mb-3 px-3 py-2 rounded-pill" style="font-size: 0.75rem;">
                Portal Akademik Terpadu
            </span>
            <h1 class="fw-bold mb-3" style="font-size: 2.35rem; line-height: 1.2; letter-spacing: -0.02em;">
                Sistem Terpadu Akademik, Catatan, &amp; Perkuliahan.
            </h1>
            <p class="opacity-85 small mb-0" style="line-height: 1.65; font-size: 0.92rem;">
                Akses materi perkuliahan, pengumpulan tugas, publikasi nilai, bimbingan Tugas Akhir, hingga jadwal sidang dalam satu platform terintegrasi.
            </p>

            <div class="feature-chip">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-building-check fs-3"></i>
                    <div class="small">
                        <div class="fw-semibold">Teknologi Rekayasa Perangkat Lunak</div>
                        <div class="opacity-75" style="font-size: 0.78rem;">Universitas Negeri Gorontalo</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="small opacity-75" style="position: relative; z-index: 2; font-size: 0.78rem;">
            &copy; <?= date('Y') ?> STACK • Program Studi TRPL
        </div>
    </div>

    <!-- Header Kampus Khusus Mobile -->
    <div class="mobile-hero-banner">
        <div class="mobile-brand-stack">
            <div class="mobile-brand-icon">
                <i class="bi bi-layers-fill"></i>
            </div>
            <div>
                <div class="fw-extrabold lh-1" style="font-size: 1.35rem; letter-spacing: 0.05em;">STACK</div>
                <div class="opacity-85 mt-1" style="font-size: 0.78rem;">Sistem Terpadu Akademik Catatan &amp; Perkuliahan</div>
            </div>
        </div>
    </div>

    <!-- Sisi Kanan / Form Sheet Mobile: Formulir Masuk -->
    <div class="login-right">
        <div class="login-box">
            <div class="login-heading-wrap mb-4">
                <h3 class="fw-bold mb-1" style="color: var(--text-dark); font-size: 1.45rem;">
                    Selamat Datang
                </h3>
                <p class="text-muted small mb-0">Masuk menggunakan akun akademik STACK Anda</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger small py-2 px-3 border-0 d-flex align-items-center gap-2 mb-3" style="border-radius: 11px;">
                    <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success small py-2 px-3 border-0 d-flex align-items-center gap-2 mb-3" style="border-radius: 11px;">
                    <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                    <span><?= esc(session()->getFlashdata('success')) ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login/process') ?>" method="post" id="loginForm">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="emailInput" class="form-label small fw-semibold text-dark">Email Institusi</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope field-icon"></i>
                        <input type="email"
                               name="email"
                               id="emailInput"
                               class="form-control has-left-icon"
                               placeholder="nama@ung.ac.id"
                               value="<?= old('email') ?>"
                               autocomplete="email"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="passwordInput" class="form-label small fw-semibold text-dark">Kata Sandi</label>
                    <div class="input-group">
                        <input type="password"
                               name="password"
                               id="passwordInput"
                               class="form-control"
                               placeholder="Masukkan kata sandi"
                               autocomplete="current-password"
                               required
                               style="border-right: none;">
                        <button type="button"
                                class="btn btn-toggle-pass"
                                id="togglePassBtn"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                            <i class="bi bi-eye text-muted" id="togglePassIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-login" id="submitLoginBtn">
                    <span>Masuk ke Portal</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>

        <div class="mobile-footer-note">
            &copy; <?= date('Y') ?> STACK • Prodi TRPL UNG
        </div>
    </div>
</div>

<script>
    const passInput  = document.getElementById('passwordInput');
    const toggleBtn  = document.getElementById('togglePassBtn');
    const toggleIcon = document.getElementById('togglePassIcon');
    const loginForm  = document.getElementById('loginForm');
    const submitBtn  = document.getElementById('submitLoginBtn');

    if (toggleBtn && passInput) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            toggleIcon.className = isHidden ? 'bi bi-eye-slash text-muted' : 'bi bi-eye text-muted';
        });
    }

    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', () => {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Memproses...</span>';
        });
    }
</script>
</body>
</html>