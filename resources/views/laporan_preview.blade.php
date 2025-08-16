<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Preview Laporan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">
            Laporan Pengaduan di Kecamatan Pekalongan Selatan Tahun {{ $tahun }}
        </h1>

        <table class="w-full border-collapse border border-gray-300 mb-6 text-sm">
            <thead class="bg-gray-100">
                <tr class="text-left text-gray-700">
                    <th class="border border-gray-300 px-3 py-2">No</th>
                    <th class="border border-gray-300 px-3 py-2">Kode</th>
                    <th class="border border-gray-300 px-3 py-2">Nama Aduan</th>
                    <th class="border border-gray-300 px-3 py-2">Kategori</th>
                    <th class="border border-gray-300 px-3 py-2">Status</th>
                    <th class="border border-gray-300 px-3 py-2">Tanggal Dibuat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-3 py-2 text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td class="border border-gray-300 px-3 py-2">
                            {{ $item->kode }}
                        </td>
                        <td class="border border-gray-300 px-3 py-2">
                            {{ $item->nama_aduan }}
                        </td>
                        <td class="border border-gray-300 px-3 py-2">
                            {{ $item->category->jenis_kategori ?? '-' }}
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-center">
                            {{ $item->status }}
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-center">
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">
                            Tidak ada data pengaduan di tahun ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <form action="{{ route('laporan.download') }}" method="GET" class="text-right">
            <input type="hidden" name="tahun" value="{{ $tahun }}">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow">
                Download PDF
            </button>
        </form>
    </div>
</body>
</html>
