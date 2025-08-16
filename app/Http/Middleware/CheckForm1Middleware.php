<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckForm1Middleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah formulir pertama sudah lengkap
        if (!Session::has('form1_complete') || !Session::get('form1_complete')) {
            // Jika belum, arahkan kembali ke formulir pertama
            return redirect()->route('pengaduan')->with('error', 'Silakan isi formulir pertama terlebih dahulu.');
        }

        return $next($request);
    }
}

