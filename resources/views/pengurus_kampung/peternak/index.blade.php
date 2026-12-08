@extends('layouts.app')

@section('title', 'Direktori Data Peternak — Pengurus Kampung')

@section('styles')
<style>
    /* Page Header */
    .peternak-page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.75rem;
    }

    .peternak-page-header h1 {
        font-size: 1.7rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--text-heading);
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 0.25rem;
    }

    .peternak-page-header h1 .title-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(139, 92, 246, 0.14);
        color: #7c3aed;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    [data-theme="dark"] .peternak-page-header h1 .title-icon {
        background: rgba(139, 92, 246, 0.2);
        color: #c4b5fd;
    }

    .peternak-page-header p {
        color: var(--text-secondary);
        font-size: 0.92rem;
        margin: 0;
    }

    /* KPI Stats Grid (4 Balanced Columns) */
    .peternak-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.15rem;
        margin-bottom: 1.5rem;
    }

    .kpi-card {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1.25rem 1.35rem;
        box-shadow: var(--card-shadow);
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
    }

    .kpi-card:hover {
        transform: translateY(-2px);
        border-color: var(--green-brand);
        box-shadow: var(--card-shadow-hover);
    }

    .kpi-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }

    .kpi-label {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
    }

    .kpi-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .kpi-icon-amber { background: rgba(245, 158, 11, 0.14); color: #b45309; }
    .kpi-icon-green { background: rgba(16, 185, 129, 0.14); color: #047857; }
    .kpi-icon-blue  { background: rgba(59, 130, 246, 0.14); color: #1d4ed8; }
    .kpi-icon-purple { background: rgba(139, 92, 246, 0.14); color: #6d28d9; }

    [data-theme="dark"] .kpi-icon-amber { background: rgba(245, 158, 11, 0.18); color: #fcd34d; }
    [data-theme="dark"] .kpi-icon-green { background: rgba(16, 185, 129, 0.18); color: #6ee7b7; }
    [data-theme="dark"] .kpi-icon-blue  { background: rgba(59, 130, 246, 0.18); color: #93c5fd; }
    [data-theme="dark"] .kpi-icon-purple { background: rgba(139, 92, 246, 0.18); color: #c4b5fd; }

    .kpi-value {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--text-heading);
        line-height: 1.2;
        margin-bottom: 0.3rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .kpi-value-currency {
        font-size: clamp(1.1rem, 1.45vw, 1.45rem);
    }

    .kpi-sub {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-secondary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .kpi-text-amber { color: #b45309 !important; }
    .kpi-text-green { color: #047857 !important; }
    .kpi-text-purple { color: #6d28d9 !important; }

    [data-theme="dark"] .kpi-text-amber { color: #fcd34d !important; }
    [data-theme="dark"] .kpi-text-green { color: #6ee7b7 !important; }
    [data-theme="dark"] .kpi-text-purple { color: #c4b5fd !important; }

    /* Alerts & WhatsApp Banner */
    .wa-notif-banner {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(5, 150, 105, 0.08));
        border: 1.5px solid rgba(16, 185, 129, 0.35);
        border-radius: 16px;
        padding: 1.15rem 1.35rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    [data-theme="dark"] .wa-notif-banner {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.16), rgba(5, 150, 105, 0.22));
        border-color: rgba(16, 185, 129, 0.45);
    }

    .wa-notif-title {
        margin: 0 0 3px 0;
        color: #065f46;
        font-size: 0.98rem;
        font-weight: 800;
    }

    [data-theme="dark"] .wa-notif-title {
        color: #6ee7b7;
    }

    .wa-notif-desc {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.85rem;
        line-height: 1.45;
    }

    .flash-alert {
        padding: 0.95rem 1.2rem;
        border-radius: 12px;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.88rem;
        font-weight: 600;
    }

    .flash-alert-success {
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.35);
        color: #065f46;
    }
    [data-theme="dark"] .flash-alert-success {
        color: #6ee7b7;
    }

    .flash-alert-warning {
        background: rgba(245, 158, 11, 0.12);
        border: 1px solid rgba(245, 158, 11, 0.35);
        color: #92400e;
    }
    [data-theme="dark"] .flash-alert-warning {
        color: #fcd34d;
    }

    /* Verification Status Tabs */
    .verif-tabs-bar {
        display: flex;
        gap: 0.6rem;
        margin-bottom: 1.15rem;
        flex-wrap: wrap;
    }

    .verif-tab-item {
        padding: 0.58rem 1.05rem;
        border-radius: 12px;
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--text-secondary);
        background: var(--bg-surface, var(--bg-card));
        border: 1.5px solid var(--border-color);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .verif-tab-item:hover {
        color: var(--text-heading);
        border-color: #8b5cf6;
        transform: translateY(-1px);
    }

    .verif-tab-item.active {
        background: #ede9fe;
        border-color: #8b5cf6;
        color: #6d28d9;
    }

    [data-theme="dark"] .verif-tab-item.active {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.24), rgba(124, 58, 237, 0.18));
        border-color: #8b5cf6;
        color: #ddd6fe;
    }

    .tab-icon-amber { color: #d97706; }
    .tab-icon-green { color: #059669; }
    .tab-icon-red   { color: #dc2626; }
    [data-theme="dark"] .tab-icon-amber { color: #fcd34d; }
    [data-theme="dark"] .tab-icon-green { color: #6ee7b7; }
    [data-theme="dark"] .tab-icon-red   { color: #fca5a5; }

    .verif-tab-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        background: var(--bg-muted);
        color: var(--text-secondary);
        line-height: 1.3;
    }

    .verif-tab-item.active .verif-tab-badge {
        background: #7c3aed;
        color: #ffffff;
    }

    .badge-pulse-amber {
        background: #f59e0b !important;
        color: #0f172a !important;
        font-weight: 800;
        box-shadow: 0 0 10px rgba(245, 158, 11, 0.45);
    }

    /* Filter & Search Panel */
    .filter-panel {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1rem 1.15rem;
        margin-bottom: 1.35rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        box-shadow: var(--card-shadow);
    }

    .search-input-group {
        display: flex;
        align-items: center;
        background: var(--input-bg);
        border: 1.5px solid var(--border-color);
        border-radius: 11px;
        padding: 0 0.95rem;
        height: 42px;
        gap: 0.65rem;
        flex: 1;
        min-width: 240px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .search-input-group:focus-within {
        border-color: var(--green-brand) !important;
        box-shadow: 0 0 0 3px var(--input-focus-ring);
    }

    .search-input-group input.search-inner-input {
        background: transparent !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        color: var(--text-primary);
        font-size: 0.88rem;
        width: 100%;
        height: 100%;
        padding: 0;
        font-family: inherit;
    }

    .filter-controls-group {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }

    .filter-select-peternak {
        height: 42px;
        padding: 0 2.1rem 0 0.9rem;
        background: var(--input-bg);
        border: 1.5px solid var(--border-color);
        border-radius: 11px;
        color: var(--text-primary);
        font-size: 0.86rem;
        font-weight: 500;
        font-family: inherit;
        outline: none;
        cursor: pointer;
    }

    .btn-filter-submit {
        height: 42px;
        padding: 0 1.15rem;
        background: linear-gradient(135deg, var(--green-brand), var(--green-hover));
        border: none;
        color: #ffffff;
        border-radius: 11px;
        font-weight: 700;
        font-size: 0.86rem;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-filter-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px var(--green-glow);
    }

    .btn-filter-reset {
        height: 42px;
        padding: 0 1rem;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #dc2626;
        border-radius: 11px;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    [data-theme="dark"] .btn-filter-reset {
        color: #fca5a5;
        background: rgba(239, 68, 68, 0.15);
    }

    .btn-filter-reset:hover {
        background: #ef4444;
        color: #ffffff;
    }

    /* Main Table Card */
    .peternak-list-card {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
    }

    .list-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 1.15rem 1.4rem;
        border-bottom: 1px solid var(--border-color);
    }

    .list-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-heading);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .list-card-title i {
        color: #7c3aed;
    }

    [data-theme="dark"] .list-card-title i {
        color: #c4b5fd;
    }

    .list-count-pill {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-secondary);
        background: var(--bg-muted);
        border: 1px solid var(--border-color);
        padding: 4px 11px;
        border-radius: 999px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .peternak-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
        text-align: left;
    }

    .peternak-table thead th {
        padding: 0.85rem 1rem;
        background: var(--bg-muted);
        color: var(--text-secondary);
        font-size: 0.73rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1.5px solid var(--border-color);
        white-space: nowrap;
    }

    .peternak-table tbody td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-primary);
        vertical-align: middle;
        white-space: nowrap;
    }

    .peternak-table tbody tr:last-child td {
        border-bottom: none;
    }

    .peternak-table tbody tr {
        transition: background-color 0.15s ease;
    }

    .col-no {
        width: 54px;
        text-align: center;
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--text-muted) !important;
    }

    /* Peternak Info Cell (Single-Line Clean) */
    .user-info-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .peternak-avatar-sm {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(139,92,246,0.18), rgba(124,58,237,0.12));
        border: 1px solid rgba(139,92,246,0.3);
        color: #6d28d9;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.88rem;
        flex-shrink: 0;
    }

    [data-theme="dark"] .peternak-avatar-sm {
        background: linear-gradient(135deg, rgba(139,92,246,0.28), rgba(124,58,237,0.2));
        color: #c4b5fd;
    }

    .peternak-avatar-sm.pending-avatar {
        background: rgba(245, 158, 11, 0.18);
        border-color: rgba(245, 158, 11, 0.4);
        color: #b45309;
    }

    [data-theme="dark"] .peternak-avatar-sm.pending-avatar {
        color: #fcd34d;
    }

    .peternak-name-link {
        color: var(--text-heading);
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .peternak-name-link:hover {
        color: var(--green-brand);
    }

    .phone-text {
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--text-secondary);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    /* Verification Status Badges */
    .badge-status-verif {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fef3c7;
        border: 1px solid #f59e0b;
        color: #92400e;
    }
    [data-theme="dark"] .status-menunggu {
        background: rgba(245, 158, 11, 0.15);
        border-color: rgba(245, 158, 11, 0.4);
        color: #fcd34d;
    }

    .status-terverifikasi {
        background: #d1fae5;
        border: 1px solid #10b981;
        color: #065f46;
    }
    [data-theme="dark"] .status-terverifikasi {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.4);
        color: #6ee7b7;
    }

    .status-ditolak {
        background: #fee2e2;
        border: 1px solid #ef4444;
        color: #991b1b;
    }
    [data-theme="dark"] .status-ditolak {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }

    /* Populasi Sapi Pill */
    .pop-count-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8rem;
        background: rgba(139, 92, 246, 0.1);
        color: #6d28d9;
        white-space: nowrap;
    }
    [data-theme="dark"] .pop-count-pill {
        background: rgba(139, 92, 246, 0.18);
        color: #c4b5fd;
    }

    /* Table Action Buttons */
    .action-button-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .btn-tbl {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 34px;
        padding: 0 0.75rem;
        border-radius: 9px;
        font-size: 0.77rem;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
        font-family: inherit;
    }

    .btn-action-approve {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        border: none;
    }

    .btn-action-approve:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.32);
        color: #ffffff;
    }

    .btn-action-reject {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #dc2626;
    }

    [data-theme="dark"] .btn-action-reject {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }

    .btn-action-reject:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }

    .btn-action-wa-send {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.35);
        color: #047857;
    }

    [data-theme="dark"] .btn-action-wa-send {
        background: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
    }

    .btn-action-wa-send:hover {
        background: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }

    .btn-action-wa-reject {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #dc2626;
    }
    [data-theme="dark"] .btn-action-wa-reject {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }
    .btn-action-wa-reject:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }

    .btn-action-view {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: #ffffff;
        border: none;
    }

    .btn-action-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.35);
        color: #ffffff;
    }

    /* Pagination Safety & Styling */
    .pagination-wrap {
        padding: 1rem 1.4rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .pagination-wrap nav {
        width: 100%;
    }

    .pagination-wrap svg {
        width: 16px !important;
        height: 16px !important;
    }

    /* Modal (Light & Dark Adaptive) */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(6px);
        z-index: 999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1.25rem;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content-box {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 18px;
        max-width: 600px;
        width: 100%;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
        color: var(--text-primary);
        animation: popUp 0.22s ease-out;
    }

    @keyframes popUp {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .modal-header-box {
        padding: 1.15rem 1.4rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header-box h4 {
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--text-heading);
        margin: 0;
    }

    .modal-close-btn {
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 1.5rem;
        cursor: pointer;
        line-height: 1;
        padding: 2px 6px;
        border-radius: 6px;
    }

    .modal-close-btn:hover {
        color: var(--text-heading);
        background: var(--bg-muted);
    }

    .modal-body-box {
        padding: 1.4rem;
        text-align: center;
    }

    .modal-body-box img {
        max-width: 100%;
        max-height: 70vh;
        border-radius: 12px;
        object-fit: contain;
        border: 1px solid var(--border-color);
    }

    /* Responsive Breakpoints */
    @media (max-width: 1200px) {
        .peternak-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .peternak-page-header h1 {
            font-size: 1.35rem;
        }

        .peternak-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .kpi-card {
            padding: 1rem;
        }

        .kpi-value {
            font-size: 1.35rem;
        }

        .filter-panel {
            flex-direction: column;
            align-items: stretch;
        }

        .search-input-group {
            min-width: 100%;
        }

        .filter-controls-group {
            width: 100%;
        }

        .filter-select-peternak {
            flex: 1;
        }

        .verif-tabs-bar {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 4px;
            -webkit-overflow-scrolling: touch;
        }

        .list-card-header {
            padding: 1rem;
        }

        /* Responsive Mobile Card View for Table */
        .peternak-table thead {
            display: none;
        }

        .peternak-table,
        .peternak-table tbody,
        .peternak-table tr,
        .peternak-table td {
            display: block;
            width: 100%;
        }

        .peternak-table tbody tr {
            padding: 1rem;
            border-bottom: 1.5px solid var(--border-color);
        }

        .peternak-table tbody tr:last-child {
            border-bottom: none;
        }

        .peternak-table tbody td {
            padding: 0.45rem 0;
            border-bottom: none !important;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            text-align: left !important;
        }

        .peternak-table tbody td.col-no {
            display: none;
        }

        .peternak-table tbody td::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
            flex-shrink: 0;
            min-width: 88px;
            padding-top: 2px;
        }

        .peternak-table tbody td.td-peternak {
            display: block;
            padding-bottom: 0.75rem;
            margin-bottom: 0.5rem;
            border-bottom: 1px dashed var(--border-color) !important;
        }

        .peternak-table tbody td.td-peternak::before {
            display: none;
        }

        .user-info-cell,
        .contact-location-cell {
            min-width: 0;
            max-width: 100%;
        }

        .doc-btns-wrap {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .status-sub-note {
            margin-left: 0;
            margin-right: 0;
            max-width: 100%;
        }

        .peternak-table tbody td.td-aksi {
            display: block;
            padding-top: 0.75rem;
            margin-top: 0.5rem;
            border-top: 1px dashed var(--border-color) !important;
        }

        .peternak-table tbody td.td-aksi::before {
            display: none;
        }

        .action-button-group {
            justify-content: flex-start;
            flex-wrap: wrap;
        }

        .btn-tbl {
            flex: 1;
            min-width: 100px;
            height: 38px;
        }
    }

    @media (max-width: 480px) {
        .peternak-kpi-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="mobile-header">
    <span style="font-weight: 700;"><i class="bi bi-houses"></i> Pengurus Kampung</span>
    <div style="display: flex; align-items: center; gap: 8px;">
        @include('partials.theme_toggle', ['id' => 'pengurusPeternakMobileThemeToggle', 'iconOnly' => true])
        <button class="hamburger" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
    </div>
</div>
<div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="dashboard-layout">
    @include('dashboard.partials.sidebar_pengurus_kampung')

    <main class="main-content">
        <div class="peternak-page-header">
            <div>
                <h1>
                    <span class="title-icon"><i class="bi bi-people-fill"></i></span>
                    Direktori Data Peternak
                </h1>
                <p>Verifikasi pendaftaran akun peternak baru dan kelola seluruh peternak binaan Kampung Suka Maju.</p>
            </div>
        </div>

        {{-- WhatsApp Notification Popup Banner upon Verification --}}
        @if(session('wa_url'))
            <div class="wa-notif-banner">
                <div style="display: flex; align-items: center; gap: 0.95rem; flex: 1; min-width: 240px;">
                    <div style="width: 46px; height: 46px; border-radius: 13px; background: #10b981; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.45rem; flex-shrink: 0;">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div>
                        <h4 class="wa-notif-title">
                            {{ session('verified_peternak') ? 'Akun Peternak Telah Berhasil Diverifikasi!' : 'Pemberitahuan Akun Peternak' }}
                        </h4>
                        <p class="wa-notif-desc">
                            @if(session('verified_peternak'))
                                Notifikasi aktivasi akun dan tautan login siap dikirimkan ke WhatsApp <strong>{{ session('verified_peternak') }}</strong> ({{ session('verified_phone') }}).
                            @elseif(session('rejected_peternak'))
                                Catatan penolakan pendaftaran untuk <strong>{{ session('rejected_peternak') }}</strong> siap dikirimkan via WhatsApp.
                            @else
                                Pesan resmi WhatsApp telah disiapkan untuk dikirimkan ke peternak.
                            @endif
                        </p>
                    </div>
                </div>
                <div>
                    <a href="{{ session('wa_url') }}" target="_blank" id="btnAutoWa" class="btn-tbl btn-action-approve" style="height: 40px; padding: 0 1.25rem; font-size: 0.86rem;">
                        <i class="bi bi-whatsapp"></i> Buka WhatsApp & Kirim Sekarang
                    </a>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const waUrl = @json(session('wa_url'));
                    if (waUrl) {
                        try {
                            const newWin = window.open(waUrl, '_blank');
                            if (!newWin || newWin.closed || typeof newWin.closed === 'undefined') {
                                console.log('Popup blocker prevented automatic tab open. Fallback button is visible.');
                            }
                        } catch (err) {
                            console.log('Auto open error:', err);
                        }
                    }
                });
            </script>
        @endif

        @if(session('success') && !session('wa_url'))
            <div class="flash-alert flash-alert-success">
                <i class="bi bi-check-circle-fill" style="font-size: 1.15rem;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('warning') && !session('wa_url'))
            <div class="flash-alert flash-alert-warning">
                <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.15rem;"></i>
                <span>{{ session('warning') }}</span>
            </div>
        @endif

        <!-- Metric KPI Cards -->
        <div class="peternak-kpi-grid">
            <div class="kpi-card">
                <div class="kpi-card-top">
                    <span class="kpi-label">Perlu Verifikasi</span>
                    <div class="kpi-icon kpi-icon-amber"><i class="bi bi-person-badge"></i></div>
                </div>
                <div class="kpi-value {{ $countMenunggu > 0 ? 'kpi-text-amber' : '' }}">{{ $countMenunggu }}</div>
                <div class="kpi-sub {{ $countMenunggu > 0 ? 'kpi-text-amber' : '' }}">
                    {{ $countMenunggu > 0 ? 'Menunggu persetujuan aparat' : 'Tidak ada antrean baru' }}
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-card-top">
                    <span class="kpi-label">Terverifikasi</span>
                    <div class="kpi-icon kpi-icon-green"><i class="bi bi-person-check"></i></div>
                </div>
                <div class="kpi-value">{{ $countTerverifikasi }}</div>
                <div class="kpi-sub kpi-text-green">Akun aktif siap jualan</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-card-top">
                    <span class="kpi-label">Populasi Sapi</span>
                    <div class="kpi-icon kpi-icon-blue"><i class="bi bi-piggy-bank"></i></div>
                </div>
                <div class="kpi-value">{{ $totalSapiWilayah }}</div>
                <div class="kpi-sub">Ekor dalam database</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-card-top">
                    <span class="kpi-label">Omset Penjualan</span>
                    <div class="kpi-icon kpi-icon-purple"><i class="bi bi-cash-coin"></i></div>
                </div>
                <div class="kpi-value kpi-value-currency">Rp {{ number_format($totalOmsetWilayah, 0, ',', '.') }}</div>
                <div class="kpi-sub kpi-text-purple">Total perputaran wilayah</div>
            </div>
        </div>

        <!-- Verification Status Tabs -->
        <div class="verif-tabs-bar">
            <a href="{{ route('pengurus_kampung.peternak.index', array_merge(request()->query(), ['status_verifikasi' => 'menunggu_verifikasi'])) }}"
               class="verif-tab-item {{ $filterVerifikasi === 'menunggu_verifikasi' ? 'active' : '' }}">
                <i class="bi bi-hourglass-split tab-icon-amber"></i>
                <span>Perlu Verifikasi</span>
                <span class="verif-tab-badge {{ $countMenunggu > 0 ? 'badge-pulse-amber' : '' }}">{{ $countMenunggu }}</span>
            </a>

            <a href="{{ route('pengurus_kampung.peternak.index', array_merge(request()->query(), ['status_verifikasi' => 'terverifikasi'])) }}"
               class="verif-tab-item {{ $filterVerifikasi === 'terverifikasi' ? 'active' : '' }}">
                <i class="bi bi-patch-check-fill tab-icon-green"></i>
                <span>Terverifikasi</span>
                <span class="verif-tab-badge">{{ $countTerverifikasi }}</span>
            </a>

            <a href="{{ route('pengurus_kampung.peternak.index', array_merge(request()->query(), ['status_verifikasi' => 'ditolak'])) }}"
               class="verif-tab-item {{ $filterVerifikasi === 'ditolak' ? 'active' : '' }}">
                <i class="bi bi-x-circle-fill tab-icon-red"></i>
                <span>Ditolak</span>
                <span class="verif-tab-badge">{{ $countDitolak }}</span>
            </a>

            <a href="{{ route('pengurus_kampung.peternak.index', array_merge(request()->query(), ['status_verifikasi' => 'semua'])) }}"
               class="verif-tab-item {{ $filterVerifikasi === 'semua' ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Semua Peternak</span>
                <span class="verif-tab-badge">{{ $countSemua }}</span>
            </a>
        </div>

        <!-- Filter & Pencarian Bar -->
        <form method="GET" action="{{ route('pengurus_kampung.peternak.index') }}" class="filter-panel">
            <input type="hidden" name="status_verifikasi" value="{{ $filterVerifikasi }}">

            <div class="search-input-group">
                <i class="bi bi-search" style="color: var(--text-muted); flex-shrink: 0;"></i>
                <input type="text" name="q" class="search-inner-input" value="{{ $search }}" placeholder="Cari nama peternak, NIK, alamat, atau no. telepon...">
            </div>

            <div class="filter-controls-group">
                <select name="status" onchange="this.form.submit()" class="filter-select-peternak">
                    <option value="semua" {{ $filterStatus === 'semua' ? 'selected' : '' }}>Semua Kondisi Ternak</option>
                    <option value="ada_sapi" {{ $filterStatus === 'ada_sapi' ? 'selected' : '' }}>Ada Sapi Dijual</option>
                    <option value="belum_ada_sapi" {{ $filterStatus === 'belum_ada_sapi' ? 'selected' : '' }}>Belum Ada Sapi</option>
                </select>

                <button type="submit" class="btn-filter-submit">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>

                @if($search || $filterStatus !== 'semua')
                    <a href="{{ route('pengurus_kampung.peternak.index', ['status_verifikasi' => $filterVerifikasi]) }}" class="btn-filter-reset">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Tabel List Peternak -->
        <div class="peternak-list-card">
            <div class="list-card-header">
                <h3 class="list-card-title">
                    <i class="bi bi-card-list"></i>
                    @if($filterVerifikasi === 'menunggu_verifikasi')
                        Daftar Calon Peternak (Menunggu Verifikasi)
                    @elseif($filterVerifikasi === 'terverifikasi')
                        Daftar Peternak Aktif & Terverifikasi
                    @elseif($filterVerifikasi === 'ditolak')
                        Daftar Pendaftaran Ditolak
                    @else
                        Seluruh Direktori Peternak Wilayah
                    @endif
                </h3>
                <span class="list-count-pill">Menampilkan {{ $peternaks->total() }} Data</span>
            </div>

            @if($peternaks->count() > 0)
                <div class="table-responsive">
                    <table class="peternak-table">
                        <thead>
                            <tr>
                                <th class="col-no">No</th>
                                <th>Nama Peternak</th>
                                <th>No. Telepon</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Sapi Aktif</th>
                                <th style="text-align: center; width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peternaks as $idx => $p)
                                <tr>
                                    <td class="col-no">
                                        {{ $peternaks->firstItem() + $idx }}
                                    </td>
                                    <td class="td-peternak" data-label="Peternak">
                                        <div class="user-info-cell">
                                            <div class="peternak-avatar-sm {{ $p->isMenungguVerifikasi() ? 'pending-avatar' : '' }}">
                                                {{ strtoupper(substr($p->name, 0, 2)) }}
                                            </div>
                                            <a href="{{ route('pengurus_kampung.peternak.show', $p->id) }}" class="peternak-name-link">
                                                {{ $p->name }}
                                            </a>
                                        </div>
                                    </td>
                                    <td data-label="No. Telepon">
                                        <span class="phone-text">
                                            <i class="bi bi-telephone" style="color: var(--green-brand);"></i>
                                            {{ $p->no_telepon ?: '-' }}
                                        </span>
                                    </td>
                                    <td data-label="Status" style="text-align: center;">
                                        @if($p->isMenungguVerifikasi())
                                            <span class="badge-status-verif status-menunggu">
                                                <i class="bi bi-hourglass-split"></i> Menunggu
                                            </span>
                                        @elseif($p->isTerverifikasi())
                                            <span class="badge-status-verif status-terverifikasi">
                                                <i class="bi bi-patch-check-fill"></i> Terverifikasi
                                            </span>
                                        @elseif($p->isDitolak())
                                            <span class="badge-status-verif status-ditolak">
                                                <i class="bi bi-x-circle-fill"></i> Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td data-label="Sapi Aktif" style="text-align: center;">
                                        <span class="pop-count-pill">
                                            {{ $p->sapi_aktif_count }} Ekor
                                        </span>
                                    </td>
                                    <td class="td-aksi" data-label="Aksi" style="text-align: center;">
                                        <div class="action-button-group">
                                            @if($p->isMenungguVerifikasi())
                                                <form method="POST" action="{{ route('pengurus_kampung.peternak.verifikasi', $p->id) }}" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi akun peternak {{ addslashes($p->name) }} dan membuka WhatsApp untuk mengirim akun?')">
                                                    @csrf
                                                    <button type="submit" class="btn-tbl btn-action-approve" title="Setujui & Kirim WA">
                                                        <i class="bi bi-check-lg"></i> Setujui
                                                    </button>
                                                </form>

                                                <button type="button" class="btn-tbl btn-action-reject" onclick="openRejectModal('{{ $p->id }}', '{{ addslashes($p->name) }}')" title="Tolak Pendaftaran">
                                                    <i class="bi bi-x-lg"></i> Tolak
                                                </button>
                                            @endif

                                            <a href="{{ route('pengurus_kampung.peternak.show', $p->id) }}" class="btn-tbl btn-action-view" title="Lihat Detail Lengkap Peternak">
                                                <span>Detail</span>
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($peternaks->hasPages())
                    <div class="pagination-wrap">
                        {{ $peternaks->links() }}
                    </div>
                @endif
            @else
                <div style="text-align: center; padding: 3.25rem 1.5rem;">
                    <i class="bi bi-person-x" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 0.75rem; display: block;"></i>
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-heading); margin-bottom: 0.4rem;">
                        @if($filterVerifikasi === 'menunggu_verifikasi')
                            Tidak Ada Peternak Menunggu Verifikasi
                        @else
                            Tidak Ada Data Peternak Ditemukan
                        @endif
                    </h3>
                    <p style="color: var(--text-secondary); font-size: 0.88rem; max-width: 420px; margin: 0 auto 1.25rem auto; line-height: 1.5;">
                        @if($filterVerifikasi === 'menunggu_verifikasi')
                            Seluruh permohonan pendaftaran peternak dari warga Kampung Suka Maju telah berhasil diproses dan diverifikasi.
                        @else
                            Tidak ada data peternak yang cocok dengan pencarian atau filter yang dipilih.
                        @endif
                    </p>
                    <a href="{{ route('pengurus_kampung.peternak.index', ['status_verifikasi' => 'semua']) }}" class="btn-tbl" style="background: var(--green-subtle); border: 1px solid rgba(0, 167, 64, 0.3); color: var(--green-brand); height: 38px; padding: 0 1.2rem;">
                        <i class="bi bi-arrow-clockwise"></i> Tampilkan Semua Peternak
                    </a>
                </div>
            @endif
        </div>
    </main>
</div>

<!-- Modal Peninjauan Dokumen KTP -->
<div class="modal-overlay" id="docModal" onclick="closeDocModal(event)">
    <div class="modal-content-box" onclick="event.stopPropagation()">
        <div class="modal-header-box">
            <h4 id="docModalTitle">Pratinjau Dokumen</h4>
            <button type="button" class="modal-close-btn" onclick="closeDocModal()">&times;</button>
        </div>
        <div class="modal-body-box">
            <img id="docModalImg" src="" alt="Pratinjau Dokumen">
        </div>
    </div>
</div>

<!-- Modal Tolak Pendaftaran Peternak -->
<div class="modal-overlay" id="rejectModal" onclick="closeRejectModal(event)">
    <div class="modal-content-box" onclick="event.stopPropagation()" style="max-width: 520px;">
        <div class="modal-header-box" style="border-bottom: 1px solid rgba(239,68,68,0.25);">
            <h4 style="color: #dc2626; display: flex; align-items: center; gap: 8px;">
                <i class="bi bi-exclamation-triangle-fill"></i> Tolak Pendaftaran Peternak
            </h4>
            <button type="button" class="modal-close-btn" onclick="closeRejectModal()">&times;</button>
        </div>
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="modal-body-box" style="text-align: left; padding: 1.4rem;">
                <p style="color: var(--text-secondary); font-size: 0.88rem; margin-bottom: 1rem; line-height: 1.5;">
                    Anda akan menolak pengajuan akun peternak untuk <strong id="rejectPeternakName" style="color: var(--text-heading);"></strong>. Silakan tuliskan alasan penolakan secara jelas agar dapat dikirimkan ke calon peternak via WhatsApp:
                </p>
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--text-secondary); margin-bottom: 0.5rem;">
                        Alasan / Catatan Penolakan <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea name="alasan_penolakan" rows="4" required placeholder="Contoh: Foto KTP tidak terbaca jelas atau NIK tidak sesuai domisili Kampung Suka Maju. Silakan daftar ulang dengan foto KTP yang lebih terang." style="width: 100%; padding: 0.75rem 1rem; background: var(--input-bg); border: 1.5px solid var(--input-border); border-radius: 12px; color: var(--text-primary); font-size: 0.88rem; outline: none; resize: vertical; font-family: inherit;"></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 0.65rem;">
                    <button type="button" onclick="closeRejectModal()" style="padding: 0.6rem 1.15rem; background: var(--bg-muted); border: 1px solid var(--border-color); color: var(--text-secondary); border-radius: 10px; font-weight: 600; font-size: 0.85rem; cursor: pointer;">
                        Batal
                    </button>
                    <button type="submit" style="padding: 0.6rem 1.25rem; background: linear-gradient(135deg, #ef4444, #dc2626); border: none; color: #ffffff; border-radius: 10px; font-weight: 700; font-size: 0.85rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="bi bi-x-circle"></i> Tolak & Siapkan WA
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebar-overlay').classList.toggle('open');
    }

    function openDocModal(title, imageUrl) {
        document.getElementById('docModalTitle').textContent = title;
        document.getElementById('docModalImg').src = imageUrl;
        document.getElementById('docModal').classList.add('active');
    }

    function closeDocModal() {
        document.getElementById('docModal').classList.remove('active');
    }

    function openRejectModal(id, name) {
        document.getElementById('rejectPeternakName').textContent = name;
        document.getElementById('rejectForm').action = "/pengurus-kampung/peternak/" + id + "/tolak";
        document.getElementById('rejectModal').classList.add('active');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('active');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDocModal();
            closeRejectModal();
        }
    });
</script>
@endsection
