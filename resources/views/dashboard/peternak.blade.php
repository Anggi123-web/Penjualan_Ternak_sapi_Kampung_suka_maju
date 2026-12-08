@extends('layouts.peternak', ['title' => 'Dashboard & Laporan Penjualan — Sistem Penjualan Sapi'])

@section('page-styles')
<style>
    .dashboard-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .dashboard-actions {
        display: flex;
        gap: 0.65rem;
        flex-wrap: wrap;
    }

    .btn-dash-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.65rem 1.15rem;
        background: linear-gradient(135deg, var(--green-brand, #10b981), #059669);
        color: #ffffff !important;
        border: none;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    .btn-dash-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
        color: #ffffff !important;
    }

    .btn-dash-outline {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.65rem 1.15rem;
        background: var(--bg-card);
        color: var(--text-primary) !important;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-dash-outline:hover {
        background: var(--bg-muted);
        border-color: var(--green-brand);
        color: var(--green-brand) !important;
    }

    /* ═══ Stats Grid (4 Cards) ═══ */
    .dashboard-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 1100px) {
        .dashboard-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 540px) {
        .dashboard-stats-grid {
            grid-template-columns: 1fr;
        }
    }

    .dash-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .dash-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .dash-stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
    }

    .dash-stat-title {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .dash-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .dash-stat-val {
        font-size: 1.65rem;
        font-weight: 900;
        color: var(--text-heading);
        line-height: 1.2;
        font-family: var(--font-montserrat, sans-serif);
    }

    .dash-stat-sub {
        font-size: 0.76rem;
        color: var(--text-secondary);
        margin-top: 0.4rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ═══ Section Laporan & Grafik ═══ */
    .section-laporan {
        margin-bottom: 2rem;
    }

    .section-title-wrap {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .section-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--text-heading);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-subtitle {
        color: var(--text-secondary);
        font-size: 0.82rem;
        margin: 2px 0 0 0;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.25rem;
    }

    @media (max-width: 991px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }

    .chart-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1.35rem 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
    }

    .chart-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .chart-card-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--text-heading);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .chart-canvas-wrapper {
        position: relative;
        flex: 1;
        min-height: 270px;
        width: 100%;
    }

    /* ═══ Recent Orders Table ═══ */
    .recent-orders-card {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
    }

    .recent-orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 1.15rem 1.4rem;
        border-bottom: 1px solid var(--border-color);
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .dash-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
        text-align: left;
    }

    .dash-table th {
        padding: 0.85rem 1.1rem;
        font-weight: 700;
        font-size: 0.73rem;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1.5px solid var(--border-color);
        background: var(--bg-muted);
        white-space: nowrap;
    }

    .dash-table td {
        padding: 0.85rem 1.1rem;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-primary);
        vertical-align: middle;
        white-space: nowrap;
    }

    .dash-table tr:last-child td {
        border-bottom: none;
    }

    .dash-table tr:hover td {
        background: rgba(16, 185, 129, 0.04);
    }

    .badge-status-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px;
        white-space: nowrap;
    }

    .btn-order-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 34px;
        padding: 0 0.85rem;
        border-radius: 9px;
        font-size: 0.78rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--green-brand), var(--green-hover));
        color: #ffffff;
        border: none;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-order-detail:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px var(--green-glow);
    }

    /* Order Detail Modal */
    .modal-peternak-order {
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

    .modal-peternak-order.open {
        display: flex;
    }

    .modal-peternak-card {
        background: var(--bg-surface, var(--bg-card));
        border: 1px solid var(--border-color);
        border-radius: 18px;
        max-width: 540px;
        width: 100%;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
        animation: popOrderModal 0.2s ease-out;
    }

    @keyframes popOrderModal {
        from { transform: scale(0.96); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .modal-p-head {
        padding: 1.1rem 1.4rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-p-head h4 {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--text-heading);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modal-p-close {
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 1.45rem;
        cursor: pointer;
        line-height: 1;
        padding: 2px 6px;
        border-radius: 6px;
    }

    .modal-p-close:hover {
        background: var(--bg-muted);
        color: var(--text-heading);
    }

    .modal-p-body {
        padding: 1.3rem 1.4rem;
        overflow-y: auto;
    }

    .modal-p-foot {
        padding: 1rem 1.4rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 0.6rem;
        background: var(--bg-muted);
    }

    .order-sapi-preview {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 0.85rem;
        background: var(--bg-muted);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        margin-bottom: 0.95rem;
    }

    .order-sapi-preview img {
        width: 56px;
        height: 56px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--border-color);
        flex-shrink: 0;
    }

    .order-detail-group {
        background: var(--bg-muted);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0.9rem 1.05rem;
        margin-bottom: 0.9rem;
    }

    .order-detail-group:last-child {
        margin-bottom: 0;
    }

    .order-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        padding: 0.35rem 0;
        font-size: 0.85rem;
        border-bottom: 1px dashed var(--border-color);
    }

    .order-detail-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .order-detail-row span:first-child {
        color: var(--text-secondary);
        flex-shrink: 0;
    }

    .order-detail-row strong {
        color: var(--text-heading);
        text-align: right;
        word-break: break-word;
    }

    @media (max-width: 768px) {
        .dash-table thead {
            display: none;
        }

        .dash-table,
        .dash-table tbody,
        .dash-table tr,
        .dash-table td {
            display: block;
            width: 100%;
            white-space: normal;
        }

        .dash-table tbody tr {
            padding: 1rem;
            border-bottom: 1.5px solid var(--border-color);
        }

        .dash-table tbody tr:last-child {
            border-bottom: none;
        }

        .dash-table tbody td {
            padding: 0.38rem 0;
            border-bottom: none !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            text-align: left !important;
        }

        .dash-table tbody td::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .dash-table tbody td.td-aksi-order {
            display: block;
            padding-top: 0.7rem;
            margin-top: 0.45rem;
            border-top: 1px dashed var(--border-color) !important;
        }

        .dash-table tbody td.td-aksi-order::before {
            display: none;
        }

        .btn-order-detail {
            width: 100%;
            height: 38px;
        }
    }

    .empty-state-dash {
        padding: 2.5rem 1rem;
        text-align: center;
        color: var(--text-secondary);
    }

    .empty-state-dash i {
        font-size: 2.5rem;
        opacity: 0.4;
        display: block;
        margin-bottom: 0.5rem;
    }
</style>
@endsection

@section('page-content')
{{-- Header Dashboard & Aksi Cepat --}}
<div class="dashboard-header-flex">
    <div>
        <h1 style="font-size: clamp(1.4rem, 3vw, 1.85rem); font-weight: 800; color: var(--text-heading); margin: 0; font-family: var(--font-montserrat, sans-serif);">
            Dashboard Peternak
        </h1>
        <p style="color: var(--text-secondary); font-size: 0.88rem; margin-top: 4px; margin-bottom: 0;">
            Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>! Berikut laporan performa peternakan dan penjualan Anda.
        </p>
    </div>
    <div class="dashboard-actions">
        <a href="{{ route('peternak.sapi.create') }}" class="btn-dash-primary">
            <i class="bi bi-plus-circle-fill"></i> + Tambah Data Sapi
        </a>
        <a href="{{ route('peternak.pesanan') }}" class="btn-dash-outline">
            <i class="bi bi-box-seam"></i> Pesanan Masuk
            @if(isset($pesananDiproses) && $pesananDiproses > 0)
                <span style="background: #3b82f6; color: white; font-size: 10px; font-weight: 800; padding: 1px 6px; border-radius: 999px;">{{ $pesananDiproses }}</span>
            @endif
        </a>
    </div>
</div>

{{-- ═══ STATS GRID (4 Cards: Inventaris & Laporan Penjualan) ═══ --}}
<div class="dashboard-stats-grid">
    {{-- 1. Total Sapi --}}
    <div class="dash-stat-card">
        <div class="dash-stat-header">
            <span class="dash-stat-title">Total Sapi Ternak</span>
            <div class="dash-stat-icon" style="background: rgba(16, 185, 129, 0.12); color: var(--green-brand);">
                <i class="bi bi-piggy-bank"></i>
            </div>
        </div>
        <div class="dash-stat-val">{{ $totalSapi }}</div>
        <div class="dash-stat-sub">
            <span>{{ $totalSapi - $sapiTerjual }} Tersedia</span> &bull; 
            <span style="color: #10b981; font-weight: 600;">{{ $sapiTerjual }} Terjual</span>
        </div>
    </div>

    {{-- 2. Total Transaksi Selesai --}}
    <div class="dash-stat-card">
        <div class="dash-stat-header">
            <span class="dash-stat-title">Total Penjualan</span>
            <div class="dash-stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10b981;">
                <i class="bi bi-cash-stack"></i>
            </div>
        </div>
        <div class="dash-stat-val">{{ $totalPenjualan }}</div>
        <div class="dash-stat-sub" style="color: #10b981; font-weight: 600;">
            <i class="bi bi-check2-circle"></i> Transaksi Berhasil
        </div>
    </div>

    {{-- 5. Total Pendapatan (Omzet) --}}
    <div class="dash-stat-card">
        <div class="dash-stat-header">
            <span class="dash-stat-title">Total Pendapatan</span>
            <div class="dash-stat-icon" style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6;">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
        </div>
        <div class="dash-stat-val" style="font-size: 1.35rem; color: #8b5cf6;">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </div>
        <div class="dash-stat-sub">
            <i class="bi bi-wallet2"></i> Omzet Pesanan Selesai
        </div>
    </div>

    {{-- 6. Rata-rata Harga per Ekor --}}
    <div class="dash-stat-card">
        <div class="dash-stat-header">
            <span class="dash-stat-title">Rata-rata Harga</span>
            <div class="dash-stat-icon" style="background: rgba(14, 165, 233, 0.12); color: #0ea5e9;">
                <i class="bi bi-tag-fill"></i>
            </div>
        </div>
        <div class="dash-stat-val" style="font-size: 1.35rem; color: var(--text-heading, #f8fafc);">
            Rp {{ number_format($rataRataHarga, 0, ',', '.') }}
        </div>
        <div class="dash-stat-sub">
            <i class="bi bi-bar-chart-line"></i> Nilai per Ekor Sapi
        </div>
    </div>
</div>

{{-- ═══ SECTION LAPORAN & GRAFIK PENJUALAN ═══ --}}
<div class="section-laporan">
    <div class="section-title-wrap">
        <div>
            <h2 class="section-title">
                <i class="bi bi-bar-chart-line-fill" style="color: var(--green-brand);"></i> Laporan & Grafik Penjualan
            </h2>
            <p class="section-subtitle">
                Analisis tren omzet, volume transaksi bulanan, serta komposisi jenis sapi yang terjual.
            </p>
        </div>
        <div>
            <span style="font-size: 0.78rem; font-weight: 700; color: var(--text-secondary); background: var(--bg-card); border: 1px solid var(--border-color); padding: 5px 12px; border-radius: 999px; display: inline-flex; align-items: center; gap: 6px;">
                <i class="bi bi-calendar-event"></i> Periode: 6 Bulan Terakhir
            </span>
        </div>
    </div>

    <div class="charts-grid">
        {{-- Grafik 1: Tren Penjualan & Pendapatan Bulanan --}}
        <div class="chart-card">
            <div class="chart-card-header">
                <h3 class="chart-card-title">
                    <i class="bi bi-graph-up" style="color: #10b981;"></i> Tren Penjualan & Pendapatan Bulanan
                </h3>
                <div style="font-size: 0.75rem; color: var(--text-secondary);">
                    Batang: Jumlah Transaksi &bull; Garis: Pendapatan (Juta Rp)
                </div>
            </div>
            <div class="chart-canvas-wrapper">
                <canvas id="monthlySalesChart"></canvas>
            </div>
        </div>

        {{-- Grafik 2: Komposisi Jenis Sapi --}}
        <div class="chart-card">
            <div class="chart-card-header">
                <h3 class="chart-card-title">
                    <i class="bi bi-pie-chart-fill" style="color: #3b82f6;"></i> 
                    {{ $isJenisTerjual ? 'Distribusi Jenis Terjual' : 'Distribusi Populasi Sapi' }}
                </h3>
                <div style="font-size: 0.75rem; color: var(--text-secondary);">
                    {{ $isJenisTerjual ? 'Berdasarkan transaksi' : 'Berdasarkan stok kandang' }}
                </div>
            </div>
            <div class="chart-canvas-wrapper" style="display: flex; align-items: center; justify-content: center;">
                @if(count($jenisCounts) > 0 && array_sum($jenisCounts) > 0)
                    <canvas id="breedSalesChart"></canvas>
                @else
                    <div class="empty-state-dash">
                        <i class="bi bi-pie-chart"></i>
                        <p style="margin: 0; font-size: 0.85rem;">Belum ada data sapi untuk divisualisasikan.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ═══ SECTION PESANAN & AKTIVITAS TERBARU ═══ --}}
