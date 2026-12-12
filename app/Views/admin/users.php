<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listUsers     = $users ?? [];
    $currentUserId = (int) session()->get('user_id');
    $totalUsers    = count($listUsers);
    $avatarColors  = ['#07513F', '#2563EB', '#7C3AED', '#0D9488', '#D97706', '#E11D48', '#4F46E5'];
?>

<style>
    .admin-users-sheet {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 1.75rem 2rem;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .title-accent-bar {
        width: 5px;
        height: 26px;
        border-radius: 999px;
        background: linear-gradient(180deg, #07513F 0%, #0B8067 100%);
        flex-shrink: 0;
    }

    .count-pill-badge {
        background-color: #DDF3EC;
        color: #07513F;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
    }

    /* Toolbar Search + Tombol Filter Mobile */
    .search-filter-bar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
        width: 100%;
    }
    .toolbar-search-box {
        position: relative;
        flex: 1 1 220px;
    }
    .toolbar-search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 0.95rem;
        pointer-events: none;
    }
    .toolbar-search-input {
        width: 100%;
        min-height: 44px;
        background: #F8FAFC !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        padding: 0.55rem 0.95rem 0.55rem 2.45rem !important;
        font-size: 0.86rem !important;
        color: #1E293B !important;
        transition: all 0.15s ease;
    }
    .toolbar-search-input:focus {
        background: #FFFFFF !important;
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.1) !important;
    }

    .btn-toggle-filter-panel {
        min-height: 44px;
        padding: 0.5rem 1rem;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        color: #334155;
        font-size: 0.85rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .btn-toggle-filter-panel:hover,
    .btn-toggle-filter-panel.active {
        border-color: #07513F;
        color: #07513F;
        background: #F0FDF9;
    }

    .filter-dropdown-tray {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
        width: 100%;
        padding-top: 0.65rem;
    }
    @media (max-width: 767.98px) {
        .filter-dropdown-tray {
            display: none;
        }
        .filter-dropdown-tray.open {
            display: flex;
        }
        .filter-dropdown-tray .toolbar-filter-control {
            flex: 1 1 100% !important;
            max-width: 100% !important;
            min-height: 44px;
        }
    }

    .toolbar-filter-control {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        padding: 0.52rem 0.9rem !important;
        font-size: 0.84rem !important;
        font-weight: 600;
        color: #334155 !important;
        cursor: pointer;
    }

    /* Tabel Modern */
    .modern-bulk-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .modern-bulk-table thead th {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94A3B8;
        padding: 0.85rem 0.75rem;
        border-bottom: 1px solid #F1F5F9;
        white-space: nowrap;
    }
    .modern-bulk-table tbody tr {
        transition: background-color 0.15s ease;
    }
    .modern-bulk-table tbody tr:hover {
        background-color: #F8FAFC;
    }
    .modern-bulk-table tbody tr.row-selected {
        background-color: #F0FDF9;
    }
    .modern-bulk-table tbody td {
        padding: 0.92rem 0.75rem;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
        font-size: 0.86rem;
    }

    .bulk-checkbox {
        width: 18px;
        height: 18px;
        border-radius: 6px;
        border: 1.5px solid #CBD5E1;
        cursor: pointer;
        accent-color: #07513F;
    }

    .user-circle-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        color: #FFFFFF;
        font-size: 0.76rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        letter-spacing: 0.03em;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.12);
    }

    /* Role & Category Badges */
    .role-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.34rem 0.78rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .role-chip-admin {
        background-color: #FEE2E2;
        color: #B91C1C;
    }
    .role-chip-dosen {
        background-color: #DBEAFE;
        color: #1D4ED8;
    }
    .role-chip-mhs-akhir {
        background: linear-gradient(135deg, #07513F 0%, #0B8067 100%);
        color: #FFFFFF;
        box-shadow: 0 2px 8px rgba(7, 81, 63, 0.22);
    }
    .role-chip-mhs-reg {
        background-color: #DCFCE7;
        color: #15803D;
    }

    /* Status Pill Bertitik */
    .status-dot-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.3rem 0.72rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-dot-pill .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }
    .status-dot-pill.acc-active {
        background-color: #ECFDF5;
        color: #059669;
        border: 1px solid #A7F3D0;
    }
    .status-dot-pill.acc-active .dot {
        background-color: #10B981;
    }
    .status-dot-pill.acc-inactive {
        background-color: #FFF1F2;
        color: #E11D48;
        border: 1px solid #FECDD3;
    }
    .status-dot-pill.acc-inactive .dot {
        background-color: #F43F5E;
    }

    .btn-ta-toggle {
        border-radius: 9px;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.34rem 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .btn-ta-grant {
        background-color: #F0FDF4;
        color: #15803D;
        border: 1px solid #BBF7D0;
    }
    .btn-ta-grant:hover {
        background-color: #16A34A;
        color: #FFFFFF;
        border-color: #16A34A;
    }
    .btn-ta-revoke {
        background-color: #FFFBEB;
        color: #B45309;
        border: 1px solid #FDE68A;
    }
    .btn-ta-revoke:hover {
        background-color: #F59E0B;
        color: #FFFFFF;
        border-color: #F59E0B;
    }

    /* Floating Bulk Action Bar */
    .floating-bulk-bar {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translate(-50%, 140%);
        background-color: #1E293B;
        color: #FFFFFF;
        padding: 0.65rem 1rem;
        border-radius: 16px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.32);
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
        z-index: 1045;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .floating-bulk-bar.visible {
        transform: translate(-50%, 0);
    }
    .bulk-count-circle {
        min-width: 28px;
        height: 28px;
        padding: 0 8px;
        border-radius: 50%;
        background-color: #0B8067;
        color: #FFFFFF;
        font-weight: 800;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-bulk-pill {
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.78rem;
        padding: 0.44rem 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-bulk-green {
        background-color: #10B981;
        color: #FFFFFF;
    }
    .btn-bulk-green:hover {
        background-color: #059669;
    }
    .btn-bulk-amber {
        background-color: rgba(245, 158, 11, 0.18);
        color: #FCD34D;
        border-color: rgba(245, 158, 11, 0.35);
    }
    .btn-bulk-amber:hover {
        background-color: #F59E0B;
        color: #FFFFFF;
    }
    .btn-bulk-red {
        background-color: rgba(239, 68, 68, 0.18);
        color: #FCA5A5;
        border-color: rgba(239, 68, 68, 0.35);
    }
    .btn-bulk-red:hover {
        background-color: #EF4444;
        color: #FFFFFF;
    }
    .btn-bulk-close {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.06);
        color: #CBD5E1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
</style>

<!-- LEMBAR UTAMA DATA PENGGUNA & HAK AKSES (TANPA KOTAK REKAPAN ATAS) -->
<div class="admin-users-sheet">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="title-accent-bar"></span>
            <h4 class="fw-bold mb-0" style="color: #1E293B; letter-spacing: -0.02em;">Data Pengguna</h4>
            <span class="count-pill-badge"><?= $totalUsers ?></span>
        </div>

        <button type="button"
                class="btn btn-stack px-3 py-2 rounded-3"
                data-bs-toggle="offcanvas"
                data-bs-target="#drawerTambahUser"
                aria-controls="drawerTambahUser">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Akun
        </button>
    </div>

    <!-- Toolbar Pencarian + Tombol Filter Mobile -->
    <div class="mb-3 pb-2">
        <div class="search-filter-bar">
            <div class="toolbar-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="userSearchInput"
                       class="form-control toolbar-search-input"
                       placeholder="Cari nama, email, atau kode ID...">
            </div>

            <button type="button" class="btn-toggle-filter-panel d-md-none" id="toggleUserFilterBtn">
                <i class="bi bi-filter"></i> Filter
            </button>
        </div>

        <div class="filter-dropdown-tray" id="userFilterTray">
            <select id="userRoleFilter" class="form-select toolbar-filter-control" style="width: auto; min-width: 195px;">
                <option value="all">Peran: Semua Pengguna</option>
                <option value="Admin">Administrator</option>
                <option value="Dosen">Dosen Pengajar</option>
                <option value="mhs_akhir">Mahasiswa Akhir (TA)</option>
                <option value="mhs_reguler">Mahasiswa Reguler</option>
            </select>

            <select id="userStatusFilter" class="form-select toolbar-filter-control" style="width: auto; min-width: 155px;">
                <option value="all">Status: Semua</option>
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>

            <div class="text-muted small fw-semibold ms-auto d-none d-md-block" id="userVisibleCounterText" style="font-size: 0.8rem;">
                Menampilkan <?= $totalUsers ?> pengguna
            </div>
        </div>
    </div>

    <!-- Tabel Desktop / Kartu Vertikal Mobile Ramah Jempol -->
    <div class="table-responsive">
        <table class="modern-bulk-table">
            <thead>
                <tr>
                    <th style="width: 48px;" class="text-center">
                        <label class="touch-checkbox-wrap m-0" title="Pilih semua yang tampil">
                            <input type="checkbox" id="userSelectAllCheckbox" class="bulk-checkbox">
                        </label>
                    </th>
                    <th style="width: 90px;">ID AKUN</th>
                    <th>PENGGUNA &amp; EMAIL</th>
                    <th style="width: 195px;">PERAN &amp; KATEGORI</th>
                    <th style="width: 125px;">STATUS</th>
                    <th style="width: 265px;" class="text-end">PENGATURAN AKSES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listUsers as $i => $u): ?>
                    <?php
                        $userId    = (int) ($u['user_id'] ?? 0);
                        $nama      = (string) ($u['nama'] ?? '-');
                        $email     = (string) ($u['email'] ?? '-');
                        $role      = (string) ($u['role'] ?? 'Mahasiswa');
                        $isFinal   = (int) ($u['is_final_student'] ?? 0) === 1;
                        $rawStatus = strtoupper((string) ($u['status'] ?? 'ACTIVE'));
                        $isActive  = ($rawStatus === 'ACTIVE' || $rawStatus === 'AKTIF') && ((int) ($u['is_active'] ?? 1) === 1);
                        $isSelf    = ($userId === $currentUserId);

                        $roleFilterKey = $role;
                        if ($role === 'Mahasiswa') {
                            $roleFilterKey = $isFinal ? 'mhs_akhir' : 'mhs_reguler';
                        }
                        $statusFilterKey = $isActive ? 'active' : 'inactive';

                        $parts   = preg_split('/\s+/', trim($nama));
                        $inisial = '';
                        foreach (array_slice($parts, 0, 2) as $p) {
                            if ($p !== '') {
                                $inisial .= strtoupper(mb_substr($p, 0, 1));
                            }
                        }
                        if ($inisial === '') {
                            $inisial = 'US';
                        }
                        $bgColor   = $avatarColors[$i % count($avatarColors)];
                        $searchStr = strtolower($nama . ' ' . $email . ' ' . $role . ' usr-' . $userId);
                    ?>
                    <tr class="user-row"
                        data-id="<?= $userId ?>"
                        data-role="<?= esc($roleFilterKey) ?>"
                        data-status="<?= $statusFilterKey ?>"
                        data-search="<?= esc($searchStr) ?>">
                        <td class="text-center">
                            <label class="touch-checkbox-wrap m-0">
                                <input type="checkbox" class="bulk-checkbox user-row-checkbox" value="<?= $userId ?>">
                            </label>
                        </td>
                        <td class="fw-bold" style="color: #64748B; font-size: 0.8rem;">
                            USR-<?= str_pad((string) $userId, 3, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="user-circle-avatar" style="background-color: <?= $bgColor ?>;">
                                    <?= esc($inisial) ?>
                                </span>
                                <div style="min-width: 0;">
                                    <div class="fw-bold d-flex align-items-center gap-1 flex-wrap" style="color: #1E293B; line-height: 1.25; font-size: 0.88rem;">
                                        <span><?= esc($nama) ?></span>
                                        <?php if ($isSelf): ?>
                                            <span class="badge rounded-pill" style="background: #E0F2FE; color: #0369A1; font-size: 0.65rem;">
                                                Anda
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.76rem;"><?= esc($email) ?></small>
                                </div>
                            </div>
                        </td>
                        <td class="col-card-meta-left">
                            <?php if ($role === 'Admin'): ?>
                                <span class="role-chip role-chip-admin">
                                    <i class="bi bi-shield-lock-fill"></i> Admin
                                </span>
                            <?php elseif ($role === 'Dosen'): ?>
                                <span class="role-chip role-chip-dosen">
                                    <i class="bi bi-person-workspace"></i> Dosen
                                </span>
                            <?php else: ?>
                                <?php if ($isFinal): ?>
                                    <span class="role-chip role-chip-mhs-akhir">
                                        <i class="bi bi-mortarboard-fill"></i> Mahasiswa Akhir
                                    </span>
                                <?php else: ?>
                                    <span class="role-chip role-chip-mhs-reg">
                                        <i class="bi bi-person-fill"></i> Mahasiswa Reguler
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td class="col-card-status">
                            <?php if ($isActive): ?>
                                <span class="status-dot-pill acc-active">
                                    <span class="dot"></span> Aktif
                                </span>
                            <?php else: ?>
                                <span class="status-dot-pill acc-inactive">
                                    <span class="dot"></span> Nonaktif
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1 flex-wrap">
                                <?php if ($role === 'Mahasiswa'): ?>
                                    <a href="<?= base_url('admin/users/toggle-final/' . $userId) ?>"
                                       onclick="return confirm('Ubah hak akses Mahasiswa Akhir untuk <?= esc($nama, 'js') ?>?')"
                                       class="btn-ta-toggle <?= $isFinal ? 'btn-ta-revoke' : 'btn-ta-grant' ?>"
                                       title="<?= $isFinal ? 'Cabut akses Bimbingan & Sidang' : 'Berikan akses Bimbingan, Proposal & Sidang' ?>">
                                        <i class="bi <?= $isFinal ? 'bi-x-circle' : 'bi-mortarboard' ?>"></i>
                                        <?= $isFinal ? 'Cabut TA' : 'Akses TA' ?>
                                    </a>
                                <?php endif; ?>

                                <button type="button"
                                        class="btn btn-sm btn-light border rounded-3 px-2 py-1 btn-open-edit-user"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#drawerEditUser"
                                        data-id="<?= $userId ?>"
                                        data-nama="<?= esc($nama) ?>"
                                        data-email="<?= esc($email) ?>"
                                        data-role="<?= esc($role) ?>"
                                        data-final="<?= $isFinal ? '1' : '0' ?>"
                                        title="Edit Profil & Peran">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                    <span class="d-md-none ms-1 fw-semibold small">Edit</span>
                                </button>

                                <?php if (!$isSelf): ?>
                                    <a href="<?= base_url('admin/users/toggle-status/' . $userId) ?>"
                                       onclick="return confirm('<?= $isActive ? 'Nonaktifkan' : 'Aktifkan kembali' ?> akun <?= esc($nama, 'js') ?>?')"
                                       class="btn btn-sm btn-light border rounded-3 px-2 py-1 <?= $isActive ? 'text-danger' : 'text-success' ?>"
                                       title="<?= $isActive ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>">
                                        <i class="bi <?= $isActive ? 'bi-person-slash' : 'bi-person-check-fill' ?>"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="emptyUserFilterState" class="text-center py-5 text-muted d-none">
        <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
        <p class="small mb-0">Tidak ditemukan pengguna yang sesuai dengan filter atau kata kunci Anda.</p>
    </div>

    <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top flex-wrap gap-2">
        <small class="text-muted" style="font-size: 0.78rem;">
            Centang beberapa kartu untuk mengatur status atau akses Mahasiswa Akhir sekaligus.
        </small>
        <small class="fw-semibold text-muted" style="font-size: 0.78rem;">
            Total <?= $totalUsers ?> akun
        </small>
    </div>
</div>

<!-- FLOATING BULK ACTION BAR -->
<div class="floating-bulk-bar" id="userFloatingBulkBar">
    <div class="d-flex align-items-center gap-2 me-1">
        <span class="bulk-count-circle" id="userSelectedCountNum">0</span>
        <span class="small fw-semibold">dipilih</span>
    </div>

    <form action="<?= base_url('admin/users/bulk-action') ?>" method="post" class="m-0 d-inline-flex gap-2 flex-wrap">
        <?= csrf_field() ?>
        <input type="hidden" name="user_ids" id="bulkUserIdsInput" value="">

        <button type="submit" name="bulk_action" value="grant_final" class="btn-bulk-pill btn-bulk-green">
            <i class="bi bi-mortarboard-fill"></i> Akses TA
        </button>

        <button type="submit" name="bulk_action" value="activate" class="btn-bulk-pill btn-bulk-amber">
            <i class="bi bi-check-circle"></i> Aktifkan
        </button>

        <button type="submit"
                name="bulk_action"
                value="deactivate"
                class="btn-bulk-pill btn-bulk-red"
                onclick="return confirm('Nonaktifkan seluruh akun yang dipilih?');">
            <i class="bi bi-slash-circle"></i> Nonaktifkan
        </button>
    </form>

    <button type="button" class="btn-bulk-close" id="userClearSelectionBtn" title="Batalkan pilihan">
        <i class="bi bi-x-lg" style="font-size: 0.8rem;"></i>
    </button>
</div>

<!-- SIDE DRAWER 1: TAMBAH PENGGUNA BARU -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerTambahUser" aria-labelledby="drawerTambahUserLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerTambahUserLabel">Tambah Pengguna Baru</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Buat akun baru dan atur hak aksesnya di platform STACK</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form action="<?= base_url('admin/users/store') ?>" method="post" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Dr. Ahmad Fauzi, M.Kom." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="nama@kampus.ac.id" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hak Akses (Role) <span class="text-danger">*</span></label>
                    <select name="role" id="createUserRoleSelect" class="form-select" required>
                        <option value="Mahasiswa">Mahasiswa</option>
                        <option value="Dosen">Dosen Pengajar</option>
                        <option value="Admin">Administrator</option>
                    </select>
                </div>

                <div class="mb-3" id="createUserFinalGroup">
                    <label class="form-label">Kategori Mahasiswa</label>
                    <select name="is_final_student" class="form-select">
                        <option value="0">Mahasiswa Reguler (Hanya Materi &amp; Tugas)</option>
                        <option value="1">Mahasiswa Akhir (Akses Bimbingan, Proposal &amp; Sidang)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kata Sandi Awal <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 10px; min-height: 44px; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SIDE DRAWER 2: EDIT DATA PENGGUNA -->
<div class="offcanvas offcanvas-end stack-drawer" tabindex="-1" id="drawerEditUser" aria-labelledby="drawerEditUserLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="drawerEditUserLabel">Edit Pengguna &amp; Hak Akses</h5>
            <small class="text-muted" style="font-size: 0.76rem;">Perbarui profil, peran, kategori TA, atau kata sandi</small>
        </div>
        <button type="button" class="btn-close-drawer" data-bs-dismiss="offcanvas" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <form id="formEditUser" action="" method="post" class="h-100 d-flex flex-column justify-content-between">
            <?= csrf_field() ?>
            <div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" id="editUserNama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="editUserEmail" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hak Akses (Role) <span class="text-danger">*</span></label>
                    <select name="role" id="editUserRoleSelect" class="form-select" required>
                        <option value="Mahasiswa">Mahasiswa</option>
                        <option value="Dosen">Dosen Pengajar</option>
                        <option value="Admin">Administrator</option>
                    </select>
                </div>

                <div class="mb-3" id="editUserFinalGroup">
                    <label class="form-label">Kategori Mahasiswa</label>
                    <select name="is_final_student" id="editUserFinalSelect" class="form-select">
                        <option value="0">Mahasiswa Reguler (Hanya Materi &amp; Tugas)</option>
                        <option value="1">Mahasiswa Akhir (Akses Bimbingan, Proposal &amp; Sidang)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kata Sandi Baru</label>
                    <input type="password" name="password" id="editUserPassword" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti sandi">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="offcanvas" style="border-radius: 10px; min-height: 44px; font-weight: 600;">
                    Batal
                </button>
                <button type="submit" class="btn btn-stack px-4">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput   = document.getElementById('userSearchInput');
    const roleFilter    = document.getElementById('userRoleFilter');
    const statusFilter  = document.getElementById('userStatusFilter');
    const toggleFltBtn  = document.getElementById('toggleUserFilterBtn');
    const filterTray    = document.getElementById('userFilterTray');
    const rows          = Array.from(document.querySelectorAll('.user-row'));
    const emptyState    = document.getElementById('emptyUserFilterState');
    const visibleText   = document.getElementById('userVisibleCounterText');
    const selectAllCb   = document.getElementById('userSelectAllCheckbox');
    const floatingBar   = document.getElementById('userFloatingBulkBar');
    const selectedNumEl = document.getElementById('userSelectedCountNum');
    const clearSelBtn   = document.getElementById('userClearSelectionBtn');

    if (toggleFltBtn && filterTray) {
        toggleFltBtn.addEventListener('click', function () {
            filterTray.classList.toggle('open');
            this.classList.toggle('active');
        });
    }

    function applyUserFilters() {
        const keyword = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const roleVal = roleFilter ? roleFilter.value : 'all';
        const statVal = statusFilter ? statusFilter.value : 'all';

        let visibleCount = 0;

        rows.forEach(row => {
            const rowSearch = row.getAttribute('data-search') || '';
            const rowRole   = row.getAttribute('data-role') || '';
            const rowStatus = row.getAttribute('data-status') || '';

            const matchSearch = keyword === '' || rowSearch.includes(keyword);
            const matchRole   = roleVal === 'all' || rowRole === roleVal;
            const matchStatus = statVal === 'all' || rowStatus === statVal;

            if (matchSearch && matchRole && matchStatus) {
                row.classList.remove('d-none');
                visibleCount++;
            } else {
                row.classList.add('d-none');
                const cb = row.querySelector('.user-row-checkbox');
                if (cb && cb.checked) {
                    cb.checked = false;
                    row.classList.remove('row-selected');
                }
            }
        });

        if (emptyState) emptyState.classList.toggle('d-none', visibleCount > 0);
        if (visibleText) visibleText.textContent = 'Menampilkan ' + visibleCount + ' pengguna';

        syncUserSelectionUI();
    }

    if (searchInput)  searchInput.addEventListener('input', applyUserFilters);
    if (roleFilter)   roleFilter.addEventListener('change', applyUserFilters);
    if (statusFilter) statusFilter.addEventListener('change', applyUserFilters);

    function syncUserSelectionUI() {
        const visibleRows  = rows.filter(r => !r.classList.contains('d-none'));
        const checkedBoxes = visibleRows
            .map(r => r.querySelector('.user-row-checkbox'))
            .filter(cb => cb && cb.checked);

        const selectedIds = [];

        rows.forEach(row => {
            const cb = row.querySelector('.user-row-checkbox');
            if (cb && cb.checked) {
                row.classList.add('row-selected');
                selectedIds.push(cb.value);
            } else {
                row.classList.remove('row-selected');
            }
        });

        if (selectAllCb) {
            selectAllCb.checked = visibleRows.length > 0 && checkedBoxes.length === visibleRows.length;
            selectAllCb.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < visibleRows.length;
        }
        if (selectedNumEl) selectedNumEl.textContent = selectedIds.length;
        if (floatingBar)   floatingBar.classList.toggle('visible', selectedIds.length > 0);

        const bulkInput = document.getElementById('bulkUserIdsInput');
        if (bulkInput) bulkInput.value = selectedIds.join(',');
    }

    if (selectAllCb) {
        selectAllCb.addEventListener('change', function () {
            const checked = this.checked;
            rows.forEach(row => {
                if (!row.classList.contains('d-none')) {
                    const cb = row.querySelector('.user-row-checkbox');
                    if (cb) cb.checked = checked;
                }
            });
            syncUserSelectionUI();
        });
    }

    document.querySelectorAll('.user-row-checkbox').forEach(cb => {
        cb.addEventListener('change', syncUserSelectionUI);
    });

    if (clearSelBtn) {
        clearSelBtn.addEventListener('click', function () {
            document.querySelectorAll('.user-row-checkbox').forEach(cb => cb.checked = false);
            if (selectAllCb) selectAllCb.checked = false;
            syncUserSelectionUI();
        });
    }

    const createRoleSel  = document.getElementById('createUserRoleSelect');
    const createFinalGrp = document.getElementById('createUserFinalGroup');
    if (createRoleSel && createFinalGrp) {
        createRoleSel.addEventListener('change', function () {
            createFinalGrp.classList.toggle('d-none', this.value !== 'Mahasiswa');
        });
    }

    const editRoleSel  = document.getElementById('editUserRoleSelect');
    const editFinalGrp = document.getElementById('editUserFinalGroup');
    if (editRoleSel && editFinalGrp) {
        editRoleSel.addEventListener('change', function () {
            editFinalGrp.classList.toggle('d-none', this.value !== 'Mahasiswa');
        });
    }

    document.querySelectorAll('.btn-open-edit-user').forEach(btn => {
        btn.addEventListener('click', function () {
            const id      = this.getAttribute('data-id');
            const nama    = this.getAttribute('data-nama');
            const email   = this.getAttribute('data-email');
            const role    = this.getAttribute('data-role');
            const isFinal = this.getAttribute('data-final');

            document.getElementById('formEditUser').action       = '<?= base_url('admin/users/update') ?>/' + id;
            document.getElementById('editUserNama').value        = nama;
            document.getElementById('editUserEmail').value       = email;
            document.getElementById('editUserRoleSelect').value  = role;
            document.getElementById('editUserFinalSelect').value = isFinal;
            document.getElementById('editUserPassword').value    = '';

            if (editFinalGrp) {
                editFinalGrp.classList.toggle('d-none', role !== 'Mahasiswa');
            }
        });
    });
});
</script>

<?= $this->endSection() ?>