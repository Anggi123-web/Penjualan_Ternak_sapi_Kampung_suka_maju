<?php

namespace App\Http\Controllers;

use App\Models\Sapi;
use App\Models\Transaksi;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PeternakController extends Controller
{
    public function dashboard()
    {
        Transaksi::autoCompleteExpiredOrders();

        $userId = Auth::id();

        // 1. Data Inventaris Ternak Sapi
        $totalSapi = Sapi::where('user_id', $userId)->count();
        $sapiSehat = Sapi::where('user_id', $userId)->where('status_kesehatan', 'sehat')->count();
        $sapiBelumDiperiksa = Sapi::where('user_id', $userId)->where('status_kesehatan', 'belum_diperiksa')->count();
        $sapiTerjual = Sapi::where('user_id', $userId)->where('status_penjualan', 'terjual')->count();

        // 2. Data Laporan Penjualan & Pendapatan
        $sapiIds = Sapi::withTrashed()->where('user_id', $userId)->pluck('id');
        
        $transaksiSelesai = Transaksi::whereIn('sapi_id', $sapiIds)
            ->where('status', 'selesai');

        $totalPenjualan = $transaksiSelesai->count();
        $totalPendapatan = (int) $transaksiSelesai->sum('total_harga');
        $rataRataHarga = $totalPenjualan > 0 ? (int) round($totalPendapatan / $totalPenjualan) : 0;
        
        $pesananDiproses = Transaksi::whereIn('sapi_id', $sapiIds)
            ->whereIn('status', ['menunggu_verifikasi', 'diproses', 'dikirim'])
            ->count();

        // 3. Data Grafik Tren Penjualan Bulanan (6 bulan terakhir)
        $bulanLabels = [];
        $penjualanBulanan = [];
        $pendapatanBulanan = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();
            $label = $date->locale('id')->translatedFormat('M Y');

            $trxInMonth = Transaksi::whereIn('sapi_id', $sapiIds)
                ->where('status', 'selesai')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth]);

            $count = $trxInMonth->count();
            $sum = (int) $trxInMonth->sum('total_harga');

            $bulanLabels[] = $label;
            $penjualanBulanan[] = $count;
            $pendapatanBulanan[] = round($sum / 1000000, 2); // dalam juta rupiah untuk sumbu grafik
        }

        // 4. Data Distribusi Penjualan per Jenis Sapi
        $terjualGroup = Transaksi::whereIn('sapi_id', $sapiIds)
            ->where('status', 'selesai')
            ->with('sapi')
            ->get()
            ->groupBy(function ($item) {
                return $item->sapi ? $item->sapi->jenis : 'Lainnya';
            })
            ->map(fn($group) => $group->count());

        $populasiGroup = Sapi::where('user_id', $userId)
            ->get()
            ->groupBy('jenis')
            ->map(fn($group) => $group->count());

        $isJenisTerjual = $terjualGroup->isNotEmpty();
        $chartJenisSource = $isJenisTerjual ? $terjualGroup : $populasiGroup;
        $jenisLabels = $chartJenisSource->keys()->toArray();
        $jenisCounts = $chartJenisSource->values()->toArray();

        // 5. Pesanan Terbaru
        $pesananTerbaru = Transaksi::with(['sapi', 'pembeli'])
            ->whereIn('sapi_id', $sapiIds)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.peternak', compact(
            'totalSapi',
            'sapiSehat',
            'sapiBelumDiperiksa',
            'sapiTerjual',
            'totalPenjualan',
            'totalPendapatan',
            'rataRataHarga',
            'pesananDiproses',
            'bulanLabels',
            'penjualanBulanan',
            'pendapatanBulanan',
            'jenisLabels',
            'jenisCounts',
            'isJenisTerjual',
            'pesananTerbaru'
        ));
    }

    // ─── Penjualan / Data Sapi ───────────────────────

    public function penjualan()
    {
        $sapis = Sapi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $totalSampah = Sapi::onlyTrashed()
            ->where('user_id', Auth::id())
            ->count();

        return view('peternak.penjualan', compact('sapis', 'totalSampah'));
    }

    public function createSapi()
    {
        return view('peternak.sapi_create');
    }

    public function storeSapi(Request $request)
    {
        $request->validate([
            'jenis' => 'required|string|max:255',
            'umur' => 'required|integer|min:1',
            'bobot' => 'required|numeric|min:1',
            'harga' => 'required|integer|min:1',
            'tipe_penjualan' => 'required|in:order,pre_order',
            'preorder_bulan' => 'required_if:tipe_penjualan,pre_order|nullable|integer|min:1|max:12',
            'preorder_tahun' => 'required_if:tipe_penjualan,pre_order|nullable|integer|min:2024|max:2035',
            'biaya_perawatan_harian' => 'nullable|integer|min:0',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'lokasi' => 'nullable|string|max:255',
            'foto' => 'nullable|array',
            'foto.*' => $this->photoValidationRules(),
            'video' => 'nullable|array',
            'video.*' => 'mimes:mp4,mov,avi,webm,m4v,3gp,mkv|max:512000',
            'uploaded_videos' => 'nullable|array',
            'uploaded_videos.*' => 'string|max:255',
        ], [
            'jenis.required' => 'Jenis sapi wajib diisi.',
            'umur.required' => 'Umur wajib diisi.',
            'umur.min' => 'Umur minimal 1 bulan.',
            'bobot.required' => 'Bobot wajib diisi.',
            'bobot.min' => 'Bobot minimal 1 kg.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.min' => 'Harga minimal Rp 1.',
            'tipe_penjualan.required' => 'Tipe penjualan wajib dipilih.',
            'tipe_penjualan.in' => 'Tipe penjualan harus Order atau Pre-Order.',
            'preorder_bulan.required_if' => 'Bulan pre-order wajib diisi jika tipe Pre-Order.',
            'preorder_tahun.required_if' => 'Tahun pre-order wajib diisi jika tipe Pre-Order.',
            'biaya_perawatan_harian.integer' => 'Biaya perawatan harian harus berupa angka.',
            'latitude.required' => 'Lokasi pada peta wajib ditentukan.',
            'latitude.numeric' => 'Format koordinat latitude tidak valid.',
            'longitude.required' => 'Lokasi pada peta wajib ditentukan.',
            'longitude.numeric' => 'Format koordinat longitude tidak valid.',
            'foto.*.file' => 'File foto tidak valid.',
            'foto.*.max' => 'Ukuran foto maksimal 20MB.',
            'video.*.mimes' => 'Format video harus mp4, mov, avi, webm, m4v, 3gp, atau mkv.',
            'video.*.max' => 'Ukuran video maksimal 500MB.',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'jenis' => $request->jenis,
            'umur' => $request->umur,
            'bobot' => $request->bobot,
            'harga' => $request->harga,
            'tipe_penjualan' => $request->tipe_penjualan,
            'preorder_bulan' => $request->tipe_penjualan === 'pre_order' ? $request->preorder_bulan : null,
            'preorder_tahun' => $request->tipe_penjualan === 'pre_order' ? $request->preorder_tahun : null,
            'biaya_perawatan_harian' => $request->tipe_penjualan === 'pre_order' ? (int) ($request->biaya_perawatan_harian ?: 25000) : 0,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'lokasi' => $request->lokasi ?: Auth::user()->alamat,
            'status_kesehatan' => 'belum_diperiksa',
            'is_active' => false, // Wajib diperiksa & dinyatakan sehat oleh Mantri Hewan dulu sebelum tampil di katalog publik
            'foto' => [],
            'video' => [],
        ];

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $storedFoto = $this->compressAndStoreImage($file, 'sapi/foto');
                if ($storedFoto !== '') {
                    $data['foto'][] = $storedFoto;
                }
            }
        }

        if ($request->hasFile('video')) {
            foreach ($request->file('video') as $file) {
                $stored = $file->store('sapi/video', 'public');
                $data['video'][] = $this->compressVideoIfPossible($stored);
            }
        }

        if ($request->filled('uploaded_videos')) {
            foreach ($request->input('uploaded_videos', []) as $vPath) {
                if ($this->isValidUploadedVideoPath($vPath)) {
                    $data['video'][] = $vPath;
                }
            }
        }

        Sapi::create($data);

        return redirect()->route('peternak.penjualan')->with('success', 'Data sapi berhasil ditambahkan dan dikirim ke Mantri Hewan untuk pemeriksaan kesehatan. Sapi akan tampil di katalog publik setelah dinyatakan Sehat.');
    }

    public function showSapi($id)
    {
        $sapi = Sapi::where('user_id', Auth::id())->findOrFail($id);
        return view('peternak.sapi_show', compact('sapi'));
    }

    public function editSapi($id)
    {
        $sapi = Sapi::where('user_id', Auth::id())->findOrFail($id);
        return view('peternak.sapi_edit', compact('sapi'));
    }

    public function updateSapi(Request $request, $id)
    {
        $sapi = Sapi::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'jenis' => 'required|string|max:255',
            'umur' => 'required|integer|min:1',
            'bobot' => 'required|numeric|min:1',
            'harga' => 'required|integer|min:1',
            'tipe_penjualan' => 'required|in:order,pre_order',
            'preorder_bulan' => 'required_if:tipe_penjualan,pre_order|nullable|integer|min:1|max:12',
            'preorder_tahun' => 'required_if:tipe_penjualan,pre_order|nullable|integer|min:2024|max:2035',
            'biaya_perawatan_harian' => 'nullable|integer|min:0',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'lokasi' => 'nullable|string|max:255',
            'foto' => 'nullable|array',
            'foto.*' => $this->photoValidationRules(),
            'video' => 'nullable|array',
            'video.*' => 'mimes:mp4,mov,avi,webm,m4v,3gp,mkv|max:512000',
            'uploaded_videos' => 'nullable|array',
            'uploaded_videos.*' => 'string|max:255',
        ], [
            'jenis.required' => 'Jenis sapi wajib diisi.',
            'umur.required' => 'Umur wajib diisi.',
            'umur.min' => 'Umur minimal 1 bulan.',
            'bobot.required' => 'Bobot wajib diisi.',
            'bobot.min' => 'Bobot minimal 1 kg.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.min' => 'Harga minimal Rp 1.',
            'tipe_penjualan.required' => 'Tipe penjualan wajib dipilih.',
            'tipe_penjualan.in' => 'Tipe penjualan harus Order atau Pre-Order.',
            'preorder_bulan.required_if' => 'Bulan pre-order wajib diisi jika tipe Pre-Order.',
            'preorder_tahun.required_if' => 'Tahun pre-order wajib diisi jika tipe Pre-Order.',
            'biaya_perawatan_harian.integer' => 'Biaya perawatan harian harus berupa angka.',
            'latitude.required' => 'Lokasi pada peta wajib ditentukan.',
            'latitude.numeric' => 'Format koordinat latitude tidak valid.',
            'longitude.required' => 'Lokasi pada peta wajib ditentukan.',
            'longitude.numeric' => 'Format koordinat longitude tidak valid.',
            'foto.*.file' => 'File foto tidak valid.',
            'foto.*.max' => 'Ukuran foto maksimal 20MB.',
            'video.*.mimes' => 'Format video harus mp4, mov, avi, webm, m4v, 3gp, atau mkv.',
            'video.*.max' => 'Ukuran video maksimal 500MB.',
        ]);

        $sapi->jenis = $request->jenis;
        $sapi->umur = $request->umur;
        $sapi->bobot = $request->bobot;
        $sapi->harga = $request->harga;
        $sapi->tipe_penjualan = $request->tipe_penjualan;
        $sapi->preorder_bulan = $request->tipe_penjualan === 'pre_order' ? $request->preorder_bulan : null;
        $sapi->preorder_tahun = $request->tipe_penjualan === 'pre_order' ? $request->preorder_tahun : null;
        $sapi->biaya_perawatan_harian = $request->tipe_penjualan === 'pre_order' ? (int) ($request->biaya_perawatan_harian ?: 25000) : 0;
        $sapi->latitude = $request->latitude;
        $sapi->longitude = $request->longitude;
        $sapi->lokasi = $request->lokasi ?: Auth::user()->alamat;

        // Handle deleted photos
        $existingFotos = is_array($sapi->foto) ? $sapi->foto : ($sapi->foto ? [$sapi->foto] : []);
        if ($request->has('deleted_fotos')) {
            foreach ($request->deleted_fotos as $delFoto) {
                Storage::disk('public')->delete($delFoto);
                $existingFotos = array_values(array_filter($existingFotos, fn($f) => $f !== $delFoto));
            }
        }

        // Handle deleted videos
        $existingVideos = is_array($sapi->video) ? $sapi->video : ($sapi->video ? [$sapi->video] : []);
        if ($request->has('deleted_videos')) {
            foreach ($request->deleted_videos as $delVideo) {
                Storage::disk('public')->delete($delVideo);
                $existingVideos = array_values(array_filter($existingVideos, fn($v) => $v !== $delVideo));
            }
        }

        // Add new photos
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $storedFoto = $this->compressAndStoreImage($file, 'sapi/foto');
                if ($storedFoto !== '') {
                    $existingFotos[] = $storedFoto;
                }
            }
        }

        // Add new videos
        if ($request->hasFile('video')) {
            foreach ($request->file('video') as $file) {
                $stored = $file->store('sapi/video', 'public');
                $existingVideos[] = $this->compressVideoIfPossible($stored);
            }
        }

        if ($request->filled('uploaded_videos')) {
            foreach ($request->input('uploaded_videos', []) as $vPath) {
                if ($this->isValidUploadedVideoPath($vPath) && !in_array($vPath, $existingVideos, true)) {
                    $existingVideos[] = $vPath;
                }
            }
        }

        $sapi->foto = $existingFotos;
        $sapi->video = $existingVideos;

        $sapi->save();

        return redirect()->route('peternak.sapi.show', $sapi->id)->with('success', 'Data sapi berhasil diperbarui.');
    }

    public function deleteSapi($id)
    {
        $sapi = Sapi::where('user_id', Auth::id())->findOrFail($id);
        $jenis = $sapi->jenis;

        // Pindahkan ke Sampah (Soft Delete)
        $sapi->delete();

        return redirect()->route('peternak.penjualan')->with('success', "Data sapi {$jenis} berhasil dipindahkan ke Sampah.");
    }

    /**
     * Halaman Sampah untuk Peternak
     */
    public function sampah()
    {
        $sapis = Sapi::onlyTrashed()
            ->where('user_id', Auth::id())
            ->orderBy('deleted_at', 'desc')
            ->get();

        return view('peternak.sampah', compact('sapis'));
    }

    /**
     * Pulihkan data sapi dari Sampah
     */
    public function restoreSapi($id)
    {
        $sapi = Sapi::onlyTrashed()->where('user_id', Auth::id())->findOrFail($id);
        $jenis = $sapi->jenis;
        $sapi->restore();

        return back()->with('success', "Data sapi {$jenis} berhasil dipulihkan dari Sampah.");
    }

    /**
     * Hapus permanen data sapi beserta berkas foto/video dari storage
     */
    public function forceDeleteSapi($id)
    {
        $sapi = Sapi::onlyTrashed()->where('user_id', Auth::id())->findOrFail($id);
        $jenis = $sapi->jenis;

        // Hapus file foto
        if ($sapi->foto) {
            $fotos = is_array($sapi->foto) ? $sapi->foto : [$sapi->foto];
            foreach ($fotos as $f) {
                Storage::disk('public')->delete($f);
            }
        }
        // Hapus file video
        if ($sapi->video) {
            $videos = is_array($sapi->video) ? $sapi->video : [$sapi->video];
            foreach ($videos as $v) {
                Storage::disk('public')->delete($v);
            }
        }
        // Hapus dokumen jika ada
        if ($sapi->dokumen_pemeriksaan) {
            Storage::disk('public')->delete($sapi->dokumen_pemeriksaan);
        }

        $sapi->forceDelete();

        return back()->with('success', "Data sapi {$jenis} telah dihapus permanen.");
    }

    // ─── Laporan ─────────────────────────────────────

    public function laporan()
    {
        return redirect()->route('peternak.dashboard');
    }

    // ─── Akun ────────────────────────────────────────

    public function akun()
    {
        return view('peternak.akun');
    }

    public function updateAkun(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();
        $user->name = $request->name;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Aturan validasi foto: mendukung JPG, JPEG, PNG, WebP, serta HEIC/HEIF (kamera iPhone/HP modern)
     */
    private function photoValidationRules(): array
    {
        return [
            'file',
            'max:20480',
            function ($attribute, $value, $fail) {
                $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'heic', 'heif'];
                $allowedMimes = [
                    'image/jpeg',
                    'image/jpg',
                    'image/png',
                    'image/webp',
                    'image/heic',
                    'image/heif',
                    'image/heic-sequence',
                    'image/heif-sequence',
                ];

                $ext = strtolower($value->getClientOriginalExtension());
                $mime = strtolower((string) $value->getMimeType());

                $isAllowedExt = in_array($ext, $allowedExt, true);
                $isAllowedMime = in_array($mime, $allowedMimes, true)
                    || (in_array($ext, ['heic', 'heif'], true) && in_array($mime, ['application/octet-stream', ''], true));

                if (!$isAllowedExt || !$isAllowedMime) {
                    $fail('Format foto harus JPG, JPEG, PNG, WebP, atau HEIC/HEIF.');
                }
            },
        ];
    }

    /**
     * Konversi berkas HEIC/HEIF ke JPEG sementara di server (macOS sips / ImageMagick / heif-convert)
     */
    private function convertHeicToTempJpeg(string $sourcePath): ?string
    {
        $tmpJpeg = sys_get_temp_dir() . '/heic_' . uniqid() . '.jpg';

        if (@is_executable('/usr/bin/sips')) {
            $cmd = sprintf('/usr/bin/sips -s format jpeg -s formatOptions 85 %s --out %s 2>&1', escapeshellarg($sourcePath), escapeshellarg($tmpJpeg));
            @exec($cmd, $out, $code);
            if ($code === 0 && file_exists($tmpJpeg) && filesize($tmpJpeg) > 0) {
                return $tmpJpeg;
            }
        }

        foreach (['/opt/homebrew/bin/magick', '/usr/local/bin/magick', '/usr/bin/magick', '/usr/bin/convert'] as $bin) {
            if (@is_executable($bin)) {
                $cmd = sprintf('%s %s -quality 85 %s 2>&1', escapeshellarg($bin), escapeshellarg($sourcePath), escapeshellarg($tmpJpeg));
                @exec($cmd, $out, $code);
                if ($code === 0 && file_exists($tmpJpeg) && filesize($tmpJpeg) > 0) {
                    return $tmpJpeg;
                }
            }
        }

        foreach (['/opt/homebrew/bin/heif-convert', '/usr/local/bin/heif-convert', '/usr/bin/heif-convert'] as $bin) {
            if (@is_executable($bin)) {
                $cmd = sprintf('%s -q 85 %s %s 2>&1', escapeshellarg($bin), escapeshellarg($sourcePath), escapeshellarg($tmpJpeg));
                @exec($cmd, $out, $code);
                if ($code === 0 && file_exists($tmpJpeg) && filesize($tmpJpeg) > 0) {
                    return $tmpJpeg;
                }
            }
        }

        @unlink($tmpJpeg);
        return null;
    }

    /**
     * Compress image (JPG, PNG, WebP, HEIC/HEIF) using PHP GD and save it to storage
     */
    private function compressAndStoreImage($file, $path): string
    {
        if (!$file || !$file->isValid()) {
            return '';
        }

        // Tingkatkan sementara batas memori untuk memproses foto resolusi tinggi
        @ini_set('memory_limit', '256M');

        $tempPath = $file->getRealPath();
        $origExt = strtolower($file->getClientOriginalExtension());
        $origMime = strtolower((string) $file->getMimeType());
        $convertedTempFile = null;

        // Jika berkas masih berbentuk HEIC/HEIF, konversi ke JPEG agar dapat tampil di semua browser
        if (in_array($origExt, ['heic', 'heif'], true) || str_contains($origMime, 'heic') || str_contains($origMime, 'heif')) {
            $convertedTempFile = $this->convertHeicToTempJpeg($tempPath);
            if ($convertedTempFile) {
                $tempPath = $convertedTempFile;
            }
        }

        if (!$tempPath || !extension_loaded('gd')) {
            $stored = $file->store($path, 'public');
            if ($convertedTempFile) @unlink($convertedTempFile);
            return $stored;
        }

        // Get image info
        $info = @getimagesize($tempPath);
        if (!$info) {
            if ($convertedTempFile) @unlink($convertedTempFile);
            return $file->store($path, 'public');
        }

        $mime = $info['mime'] ?? '';

        // Create image resource based on mime type safely
        $image = null;
        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                if (function_exists('imagecreatefromjpeg')) {
                    $image = @imagecreatefromjpeg($tempPath);
                }
                break;
            case 'image/png':
                if (function_exists('imagecreatefrompng')) {
                    $image = @imagecreatefrompng($tempPath);
                    if ($image) {
                        imagealphablending($image, false);
                        imagesavealpha($image, true);
                    }
                }
                break;
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) {
                    $image = @imagecreatefromwebp($tempPath);
                }
                break;
            default:
                if ($convertedTempFile) @unlink($convertedTempFile);
                return $file->store($path, 'public');
        }

        if (!$image) {
            if ($convertedTempFile) @unlink($convertedTempFile);
            return $file->store($path, 'public');
        }
        
        $width = imagesx($image);
        $height = imagesy($image);
        
        // Resize image if it exceeds 1200px width/height
        $maxDim = 1200;
        if ($width > $maxDim || $height > $maxDim) {
            $ratio = $width / $height;
            if ($ratio > 1) {
                $newWidth = $maxDim;
                $newHeight = $maxDim / $ratio;
            } else {
                $newHeight = $maxDim;
                $newWidth = $maxDim * $ratio;
            }
            
            $newWidth = (int)round($newWidth);
            $newHeight = (int)round($newHeight);

            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
            
            if ($mime === 'image/png' || $mime === 'image/webp') {
                imagealphablending($resizedImage, false);
                imagesavealpha($resizedImage, true);
                $transparent = imagecolorallocatealpha($resizedImage, 255, 255, 255, 127);
                imagefilledrectangle($resizedImage, 0, 0, $newWidth, $newHeight, $transparent);
            }
            
            imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resizedImage;
        }

        $targetDir = storage_path('app/public/' . $path);
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Pertahankan format PNG jika berkas asli PNG, WebP jika WebP, lainnya JPEG
        if ($mime === 'image/png') {
            $filename = uniqid() . '.png';
            $targetPath = $targetDir . '/' . $filename;
            imagesavealpha($image, true);
            imagepng($image, $targetPath, 7);
        } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
            $filename = uniqid() . '.webp';
            $targetPath = $targetDir . '/' . $filename;
            imagewebp($image, $targetPath, 75);
        } else {
            $filename = uniqid() . '.jpg';
            $targetPath = $targetDir . '/' . $filename;
            imagejpeg($image, $targetPath, 75);
        }

        imagedestroy($image);
        if ($convertedTempFile) {
            @unlink($convertedTempFile);
        }
        
        return $path . '/' . $filename;
    }

    /**
     * Unggah video secara bertahap (chunk 1MB) agar video besar dari HP (hingga 500MB)
     * tetap bisa diunggah mulus tanpa terkendala batas upload_max_filesize PHP.
     */
    public function uploadVideoChunk(Request $request)
    {
        $request->validate([
            'upload_id' => 'required|string|max:80',
            'chunk_index' => 'required|integer|min:0',
            'total_chunks' => 'required|integer|min:1|max:550',
            'filename' => 'required|string|max:255',
            'chunk' => 'required|file|max:2048',
        ]);

        $allowedExt = ['mp4', 'mov', 'avi', 'webm', 'm4v', '3gp', 'mkv'];
        $ext = strtolower(pathinfo($request->input('filename'), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format video tidak didukung. Gunakan MP4, MOV, AVI, WebM, M4V, 3GP, atau MKV.',
            ], 422);
        }

        $uploadId = preg_replace('/[^a-zA-Z0-9_-]/', '', $request->input('upload_id'));
        $chunkIndex = (int) $request->input('chunk_index');
        $totalChunks = (int) $request->input('total_chunks');

        $chunkDir = storage_path('app/private/video_chunks');
        if (!is_dir($chunkDir)) {
            mkdir($chunkDir, 0755, true);
        }

        $partFile = $chunkDir . '/' . Auth::id() . '_' . $uploadId . '.part';

        // Reset file part jika ini potongan pertama
        if ($chunkIndex === 0 && file_exists($partFile)) {
            @unlink($partFile);
        }

        $chunkFile = $request->file('chunk');
        $in = fopen($chunkFile->getRealPath(), 'rb');
        $out = fopen($partFile, $chunkIndex === 0 ? 'wb' : 'ab');

        if (!$in || !$out) {
            if ($in) fclose($in);
            if ($out) fclose($out);
            return response()->json(['status' => 'error', 'message' => 'Gagal menyimpan potongan video di server.'], 500);
        }

        stream_copy_to_stream($in, $out);
        fclose($in);
        fclose($out);

        // Batas keamanan maksimal 500MB per video
        $maxBytes = 500 * 1024 * 1024;
        if (filesize($partFile) > $maxBytes) {
            @unlink($partFile);
            return response()->json([
                'status' => 'error',
                'message' => 'Ukuran video melebihi batas maksimal 500 MB.',
            ], 422);
        }

        // Jika belum potongan terakhir, kembalikan progres
        if ($chunkIndex < $totalChunks - 1) {
            return response()->json([
                'status' => 'uploading',
                'chunk_index' => $chunkIndex,
                'total_chunks' => $totalChunks,
            ]);
        }

        // Potongan terakhir: pindahkan ke public/sapi/video
        $targetDir = storage_path('app/public/sapi/video');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $originalSize = filesize($partFile);
        $finalName = 'vid_' . Auth::id() . '_' . uniqid() . '.' . $ext;
        $relativePath = 'sapi/video/' . $finalName;
        $finalAbsPath = $targetDir . '/' . $finalName;

        if (!@rename($partFile, $finalAbsPath)) {
            copy($partFile, $finalAbsPath);
            @unlink($partFile);
        }

        // Otomatis kompres video jika ffmpeg tersedia di server
        $compressedPath = $this->compressVideoIfPossible($relativePath);
        $isCompressed = ($compressedPath !== $relativePath);
        $finalSize = Storage::disk('public')->exists($compressedPath)
            ? Storage::disk('public')->size($compressedPath)
            : $originalSize;

        return response()->json([
            'status' => 'completed',
            'path' => $compressedPath,
            'compressed' => $isCompressed,
            'original_size_mb' => round($originalSize / (1024 * 1024), 2),
            'final_size_mb' => round($finalSize / (1024 * 1024), 2),
        ]);
    }

    /**
     * Hapus video sementara yang baru diunggah jika peternak membatalkannya sebelum simpan form
     */
    public function deleteTempVideo(Request $request)
    {
        $path = (string) $request->input('path', '');
        $prefix = 'sapi/video/vid_' . Auth::id() . '_';

        if (str_starts_with($path, $prefix) && !str_contains($path, '..') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        return response()->json(['status' => 'deleted']);
    }

    /**
     * Validasi path video hasil chunk upload agar aman dari path traversal
     */
    private function isValidUploadedVideoPath($path): bool
    {
        return is_string($path)
            && str_starts_with($path, 'sapi/video/')
            && !str_contains($path, '..')
            && Storage::disk('public')->exists($path);
    }

    /**
     * Kompres video otomatis menggunakan ffmpeg ke MP4 720p H.264 ringan jika ffmpeg tersedia.
     * Jika ffmpeg belum terpasang di server, video asli tetap tersimpan utuh tanpa error.
     */
    private function compressVideoIfPossible(string $relativePath): string
    {
        $ffmpeg = $this->findFfmpegBinary();
        if (!$ffmpeg) {
            return $relativePath;
        }

        $inputPath = storage_path('app/public/' . $relativePath);
        if (!file_exists($inputPath)) {
            return $relativePath;
        }

        // Jika sudah MP4 dan ukurannya sudah ringan (<= 8MB), tidak perlu di-reencode
        if (strtolower(pathinfo($inputPath, PATHINFO_EXTENSION)) === 'mp4' && filesize($inputPath) <= 8 * 1024 * 1024) {
            return $relativePath;
        }

        @set_time_limit(300);

        $compressedName = pathinfo($relativePath, PATHINFO_FILENAME) . '_compressed.mp4';
        $compressedRel = 'sapi/video/' . $compressedName;
        $outputPath = storage_path('app/public/' . $compressedRel);

        $cmd = sprintf(
            '%s -y -i %s -vf "scale=\'min(1280,iw)\':-2" -c:v libx264 -crf 28 -preset fast -c:a aac -b:a 96k -movflags +faststart %s 2>&1',
            escapeshellarg($ffmpeg),
            escapeshellarg($inputPath),
            escapeshellarg($outputPath)
        );

        $output = [];
        $returnCode = 1;
        @exec($cmd, $output, $returnCode);

        if ($returnCode === 0 && file_exists($outputPath) && filesize($outputPath) > 0) {
            // Gunakan hasil kompresi jika lebih kecil atau jika format asli bukan mp4
            if (filesize($outputPath) < filesize($inputPath) || strtolower(pathinfo($inputPath, PATHINFO_EXTENSION)) !== 'mp4') {
                @unlink($inputPath);
                return $compressedRel;
            }
            @unlink($outputPath);
        } else {
            @unlink($outputPath);
        }

        return $relativePath;
    }

    private function findFfmpegBinary(): ?string
    {
        $candidates = ['/opt/homebrew/bin/ffmpeg', '/usr/local/bin/ffmpeg', '/usr/bin/ffmpeg'];
        foreach ($candidates as $bin) {
            if (@is_executable($bin)) {
                return $bin;
            }
        }
        $which = trim((string) @shell_exec('which ffmpeg 2>/dev/null'));
        return ($which && @is_executable($which)) ? $which : null;
    }

    // ─── Kelola Pesanan Masuk Peternak ──────────────

    public function pesanan(Request $request)
    {
        Transaksi::autoCompleteExpiredOrders();

        $peternakId = Auth::id();

        // Ambil semua sapi milik peternak
        $sapiIds = Sapi::withTrashed()->where('user_id', $peternakId)->pluck('id');

        $counts = [
            'semua' => Transaksi::whereIn('sapi_id', $sapiIds)->count(),
            'menunggu_verifikasi' => Transaksi::whereIn('sapi_id', $sapiIds)->where('status', 'menunggu_verifikasi')->count(),
            'menunggu_pembayaran' => Transaksi::whereIn('sapi_id', $sapiIds)->where('status', 'menunggu_pembayaran')->count(),
            'diproses' => Transaksi::whereIn('sapi_id', $sapiIds)->where('status', 'diproses')->count(),
            'dikirim' => Transaksi::whereIn('sapi_id', $sapiIds)->where('status', 'dikirim')->count(),
            'selesai' => Transaksi::whereIn('sapi_id', $sapiIds)->where('status', 'selesai')->count(),
        ];

        $tab = $request->query('tab', 'semua');
        $query = Transaksi::with(['sapi', 'pembeli'])
            ->whereIn('sapi_id', $sapiIds)
            ->orderBy('created_at', 'desc');

        if ($tab === 'menunggu_verifikasi') {
            $query->where('status', 'menunggu_verifikasi');
        } elseif ($tab === 'menunggu_pembayaran') {
            $query->where('status', 'menunggu_pembayaran');
        } elseif ($tab === 'diproses') {
            $query->where('status', 'diproses');
        } elseif ($tab === 'dikirim') {
            $query->where('status', 'dikirim');
        } elseif ($tab === 'selesai') {
            $query->where('status', 'selesai');
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('peternak.pesanan', compact('orders', 'tab', 'counts'));
    }

    public function updateStatusPesanan(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diproses,dikirim,selesai,dibatalkan',
            'catatan_status' => 'nullable|string|max:500',
        ]);

        $peternakId = Auth::id();
        $sapiIds = Sapi::withTrashed()->where('user_id', $peternakId)->pluck('id');

        $transaksi = Transaksi::whereIn('sapi_id', $sapiIds)->findOrFail($id);

        $statusLama = $transaksi->status;
        $statusBaru = $request->status;

        // Wajib ada Surat Keterangan Pembelian dari Aparat Kampung sebelum sapi dikonfirmasi siap diambil / dikirim / selesai
        if (in_array($statusBaru, ['dikirim', 'selesai'], true) && !$transaksi->has_surat) {
            return back()->with('error', 'Surat Keterangan Pembelian dari Aparat Kampung belum diterbitkan. Peternak belum dapat mengonfirmasi sapi siap diambil atau dikirim.');
        }

        $catatan = $request->catatan_status;
        if (empty($catatan)) {
            $catatan = match ($statusBaru) {
                'diproses' => 'Pembayaran telah dikonfirmasi oleh peternak. Hewan sapi sedang disiapkan.',
                'dikirim' => $transaksi->is_pengantaran 
                    ? 'Sapi telah diberangkatkan dan sedang dalam perjalanan pengantaran.' 
                    : 'Sapi telah siap di kandang dan dapat diambil oleh pembeli.',
                'selesai' => 'Pesanan telah selesai dan diserahkan.',
                'dibatalkan' => 'Pesanan dibatalkan oleh peternak.',
                default => null,
            };
        }

        $transaksi->update([
            'status' => $statusBaru,
            'status_updated_at' => now(),
            'catatan_status' => $catatan,
        ]);

        // Sinkronisasi ketersediaan sapi di katalog & beranda
        if ($statusBaru === 'dibatalkan') {
            $transaksi->sapi?->update(['status_penjualan' => 'tersedia']);
        } elseif (in_array($statusBaru, ['diproses', 'dikirim', 'selesai'])) {
            $transaksi->sapi?->update(['status_penjualan' => 'terjual']);
        }

        return back()->with('success', "Status pesanan {$transaksi->kode_transaksi} berhasil diperbarui menjadi: " . $transaksi->status_meta['label']);
    }

    /**
     * Peternak mengonfirmasi pelunasan sisa pembayaran Pre-Order (Tahap 2)
     */
    public function konfirmasiPelunasan(Request $request, $id)
    {
        $peternakId = Auth::id();
        $sapiIds = Sapi::withTrashed()->where('user_id', $peternakId)->pluck('id');

        $transaksi = Transaksi::whereIn('sapi_id', $sapiIds)->findOrFail($id);

        if (!$transaksi->is_preorder) {
            return back()->with('error', 'Transaksi ini bukan pesanan Pre-Order.');
        }

        $sisa = $transaksi->sisa_pembayaran;

        // Otomatis perbarui status transaksi saat pelunasan dikonfirmasi tanpa perlu update manual
        $nextStatus = $transaksi->status;
        if (in_array($transaksi->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
            $nextStatus = $transaksi->has_surat ? 'dikirim' : 'diproses';
        } elseif ($transaksi->status === 'diproses' && $transaksi->has_surat) {
            $nextStatus = 'dikirim';
        }

        $transaksi->update([
            'fase_pembayaran' => 'lunas',
            'jumlah_pelunasan' => $sisa,
            'dibayarkan' => $transaksi->total_harga,
            'sisa_pembayaran' => 0,
            'status' => $nextStatus,
            'catatan_status' => $nextStatus === 'dikirim'
                ? 'Pelunasan telah dikonfirmasi LUNAS dan surat jalan telah terbit. Sapi siap dikirim / diambil.'
                : 'Pelunasan sisa pembayaran telah diverifikasi & diterima oleh peternak. Transaksi resmi lunas dan sedang diproses.',
            'status_updated_at' => now(),
        ]);

        $transaksi->sapi?->update(['status_penjualan' => 'terjual']);

        return back()->with('success', "Pelunasan untuk pesanan {$transaksi->kode_transaksi} berhasil dikonfirmasi LUNAS dan status otomatis diperbarui menjadi: " . $transaksi->fresh()->status_meta['label'] . '!');
    }

    /**
     * Tampilkan halaman kelola ulasan pembeli untuk peternak
     */
    public function ulasan(Request $request)
    {
        $peternakId = Auth::id();

        // Ambil ulasan yang diterima peternak
        $query = Ulasan::with(['pembeli', 'transaksi', 'sapi'])
            ->where('peternak_id', $peternakId)
            ->latest();

        // Filter berdasarkan rating jika ada
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $ulasans = $query->paginate(10)->withQueryString();

        // Statistik rating
        $totalUlasan = Ulasan::where('peternak_id', $peternakId)->count();
        $avgRating = $totalUlasan > 0 ? round(Ulasan::where('peternak_id', $peternakId)->avg('rating'), 1) : 0;
        $ratingCounts = [
            5 => Ulasan::where('peternak_id', $peternakId)->where('rating', 5)->count(),
            4 => Ulasan::where('peternak_id', $peternakId)->where('rating', 4)->count(),
            3 => Ulasan::where('peternak_id', $peternakId)->where('rating', 3)->count(),
            2 => Ulasan::where('peternak_id', $peternakId)->where('rating', 2)->count(),
            1 => Ulasan::where('peternak_id', $peternakId)->where('rating', 1)->count(),
        ];

        return view('peternak.ulasan', compact('ulasans', 'totalUlasan', 'avgRating', 'ratingCounts'));
    }

    /**
     * Peternak membalas ulasan pembeli
     */
    public function balasUlasan(Request $request, $id)
    {
        $request->validate([
            'balasan_peternak' => 'required|string|min:3|max:1000',
        ], [
            'balasan_peternak.required' => 'Tanggapan/balasan ulasan wajib diisi.',
            'balasan_peternak.min' => 'Tanggapan minimal terdiri dari 3 karakter.',
        ]);

        $ulasan = Ulasan::where('peternak_id', Auth::id())->findOrFail($id);

        $ulasan->update([
            'balasan_peternak' => $request->balasan_peternak,
            'balasan_at' => now(),
        ]);

        return back()->with('success', 'Balasan ulasan Anda berhasil dikirimkan!');
    }
}