<div class="recent-orders-card">
    <div class="recent-orders-header">
        <div>
            <h3 style="font-size: 1.02rem; font-weight: 800; color: var(--text-heading); margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="bi bi-clock-history" style="color: #3b82f6;"></i> Aktivitas & Pesanan Terbaru
            </h3>
            <p style="color: var(--text-secondary); font-size: 0.8rem; margin: 2px 0 0 0;">
                Daftar 5 pesanan sapi terakhir yang masuk ke peternakan Anda.
            </p>
        </div>
        <a href="{{ route('peternak.pesanan') }}" style="font-size: 0.82rem; font-weight: 700; color: var(--green-brand); text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
            Lihat Semua Pesanan <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    @if($pesananTerbaru->count() > 0)
        @php $recentOrdersPayload = []; @endphp
        <div class="table-responsive">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Pembeli</th>
                        <th>Total Harga</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: center; width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesananTerbaru as $trx)
                        @php
                            $meta = $trx->status_meta;
                            $sapiFoto = $trx->sapi && is_array($trx->sapi->foto) && count($trx->sapi->foto) > 0 ? $trx->sapi->foto[0] : null;
                            $recentOrdersPayload[$trx->id] = [
                                'id' => $trx->id,
                                'kode' => $trx->kode_transaksi,
                                'tanggal' => $trx->created_at->format('d M Y, H:i'),
                                'pembeli_name' => $trx->pembeli->name ?? 'Pembeli',
                                'pembeli_telp' => $trx->pembeli->no_telepon ?? '-',
                                'sapi_jenis' => $trx->sapi->jenis ?? 'Sapi Ternak',
                                'sapi_bobot' => ($trx->sapi->bobot ?? '-') . ' kg',
                                'sapi_foto' => $sapiFoto ? asset('storage/' . $sapiFoto) : '',
                                'tipe' => $trx->is_preorder ? 'Pre-Order' : 'Reguler',
                                'is_preorder' => (bool) $trx->is_preorder,
                                'total_harga' => $trx->total_harga_formatted,
                                'dp' => $trx->is_preorder ? $trx->dp_formatted : '',
                                'sisa' => $trx->is_preorder ? ('Rp ' . number_format($trx->sisa_pembayaran ?? 0, 0, ',', '.')) : '',
                                'pengantaran' => $trx->is_pengantaran ? ('Diantar ke ' . ($trx->detail_lokasi ?: 'alamat pembeli')) : 'Ambil di Kandang',
                                'status_label' => $meta['label'],
                                'catatan' => $trx->catatan_status ?? '',
                                'kelola_url' => route('peternak.pesanan', ['tab' => $trx->status]),
                            ];
                        @endphp
                        <tr>
                            <td data-label="Kode Transaksi">
                                <strong style="color: var(--text-heading); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.86rem;">{{ $trx->kode_transaksi }}</strong>
                            </td>
                            <td data-label="Pembeli">
                                <span style="font-weight: 700; color: var(--text-heading);">
                                    {{ $trx->pembeli->name ?? 'Pembeli' }}
                                </span>
                            </td>
                            <td data-label="Total Harga">
                                <strong style="color: var(--green-brand);">{{ $trx->total_harga_formatted }}</strong>
                            </td>
                            <td data-label="Status" style="text-align: center;">
                                <span class="badge-status-chip" style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }}; border: 1px solid {{ $meta['border'] }};">
                                    <i class="bi {{ $meta['icon'] }}"></i> {{ $meta['label'] }}
                                </span>
                            </td>
                            <td class="td-aksi-order" data-label="Aksi" style="text-align: center;">
                                <button type="button" class="btn-order-detail" onclick="openRecentOrderDetail({{ $trx->id }})">
                                    <span>Detail</span>
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state-dash">
            <i class="bi bi-inbox"></i>
            <h4 style="font-size: 1rem; font-weight: 700; color: var(--text-heading); margin-bottom: 0.25rem;">Belum Ada Pesanan Masuk</h4>
            <p style="font-size: 0.82rem; margin: 0; max-width: 400px; margin: 0 auto;">
                Saat pembeli memesan sapi Anda dari katalog, data pesanan dan rincian transaksi akan tampil secara otomatis di sini.
            </p>
        </div>
    @endif
