<?php

namespace App\Http\Controllers;

use App\Models\Sapi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MantriHewanController extends Controller
{
    /**
     * Dashboard Mantri Hewan — statistik real dari database
     */
    public function dashboard()
    {
        $menungguPemeriksaan = Sapi::where('status_kesehatan', 'belum_diperiksa')->count();

        $verifikasiSehatBulanIni = Sapi::where('status_kesehatan', 'sehat')
            ->whereMonth('verified_at', now()->month)
            ->whereYear('verified_at', now()->year)
            ->count();

        $tidakSehatBulanIni = Sapi::where('status_kesehatan', 'tidak_sehat')
            ->whereMonth('verified_at', now()->month)
            ->whereYear('verified_at', now()->year)
            ->count();

        $totalDiperiksa = Sapi::whereIn('status_kesehatan', ['sehat', 'tidak_sehat'])->count();

        // Ambil daftar sapi yang menunggu pemeriksaan (langsung ditampilkan di dashboard)
        $sapis = Sapi::where('status_kesehatan', 'belum_diperiksa')
            ->with('peternak')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('dashboard.mantri_hewan', compact(
            'menungguPemeriksaan',
            'verifikasiSehatBulanIni',
            'tidakSehatBulanIni',
            'totalDiperiksa',
            'sapis'
        ));
    }

    /**
     * Redirect pemeriksaan langsung ke dashboard mantri hewan
     */
    public function pemeriksaan()
    {
        return redirect()->route('mantri_hewan.dashboard');
    }

    /**
     * Detail sapi + form verifikasi
     */
    public function showPemeriksaan($id)
    {
        $sapi = Sapi::with('peternak')->findOrFail($id);

        return view('mantri_hewan.pemeriksaan_show', compact('sapi'));
    }

    /**
     * Proses verifikasi sapi (sehat / tidak_sehat)
     */
    public function verifikasi(Request $request, $id)
    {
        $sapi = Sapi::findOrFail($id);

        $request->validate([
            'status_kesehatan' => 'required|in:sehat,tidak_sehat',
            'catatan_kesehatan' => 'required|string|max:2000',
            'dokumen_pemeriksaan' => [
                'nullable',
                'file',
                'max:10240',
                function ($attribute, $value, $fail) {
                    $allowedExt = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp', 'heic', 'heif'];
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, $allowedExt, true)) {
                        $fail('Dokumen pemeriksaan harus berformat PDF, DOC/DOCX, atau Gambar (JPG, PNG, WebP, HEIC/HEIF).');
                    }
                },
            ],
        ], [
            'status_kesehatan.required' => 'Pilih status kesehatan.',
            'status_kesehatan.in' => 'Status kesehatan tidak valid.',
            'catatan_kesehatan.required' => 'Catatan kesehatan wajib diisi.',
            'catatan_kesehatan.max' => 'Catatan kesehatan maksimal 2000 karakter.',
            'dokumen_pemeriksaan.file' => 'Berkas dokumen pemeriksaan tidak valid.',
            'dokumen_pemeriksaan.max' => 'Ukuran file dokumen maksimal 10MB.',
        ]);

        if ($request->hasFile('dokumen_pemeriksaan')) {
            $docFile = $request->file('dokumen_pemeriksaan');
            $docExt = strtolower($docFile->getClientOriginalExtension());

            if (in_array($docExt, ['heic', 'heif'], true) && @is_executable('/usr/bin/sips')) {
                $targetDir = storage_path('app/public/sapi/dokumen');
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $jpgName = 'dok_' . uniqid() . '.jpg';
                $targetPath = $targetDir . '/' . $jpgName;
                $cmd = sprintf('/usr/bin/sips -s format jpeg -s formatOptions 85 %s --out %s 2>&1', escapeshellarg($docFile->getRealPath()), escapeshellarg($targetPath));
                @exec($cmd, $out, $code);
                if ($code === 0 && file_exists($targetPath) && filesize($targetPath) > 0) {
                    $sapi->dokumen_pemeriksaan = 'sapi/dokumen/' . $jpgName;
                } else {
                    $sapi->dokumen_pemeriksaan = $docFile->store('sapi/dokumen', 'public');
                }
            } else {
                $fileName = 'dok_' . uniqid() . '.' . $docExt;
                $sapi->dokumen_pemeriksaan = $docFile->storeAs('sapi/dokumen', $fileName, 'public');
            }
        }

        $sapi->status_kesehatan = $request->status_kesehatan;
        $sapi->catatan_kesehatan = $request->catatan_kesehatan;
        $sapi->verified_by = Auth::id();
        $sapi->verified_at = now();
        // Hanya sapi yang dinyatakan SEHAT oleh Mantri Hewan yang boleh tampil di katalog publik
        $sapi->is_active = ($request->status_kesehatan === 'sehat');
        $sapi->save();

        if ($request->status_kesehatan === 'sehat') {
            return redirect()->route('mantri_hewan.dashboard')
                ->with('success', "Sapi {$sapi->jenis} berhasil diverifikasi sebagai \"Sehat\" dan kini resmi tampil di katalog publik.");
        }

        return redirect()->route('mantri_hewan.dashboard')
            ->with('success', "Sapi {$sapi->jenis} berhasil diverifikasi sebagai \"Tidak Sehat\" dan tidak ditampilkan di katalog publik.");
    }

    /**
     * Riwayat sapi yang sudah diverifikasi
     */
    public function riwayat(Request $request)
    {
        $query = Sapi::whereIn('status_kesehatan', ['sehat', 'tidak_sehat'])
            ->with(['peternak', 'verifier'])
            ->orderBy('verified_at', 'desc');

        // Filter berdasarkan status
        if ($request->filled('status') && in_array($request->status, ['sehat', 'tidak_sehat'])) {
            $query->where('status_kesehatan', $request->status);
        }

        $sapis = $query->get();
        $filterStatus = $request->status;

        return view('mantri_hewan.riwayat', compact('sapis', 'filterStatus'));
    }
}
