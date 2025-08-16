<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Imports\PengaduanImport;
use Maatwebsite\Excel\Facades\Excel;


class PengaduanImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new PengaduanImport, $request->file('file'));

        return back()->with('success', 'Data berhasil diimport!');
    }
}
