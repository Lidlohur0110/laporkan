<?php

namespace App\Imports;

use App\Models\Pengaduan;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class PengaduanImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $word = trim($row[0]);

            // Skip jika kosong atau sudah ada
            if ($word && !Pengaduan::where('word', $word)->exists()) {
                Pengaduan::create([
                    'word' => $word
                ]);
            }
        }
    }
}

