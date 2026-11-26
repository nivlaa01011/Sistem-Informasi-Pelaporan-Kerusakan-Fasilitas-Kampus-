<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;

// CRUD lokasi fasilitas (gedung, lantai, ruangan)
class LokasiController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_gedung' => ['required', 'string', 'max:100'],
            'lantai' => ['required', 'string', 'max:20'],
            'nama_ruangan' => ['required', 'string', 'max:100'],
        ];
    }

    public function index()
    {
        $daftar = Lokasi::withCount('fasilitas')->orderBy('nama_gedung')->orderBy('lantai')->paginate(10);

        return view('admin.lokasi.index', ['daftar' => $daftar]);
    }

    public function create()
    {
        return view('admin.lokasi.form', ['item' => new Lokasi]);
    }

    public function store(Request $request)
    {
        Lokasi::create($request->validate($this->aturan()));

        return redirect()->route('admin.lokasi.index')->with('sukses', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Lokasi $lokasi)
    {
        return view('admin.lokasi.form', ['item' => $lokasi]);
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $lokasi->update($request->validate($this->aturan()));

        return redirect()->route('admin.lokasi.index')->with('sukses', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->fasilitas()->exists()) {
            return back()->with('gagal', 'Lokasi tidak dapat dihapus karena masih dipakai oleh fasilitas.');
        }

        $lokasi->delete();

        return redirect()->route('admin.lokasi.index')->with('sukses', 'Lokasi berhasil dihapus.');
    }
}