</div>

{{-- Modal Detail Pesanan Terbaru --}}
<div class="modal-peternak-order" id="modalRecentOrderDetail" onclick="closeRecentOrderDetail(event)">
    <div class="modal-peternak-card" onclick="event.stopPropagation()">
        <div class="modal-p-head">
            <h4>
                <i class="bi bi-receipt-cutoff" style="color: var(--green-brand);"></i>
                <span id="detOrderKode">Detail Pesanan</span>
            </h4>
            <button type="button" class="modal-p-close" onclick="closeRecentOrderDetail()">&times;</button>
        </div>
        <div class="modal-p-body">
            <div class="order-sapi-preview">
                <div id="detOrderFotoBox" style="width: 56px; height: 56px; border-radius: 10px; background: var(--bg-surface); border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center; color: var(--text-muted); flex-shrink: 0; overflow: hidden;">
                    <i class="bi bi-image" style="font-size: 1.4rem;"></i>
                </div>
                <div>
                    <div id="detOrderSapiJenis" style="font-weight: 800; color: var(--text-heading); font-size: 0.96rem;">-</div>
                    <div id="detOrderSapiMeta" style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 2px;">-</div>
                </div>
            </div>

            <div class="order-detail-group">
                <div class="order-detail-row"><span>Tanggal Pesanan</span><strong id="detOrderTanggal">-</strong></div>
                <div class="order-detail-row"><span>Pembeli</span><strong id="detOrderPembeli">-</strong></div>
                <div class="order-detail-row"><span>No. Telepon</span><strong id="detOrderTelp">-</strong></div>
                <div class="order-detail-row"><span>Pengantaran</span><strong id="detOrderPengantaran">-</strong></div>
            </div>

            <div class="order-detail-group">
                <div class="order-detail-row"><span>Total Harga</span><strong id="detOrderTotal" style="color: var(--green-brand);">-</strong></div>
                <div class="order-detail-row" id="detOrderDpRow" style="display: none;"><span>Uang Muka (DP)</span><strong id="detOrderDp">-</strong></div>
                <div class="order-detail-row" id="detOrderSisaRow" style="display: none;"><span>Sisa Pembayaran</span><strong id="detOrderSisa">-</strong></div>
                <div class="order-detail-row"><span>Status</span><strong id="detOrderStatus">-</strong></div>
                <div class="order-detail-row" id="detOrderCatatanRow" style="display: none;"><span>Catatan</span><strong id="detOrderCatatan" style="font-weight: 500;">-</strong></div>
            </div>
        </div>
        <div class="modal-p-foot">
            <button type="button" onclick="closeRecentOrderDetail()" class="btn-dash-outline" style="padding: 0.5rem 1rem; font-size: 0.82rem;">Tutup</button>
            <a id="detOrderKelolaLink" href="{{ route('peternak.pesanan') }}" class="btn-dash-primary" style="padding: 0.5rem 1.1rem; font-size: 0.82rem;">
                Kelola Pesanan <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Chart.js via CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const peternakRecentOrders = @json($recentOrdersPayload ?? []);

    function openRecentOrderDetail(id) {
        const trx = peternakRecentOrders[id];
        if (!trx) return;

        document.getElementById('detOrderKode').textContent = trx.kode;
        document.getElementById('detOrderSapiJenis').textContent = trx.sapi_jenis;
        document.getElementById('detOrderSapiMeta').textContent = 'Bobot: ' + trx.sapi_bobot + ' • ' + trx.tipe;

        const fotoBox = document.getElementById('detOrderFotoBox');
        if (trx.sapi_foto) {
            fotoBox.innerHTML = '<img src="' + trx.sapi_foto + '" alt="Sapi" style="width:100%;height:100%;object-fit:cover;border:none;border-radius:0;">';
        } else {
            fotoBox.innerHTML = '<i class="bi bi-image" style="font-size: 1.4rem;"></i>';
        }

        document.getElementById('detOrderTanggal').textContent = trx.tanggal;
        document.getElementById('detOrderPembeli').textContent = trx.pembeli_name;
        document.getElementById('detOrderTelp').textContent = trx.pembeli_telp;
        document.getElementById('detOrderPengantaran').textContent = trx.pengantaran;
        document.getElementById('detOrderTotal').textContent = trx.total_harga;
        document.getElementById('detOrderStatus').textContent = trx.status_label;
        document.getElementById('detOrderKelolaLink').href = trx.kelola_url;

        const dpRow = document.getElementById('detOrderDpRow');
        const sisaRow = document.getElementById('detOrderSisaRow');
        if (trx.is_preorder) {
            dpRow.style.display = 'flex';
            sisaRow.style.display = 'flex';
            document.getElementById('detOrderDp').textContent = trx.dp;
            document.getElementById('detOrderSisa').textContent = trx.sisa;
        } else {
            dpRow.style.display = 'none';
            sisaRow.style.display = 'none';
        }

        const catatanRow = document.getElementById('detOrderCatatanRow');
        if (trx.catatan) {
            catatanRow.style.display = 'flex';
            document.getElementById('detOrderCatatan').textContent = trx.catatan;
        } else {
            catatanRow.style.display = 'none';
        }

        document.getElementById('modalRecentOrderDetail').classList.add('open');
    }

    function closeRecentOrderDetail(e) {
        if (!e || e.target.id === 'modalRecentOrderDetail') {
            document.getElementById('modalRecentOrderDetail').classList.remove('open');
        }
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeRecentOrderDetail();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        let monthlyChartInstance = null;
        let breedChartInstance = null;

        function renderCharts() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const textColor = isDark ? '#e2e8f0' : '#475569';
            const headingColor = isDark ? '#f8fafc' : '#0f172a';
            const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.06)';
            const revenueColor = isDark ? '#60a5fa' : '#2563eb';
            const revenueLight = isDark ? '#93c5fd' : '#1d4ed8';
            const revenueBg = isDark ? 'rgba(96, 165, 250, 0.2)' : 'rgba(37, 99, 235, 0.12)';
            const salesColor = isDark ? '#34d399' : '#10b981';
            const salesBg = isDark ? 'rgba(52, 211, 153, 0.75)' : 'rgba(16, 185, 129, 0.75)';

            // 1. Grafik Tren Penjualan & Pendapatan Bulanan
            const monthlyCtx = document.getElementById('monthlySalesChart');
            if (monthlyCtx) {
                if (monthlyChartInstance) {
                    monthlyChartInstance.destroy();
                }

                const labels = @json($bulanLabels ?? []);
                const salesData = @json($penjualanBulanan ?? []);
                const revenueData = @json($pendapatanBulanan ?? []);

                monthlyChartInstance = new Chart(monthlyCtx, {
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                type: 'bar',
                                label: 'Jumlah Terjual (Ekor)',
                                data: salesData,
                                backgroundColor: salesBg,
                                borderColor: salesColor,
                                borderWidth: 1.5,
                                borderRadius: 6,
                                yAxisID: 'yCount',
                                order: 2
                            },
                            {
                                type: 'line',
                                label: 'Pendapatan (Juta Rp)',
                                data: revenueData,
                                borderColor: revenueColor,
                                backgroundColor: revenueBg,
                                borderWidth: 2.5,
                                fill: true,
                                tension: 0.35,
                                pointBackgroundColor: revenueColor,
                                pointBorderColor: isDark ? '#0f172a' : '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                yAxisID: 'yRevenue',
                                order: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    color: headingColor,
                                    font: { family: 'Inter', size: 12, weight: 600 },
                                    usePointStyle: true,
                                    boxWidth: 8
                                }
                            },
                            tooltip: {
                                backgroundColor: isDark ? '#1e293b' : '#ffffff',
                                titleColor: isDark ? '#f8fafc' : '#0f172a',
                                bodyColor: isDark ? '#f1f5f9' : '#334155',
                                borderColor: isDark ? 'rgba(255, 255, 255, 0.15)' : 'rgba(0, 0, 0, 0.1)',
                                borderWidth: 1,
                                padding: 10,
                                boxPadding: 4,
                                usePointStyle: true,
                                callbacks: {
                                    label: function(context) {
                                        if (context.dataset.yAxisID === 'yRevenue') {
                                            return ' ' + context.dataset.label + ': Rp ' + (context.raw * 1000000).toLocaleString('id-ID');
                                        }
                                        return ' ' + context.dataset.label + ': ' + context.raw + ' Ekor';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: gridColor },
                                ticks: { color: textColor, font: { family: 'Inter', size: 11, weight: 500 } }
                            },
                            yCount: {
                                type: 'linear',
                                position: 'left',
                                beginAtZero: true,
                                ticks: {
                                    color: salesColor,
                                    stepSize: 1,
                                    font: { family: 'Inter', size: 11, weight: 600 }
                                },
                                grid: { color: gridColor },
                                title: {
                                    display: true,
                                    text: 'Ekor Terjual',
                                    color: salesColor,
                                    font: { family: 'Inter', size: 11, weight: 700 }
                                }
                            },
                            yRevenue: {
                                type: 'linear',
                                position: 'right',
                                beginAtZero: true,
                                grid: { drawOnChartArea: false },
                                ticks: {
                                    color: revenueLight,
                                    font: { family: 'Inter', size: 11, weight: 600 },
                                    callback: function(val) {
                                        return val + ' jt';
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'Pendapatan (Juta Rp)',
                                    color: revenueLight,
                                    font: { family: 'Inter', size: 11, weight: 700 }
                                }
                            }
                        }
                    }
                });
            }

            // 2. Grafik Distribusi Jenis Sapi (Doughnut Chart)
            const breedCtx = document.getElementById('breedSalesChart');
            if (breedCtx) {
                if (breedChartInstance) {
                    breedChartInstance.destroy();
                }

                const breedLabels = @json($jenisLabels ?? []);
                const breedCounts = @json($jenisCounts ?? []);

                const palette = [
                    '#10b981', '#3b82f6', '#f59e0b', '#8b5cf6', 
                    '#ec4899', '#06b6d4', '#14b8a6', '#f97316'
                ];

                breedChartInstance = new Chart(breedCtx, {
                    type: 'doughnut',
                    data: {
                        labels: breedLabels,
                        datasets: [{
                            data: breedCounts,
                            backgroundColor: palette.slice(0, breedLabels.length),
                            borderColor: isDark ? '#1e293b' : '#ffffff',
                            borderWidth: 2,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: textColor,
                                    font: { family: 'Inter', size: 11, weight: 500 },
                                    usePointStyle: true,
                                    padding: 12
                                }
                            },
                            tooltip: {
                                backgroundColor: isDark ? '#1e293b' : '#ffffff',
                                titleColor: isDark ? '#f8fafc' : '#0f172a',
                                bodyColor: isDark ? '#f1f5f9' : '#334155',
                                borderColor: isDark ? 'rgba(255, 255, 255, 0.15)' : 'rgba(0, 0, 0, 0.1)',
                                borderWidth: 1,
                                padding: 10,
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const value = context.raw || 0;
                                        const pct = total > 0 ? Math.round((value / total) * 100) : 0;
                                        return ' ' + context.label + ': ' + value + ' ekor (' + pct + '%)';
                                    }
                                }
                            }
                        },
                        cutout: '62%'
                    }
                });
            }
        }

        renderCharts();

        // Listen for live theme switches
        window.addEventListener('sipeterThemeChanged', function () {
            renderCharts();
        });
    });
</script>
@endsection
