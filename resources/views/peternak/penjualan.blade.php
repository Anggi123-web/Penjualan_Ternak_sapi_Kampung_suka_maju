@extends('layouts.peternak', ['title' => 'Penjualan — Sistem Penjualan Sapi'])

@section('page-styles')
<style>
    .page-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .toolbar-info {
        font-size: 0.9rem;
        color: var(--text-secondary);
    }

    .toolbar-info strong {
        color: var(--text-heading);
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.7rem 1.25rem;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(5, 150, 105, 0.3);
        color: white;
    }

    /* Sapi Cards Grid */
    .sapi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .sapi-card {
        background: var(--bg-card);
        backdrop-filter: blur(20px);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        color: inherit;
        display: flex;
        flex-direction: column;
    }

    .sapi-card:hover {
        transform: translateY(-4px);
        border-color: rgba(148, 163, 184, 0.15);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
    }

    .sapi-card-img-link {
        display: block;
        text-decoration: none;
        overflow: hidden;
    }

    .sapi-card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: rgba(15, 23, 42, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .sapi-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .sapi-card:hover .sapi-card-img img {
        transform: scale(1.04);
    }

    .sapi-card-img-placeholder {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.9));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        opacity: 0.4;
    }

    .sapi-card-body {
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex: 1;
    }

    .sapi-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .sapi-card-jenis-link {
        text-decoration: none;
        color: inherit;
    }

    .sapi-card-jenis {
        font-size: 1.1rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--text-heading);
        transition: color 0.2s ease;
    }

    .sapi-card-jenis-link:hover .sapi-card-jenis {
        color: var(--green-brand);
    }

    .sapi-card-harga {
        font-size: 1rem;
        font-weight: 800;
        color: var(--green-brand);
        white-space: nowrap;
    }

    .sapi-card-details {
        display: flex;
        gap: 1.25rem;
        margin-bottom: 0.85rem;
    }

    .sapi-detail-item {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .sapi-detail-item strong {
        color: var(--text-primary);
    }

    /* Health Badge */
    .health-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .health-belum {
        background: rgba(245, 158, 11, 0.15);
        border: 1px solid rgba(245, 158, 11, 0.3);
        color: var(--accent-amber-text);
    }

    .health-sehat {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: var(--green-brand);
    }

    .health-tidak-sehat {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #dc2626;
    }
    [data-theme="dark"] .health-tidak-sehat {
        color: #fca5a5;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 1.5rem;
        color: var(--text-secondary);
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1.25rem;
        opacity: 0.4;
    }

    .empty-state h3 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-heading);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        font-size: 0.9rem;
        max-width: 420px;
        margin: 0 auto 1.5rem;
        line-height: 1.6;
        color: var(--text-secondary);
    }

    /* Alert */
    .alert-success {
        background: rgba(16, 185, 129, 0.08);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 12px;
        padding: 0.85rem 1rem;
        margin-bottom: 1.5rem;
        font-size: 0.85rem;
        color: var(--green-brand);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Card Actions */
    .sapi-card-actions {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 0.5rem;
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(148, 163, 184, 0.08);
    }

    .action-form {
        margin: 0;
        display: flex;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.55rem 0.5rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        white-space: nowrap;
        width: 100%;
        text-align: center;
    }

    .btn-action span {
        font-size: 0.85rem;
    }

    /* Detail Button */
    .btn-action.btn-detail {
        background: var(--bg-muted);
        color: var(--text-primary);
        border-color: var(--border-color);
    }

    .btn-action.btn-detail:hover {
        background: var(--border-color);
        color: var(--text-heading);
        transform: translateY(-1px);
    }

    /* Edit Button */
    .btn-action.btn-edit {
        background: rgba(59, 130, 246, 0.12);
        color: #2563eb;
        border-color: rgba(59, 130, 246, 0.25);
    }
    [data-theme="dark"] .btn-action.btn-edit {
        color: #93c5fd;
    }

    .btn-action.btn-edit:hover {
        background: rgba(59, 130, 246, 0.22);
        color: #1d4ed8;
        border-color: rgba(59, 130, 246, 0.45);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        transform: translateY(-1px);
    }
    [data-theme="dark"] .btn-action.btn-edit:hover {
        color: #bfdbfe;
    }

    /* Delete Button */
    .btn-action.btn-delete {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border-color: rgba(239, 68, 68, 0.2);
    }
    [data-theme="dark"] .btn-action.btn-delete {
        color: #fca5a5;
    }

    .btn-action.btn-delete:hover {
        background: rgba(239, 68, 68, 0.22);
        color: #b91c1c;
        border-color: rgba(239, 68, 68, 0.4);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15);
        transform: translateY(-1px);
    }
    [data-theme="dark"] .btn-action.btn-delete:hover {
        color: #f87171;
    }

    .btn-sampah-nav {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.7rem 1.25rem;
        background: rgba(239, 68, 68, 0.12);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    [data-theme="dark"] .btn-sampah-nav {
        color: #fca5a5;
    }

    .btn-sampah-nav:hover {
        background: rgba(239, 68, 68, 0.22);
        border-color: rgba(239, 68, 68, 0.5);
        color: #b91c1c;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.2);
    }
    [data-theme="dark"] .btn-sampah-nav:hover {
        color: #ffffff;
    }

    @media (max-width: 640px) {
        .sapi-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 360px) {
        .sapi-card-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('page-content')
<div class="page-header">
    <h1>Penjualan</h1>
    <p>Kelola data sapi Anda untuk dijual.</p>
</div>

@if (session('success'))
    <div class="alert-success">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif

<div class="page-toolbar">
    <div class="toolbar-info">
        Total: <strong>{{ $sapis->count() }}</strong> sapi aktif
    </div>
    <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('peternak.sapi.sampah') }}" class="btn-sampah-nav" id="btn-sampah-peternak" title="Lihat Sapi di Sampah">
            <i class="bi bi-trash3"></i> Sampah ({{ $totalSampah ?? 0 }})
        </a>
        <a href="{{ route('peternak.sapi.create') }}" class="btn-primary" id="btn-tambah-sapi">
            <i class="bi bi-plus-lg"></i> Tambah Data Sapi
        </a>
    </div>
