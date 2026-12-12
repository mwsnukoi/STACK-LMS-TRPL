<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $listLogs     = $logs ?? [];
    $totalLogs    = count($listLogs);
    $todayStr     = date('Y-m-d');
    $yesterdayStr = date('Y-m-d', strtotime('-1 day'));

    // Hitung statistik per peran & kategori kritis
    $countAdmin     = 0;
    $countDosen     = 0;
    $countMahasiswa = 0;
    $countCritical  = 0;

    // Kelompokkan log berdasarkan tanggal
    $groupedLogs = [];
    foreach ($listLogs as $idx => $log) {
        $rawTime   = $log['created_at'] ?? ($log['timestamp'] ?? ($log['tanggal'] ?? null));
        $dateKey   = $rawTime ? date('Y-m-d', strtotime($rawTime)) : 'unknown';
        $aksiRaw   = strtoupper((string) ($log['action'] ?? ($log['aksi'] ?? 'SYSTEM_LOG')));
        $actorRole = strtolower(trim((string) ($log['actor_role'] ?? 'system')));

        if ($actorRole === 'admin') {
            $countAdmin++;
        } elseif ($actorRole === 'dosen') {
            $countDosen++;
        } elseif ($actorRole === 'mahasiswa') {
            $countMahasiswa++;
        }

        $isCritical = str_contains($aksiRaw, 'DELETE')
            || str_contains($aksiRaw, 'REMOVE')
            || str_contains($aksiRaw, 'ARCHIVE')
            || str_contains($aksiRaw, 'UPDATE_GRADE');

        if ($isCritical) {
            $countCritical++;
        }

        if ($dateKey === $todayStr) {
            $dateLabel = 'Hari Ini — ' . date('d M Y');
        } elseif ($dateKey === $yesterdayStr) {
            $dateLabel = 'Kemarin — ' . date('d M Y', strtotime('-1 day'));
        } elseif ($dateKey !== 'unknown') {
            $dateLabel = date('d F Y', strtotime($rawTime));
        } else {
            $dateLabel = 'Riwayat Sistem';
        }

        if (!isset($groupedLogs[$dateKey])) {
            $groupedLogs[$dateKey] = [
                'label' => $dateLabel,
                'items' => [],
            ];
        }
        $log['_index']       = $idx + 1;
        $log['_is_critical'] = $isCritical;
        $groupedLogs[$dateKey]['items'][] = $log;
    }
?>

