<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Pengguna;
use App\Models\Penugasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Admin (verifikator): melihat semua laporan, mencari, memfilter,
 * mengubah status, dan menugaskan teknisi.
 */
class LaporanController extends Controller
{
    // Daftar semua laporan + pencarian + filter
    public function index(Request $request)
    {
        $query = Laporan::with(['pelapor', 'fasilitas.kategori']);

        // Pencarian: deskripsi/nama fasilitas, atau kode laporan (contoh: LP-0003 atau 3)
        $cari = trim((string) $request->input('cari'));
        if ($cari !== '') {
            $angka = preg_replace('/\D/', '', $cari);

            $query->where(function ($q) use ($cari, $angka) {
                $q->where('deskripsi_kerusakan', 'like', '%'.$cari.'%')
                    ->orWhereHas('fasilitas', function ($f) use ($cari) {
                        $f->where('nama_fasilitas', 'like', '%'.$cari.'%');
                    });

                if ($angka !== '') {
                    $q->orWhere('id_laporan', (int) $angka);
                }
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->whereHas('fasilitas', function ($f) use ($request) {
                $f->where('id_kategori', $request->input('kategori'));
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status_laporan', $request->input('status'));
        }

        return view('admin.laporan.index', [
            'daftar' => $query->orderByDesc('id_laporan')->paginate(10)->withQueryString(),
            'daftarKategori' => Kategori::orderBy('nama_kategori')->get(),
            'daftarStatus' => Laporan::STATUS,
        ]);
    }

    // Detail laporan
    public function show(Laporan $laporan)
    {
        $laporan->load([
            'pelapor', 'fasilitas.kategori', 'fasilitas.lokasi', 'lampiran',
            'riwayat.pengguna', 'penugasan.teknisi', 'verifikator',
        ]);

        return view('admin.laporan.show', [
            'laporan' => $laporan,
            'daftarStatus' => Laporan::STATUS,
            'daftarTeknisi' => Pengguna::where('peran', 'teknisi')->orderBy('nama')->get(),
        ]);
    }

    // Mengubah status laporan + catatan petugas (verifikasi)
    public function ubahStatus(Request $request, Laporan $laporan)
    {
        $data = $request->validate([
            'status_laporan' => ['required', Rule::in(Laporan::STATUS)],
            'catatan_verifikasi' => ['nullable', 'string', 'max:1000'],
        ]);

        $sebelum = $laporan->status_laporan;

        $laporan->update([
            'status_laporan' => $data['status_laporan'],
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
            'id_verifikator' => Auth::id(),
        ]);

        $laporan->catatRiwayat($sebelum, $data['status_laporan'], Auth::id(), $data['catatan_verifikasi'] ?? null);

        return redirect()->route('admin.laporan.show', $laporan)
            ->with('sukses', 'Status laporan berhasil diubah.');
    }

    // Menugaskan teknisi untuk memperbaiki fasilitas
    public function tugaskan(Request $request, Laporan $laporan)
    {
        if (! in_array($laporan->status_laporan, ['Diverifikasi', 'Diproses'], true)) {
            return back()->with('gagal', 'Teknisi hanya dapat ditugaskan untuk laporan berstatus Diverifikasi atau Diproses.');
        }

        $data = $request->validate([
            'id_teknisi' => [
                'required',
                Rule::exists('pengguna', 'id_pengguna')->where('peran', 'teknisi'),
            ],
        ]);

        // Tugas lama yang belum selesai dinyatakan dialihkan
        $laporan->penugasan()
            ->whereIn('status_tugas', ['Ditugaskan', 'Dikerjakan'])
            ->update(['status_tugas' => 'Dialihkan']);

        $teknisi = Pengguna::findOrFail($data['id_teknisi']);

        Penugasan::create([
            'id_laporan' => $laporan->id_laporan,
            'id_pemberi' => Auth::id(),
            'id_teknisi' => $teknisi->id_pengguna,
            'waktu_penugasan' => now(),
            'status_tugas' => 'Ditugaskan',
        ]);

        $sebelum = $laporan->status_laporan;
        $laporan->update(['status_laporan' => 'Diproses']);
        $laporan->catatRiwayat($sebelum, 'Diproses', Auth::id(), 'Tugas diberikan kepada '.$teknisi->nama);

        return redirect()->route('admin.laporan.show', $laporan)
            ->with('sukses', 'Tugas berhasil diberikan kepada '.$teknisi->nama.'.');
    }
}