</div>

@if ($sapis->isEmpty())
    <div class="content-card">
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
            <h3>Belum Ada Data Sapi</h3>
            <p>Mulai tambahkan data sapi Anda untuk dijual. Klik tombol "Tambah Data Sapi" di atas.</p>
            <a href="{{ route('peternak.sapi.create') }}" class="btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Data Sapi
            </a>
        </div>
    </div>
@else
    <div class="sapi-grid">
        @foreach ($sapis as $sapi)
            <div class="sapi-card" id="sapi-card-{{ $sapi->id }}">
                <a href="{{ route('peternak.sapi.show', $sapi->id) }}" class="sapi-card-img-link" title="Lihat detail {{ $sapi->jenis }}">
                    @if ($sapi->first_foto)
                        <div class="sapi-card-img" style="position: relative;">
                            <img src="{{ asset('storage/' . $sapi->first_foto) }}" alt="Foto {{ $sapi->jenis }}" loading="lazy">
                            <span style="position: absolute; top: 0.75rem; left: 0.75rem; padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;
                                {{ $sapi->is_preorder ? 'background: rgba(245,158,11,0.9); color: #fff;' : 'background: rgba(16,185,129,0.9); color: #fff;' }}">
                                {{ $sapi->tipe_penjualan_label }}
                            </span>
                        </div>
                    @else
                        <div class="sapi-card-img-placeholder" style="position: relative;">
                            <i class="bi bi-image" style="font-size: 2.5rem; opacity: 0.5;"></i>
                            <span style="position: absolute; top: 0.75rem; left: 0.75rem; padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;
                                {{ $sapi->is_preorder ? 'background: rgba(245,158,11,0.9); color: #fff;' : 'background: rgba(16,185,129,0.9); color: #fff;' }}">
                                {{ $sapi->tipe_penjualan_label }}
                            </span>
                        </div>
                    @endif
                </a>

                <div class="sapi-card-body">
                    <div>
                        <div class="sapi-card-header">
                            <a href="{{ route('peternak.sapi.show', $sapi->id) }}" class="sapi-card-jenis-link" title="Lihat detail {{ $sapi->jenis }}">
                                <div class="sapi-card-jenis">{{ $sapi->jenis }}</div>
                            </a>
                            <div class="sapi-card-harga">{{ $sapi->harga_formatted }}</div>
                        </div>

                        <div class="sapi-card-details">
                            <div class="sapi-detail-item">
                                <i class="bi bi-calendar3"></i> <strong>{{ $sapi->umur_formatted }}</strong>
                            </div>
                            <div class="sapi-detail-item">
                                <i class="bi bi-speedometer2"></i> <strong>{{ number_format($sapi->bobot, 0) }} kg</strong>
                            </div>
                        </div>

                        <div style="margin-bottom: 0.5rem;">
                            @if ($sapi->status_kesehatan === 'sehat')
                                <span class="health-badge health-sehat"><i class="bi bi-check-circle-fill"></i> Terverifikasi Sehat</span>
                            @elseif ($sapi->status_kesehatan === 'tidak_sehat')
                                <span class="health-badge health-tidak-sehat"><i class="bi bi-x-circle-fill"></i> Tidak Sehat</span>
                            @else
                                <span class="health-badge health-belum"><i class="bi bi-hourglass-split"></i> Belum Diperiksa</span>
                            @endif
                        </div>
                    </div>

                    <div class="sapi-card-actions">
                        <a href="{{ route('peternak.sapi.show', $sapi->id) }}" class="btn-action btn-detail" id="btn-detail-sapi-{{ $sapi->id }}" title="Lihat Detail">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                        <a href="{{ route('peternak.sapi.edit', $sapi->id) }}" class="btn-action btn-edit" id="btn-edit-sapi-{{ $sapi->id }}" title="Edit Data Sapi">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('peternak.sapi.delete', $sapi->id) }}" onsubmit="return confirm('Pindahkan data sapi ini ke Sampah?')" class="action-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" id="btn-delete-sapi-{{ $sapi->id }}" title="Pindahkan ke Sampah">
                                <i class="bi bi-trash3"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
