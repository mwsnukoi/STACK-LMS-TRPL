<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'STACK - Sistem Terpadu Akademik Catatan dan Perkuliahan') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-dark: #07513F;
            --green-primary: #0B8067;
            --green-soft: #DDF3EC;
            --bg-page: #F3F6F8;
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --mobile-topbar-height: 64px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            max-width: 100%;
            overflow-x: clip;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-dark);
            margin: 0;
        }

        /* =====================================================================
           SIDEBAR DESKTOP & MOBILE DRAWER (FIXED HEADER & FOOTER, SCROLLABLE MIDDLE)
           ===================================================================== */
        .sidebar {
            width: 260px;
            background-color: var(--green-dark);
            color: #FFFFFF;
            height: 100vh;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            padding: 1.25rem 0.9rem 1.1rem;
            z-index: 1055;
            overflow: hidden;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.08);
        }

        @media (min-width: 992px) {
            .sidebar.collapsed {
                transform: translateX(-100%);
            }
        }

        .sidebar-top-fixed {
            flex-shrink: 0;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 0.25rem 0.45rem 1.1rem;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            margin-bottom: 0.65rem;
            cursor: pointer;
            user-select: none;
            transition: opacity 0.2s;
        }
        .brand-logo:hover {
            opacity: 0.9;
        }
        .brand-logo .icon-box {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .btn-close-mobile-sidebar {
            display: none;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            flex-shrink: 0;
        }

        /* Area Tengah yang Bisa di-Scroll (Dashboard s.d. Notifikasi) */
        .sidebar-scroll-menu {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 4px;
            margin-right: -4px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.24) transparent;
        }
        .sidebar-scroll-menu::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll-menu::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-scroll-menu::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.24);
            border-radius: 999px;
        }
        .sidebar-scroll-menu::-webkit-scrollbar-thumb:hover {
            background-color: rgba(255, 255, 255, 0.4);
        }

        /* Area Bawah Tetap (Profil Saya & Keluar — Tidak Ikut Terscroll) */
        .sidebar-bottom-fixed {
            flex-shrink: 0;
            padding-top: 0.75rem;
            margin-top: 0.65rem;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 10px 13px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 4px;
            transition: all 0.2s;
        }
        .nav-menu a:hover {
            background-color: rgba(255, 255, 255, 0.09);
            color: #FFFFFF;
        }
        .nav-menu a.active {
            background-color: var(--green-primary);
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            width: calc(100% - 260px);
        }
        .main-wrapper.expanded {
            margin-left: 0;
            width: 100%;
        }

        .floating-toggle-brand {
            display: none;
            position: fixed;
            top: 1.25rem;
            left: 1.25rem;
            z-index: 1030;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            background-color: var(--green-dark);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.88rem;
            padding: 8px 14px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(7, 81, 63, 0.22);
            user-select: none;
        }
        @media (min-width: 992px) {
            .floating-toggle-brand.visible {
                display: inline-flex;
            }
        }

        .mobile-topbar {
            display: none;
        }

        .sidebar-mobile-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(2px);
            z-index: 1050;
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .sidebar-mobile-backdrop.show {
            display: block;
            opacity: 1;
        }

        .content-body {
            padding: 2rem 2.25rem;
            width: 100%;
        }

        /* =====================================================================
           CUSTOM MODERN CONFIRMATION MODAL & TOAST NOTIFICATION STACK
           ===================================================================== */
        #stackConfirmModal {
            padding: 0 !important;
        }
        #stackConfirmModal .modal-dialog {
            max-width: 390px;
            width: calc(100vw - 2.25rem);
            margin: 1.25rem auto;
            min-height: calc(100dvh - 2.5rem);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #stackConfirmModal .modal-content {
            width: 100%;
            border-radius: 22px !important;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24) !important;
            padding: 1.65rem 1.5rem 1.45rem;
            text-align: center;
        }
        .confirm-icon-ring {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            margin: 0 auto 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            transition: all 0.2s ease;
        }
        .confirm-icon-ring.tone-primary {
            background: linear-gradient(135deg, #E6F4F0 0%, #D1FAE5 100%);
            color: #07513F;
            box-shadow: 0 8px 20px rgba(7, 81, 63, 0.14);
        }
        .confirm-icon-ring.tone-warning {
            background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
            color: #B45309;
            box-shadow: 0 8px 20px rgba(217, 119, 6, 0.14);
        }
        .confirm-icon-ring.tone-danger {
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            color: #DC2626;
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.14);
        }
        .confirm-modal-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 0.45rem;
            letter-spacing: -0.01em;
        }
        .confirm-modal-desc {
            font-size: 0.88rem;
            color: #64748B;
            line-height: 1.6;
            margin-bottom: 1.45rem;
        }
        .confirm-modal-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
        }
        .btn-confirm-cancel {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.86rem;
            min-height: 44px;
            transition: all 0.15s ease;
        }
        .btn-confirm-cancel:hover {
            background: #E2E8F0;
            color: #0F172A;
        }
        .btn-confirm-ok {
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.86rem;
            min-height: 44px;
            color: #FFFFFF;
            transition: all 0.15s ease;
        }
        .btn-confirm-ok.tone-primary {
            background: linear-gradient(135deg, #07513F 0%, #0B8067 100%);
            box-shadow: 0 6px 16px rgba(7, 81, 63, 0.24);
        }
        .btn-confirm-ok.tone-primary:hover {
            filter: brightness(1.06);
        }
        .btn-confirm-ok.tone-warning {
            background: linear-gradient(135deg, #D97706 0%, #F59E0B 100%);
            box-shadow: 0 6px 16px rgba(217, 119, 6, 0.24);
        }
        .btn-confirm-ok.tone-warning:hover {
            filter: brightness(1.05);
        }
        .btn-confirm-ok.tone-danger {
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.24);
        }
        .btn-confirm-ok.tone-danger:hover {
            filter: brightness(1.05);
        }

        /* Modern Floating Toast Notification */
        .stack-toast-container {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 1090;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            max-width: 390px;
            width: calc(100% - 2.5rem);
            pointer-events: none;
        }
        .stack-toast-card {
            pointer-events: auto;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 0.9rem 1rem;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.14);
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            animation: toastSlideIn 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes toastSlideIn {
            from { opacity: 0; transform: translateY(-12px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .stack-toast-icon {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .stack-toast-card.is-success .stack-toast-icon {
            background: #D1FAE5;
            color: #07513F;
        }
        .stack-toast-card.is-error .stack-toast-icon {
            background: #FEE2E2;
            color: #DC2626;
        }

        /* =====================================================================
           RESPONSIF MOBILE & TABLET (< 992px) — FIXED TOPBAR DIAM DI ATAS
           ===================================================================== */
        @media (max-width: 991.98px) {
            .sidebar {
                width: 270px;
                transform: translateX(-100%);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .btn-close-mobile-sidebar {
                display: inline-flex;
            }

            .main-wrapper,
            .main-wrapper.expanded {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .floating-toggle-brand {
                display: none !important;
            }

            .mobile-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                min-height: var(--mobile-topbar-height);
                z-index: 1040;
                background-color: var(--green-dark);
                color: #FFFFFF;
                padding: 0.65rem 1rem;
                padding-top: calc(0.65rem + env(safe-area-inset-top, 0px));
                box-shadow: 0 3px 14px rgba(7, 81, 63, 0.22);
            }

            .btn-mobile-hamburger {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                background: rgba(255, 255, 255, 0.12);
                color: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.35rem;
                cursor: pointer;
                transition: background 0.15s ease;
            }
            .btn-mobile-hamburger:active {
                background: rgba(255, 255, 255, 0.24);
            }

            .mobile-role-badge {
                background: rgba(255, 255, 255, 0.15);
                color: #FFFFFF;
                font-size: 0.74rem;
                font-weight: 700;
                padding: 0.32rem 0.75rem;
                border-radius: 999px;
                letter-spacing: 0.02em;
            }

            .content-body {
                padding: calc(var(--mobile-topbar-height) + env(safe-area-inset-top, 0px) + 1rem) 0.9rem 2.5rem;
            }

            .stack-toast-container {
                top: calc(var(--mobile-topbar-height) + env(safe-area-inset-top, 0px) + 0.65rem);
                right: 0.75rem;
                width: calc(100% - 1.5rem);
            }
        }

        /* =====================================================================
           THUMB-FRIENDLY MOBILE CARD VIEW (<= 767.98px) — MIN 44PX TOUCH TARGET
           ===================================================================== */
        @media (max-width: 767.98px) {
            .page-sheet-card,
            .admin-users-sheet,
            .admin-courses-sheet,
            .audit-stream-shell {
                padding: 1.15rem 0.95rem !important;
                border-radius: 18px !important;
            }

            .page-sheet-title {
                font-size: 1.2rem !important;
            }

            .stack-drawer {
                width: 100vw !important;
                max-width: 100vw !important;
            }

            .table-responsive {
                overflow-x: visible !important;
            }

            .modern-bulk-table,
            .modern-bulk-table tbody,
            .modern-bulk-table tr {
                display: block !important;
                width: 100% !important;
            }

            .modern-bulk-table thead {
                display: block !important;
                margin-bottom: 0.75rem;
            }
            .modern-bulk-table thead tr {
                display: flex !important;
                align-items: center;
                background: #F8FAFC;
                border: 1px solid #E2E8F0;
                border-radius: 14px;
                padding: 0.35rem 0.85rem;
                min-height: 46px;
            }
            .modern-bulk-table thead th {
                display: none !important;
            }
            .modern-bulk-table thead th:first-child {
                display: flex !important;
                align-items: center;
                gap: 10px;
                width: 100% !important;
                padding: 0 !important;
                border: none !important;
                text-transform: none !important;
                font-size: 0.82rem !important;
                color: #334155 !important;
            }
            .modern-bulk-table thead th:first-child::after {
                content: 'Pilih Semua Data';
                font-weight: 700;
            }

            .touch-checkbox-wrap {
                width: 44px;
                height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                cursor: pointer;
                flex-shrink: 0;
                margin: -6px 0 -6px -8px;
            }
            .touch-checkbox-wrap:active {
                background-color: rgba(11, 128, 103, 0.12);
            }
            .touch-checkbox-wrap .bulk-checkbox {
                width: 20px;
                height: 20px;
            }

            .modern-bulk-table tbody tr {
                display: grid !important;
                grid-template-columns: 1fr auto;
                grid-template-areas:
                    "identity status"
                    "meta1    meta2"
                    "actions  actions";
                align-items: center;
                gap: 0.45rem 0.65rem;
                background: #FFFFFF;
                border: 1.5px solid #E2E8F0;
                border-radius: 16px;
                padding: 0.85rem 0.95rem;
                margin-bottom: 0.75rem;
                box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
                transition: border-color 0.15s ease, background-color 0.15s ease;
            }
            .modern-bulk-table tbody tr.row-selected {
                border-color: #0B8067;
                background-color: #F0FDF9;
            }

            .modern-bulk-table tbody td {
                display: block !important;
                padding: 0 !important;
                border: none !important;
                width: auto !important;
            }

            .modern-bulk-table tbody td:nth-child(1) {
                grid-area: identity;
                justify-self: start;
                align-self: center;
                z-index: 2;
            }

            .modern-bulk-table tbody td:nth-child(2) {
                grid-area: identity;
                align-self: end;
                padding-left: 84px !important;
                font-size: 0.74rem !important;
                font-weight: 700 !important;
                color: #64748B !important;
                line-height: 1.1;
                margin-top: 24px;
            }

            .modern-bulk-table tbody td:nth-child(3) {
                grid-area: identity;
                align-self: start;
                padding-left: 40px !important;
                padding-bottom: 14px !important;
                min-width: 0;
            }
            .modern-bulk-table tbody td:nth-child(3) .text-truncate,
            .modern-bulk-table tbody td:nth-child(3) small {
                display: none !important;
            }

            .modern-bulk-table tbody td.col-card-status {
                grid-area: status;
                justify-self: end;
                align-self: start;
            }

            .modern-bulk-table tbody td.col-card-meta-left {
                grid-area: meta1;
                justify-self: start;
                padding-top: 0.45rem !important;
                margin-top: 0.25rem;
                border-top: 1px dashed #F1F5F9 !important;
                width: 100% !important;
            }

            .modern-bulk-table tbody td.col-card-meta-right {
                grid-area: meta2;
                justify-self: end;
                padding-top: 0.45rem !important;
                margin-top: 0.25rem;
                border-top: 1px dashed #F1F5F9 !important;
            }

            .modern-bulk-table tbody td:last-child {
                grid-area: actions;
                width: 100% !important;
                padding-top: 0.55rem !important;
                margin-top: 0.15rem;
                border-top: 1px solid #F1F5F9 !important;
            }
            .modern-bulk-table tbody td:last-child > div {
                display: flex !important;
                width: 100% !important;
                justify-content: flex-end !important;
                gap: 0.5rem !important;
            }
            .modern-bulk-table tbody td:last-child .btn,
            .modern-bulk-table tbody td:last-child .btn-ta-toggle {
                min-width: 44px !important;
                min-height: 44px !important;
                padding: 0.5rem 0.9rem !important;
                font-size: 0.82rem !important;
                border-radius: 12px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            .floating-bulk-bar {
                left: 50%;
                bottom: 14px;
                width: calc(100% - 1.25rem);
                padding: 0.65rem 0.85rem;
                gap: 0.45rem;
                border-radius: 16px;
                justify-content: space-between;
            }
            .floating-bulk-bar form {
                flex: 1 1 auto;
                justify-content: flex-end;
            }
            .btn-bulk-pill {
                min-height: 40px;
                padding: 0.45rem 0.7rem;
                font-size: 0.75rem;
            }

            .timeline-track {
                padding-left: 1.85rem !important;
            }
            .timeline-track::before {
                left: 11px !important;
            }
            .timeline-node-badge {
                left: -1.85rem !important;
                width: 26px !important;
                height: 26px !important;
                font-size: 0.75rem !important;
            }
            .timeline-entry {
                padding: 0.85rem 0.95rem !important;
            }
        }

        /* =====================================================================
           KOMPONEN UI GLOBAL STACK
           ===================================================================== */
        .card-modern {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 1.35rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .btn-stack {
            background-color: var(--green-dark);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.55rem 1rem;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-stack:hover { background-color: var(--green-primary); color: #fff; }
        .link-action { color: var(--green-primary); font-size: 0.82rem; font-weight: 600; text-decoration: none; }
        .link-action:hover { text-decoration: underline; }

        .table-responsive {
            -webkit-overflow-scrolling: touch;
        }

        .modal { z-index: 1065 !important; }
        .modal-backdrop {
            z-index: 1060 !important;
            background-color: rgba(15, 23, 42, 0.55) !important;
            backdrop-filter: blur(2px);
        }
        .modal-content {
            background-color: #FFFFFF !important;
            color: var(--text-dark) !important;
            border: 1px solid #E2E8F0 !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18) !important;
            overflow: hidden;
        }
        .modal-header {
            background-color: #F8FAFC !important;
            border-bottom: 1px solid #E2E8F0 !important;
            padding: 1.15rem 1.5rem !important;
        }
        .modal-title {
            color: var(--green-dark) !important;
            font-weight: 700 !important;
            font-size: 1rem !important;
        }
        .modal-body {
            background-color: #FFFFFF !important;
            padding: 1.5rem !important;
        }
        .modal-footer {
            background-color: #F8FAFC !important;
            border-top: 1px solid #E2E8F0 !important;
            padding: 1rem 1.5rem !important;
        }
        .form-label {
            color: var(--text-dark) !important;
            font-weight: 600 !important;
            font-size: 0.84rem !important;
            margin-bottom: 0.4rem !important;
        }
        .form-control, .form-select {
            background-color: #FFFFFF !important;
            border: 1px solid #CBD5E1 !important;
            border-radius: 10px !important;
            padding: 0.6rem 0.9rem !important;
            font-size: 0.9rem !important;
            color: var(--text-dark) !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--green-primary) !important;
            box-shadow: 0 0 0 3px rgba(11, 128, 103, 0.12) !important;
            outline: none !important;
        }

        .page-sheet-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            padding: 2rem 2.25rem;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
            width: 100%;
            margin-bottom: 1.5rem;
        }

        .page-sheet-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            flex-wrap: wrap;
            padding-bottom: 1.35rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #F1F5F9;
        }

        .page-sheet-title {
            font-size: 1.45rem;
            font-weight: 800;
            color: #1E293B;
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
        }

        .course-grid-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 1.15rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-decoration: none;
            color: inherit;
            transition: all 0.2s;
        }

        .course-grid-card:hover {
            border-color: #07513F;
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(7, 81, 63, 0.07);
            color: inherit;
        }

        .course-cover {
            height: 112px;
            border-radius: 12px;
            background: linear-gradient(135deg, #E6F4F0 0%, #D1ECE4 100%);
            color: #07513F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.1rem;
            margin-bottom: 0.9rem;
        }

        .tag-pill {
            display: inline-block;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 3px 9px;
            border-radius: 6px;
            margin-bottom: 0.4rem;
        }

        .dosen-mini-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #07513F;
            color: #FFFFFF;
            font-size: 0.72rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stack-drawer { z-index: 1065 !important; }
        .stack-drawer .offcanvas-header {
            position: relative;
            padding: 1.35rem 3.25rem 1rem 1.5rem;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
        }
        .stack-drawer .offcanvas-title {
            font-size: 1.12rem;
            font-weight: 800;
            color: #1E293B;
            letter-spacing: -0.01em;
        }
        .stack-drawer .btn-close-drawer {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            color: #64748B;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.15s ease;
            z-index: 10;
        }
        .stack-drawer .btn-close-drawer:hover {
            background: #E2E8F0;
            color: #0F172A;
        }
        .offcanvas-backdrop.show { opacity: 0.22; }
    </style>
</head>
<body>
<?php
    date_default_timezone_set('Asia/Makassar');
    $role            = session()->get('role');
    $uri             = uri_string();
    $isMhsAkhir      = false;
    $unreadChatCount = 0;

    if (in_array($role, ['Mahasiswa', 'Dosen'], true)) {
        $dbLayout  = \Config\Database::connect();
        $uidLayout = (int) session()->get('user_id');

        if (class_exists(\App\Libraries\TelegramNotifier::class)) {
            $lastDlCheck = (int) (session()->get('last_h1_deadline_check') ?? 0);
            if (time() - $lastDlCheck >= 600) {
                session()->set('last_h1_deadline_check', time());
                try {
                    (new \App\Libraries\TelegramNotifier())->triggerAutomaticDeadlineReminders();
                } catch (\Throwable $e) {
                    // Abaikan agar tidak mengganggu tampilan halaman
                }
            }
        }

        if ($role === 'Mahasiswa') {
            $mhsRow     = $dbLayout->table('users')->select('is_final_student')->where('user_id', $uidLayout)->get()->getRowArray();
            $isMhsAkhir = (int) ($mhsRow['is_final_student'] ?? 0) === 1;
        }

        if ($dbLayout->tableExists('conversations') && $dbLayout->tableExists('messages')) {
            $unreadChatCount = $dbLayout->table('messages')
                ->join('conversations', 'conversations.conversation_id = messages.conversation_id')
                ->groupStart()
                    ->where('conversations.user_one_id', $uidLayout)
                    ->orWhere('conversations.user_two_id', $uidLayout)
                ->groupEnd()
                ->where('messages.sender_id !=', $uidLayout)
                ->where('messages.is_read', 0)
                ->countAllResults();
        }
    }
?>

<div class="sidebar-mobile-backdrop" id="sidebarMobileBackdrop"></div>

<aside class="sidebar" id="appSidebar">
    <!-- BAGIAN ATAS TETAP (LOGO STACK) -->
    <div class="sidebar-top-fixed">
        <div class="brand-logo" id="sidebarLogoBtn" title="Klik untuk menyembunyikan sidebar">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box"><i class="bi bi-layers-fill"></i></div>
                <div>
                    <div class="fw-bold fs-6 lh-1">STACK</div>
                    <small class="opacity-75" style="font-size: 0.68rem;">Akademik &amp; Perkuliahan</small>
                </div>
            </div>
            <button type="button" class="btn-close-mobile-sidebar" id="closeMobileSidebarBtn" aria-label="Tutup Menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <!-- BAGIAN TENGAH YANG DAPAT DI-SCROLL (DASHBOARD S.D. NOTIFIKASI) -->
    <div class="sidebar-scroll-menu">
        <nav class="nav-menu">
            <a href="<?= base_url('dashboard') ?>" class="<?= $uri === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <?php if ($role === 'Mahasiswa'): ?>
                <a href="<?= base_url('mahasiswa/courses') ?>" class="<?= str_starts_with($uri, 'mahasiswa/courses') ? 'active' : '' ?>">
                    <i class="bi bi-book"></i> Mata Kuliah
                </a>
                <a href="<?= base_url('mahasiswa/materials') ?>" class="<?= str_starts_with($uri, 'mahasiswa/materials') ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-pdf"></i> Materi
                </a>
                <a href="<?= base_url('mahasiswa/assignments') ?>" class="<?= str_starts_with($uri, 'mahasiswa/assignments') ? 'active' : '' ?>">
                    <i class="bi bi-journal-check"></i> Tugas &amp; Pengumpulan
                </a>
                <a href="<?= base_url('mahasiswa/grades') ?>" class="<?= str_starts_with($uri, 'mahasiswa/grades') ? 'active' : '' ?>">
                    <i class="bi bi-award"></i> Nilai
                </a>
                <a href="<?= base_url('mahasiswa/chat') ?>" class="<?= str_starts_with($uri, 'mahasiswa/chat') ? 'active' : '' ?> justify-content-between">
                    <span class="d-flex align-items-center" style="gap: 12px;">
                        <i class="bi bi-chat-dots-fill"></i> Pesan
                    </span>
                    <?php if ($unreadChatCount > 0): ?>
                        <span class="badge rounded-pill bg-warning text-dark fw-bold" style="font-size: 0.7rem;">
                            <?= $unreadChatCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <?php if ($isMhsAkhir): ?>
                    <a href="<?= base_url('mahasiswa/bimbingan') ?>" class="<?= str_starts_with($uri, 'mahasiswa/bimbingan') ? 'active' : '' ?>">
                        <i class="bi bi-chat-square-text"></i> Bimbingan TA
                    </a>
                    <a href="<?= base_url('mahasiswa/proposal-terbuka') ?>" class="<?= str_starts_with($uri, 'mahasiswa/proposal-terbuka') ? 'active' : '' ?>">
                        <i class="bi bi-folder2-open"></i> Proposal Terbuka
                    </a>
                    <a href="<?= base_url('mahasiswa/proposal-tertutup') ?>" class="<?= str_starts_with($uri, 'mahasiswa/proposal-tertutup') ? 'active' : '' ?>">
                        <i class="bi bi-shield-check"></i> Proposal Tertutup
                    </a>
                    <a href="<?= base_url('mahasiswa/sidang') ?>" class="<?= str_starts_with($uri, 'mahasiswa/sidang') ? 'active' : '' ?>">
                        <i class="bi bi-calendar-event"></i> Jadwal Sidang
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('mahasiswa/notifications') ?>" class="<?= str_starts_with($uri, 'mahasiswa/notifications') ? 'active' : '' ?>">
                    <i class="bi bi-bell"></i> Notifikasi
                </a>

            <?php elseif ($role === 'Dosen'): ?>
                <a href="<?= base_url('dosen/courses') ?>" class="<?= str_starts_with($uri, 'dosen/courses') ? 'active' : '' ?>">
                    <i class="bi bi-book"></i> Mata Kuliah Diampu
                </a>
                <a href="<?= base_url('dosen/materials') ?>" class="<?= str_starts_with($uri, 'dosen/materials') ? 'active' : '' ?>">
                    <i class="bi bi-cloud-upload"></i> Kelola Materi
                </a>
                <a href="<?= base_url('dosen/assignments') ?>" class="<?= str_starts_with($uri, 'dosen/assignments') ? 'active' : '' ?>">
                    <i class="bi bi-clipboard-plus"></i> Kelola Tugas
                </a>
                <a href="<?= base_url('dosen/grading') ?>" class="<?= str_starts_with($uri, 'dosen/grading') ? 'active' : '' ?>">
                    <i class="bi bi-check2-square"></i> Pengumpulan &amp; Nilai
                </a>
                <a href="<?= base_url('dosen/chat') ?>" class="<?= str_starts_with($uri, 'dosen/chat') ? 'active' : '' ?> justify-content-between">
                    <span class="d-flex align-items-center" style="gap: 12px;">
                        <i class="bi bi-chat-dots-fill"></i> Pesan
                    </span>
                    <?php if ($unreadChatCount > 0): ?>
                        <span class="badge rounded-pill bg-warning text-dark fw-bold" style="font-size: 0.7rem;">
                            <?= $unreadChatCount ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('dosen/availability') ?>" class="<?= str_starts_with($uri, 'dosen/availability') ? 'active' : '' ?>">
                    <i class="bi bi-calendar-plus"></i> Ketersediaan Bimbingan
                </a>
                <a href="<?= base_url('dosen/bimbingan') ?>" class="<?= str_starts_with($uri, 'dosen/bimbingan') ? 'active' : '' ?>">
                    <i class="bi bi-chat-square-text"></i> Antrean &amp; Riwayat TA
                </a>
                <a href="<?= base_url('dosen/seminar-proposal') ?>" class="<?= str_starts_with($uri, 'dosen/seminar-proposal') ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-easel"></i> Seminar Proposal
                </a>
                <a href="<?= base_url('dosen/seminar-hasil') ?>" class="<?= str_starts_with($uri, 'dosen/seminar-hasil') ? 'active' : '' ?>">
                    <i class="bi bi-clipboard-data"></i> Seminar Hasil
                </a>
                <a href="<?= base_url('dosen/ujian-skripsi') ?>" class="<?= str_starts_with($uri, 'dosen/ujian-skripsi') ? 'active' : '' ?>">
                    <i class="bi bi-mortarboard"></i> Ujian Skripsi
                </a>
                <a href="<?= base_url('dosen/sidang') ?>" class="<?= str_starts_with($uri, 'dosen/sidang') ? 'active' : '' ?>">
                    <i class="bi bi-calendar-event"></i> Jadwal Sidang
                </a>
                <a href="<?= base_url('dosen/notifications') ?>" class="<?= str_starts_with($uri, 'dosen/notifications') ? 'active' : '' ?>">
                    <i class="bi bi-bell"></i> Notifikasi
                </a>

            <?php elseif ($role === 'Admin'): ?>
                <a href="<?= base_url('admin/users') ?>" class="<?= str_starts_with($uri, 'admin/users') ? 'active' : '' ?>">
                    <i class="bi bi-people-fill"></i> Data Pengguna &amp; Akses
                </a>
                <a href="<?= base_url('admin/courses') ?>" class="<?= str_starts_with($uri, 'admin/courses') ? 'active' : '' ?>">
                    <i class="bi bi-journal-bookmark-fill"></i> Data Mata Kuliah
                </a>
                <a href="<?= base_url('admin/pembimbing') ?>" class="<?= str_starts_with($uri, 'admin/pembimbing') ? 'active' : '' ?>">
                    <i class="bi bi-person-lines-fill"></i> Penetapan Pembimbing
                </a>
                <a href="<?= base_url('admin/sidang') ?>" class="<?= str_starts_with($uri, 'admin/sidang') ? 'active' : '' ?>">
                    <i class="bi bi-calendar3"></i> Manajemen Jadwal Sidang
                </a>
                <a href="<?= base_url('admin/audit-logs') ?>" class="<?= str_starts_with($uri, 'admin/audit-logs') ? 'active' : '' ?>">
                    <i class="bi bi-clock-history"></i> Audit / Log Aktivitas
                </a>
            <?php endif; ?>
        </nav>
    </div>

    <!-- BAGIAN BAWAH TETAP (PROFIL SAYA & KELUAR — TIDAK IKUT TERSCROLL) -->
    <div class="sidebar-bottom-fixed">
        <nav class="nav-menu">
            <?php if ($role === 'Mahasiswa'): ?>
                <a href="<?= base_url('mahasiswa/profile') ?>" class="<?= str_starts_with($uri, 'mahasiswa/profile') ? 'active' : '' ?>">
                    <i class="bi bi-person-circle"></i> Profil Saya
                </a>
            <?php elseif ($role === 'Dosen'): ?>
                <a href="<?= base_url('dosen/profile') ?>" class="<?= str_starts_with($uri, 'dosen/profile') ? 'active' : '' ?>">
                    <i class="bi bi-person-circle"></i> Profil Saya
                </a>
            <?php endif; ?>
            <a href="<?= base_url('logout') ?>"
               class="text-warning mb-0"
               data-confirm="Apakah Anda yakin ingin keluar dari sesi aplikasi STACK saat ini?"
               data-confirm-title="Keluar dari STACK"
               data-confirm-ok="Ya, Keluar"
               data-confirm-tone="warning"
               data-confirm-icon="bi-box-arrow-left">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </a>
        </nav>
    </div>
</aside>

<div class="floating-toggle-brand" id="floatingLogoBtn" title="Klik untuk menampilkan sidebar">
    <i class="bi bi-layers-fill"></i>
    <span>STACK</span>
</div>

<!-- TOAST NOTIFICATION MODERN (POJOK KANAN ATAS) -->
<div class="stack-toast-container" id="stackToastContainer">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="stack-toast-card is-success" role="alert">
            <div class="stack-toast-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="flex-grow-1" style="min-width: 0;">
                <div class="fw-bold text-dark" style="font-size: 0.84rem;">Berhasil</div>
                <div class="text-muted" style="font-size: 0.8rem; line-height: 1.45;"><?= session()->getFlashdata('success') ?></div>
            </div>
            <button type="button" class="btn-close btn-sm" onclick="this.closest('.stack-toast-card').remove()"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="stack-toast-card is-error" role="alert">
            <div class="stack-toast-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div class="flex-grow-1" style="min-width: 0;">
                <div class="fw-bold text-dark" style="font-size: 0.84rem;">Perhatian</div>
                <div class="text-muted" style="font-size: 0.8rem; line-height: 1.45;"><?= session()->getFlashdata('error') ?></div>
            </div>
            <button type="button" class="btn-close btn-sm" onclick="this.closest('.stack-toast-card').remove()"></button>
        </div>
    <?php endif; ?>
</div>

<div class="main-wrapper" id="mainWrapper">
    <header class="mobile-topbar">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn-mobile-hamburger" id="mobileMenuOpenBtn" aria-label="Buka Menu Navigasi">
                <i class="bi bi-list"></i>
            </button>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-layers-fill fs-5"></i>
                <span class="fw-bold tracking-tight" style="font-size: 1rem;">STACK</span>
            </div>
        </div>
        <?php if ($role): ?>
            <span class="mobile-role-badge"><?= esc($role) ?></span>
        <?php endif; ?>
    </header>

    <main class="content-body">
        <?= $this->renderSection('content') ?>
    </main>
</div>

<!-- ========================================================================= -->
<!-- CUSTOM PROFESSIONAL CONFIRMATION MODAL (MENGGANTIKAN POP-UP BROWSER)      -->
<!-- ========================================================================= -->
<div class="modal fade" id="stackConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="confirm-icon-ring tone-primary" id="stackConfirmIconRing">
                <i class="bi bi-question-circle-fill" id="stackConfirmIcon"></i>
            </div>
            <h5 class="confirm-modal-title" id="stackConfirmTitle">Konfirmasi Tindakan</h5>
            <p class="confirm-modal-desc" id="stackConfirmMessage">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
            <div class="confirm-modal-actions">
                <button type="button" class="btn btn-confirm-cancel" data-bs-dismiss="modal" id="stackConfirmCancelBtn">
                    Batal
                </button>
                <button type="button" class="btn btn-confirm-ok tone-primary" id="stackConfirmOkBtn">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar            = document.getElementById('appSidebar');
    const mainWrapper        = document.getElementById('mainWrapper');
    const sidebarLogoBtn     = document.getElementById('sidebarLogoBtn');
    const floatingLogoBtn    = document.getElementById('floatingLogoBtn');
    const mobileMenuOpenBtn  = document.getElementById('mobileMenuOpenBtn');
    const closeMobileBtn     = document.getElementById('closeMobileSidebarBtn');
    const mobileBackdrop     = document.getElementById('sidebarMobileBackdrop');

    function isMobileView() {
        return window.innerWidth < 992;
    }

    function openMobileSidebar() {
        sidebar.classList.add('mobile-open');
        mobileBackdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileSidebar() {
        sidebar.classList.remove('mobile-open');
        mobileBackdrop.classList.remove('show');
        document.body.style.overflow = '';
    }

    if (isMobileView()) {
        closeMobileSidebar();
    }

    if (sidebarLogoBtn) {
        sidebarLogoBtn.addEventListener('click', function () {
            if (isMobileView()) {
                closeMobileSidebar();
            } else {
                const isCollapsed = sidebar.classList.toggle('collapsed');
                mainWrapper.classList.toggle('expanded', isCollapsed);
                floatingLogoBtn.classList.toggle('visible', isCollapsed);
            }
        });
    }

    if (floatingLogoBtn) {
        floatingLogoBtn.addEventListener('click', function () {
            sidebar.classList.remove('collapsed');
            mainWrapper.classList.remove('expanded');
            floatingLogoBtn.classList.remove('visible');
        });
    }

    if (mobileMenuOpenBtn) {
        mobileMenuOpenBtn.addEventListener('click', openMobileSidebar);
    }

    if (closeMobileBtn) {
        closeMobileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            closeMobileSidebar();
        });
    }
    if (mobileBackdrop) {
        mobileBackdrop.addEventListener('click', closeMobileSidebar);
    }

    sidebar.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', function () {
            if (isMobileView() && !this.hasAttribute('data-confirm')) {
                closeMobileSidebar();
            }
        });
    });

    window.addEventListener('resize', function () {
        if (!isMobileView()) {
            closeMobileSidebar();
        }
    });

    // Auto-dismiss Toast Notification setelah 4.5 detik
    setTimeout(function () {
        document.querySelectorAll('.stack-toast-card').forEach(function (toast) {
            toast.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-10px)';
            setTimeout(() => toast.remove(), 360);
        });
    }, 4500);

    // =========================================================================
    // GLOBAL MODERN CONFIRMATION HANDLER (MENANGKAP ONCLICK, ONSUBMIT & DINAMIS)
    // =========================================================================
    const confirmModalEl = document.getElementById('stackConfirmModal');
    const confirmModal   = new bootstrap.Modal(confirmModalEl);
    const titleEl        = document.getElementById('stackConfirmTitle');
    const msgEl          = document.getElementById('stackConfirmMessage');
    const okBtn          = document.getElementById('stackConfirmOkBtn');
    const iconRing       = document.getElementById('stackConfirmIconRing');
    const iconEl         = document.getElementById('stackConfirmIcon');

    let pendingAction = null;

    function detectConfirmStyle(message, el) {
        const lower = (message || '').toLowerCase();
        let title   = el.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
        let okText  = el.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan';
        let tone    = el.getAttribute('data-confirm-tone') || '';
        let icon    = el.getAttribute('data-confirm-icon') || '';

        if (!tone) {
            if (lower.includes('hapus') || lower.includes('keluarkan') || lower.includes('batalkan') || lower.includes('nonaktifkan') || lower.includes('putuskan')) {
                tone = 'danger';
            } else if (lower.includes('arsip')) {
                tone = 'warning';
            } else {
                tone = 'primary';
            }
        }

        if (!el.getAttribute('data-confirm-title')) {
            if (lower.includes('nonaktifkan') || lower.includes('putuskan')) {
                title = 'Nonaktifkan Pemberitahuan';
                okText = 'Ya, Nonaktifkan';
            } else if (lower.includes('aktifkan kembali')) {
                title = 'Aktifkan Kembali Kelas';
                okText = 'Ya, Aktifkan';
            } else if (lower.includes('arsipkan')) {
                title = 'Arsipkan Mata Kuliah';
                okText = 'Ya, Arsipkan';
            } else if (lower.includes('duplikat')) {
                title = 'Duplikat Mata Kuliah';
                okText = 'Ya, Duplikat';
            } else if (lower.includes('hapus')) {
                title = 'Konfirmasi Penghapusan';
                okText = 'Ya, Hapus';
            } else if (lower.includes('keluarkan')) {
                title = 'Keluarkan Mahasiswa';
                okText = 'Ya, Keluarkan';
            }
        }

        if (!icon) {
            if (lower.includes('aktifkan')) icon = 'bi-arrow-counterclockwise';
            else if (lower.includes('arsip')) icon = 'bi-archive-fill';
            else if (lower.includes('duplikat')) icon = 'bi-copy';
            else if (tone === 'danger') icon = 'bi-trash3-fill';
            else if (tone === 'warning') icon = 'bi-exclamation-triangle-fill';
            else icon = 'bi-check-circle-fill';
        }

        return { title, okText, tone, icon };
    }

    function openStackConfirm(message, triggerEl, callback) {
        if (isMobileView()) {
            closeMobileSidebar();
        }

        const cfg = detectConfirmStyle(message, triggerEl);

        titleEl.textContent = cfg.title;
        msgEl.textContent   = message;
        okBtn.textContent   = cfg.okText;

        iconRing.className = 'confirm-icon-ring tone-' + cfg.tone;
        okBtn.className    = 'btn btn-confirm-ok tone-' + cfg.tone;
        iconEl.className   = 'bi ' + cfg.icon;

        pendingAction = callback;
        confirmModal.show();
    }

    okBtn.addEventListener('click', function () {
        confirmModal.hide();
        if (typeof pendingAction === 'function') {
            const fn = pendingAction;
            pendingAction = null;
            fn();
        }
    });

    // 1. Konversi atribut inline onclick="return confirm(...)" & onsubmit="return confirm(...)" menjadi data-confirm
    document.querySelectorAll('[onclick*="confirm("]').forEach(function (el) {
        const raw = el.getAttribute('onclick') || '';
        const match = raw.match(/confirm\((['"`])([\s\S]*?)\1\)/);
        if (match && match[2]) {
            el.setAttribute('data-confirm', match[2]);
            el.removeAttribute('onclick');
        }
    });

    document.querySelectorAll('form[onsubmit*="confirm("]').forEach(function (formEl) {
        const raw = formEl.getAttribute('onsubmit') || '';
        const match = raw.match(/confirm\((['"`])([\s\S]*?)\1\)/);
        if (match && match[2]) {
            const submitBtn = formEl.querySelector('button[type="submit"], input[type="submit"]') || formEl;
            submitBtn.setAttribute('data-confirm', match[2]);
            formEl.removeAttribute('onsubmit');
        }
    });

    // 2. Event Delegation Global: bekerja untuk elemen statis MAUPUN elemen dinamis di dalam modal
    document.addEventListener('click', function (e) {
        const targetEl = e.target.closest('[data-confirm]');
        if (!targetEl) return;

        const message = targetEl.getAttribute('data-confirm') || '';
        if (!message) return;

        e.preventDefault();
        e.stopPropagation();

        document.querySelectorAll('.anchored-popover-menu.show').forEach(m => m.classList.remove('show'));
        document.querySelectorAll('.popover-trigger-btn.active').forEach(b => b.classList.remove('active'));

        const form = targetEl.closest('form');
        const href = targetEl.getAttribute('href');

        openStackConfirm(message, targetEl, function () {
            if (form) {
                form.submit();
            } else if (href && href !== '#') {
                window.location.href = href;
            }
        });
    }, true);
});
</script>
</body>
</html>