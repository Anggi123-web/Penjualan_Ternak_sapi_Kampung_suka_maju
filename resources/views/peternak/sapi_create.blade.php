@extends('layouts.peternak', ['title' => 'Tambah Data Sapi — Sistem Penjualan Sapi'])

@section('page-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    #map {
        height: 320px;
        border-radius: 12px;
        border: 1px solid rgba(148, 163, 184, 0.1);
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
        z-index: 1;
    }
    .gps-btn {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.2s ease;
    }
    .gps-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #94a3b8;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 1.25rem;
        transition: color 0.2s ease;
    }

    .back-link:hover {
        color: var(--text-heading);
    }

    .form-card {
        background: var(--bg-card);
        backdrop-filter: blur(20px);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 2rem;
        color: var(--text-primary);
    }

    .form-card h3 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        letter-spacing: -0.02em;
        color: var(--text-heading);
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.15rem;
    }

    .form-full {
        grid-column: 1 / -1;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .form-input, .form-select {
        width: 100%;
        padding: 0.8rem 1rem;
        background: var(--input-bg);
        border: 1px solid var(--input-border);
        border-radius: 10px;
        color: var(--text-primary);
        font-size: 0.9rem;
        font-family: 'Inter', sans-serif;
        transition: all 0.2s ease;
        outline: none;
    }

    .form-select {
        appearance: none;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        padding-right: 2.25rem;
    }

    .form-select option {
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .form-input::placeholder {
        color: var(--text-muted);
    }

    .form-input:focus, .form-select:focus {
        border-color: var(--green-brand);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
    }

    .form-hint {
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-top: 0.35rem;
    }

    .input-group {
        position: relative;
    }

    .input-suffix {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 600;
        pointer-events: none;
    }

    .input-prefix {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
        pointer-events: none;
    }

    .form-input.has-prefix {
        padding-left: 2.5rem;
    }

    .form-input.has-suffix {
        padding-right: 3rem;
    }

    /* File Upload */
    .file-upload {
        position: relative;
        border: 2px dashed var(--border-strong);
        border-radius: 12px;
        padding: 1.75rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        background: var(--bg-muted);
    }

    .file-upload:hover {
        border-color: var(--green-brand);
        background: var(--green-subtle);
    }

    .file-upload input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    .file-upload-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        opacity: 0.7;
        color: var(--text-secondary);
    }

    .file-upload-text {
        font-size: 0.85rem;
        color: var(--text-primary);
        font-weight: 600;
    }

    .file-upload-hint {
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .file-preview {
        margin-top: 0.75rem;
        display: none;
    }

    .file-preview img {
        max-width: 100%;
        max-height: 200px;
        border-radius: 8px;
        object-fit: cover;
    }

    .file-preview video {
        max-width: 100%;
        max-height: 200px;
        border-radius: 8px;
    }

    .file-preview-name {
        font-size: 0.8rem;
        color: #6ee7b7;
        font-weight: 600;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Buttons */
    .form-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.75rem;
    }

    .btn-submit {
        padding: 0.8rem 2rem;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(5, 150, 105, 0.3);
    }

    .btn-cancel {
        padding: 0.8rem 1.5rem;
        background: var(--bg-muted);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn-cancel:hover {
        color: var(--text-heading);
        background: var(--border-color);
        border-color: var(--text-secondary);
    }

    /* Error */
    .form-error-list {
        background: rgba(239, 68, 68, 0.08);
        border: 1px solid rgba(239, 68, 68, 0.2);
        border-radius: 12px;
        padding: 0.85rem 1rem;
        margin-bottom: 1.5rem;
        list-style: none;
    }

    .form-error-list li {
        font-size: 0.85rem;
        color: #fca5a5;
        line-height: 1.6;
    }

    /* Tipe Penjualan Toggle */
    .tipe-toggle {
        display: flex;
        gap: 0.75rem;
    }

    .tipe-option {
        flex: 1;
        cursor: pointer;
    }

    .tipe-option input[type="radio"] {
        display: none;
    }

    .tipe-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.8rem 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid var(--border-color);
        background: var(--bg-muted);
        color: var(--text-secondary);
    }

    .tipe-option input[type="radio"]:checked + .tipe-order {
        border-color: var(--green-brand);
        background: var(--green-subtle);
        color: var(--green-brand);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.08);
    }

    .tipe-option input[type="radio"]:checked + .tipe-preorder {
        border-color: #f59e0b;
        background: var(--accent-amber-bg);
        color: var(--accent-amber-text);
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.08);
    }

    @media (max-width: 640px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('page-content')
<a href="{{ route('peternak.penjualan') }}" class="back-link">
    ← Kembali ke Penjualan
</a>

<div class="page-header">
    <h1>Tambah Data Sapi</h1>
    <p>Isi data sapi yang ingin Anda jual.</p>
</div>

@php
    $phpMaxFile = ini_get('upload_max_filesize') ?: '2M';
    $phpMaxPost = ini_get('post_max_size') ?: '8M';
    $toBytes = function ($val) {
        $val = trim((string) $val);
        $unit = strtolower(substr($val, -1));
        $num = (float) $val;
        return match ($unit) {
            'g' => (int) ($num * 1024 * 1024 * 1024),
            'm' => (int) ($num * 1024 * 1024),
            'k' => (int) ($num * 1024),
            default => (int) $num,
        };
    };
    $maxFileBytes = $toBytes($phpMaxFile);
    $maxPostBytes = $toBytes($phpMaxPost);
    $videoMaxBytes = min($maxFileBytes, 50 * 1024 * 1024);
    $videoMaxLabel = $maxFileBytes < 50 * 1024 * 1024 ? $phpMaxFile : '50MB';
@endphp

@if (request('upload_error') === 'too_large')
    <ul class="form-error-list">
        <li>
            <i class="bi bi-exclamation-triangle-fill"></i>
            Ukuran berkas foto/video melebihi batas server PHP saat ini (Maks per berkas: <strong>{{ $phpMaxFile }}</strong>, Maks total unggahan: <strong>{{ $phpMaxPost }}</strong>). Silakan perkecil ukuran file atau jalankan server dengan <code>composer serve</code>.
        </li>
    </ul>
@endif

@if ($errors->any())
    <ul class="form-error-list">
        @foreach ($errors->all() as $error)
            <li><i class="bi bi-exclamation-triangle-fill"></i> {{ $error }}</li>
        @endforeach
    </ul>
@endif

<div id="client-upload-error" class="form-error-list" style="display: none;"></div>

<form method="POST" action="{{ route('peternak.sapi.store') }}" enctype="multipart/form-data" id="form-tambah-sapi">
    @csrf

    <div class="form-card">
        <h3><i class="bi bi-info-circle"></i> Informasi Sapi</h3>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="jenis">Jenis Sapi</label>
                <select id="jenis" name="jenis" class="form-select" required>
                    <option value="" disabled {{ old('jenis') ? '' : 'selected' }}>— Pilih jenis —</option>
                    <option value="Limosin" {{ old('jenis') === 'Limosin' ? 'selected' : '' }}>Limosin</option>
                    <option value="Simental" {{ old('jenis') === 'Simental' ? 'selected' : '' }}>Simental</option>
                    <option value="Brahman" {{ old('jenis') === 'Brahman' ? 'selected' : '' }}>Brahman</option>
                    <option value="Bali" {{ old('jenis') === 'Bali' ? 'selected' : '' }}>Bali</option>
                    <option value="Madura" {{ old('jenis') === 'Madura' ? 'selected' : '' }}>Madura</option>
                    <option value="PO (Peranakan Ongole)" {{ old('jenis') === 'PO (Peranakan Ongole)' ? 'selected' : '' }}>PO (Peranakan Ongole)</option>
                    <option value="Angus" {{ old('jenis') === 'Angus' ? 'selected' : '' }}>Angus</option>
                    <option value="Hereford" {{ old('jenis') === 'Hereford' ? 'selected' : '' }}>Hereford</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="umur">Umur</label>
                <div class="input-group">
                    <input type="number" id="umur" name="umur" class="form-input has-suffix" placeholder="Contoh: 24" value="{{ old('umur') }}" min="1" required>
                    <span class="input-suffix">bulan</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="bobot">Bobot</label>
                <div class="input-group">
                    <input type="number" id="bobot" name="bobot" class="form-input has-suffix" placeholder="Contoh: 450" value="{{ old('bobot') }}" min="1" step="0.01" required>
                    <span class="input-suffix">kg</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="harga">Harga</label>
                <div class="input-group">
                    <span class="input-prefix">Rp</span>
                    <input type="number" id="harga" name="harga" class="form-input has-prefix" placeholder="Contoh: 15000000" value="{{ old('harga') }}" min="1" required>
                </div>
            </div>

            <div class="form-group form-full">
                <label class="form-label">Tipe Penjualan</label>
                <div class="tipe-toggle">
                    <label class="tipe-option">
                        <input type="radio" name="tipe_penjualan" value="order" {{ old('tipe_penjualan', 'order') === 'order' ? 'checked' : '' }} onchange="togglePreorder()">
                        <span class="tipe-label tipe-order"><i class="bi bi-lightning-charge-fill"></i> Order</span>
                    </label>
                    <label class="tipe-option">
                        <input type="radio" name="tipe_penjualan" value="pre_order" {{ old('tipe_penjualan') === 'pre_order' ? 'checked' : '' }} onchange="togglePreorder()">
                        <span class="tipe-label tipe-preorder"><i class="bi bi-hourglass-split"></i> Pre-Order</span>
                    </label>
                </div>
                <div class="form-hint">Pilih "Order" untuk jual langsung, atau "Pre-Order" jika sapi belum tersedia saat ini.</div>
            </div>

            <div class="form-group" id="preorder-bulan-group" style="display: none;">
                <label class="form-label" for="preorder_bulan">Bulan Pre-Order</label>
                <select id="preorder_bulan" name="preorder_bulan" class="form-select">
                    <option value="" disabled {{ old('preorder_bulan') ? '' : 'selected' }}>— Pilih bulan —</option>
                    @foreach (['1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April', '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus', '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $num => $nama)
                        <option value="{{ $num }}" {{ old('preorder_bulan') == $num ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" id="preorder-tahun-group" style="display: none;">
                <label class="form-label" for="preorder_tahun">Tahun Pre-Order</label>
                <select id="preorder_tahun" name="preorder_tahun" class="form-select">
                    <option value="" disabled {{ old('preorder_tahun') ? '' : 'selected' }}>— Pilih tahun —</option>
                    @for ($y = date('Y'); $y <= date('Y') + 5; $y++)
                        <option value="{{ $y }}" {{ old('preorder_tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div class="form-group form-full" id="preorder-biaya-group" style="display: none;">
                <label class="form-label" for="biaya_perawatan_harian">Biaya Perawatan Harian (Rp / Hari)</label>
                <div class="input-wrapper">
                    <span class="input-prefix">Rp</span>
                    <input type="number" id="biaya_perawatan_harian" name="biaya_perawatan_harian" class="form-input has-prefix" placeholder="Contoh: 25000" value="{{ old('biaya_perawatan_harian', 25000) }}" min="0">
                </div>
                <div class="form-hint">Biaya pakan, suplemen, dan perawatan harian selama sapi dititipkan di kandang Anda (default: Rp 25.000 / hari). Biaya ini akan dihitung otomatis saat pembeli memilih tanggal penjemputan/pengantaran.</div>
            </div>
        </div>
    </div>

    <div class="form-card" style="margin-top: 1.5rem;">
        <h3><i class="bi bi-camera-video"></i> Foto & Video</h3>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Foto Sapi (Bisa lebih dari 1)</label>
                <div class="file-upload" id="foto-upload-area">
                    <input type="file" name="foto[]" accept="image/*,.heic,.heif" id="foto-input" multiple onchange="handleFotoUpload(this)">
                    <div class="file-upload-icon"><i class="bi bi-camera"></i></div>
                    <div class="file-upload-text">Klik atau seret foto ke sini</div>
                    <div class="file-upload-hint">Format: JPG, PNG, WebP, HEIC/HEIF (Kompresi &amp; konversi otomatis aktif)</div>
                </div>
                <div id="foto-preview" style="display: none; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 1rem; margin-top: 1rem;"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Video Sapi (Bisa lebih dari 1)</label>
                <div class="file-upload" id="video-upload-area">
                    <input type="file" accept="video/*" id="video-input" multiple onchange="handleVideoUpload(this)">
                    <div class="file-upload-icon"><i class="bi bi-camera-video"></i></div>
                    <div class="file-upload-text">Klik atau pilih video dari HP Anda</div>
                    <div class="file-upload-hint">MP4, MOV, AVI, WebM — Langsung dari kamera (hingga 500MB, diunggah bertahap &amp; dikompres otomatis)</div>
                </div>
                <div id="uploaded-videos-container"></div>
                <div id="video-preview" style="display: none; grid-template-columns: repeat(auto-fill, minmax(175px, 1fr)); gap: 0.85rem; margin-top: 1rem;"></div>
            </div>
        </div>
    </div>

    <div class="form-card" style="margin-top: 1.5rem;">
        <h3><i class="bi bi-geo-alt-fill"></i> Lokasi Kandang / Sapi</h3>
        <div class="form-grid">
            <div class="form-group form-full">
                <label class="form-label">Cari & Tentukan Lokasi Pada Peta</label>
                <div id="map"></div>
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                    <span class="form-hint">Geser penanda merah ke lokasi kandang atau klik langsung pada peta.</span>
                    <button type="button" class="gps-btn" onclick="getCurrentLocation()">
                        <i class="bi bi-crosshair"></i> Gunakan Lokasi GPS Saya
                    </button>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="latitude">Latitude</label>
                <input type="text" id="latitude" name="latitude" class="form-input" placeholder="Klik pada peta..." value="{{ old('latitude', auth()->user()->latitude) }}" readonly required>
            </div>

            <div class="form-group">
                <label class="form-label" for="longitude">Longitude</label>
                <input type="text" id="longitude" name="longitude" class="form-input" placeholder="Klik pada peta..." value="{{ old('longitude', auth()->user()->longitude) }}" readonly required>
            </div>

            <div class="form-group form-full">
                <label class="form-label">Keterangan Alamat Kandang (Dari Profil Anda)</label>
                <div style="background: var(--bg-muted); border: 1px solid var(--border-color); border-radius: 12px; padding: 0.85rem 1rem; font-size: 0.9rem; color: var(--text-primary); line-height: 1.5;">
                    <i class="bi bi-house-door"></i> {{ auth()->user()->alamat ?? 'Alamat belum diatur di profil Anda.' }}
                </div>
                <input type="hidden" name="lokasi" value="{{ auth()->user()->alamat }}">
                <div class="form-hint" style="margin-top: 0.35rem;">Alamat ini diambil otomatis dari profil pendaftaran Anda agar Anda tidak perlu menginputnya kembali.</div>
            </div>
        </div>
    </div>

    <div class="form-card" style="margin-top: 1.5rem;">
        <h3><i class="bi bi-heart-pulse"></i> Riwayat Kesehatan</h3>
        <div style="background: rgba(245,158,11,0.1); border: 1px solid rgba(245,158,11,0.25); border-radius: 10px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem;">
            <span style="font-size: 1.25rem;"><i class="bi bi-hourglass-split" style="color: #f59e0b;"></i></span>
            <div>
                <div style="font-size: 0.85rem; font-weight: 600; color: var(--accent-amber-text);">Menunggu Pemeriksaan Mantri Hewan</div>
                <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.15rem;">Data sapi akan dikirim ke Mantri Hewan terlebih dahulu. Sapi akan otomatis tampil di katalog publik setelah diperiksa dan dinyatakan <strong>Sehat</strong>.</div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit" id="btn-simpan-sapi">
            <i class="bi bi-floppy"></i> Simpan Data Sapi
        </button>
        <a href="{{ route('peternak.penjualan') }}" class="btn-cancel">
            Batal
        </a>
    </div>
</form>

<script>
    function previewFile(input, previewId, type) {
        const preview = document.getElementById(previewId);
        const file = input.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                let html = '';
                if (type === 'image') {
                    html = '<img src="' + e.target.result + '" alt="Preview">';
                } else {
                    html = '<video src="' + e.target.result + '" controls></video>';
                }
                html += '<div class="file-preview-name"><i class="bi bi-check-circle-fill" style="color: #10b981;"></i> ' + file.name + '</div>';
                preview.innerHTML = html;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    function togglePreorder() {
        const tipe = document.querySelector('input[name="tipe_penjualan"]:checked');
        const bulanGroup = document.getElementById('preorder-bulan-group');
        const tahunGroup = document.getElementById('preorder-tahun-group');
        const biayaGroup = document.getElementById('preorder-biaya-group');

        if (tipe && tipe.value === 'pre_order') {
            bulanGroup.style.display = 'block';
            tahunGroup.style.display = 'block';
            if (biayaGroup) biayaGroup.style.display = 'block';
        } else {
            bulanGroup.style.display = 'none';
            tahunGroup.style.display = 'none';
            if (biayaGroup) biayaGroup.style.display = 'none';
        }
    }

    // Initialize on page load (for old() values)
    document.addEventListener('DOMContentLoaded', togglePreorder);
</script>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://cdn.jsdelivr.net/npm/heic2any@0.0.4/dist/heic2any.min.js"></script>
<script>
    let map, marker;
    const defaultLat = {{ auth()->user()->latitude ?? -6.2088 }};
    const defaultLng = {{ auth()->user()->longitude ?? 106.8456 }};

    document.addEventListener('DOMContentLoaded', function() {
        const oldLat = document.getElementById('latitude').value;
        const oldLng = document.getElementById('longitude').value;
        
        const startLat = oldLat ? parseFloat(oldLat) : defaultLat;
        const startLng = oldLng ? parseFloat(oldLng) : defaultLng;
        const zoomLevel = oldLat ? 16 : 10;

        // Initialize map
        map = L.map('map').setView([startLat, startLng], zoomLevel);

        // Google Satellite Hybrid tile layer
        L.tileLayer('https://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google Maps Satelit'
        }).addTo(map);

        // Create marker
        marker = L.marker([startLat, startLng], {
            draggable: true
        }).addTo(map);

        // If coordinates were already filled, keep them. Otherwise, wait for user click/drag
        if (oldLat && oldLng) {
            // already filled
        } else {
            // set values on map marker load
            updateCoordinates(startLat, startLng);
        }

        // Event: Marker dragged
        marker.on('dragend', function(e) {
            const position = marker.getLatLng();
            updateCoordinates(position.lat, position.lng);
        });

        // Event: Map clicked
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            marker.setLatLng([lat, lng]);
            updateCoordinates(lat, lng);
        });
    });

    function updateCoordinates(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(8);
        document.getElementById('longitude').value = lng.toFixed(8);
    }

    function updateMarkerAndMap(lat, lng, zoom = 16) {
        marker.setLatLng([lat, lng]);
        map.setView([lat, lng], zoom);
        updateCoordinates(lat, lng);
    }

    function getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                updateMarkerAndMap(lat, lng, 16);
            }, function(error) {
                alert('Gagal mengambil lokasi GPS Anda. Pastikan izin lokasi diaktifkan di browser.');
            });
        } else {
            alert('Browser Anda tidak mendukung layanan lokasi GPS.');
        }
    }

    const SERVER_MAX_FILE_BYTES = {{ $maxFileBytes }};
    const SERVER_MAX_POST_BYTES = {{ $maxPostBytes }};
    const VIDEO_CHUNK_LIMIT_BYTES = 500 * 1024 * 1024; // 500 MB via chunked upload
    const VIDEO_CHUNK_SIZE = 1024 * 1024; // 1 MB per potongan agar aman di semua server PHP
    const CSRF_TOKEN = @json(csrf_token());
    const CHUNK_UPLOAD_URL = @json(route('peternak.media.upload_video_chunk'));
    const DELETE_TEMP_VIDEO_URL = @json(route('peternak.media.delete_temp_video'));
    const SERVER_MAX_FILE_LABEL = @json($phpMaxFile);
    const SERVER_MAX_POST_LABEL = @json($phpMaxPost);
    let isCompressingPhotos = false;
    let activeVideoUploads = 0;

    function updateSubmitButtonState() {
        const submitBtn = document.getElementById('btn-simpan-sapi');
        if (!submitBtn) return;

        if (isCompressingPhotos) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengompres foto...';
        } else if (activeVideoUploads > 0) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-cloud-arrow-up"></i> Mengunggah video (' + activeVideoUploads + ')...';
        } else {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-floppy"></i> Simpan Data Sapi';
        }
    }

    function showClientUploadError(msg) {
        const box = document.getElementById('client-upload-error');
        if (!box) return;
        if (!msg) {
            box.style.display = 'none';
            box.innerHTML = '';
            return;
        }
        box.innerHTML = '<li style="list-style:none;"><i class="bi bi-exclamation-triangle-fill"></i> ' + msg + '</li>';
        box.style.display = 'block';
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function isHeicFile(file) {
        const name = (file.name || '').toLowerCase();
        const type = (file.type || '').toLowerCase();
        return name.endsWith('.heic') || name.endsWith('.heif') || type.includes('heic') || type.includes('heif');
    }

    async function convertHeicIfNeeded(file) {
        if (!isHeicFile(file)) return file;
        if (typeof heic2any === 'undefined') return file;
        try {
            const converted = await heic2any({
                blob: file,
                toType: 'image/jpeg',
                quality: 0.82
            });
            const blob = Array.isArray(converted) ? converted[0] : converted;
            return new File([blob], file.name.replace(/\.(heic|heif)$/i, '.jpg'), {
                type: 'image/jpeg',
                lastModified: Date.now()
            });
        } catch (err) {
            console.warn('Browser HEIC conversion fallback to server:', err);
            return file;
        }
    }

    async function compressImageFile(file, maxDimension = 1200, quality = 0.72, forceJpeg = false) {
        const isPng = !forceJpeg && ((file.type || '').toLowerCase() === 'image/png' || (file.name || '').toLowerCase().endsWith('.png'));
        const targetMime = isPng ? 'image/png' : 'image/jpeg';
        const targetExt = isPng ? '.png' : '.jpg';

        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onerror = () => resolve(file);
            reader.onload = function(event) {
                const img = new Image();
                img.onerror = () => resolve(file);
                img.onload = function() {
                    let width = img.width;
                    let height = img.height;

                    if (width > maxDimension || height > maxDimension) {
                        if (width > height) {
                            height = Math.round((height * maxDimension) / width);
                            width = maxDimension;
                        } else {
                            width = Math.round((width * maxDimension) / height);
                            height = maxDimension;
                        }
                    }

                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    canvas.toBlob((blob) => {
                        if (!blob) {
                            resolve(file);
                            return;
                        }
                        const compressedFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + targetExt, {
                            type: targetMime,
                            lastModified: Date.now()
                        });
                        resolve(compressedFile);
                    }, targetMime, quality);
                };
                img.src = event.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    async function handleFotoUpload(input) {
        const previewContainer = document.getElementById('foto-preview');
        previewContainer.innerHTML = '';
        previewContainer.style.display = 'grid';
        showClientUploadError('');

        const files = input.files;
        if (!files.length) return;

        isCompressingPhotos = true;
        updateSubmitButtonState();

        const dt = new DataTransfer();
        
        const loadingIndicator = document.createElement('div');
        loadingIndicator.style.gridColumn = '1 / -1';
        loadingIndicator.style.fontSize = '0.8rem';
        loadingIndicator.style.color = '#10b981';
        loadingIndicator.style.fontWeight = '600';
        loadingIndicator.innerText = 'Sedang mengompres gambar otomatis...';
        previewContainer.appendChild(loadingIndicator);

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const isHeic = isHeicFile(file);
            if (file.type.startsWith('image/') || isHeic) {
                try {
                    if (isHeic) {
                        loadingIndicator.innerText = 'Mengonversi foto HEIC & mengompres...';
                    }
                    const readyFile = await convertHeicIfNeeded(file);
                    let compressedFile = isHeicFile(readyFile)
                        ? readyFile
                        : await compressImageFile(readyFile, 1200, 0.72, false);

                    // Jika hasil kompresi masih > 1.5MB, kompres ulang lebih ringan agar selalu lolos upload
                    if (!isHeicFile(compressedFile) && compressedFile.size > 1.5 * 1024 * 1024) {
                        compressedFile = await compressImageFile(readyFile, 960, 0.62, true);
                    }
                    dt.items.add(compressedFile);

                    if (isHeicFile(compressedFile)) {
                        const previewItem = document.createElement('div');
                        previewItem.style.cssText = 'position:relative; border-radius:8px; padding:0.75rem 0.5rem; background:var(--bg-muted); border:1px solid var(--border-color); text-align:center; font-size:0.74rem; color:var(--text-heading);';
                        previewItem.innerHTML = `<i class="bi bi-file-earmark-image" style="font-size:1.5rem; color:#10b981; display:block; margin-bottom:4px;"></i><div style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${file.name}</div><div style="font-size:0.68rem; color:var(--text-secondary);">HEIC (konversi di server)</div>`;
                        previewContainer.appendChild(previewItem);
                    } else {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const previewItem = document.createElement('div');
                            previewItem.style.position = 'relative';
                            previewItem.style.borderRadius = '8px';
                            previewItem.style.overflow = 'hidden';
                            previewItem.style.border = '1px solid rgba(148,163,184,0.15)';
                            
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.style.width = '100%';
                            img.style.height = '100px';
                            img.style.objectFit = 'cover';
                            
                            const sizeBadge = document.createElement('div');
                            sizeBadge.style.position = 'absolute';
                            sizeBadge.style.bottom = '4px';
                            sizeBadge.style.left = '4px';
                            sizeBadge.style.background = 'rgba(15,23,42,0.85)';
                            sizeBadge.style.color = '#6ee7b7';
                            sizeBadge.style.fontSize = '9px';
                            sizeBadge.style.padding = '2px 5px';
                            sizeBadge.style.borderRadius = '4px';
                            sizeBadge.style.fontWeight = '600';
                            
                            const originalKB = (file.size / 1024).toFixed(0);
                            const compressedKB = (compressedFile.size / 1024).toFixed(0);
                            const extTag = compressedFile.type === 'image/png' ? 'PNG' : (isHeic ? 'HEIC→JPG' : 'JPG');
                            sizeBadge.innerText = `${extTag} • ${compressedKB} KB`;
                            sizeBadge.title = `Original: ${originalKB} KB`;

                            previewItem.appendChild(img);
                            previewItem.appendChild(sizeBadge);
                            previewContainer.appendChild(previewItem);
                        };
                        reader.readAsDataURL(compressedFile);
                    }
                } catch (e) {
                    console.error(e);
                    dt.items.add(file);
                }
            } else {
                dt.items.add(file);
            }
        }

        loadingIndicator.remove();
        input.files = dt.files;

        isCompressingPhotos = false;
        updateSubmitButtonState();
    }

    async function handleVideoUpload(input) {
        const previewContainer = document.getElementById('video-preview');
        const hiddenContainer = document.getElementById('uploaded-videos-container');
        previewContainer.style.display = 'grid';
        showClientUploadError('');

        const files = Array.from(input.files || []);
        input.value = ''; // Kosongkan file input agar video tidak ikut terkirim ulang saat submit form
        if (!files.length) return;

        for (const file of files) {
            if (file.size > VIDEO_CHUNK_LIMIT_BYTES) {
                const fileMB = (file.size / (1024 * 1024)).toFixed(1);
                showClientUploadError(`Video "${file.name}" (${fileMB} MB) melebihi batas maksimal 500 MB.`);
                continue;
            }

            const uploadId = 'v' + Date.now() + '_' + Math.random().toString(36).slice(2, 9);
            const previewItem = document.createElement('div');
            previewItem.style.position = 'relative';
            previewItem.style.borderRadius = '10px';
            previewItem.style.padding = '0.65rem';
            previewItem.style.background = 'var(--bg-muted, rgba(15,23,42,0.4))';
            previewItem.style.border = '1px solid var(--border-color, rgba(148,163,184,0.2))';

            const fileMB = (file.size / (1024 * 1024)).toFixed(1);
            previewItem.innerHTML = `
                <div style="display:flex; justify-content:space-between; align-items:center; gap:6px; margin-bottom:4px;">
                    <span style="font-size:0.78rem; font-weight:700; color:#3b82f6; display:flex; align-items:center; gap:4px;">
                        <i class="bi bi-camera-video-fill"></i> Video
                    </span>
                    <button type="button" class="btn-remove-vid" style="display:none; background:rgba(239,68,68,0.15); color:#ef4444; border:none; width:22px; height:22px; border-radius:6px; cursor:pointer; font-size:0.72rem; align-items:center; justify-content:center;" title="Hapus video">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div style="font-size:0.74rem; color:var(--text-heading); font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="${file.name}">${file.name}</div>
                <div class="vid-status" style="font-size:0.71rem; color:var(--text-secondary); margin-top:3px;">Mengunggah ${fileMB} MB... 0%</div>
                <div style="width:100%; height:5px; background:rgba(148,163,184,0.25); border-radius:99px; overflow:hidden; margin-top:6px;">
                    <div class="vid-progress-bar" style="width:0%; height:100%; background:linear-gradient(90deg, #10b981, #3b82f6); transition:width 0.15s ease;"></div>
                </div>
            `;
            previewContainer.appendChild(previewItem);

            const statusEl = previewItem.querySelector('.vid-status');
            const progressBar = previewItem.querySelector('.vid-progress-bar');
            const removeBtn = previewItem.querySelector('.btn-remove-vid');

            activeVideoUploads++;
            updateSubmitButtonState();

            try {
                const totalChunks = Math.max(1, Math.ceil(file.size / VIDEO_CHUNK_SIZE));
                let resultData = null;

                for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                    const start = chunkIndex * VIDEO_CHUNK_SIZE;
                    const end = Math.min(file.size, start + VIDEO_CHUNK_SIZE);
                    const chunkBlob = file.slice(start, end);

                    const formData = new FormData();
                    formData.append('upload_id', uploadId);
                    formData.append('chunk_index', chunkIndex);
                    formData.append('total_chunks', totalChunks);
                    formData.append('filename', file.name);
                    formData.append('chunk', chunkBlob, file.name);

                    const resp = await fetch(CHUNK_UPLOAD_URL, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const json = await resp.json();
                    if (!resp.ok || json.status === 'error') {
                        throw new Error(json.message || 'Gagal mengunggah potongan video.');
                    }

                    const pct = Math.round(((chunkIndex + 1) / totalChunks) * 100);
                    progressBar.style.width = pct + '%';

                    if (chunkIndex === totalChunks - 1) {
                        resultData = json;
                    } else if (pct >= 98) {
                        statusEl.textContent = 'Memproses & mengompres video...';
                    } else {
                        statusEl.textContent = `Mengunggah ${fileMB} MB... ${pct}%`;
                    }
                }

                if (resultData && resultData.path) {
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'uploaded_videos[]';
                    hiddenInput.value = resultData.path;
                    hiddenContainer.appendChild(hiddenInput);

                    progressBar.style.width = '100%';
                    progressBar.style.background = '#10b981';
                    const sizeNote = resultData.compressed
                        ? `Terkompres: ${resultData.final_size_mb} MB (dari ${resultData.original_size_mb} MB)`
                        : `Siap disimpan (${resultData.final_size_mb} MB)`;
                    statusEl.style.color = '#10b981';
                    statusEl.style.fontWeight = '600';
                    statusEl.innerHTML = `<i class="bi bi-check-circle-fill"></i> ${sizeNote}`;

                    removeBtn.style.display = 'inline-flex';
                    removeBtn.onclick = function() {
                        hiddenInput.remove();
                        previewItem.remove();
                        fetch(DELETE_TEMP_VIDEO_URL, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ path: resultData.path })
                        }).catch(() => {});
                    };
                }
            } catch (err) {
                console.error(err);
                progressBar.style.background = '#ef4444';
                statusEl.style.color = '#ef4444';
                statusEl.textContent = 'Gagal: ' + (err.message || 'Kesalahan jaringan');
                showClientUploadError(`Gagal mengunggah video "${file.name}": ${err.message || 'Coba ulangi kembali.'}`);
                removeBtn.style.display = 'inline-flex';
                removeBtn.onclick = () => previewItem.remove();
            } finally {
                activeVideoUploads = Math.max(0, activeVideoUploads - 1);
                updateSubmitButtonState();
            }
        }
    }

    document.getElementById('form-tambah-sapi')?.addEventListener('submit', function(e) {
        if (isCompressingPhotos || activeVideoUploads > 0) {
            e.preventDefault();
            showClientUploadError('Mohon tunggu sebentar, proses unggah foto/video sedang berlangsung...');
            return;
        }
        const fotoInput = document.getElementById('foto-input');
        let totalSize = 0;

        for (const f of (fotoInput?.files || [])) {
            totalSize += f.size;
        }
        if (totalSize > SERVER_MAX_POST_BYTES) {
            e.preventDefault();
            const totalMB = (totalSize / (1024 * 1024)).toFixed(1);
            showClientUploadError(`Total ukuran foto (${totalMB} MB) melebihi batas pengiriman server (${SERVER_MAX_POST_LABEL}). Kurangi jumlah foto dalam sekali unggah.`);
        }
    });
</script>
@endsection
