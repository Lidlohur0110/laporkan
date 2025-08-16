<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ComplaintMail;
use App\Jobs\SendComplaint;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Pengaduan;
use App\Models\Comment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Session;

class PengaduanController extends Controller
{
    public function show($id)
    {
        $pengaduan = Complaint::with('comments')->findOrFail($id);
        return view('editpengaduan', compact('pengaduan'));
    }

    public function getData(Request $request)
    {
        $pengaduan = Pengaduan::with('category')->select('pengaduans.*');

        return DataTables::of($pengaduan)
            ->addIndexColumn()
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $search = $request->get('search')['value']) {
                    $query->where(function ($q) use ($search) {
                        $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama_aduan', 'like', "%{$search}%")
                        ->orWhere('nama_sesuai_ktp', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('jenis_aduan', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                    });
                }
            })
            ->addColumn('kategori', function ($row) {
                return $row->category->jenis_kategori ?? '-';
            })
            ->addColumn('aksi', function ($row) {
                $editUrl = url('edit_pengaduan/' . $row->id);
                $detailUrl = url('aduandetail/' . $row->id);
                return '
                    <div class="flex justify-center gap-4">
                        <a href="'.$editUrl.'" class="text-green-600">Edit</a>
                        <a href="'.$detailUrl.'" class="text-blue-600">Detail</a>
                    </div>
                ';
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function store2(Request $request)
    {
        // 🔒 Rate Limiting by IP
        $ip = $request->ip();
        $key = 'complaint:' . $ip;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['Terlalu banyak pengaduan dari IP ini. Silakan coba lagi dalam ' . ceil($seconds / 60) . ' menit.']);
        }

        RateLimiter::hit($key, 600); // 3 dalam 10 menit

        // ✅ Validasi input
        $request->validate([
            'nama_aduan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,txt,zip,rar|max:1024',
            'category_id' => 'required|integer',
            'g-recaptcha-response' => 'required',
        ],  [
            'g-recaptcha-response.required' => 'Silakan centang kotak reCAPTCHA.',
            'g-recaptcha-response.captcha' => 'Verifikasi reCAPTCHA tidak valid.',
        ]);

        // ✅ reCAPTCHA verifikasi
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $ip,
        ]);

        if (!($response->json()['success'] ?? false)) {
            return back()->withErrors(['g-recaptcha-response' => 'Verifikasi reCAPTCHA gagal.'])->withInput();
        }

        // 🔁 Ambil data dari session
        $email = session('email');
        $nama = session('nama_sesuai_ktp');
        $no_hp = session('no_hp');

        if (!$email || !$nama || !$no_hp) {
            return redirect()->route('form.pengaduan1')->with('error', 'Silakan isi Form Pengaduan 1 terlebih dahulu.');
        }

        // 📁 Simpan bukti
        // Simpan file bukti jika ada
        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            try {
                $file = $request->file('bukti');
                $extension = $file->getClientOriginalExtension();

                // Membuat nama file berdasarkan kode aduan
                do {
                    $codeAduan = 'AD-' . strtoupper(\Str::random(8));
                } while (Complaint::where('kode', $codeAduan)->exists());

                $filename = $codeAduan . '.' . $extension;

                // Tentukan path tujuan di folder public
                $destinationPath = public_path('aduan_bukti');

                // Buat folder tujuan jika belum ada
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                // Pindahkan file ke folder tujuan
                $file->move($destinationPath, $filename);

                // Simpan path relatif untuk digunakan di database
                $buktiPath = 'aduan_bukti/' . $filename;
            } catch (\Exception $e) {
                return redirect()->back()->withErrors(['bukti' => 'Gagal mengunggah file bukti. Silakan coba lagi.']);
            }
        }

        // 🔢 Generate kode unik
        do {
            $kode = 'AD-' . strtoupper(Str::random(8));
        } while (Complaint::where('kode', $kode)->exists());

        // 🧾 Simpan aduan
        $pengaduan = Complaint::create([
            'kode' => $kode,
            'nama_aduan' => $request->nama_aduan,
            'alamat' => $request->alamat,
            'category_id' => $request->category_id,
            'bukti' => $buktiPath,
            'status' => 'terkirim',
            'no_hp' => $no_hp,
            'nama_sesuai_ktp' => $nama,
            'email' => $email,
            'ip_address' => $ip,
        ]);

        // 💬 Tambah komentar otomatis
        Comment::create([
            'complaint_id' => $pengaduan->id,
            'admin_name' => 'Admin Kecamatan',
            'status' => 'terkirim',
            'comment' => 'Laporan anda sudah diterima dan akan segera ditindaklanjuti',
            'created_at' => $pengaduan->created_at,
            'user_id' => null, // Penting jika Anda ingin aman dari error
        ]);

        // 📧 Kirim email pakai job
        Mail::to($pengaduan->email)->send(new ComplaintMail($pengaduan));


        // 🧹 Bersihkan sesi
        session()->forget(['email', 'nama_sesuai_ktp', 'no_hp', 'form1_complete']);
        session(['pengaduan_berhasil' => true]);

        return redirect('/pengaduansucses')->with('success', 'Aduan berhasil dikirim!');
    }

    public function index(Request $request){
        $status = $request->get('status');
        $pengaduan = Complaint::with('category')->orderBy('created_at', 'desc') ->get();

        $pengaduan = Complaint::when($status, function ($query) use ($status) {
            // Menangani status "Belum Selesai" yang mencakup "Proses" dan "Terkirim"
            if ($status == 'belum_selesai') {
                return $query->whereIn('status', ['proses', 'terkirim']);
            }
            return $query->where('status', $status); // Filter berdasarkan status lain
        })->orderBy('created_at', 'desc') ->get();
        // foreach ($pengaduan as $key => $value) {
        //     $jenis_kategori = $value->category();
        //     dd($jenis_kategori);
        // }
        return view('tabel_pengaduan', compact('pengaduan'));
    }

    public function edit($id)  {

       $pengaduan= Complaint::find($id);
       return redirect()->back()->with('update_success', 'pengaduan berhasil diubah!');
    }

    public function update(Request $request, $id)  {
        // dd($request->all());
        $pengaduan = Complaint::find($id);
    if ($pengaduan) {
        $pengaduan->status = $request->status;
        $pengaduan->save();
    }


        return redirect('tabel_pengaduan');
    }
    public function detail($id){
        $pengaduan = Complaint::with('category')->find($id);

        // dd($pengaduan->kode);
        return view('aduandetail', compact('pengaduan'));
    }
    // PengaduanController.php
    public function updateStatus(Request $request)
    {
        $status = $request->get('status');

        // Menyaring pengaduan berdasarkan status yang diubah
        $pengaduan = Complaint::where('status', '!=', $status)
                            ->update(['status' => $status]);

        if ($pengaduan) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }
}



