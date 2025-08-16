<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAPORKAN</title>
    <style>
        /* Google Font */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            text-align: center;
        }

        h2 {
            color: #333;
            font-weight: 600;
        }

        p {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
        }

        .kode {
            font-size: 22px;
            font-weight: bold;
            color: #d9534f;
            background-color: #f8d7da;
            padding: 10px;
            border-radius: 5px;
            display: inline-block;
            margin: 10px 0;
        }

        .btn {
            background-color: #28a745;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 14px;
            display: inline-block;
            margin-top: 10px;
        }

        .btn:hover {
            background-color: #218838;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Halo, {{ $nama }}!</h2>
        <p>Terima kasih atas partisipasi anda dalam membangun <strong>Kecamatan Pekalongan Selatan</strong> menjadi lebih baik.</p>

        <p>Berikut adalah kode pengaduan Anda:</p>
        <div class="kode">Kode: {{ $kode }}</div>

        <p>Gunakan kode ini untuk memantau status pengaduan Anda.</p>

        <a href="{{ url('/cari?query=' . $kode) }}" class="btn">Cek Status Pengaduan</a>

        <p class="footer">Salam, <br><strong>TIM LAPORKAN</strong></p>
    </div>
</body>
</html>


{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <title>Kode Pengaduan Anda</title>
</head>
<body>
    <h2>Halo, {{ $nama }}!</h2>
    <p>Terima kasih atas partisipasi anda dalam membangun kecamatan pekalongan selatan menjadi lebih baik. Berikut adalah kode pengaduan Anda:</p>

    <h3><strong>Kode: {{ $kode }}</strong></h3>

    <p>Gunakan kode ini untuk memantau status pengaduan Anda.</p>

    <p>Salam, <br>Tim LAPORKAN</p>
</body>
</html> --}}
