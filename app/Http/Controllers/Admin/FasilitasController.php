<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// CRUD fasilitas kampus (barang yang bisa dilaporkan rusak)
class FasilitasController extends Controller
{
    public function index()
    {
        $daftar = Fasilitas::with(['kategori', 'lokasi'])->orderBy('nama_fasilitas')->paginate(10);

        return view('admin.fasilitas.index', ['daftar' => $daftar]);
    }

    public function create()
    {
        return view('admin.fasilitas.form', [
            'item' => new Fasilitas,
            'daftarKategori' => Kategori::orderBy('nama_kategori')->get(),
            'daftarLokasi' => Lokasi::orderBy('nama_gedung')->orderBy('lantai')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'id_lokasi' => ['required', 'exists:lokasi,id_lokasi'],
            'kode_fasilitas' => ['required', 'string', 'max:50', 'unique:fasilitas,kode_fasilitas'],
            'nama_fasilitas' => ['required', 'string', 'max:100'],
        ]);

        Fasilitas::create($data);

        return redirect()->route('admin.fasilitas.index')->with('sukses', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas)
    {
        return view('admin.fasilitas.form', [
            'item' => $fasilitas,
            'daftarKategori' => Kategori::orderBy('nama_kategori')->get(),
            'daftarLokasi' => Lokasi::orderBy('nama_gedung')->orderBy('lantai')->get(),
        ]);
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'id_lokasi' => ['required', 'exists:lokasi,id_lokasi'],
            'kode_fasilitas' => [
                'required', 'string', 'max:50',
                Rule::unique('fasilitas', 'kode_fasilitas')->ignore($fasilitas->id_fasilitas, 'id_fasilitas'),
            ],
            'nama_fasilitas' => ['required', 'string', 'max:100'],
        ]);

        $fasilitas->update($data);

        return redirect()->route('admin.fasilitas.index')->with('sukses', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas)
    {
        if ($fasilitas->laporan()->exists()) {
            return back()->with('gagal', 'Fasilitas tidak dapat dihapus karena sudah pernah dilaporkan.');
        }

        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')->with('sukses', 'Fasilitas berhasil dihapus.');
    }
}
