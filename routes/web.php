<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PengaduanController;
// use App\Http\Controllers\PengaduanControlller;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\CheckForm1Middleware;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanImportController;
use App\Http\Controllers\KatakasarController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LaporanController;
use App\Models\Pengaduan;

Route::get('/',[HomeController::class, 'index']);
Route::get('/pencarian', [HomeController::class, 'search'])->name('pencarian');
Route::get('/pencarian2', [HomeController::class, 'pencarian'])->name('pencarian2');
Route::get('/pengaduan',[HomeController::class, 'pengaduan'])->name('pengaduan');
// Route::get('/pengaduan2',[HomeController::class, 'pengaduan2'])->name('pengaduan2')->middleware(CheckForm1Middleware::class);
// Route::get('/pengaduan2',[HomeController::class, 'pengaduan2'])->name('pengaduan2');
Route::post('/pengaduanstore',[HomeController::class, 'store'])->name('pengaduanstore');
Route::post('/pengaduanstore2',[PengaduanController::class, 'store2'])->name('pengaduanstore2');
Route::get('/cari', [HomeController::class, 'cari'])->name('cari');
Route::get('/cek-pengaduan', [HomeController::class, 'cari'])->name('cek-pengaduan');
Route::get('/pengaduan2', [HomeController::class, 'pengaduan2'])
    ->name('pengaduan2')
    ->middleware('check.form1');



// DASHBOARD
Route::get('/dashboard', function () {
    $totaluser = User::count();
    $totalcomplant = Complaint::count();
    $totallaporanselesai = Complaint::where('status', 'selesai')->count();
    $totallaporanproses = Complaint::where('status', 'proses')->count();
    $totallaporanterkirim = Complaint::where('status', 'terkirim')->count();
    $totallaporanditolak = Complaint::where('status', 'ditolak')->count();
    $totallaporanbelumselesai = $totallaporanproses + $totallaporanterkirim;


    return view('dashboard', compact(
        'totaluser',
        'totalcomplant',
        'totallaporanselesai',
        'totallaporanproses',
        'totallaporanterkirim',
        'totallaporanditolak',
        'totallaporanbelumselesai'
    ));
})->middleware(['auth', 'verified', 'role:superadmin,admin,support_admin'])->name('dashboard');


// Route::get('/dashboard', function () {
//    $totaluser=User::count();
//    $totalcomplant=Complaint::count();
//    $totallaporanselesai=Complaint::where("status","selesai")->count();
//    $totallaporanproses=Complaint::where("status","proses")->count();
//    $totallaporanterkirim=Complaint::where("status","terkirim")->count();
//    $totallaporanbelumselesai=$totallaporanproses+$totallaporanterkirim;

//     return view('dashboard', compact(   'totaluser', 'totalcomplant','totallaporanselesai','totallaporanproses','totallaporanterkirim','totallaporanbelumselesai'));
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/tabel_pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
Route::get('/aduandetail/{id}', [PengaduanController::class, 'detail'])->name('pengaduan.detail');
Route::get('/edit_pengaduan/{id}', [PengaduanController::class, 'edit'])->name('pengaduan.edit');
Route::put('/update_pengaduan/{id}', [PengaduanController::class, 'update'])->name('pengaduan.update');
Route::post('/kirim_kode', [PengaduanController::class, 'kirimKode'])->name('pengaduan.kirimKode');
Route::get('/pengaduan/data', [PengaduanController::class, 'getData'])->name('pengaduan.data');



// Route::get('/tabel_pengaduan', [PengaduanController::class, 'index']);
// Route::get('/aduandetail/{id}', [PengaduanController::class, 'detail']);
// Route::get('/edit_pengaduan/{id}', [PengaduanController::class, 'edit']);
// Route::put('/update_pengaduan/{id}', [PengaduanController::class, 'update']);


Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/tabel_user', [UserController::class, 'index']);
    Route::get('/createuser', [UserController::class, 'create']);
    Route::post('/tabel_user', [UserController::class, 'store']);
    Route::get('/edit_user/{id}', [UserController::class, 'edit']);
    Route::put('/update_user/{id}', [UserController::class, 'update']);
    Route::delete('/hapususer/{id}', [UserController::class, 'destroy']);
});

