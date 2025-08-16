<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\ComplaintMail;
use App\Models\Pengaduan;
use Str;

class HomeController extends Controller
{
    public function index (){
        $pengaduan = Complaint::inRandomOrder()->take(3)->get();
        $katatidakpantas = Pengaduan::pluck('word')->toArray();
        return view('landing', compact('pengaduan', 'katatidakpantas'));
    }
    public function pengaduan (){
        $category = Category::all();
        return view('pengaduan',compact('category'));
    }
    public function pengaduan2 (){
        $category = Category::all();
        return view('pengaduan2',compact('category'));
    }
    public function store(Request $request)
    {
        // Validasi data dari formulir pertama
        $validatedData = $request->validate([
            'no_hp' => 'required|string',
            'nama_sesuai_ktp' => 'required',
            'email' => 'required|email',
        ]);

        // Simpan data formulir pertama ke session
        Session::put('no_hp', $validatedData['no_hp']);
        Session::put('nama_sesuai_ktp', $validatedData['nama_sesuai_ktp']);
        Session::put('email', $validatedData['email']);

        // Tandai bahwa formulir pertama telah diisi
        Session::put('form1_complete', true);

        // Redirect ke formulir pertama
        return redirect()->route('pengaduan2');
    }

    // public function store2(Request $request)
    // {
    //     // Validasi data dari formulir kedua
    //     $validatedData = $request->validate([
    //         'nama_aduan' => 'required|string|max:255',
    //         'alamat' => 'required|string',
    //         'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,txt,zip,rar|max:1024', // 1 MB
    //         'category_id' => 'required|integer',
    //         'jenis_aduan' => 'required|string',
    //     ]);

    //     // Simpan file bukti jika ada
    //     $buktiPath = null;
    //     if ($request->hasFile('bukti')) {
    //         try {
    //             $file = $request->file('bukti');
    //             $extension = $file->getClientOriginalExtension();

    //             // Membuat nama file berdasarkan kode aduan
    //             do {
    //                 $codeAduan = 'AD-' . strtoupper(\Str::random(8));
    //             } while (Complaint::where('kode', $codeAduan)->exists());

    //             $filename = $codeAduan . '.' . $extension;

    //             // Tentukan path tujuan di folder public
    //             $destinationPath = public_path('aduan_bukti');

    //             // Buat folder tujuan jika belum ada
    //             if (!file_exists($destinationPath)) {
    //                 mkdir($destinationPath, 0755, true);
    //             }

    //             // Pindahkan file ke folder tujuan
    //             $file->move($destinationPath, $filename);

    //             // Simpan path relatif untuk digunakan di database
    //             $buktiPath = 'aduan_bukti/' . $filename;
    //         } catch (\Exception $e) {
    //             return redirect()->back()->withErrors(['bukti' => 'Gagal mengunggah file bukti. Silakan coba lagi.']);
    //         }
    //     }

    //     // Ambil data formulir pertama dari session
    //     $no_hp = Session::get('no_hp');
    //     $nama_sesuai_ktp = Session::get('nama_sesuai_ktp');
    //     $email = Session::get('email');

    //     // Cek apakah formulir pertama sudah diisi
    //     if (!Session::has('form1_complete') || !Session::get('form1_complete')) {
    //         return redirect('pengaduan')->with('error', 'Silakan isi formulir pertama terlebih dahulu.');
    //     }
    //     // // Cek apakah ada data formulir kedua yang belum diisi
    //     // if ( empty($no_hp) || empty($nama_sesuai_ktp) || empty($email)) {
    //     //     return redirect('pengaduan')->with('error', 'Formulir kedua harus diisi terlebih dahulu!');
    //     // }

    //     // Simpan data lengkap ke database
    //     $pengaduan = new Complaint();
    //     $pengaduan->nama_aduan = $validatedData['nama_aduan'];
    //     $pengaduan->alamat = $validatedData['alamat'];
    //     $pengaduan->bukti = $buktiPath;
    //     $pengaduan->category_id = $validatedData['category_id'];
    //     $pengaduan->jenis_aduan = $validatedData['jenis_aduan'];
    //     $pengaduan->kode = $codeAduan;
    //     $pengaduan->no_hp = $no_hp;
    //     $pengaduan->nama_sesuai_ktp = $nama_sesuai_ktp;
    //     $pengaduan->email = $email;

    //     // Simpan data pengaduan lengkap ke database
    //     $pengaduan->save();

    //     // Kirim email dengan kode aduan
    //     Mail::to($email)->send(new ComplaintMail($pengaduan));


    //     // Menghapus data sementara dari session
    //     Session::forget([ 'no_hp', 'nama_sesuai_ktp', 'email']);

    //     // Redirect ke halaman sukses
    //     return redirect('/pengaduansucses')->with('success', 'Pengaduan berhasil disimpan.');
    // }
    public function search(Request $request)
        {
            $category = Category::all();
            // Ambil kode pengaduan dari input pencarian
            $kode = $request->input('kode');

            // Cari aduan berdasarkan kode
            $aduan = null;

            if ($kode) {
                $aduan = Complaint::with('category')->where('kode', $kode)->first();
            }

            // Kirim hasil pencarian ke tampilan
            return view('pengaduan', compact('aduan','category'));
        }
    public function pencarian(Request $request)
        {
            $query = Complaint::query();

            if ($request->filled('kode')) {
                $query->where('kode', 'like', '%' . $request->kode . '%');
            }

            if ($request->filled('tanggal')) {
                $query->whereDate('created_at', $request->tanggal);
            }

            if ($request->filled('alamat')) {
                $query->where('alamat', 'like', '%' . $request->alamat . '%');
            }

            if ($request->filled('isi')) {
                $query->where('nama_aduan', 'like', '%' . $request->isi . '%');
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $aduan = $query->paginate(10);
            $count = $aduan->total();
            $katatidakpantas = Pengaduan::pluck('word')->toArray();

            return view('riwayat_aduan', [
                'aduan' => $aduan,
                'count' => $count,
                'katatidakpantas' => $katatidakpantas,
                'input' => $request->all(), // Kirim semua input form ke view
            ]);

        }

    public function highlight($text, $keyword): mixed
    {
        if (!$keyword) return $text;

        return preg_replace(
            "/(" . preg_quote($keyword, '/') . ")/i",
            '<span class="bg-yellow-200 font-semibold">$1</span>',
            $text
        );
    }
    public function cari(Request $request)
        {
            $query = $request->input('query');
            // Ambil data berdasarkan kode
            $pengaduan = Complaint::where('kode', $query)->first();
            $complaint = Complaint::where('jenis_aduan', 'public')->paginate(10);
            $katatidakpantas = Pengaduan::pluck('word')->toArray();
            return view('blog', compact('pengaduan', 'complaint', 'katatidakpantas'));
        }
}

