<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Penugasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Teknisi: melihat tugas miliknya dan mengisi hasil perbaikan.
 */
class TugasController extends Controller
{
    public function index()
    {
        $daftar = Penugasan::with(['laporan.fasilitas.lokasi'])
            ->where('id_teknisi', Auth::id())
            ->orderByDesc('id_penugasan')
            ->paginate(10);

        return view('teknisi.index', ['daftar' => $daftar]);
    }

    public function show(Penugasan $tugas)
    {
        $this->cekPemilik($tugas);

        $tugas->load([
            'laporan.pelapor', 'laporan.fasilitas.kategori', 'laporan.fasilitas.lokasi',
            'laporan.lampiran', 'laporan.riwayat.pengguna', 'laporan.penugasan.teknisi',
        ]);

        return view('teknisi.show', ['tugas' => $tugas]);
    }

    // Mengubah status tugas (Dikerjakan / Selesai) dan mengisi catatan perbaikan
    public function update(Request $request, Penugasan $tugas)
    {
        $this->cekPemilik($tugas);

        if (in_array($tugas->status_tugas, ['Selesai', 'Dialihkan'], true)) {
            return back()->with('gagal', 'Tugas ini sudah selesai atau dialihkan, tidak dapat diubah lagi.');
        }

        $data = $request->validate([
            'status_tugas' => ['required', Rule::in(['Dikerjakan', 'Selesai'])],
            'catatan_perbaikan' => ['required_if:status_tugas,Selesai', 'nullable', 'string', 'max:1000'],
        ]);

        $tugas->status_tugas = $data['status_tugas'];
        $tugas->catatan_perbaikan = $data['catatan_perbaikan'] ?? null;

        if ($data['status_tugas'] === 'Selesai') {
            $tugas->waktu_selesai = now();
        }

        $tugas->save();

        // Jika tugas selesai, laporan ikut berstatus Selesai dan dicatat di riwayat
        if ($data['status_tugas'] === 'Selesai') {
            $laporan = $tugas->laporan;
            $sebelum = $laporan->status_laporan;
            $laporan->update(['status_laporan' => 'Selesai']);
            $laporan->catatRiwayat($sebelum, 'Selesai', Auth::id(), 'Perbaikan selesai: '.$data['catatan_perbaikan']);
        }

        return redirect()->route('teknisi.tugas.show', $tugas)
            ->with('sukses', 'Tugas berhasil diperbarui.');
    }

    private function cekPemilik(Penugasan $tugas): void
    {
        abort_unless((int) $tugas->id_teknisi === (int) Auth::id(), 403, 'Ini bukan tugas Anda.');
    }
}