Route::middleware(['auth', 'role:superadmin,admin,support_admin'])->group(function () {
    // Semua route yang boleh diakses oleh role-role tersebut
    Route::get('/tabel_pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/aduandetail/{id}', [PengaduanController::class, 'detail'])->name('pengaduan.detail');
});

// Route::get('/createkategori', [CategoryController::class,'create']);
// Route::post('/tabel_kategori', [CategoryController::class,'store']);
// Route::get('/edit_kategori/{id}', [CategoryController::class,'edit']);
// Route::put('/update_kategori/{id}', [CategoryController::class,'update']);
// Route::delete('/delete_kategori/{id}', [CategoryController::class,'destroy']);

Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::get('/edit_pengaduan/{id}', [PengaduanController::class, 'edit'])->name('pengaduan.edit');
    Route::put('/update_pengaduan/{id}', [PengaduanController::class, 'update'])->name('pengaduan.update');
    Route::post('/kirim_kode', [PengaduanController::class, 'kirimKode'])->name('pengaduan.kirimKode');
    Route::get('/pengaduan/data', [PengaduanController::class, 'getData'])->name('pengaduan.data');
});

Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/createkategori', [CategoryController::class,'create']);
    Route::post('/tabel_kategori', [CategoryController::class,'store']);
    Route::get('/edit_kategori/{id}', [CategoryController::class,'edit']);
    Route::put('/update_kategori/{id}', [CategoryController::class,'update']);
    Route::delete('/delete_kategori/{id}', [CategoryController::class,'destroy']);
});

// Untuk akses kategori (readonly)
Route::middleware(['auth', 'role:superadmin,support_admin'])->group(function () {
    Route::get('/tabel_kategori', [CategoryController::class, 'index']);
});

// Untuk superadmin (akses penuh)
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/createkategori', [CategoryController::class,'create']);
    Route::post('/tabel_kategori', [CategoryController::class,'store']);
    Route::get('/edit_kategori/{id}', [CategoryController::class,'edit']);
    Route::put('/update_kategori/{id}', [CategoryController::class,'update']);
    Route::delete('/delete_kategori/{id}', [CategoryController::class,'destroy']);
});




Route::get('/pengaduansucses', function () {
    if (!session()->pull('pengaduan_berhasil')) {
        // Jika session tidak ada, redirect ke form atau halaman lain
        return redirect()->route('pengaduan')->with('error', 'Akses tidak sah.');
    }
    return view('pengaduansucses');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/prestasi-perusahaan', function () {
    return view('prestasi-perusahaan');
});
Route::get('/jenis_layanan', function () {
    return view('jenis_layanan');
});
Route::get('/riwayat_aduan', function () {
    $aduan = Complaint::where('jenis_aduan', 'public')
    ->orderBy('created_at', 'desc')
    ->paginate(10);

    $count = Complaint::count();
    $katatidakpantas = Pengaduan::pluck('word')->toArray();
        // dd($word);
    return view('riwayat_aduan', compact('aduan','count','katatidakpantas'));
})->name('riwayat_aduan');  // Menambahkan nama route

Route::post('/katakasar', [KatakasarController::class, 'store'])->name('katakasar.store');


Route::get('/blog/{id}', [BlogController::class, 'blog'])->name('blog');
Route::get('/kode_aduandetail', function () {
    return view('kode_aduandetail', compact('complaint'));
});

Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/tabel_import', function () {
        return view('tabel_import');
    });
});


Route::post('/import', [PengaduanImportController::class, 'import'])->name('pengaduan.import');

Route::middleware(['auth'])->group(function () {
    Route::put('/comment/{id}', [CommentController::class, 'update'])->name('comment.update');
    Route::put('/pengaduan/{id}', [CommentController::class, 'update'])->name('comment.updatePengaduan');
    Route::get('/pengaduan/{id}', [PengaduanController::class, 'show'])->name('pengaduan.show');
});
Route::get('/get_user/{id}', function ($id) {
    return response()->json(App\Models\User::findOrFail($id));
});
Route::put('/update_user/{id}', [UserController::class, 'update']);

Route::get('/logo', function () {
    return view('logo');
});

Route::middleware(['auth', 'role:superadmin,admin,support_admin0'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('cetak_laporan');
    Route::get('/laporan/preview', [LaporanController::class, 'preview'])->name('laporan.preview');
    Route::get('/laporan/download', [LaporanController::class, 'download'])->name('laporan.download');
});






