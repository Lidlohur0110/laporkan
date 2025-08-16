<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Laporan Pengaduan di Kecamatan Pekalongan Selatan Tahun {{ $tahun }}</title>
        <style>
            body {
                font-family: sans-serif;
                font-size: 12px;
                margin: 20px;
            }
            h2 {
                text-align: center;
                margin-bottom: 20px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
            }
            th, td {
                border: 1px solid #000;
                padding: 6px 8px;
                text-align: left;
            }
            th {
                background-color: #f0f0f0;
                text-align: center;
            }
            td:nth-child(1), td:nth-child(4), td:nth-child(5), td:nth-child(6) {
                text-align: center;
            }
        </style>
    </head>
    <body>
        <h2>Laporan Pengaduan di Kecamatan Pekalongan Selatan Tahun {{ $tahun }}</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Aduan</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal Dibuat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama_aduan }}</td>
                        <td>{{ $item->category->jenis_kategori ?? '-' }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">Tidak ada data pengaduan di tahun ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>
</html>
