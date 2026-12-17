<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Cetak PDF:
 * - rekap()  : rekap banyak laporan (khusus admin), mengikuti filter di halaman Semua Laporan
 * - detail() : satu laporan lengkap (admin boleh semua, pelapor hanya miliknya)
 */
class CetakLaporanController extends Controller
{
    // Rekap laporan (admin)
    public function rekap(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:'.implode(',', Laporan::STATUS)],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'dari.date' => 'Tanggal "dari" tidak valid.',
            'sampai.date' => 'Tanggal "sampai" tidak valid.',
            'sampai.after_or_equal' => 'Tanggal "sampai" tidak boleh lebih awal dari tanggal "dari".',
            'status.in' => 'Status tidak dikenal.',
        ]);

        // Jika filter tidak valid, kembali ke daftar laporan dengan pesan gagal
        if ($validator->fails()) {
            return redirect()->route('admin.laporan.index')->with('gagal', $validator->errors()->first());
        }

        $query = Laporan::with(['pelapor', 'fasilitas.kategori', 'fasilitas.lokasi']);

        // Pencarian: sama seperti halaman Semua Laporan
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

        if ($request->filled('kategori')) {
            $query->whereHas('fasilitas', function ($f) use ($request) {
                $f->where('id_kategori', $request->input('kategori'));
            });
        }

        if ($request->filled('status')) {
            $query->where('status_laporan', $request->input('status'));
        }

        // Rentang tanggal lapor (opsional)
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_lapor', '>=', $request->input('dari'));
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_lapor', '<=', $request->input('sampai'));
        }

        // Semua data yang lolos filter (tanpa paginasi)
        $daftar = $query->orderBy('id_laporan')->get();

        // Ringkasan jumlah per status (urutan sesuai alur status)
        $perStatus = [];
        foreach (Laporan::STATUS as $s) {
            $perStatus[$s] = $daftar->where('status_laporan', $s)->count();
        }

        $namaKategori = $request->filled('kategori')
            ? optional(Kategori::find($request->input('kategori')))->nama_kategori
            : null;

        $pdf = Pdf::loadView('cetak.rekap', [
            'daftar' => $daftar,
            'perStatus' => $perStatus,
            'filter' => [
                'cari' => $cari,
                'kategori' => $namaKategori,
                'status' => $request->input('status'),
                'dari' => $request->filled('dari') ? $request->date('dari') : null,
                'sampai' => $request->filled('sampai') ? $request->date('sampai') : null,
            ],
            'pencetak' => Auth::user()->nama,
            'waktuCetak' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('rekap-laporan-'.now()->format('Ymd-His').'.pdf');
    }

    // Detail satu laporan
    public function detail(Laporan $laporan)
    {
        $pengguna = Auth::user();

        // Admin boleh mencetak semua laporan, pelapor hanya laporan miliknya
        if ($pengguna->peran === 'pelapor') {
            abort_unless((int) $laporan->id_pengguna === (int) $pengguna->id_pengguna, 403, 'Ini bukan laporan Anda.');
        } else {
            abort_unless($pengguna->peran === 'admin', 403);
        }

        $laporan->load([
            'pelapor', 'fasilitas.kategori', 'fasilitas.lokasi', 'lampiran',
            'riwayat.pengguna', 'penugasan.teknisi', 'verifikator',
        ]);

        $pdf = Pdf::loadView('cetak.detail', [
            'laporan' => $laporan,
            'pencetak' => $pengguna->nama,
            'waktuCetak' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-'.$laporan->kode.'.pdf');
    }
}
