@extends('layouts.app')

@section('title', 'Surat Keterangan & Monitoring — Pengurus Kampung')

@section('styles')
<style>
    /* Page Header */
    .mon-page-header {
        margin-bottom: 1.5rem;
    }

    .mon-page-header h1 {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--text-heading);
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 0.25rem;
    }

    .mon-page-header h1 .title-icon {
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

    [data-theme="dark"] .mon-page-header h1 .title-icon {
        background: rgba(139, 92, 246, 0.2);
        color: #c4b5fd;
    }

    .mon-page-header p {
        color: var(--text-secondary);
        font-size: 0.92rem;
        margin: 0;
    }

    /* Flash Alert */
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

    /* 4 KPI Cards */
    .monitoring-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.15rem;
        margin-bottom: 1.5rem;
    }

    .monitoring-stat-card {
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

    .monitoring-stat-card:hover {
        transform: translateY(-2px);
        border-color: var(--green-brand);
    }

    .monitoring-stat-icon {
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
    .icon-amber  { background: rgba(245, 158, 11, 0.14); color: #b45309; }
    .icon-green  { background: rgba(16, 185, 129, 0.14); color: #047857; }
    .icon-blue   { background: rgba(59, 130, 246, 0.14); color: #1d4ed8; }

    [data-theme="dark"] .icon-purple { background: rgba(139, 92, 246, 0.2); color: #c4b5fd; }
    [data-theme="dark"] .icon-amber  { background: rgba(245, 158, 11, 0.2); color: #fcd34d; }
    [data-theme="dark"] .icon-green  { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
    [data-theme="dark"] .icon-blue   { background: rgba(59, 130, 246, 0.2); color: #93c5fd; }

    .stat-lbl {
        font-size: 0.74rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .stat-num {
        font-size: 1.55rem;
        font-weight: 800;
        color: var(--text-heading);
        line-height: 1.15;
    }

    .num-amber { color: #b45309; }
    .num-green { color: #047857; }
    .num-blue  { color: #1d4ed8; }
    [data-theme="dark"] .num-amber { color: #fcd34d; }
    [data-theme="dark"] .num-green { color: #6ee7b7; }
    [data-theme="dark"] .num-blue  { color: #93c5fd; }

    /* Filter Tabs */
    .filter-tabs {
        display: flex;
        gap: 0.55rem;
        flex-wrap: wrap;
        margin-bottom: 1.25rem;
    }

    .filter-tab {
        padding: 0.55rem 1rem;
        background: var(--bg-surface, var(--bg-card));
        border: 1.5px solid var(--border-color);
        border-radius: 11px;
        color: var(--text-secondary);
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .filter-tab:hover {
        color: var(--text-heading);
        border-color: #8b5cf6;
        transform: translateY(-1px);
    }

    .filter-tab.active {
        background: #ede9fe;
        color: #6d28d9;
        border-color: #8b5cf6;
    }
    [data-theme="dark"] .filter-tab.active {
        background: rgba(139, 92, 246, 0.24);
        color: #ddd6fe;
        border-color: #8b5cf6;
    }

    .tab-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        background: var(--bg-muted);
        color: var(--text-secondary);
    }

    .filter-tab.active .tab-badge {
        background: #7c3aed;
        color: #ffffff;
    }

    .tab-badge-amber {
        background: #f59e0b !important;
        color: #0f172a !important;
        font-weight: 800;
    }

    /* Clean Table Card */
    .monitoring-table-card {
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

    .monitoring-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
        text-align: left;
    }

    .monitoring-table thead th {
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

    .monitoring-table tbody td {
        padding: 0.9rem 1rem;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-primary);
        vertical-align: middle;
        white-space: nowrap;
    }

    .monitoring-table tbody tr:last-child td {
        border-bottom: none;
    }

    .col-no {
        width: 50px;
        text-align: center;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-muted) !important;
    }

    .trx-code-text {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-weight: 700;
        font-size: 0.85rem;
        color: #6d28d9;
    }
    [data-theme="dark"] .trx-code-text {
        color: #c4b5fd;
    }

    .buyer-name-text {
        font-weight: 700;
        color: var(--text-heading);
        font-size: 0.88rem;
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
    .pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .pill-surat-ok {
        background: #d1fae5;
        border: 1px solid #10b981;
        color: #065f46;
    }
    [data-theme="dark"] .pill-surat-ok {
        background: rgba(16, 185, 129, 0.16);
        border-color: rgba(16, 185, 129, 0.4);
        color: #6ee7b7;
    }

    .pill-surat-pending {
        background: #fef3c7;
        border: 1px solid #f59e0b;
        color: #92400e;
    }
    [data-theme="dark"] .pill-surat-pending {
        background: rgba(245, 158, 11, 0.16);
        border-color: rgba(245, 158, 11, 0.4);
        color: #fcd34d;
    }

    /* Action Buttons */
    .action-group {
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
        border: none;
        font-family: inherit;
        transition: all 0.2s ease;
    }

    .btn-release-sm {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        color: #ffffff;
    }
    .btn-release-sm:hover {
        opacity: 0.92;
        transform: translateY(-1px);
        color: #ffffff;
    }

    .btn-pdf-sm {
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.35);
        color: #047857;
    }
    [data-theme="dark"] .btn-pdf-sm {
        background: rgba(16, 185, 129, 0.18);
        color: #6ee7b7;
    }
    .btn-pdf-sm:hover {
        background: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }

    .btn-detail-sm {
        background: var(--bg-muted);
        border: 1px solid var(--border-color);
        color: var(--text-heading);
    }
    .btn-detail-sm:hover {
        border-color: #8b5cf6;
        color: #6d28d9;
    }
    [data-theme="dark"] .btn-detail-sm:hover {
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

    /* Modals */
    .modal-aparat {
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

    .modal-aparat.open {
        display: flex;
    }

    .modal-aparat-card {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 18px;
        max-width: 580px;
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
        padding: 1.15rem 1.4rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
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
        padding: 1.35rem 1.4rem;
        overflow-y: auto;
    }

    .modal-foot {
        padding: 1rem 1.4rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 0.65rem;
        background: var(--bg-muted);
        flex-shrink: 0;
    }

    .detail-group {
        background: var(--bg-muted);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0.95rem 1.1rem;
        margin-bottom: 0.95rem;
    }
    .detail-group:last-child {
        margin-bottom: 0;
    }

    .detail-group-title {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        margin-bottom: 0.65rem;
        display: flex;
        align-items: center;
        gap: 6px;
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

    .field-lbl {
        display: block;
        font-size: 0.76rem;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
        margin-bottom: 0.4rem;
    }

    .modal-input {
        width: 100%;
        padding: 0.65rem 0.85rem;
        background: var(--input-bg);
        border: 1.5px solid var(--input-border);
        border-radius: 10px;
        color: var(--text-primary);
        font-size: 0.88rem;
        font-family: inherit;
        outline: none;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .monitoring-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .mon-page-header h1 {
            font-size: 1.35rem;
        }

        .monitoring-kpi-grid {
            gap: 0.75rem;
        }

        .monitoring-stat-card {
            padding: 0.95rem;
        }

        .filter-tabs {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 4px;
            -webkit-overflow-scrolling: touch;
        }

        .monitoring-table thead {
            display: none;
        }

        .monitoring-table,
        .monitoring-table tbody,
        .monitoring-table tr,
        .monitoring-table td {
            display: block;
            width: 100%;
            white-space: normal;
        }

        .monitoring-table tbody tr {
            padding: 1rem;
            border-bottom: 1.5px solid var(--border-color);
        }

        .monitoring-table tbody tr:last-child {
            border-bottom: none;
        }

        .monitoring-table tbody td {
            padding: 0.4rem 0;
            border-bottom: none !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            text-align: left !important;
        }

        .monitoring-table tbody td.col-no {
            display: none;
        }

        .monitoring-table tbody td::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .monitoring-table tbody td.td-aksi {
            display: block;
            padding-top: 0.75rem;
            margin-top: 0.45rem;
            border-top: 1px dashed var(--border-color) !important;
        }

        .monitoring-table tbody td.td-aksi::before {
            display: none;
        }

        .action-group {
            display: flex;
            width: 100%;
        }

        .btn-tbl {
            flex: 1;
            height: 38px;
        }
    }

    @media (max-width: 480px) {
        .monitoring-kpi-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="mobile-header">
    <span style="font-weight: 700;"><i class="bi bi-houses"></i> Pengurus Kampung</span>
    <div style="display: flex; align-items: center; gap: 8px;">
        @include('partials.theme_toggle', ['id' => 'monitoringMobileThemeToggle', 'iconOnly' => true])
        <button class="hamburger" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
    </div>
</div>
<div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="dashboard-layout">
    @include('dashboard.partials.sidebar_pengurus_kampung')

    <main class="main-content">
        <div class="mon-page-header">
            <h1>
                <span class="title-icon"><i class="bi bi-file-earmark-check-fill"></i></span>
                Surat Keterangan & Monitoring
            </h1>
            <p>Kelola penerbitan Surat Keterangan Jalan Ternak dan pantau status transaksi secara ringkas.</p>
        </div>

        @if(session('success'))
            <div class="flash-alert-success">
                <i class="bi bi-check-circle-fill" style="font-size: 1.15rem;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Stat Cards --}}
        <div class="monitoring-kpi-grid">
            <div class="monitoring-stat-card">
                <div class="monitoring-stat-icon icon-purple">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="stat-lbl">Total Transaksi</div>
                    <div class="stat-num">{{ $counts['semua'] }}</div>
                </div>
            </div>
            <div class="monitoring-stat-card">
                <div class="monitoring-stat-icon icon-amber">
                    <i class="bi bi-file-earmark-medical"></i>
                </div>
                <div>
                    <div class="stat-lbl">Perlu Surat</div>
                    <div class="stat-num num-amber">{{ $counts['perlu_surat'] }}</div>
                </div>
            </div>
            <div class="monitoring-stat-card">
                <div class="monitoring-stat-icon icon-green">
                    <i class="bi bi-file-earmark-check-fill"></i>
                </div>
                <div>
                    <div class="stat-lbl">Surat Dirilis</div>
                    <div class="stat-num num-green">{{ $counts['surat_rilis'] }}</div>
                </div>
            </div>
            <div class="monitoring-stat-card">
                <div class="monitoring-stat-icon icon-blue">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                    <div class="stat-lbl">Selesai</div>
                    <div class="stat-num num-blue">{{ $counts['selesai'] }}</div>
                </div>
            </div>
        </div>

        {{-- Filter Tabs --}}
        <div class="filter-tabs">
            <a href="{{ route('pengurus_kampung.monitoring.index', ['tab' => 'semua']) }}" class="filter-tab {{ $tab === 'semua' ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Semua
                <span class="tab-badge">{{ $counts['semua'] }}</span>
            </a>
            <a href="{{ route('pengurus_kampung.monitoring.index', ['tab' => 'perlu_surat']) }}" class="filter-tab {{ $tab === 'perlu_surat' ? 'active' : '' }}">
                <i class="bi bi-hourglass-split"></i> Perlu Rilis Surat
                <span class="tab-badge {{ $counts['perlu_surat'] > 0 ? 'tab-badge-amber' : '' }}">{{ $counts['perlu_surat'] }}</span>
            </a>
            <a href="{{ route('pengurus_kampung.monitoring.index', ['tab' => 'surat_rilis']) }}" class="filter-tab {{ $tab === 'surat_rilis' ? 'active' : '' }}">
                <i class="bi bi-file-earmark-check"></i> Surat Dirilis
                <span class="tab-badge">{{ $counts['surat_rilis'] }}</span>
            </a>
            <a href="{{ route('pengurus_kampung.monitoring.index', ['tab' => 'selesai']) }}" class="filter-tab {{ $tab === 'selesai' ? 'active' : '' }}">
                <i class="bi bi-check-circle"></i> Selesai
                <span class="tab-badge">{{ $counts['selesai'] }}</span>
            </a>
        </div>

        {{-- Simple Table List --}}
        <div class="monitoring-table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i class="bi bi-list-check"></i>
                    @if($tab === 'perlu_surat')
                        Transaksi Menunggu Penerbitan Surat
                    @elseif($tab === 'surat_rilis')
                        Transaksi dengan Surat Dirilis
                    @elseif($tab === 'selesai')
                        Transaksi Selesai
                    @else
                        Daftar Monitoring Transaksi
                    @endif
                </h3>
                <span class="table-count-pill">Menampilkan {{ $orders->total() }} Data</span>
            </div>

            @if($orders->count() > 0)
                @php
                    $romawiList = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
                    $romBulan = $romawiList[(int)date('n')] ?? 'XI';
                    $ordersPayload = [];
                @endphp
                <div class="table-responsive">
                    <table class="monitoring-table">
                        <thead>
                            <tr>
                                <th class="col-no">No</th>
                                <th>Kode Transaksi</th>
                                <th>Pembeli</th>
                                <th>Total</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Surat</th>
                                <th style="text-align: center; width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $idx => $order)
                                @php
                                    $meta = $order->status_meta;
                                    $sapi = $order->sapi;
                                    $pembeli = $order->pembeli;
                                    $peternak = $sapi->peternak ?? null;
                                    $hasSurat = !empty($order->surat_released_at);
                                    $defaultNomorSurat = '140 / ' . str_pad($order->id, 3, '0', STR_PAD_LEFT) . ' / SKMJ / ' . $romBulan . ' / ' . date('Y');

                                    $ordersPayload[$order->id] = [
                                        'id' => $order->id,
                                        'kode' => $order->kode_transaksi,
                                        'tanggal' => $order->created_at->format('d M Y, H:i'),
                                        'tipe' => strtoupper($order->tipe_penjualan),
                                        'status' => $order->status,
                                        'status_label' => $meta['label'],
                                        'sapi_jenis' => 'Sapi ' . ($sapi->jenis ?? 'Ternak'),
                                        'sapi_spek' => ($sapi->bobot ?? '-') . ' kg • ' . ($sapi->umur ?? '-') . ' Bln',
                                        'peternak_name' => $peternak->name ?? '-',
                                        'lokasi' => $sapi->lokasi ?? ($peternak->alamat ?? 'Kampung Suka Maju'),
                                        'pembeli_name' => $pembeli->name ?? 'Pembeli',
                                        'pembeli_telp' => $pembeli->no_telepon ?? '-',
                                        'total_harga' => 'Rp ' . number_format($order->total_harga, 0, ',', '.'),
                                        'metode' => strtoupper($order->metode_pembayaran ?? '-'),
                                        'is_preorder' => (bool) $order->is_preorder,
                                        'preorder_info' => $order->is_preorder
                                            ? ('DP Rp ' . number_format($order->dp, 0, ',', '.') . ' • ' . ($order->is_lunas ? 'LUNAS' : 'Sisa Rp ' . number_format($order->sisa_pembayaran, 0, ',', '.')))
                                            : '',
                                        'pengantaran' => $order->is_pengantaran ? ('Diantar ke ' . $order->detail_lokasi) : 'Ambil di Kandang',
                                        'has_surat' => $hasSurat,
                                        'nomor_surat' => $order->nomor_surat ?? $defaultNomorSurat,
                                        'surat_released_text' => $hasSurat ? ($order->surat_released_at->format('d/m/Y H:i') . ' oleh ' . ($order->aparat->name ?? 'Aparat Kampung')) : '',
                                        'pdf_url' => route('pesanan.surat_pdf', $order->id),
                                        'scan_url' => ($hasSurat && $order->surat_keterangan && !str_ends_with($order->surat_keterangan, '.pdf')) ? asset('storage/' . $order->surat_keterangan) : '',
                                        'catatan_status' => $order->catatan_status ?? '',
                                    ];
                                @endphp
                                <tr>
                                    <td class="col-no">{{ $orders->firstItem() + $idx }}</td>
                                    <td data-label="Kode Transaksi">
                                        <span class="trx-code-text">{{ $order->kode_transaksi }}</span>
                                    </td>
                                    <td data-label="Pembeli">
                                        <span class="buyer-name-text">{{ $pembeli->name ?? 'Pembeli' }}</span>
                                    </td>
                                    <td data-label="Total">
                                        <span class="price-text">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                    </td>
                                    <td data-label="Status" style="text-align: center;">
                                        <span class="pill-badge" style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }}; border: 1px solid {{ $meta['border'] }};">
                                            <i class="bi {{ $meta['icon'] }}"></i> {{ $meta['label'] }}
                                        </span>
                                    </td>
                                    <td data-label="Surat" style="text-align: center;">
                                        @if($hasSurat)
                                            <span class="pill-badge pill-surat-ok">
                                                <i class="bi bi-patch-check-fill"></i> Dirilis
                                            </span>
                                        @else
                                            <span class="pill-badge pill-surat-pending">
                                                <i class="bi bi-hourglass"></i> Belum Rilis
                                            </span>
                                        @endif
                                    </td>
                                    <td class="td-aksi" data-label="Aksi" style="text-align: center;">
                                        <div class="action-group">
                                            @if(!$hasSurat)
                                                <button type="button" class="btn-tbl btn-release-sm" onclick="openReleaseModalById({{ $order->id }})" title="Terbitkan Surat Keterangan">
                                                    <i class="bi bi-file-earmark-plus"></i> Rilis
                                                </button>
                                            @else
                                                <a href="{{ route('pesanan.surat_pdf', $order->id) }}" target="_blank" class="btn-tbl btn-pdf-sm" title="Unduh / Cetak PDF Surat">
                                                    <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                                </a>
                                            @endif

                                            <button type="button" class="btn-tbl btn-detail-sm" onclick="openDetailModal({{ $order->id }})" title="Lihat Detail & Monitoring">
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

                @if($orders->hasPages())
                    <div class="pagination-wrap">
                        {{ $orders->links() }}
                    </div>
                @endif
            @else
                <div style="text-align: center; padding: 3.5rem 1.5rem;">
                    <i class="bi bi-inbox" style="font-size: 2.75rem; color: var(--text-muted); display: block; margin-bottom: 0.75rem;"></i>
                    <h3 style="color: var(--text-heading); font-size: 1.08rem; font-weight: 700; margin-bottom: 0.35rem;">Tidak ada data pada filter ini</h3>
                    <p style="color: var(--text-secondary); font-size: 0.88rem; margin: 0;">Transaksi yang telah dikonfirmasi akan muncul di sini untuk diterbitkan Surat Keterangannya.</p>
                </div>
            @endif
        </div>
    </main>
</div>

{{-- Modal Detail Transaksi & Monitoring --}}
<div class="modal-aparat" id="modalDetailOrder" onclick="closeModal('modalDetailOrder', event)">
    <div class="modal-aparat-card" onclick="event.stopPropagation()">
        <div class="modal-head">
            <h4>
                <i class="bi bi-receipt-cutoff" style="color: #7c3aed;"></i>
                <span id="detailModalKode">Detail Transaksi</span>
            </h4>
            <button type="button" class="modal-close" onclick="closeModal('modalDetailOrder')">&times;</button>
        </div>
        <div class="modal-body-scroll">
            <div class="detail-group">
                <div class="detail-group-title"><i class="bi bi-piggy-bank"></i> Ternak & Peternak</div>
                <div class="detail-row"><span>Sapi</span><strong id="detSapi">-</strong></div>
                <div class="detail-row"><span>Spesifikasi</span><strong id="detSpek">-</strong></div>
                <div class="detail-row"><span>Peternak</span><strong id="detPeternak">-</strong></div>
                <div class="detail-row"><span>Lokasi Kandang</span><strong id="detLokasi">-</strong></div>
            </div>

            <div class="detail-group">
                <div class="detail-group-title"><i class="bi bi-person"></i> Pembeli & Pembayaran</div>
                <div class="detail-row"><span>Pembeli</span><strong id="detPembeli">-</strong></div>
                <div class="detail-row"><span>No. Telepon</span><strong id="detTelp">-</strong></div>
                <div class="detail-row"><span>Tanggal / Tipe</span><strong id="detTanggalTipe">-</strong></div>
                <div class="detail-row"><span>Total Nilai</span><strong id="detHarga" style="color: var(--green-brand);">-</strong></div>
                <div class="detail-row" id="detPreorderRow" style="display: none;"><span>Info Pre-Order</span><strong id="detPreorder">-</strong></div>
                <div class="detail-row"><span>Pengantaran</span><strong id="detPengantaran">-</strong></div>
            </div>

            <div class="detail-group">
                <div class="detail-group-title"><i class="bi bi-file-earmark-text"></i> Surat Keterangan & Monitoring</div>
                <div class="detail-row"><span>Status Pesanan</span><strong id="detStatus">-</strong></div>
                <div class="detail-row"><span>Status Surat</span><strong id="detSuratStatus">-</strong></div>
                <div class="detail-row" id="detSuratInfoRow" style="display: none;"><span>Dirilis</span><strong id="detSuratReleased">-</strong></div>
                <div class="detail-row" id="detCatatanRow" style="display: none;"><span>Catatan Terkini</span><strong id="detCatatan" style="font-weight: 500;">-</strong></div>
            </div>
        </div>
        <div class="modal-foot">
            <a id="detBtnPdf" href="#" target="_blank" class="btn-tbl btn-pdf-sm" style="display: none; height: 38px; padding: 0 1rem;">
                <i class="bi bi-file-earmark-pdf-fill"></i> Unduh PDF
            </a>
            <a id="detBtnScan" href="#" target="_blank" class="btn-tbl btn-detail-sm" style="display: none; height: 38px; padding: 0 1rem;">
                <i class="bi bi-paperclip"></i> Scan
            </a>
            <button type="button" id="detBtnMonitoring" class="btn-tbl btn-detail-sm" style="height: 38px; padding: 0 1rem;">
                <i class="bi bi-pencil-square"></i> Update Monitoring
            </button>
            <button type="button" id="detBtnRelease" class="btn-tbl btn-release-sm" style="height: 38px; padding: 0 1.1rem;">
                <i class="bi bi-file-earmark-plus"></i> <span id="detBtnReleaseText">Rilis Surat</span>
            </button>
        </div>
    </div>
</div>

{{-- Modal Upload & Rilis Surat Keterangan --}}
<div class="modal-aparat" id="modalReleaseSurat" onclick="closeModal('modalReleaseSurat', event)">
    <div class="modal-aparat-card" onclick="event.stopPropagation()">
        <form id="formReleaseSurat" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-head">
                <h4>
                    <i class="bi bi-file-earmark-check-fill" style="color: #7c3aed;"></i> Rilis Surat Keterangan
                </h4>
                <button type="button" class="modal-close" onclick="closeModal('modalReleaseSurat')">&times;</button>
            </div>
            <div class="modal-body-scroll">
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 1.15rem; line-height: 1.5;">
                    Surat Keterangan Jalan Ternak resmi untuk pembeli <strong id="modalBuyerName" style="color: var(--text-heading);"></strong> (<strong id="modalCattleBreed" style="color: var(--text-heading);"></strong>).
                </p>

                <div style="margin-bottom: 1rem;">
                    <label class="field-lbl">Nomor Surat Resmi <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="nomor_surat" id="modalNomorSurat" required class="modal-input">
                </div>

                <div style="margin-bottom: 1rem;">
                    <label class="field-lbl">Unggah Berkas Scan Fisik (Opsional)</label>
                    <input type="file" name="surat_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="modal-input" style="padding: 0.5rem;">
                    <span style="font-size: 0.74rem; color: var(--text-muted); margin-top: 4px; display: block;">
                        Jika dikosongkan, sistem otomatis membuat PDF resmi ber-kop Pemerintah Kampung Suka Maju.
                    </span>
                </div>

                <div>
                    <label class="field-lbl">Catatan Tambahan Aparat (Opsional)</label>
                    <textarea name="catatan_aparat" rows="2" placeholder="Catatan singkat ke pembeli & peternak..." class="modal-input"></textarea>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeModal('modalReleaseSurat')" class="btn-tbl btn-detail-sm" style="height: 38px; padding: 0 1.1rem;">Batal</button>
                <button type="submit" class="btn-tbl btn-release-sm" style="height: 38px; padding: 0 1.2rem;">
                    <i class="bi bi-check2-circle"></i> Terbitkan Surat
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Update Catatan Monitoring --}}
<div class="modal-aparat" id="modalUpdateMonitoring" onclick="closeModal('modalUpdateMonitoring', event)">
    <div class="modal-aparat-card" onclick="event.stopPropagation()">
        <form id="formUpdateMonitoring" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-head">
                <h4>
                    <i class="bi bi-pencil-square" style="color: #2563eb;"></i> Update Monitoring Pesanan
                </h4>
                <button type="button" class="modal-close" onclick="closeModal('modalUpdateMonitoring')">&times;</button>
            </div>
            <div class="modal-body-scroll">
                <div style="margin-bottom: 1rem;">
                    <label class="field-lbl">Status Pesanan</label>
                    <select name="status" id="modalStatusSelect" class="modal-input">
                        <option value="diproses">Pembayaran Terkonfirmasi & Diproses</option>
                        <option value="dikirim">Pengiriman Armada / Siap Diambil</option>
                        <option value="selesai">Pesanan Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="field-lbl">Catatan Monitoring Wilayah <span style="color: #ef4444;">*</span></label>
                    <textarea name="catatan_status" rows="3" required placeholder="Tuliskan catatan perkembangan pengantaran / ternak sapi..." class="modal-input"></textarea>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" onclick="closeModal('modalUpdateMonitoring')" class="btn-tbl btn-detail-sm" style="height: 38px; padding: 0 1.1rem;">Batal</button>
                <button type="submit" class="btn-tbl" style="height: 38px; padding: 0 1.2rem; background: #2563eb; color: #ffffff;">
                    <i class="bi bi-save"></i> Simpan Catatan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const monitoringOrdersData = @json($ordersPayload ?? []);

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebar-overlay').classList.toggle('open');
    }

    function closeModal(modalId, e) {
        if (!e || e.target.id === modalId) {
            document.getElementById(modalId).classList.remove('open');
        }
    }

    function openDetailModal(id) {
        const order = monitoringOrdersData[id];
        if (!order) return;

        document.getElementById('detailModalKode').textContent = order.kode;
        document.getElementById('detSapi').textContent = order.sapi_jenis;
        document.getElementById('detSpek').textContent = order.sapi_spek;
        document.getElementById('detPeternak').textContent = order.peternak_name;
        document.getElementById('detLokasi').textContent = order.lokasi;

        document.getElementById('detPembeli').textContent = order.pembeli_name;
        document.getElementById('detTelp').textContent = order.pembeli_telp;
        document.getElementById('detTanggalTipe').textContent = order.tanggal + ' (' + order.tipe + ')';
        document.getElementById('detHarga').textContent = order.total_harga + ' • ' + order.metode;
        document.getElementById('detPengantaran').textContent = order.pengantaran;

        const preorderRow = document.getElementById('detPreorderRow');
        if (order.is_preorder) {
            preorderRow.style.display = 'flex';
            document.getElementById('detPreorder').textContent = order.preorder_info;
        } else {
            preorderRow.style.display = 'none';
        }

        document.getElementById('detStatus').textContent = order.status_label;
        document.getElementById('detSuratStatus').textContent = order.has_surat
            ? ('Dirilis (' + order.nomor_surat + ')')
            : 'Belum Dirilis';

        const suratInfoRow = document.getElementById('detSuratInfoRow');
        if (order.has_surat) {
            suratInfoRow.style.display = 'flex';
            document.getElementById('detSuratReleased').textContent = order.surat_released_text;
        } else {
            suratInfoRow.style.display = 'none';
        }

        const catatanRow = document.getElementById('detCatatanRow');
        if (order.catatan_status) {
            catatanRow.style.display = 'flex';
            document.getElementById('detCatatan').textContent = order.catatan_status;
        } else {
            catatanRow.style.display = 'none';
        }

        const btnPdf = document.getElementById('detBtnPdf');
        if (order.has_surat) {
            btnPdf.href = order.pdf_url;
            btnPdf.style.display = 'inline-flex';
        } else {
            btnPdf.style.display = 'none';
        }

        const btnScan = document.getElementById('detBtnScan');
        if (order.scan_url) {
            btnScan.href = order.scan_url;
            btnScan.style.display = 'inline-flex';
        } else {
            btnScan.style.display = 'none';
        }

        document.getElementById('detBtnReleaseText').textContent = order.has_surat ? 'Update Surat' : 'Rilis Surat';
        document.getElementById('detBtnRelease').onclick = function() {
            closeModal('modalDetailOrder');
            openReleaseModalById(id);
        };
        document.getElementById('detBtnMonitoring').onclick = function() {
            closeModal('modalDetailOrder');
            openUpdateModalById(id);
        };

        document.getElementById('modalDetailOrder').classList.add('open');
    }

    function openReleaseModalById(id) {
        const order = monitoringOrdersData[id];
        if (!order) return;

        document.getElementById('modalBuyerName').textContent = order.pembeli_name;
        document.getElementById('modalCattleBreed').textContent = order.sapi_jenis;
        document.getElementById('modalNomorSurat').value = order.nomor_surat;
        document.getElementById('formReleaseSurat').action = '/pengurus-kampung/monitoring/' + id + '/surat';
        document.getElementById('modalReleaseSurat').classList.add('open');
    }

    function openUpdateModalById(id) {
        const order = monitoringOrdersData[id];
        if (!order) return;

        const statusSelect = document.getElementById('modalStatusSelect');
        if (['diproses', 'dikirim', 'selesai'].includes(order.status)) {
            statusSelect.value = order.status;
        }
        document.getElementById('formUpdateMonitoring').action = '/pengurus-kampung/monitoring/' + id + '/update';
        document.getElementById('modalUpdateMonitoring').classList.add('open');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal('modalDetailOrder');
            closeModal('modalReleaseSurat');
            closeModal('modalUpdateMonitoring');
        }
    });
</script>
@endsection
