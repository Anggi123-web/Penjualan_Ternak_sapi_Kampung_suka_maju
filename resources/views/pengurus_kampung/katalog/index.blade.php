@extends('layouts.app')

@section('title', 'Katalog Penjualan — Pengurus Kampung')

@section('styles')
<style>
    /* Header */
    .kat-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .kat-page-header h1 {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--text-heading);
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 0.25rem;
    }

    .kat-page-header h1 .title-icon {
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

    [data-theme="dark"] .kat-page-header h1 .title-icon {
        background: rgba(139, 92, 246, 0.2);
        color: #c4b5fd;
    }

    .kat-page-header p {
        color: var(--text-secondary);
        font-size: 0.92rem;
        margin: 0;
    }

    .btn-sampah-top {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.62rem 1.15rem;
        background: rgba(239, 68, 68, 0.1);
        border: 1.5px solid rgba(239, 68, 68, 0.3);
        color: #dc2626;
        border-radius: 11px;
        font-weight: 700;
        font-size: 0.86rem;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    [data-theme="dark"] .btn-sampah-top {
        color: #fca5a5;
        background: rgba(239, 68, 68, 0.15);
    }

    .btn-sampah-top:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .badge-sampah-count {
        background: #ef4444;
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 999px;
        line-height: 1.2;
    }

    /* Alert */
    .flash-alert-success {
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.35);
        color: #065f46;
        padding: 0.95rem 1.2rem;
        border-radius: 12px;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.88rem;
        font-weight: 600;
    }
    [data-theme="dark"] .flash-alert-success {
        color: #6ee7b7;
    }

    /* KPI Grid */
    .kat-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.15rem;
        margin-bottom: 1.4rem;
    }

    .kat-kpi-card {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1.15rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.95rem;
        box-shadow: var(--card-shadow);
        transition: all 0.2s ease;
    }

    .kat-kpi-card:hover {
        transform: translateY(-2px);
        border-color: var(--green-brand);
    }

    .kat-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .icon-purple { background: rgba(139, 92, 246, 0.14); color: #6d28d9; }
    .icon-green  { background: rgba(16, 185, 129, 0.14); color: #047857; }
    .icon-amber  { background: rgba(245, 158, 11, 0.14); color: #b45309; }
    .icon-red    { background: rgba(239, 68, 68, 0.14);  color: #dc2626; }

    [data-theme="dark"] .icon-purple { background: rgba(139, 92, 246, 0.2); color: #c4b5fd; }
    [data-theme="dark"] .icon-green  { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
    [data-theme="dark"] .icon-amber  { background: rgba(245, 158, 11, 0.2); color: #fcd34d; }
    [data-theme="dark"] .icon-red    { background: rgba(239, 68, 68, 0.2);  color: #fca5a5; }

    .kpi-lbl {
        font-size: 0.74rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .kpi-num {
        font-size: 1.55rem;
        font-weight: 800;
        color: var(--text-heading);
        line-height: 1.15;
    }

    /* Filter Panel */
    .filter-panel {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1rem 1.15rem;
        margin-bottom: 1.35rem;
        box-shadow: var(--card-shadow);
    }

    .filter-form {
        display: flex;
        gap: 0.7rem;
        flex-wrap: wrap;
        align-items: center;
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
        flex: 2;
        min-width: 230px;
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

    .filter-select-kat {
        height: 42px;
        padding: 0 2rem 0 0.9rem;
        background: var(--input-bg);
        border: 1.5px solid var(--border-color);
        border-radius: 11px;
        color: var(--text-primary);
        font-size: 0.85rem;
        font-weight: 500;
        font-family: inherit;
        outline: none;
        cursor: pointer;
    }

    .btn-filter-apply {
        height: 42px;
        padding: 0 1.15rem;
        background: linear-gradient(135deg, var(--green-brand), var(--green-hover));
        color: #ffffff;
        border: none;
        border-radius: 11px;
        font-weight: 700;
        font-size: 0.86rem;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .btn-filter-apply:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px var(--green-glow);
    }

    .btn-filter-reset {
        height: 42px;
        padding: 0 0.95rem;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #dc2626;
        border-radius: 11px;
        font-weight: 700;
        font-size: 0.84rem;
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

    /* Clean Table Card */
    .table-container {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
    }

    .table-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 1.1rem 1.4rem;
        border-bottom: 1px solid var(--border-color);
    }

    .table-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-heading);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .table-card-title i {
        color: #7c3aed;
    }
    [data-theme="dark"] .table-card-title i {
        color: #c4b5fd;
    }

    .table-count-pill {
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

    .katalog-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 0.86rem;
    }

    .katalog-table thead th {
        background: var(--bg-muted);
        padding: 0.85rem 1rem;
        font-size: 0.73rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-secondary);
        border-bottom: 1.5px solid var(--border-color);
        white-space: nowrap;
    }

    .katalog-table tbody td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-primary);
        vertical-align: middle;
        white-space: nowrap;
    }

    .katalog-table tbody tr:last-child td {
        border-bottom: none;
    }

    .col-no {
        width: 50px;
        text-align: center;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-muted) !important;
    }

    .sapi-item-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .sapi-thumb {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        overflow: hidden;
        background: var(--bg-muted);
        flex-shrink: 0;
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
    }

    .sapi-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .sapi-title-text {
        font-weight: 700;
        color: var(--text-heading);
        font-size: 0.9rem;
    }

    .owner-name-text {
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 0.86rem;
    }

    .price-text {
        font-weight: 800;
        color: #047857;
        font-size: 0.88rem;
    }
    [data-theme="dark"] .price-text {
        color: #34d399;
    }

    /* Compact Badges */
    .kat-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-aktif {
        background: #d1fae5;
        border: 1px solid #10b981;
        color: #065f46;
    }
    [data-theme="dark"] .badge-aktif {
        background: rgba(16, 185, 129, 0.16);
        border-color: rgba(16, 185, 129, 0.4);
        color: #6ee7b7;
    }

    .badge-nonaktif {
        background: #fee2e2;
        border: 1px solid #ef4444;
        color: #991b1b;
    }
    [data-theme="dark"] .badge-nonaktif {
        background: rgba(239, 68, 68, 0.16);
        border-color: rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }

    /* Action Buttons */
    .action-btn-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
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
        border: 1px solid transparent;
        font-family: inherit;
        transition: all 0.2s ease;
    }

    .btn-icon-sq {
        width: 34px;
        padding: 0;
        font-size: 0.9rem;
    }

    .btn-toggle-deactivate {
        background: rgba(245, 158, 11, 0.12);
        color: #b45309;
        border-color: rgba(245, 158, 11, 0.35);
    }
    [data-theme="dark"] .btn-toggle-deactivate {
        background: rgba(245, 158, 11, 0.16);
        color: #fcd34d;
    }
    .btn-toggle-deactivate:hover {
        background: #f59e0b;
        border-color: #f59e0b;
        color: #ffffff;
    }

    .btn-toggle-activate {
        background: rgba(16, 185, 129, 0.12);
        color: #047857;
        border-color: rgba(16, 185, 129, 0.35);
    }
    [data-theme="dark"] .btn-toggle-activate {
        background: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
    }
    .btn-toggle-activate:hover {
        background: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }

    .btn-soft-delete {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border-color: rgba(239, 68, 68, 0.32);
    }
    [data-theme="dark"] .btn-soft-delete {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }
    .btn-soft-delete:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }

    .btn-detail-view {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: #ffffff;
        border: none;
    }
    .btn-detail-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.35);
        color: #ffffff;
    }

    .btn-outline-neutral {
        background: var(--bg-muted);
        border: 1px solid var(--border-color);
        color: var(--text-heading);
    }
    .btn-outline-neutral:hover {
        border-color: #8b5cf6;
        color: #6d28d9;
    }
    [data-theme="dark"] .btn-outline-neutral:hover {
        color: #c4b5fd;
    }

    /* Pagination */
    .pagination-wrap {
        padding: 1rem 1.4rem;
        border-top: 1px solid var(--border-color);
    }
    .pagination-wrap svg {
        width: 16px !important;
        height: 16px !important;
    }

    /* Modal Detail Katalog */
    .modal-kat {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(5px);
        z-index: 999;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .modal-kat.open {
        display: flex;
    }

    .modal-kat-card {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 18px;
        max-width: 560px;
        width: 100%;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
        animation: modalPop 0.2s ease-out;
    }

    @keyframes modalPop {
        from { transform: scale(0.96); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .modal-head {
        padding: 1.1rem 1.4rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-head h4 {
        margin: 0;
        color: var(--text-heading);
        font-size: 1.02rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modal-close {
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 1.45rem;
        cursor: pointer;
        line-height: 1;
        padding: 2px 6px;
        border-radius: 6px;
    }
    .modal-close:hover {
        background: var(--bg-muted);
        color: var(--text-heading);
    }

    .modal-body-scroll {
        padding: 1.3rem 1.4rem;
        overflow-y: auto;
    }

    .modal-foot {
        padding: 1rem 1.4rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 0.6rem;
        background: var(--bg-muted);
    }

    .modal-photo-box {
        width: 100%;
        height: 200px;
        border-radius: 12px;
        overflow: hidden;
        background: var(--bg-muted);
        border: 1px solid var(--border-color);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
    }

    .modal-photo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-group {
        background: var(--bg-muted);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0.9rem 1.05rem;
        margin-bottom: 0.9rem;
    }
    .detail-group:last-child {
        margin-bottom: 0;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        padding: 0.35rem 0;
        font-size: 0.85rem;
        border-bottom: 1px dashed var(--border-color);
    }
    .detail-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .detail-row span:first-child {
        color: var(--text-secondary);
        flex-shrink: 0;
    }
    .detail-row strong {
        color: var(--text-heading);
        text-align: right;
        word-break: break-word;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .kat-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .kat-page-header h1 {
            font-size: 1.35rem;
        }

        .kat-kpi-grid {
            gap: 0.75rem;
        }

        .kat-kpi-card {
            padding: 0.95rem;
        }

        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .search-input-group {
            min-width: 100%;
        }

        .katalog-table thead {
            display: none;
        }

        .katalog-table,
        .katalog-table tbody,
        .katalog-table tr,
        .katalog-table td {
            display: block;
            width: 100%;
            white-space: normal;
        }

        .katalog-table tbody tr {
            padding: 1rem;
            border-bottom: 1.5px solid var(--border-color);
        }

        .katalog-table tbody tr:last-child {
            border-bottom: none;
        }

        .katalog-table tbody td {
            padding: 0.4rem 0;
            border-bottom: none !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            text-align: left !important;
        }

        .katalog-table tbody td.col-no {
            display: none;
        }

        .katalog-table tbody td::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .katalog-table tbody td.td-ternak {
            display: block;
            padding-bottom: 0.7rem;
            margin-bottom: 0.4rem;
            border-bottom: 1px dashed var(--border-color) !important;
        }

        .katalog-table tbody td.td-ternak::before {
            display: none;
        }

        .katalog-table tbody td.td-aksi {
            display: block;
            padding-top: 0.75rem;
            margin-top: 0.45rem;
            border-top: 1px dashed var(--border-color) !important;
        }

        .katalog-table tbody td.td-aksi::before {
            display: none;
        }

        .action-btn-group {
            display: flex;
            width: 100%;
        }

        .btn-detail-view {
            flex: 1;
            height: 38px;
        }

        .btn-icon-sq {
            height: 38px;
            width: 42px;
        }
    }

    @media (max-width: 480px) {
        .kat-kpi-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="mobile-header">
    <span style="font-weight: 700;"><i class="bi bi-houses"></i> Pengurus Kampung</span>
    <div style="display: flex; align-items: center; gap: 8px;">
        @include('partials.theme_toggle', ['id' => 'pengurusKatalogMobileThemeToggle', 'iconOnly' => true])
        <button class="hamburger" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
    </div>
</div>
<div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="dashboard-layout">
    @include('dashboard.partials.sidebar_pengurus_kampung')

    <main class="main-content">
        {{-- Header --}}
        <div class="kat-page-header">
            <div>
                <h1>
                    <span class="title-icon"><i class="bi bi-piggy-bank-fill"></i></span>
                    Katalog Penjualan Sapi
                </h1>
                <p>Moderasi katalog ternak wilayah Kampung Suka Maju secara ringkas.</p>
            </div>
            <a href="{{ route('pengurus_kampung.katalog.sampah') }}" class="btn-sampah-top" id="btn-sampah-nav">
                <i class="bi bi-trash3"></i>
                <span>Sampah</span>
                <span class="badge-sampah-count" id="badge-sampah-count">{{ $totalSampah }}</span>
            </a>
        </div>

        @if(session('success'))
            <div class="flash-alert-success">
                <i class="bi bi-check-circle-fill" style="font-size: 1.15rem;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.35); color: #dc2626; padding: 0.95rem 1.2rem; border-radius: 12px; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 10px; font-size: 0.88rem; font-weight: 600;">
                <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.15rem;"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Stats Grid --}}
        <div class="kat-kpi-grid">
            <div class="kat-kpi-card">
                <div class="kat-kpi-icon icon-purple"><i class="bi bi-piggy-bank"></i></div>
                <div>
                    <div class="kpi-lbl">Total Katalog</div>
                    <div class="kpi-num">{{ $totalSapi }}</div>
                </div>
            </div>
            <div class="kat-kpi-card">
                <div class="kat-kpi-icon icon-green"><i class="bi bi-record-circle-fill"></i></div>
                <div>
                    <div class="kpi-lbl">Aktif Tayang</div>
                    <div class="kpi-num">{{ $totalAktif }}</div>
                </div>
            </div>
            <div class="kat-kpi-card">
                <div class="kat-kpi-icon icon-amber"><i class="bi bi-pause-circle-fill"></i></div>
                <div>
                    <div class="kpi-lbl">Dinonaktifkan</div>
                    <div class="kpi-num">{{ $totalNonaktif }}</div>
                </div>
            </div>
            <div class="kat-kpi-card">
                <div class="kat-kpi-icon icon-red"><i class="bi bi-trash3-fill"></i></div>
                <div>
                    <div class="kpi-lbl">Di Sampah</div>
                    <div class="kpi-num">{{ $totalSampah }}</div>
                </div>
            </div>
        </div>

        {{-- Filter Panel --}}
        <div class="filter-panel">
            <form method="GET" action="{{ route('pengurus_kampung.katalog.index') }}" class="filter-form">
                <div class="search-input-group">
                    <i class="bi bi-search" style="color: var(--text-muted); flex-shrink: 0;"></i>
                    <input type="text" name="search" class="search-inner-input" placeholder="Cari jenis sapi, nama peternak, atau lokasi..." value="{{ request('search') }}">
                </div>

                <select name="status" class="filter-select-kat" onchange="this.form.submit()">
                    <option value="">Semua Status Tayang</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif Saja</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif Saja</option>
                </select>

                <select name="kesehatan" class="filter-select-kat" onchange="this.form.submit()">
                    <option value="">Semua Kesehatan</option>
                    <option value="sehat" {{ request('kesehatan') === 'sehat' ? 'selected' : '' }}>Layak Budidaya</option>
                    <option value="tidak_sehat" {{ request('kesehatan') === 'tidak_sehat' ? 'selected' : '' }}>Tidak Sehat</option>
                    <option value="belum_diperiksa" {{ request('kesehatan') === 'belum_diperiksa' ? 'selected' : '' }}>Belum Diperiksa</option>
                </select>

                <button type="submit" class="btn-filter-apply">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>

                @if(request('search') || request('status') || request('kesehatan'))
                    <a href="{{ route('pengurus_kampung.katalog.index') }}" class="btn-filter-reset">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Clean Single-Line Table --}}
        <div class="table-container">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i class="bi bi-card-list"></i> Daftar Katalog Ternak
                </h3>
                <span class="table-count-pill">Menampilkan {{ $sapis->total() }} Data</span>
            </div>

            @if($sapis->isEmpty())
                <div style="text-align: center; padding: 3.5rem 1.5rem; color: var(--text-secondary);">
                    <i class="bi bi-inbox" style="font-size: 2.75rem; color: var(--text-muted); display: block; margin-bottom: 0.75rem;"></i>
                    <h3 style="color: var(--text-heading); font-size: 1.08rem; font-weight: 700; margin-bottom: 0.35rem;">Tidak Ada Data Katalog</h3>
                    <p style="font-size: 0.88rem; margin: 0;">Tidak ditemukan data sapi yang sesuai dengan filter pencarian.</p>
                </div>
            @else
                @php $sapiPayload = []; @endphp
                <div class="table-responsive">
                    <table class="katalog-table">
                        <thead>
                            <tr>
                                <th class="col-no">No</th>
                                <th>Ternak</th>
                                <th>Peternak</th>
                                <th>Harga</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center; width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sapis as $idx => $sapi)
                                @php
                                    $kesehatanLabel = match($sapi->status_kesehatan) {
                                        'sehat' => 'Layak Budidaya (Sehat)',
                                        'tidak_sehat' => 'Tidak Sehat',
                                        default => 'Belum Diperiksa',
                                    };
                                    $sapiPayload[$sapi->id] = [
                                        'id' => $sapi->id,
                                        'jenis' => $sapi->jenis,
                                        'foto' => $sapi->first_foto ? asset('storage/' . $sapi->first_foto) : '',
                                        'umur' => $sapi->umur_formatted,
                                        'bobot' => number_format($sapi->bobot, 0) . ' kg',
                                        'tipe' => $sapi->tipe_penjualan_label,
                                        'harga' => $sapi->harga_formatted,
                                        'lokasi' => $sapi->lokasi ?: 'Kampung Suka Maju',
                                        'peternak_name' => $sapi->peternak->name ?? '-',
                                        'peternak_email' => $sapi->peternak->email ?? '-',
                                        'kesehatan' => $kesehatanLabel,
                                        'is_active' => (bool) $sapi->is_active,
                                        'status_text' => $sapi->is_active ? 'Aktif Tayang' : 'Dinonaktifkan',
                                        'public_url' => route('katalog.show', $sapi->id),
                                        'toggle_url' => route('pengurus_kampung.katalog.toggle', $sapi->id),
                                        'delete_url' => route('pengurus_kampung.katalog.soft_delete', $sapi->id),
                                    ];
                                @endphp
                                <tr id="sapi-row-{{ $sapi->id }}">
                                    <td class="col-no">{{ $sapis->firstItem() + $idx }}</td>
                                    <td class="td-ternak" data-label="Ternak">
                                        <div class="sapi-item-info">
                                            <div class="sapi-thumb">
                                                @if($sapi->first_foto)
                                                    <img src="{{ asset('storage/' . $sapi->first_foto) }}" alt="{{ $sapi->jenis }}">
                                                @else
                                                    <i class="bi bi-image"></i>
                                                @endif
                                            </div>
                                            <span class="sapi-title-text">{{ $sapi->jenis }}</span>
                                        </div>
                                    </td>
                                    <td data-label="Peternak">
                                        <span class="owner-name-text">{{ $sapi->peternak->name ?? '-' }}</span>
                                    </td>
                                    <td data-label="Harga">
                                        <span class="price-text">{{ $sapi->harga_formatted }}</span>
                                    </td>
                                    <td data-label="Status" style="text-align: center;">
                                        @if($sapi->is_active)
                                            <span class="kat-badge badge-aktif"><i class="bi bi-record-circle-fill"></i> Aktif</span>
                                        @else
                                            <span class="kat-badge badge-nonaktif"><i class="bi bi-dash-circle-fill"></i> Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="td-aksi" data-label="Aksi" style="text-align: center;">
                                        <div class="action-btn-group">
                                            <form method="POST" action="{{ route('pengurus_kampung.katalog.toggle', $sapi->id) }}" style="display: inline;">
                                                @csrf
                                                @method('PUT')
                                                @if($sapi->is_active)
                                                    <button type="submit" class="btn-tbl btn-icon-sq btn-toggle-deactivate" title="Nonaktifkan sementara">
                                                        <i class="bi bi-pause-fill"></i>
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn-tbl btn-icon-sq btn-toggle-activate" title="Aktifkan kembali">
                                                        <i class="bi bi-play-fill"></i>
                                                    </button>
                                                @endif
                                            </form>

                                            <form method="POST" action="{{ route('pengurus_kampung.katalog.soft_delete', $sapi->id) }}" onsubmit="return confirm('Pindahkan katalog sapi ini ke Sampah?')" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-tbl btn-icon-sq btn-soft-delete" title="Pindahkan ke Sampah">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>

                                            <button type="button" class="btn-tbl btn-detail-view" onclick="openSapiDetail({{ $sapi->id }})" title="Lihat detail katalog">
                                                <span>Detail</span>
                                                <i class="bi bi-chevron-right"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($sapis->hasPages())
                    <div class="pagination-wrap">
                        {{ $sapis->links() }}
                    </div>
                @endif
            @endif
        </div>
    </main>
</div>

{{-- Modal Detail Katalog Ternak --}}
<div class="modal-kat" id="modalSapiDetail" onclick="closeSapiDetail(event)">
    <div class="modal-kat-card" onclick="event.stopPropagation()">
        <div class="modal-head">
            <h4>
                <i class="bi bi-piggy-bank-fill" style="color: #7c3aed;"></i>
                <span id="detModalTitle">Detail Katalog Ternak</span>
            </h4>
            <button type="button" class="modal-close" onclick="closeSapiDetail()">&times;</button>
        </div>
        <div class="modal-body-scroll">
            <div class="modal-photo-box" id="detPhotoBox">
                <i class="bi bi-image" style="font-size: 2.5rem;"></i>
            </div>

            <div class="detail-group">
                <div class="detail-row"><span>Jenis Sapi</span><strong id="detJenis">-</strong></div>
                <div class="detail-row"><span>Harga</span><strong id="detHarga" style="color: var(--green-brand);">-</strong></div>
                <div class="detail-row"><span>Umur & Bobot</span><strong id="detSpek">-</strong></div>
                <div class="detail-row"><span>Tipe Penjualan</span><strong id="detTipe">-</strong></div>
                <div class="detail-row"><span>Status Kesehatan</span><strong id="detKesehatan">-</strong></div>
                <div class="detail-row"><span>Status Tayang</span><strong id="detStatus">-</strong></div>
            </div>

            <div class="detail-group">
                <div class="detail-row"><span>Pemilik / Peternak</span><strong id="detPeternak">-</strong></div>
                <div class="detail-row"><span>Email Peternak</span><strong id="detEmail">-</strong></div>
                <div class="detail-row"><span>Lokasi Kandang</span><strong id="detLokasi">-</strong></div>
            </div>
        </div>
        <div class="modal-foot">
            <form id="detFormDelete" method="POST" onsubmit="return confirm('Pindahkan katalog sapi ini ke Sampah?')" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-tbl btn-soft-delete" style="height: 38px; padding: 0 0.95rem;">
                    <i class="bi bi-trash3"></i> Sampah
                </button>
            </form>

            <form id="detFormToggle" method="POST" style="display: inline;">
                @csrf
                @method('PUT')
                <button type="submit" id="detBtnToggle" class="btn-tbl btn-toggle-deactivate" style="height: 38px; padding: 0 1rem;">
                    <i class="bi bi-pause-fill"></i> Nonaktifkan
                </button>
            </form>

            <a id="detBtnPublic" href="#" target="_blank" class="btn-tbl btn-detail-view" style="height: 38px; padding: 0 1.05rem;">
                <i class="bi bi-box-arrow-up-right"></i> Katalog Publik
            </a>
        </div>
    </div>
</div>

<script>
    const katalogSapiData = @json($sapiPayload ?? []);

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebar-overlay').classList.toggle('open');
    }

    function openSapiDetail(id) {
        const sapi = katalogSapiData[id];
        if (!sapi) return;

        document.getElementById('detModalTitle').textContent = sapi.jenis;
        document.getElementById('detJenis').textContent = sapi.jenis;
        document.getElementById('detHarga').textContent = sapi.harga;
        document.getElementById('detSpek').textContent = sapi.umur + ' • ' + sapi.bobot;
        document.getElementById('detTipe').textContent = sapi.tipe;
        document.getElementById('detKesehatan').textContent = sapi.kesehatan;
        document.getElementById('detStatus').textContent = sapi.status_text;
        document.getElementById('detPeternak').textContent = sapi.peternak_name;
        document.getElementById('detEmail').textContent = sapi.peternak_email;
        document.getElementById('detLokasi').textContent = sapi.lokasi;

        const photoBox = document.getElementById('detPhotoBox');
        if (sapi.foto) {
            photoBox.innerHTML = '<img src="' + sapi.foto + '" alt="Foto Sapi">';
        } else {
            photoBox.innerHTML = '<i class="bi bi-image" style="font-size: 2.5rem;"></i>';
        }

        document.getElementById('detBtnPublic').href = sapi.public_url;
        document.getElementById('detFormToggle').action = sapi.toggle_url;
        document.getElementById('detFormDelete').action = sapi.delete_url;

        const btnToggle = document.getElementById('detBtnToggle');
        if (sapi.is_active) {
            btnToggle.className = 'btn-tbl btn-toggle-deactivate';
            btnToggle.innerHTML = '<i class="bi bi-pause-fill"></i> Nonaktifkan';
        } else {
            btnToggle.className = 'btn-tbl btn-toggle-activate';
            btnToggle.innerHTML = '<i class="bi bi-play-fill"></i> Aktifkan';
        }

        document.getElementById('modalSapiDetail').classList.add('open');
    }

    function closeSapiDetail(e) {
        if (!e || e.target.id === 'modalSapiDetail') {
            document.getElementById('modalSapiDetail').classList.remove('open');
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSapiDetail();
        }
    });
</script>
@endsection
