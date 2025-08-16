<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        // Ambil daftar tahun dari data complaint
        $tahunList = Complaint::selectRaw('YEAR(created_at) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('cetak_laporan', compact('tahunList'));
    }

    public function cetak()
    {
        // Misalnya ingin ambil semua tahun untuk ditampilkan di halaman cetak
        $tahunList = Complaint::selectRaw('YEAR(created_at) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('cetak_laporan', compact('tahunList'));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer',
        ]);

        $tahun = $request->tahun;

        $data = Complaint::whereYear('created_at', $tahun)->get();

        return view('laporan_preview', compact('data', 'tahun'));
    }

    public function download(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer',
        ]);

        $tahun = $request->tahun;

        $data = Complaint::whereYear('created_at', $tahun)->get();

        $pdf = Pdf::loadView('laporan_pdf', compact('data', 'tahun'));
        return $pdf->download("laporan_pengaduan_$tahun.pdf");
    }
}