<style>
    .audit-shell {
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

    .live-pulse-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #ECFDF5;
        color: #059669;
        border: 1px solid #A7F3D0;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
    }
    .live-pulse-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
    }

    /* Tab Utama Berdasarkan Peran */
    .role-tabs-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        border-bottom: 2px solid #F1F5F9;
        padding-bottom: 0.85rem;
        margin-bottom: 1.25rem;
    }
    .role-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #475569;
        font-size: 0.84rem;
        font-weight: 700;
        padding: 0.55rem 1rem;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.16s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .role-tab-btn:hover {
        background: #F1F5F9;
        color: #0F172A;
    }
    .role-tab-btn .tab-count {
        font-size: 0.72rem;
        font-weight: 800;
        padding: 0.15rem 0.55rem;
        border-radius: 999px;
        background: #E2E8F0;
        color: #334155;
    }

    .role-tab-btn.active[data-role="all"] {
        background: #07513F;
        border-color: #07513F;
        color: #FFFFFF;
    }
    .role-tab-btn.active[data-role="all"] .tab-count {
        background: rgba(255, 255, 255, 0.2);
        color: #FFFFFF;
    }

    .role-tab-btn.active[data-role="admin"] {
        background: #065F46;
        border-color: #065F46;
        color: #FFFFFF;
    }
    .role-tab-btn.active[data-role="admin"] .tab-count {
        background: rgba(255, 255, 255, 0.2);
        color: #FFFFFF;
    }

    .role-tab-btn.active[data-role="dosen"] {
        background: #0369A1;
        border-color: #0369A1;
        color: #FFFFFF;
    }
    .role-tab-btn.active[data-role="dosen"] .tab-count {
        background: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
    }

    .role-tab-btn.active[data-role="mahasiswa"] {
        background: #B45309;
        border-color: #B45309;
        color: #FFFFFF;
    }
    .role-tab-btn.active[data-role="mahasiswa"] .tab-count {
        background: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
    }

    /* Filter Sekunder & Pencarian */
    .audit-filter-pills {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        background-color: #F8FAFC;
        padding: 0.3rem;
        border-radius: 12px;
        border: 1px solid #E2E8F0;
    }
    .audit-pill-btn {
        border: none;
        background: transparent;
        color: #64748B;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.4rem 0.8rem;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .audit-pill-btn:hover {
        color: #1E293B;
        background-color: rgba(255, 255, 255, 0.85);
    }
    .audit-pill-btn.active {
        background-color: #1E293B;
        color: #FFFFFF;
    }

    .critical-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: 1px solid #FECACA;
        background-color: #FEF2F2;
        color: #B91C1C;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.48rem 0.85rem;
        min-height: 40px;
        border-radius: 11px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .critical-toggle-btn.active {
        background-color: #DC2626;
        border-color: #DC2626;
        color: #FFFFFF;
        box-shadow: 0 3px 10px rgba(220, 38, 38, 0.22);
    }

    .toolbar-search-box {
        position: relative;
        flex: 1 1 220px;
        max-width: 290px;
    }
    .toolbar-search-box i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 0.88rem;
        pointer-events: none;
    }
    .toolbar-search-input {
        width: 100%;
        min-height: 40px;
        background: #F8FAFC !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 11px !important;
        padding: 0.45rem 0.85rem 0.45rem 2.2rem !important;
        font-size: 0.82rem !important;
        color: #1E293B !important;
    }
    .toolbar-search-input:focus {
        background: #FFFFFF !important;
        border-color: #0B8067 !important;
        box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.1) !important;
    }

    .toolbar-date-input {
        min-height: 40px;
        background-color: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 11px !important;
        padding: 0.42rem 0.8rem !important;
        font-size: 0.81rem !important;
        font-weight: 600;
        color: #334155 !important;
        cursor: pointer;
    }

    /* Tabel Audit Padat per Tanggal */
    .date-section-block {
        margin-bottom: 1.65rem;
    }
    .date-section-block:last-child {
        margin-bottom: 0;
    }
    .date-section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    .date-section-chip {
        background-color: #F1F5F9;
        color: #334155;
        font-size: 0.75rem;
        font-weight: 800;
        padding: 0.32rem 0.85rem;
        border-radius: 999px;
        border: 1px solid #E2E8F0;
        white-space: nowrap;
    }
    .date-section-line {
        height: 1px;
        background-color: #E2E8F0;
        flex-grow: 1;
    }

    .audit-table-wrap {
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        overflow: hidden;
    }
    .audit-compact-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.83rem;
    }
    .audit-compact-table thead th {
        background-color: #F8FAFC;
        color: #64748B;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 0.72rem 1rem;
        border-bottom: 1px solid #E2E8F0;
    }
    .audit-compact-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
        transition: background-color 0.14s ease;
        cursor: pointer;
    }
    .audit-compact-table tbody tr:last-child {
        border-bottom: none;
    }
    .audit-compact-table tbody tr:hover {
        background-color: #F8FAFC;
    }
    .audit-compact-table tbody tr.is-critical-row {
        background-color: #FFFBFB;
    }
    .audit-compact-table tbody tr.is-critical-row:hover {
        background-color: #FEF2F2;
    }
    .audit-compact-table td {
        padding: 0.78rem 1rem;
        vertical-align: middle;
        color: #1E293B;
    }

    .event-code-tag {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.71rem;
        font-weight: 700;
        padding: 0.22rem 0.55rem;
        border-radius: 6px;
        letter-spacing: 0.02em;
        white-space: nowrap;
    }
    .tag-create { background-color: #DCFCE7; color: #15803D; }
    .tag-update { background-color: #DBEAFE; color: #1D4ED8; }
    .tag-toggle { background-color: #FEF3C7; color: #B45309; }
    .tag-danger { background-color: #FEE2E2; color: #B91C1C; }

    .actor-avatar-sm {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background-color: #07513F;
        color: #FFFFFF;
        font-size: 0.7rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .actor-avatar-sm.role-dosen { background-color: #0369A1; }
    .actor-avatar-sm.role-mahasiswa { background-color: #B45309; }

    .detail-truncate {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.42;
    }

    /* =========================================================================
       RESPONSIVE MOBILE LAYOUT (<= 767.98px)
       ========================================================================= */
    @media (max-width: 767.98px) {
        .audit-shell {
            padding: 1.15rem 1rem;
            border-radius: 16px;
        }

        .audit-header-box {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.85rem !important;
        }
        .audit-header-subtitle {
            padding-left: 0 !important;
            margin-top: 0.35rem;
            font-size: 0.8rem !important;
        }
        .btn-export-audit {
            width: 100%;
            justify-content: center;
        }

        /* Tab & Pill Filter Horizontal Swipeable di Mobile */
        .role-tabs-bar {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 0.65rem;
            margin-bottom: 1rem;
            gap: 0.45rem;
        }
        .role-tabs-bar::-webkit-scrollbar {
            display: none;
        }
        .role-tab-btn {
            padding: 0.48rem 0.85rem;
            font-size: 0.8rem;
        }

        .audit-toolbar-wrapper {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.65rem !important;
        }
        .audit-toolbar-left,
        .audit-toolbar-right {
            width: 100%;
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.55rem !important;
        }

        .audit-filter-pills {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            width: 100%;
        }
        .audit-filter-pills::-webkit-scrollbar {
            display: none;
        }

        .critical-toggle-btn {
            width: 100%;
        }

        .toolbar-search-box {
            max-width: 100%;
            flex: 1 1 auto;
        }

        .toolbar-date-group {
            display: flex !important;
            width: 100%;
        }
        .toolbar-date-input {
            flex: 1;
            width: 100%;
        }

        /* Ubah Tabel menjadi Kartu Terstruktur di Mobile (Tanpa Geser Horizontal) */
        .audit-table-wrap {
            border: none;
            border-radius: 0;
            overflow: visible;
        }
        .audit-compact-table,
        .audit-compact-table tbody {
            display: block;
            width: 100%;
        }
        .audit-compact-table thead {
            display: none;
        }
        .audit-compact-table tbody tr.audit-row-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 0.9rem 1rem;
            margin-bottom: 0.65rem;
            position: relative;
        }
        .audit-compact-table tbody tr.audit-row-item:last-child {
            margin-bottom: 0;
        }
        .audit-compact-table tbody tr.audit-row-item.is-critical-row {
            background: #FEF2F2;
            border-color: #FECACA;
        }
        .audit-compact-table td {
            display: block;
            padding: 0 !important;
            border: none !important;
            width: 100% !important;
        }

        /* Baris 1 Kartu Mobile: Kode Aksi (Kiri) & Jam (Kanan) */
        .audit-compact-table td.col-action {
            order: 1;
            padding-right: 4.8rem !important;
        }
        .audit-compact-table td.col-time {
            order: 1;
            position: absolute;
            top: 0.95rem;
            right: 1rem;
            width: auto !important;
            font-size: 0.72rem;
            text-align: right;
        }

        /* Baris 2 Kartu Mobile: Pelaku & Peran */
        .audit-compact-table td.col-actor {
            order: 2;
            padding-top: 0.15rem !important;
            padding-bottom: 0.25rem !important;
            border-bottom: 1px dashed #E2E8F0 !important;
        }
        .audit-compact-table td.col-actor .d-flex {
            flex-wrap: wrap;
        }
        .audit-compact-table td.col-actor .lh-sm {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }
        .audit-compact-table td.col-actor .badge {
            margin-top: 0 !important;
        }

        /* Baris 3 Kartu Mobile: Keterangan & Tombol Lihat */
        .audit-compact-table td.col-detail {
            order: 3;
            font-size: 0.81rem;
            padding-right: 2.4rem !important;
        }
        .audit-compact-table td.col-detail .detail-truncate {
            -webkit-line-clamp: 3;
        }
        .audit-compact-table td.col-btn {
            order: 4;
            position: absolute;
            bottom: 0.8rem;
            right: 0.9rem;
            width: auto !important;
        }
    }
</style>

<div class="audit-shell">
    <!-- Header Utama -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 audit-header-box">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <span class="title-accent-bar"></span>
                <h4 class="fw-bold mb-0" style="color: #1E293B; letter-spacing: -0.02em; font-size: clamp(1.1rem, 2.5vw, 1.35rem);">
                    Audit &amp; Log Aktivitas
                </h4>
                <span class="live-pulse-badge">
                    <span class="live-pulse-dot"></span> Real-Time
                </span>
            </div>
            <p class="text-muted small mb-0 ps-3 audit-header-subtitle">
                Pusat pemantauan jejak aktivitas lintas peran: administrasi sistem, perkuliahan dosen, dan aktivitas mahasiswa.
            </p>
        </div>

        <a href="<?= base_url('admin/audit-logs/export') ?>"
           class="btn btn-sm btn-light border px-3 py-2 fw-semibold d-inline-flex align-items-center btn-export-audit"
           style="border-radius: 10px; min-height: 40px; color: #07513F;">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor Excel
        </a>
    </div>

    <?php if (empty($listLogs)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-journal-text fs-1 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Belum ada catatan aktivitas sistem yang terekam.</p>
        </div>
    <?php else: ?>
        <!-- 1. TAB NAVIGASI UTAMA BERDASARKAN PERAN -->
        <div class="role-tabs-bar" id="auditRoleTabs">
            <button type="button" class="role-tab-btn active" data-role="all">
                <i class="bi bi-layers"></i> Semua
                <span class="tab-count"><?= $totalLogs ?></span>
            </button>
            <button type="button" class="role-tab-btn" data-role="admin">
                <i class="bi bi-shield-lock"></i> Admin
                <span class="tab-count"><?= $countAdmin ?></span>
            </button>
            <button type="button" class="role-tab-btn" data-role="dosen">
                <i class="bi bi-person-workspace"></i> Dosen
                <span class="tab-count"><?= $countDosen ?></span>
            </button>
            <button type="button" class="role-tab-btn" data-role="mahasiswa">
                <i class="bi bi-mortarboard"></i> Mahasiswa
                <span class="tab-count"><?= $countMahasiswa ?></span>
            </button>
        </div>

        <!-- 2. TOOLBAR FILTER SEKUNDER + KRITIS + PENCARIAN + TANGGAL -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-3 border-bottom audit-toolbar-wrapper">
            <div class="d-flex align-items-center flex-wrap gap-2 audit-toolbar-left">
                <div class="audit-filter-pills" id="auditCategoryPills">
                    <button type="button" class="audit-pill-btn active" data-cat="all">Semua Jenis</button>
                    <button type="button" class="audit-pill-btn" data-cat="create">Penambahan</button>
                    <button type="button" class="audit-pill-btn" data-cat="update">Pembaruan</button>
                    <button type="button" class="audit-pill-btn" data-cat="toggle">Status &amp; Akses</button>
                    <button type="button" class="audit-pill-btn" data-cat="danger">Arsip / Hapus</button>
                </div>

                <button type="button" id="criticalOnlyBtn" class="critical-toggle-btn" title="Tampilkan hanya aktivitas penghapusan, pengarsipan, atau perubahan nilai">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Aktivitas Kritis (<?= $countCritical ?>)</span>
                </button>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2 audit-toolbar-right">
                <div class="toolbar-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="auditSearchInput"
                           class="form-control toolbar-search-input"
                           placeholder="Cari nama, kode aksi, kelas, tugas...">
                </div>

                <div class="d-inline-flex align-items-center gap-1 toolbar-date-group">
                    <input type="date"
                           id="auditDateFilter"
                           class="form-control toolbar-date-input"
                           title="Filter tanggal kejadian">
                    <button type="button"
                            id="resetAuditDateBtn"
                            class="btn btn-sm btn-light border d-none"
                            title="Hapus filter tanggal"
                            style="border-radius: 10px; min-width: 40px; min-height: 40px;">
                        <i class="bi bi-x-lg small"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- 3. TABEL RINGKAS (DESKTOP) / KARTU TERSTRUKTUR (MOBILE) -->
        <div id="auditGroupsContainer">
            <?php foreach ($groupedLogs as $dateKey => $group): ?>
                <div class="date-section-block" data-group-date="<?= esc($dateKey) ?>">
                    <div class="date-section-header">
                        <span class="date-section-chip">
                            <i class="bi bi-calendar3 me-1 text-success"></i> <?= esc($group['label']) ?>
                        </span>
                        <span class="date-section-line"></span>
                        <small class="text-muted fw-semibold group-count-label" style="font-size: 0.74rem; white-space: nowrap;">
                            <?= count($group['items']) ?> log
                        </small>
                    </div>

                    <div class="audit-table-wrap">
                        <table class="audit-compact-table">
                            <thead>
                                <tr>
                                    <th style="width: 105px;">Waktu</th>
                                    <th style="width: 220px;">Pelaku &amp; Peran</th>
                                    <th style="width: 195px;">Kode Aksi</th>
                                    <th>Keterangan Aktivitas</th>
                                    <th style="width: 72px;" class="text-end">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($group['items'] as $log): ?>
                                    <?php
                                        $waktu      = $log['created_at'] ?? ($log['timestamp'] ?? ($log['tanggal'] ?? null));
                                        $aksiRaw    = strtoupper((string) ($log['action'] ?? ($log['aksi'] ?? 'SYSTEM_LOG')));
                                        $detail     = (string) ($log['detail'] ?? ($log['description'] ?? ($log['keterangan'] ?? '-')));
                                        $actorName  = (string) ($log['actor_name'] ?? 'Sistem');
                                        $actorRole  = (string) ($log['actor_role'] ?? 'System');
                                        $roleKey    = strtolower(trim($actorRole));
                                        $isCritical = !empty($log['_is_critical']);

                                        $catKey   = 'update';
                                        $tagClass = 'tag-update';

                                        if (str_contains($aksiRaw, 'CREATE') || str_contains($aksiRaw, 'STORE') || str_contains($aksiRaw, 'ADD')) {
                                            $catKey   = 'create';
                                            $tagClass = 'tag-create';
                                        } elseif (str_contains($aksiRaw, 'DELETE') || str_contains($aksiRaw, 'REMOVE') || str_contains($aksiRaw, 'ARCHIVE')) {
                                            $catKey   = 'danger';
                                            $tagClass = 'tag-danger';
                                        } elseif (str_contains($aksiRaw, 'TOGGLE') || str_contains($aksiRaw, 'BULK') || str_contains($aksiRaw, 'STATUS') || str_contains($aksiRaw, 'FINAL')) {
                                            $catKey   = 'toggle';
                                            $tagClass = 'tag-toggle';
                                        }

                                        $avatarRoleClass = match ($roleKey) {
                                            'dosen'     => 'role-dosen',
                                            'mahasiswa' => 'role-mahasiswa',
                                            default     => '',
                                        };

                                        $badgeRoleClass = match ($roleKey) {
                                            'dosen'     => 'bg-info-subtle text-info-emphasis',
                                            'mahasiswa' => 'bg-warning-subtle text-warning-emphasis',
                                            default     => 'bg-success-subtle text-success',
                                        };

                                        $actorInit    = strtoupper(mb_substr(trim($actorName), 0, 1)) ?: 'S';
                                        $timeClock    = $waktu ? date('H:i:s', strtotime($waktu)) : '--:--';
                                        $fullDateTime = $waktu ? date('d M Y, H:i:s', strtotime($waktu)) . ' WITA' : 'Waktu tidak tercatat';
                                        $searchStr    = strtolower($actorName . ' ' . $actorRole . ' ' . $aksiRaw . ' ' . $detail);
                                    ?>
                                    <tr class="audit-row-item <?= $isCritical ? 'is-critical-row' : '' ?>"
                                        data-role="<?= esc($roleKey) ?>"
                                        data-cat="<?= $catKey ?>"
                                        data-critical="<?= $isCritical ? '1' : '0' ?>"
                                        data-date="<?= esc($dateKey) ?>"
                                        data-search="<?= esc($searchStr) ?>"
                                        data-modal-actor="<?= esc($actorName) ?>"
                                        data-modal-role="<?= esc($actorRole) ?>"
                                        data-modal-action="<?= esc($aksiRaw) ?>"
                                        data-modal-time="<?= esc($fullDateTime) ?>"
                                        data-modal-detail="<?= esc($detail) ?>"
                                        data-modal-critical="<?= $isCritical ? 'Aktivitas Kritis / Sensitif' : 'Aktivitas Standar' ?>">
                                        <td class="col-time text-muted fw-semibold" style="font-variant-numeric: tabular-nums; white-space: nowrap;">
                                            <?= $timeClock ?> <small class="opacity-75">WITA</small>
                                        </td>
                                        <td class="col-actor">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="actor-avatar-sm <?= $avatarRoleClass ?>">
                                                    <?= esc($actorInit) ?>
                                                </span>
                                                <div class="lh-sm">
                                                    <div class="fw-bold text-dark" style="font-size: 0.81rem;"><?= esc($actorName) ?></div>
                                                    <span class="badge <?= $badgeRoleClass ?> rounded-pill mt-1" style="font-size: 0.64rem;">
                                                        <?= esc($actorRole) ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-action">
                                            <span class="event-code-tag <?= $tagClass ?>">
                                                <?= esc($aksiRaw) ?>
                                            </span>
                                            <?php if ($isCritical): ?>
                                                <i class="bi bi-exclamation-circle-fill text-danger ms-1" title="Aktivitas Kritis"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td class="col-detail">
                                            <div class="detail-truncate fw-medium" style="color: #334155;">
                                                <?= esc($detail) ?>
                                            </div>
                                        </td>
                                        <td class="col-btn text-end">
                                            <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-1" title="Lihat Detail Log">
                                                <i class="bi bi-eye text-muted"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="emptyAuditFilterState" class="text-center py-5 text-muted d-none">
            <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
            <p class="small mb-0">Tidak ditemukan rekam aktivitas yang sesuai dengan filter pada tab ini.</p>
        </div>

        <div class="d-flex justify-content-between align-items-center pt-3 mt-4 border-top flex-wrap gap-2">
            <small class="text-muted" style="font-size: 0.78rem;">
                Ketuk baris aktivitas mana pun untuk melihat rincian lengkap kejadian.
            </small>
            <small class="fw-semibold text-muted" id="auditVisibleCounterText" style="font-size: 0.78rem;">
                Menampilkan <?= $totalLogs ?> catatan aktivitas
            </small>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL DETAIL RINCIAN LOG -->
<div class="modal fade" id="auditDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header border-bottom px-4 py-3">
                <h6 class="modal-title fw-bold mb-0" style="color: #1E293B;">
                    <i class="bi bi-journal-check text-success me-2"></i>Rincian Jejak Audit
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span id="modalActionBadge" class="event-code-tag tag-update">ACTION</span>
                    <span id="modalCriticalBadge" class="badge bg-light text-secondary border rounded-pill">Standar</span>
                </div>

                <div class="bg-light rounded-3 p-3 mb-3 border" style="font-size: 0.83rem;">
                    <div class="row g-2">
                        <div class="col-4 text-muted fw-semibold">Pelaku</div>
                        <div class="col-8 fw-bold text-dark" id="modalActorName">-</div>

                        <div class="col-4 text-muted fw-semibold">Peran Akun</div>
                        <div class="col-8" id="modalActorRole">-</div>

                        <div class="col-4 text-muted fw-semibold">Waktu Kejadian</div>
                        <div class="col-8 fw-semibold" id="modalEventTime">-</div>
                    </div>
                </div>

                <div>
                    <label class="form-label small fw-bold text-muted mb-1">Keterangan Lengkap</label>
                    <div id="modalFullDetail" class="p-3 rounded-3 border bg-white small" style="color: #0F172A; line-height: 1.55;">
                        -
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-2">
                <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleTabs     = Array.from(document.querySelectorAll('#auditRoleTabs .role-tab-btn'));
    const pillButtons  = Array.from(document.querySelectorAll('#auditCategoryPills .audit-pill-btn'));
    const criticalBtn  = document.getElementById('criticalOnlyBtn');
    const searchInput  = document.getElementById('auditSearchInput');
    const dateFilter   = document.getElementById('auditDateFilter');
    const resetDateBtn = document.getElementById('resetAuditDateBtn');
    const dateGroups   = Array.from(document.querySelectorAll('.date-section-block'));
    const emptyState   = document.getElementById('emptyAuditFilterState');
    const visibleText  = document.getElementById('auditVisibleCounterText');

    let activeRole     = 'all';
    let activeCategory = 'all';
    let criticalOnly   = false;

    function applyAuditFilters() {
        const keyword = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const dateVal = dateFilter ? dateFilter.value : '';

        if (resetDateBtn) {
            resetDateBtn.classList.toggle('d-none', dateVal === '');
        }

        let totalVisible = 0;

        dateGroups.forEach(group => {
            const rows       = Array.from(group.querySelectorAll('.audit-row-item'));
            let groupVisible = 0;

            rows.forEach(row => {
                const rRole     = row.getAttribute('data-role') || '';
                const rCat      = row.getAttribute('data-cat') || '';
                const rCritical = row.getAttribute('data-critical') === '1';
                const rDate     = row.getAttribute('data-date') || '';
                const rSearch   = row.getAttribute('data-search') || '';

                const matchRole     = activeRole === 'all' || rRole === activeRole;
                const matchCat      = activeCategory === 'all' || rCat === activeCategory;
                const matchCritical = !criticalOnly || rCritical;
                const matchDate     = dateVal === '' || rDate === dateVal;
                const matchSearch   = keyword === '' || rSearch.includes(keyword);

                if (matchRole && matchCat && matchCritical && matchDate && matchSearch) {
                    row.classList.remove('d-none');
                    groupVisible++;
                    totalVisible++;
                } else {
                    row.classList.add('d-none');
                }
            });

            group.classList.toggle('d-none', groupVisible === 0);
            const countLabel = group.querySelector('.group-count-label');
            if (countLabel) {
                countLabel.textContent = groupVisible + ' log';
            }
        });

        if (emptyState) emptyState.classList.toggle('d-none', totalVisible > 0);
        if (visibleText) visibleText.textContent = 'Menampilkan ' + totalVisible + ' catatan aktivitas';
    }

    roleTabs.forEach(tab => {
        tab.addEventListener('click', function () {
            roleTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            activeRole = this.getAttribute('data-role') || 'all';
            applyAuditFilters();
        });
    });

    pillButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            pillButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.getAttribute('data-cat') || 'all';
            applyAuditFilters();
        });
    });

    if (criticalBtn) {
        criticalBtn.addEventListener('click', function () {
            criticalOnly = !criticalOnly;
            this.classList.toggle('active', criticalOnly);
            applyAuditFilters();
        });
    }

    if (searchInput) searchInput.addEventListener('input', applyAuditFilters);
    if (dateFilter)  dateFilter.addEventListener('change', applyAuditFilters);
    if (resetDateBtn) {
        resetDateBtn.addEventListener('click', function () {
            dateFilter.value = '';
            applyAuditFilters();
        });
    }

    // Buka Modal Detail saat baris diklik
    const modalEl = document.getElementById('auditDetailModal');
    if (modalEl && typeof bootstrap !== 'undefined') {
        const bsModal = new bootstrap.Modal(modalEl);
        document.querySelectorAll('.audit-row-item').forEach(row => {
            row.addEventListener('click', function () {
                const actionText   = this.getAttribute('data-modal-action') || '-';
                const criticalText = this.getAttribute('data-modal-critical') || 'Aktivitas Standar';
                const isCrit       = this.getAttribute('data-critical') === '1';

                document.getElementById('modalActorName').textContent = this.getAttribute('data-modal-actor') || '-';
                document.getElementById('modalActorRole').textContent = this.getAttribute('data-modal-role') || '-';
                document.getElementById('modalEventTime').textContent = this.getAttribute('data-modal-time') || '-';
                document.getElementById('modalFullDetail').textContent = this.getAttribute('data-modal-detail') || '-';

                const actionBadge = document.getElementById('modalActionBadge');
                actionBadge.textContent = actionText;

                const critBadge = document.getElementById('modalCriticalBadge');
                critBadge.textContent = criticalText;
                critBadge.className = isCrit
                    ? 'badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill'
                    : 'badge bg-light text-secondary border rounded-pill';

                bsModal.show();
            });
        });
    }
});
</script>

<?= $this->endSection() ?>