<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function blog($id){
        $pengaduan = Complaint::with(['category', 'comments.user'])->find($id);
        $complaint = Complaint::where('jenis_aduan', 'public')
        ->where('id', '!=', $id) // agar tidak tampilkan aduan yang sedang dibuka
        ->orderBy('created_at', 'desc') // agar tampil berdasarkan waktu terbaru
        ->take(10) // ambil 10 aduan terbaru (atau sesuaikan jumlahnya)
        ->get();
        $katatidakpantas = Pengaduan::pluck('word')->toArray();
        // dd($pengaduan->kode);
        return view('blog', compact('pengaduan','complaint', 'katatidakpantas'));
    }
}








