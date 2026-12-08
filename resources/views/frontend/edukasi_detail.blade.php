@extends('layouts.frontend')

@section('title', $edukasi->judul . ' — Sistem Penjualan Sapi')

@section('content')
<style>
    .edukasi-detail-wrap {
        background-color: var(--bg-body, #f8fafc);
        padding: 130px 0 3rem;
        min-height: 100vh;
    }
    .edukasi-detail-card {
        background: var(--bg-card, white);
        border: 1px solid var(--border-color, rgba(0,0,0,0.06));
        border-radius: 1rem;
        padding: 2.5rem;
        box-shadow: var(--card-shadow, 0 4px 6px -1px rgba(0,0,0,0.05));
    }
    .edukasi-detail-title {
        font-size: 2.15rem;
        font-weight: 800;
        color: var(--text-heading, #1e293b);
        margin: 0 0 0.5rem 0;
        line-height: 1.25;
    }
    @media (max-width: 640px) {
        .edukasi-detail-wrap {
            padding: 92px 0 2.5rem;
        }
        .edukasi-detail-card {
            padding: 1.25rem;
        }
        .edukasi-detail-title {
            font-size: 1.45rem;
        }
    }
</style>
<div class="edukasi-detail-wrap">
    <div style="max-width: 800px; margin: 0 auto; padding: 0 1rem;">
        
        <!-- Back Button -->
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('beranda') }}" style="text-decoration: none; color: var(--text-secondary, #64748b); font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: color 0.2s;">
                ← Kembali ke Beranda
            </a>
        </div>

        <!-- Main Banner -->
        <div style="width: 100%; aspect-ratio: 629/192; overflow: hidden; border-radius: 1rem; box-shadow: var(--card-shadow, 0 4px 6px -1px rgba(0,0,0,0.1)); margin-bottom: 1.5rem; background: var(--bg-card, #fff);">
            <img src="{{ asset('storage/' . $edukasi->gambar) }}" alt="{{ $edukasi->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
        </div>

        <!-- Content Area -->
        <div class="edukasi-detail-card">
            
            <!-- Header -->
            <header style="margin-bottom: 1.75rem; border-bottom: 1px solid var(--border-color, #f1f5f9); padding-bottom: 1.25rem;">
                <h1 class="edukasi-detail-title">
                    {{ $edukasi->judul }}
                </h1>
                <div style="color: var(--text-secondary, #64748b); font-size: 0.9rem; display: flex; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                    <span>Diunggah pada {{ $edukasi->created_at->format('d M Y') }}</span>
                    <span style="background: rgba(99, 102, 241, 0.15); color: #4338ca; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.8rem; font-weight: 700;">Edukasi</span>
                </div>
            </header>

            <!-- Deskripsi Awal -->
            @if($edukasi->deskripsi)
            <div style="font-size: 1.1rem; line-height: 1.7; color: var(--text-primary, #334155); margin-bottom: 2.5rem;">
                {!! nl2br(e($edukasi->deskripsi)) !!}
            </div>
            @endif

            <!-- Konten Dinamis -->
            @if(is_array($edukasi->konten_edukasi) && count($edukasi->konten_edukasi) > 0)
                <div class="edukasi-content-blocks" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @foreach($edukasi->konten_edukasi as $block)
                        @if($block['type'] === 'poin')
                            <div style="display: flex; gap: 1rem; align-items: flex-start; background: var(--bg-surface, #f8fafc); padding: 1.5rem; border-radius: 0.75rem; border-left: 4px solid #8b5cf6; border: 1px solid var(--border-color, transparent); border-left-width: 4px; border-left-color: #8b5cf6;">
                                <div style="color: #8b5cf6; font-size: 1.25rem; margin-top: -0.25rem;">•</div>
                                <div style="font-size: 1.05rem; line-height: 1.6; color: var(--text-primary, #334155);">
                                    {!! nl2br(e($block['content'])) !!}
                                </div>
                            </div>
                        @elseif($block['type'] === 'gambar')
                            <div style="margin: 1rem 0; border-radius: 0.75rem; overflow: hidden; box-shadow: 0 2px 4px -1px rgba(0,0,0,0.1);">
                                <img src="{{ asset('storage/' . $block['content']) }}" alt="Gambar Edukasi Tambahan" style="width: 100%; height: auto; display: block;">
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
