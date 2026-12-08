@extends('layouts.app')

@section('title', 'Sampah Katalog Penjualan — Pengurus Kampung')

@section('styles')
<style>
    /* Header */
    .sampah-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.35rem;
    }

    .sampah-page-header h1 {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--text-heading);
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 0.25rem;
    }

    .sampah-page-header h1 .title-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(239, 68, 68, 0.14);
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    [data-theme="dark"] .sampah-page-header h1 .title-icon {
        background: rgba(239, 68, 68, 0.2);
        color: #fca5a5;
    }

    .sampah-page-header p {
        color: var(--text-secondary);
        font-size: 0.92rem;
        margin: 0;
    }

    .btn-back-katalog {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.15rem;
        background: var(--bg-surface, var(--bg-card));
        color: var(--text-heading);
        border: 1.5px solid var(--border-color);
        border-radius: 11px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-back-katalog:hover {
        border-color: #8b5cf6;
        color: #6d28d9;
        transform: translateY(-1px);
    }
    [data-theme="dark"] .btn-back-katalog:hover {
        color: #c4b5fd;
    }

    /* Alerts */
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

    .notice-box {
        background: rgba(239, 68, 68, 0.08);
        border: 1px solid rgba(239, 68, 68, 0.28);
        border-radius: 13px;
        padding: 0.9rem 1.15rem;
        margin-bottom: 1.35rem;
        color: #991b1b;
        font-size: 0.85rem;
        line-height: 1.5;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    [data-theme="dark"] .notice-box {
        background: rgba(239, 68, 68, 0.12);
        color: #fca5a5;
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
        color: #dc2626;
    }
    [data-theme="dark"] .table-card-title i {
        color: #fca5a5;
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

    .sampah-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 0.86rem;
    }

    .sampah-table thead th {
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

    .sampah-table tbody td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-primary);
        vertical-align: middle;
        white-space: nowrap;
    }

    .sampah-table tbody tr:last-child td {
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

    .deleted-date-text {
        font-size: 0.83rem;
        font-weight: 600;
        color: var(--text-secondary);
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

    .btn-restore {
        background: rgba(16, 185, 129, 0.12);
        color: #047857;
        border-color: rgba(16, 185, 129, 0.35);
    }
    [data-theme="dark"] .btn-restore {
        background: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
    }
    .btn-restore:hover {
        background: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }

    .btn-force-delete {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border-color: rgba(239, 68, 68, 0.35);
    }
    [data-theme="dark"] .btn-force-delete {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }
    .btn-force-delete:hover {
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

    /* Pagination */
    .pagination-wrap {
        padding: 1rem 1.4rem;
        border-top: 1px solid var(--border-color);
    }
    .pagination-wrap svg {
        width: 16px !important;
        height: 16px !important;
    }

    /* Modal Detail */
    .modal-sampah {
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

    .modal-sampah.open {
        display: flex;
    }

    .modal-sampah-card {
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
        height: 190px;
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

    /* Responsive Mobile Card View */
    @media (max-width: 768px) {
        .sampah-page-header h1 {
            font-size: 1.35rem;
        }

        .sampah-table thead {
            display: none;
        }

        .sampah-table,
        .sampah-table tbody,
        .sampah-table tr,
        .sampah-table td {
            display: block;
            width: 100%;
            white-space: normal;
        }

        .sampah-table tbody tr {
            padding: 1rem;
            border-bottom: 1.5px solid var(--border-color);
        }

        .sampah-table tbody tr:last-child {
            border-bottom: none;
        }

        .sampah-table tbody td {
            padding: 0.4rem 0;
            border-bottom: none !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            text-align: left !important;
        }

        .sampah-table tbody td.col-no {
            display: none;
        }

        .sampah-table tbody td::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .sampah-table tbody td.td-ternak {
            display: block;
            padding-bottom: 0.7rem;
            margin-bottom: 0.4rem;
            border-bottom: 1px dashed var(--border-color) !important;
        }

        .sampah-table tbody td.td-ternak::before {
            display: none;
        }

        .sampah-table tbody td.td-aksi {
            display: block;
            padding-top: 0.75rem;
            margin-top: 0.45rem;
            border-top: 1px dashed var(--border-color) !important;
        }

        .sampah-table tbody td.td-aksi::before {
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
</style>
@endsection

@section('content')
<div class="mobile-header">
    <span style="font-weight: 700;"><i class="bi bi-houses"></i> Pengurus Kampung</span>
    <div style="display: flex; align-items: center; gap: 8px;">
        @include('partials.theme_toggle', ['id' => 'pengurusSampahMobileThemeToggle', 'iconOnly' => true])
        <button class="hamburger" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
    </div>
</div>
<div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="dashboard-layout">
    @include('dashboard.partials.sidebar_pengurus_kampung')

    <main class="main-content">
        <div class="sampah-page-header">
            <div>
                <h1>
                    <span class="title-icon"><i class="bi bi-trash3-fill"></i></span>
                    Sampah Katalog Penjualan
                </h1>
                <p>Katalog sapi yang dihapus sementara. Dapat dipulihkan kembali atau dihapus permanen.</p>
            </div>
            <a href="{{ route('pengurus_kampung.katalog.index') }}" class="btn-back-katalog">
                <i class="bi bi-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>

        @if(session('success'))
            <div class="flash-alert-success">
                <i class="bi bi-check-circle-fill" style="font-size: 1.15rem;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="notice-box">
            <i class="bi bi-exclamation-triangle-fill" style="color: #f59e0b; font-size: 1.15rem; flex-shrink: 0;"></i>
            <span>Data di sini disembunyikan dari publik. Klik <strong>Pulihkan</strong> untuk mengembalikan, atau <strong>Hapus Permanen</strong> untuk menghapus data &amp; berkas secara permanen.</span>
        </div>

        <div class="table-container">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i class="bi bi-trash3"></i> Daftar Katalog di Sampah
                </h3>
                <span class="table-count-pill">Menampilkan {{ $sapis->total() }} Data</span>
            </div>

            @if($sapis->isEmpty())
                <div style="text-align: center; padding: 3.75rem 1.5rem; color: var(--text-secondary);">
                    <i class="bi bi-trash3" style="font-size: 2.75rem; color: var(--text-muted); opacity: 0.6; display: block; margin-bottom: 0.75rem;"></i>
                    <h3 style="color: var(--text-heading); font-size: 1.08rem; font-weight: 700; margin-bottom: 0.35rem;">Sampah Kosong</h3>
                    <p style="font-size: 0.88rem; margin-bottom: 1.25rem;">Tidak ada katalog sapi yang berada di dalam sampah saat ini.</p>
                    <a href="{{ route('pengurus_kampung.katalog.index') }}" class="btn-back-katalog">
                        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                    </a>
                </div>
            @else
                @php $sampahPayload = []; @endphp
                <div class="table-responsive">
                    <table class="sampah-table">
                        <thead>
                            <tr>
                                <th class="col-no">No</th>
                                <th>Ternak</th>
                                <th>Peternak</th>
                                <th>Harga</th>
                                <th>Dihapus</th>
                                <th style="text-align: center; width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sapis as $idx => $sapi)
                                @php
                                    $sampahPayload[$sapi->id] = [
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
                                        'deleted_at' => $sapi->deleted_at->format('d M Y, H:i') . ' (' . $sapi->deleted_at->diffForHumans() . ')',
                                        'restore_url' => route('pengurus_kampung.katalog.restore', $sapi->id),
                                        'force_delete_url' => route('pengurus_kampung.katalog.force_delete', $sapi->id),
                                    ];
                                @endphp
                                <tr id="sampah-row-{{ $sapi->id }}">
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
                                    <td data-label="Dihapus">
                                        <span class="deleted-date-text">{{ $sapi->deleted_at->format('d M Y') }}</span>
                                    </td>
                                    <td class="td-aksi" data-label="Aksi" style="text-align: center;">
                                        <div class="action-btn-group">
                                            <form method="POST" action="{{ route('pengurus_kampung.katalog.restore', $sapi->id) }}" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn-tbl btn-icon-sq btn-restore" title="Pulihkan ke katalog aktif">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('pengurus_kampung.katalog.force_delete', $sapi->id) }}" onsubmit="return confirm('PERINGATAN: Sapi {{ addslashes($sapi->jenis) }} akan DIHAPUS PERMANEN beserta semua berkasnya. Tindakan ini tidak dapat dibatalkan. Lanjutkan?')" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-tbl btn-icon-sq btn-force-delete" title="Hapus Permanen">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                            </form>

                                            <button type="button" class="btn-tbl btn-detail-view" onclick="openSampahDetail({{ $sapi->id }})" title="Lihat detail ternak">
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

{{-- Modal Detail Sampah Katalog --}}
<div class="modal-sampah" id="modalSampahDetail" onclick="closeSampahDetail(event)">
    <div class="modal-sampah-card" onclick="event.stopPropagation()">
        <div class="modal-head">
            <h4>
                <i class="bi bi-trash3-fill" style="color: #dc2626;"></i>
                <span id="detSampahTitle">Detail Katalog di Sampah</span>
            </h4>
            <button type="button" class="modal-close" onclick="closeSampahDetail()">&times;</button>
        </div>
        <div class="modal-body-scroll">
            <div class="modal-photo-box" id="detSampahPhoto">
                <i class="bi bi-image" style="font-size: 2.5rem;"></i>
            </div>

            <div class="detail-group">
                <div class="detail-row"><span>Jenis Sapi</span><strong id="detJenis">-</strong></div>
                <div class="detail-row"><span>Harga</span><strong id="detHarga" style="color: var(--green-brand);">-</strong></div>
                <div class="detail-row"><span>Umur & Bobot</span><strong id="detSpek">-</strong></div>
                <div class="detail-row"><span>Tipe Penjualan</span><strong id="detTipe">-</strong></div>
                <div class="detail-row"><span>Waktu Dihapus</span><strong id="detDeleted">-</strong></div>
            </div>

            <div class="detail-group">
                <div class="detail-row"><span>Pemilik / Peternak</span><strong id="detPeternak">-</strong></div>
                <div class="detail-row"><span>Email Peternak</span><strong id="detEmail">-</strong></div>
                <div class="detail-row"><span>Lokasi Kandang</span><strong id="detLokasi">-</strong></div>
            </div>
        </div>
        <div class="modal-foot">
            <form id="detFormForceDelete" method="POST" onsubmit="return confirm('PERINGATAN: Data sapi ini akan DIHAPUS PERMANEN beserta semua berkasnya. Lanjutkan?')" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-tbl btn-force-delete" style="height: 38px; padding: 0 1rem;">
                    <i class="bi bi-exclamation-octagon-fill"></i> Hapus Permanen
                </button>
            </form>

            <form id="detFormRestore" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-tbl btn-restore" style="height: 38px; padding: 0 1.1rem;">
                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan Katalog
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const sampahSapiData = @json($sampahPayload ?? []);

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebar-overlay').classList.toggle('open');
    }

    function openSampahDetail(id) {
        const sapi = sampahSapiData[id];
        if (!sapi) return;

        document.getElementById('detSampahTitle').textContent = sapi.jenis;
        document.getElementById('detJenis').textContent = sapi.jenis;
        document.getElementById('detHarga').textContent = sapi.harga;
        document.getElementById('detSpek').textContent = sapi.umur + ' • ' + sapi.bobot;
        document.getElementById('detTipe').textContent = sapi.tipe;
        document.getElementById('detDeleted').textContent = sapi.deleted_at;
        document.getElementById('detPeternak').textContent = sapi.peternak_name;
        document.getElementById('detEmail').textContent = sapi.peternak_email;
        document.getElementById('detLokasi').textContent = sapi.lokasi;

        const photoBox = document.getElementById('detSampahPhoto');
        if (sapi.foto) {
            photoBox.innerHTML = '<img src="' + sapi.foto + '" alt="Foto Sapi">';
        } else {
            photoBox.innerHTML = '<i class="bi bi-image" style="font-size: 2.5rem;"></i>';
        }

        document.getElementById('detFormRestore').action = sapi.restore_url;
        document.getElementById('detFormForceDelete').action = sapi.force_delete_url;

        document.getElementById('modalSampahDetail').classList.add('open');
    }

    function closeSampahDetail(e) {
        if (!e || e.target.id === 'modalSampahDetail') {
            document.getElementById('modalSampahDetail').classList.remove('open');
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSampahDetail();
        }
    });
</script>
@endsection
