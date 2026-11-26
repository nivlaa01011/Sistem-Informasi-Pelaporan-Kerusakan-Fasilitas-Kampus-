<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Penugasan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Menampilkan dashboard sesuai peran pengguna
    public function index()
    {
        $pengguna = Auth::user();

        if ($pengguna->peran === 'admin') {
            return view('dashboard.admin', [
                'total' => Laporan::count(),
                'menunggu' => Laporan::where('status_laporan', 'Menunggu')->count(),
                'diproses' => Laporan::whereIn('status_laporan', ['Diverifikasi', 'Diproses'])->count(),
                'selesai' => Laporan::where('status_laporan', 'Selesai')->count(),
                'terbaru' => Laporan::with(['pelapor', 'fasilitas'])->orderByDesc('id_laporan')->limit(5)->get(),
            ]);
        }

        if ($pengguna->peran === 'teknisi') {
            $tugas = Penugasan::where('id_teknisi', $pengguna->id_pengguna);

            return view('dashboard.teknisi', [
                'total' => (clone $tugas)->count(),
                'baru' => (clone $tugas)->where('status_tugas', 'Ditugaskan')->count(),
                'dikerjakan' => (clone $tugas)->where('status_tugas', 'Dikerjakan')->count(),
                'selesai' => (clone $tugas)->where('status_tugas', 'Selesai')->count(),
            ]);
        }

        // Pelapor (mahasiswa)
        $laporan = Laporan::where('id_pengguna', $pengguna->id_pengguna);

        return view('dashboard.pelapor', [
            'total' => (clone $laporan)->count(),
            'menunggu' => (clone $laporan)->where('status_laporan', 'Menunggu')->count(),
            'diproses' => (clone $laporan)->whereIn('status_laporan', ['Diverifikasi', 'Diproses'])->count(),
            'selesai' => (clone $laporan)->where('status_laporan', 'Selesai')->count(),
            'terbaru' => (clone $laporan)->with('fasilitas')->orderByDesc('id_laporan')->limit(5)->get(),
        ]);
    }
}
