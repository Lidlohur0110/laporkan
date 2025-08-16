<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LAPORKAN - Riwayat Aduan</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet">
        <!-- Tambahkan Font Awesome CDN di dalam tag <head> -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        <!-- Alpine.js for dropdown functionality -->
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script>
        <link rel="icon" href="{{ asset('image/logo_bulat2revisi.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        {{-- Navbar Style --}}
        <style>
            #navbar {
                top: 0;
                left: 0;
                right: 0;
                transition: background-color 0.3s ease, box-shadow 0.3s ease, padding 0.3s ease;
                min-height: 56px; /* Mengurangi minimal tinggi navbar agar lebih pas */
                height: auto; /* Fleksibel */
                padding-top: 8px;
                padding-bottom: 8px;
            }

            /* Navbar Transparent */
            .bg-transparent {
                background-color: transparent !important;
            }

            /* Navbar saat discroll */
            .bg-indigo-300 {
                background-color: #3a53de !important;
            }

            /* Navbar dengan shadow */
            .shadow-lg {
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }

            /* Mengurangi ruang di atas navbar di mobile */
            body {
                margin-top: 0;
            }

            @media (max-width: 1024px) {
                #navbar {
                    padding-top: 6px;  /* Sedikit lebih kecil */
                    padding-bottom: 6px; /* Agar tidak terlalu besar */
                }
            }

            @media (max-width: 768px) {
                #navbar {
                    padding: 6px 12px;  /* Menyesuaikan padding agar lebih proporsional */
                }

                #navbar .flex {
                    align-items: center; /* Memastikan elemen tetap sejajar */
                }

                /* Menyesuaikan ukuran font untuk mobile */
                .text-lg {
                    font-size: 0.95rem; /* Sedikit lebih kecil */
                }

                .text-xl {
                    font-size: 1rem; /* Ukuran logo lebih proporsional */
                    padding-top: 0.5rem; /* Sedikit padding atas */
                    padding-bottom: 0.5rem;
                }

                /* Mengurangi jarak antar item menu */
                .flex.flex-col.space-y-6 {
                    gap: 10px;
                }

                /* Menu mobile agar lebih rapat */
                #mobile-menu nav a {
                    padding: 8px 14px; /* Padding lebih kecil */
                }

                /* Pastikan tombol hamburger tidak terlalu besar */
                #mobile-menu-button {
                    width: 40px;
                    height: 40px;
                }
            }

            /* Perkecil Ukuran Tombol Profil */
            #navbar button {
                width: 28px;
                height: 28px;
            }

            /* Ukuran Teks Avatar Profil */
            #navbar button span {
                font-size: 0.75rem;
            }

            /* Ukuran Avatar dalam Dropdown tetap */
            #navbar .w-10.h-10 {
                width: 38px;
                height: 38px;
                font-size: 0.9rem;
            }
        </style>
        {{-- animasi navbar --}}
        <style>
            /* Animasi untuk hamburger menu berubah jadi "X" */
            #hamburger-icon div {
                transition: transform 0.3s ease, opacity 0.3s ease;
            }

            #hamburger-icon.open div:nth-child(1) {
                transform: translateY(8px) rotate(45deg);
            }

            #hamburger-icon.open div:nth-child(2) {
                opacity: 0;
            }

            #hamburger-icon.open div:nth-child(3) {
                transform: translateY(-8px) rotate(-45deg);
            }

            /* Animasi munculnya mobile menu */
            #mobile-menu {
                transition: opacity 0.3s ease, transform 0.3s ease;
                opacity: 0;
                transform: scale(0.95);
            }

            #mobile-menu.opacity-100.scale-100 {
                opacity: 1;
                transform: scale(1);
            }
        </style>
    </head>
    <body class="bg-gradient-to-b from-gray-50 to-gray-100 text-gray-800">
        {{-- navbar --}}
        <header class="text-white shadow-md fixed w-full top-0 z-50" style="background-color: #3a53de">
            <div class="w-full mx-auto">
                <div class="flex items-center justify-between py-6 px-8">
                    <!-- Logo -->
                    <div class="flex items-center text-xl font-serif font-bold text-white tracking-wide gap-3">
                        <a href="{{ url('/logo') }}" class="flex items-center gap-2">
                            {{-- <img src="{{ asset('image/logo_bulat2.png') }}" alt="Logo" class="w-8 h-8 sm:w-10 sm:h-10 object-contain" /> --}}
                            <span class="text-white text-lg font-serif font-bold italic tracking-wider hover:text-blue-400 transition duration-300 ease-in-out">
                                LAPORKAN
                            </span>
                        </a>
                    </div>

                    <!-- Menu Button (Mobile) -->
                    <div class="lg:hidden">
                        <button id="mobile-menu-button" class="fixed top-4 right-4 z-50">
                            <!-- Hamburger Icon -->
                            <div id="hamburger-icon" class="w-6 h-6 flex flex-col justify-between items-center space-y-1 transition-all duration-300">
                                <div class="w-full h-1 bg-white rounded-lg"></div>
                                <div class="w-full h-1 bg-white rounded-lg"></div>
                                <div class="w-full h-1 bg-white rounded-lg"></div>
                            </div>
                        </button>
                    </div>

                    <!-- Navbar Links (Desktop) -->
                    <nav class="hidden lg:flex space-x-6 ml-auto">
                        <a href="{{ url('') }}" class="{{ Request::is('/') ? 'text-indigo-400 font-semibold' : 'hover:text-indigo-400' }} transition duration-300">Beranda</a>

                        <a href="{{ url('pengaduan') }}" class="{{ Request::is('pengaduan') ? 'text-indigo-400 font-semibold' : 'hover:text-indigo-400' }} transition duration-300">Pengaduan</a>

                        <a href="{{ url('riwayat_aduan') }}" class="{{ Request::is('riwayat_aduan') ? 'text-indigo-400 font-semibold' : 'hover:text-indigo-400' }} transition duration-300">Riwayat Aduan</a>

                        <a href="{{ url('tentang') }}" class="{{ Request::is('tentang') ? 'text-indigo-400 font-semibold' : 'hover:text-indigo-400' }} transition duration-300">Tentang</a>
                    </nav>
                </div>
            </div>

            <!-- Mobile Menu (Hidden by default) -->
            <div id="mobile-menu" class="lg:hidden fixed inset-0 bg-black bg-opacity-90 hidden transition-all duration-300 ease-in-out z-40">
                {{-- <div class="flex justify-end p-4">
                    <button id="close-mobile-menu" class="text-white text-3xl">×</button>
                </div> --}}
                <div class="flex justify-center items-center h-full">
                    <nav class="flex flex-col space-y-6 text-white text-lg text-center"> <!-- Perkecil ukuran font di mobile -->
                        <span class="text-2xl font-bold italic tracking-wider"> <a
                            href="{{ asset('image/logo.png') }}"
                            class="text-white hover:text-blue-400 transition duration-300 ease-in-out italic tracking-wider"
                            >
                                LAPORKAN
                            </a>
                        </span>
                        <a href="{{ url('') }}" class="{{ Request::is('/') ? 'text-blue-500 font-semibold' : 'hover:text-blue-500' }}">Beranda</a>
                        <a href="{{ url('pengaduan') }}" class="{{ Request::is('pengaduan*') ? 'text-blue-500 font-semibold' : 'hover:text-blue-500' }}">Pengaduan</a>
                        <a href="{{ url('riwayat_aduan') }}" class="{{ Request::is('riwayat_aduan*') ? 'text-blue-500 font-semibold' : 'hover:text-blue-500' }}">Riwayat Aduan</a>
                        <a href="{{ url('tentang') }}" class="{{ Request::is('tentang*') ? 'text-blue-500 font-semibold' : 'hover:text-blue-500' }}">Tentang</a>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Riwayat Aduan -->
        <section class="mt-32 px-4"> <!-- Margin atas diperbesar menjadi mt-32 -->
            <div class="container mx-auto text-center">
                <h2 class="text-4xl font-extrabold tracking-tight text-gray-800 mb-4"> <!-- Margin bawah diperbesar menjadi mb-4 -->
                    Riwayat Aduan
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto"> <!-- Perbaikan width menjadi max-w-2xl agar teks lebih terpusat -->
                    Jelajahi Riwayat Aduan Kecamatan Pekalongan Selatan
                </p>
            </div>
        </section>


        <!-- All Reports -->
        <main class="flex justify-center px-4 mt-16"> <!-- Margin atas diubah dari mt-28 menjadi mt-16 -->
            <div class="w-full max-w-7xl bg-white shadow-xl rounded-xl p-10">
                <section>
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-4">
                        <!-- FORM FILTER -->
                        <form action="{{ route('pencarian2') }}" method="GET" class="flex flex-col md:flex-row gap-4 w-full md:w-auto order-1 md:order-2">
                            {{-- Dropdown Filter --}}
                            <div class="flex items-center border rounded px-2 w-full md:w-auto">
                                <svg class="w-5 h-5 text-gray-500 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                                </svg>
                                <select id="filterSelector" class="border-none outline-none py-2 w-full" onchange="showFilterInput(this.value)">
                                    <option value="">Pilih Filter</option>
                                    <option value="kode">Kode Aduan</option>
                                    <option value="tanggal">Tanggal</option>
                                    <option value="alamat">Lokasi</option>
                                    <option value="isi">Isi Aduan</option>
                                    <option value="status">Status</option>
                                </select>
                            </div>

                            {{-- Input Dinamis --}}
                            <input type="text" name="kode" id="filter_kode" placeholder="Masukkan Kode Aduan" class="hidden border rounded px-3 py-2 w-full md:w-auto" value="{{ $input['kode'] ?? '' }}">
                            <input type="date" name="tanggal" id="filter_tanggal" class="hidden border rounded px-3 py-2 w-full md:w-auto" value="{{ $input['tanggal'] ?? '' }}">
                            <input type="text" name="alamat" id="filter_alamat" placeholder="Masukkan Lokasi" class="hidden border rounded px-3 py-2 w-full md:w-auto" value="{{ $input['alamat'] ?? '' }}">
                            <input type="text" name="isi" id="filter_isi" placeholder="Masukkan Isi Aduan" class="hidden border rounded px-3 py-2 w-full md:w-auto" value="{{ $input['isi'] ?? '' }}">
                            <select name="status" id="filter_status" class="hidden border rounded px-3 py-2 w-full md:w-auto">
                                <option value="">Semua Status</option>
                                <option value="terkirim" {{ isset($input['status']) && $input['status'] == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                                <option value="proses" {{ isset($input['status']) && $input['status'] == 'proses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ isset($input['status']) && $input['status'] == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ isset($input['status']) && $input['status'] == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>

                            {{-- Tombol --}}
                            <div class="flex gap-2 w-full md:w-auto">
                                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded w-full md:w-auto">Cari</button>
                                <a href="{{ route('riwayat_aduan') }}" class="bg-gray-300 text-black px-4 py-2 rounded hover:bg-gray-400 transition w-full md:w-auto">
                                    Reset
                                </a>
                            </div>
                        </form>

                        <!-- TEKS JUMLAH ADUAN -->
                        <h2 class="text-2xl font-bold text-black-600 order-2 md:order-1">
                            Jumlah Aduan
                        </h2>
                    </div>

                    <!-- Info Jumlah -->
                    <p class="text-sm text-gray-500 mb-4">
                        Terdapat <strong class="text-blue-700">{{ $count }}</strong> jumlah aduan
                    </p>

                    <!-- Hasil Pencarian -->
                    @if(request()->anyFilled(['kode', 'tanggal', 'alamat', 'isi', 'status']))
                        @if ($aduan->count())
                            @foreach ($aduan as $item)
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <div class="p-6 flex flex-col md:flex-row gap-6 border-b border-gray-200">
                                        <a href="{{ route('blog', $item->id) }}" class="flex-shrink-0">
                                        @if ($item->bukti && Str::endsWith($item->bukti, ['.jpg', '.jpeg', '.png', '.gif']))
                                            <img src="{{ asset($item->bukti) }}" alt="Aduan" class="w-full md:w-40 h-40 object-cover rounded-md">
                                        @else
                                            <img src="{{ asset('image/logo.png') }}" alt="Fallback Aduan" class="w-full md:w-40 h-40 object-cover rounded-md">
                                        @endif
                                        </a>
                                        <div class="flex-1 space-y-4">
                                            <a href="{{ route('blog', $item->id) }}" class="block">
                                                <div class="space-y-1">
                                                    <h3 class="text-lg font-bold text-blue-700">
                                                        {!! app('App\Http\Controllers\HomeController')->highlight($item->kode, $input['kode'] ?? null) !!}
                                                    </h3>
                                                    <p class="text-sm text-gray-500">{{ $item->created_at }}</p>
                                                </div>
                                                <p class="text-gray-800 leading-relaxed mt-4">
                                                    <strong class="text-blue-500">Lokasi:</strong>
                                                    {!! app('App\Http\Controllers\HomeController')->highlight($item->alamat, $input['alamat'] ?? null) !!}

                                                    {{-- <strong class="text-blue-500">Lokasi:</strong> {{ $item->alamat }}<br> --}}
                                                    <strong class="text-blue-500">Isi Aduan:</strong>
                                                    @php
                                                        $filteredNamaAduan = $item->nama_aduan;
                                                        foreach ($katatidakpantas as $kata) {
                                                            $filteredNamaAduan = str_ireplace($kata, str_repeat('*', strlen($kata)), $filteredNamaAduan);
                                                        }
                                                        $highlightedIsi = app('App\Http\Controllers\HomeController')->highlight($filteredNamaAduan, $input['isi'] ?? null);
                                                    @endphp
                                                    {!! Str::words($highlightedIsi, 8, '...') !!}
                                                </p>
                                            </a>
                                            <div class="flex items-center space-x-4 mt-4">
                                                <span class="{{
                                                    $item->status == 'terkirim' ? 'bg-blue-500' :
                                                    ($item->status == 'proses' ? 'bg-orange-500' :
                                                    ($item->status == 'ditolak' ? 'bg-red-600' :
                                                    ($item->status == 'selesai' ? 'bg-green-500' : 'text-gray-500')))
                                                }} text-white px-3 py-1.5 rounded-full text-sm font-medium text-center cursor-text">
                                                    {{ $item->status }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <!-- Pagination -->
                            <div class="mt-4">
                                {{ $aduan->withQueryString()->links() }}
                            </div>
                        @else
                            <p class="text-gray-900 text-center mt-6">Tidak ada hasil pencarian yang cocok.</p>
                        @endif
                    @else
                        <!-- Daftar Semua Aduan -->
                        @foreach ($aduan as $item)
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                <div class="p-6 flex flex-col md:flex-row gap-6 border-b border-gray-200">
                                    <a href="{{ route('blog', $item->id) }}" class="flex-shrink-0">
                                        @if ($item->bukti && Str::endsWith(mime_content_type(public_path($item->bukti)), ['image/jpeg', 'image/png', 'image/gif']))
                                            <img
                                                src="{{ asset($item->bukti) }}"
                                                alt="Aduan"
                                                class="w-full md:w-40 h-40 object-cover rounded-md"
                                            >
                                        @else
                                            <img
                                                src="{{ asset('image/logo.png') }}"
                                                alt="Fallback Aduan"
                                                class="w-full md:w-40 h-40 object-cover rounded-md"
                                            >
                                        @endif
                                    </a>
                                    <div class="flex-1 space-y-4">
                                        <a href="{{ route('blog', $item->id) }}" class="block">
                                            <div class="space-y-1">
                                                <h3 class="text-lg font-bold text-blue-700">{{ $item->kode }}</h3>
                                                <p class="text-sm text-gray-500">{{ $item->created_at }}</p>
                                            </div>
                                            <p class="text-gray-800 leading-relaxed mt-4">
                                                <strong class="text-blue-500">Lokasi:</strong> {{ $item->alamat }}<br>
                                                <strong class="text-blue-500">Isi Aduan:</strong>
                                                @php
                                                    $filteredNamaAduan = $item->nama_aduan;
                                                    foreach ($katatidakpantas as $kata) {
                                                        $filteredNamaAduan = str_ireplace($kata, str_repeat('*', strlen($kata)), $filteredNamaAduan);
                                                    }
                                                @endphp
                                                {{ Str::words($filteredNamaAduan, 8, '...') }}
                                            </p>
                                        </a>
                                        <div class="flex items-center space-x-4 mt-4">
                                            <span class="{{
                                                    $item->status == 'terkirim' ? 'bg-blue-500' :
                                                    ($item->status == 'proses' ? 'bg-orange-500' :
                                                    ($item->status == 'ditolak' ? 'bg-red-600' :
                                                    ($item->status == 'selesai' ? 'bg-green-500' : 'text-gray-500')))
                                                }} text-white px-3 py-1.5 rounded-full text-sm font-medium text-center cursor-text">
                                                {{ $item->status }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Pagination -->
                        <div class="w-full flex justify-center items-center pagination">
                            {{ $aduan->links() }}
                        </div>
                    @endif
                </section>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-10 mt-16">
            <div class="container mx-auto text-center text-sm">
                &copy; 2025 Riwayat Aduan. Semua hak Dilindungi.
            </div>
        </footer>


        {{-- javascript navbar --}}
        <script>
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const closeMenuButton = document.getElementById('close-mobile-menu');
            const hamburgerIcon = document.getElementById('hamburger-icon');
            const body = document.body;

            let menuOpen = false;

            // Fungsi buka/tutup menu
            function toggleMenu() {
                if (!menuOpen) {
                    mobileMenu.classList.remove('hidden');
                    mobileMenu.classList.add('opacity-100', 'scale-100');

                    // Kunci scroll di background
                    body.style.overflow = 'hidden';
                    body.style.position = 'fixed';
                    body.style.width = '100%';

                    hamburgerIcon.classList.add('open');
                    menuOpen = true;
                } else {
                    closeMenu();
                }
            }

            function closeMenu() {
                mobileMenu.classList.add('hidden');

                // Aktifkan kembali scroll di background
                body.style.overflow = '';
                body.style.position = '';
                body.style.width = '';

                hamburgerIcon.classList.remove('open');
                menuOpen = false;
            }

            mobileMenuButton.addEventListener('click', toggleMenu);
            closeMenuButton.addEventListener('click', closeMenu);

            window.addEventListener('click', (e) => {
                if (!e.target.closest('#mobile-menu-button') && !e.target.closest('#mobile-menu')) {
                    closeMenu();
                }
            });
        </script>
        {{-- js filter --}}
        {{-- Script untuk menampilkan input filter --}}
        <script>
            function showFilterInput(value) {
                // Sembunyikan semua input dulu
                document.getElementById('filter_kode').classList.add('hidden');
                document.getElementById('filter_tanggal').classList.add('hidden');
                document.getElementById('filter_alamat').classList.add('hidden');
                document.getElementById('filter_isi').classList.add('hidden');
                document.getElementById('filter_status').classList.add('hidden');

                // Tampilkan input yang dipilih
                if (value) {
                    document.getElementById('filter_' + value).classList.remove('hidden');
                }
            }

            // Saat load ulang halaman (agar input tetap tampil)
            window.onload = function () {
                const selected = document.getElementById('filterSelector').value;
                if (selected) showFilterInput(selected);
            };
        </script>
    </body>
</html>
