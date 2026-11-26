<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * CRUD laporan untuk pelapor (mahasiswa).
 * Pelapor hanya dapat melihat dan mengelola laporan miliknya sendiri.
 */
class LaporanController extends Controller
{
    // Daftar laporan milik pelapor yang sedang login
    public function index()
    {
        $daftar = Laporan::with('fasilitas')
            ->where('id_pengguna', Auth::id())
            ->orderByDesc('id_laporan')
            ->paginate(10);

        return view('laporan.index', ['daftar' => $daftar]);
    }

    // Form membuat laporan baru
    public function create()
    {
        return view('laporan.create', [
            'laporan' => new Laporan,
            'daftarFasilitas' => $this->daftarFasilitas(),
        ]);
    }

    // Menyimpan laporan baru ke database
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        $laporan = Laporan::create([
            'id_pengguna' => Auth::id(),
            'id_fasilitas' => $data['id_fasilitas'],
            'deskripsi_kerusakan' => $data['deskripsi_kerusakan'],
            'detail_lokasi' => $data['detail_lokasi'] ?? null,
            'tanggal_lapor' => now(),
            'status_laporan' => 'Menunggu',
        ]);

        if ($request->hasFile('foto')) {
            $this->simpanFoto($laporan, $request->file('foto'));
        }

        $laporan->catatRiwayat(null, 'Menunggu', Auth::id(), 'Laporan diajukan');

        return redirect()->route('laporan.show', $laporan)
            ->with('sukses', 'Laporan berhasil dikirim.');
    }

    // Detail laporan
    public function show(Laporan $laporan)
    {
        $this->cekPemilik($laporan);

        $laporan->load([
            'pelapor', 'fasilitas.kategori', 'fasilitas.lokasi', 'lampiran',
            'riwayat.pengguna', 'penugasan.teknisi', 'verifikator',
        ]);

        return view('laporan.show', ['laporan' => $laporan]);
    }

    // Form edit (hanya jika status masih Menunggu)
    public function edit(Laporan $laporan)
    {
        $this->cekPemilik($laporan);

        if ($laporan->status_laporan !== 'Menunggu') {
            return $this->tolakUbah($laporan);
        }

        $laporan->load('lampiran');

        return view('laporan.edit', [
            'laporan' => $laporan,
            'daftarFasilitas' => $this->daftarFasilitas(),
        ]);
    }

    // Menyimpan perubahan laporan
    public function update(Request $request, Laporan $laporan)
    {
        $this->cekPemilik($laporan);

        if ($laporan->status_laporan !== 'Menunggu') {
            return $this->tolakUbah($laporan);
        }

        $data = $request->validate($this->aturan());

        $laporan->update([
            'id_fasilitas' => $data['id_fasilitas'],
            'deskripsi_kerusakan' => $data['deskripsi_kerusakan'],
            'detail_lokasi' => $data['detail_lokasi'] ?? null,
        ]);

        // Jika ada foto baru, foto lama diganti
        if ($request->hasFile('foto')) {
            $this->hapusFoto($laporan);
            $this->simpanFoto($laporan, $request->file('foto'));
        }

        return redirect()->route('laporan.show', $laporan)
            ->with('sukses', 'Laporan berhasil diperbarui.');
    }

    // Menghapus laporan (hanya jika status masih Menunggu)
    public function destroy(Laporan $laporan)
    {
        $this->cekPemilik($laporan);

        if ($laporan->status_laporan !== 'Menunggu') {
            return $this->tolakUbah($laporan);
        }

        $this->hapusFoto($laporan);
        $laporan->delete(); // lampiran dan riwayat ikut terhapus (cascade di database)

        return redirect()->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dihapus.');
    }

    // ---------- Fungsi bantu ----------

    private function aturan(): array
    {
        return [
            'id_fasilitas' => ['required', 'exists:fasilitas,id_fasilitas'],
            'deskripsi_kerusakan' => ['required', 'string', 'min:5', 'max:1000'],
            'detail_lokasi' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    private function daftarFasilitas()
    {
        return Fasilitas::with(['kategori', 'lokasi'])->orderBy('nama_fasilitas')->get();
    }

    // Pelapor tidak boleh membuka laporan milik orang lain
    private function cekPemilik(Laporan $laporan): void
    {
        abort_unless((int) $laporan->id_pengguna === (int) Auth::id(), 403, 'Ini bukan laporan Anda.');
    }

    private function tolakUbah(Laporan $laporan)
    {
        return redirect()->route('laporan.show', $laporan)
            ->with('gagal', 'Laporan hanya dapat diubah atau dihapus selama status masih Menunggu.');
    }

    // Menyimpan foto ke storage/app/public/lampiran dengan nama acak yang aman
    private function simpanFoto(Laporan $laporan, UploadedFile $file): void
    {
        $nama = Str::limit($file->getClientOriginalName(), 200, '');
        $jenis = $file->extension();
        $path = $file->store('lampiran', 'public');

        $laporan->lampiran()->create([
            'jenis_bukti' => 'Foto kerusakan',
            'jenis_media' => $jenis,
            'nama_file' => $nama,
            'url_file' => $path,
        ]);
    }

    // Menghapus file foto dan data lampirannya
    private function hapusFoto(Laporan $laporan): void
    {
        foreach ($laporan->lampiran as $lampiran) {
            Storage::disk('public')->delete($lampiran->url_file);
            $lampiran->delete();
        }
    }
}
