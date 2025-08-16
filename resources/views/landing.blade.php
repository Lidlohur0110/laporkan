<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LAPORKAN - Beranda</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet">
        <link rel="icon" href="{{ asset('image/logo_bulat2revisi.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        <!-- Tambahkan Font Awesome CDN di dalam tag <head> -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        <!-- Alpine.js for dropdown functionality -->
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        {{-- Navbar Style --}}
        <style>
            #navbar {
                top: 0;
                left: 0;
                right: 0;
                transition: background-color 0.3s ease, box-shadow 0.3s ease, padding 0.3s ease;
                min-height: 60px; /* Mengatur minimal tinggi navbar */
                height: auto; /* Agar fleksibel dan tidak terlalu tinggi */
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

            /* Menghilangkan sedikit ruang di atas navbar pada mobile */
            body {
                margin-top: 0;
            }

            @media (max-width: 1024px) {
                /* Menambahkan padding lebih pada navbar untuk mobile */
                #navbar {
                    padding-top: 10px;  /* Sesuaikan sedikit lebih banyak padding atas */
                    padding-bottom: 10px;  /* Sesuaikan padding bawah */
                }
            }

            @media (max-width: 768px) {
                /* Menetapkan flexbox alignment untuk memastikan navbar berada di tengah vertikal */
                #navbar .flex {
                    align-items: center;  /* Menjaga elemen di tengah secara vertikal */
                }

                /* Mengubah ukuran teks pada link di mobile */
                .text-lg {
                    font-size: 1rem;  /* Menurunkan ukuran font menu mobile */
                }

                .text-xl {
                    font-size: 1rem;  /* Menurunkan ukuran font logo */
                }

                .flex.flex-col.space-y-6 {
                    gap: 12px;  /* Mengurangi jarak antar item menu di mobile */
                }

                /* Untuk memperkecil ruang di menu */
                #mobile-menu nav a {
                    padding: 10px 15px;  /* Menambah padding agar lebih clickable */
                }

                /* Menambahkan jarak pada logo agar tidak terlalu ke atas */
                .text-xl {
                    padding-top: 1rem; /* Menambahkan padding vertikal lebih banyak */
                    padding-bottom: 1rem;
                }
            }

            /* Perkecil Ukuran Tombol Profil pada Navbar */
            #navbar button {
                width: 30px;  /* Mengurangi lebar tombol profil */
                height: 30px; /* Mengurangi tinggi tombol profil */
            }

            /* Perkecil Ukuran Teks Avatar Profil */
            #navbar button span {
                font-size: 0.75rem; /* Ukuran font lebih kecil untuk teks avatar */
            }

            /* Ukuran Avatar dalam Dropdown tidak berubah */
            #navbar .w-10.h-10 {
                width: 40px;  /* Ukuran tetap */
                height: 40px; /* Ukuran tetap */
                font-size: 1rem; /* Ukuran font tetap */
            }
            @media (max-width: 768px) {
                /* Memperlebar area biru ke bawah */
                #navbar {
                    padding-top: 16px;   /* Tambah padding atas */
                    padding-bottom: 16px; /* Tambah padding bawah */
                }

                /* Menurunkan posisi logo */
                #navbar .text-xl,
                #navbar .text-lg {
                    padding-top: 8px;
                }

                /* Menurunkan tombol hamburger */
                #mobile-menu-button {
                    top: 20px !important; /* Ubah dari top-4 (1rem / 16px) ke lebih bawah */
                }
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
        {{-- navbar-mobile-profil --}}
        <style>
            @media (max-width: 768px) {
                /* Kontainer utama */
                .mobile-container {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    text-align: center;
                    width: 100%;
                }

                /* Input pencarian dengan ikon di dalamnya */
                .mobile-search {
                    position: relative;
                    width: 90%;
                    max-width: 300px;
                    margin-top: 1rem;
                }

                .mobile-search input {
                    width: 100%;
                    padding: 10px 40px 10px 15px; /* Beri ruang untuk ikon */
                    border-radius: 20px;
                    border: 1px solid #ccc;
                    text-align: left; /* Rata kiri */
                    font-size: 16px;
                    background-color: white; /* Pastikan background tetap terlihat */
                    color: black; /* Pastikan teks terlihat */
                }

                .mobile-search input::placeholder {
                    color: #999;
                }

                .mobile-search button {
                    position: absolute;
                    right: 10px;
                    top: 50%;
                    transform: translateY(-50%);
                    background: none;
                    border: none;
                    cursor: pointer;
                    font-size: 16px;
                }

                /* Menu Navigasi */
                .mobile-nav {
                    margin-top: 1rem;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 10px;
                }

                /* Dropdown Profil */
                .mobile-profile {
                    position: relative;
                    margin-top: 1rem;
                    width: 90%;
                    max-width: 300px;
                    text-align: center;
                }

                .mobile-profile button {
                    padding: 10px 15px;
                    border-radius: 20px;
                    background-color: #3b82f6;
                    color: white;
                    font-weight: bold;
                    width: 100%;
                }

                .mobile-profile-dropdown {
                    display: none;
                    position: absolute;
                    top: 100%;
                    left: 50%;
                    transform: translateX(-50%);
                    width: 100%;
                    max-width: 300px;
                    background: white;
                    border-radius: 10px;
                    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
                    padding: 10px;
                    z-index: 100;
                    text-align: center;
                }

                .mobile-profile.active .mobile-profile-dropdown {
                    display: block;
                }

                .mobile-profile-dropdown a,
                .mobile-profile-dropdown button {
                    display: block;
                    padding: 8px;
                    text-decoration: none;
                    color: black;
                    border: none;
                    background: none;
                    width: 100%;
                    text-align: center;
                }

                .mobile-profile-dropdown button {
                    font-weight: bold;
                }
            }
        </style>
    </head>

    <body class="font-sans antialiased bg-gray-50 text-gray-800">
        @include('components.notifikasi-login-logout')

        {{-- navbar --}}
        <header id="navbar" class="bg-transparent text-white fixed w-full top-0 z-50 transition-all duration-300 ease-in-out">
            <div class=" mx-auto px-4 sm:px-6" style="width: 95%">
                <div class="flex items-center justify-between py-2 md:py-4"> <!-- Pastikan padding navbar cukup untuk posisi yang tepat -->
                    <!-- Logo -->
                    <div class="flex items-center gap-2">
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
                        {{-- <button id="mobile-menu-button" class="text-white focus:outline-none"> --}}
                            <!-- Hamburger Icon -->
                            <div id="hamburger-icon" class="w-6 h-6 flex flex-col justify-between items-center space-y-1 transition-all duration-300 ease-in-out">
                                <div class="w-full h-1 bg-white rounded-lg"></div>
                                <div class="w-full h-1 bg-white rounded-lg"></div>
                                <div class="w-full h-1 bg-white rounded-lg"></div>
                            </div>
                        </button>
                    </div>

                    <!-- Navbar Links -->
                    <nav class="hidden lg:flex items-center w-full">
                        <div class="flex justify-center flex-grow space-x-6">
                            <a href="{{ url('') }}" class="{{ Request::is('/') ? 'text-indigo-400 font-semibold' : 'hover:text-indigo-400' }} transition duration-300">Beranda</a>

                            <a href="{{ url('pengaduan') }}" class="{{ Request::is('pengaduan') ? 'text-indigo-400 font-semibold' : 'hover:text-indigo-400' }} transition duration-300">Pengaduan</a>

                            <a href="{{ url('riwayat_aduan') }}" class="{{ Request::is('riwayat_aduan') ? 'text-indigo-400 font-semibold' : 'hover:text-indigo-400' }} transition duration-300">Riwayat Aduan</a>

                            <a href="{{ url('tentang') }}" class="{{ Request::is('tentang') ? 'text-indigo-400 font-semibold' : 'hover:text-indigo-400' }} transition duration-300">Tentang</a>

                        </div>

                        <!-- Combined Search and Profile -->
                        <div class="flex items-center space-x-4 ml-6">
                            <!-- Search Bar -->
                            <form action="{{ route('cari') }}" method="GET" class="relative flex items-center mt-2 w-44">
                                <input
                                    type="text"
                                    name="query"
                                    placeholder="Masukkan Kode"
                                    class="w-full py-2 pl-4 pr-10 text-gray-800 bg-white border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
                                />
                                <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-blue-500">
                                    <i class="fas fa-search text-lg"></i>
                                </button>
                            </form>


                            <!-- Profil Dropdown di Paling Samping -->
                            @if (Auth::check())
                                <div x-data="{ open: false }" class="relative ml-auto">
                                    <!-- Tombol Profil -->
                                    <button @click="open = !open" class="inline-flex items-center px-4 py-3 border border-transparent text-sm justify-center leading-4 font-medium rounded-full bg-blue-500 text-white focus:outline-none transition ease-in-out  duration-150" style="width: 30px; height: 30px;">
                                        <span class="font-bold text-lg uppercase">{{ substr(Auth::user()->name, 0, 1) }}{{ explode(' ', Auth::user()->name)[1][0] ?? '' }}</span>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100 transform"
                                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75 transform"
                                        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                        class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                                        <!-- Header -->
                                        <div class="px-4 py-3 border-b">
                                            <div class="flex items-center">
                                                <div class="inline-flex items-center px-4 py-3 border border-transparent text-sm justify-center leading-4 font-medium rounded-full bg-blue-500 text-white focus:outline-none transition ease-in-out  duration-150" style="width: 30px; height: 30px;">
                                                    {{ substr(Auth::user()->name, 0, 1) }}{{ explode(' ', Auth::user()->name)[1][0] ?? '' }}
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-sm font-medium text-gray-700">{{ Auth::user()->name ?? 'Nama Pengguna' }}</p>
                                                    <p class="text-xs text-gray-500">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Menu Options -->
                                        <div class="py-1">
                                            <a href="{{ url('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center space-x-2">
                                                <i class="fas fa-home text-gray-500"></i>
                                                <span>Dashboard</span>
                                            </a>
                                            <a href="{{ url('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center space-x-2">
                                                <i class="fas fa-user-circle text-gray-500"></i>
                                                <span>Profil</span>
                                            </a>
                                        </div>

                                        <!-- Divider -->
                                        <div class="border-t"></div>
                                            <!-- Logout -->
                                            <div>
                                                <form method="POST" action="{{ route('logout') }}" class="block text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                                                    @csrf
                                                    <button type="submit" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center space-x-2">
                                                        <i class="fas fa-sign-out-alt text-gray-500"></i>
                                                        <span>Keluar</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </nav>
                </div>
            </div>
            <!-- Mobile Menu (Hidden by default) -->
            <div id="mobile-menu" class="lg:hidden fixed inset-0 bg-black bg-opacity-90 hidden transition-all duration-300 ease-in-out z-40 overflow-y-auto">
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
                        <!-- Mobile Search (pindah ke bawah LAPORKAN) -->
                        <div class="mobile-search">
                            <form action="{{ route('cari') }}" method="GET" class="flex items-center bg-white rounded-full overflow-hidden shadow-md max-w-xs mx-auto">
                                <input type="text" name="query" placeholder="Masukkan Kode" class="flex-1 px-3 py-2 text-sm text-black focus:outline-none" />
                                <button type="submit">🔍</button>
                            </form>
                        </div>
                        <a href="{{ url('') }}" class="{{ Request::is('/') ? 'text-blue-500 font-semibold' : 'hover:text-blue-500' }}">Beranda</a>
                        <a href="{{ url('pengaduan') }}" class="{{ Request::is('pengaduan*') ? 'text-blue-500 font-semibold' : 'hover:text-blue-500' }}">Pengaduan</a>
                        <a href="{{ url('riwayat_aduan') }}" class="{{ Request::is('riwayat_aduan*') ? 'text-blue-500 font-semibold' : 'hover:text-blue-500' }}">Riwayat Aduan</a>
                        <a href="{{ url('tentang') }}" class="{{ Request::is('tentang*') ? 'text-blue-500 font-semibold' : 'hover:text-blue-500' }}">Tentang</a>

                        <!-- Profil di Mobile -->
                        @if (Auth::check())
                            <div class="mt-6 flex items-center space-x-4">
                                <div class="w-12 h-12 flex items-center justify-center bg-blue-500 text-white rounded-full text-lg font-bold uppercase">
                                    {{ substr(Auth::user()->name, 0, 1) }}{{ explode(' ', Auth::user()->name)[1][0] ?? '' }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-300">{{ Auth::user()->name ?? 'Nama Pengguna' }}</p>
                                    <p class="text-xs text-gray-400">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                                </div>
                            </div>
                            <div class="mt-4 flex space-x-6 text-sm font-semibold items-center">
                                <a href="{{ url('dashboard') }}" class="text-white hover:text-blue-500 transition-all duration-300">Dashboard</a>
                                <a href="{{ url('profile') }}" class="text-white hover:text-blue-500 transition-all duration-300">Profil</a>
                                <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="text-white hover:text-blue-500 transition-all duration-300 inline-block align-middle">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        @endif
                    </nav>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section id="hero" class="relative w-full h-screen">
            <!-- Carousel Background Images -->
            <div id="hero-carousel" class="absolute inset-0 w-full h-full overflow-hidden">
                <!-- Slide 1 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100">
                    <img src="{{ asset('image/kecamatan.jpg') }}" alt="Slide 1" class="w-full h-full object-cover">
                </div>
                <!-- Slide 2 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0">
                    <img src="{{ asset('image/kecamatan5.jpg') }}" alt="Slide 2" class="w-full h-full object-cover">
                </div>
                <!-- Slide 3 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0">
                    <img src="{{ asset('image/kecamatan4.jpg') }}" alt="Slide 3" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Overlay on top of the carousel -->
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <!-- Content Inside Hero Section -->
            <div class="absolute inset-0 flex flex-col items-center justify-center text-white z-10 px-6 sm:px-8 space-y-6">
                <h1 class="text-4xl sm:text-5xl font-bold text-center mb-4 leading-tight sm:leading-snug">
                    Selamat Datang di Laporkan
                </h1>
                <p class="text-lg sm:text-xl max-w-2xl text-center mb-6 opacity-80">
                    Temukan solusi untuk mengatasi permasalahan anda di kecamatan pekalongan selatan dengan adukan permasalahan anda sekarang
                </p>
                <a href="pengaduan" class="px-8 py-3 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 transition transform hover:scale-105">
                    Adukan Sekarang
                </a>
            </div>
        </section>


        <!-- Tentang Kami -->
        <section id="features" class="py-16 px-6 bg-gradient-to-r from-indigo-100 via-purple-100 to-indigo-200">
            <div class="container mx-auto text-center px-6 sm:px-8">
                <!-- Title with animation and decorative line -->
                <h2 class="text-3xl sm:text-4xl font-semibold text-gray-800 mb-4 transform hover:scale-105 transition-all duration-300 ease-in-out">Tentang Kami</h2>
                <p class="text-lg text-gray-600 mb-12">Lihat informasi lebih lanjut tentang kami</p>

                <!-- Decorative line -->
                <div class="mb-12 mx-auto w-24 h-1 bg-gradient-to-r from-indigo-600 to-purple-600"></div>


                <!-- Feature Grid -->
                <div class="mt-12 flex justify-center">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-4xl">
                        <!-- Feature: Visi -->
                        <div class="bg-white p-6 rounded-3xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <div class="flex justify-center mb-4">
                                <div class="w-16 h-16 bg-orange-500 rounded-full overflow-hidden shadow-md flex items-center justify-center">
                                    <img src="{{ asset('image/SDGS VISI.png') }}" alt="Ikon Visi" class="w-full h-full object-cover" />
                                </div>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Visi</h3>
                            <p class="text-gray-600 text-sm text-center">Mewujudkan Kota Pekalongan yang Lebih Sejahtera, Mandiri dan Religius</p>
                        </div>

                        <!-- Feature: Misi -->
                        <div class="bg-white p-6 rounded-3xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <div class="flex justify-center mb-4">
                                <div class="w-16 h-16 bg-orange-500 rounded-full overflow-hidden shadow-md flex items-center justify-center">
                                    <img src="{{ asset('image/SDGS MISI.png') }}" alt="Ikon Visi" class="w-full h-full object-cover" />
                                </div>

                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Misi</h3>
                            <p class="text-gray-600 text-sm text-center">Mewujudkan Sarana dan Prasarana Perkotaan Berdasarkan Prinsip Pembangunan Kota Yang Berkelanjutan</p>
                        </div>

                    </div>
                </div>


                <!-- Tombol Lihat Selengkapnya -->
                <div class="text-center mt-12">
                    <a href="{{ url('/tentang#Definisi-visi-misi') }}" class="inline-block bg-blue-600 text-white py-3 px-6 rounded-full text-lg shadow-lg hover:bg-blue-700 transition duration-300 transform hover:scale-105 w-full sm:w-auto">
                        Lihat Selengkapnya
                    </a>
                </div>
            </div>
        </section>

        <!-- Panggilan Darurat Section -->
        <section id="panggilan-darurat" class="py-16 px-6 bg-gray-100">
            <div class="max-w-5xl mx-auto text-center px-6 sm:px-8">
                <!-- Judul -->
                <h2 class="text-3xl sm:text-4xl font-semibold text-gray-800 mb-4 transform hover:scale-105 transition-all duration-300 ease-in-out">
                    Panggilan Darurat
                </h2>
                <p class="text-base sm:text-lg text-gray-600 mb-8">
                    Jika Anda berada dalam situasi gawat darurat, segera hubungi nomor di bawah ini atau akses layanan darurat melalui tautan resmi.
                </p>

                <!-- Garis dekoratif -->
                <div class="mb-10 mx-auto w-24 h-1 bg-gradient-to-r from-indigo-600 to-purple-600"></div>

                <!-- Konten Dua Box -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Box Nomor Darurat -->
                    <div class="bg-white rounded-3xl shadow-lg hover:shadow-xl p-6 transition-all transform hover:scale-105 border-t-4 border-red-500">
                        <div class="flex items-center justify-center mb-4">
                            <div class="w-14 h-14 bg-red-500 rounded-full flex items-center justify-center shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Nomor Darurat: <span class="text-red-600">112</span></h3>
                        <p class="text-sm text-gray-600">Layanan tanggap darurat 24 jam untuk kondisi gawat seperti kebakaran, medis, dan bencana.</p>
                    </div>

                    <!-- Box Link Layanan Online -->
                    <div class="bg-white rounded-3xl shadow-lg hover:shadow-xl p-6 transition-all transform hover:scale-105 border-t-4 border-blue-500">
                        <div class="flex items-center justify-center mb-4">
                            <div class="w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 21a4 4 0 01-2.828-1.172L4 13.828a4 4 0 010-5.656L7.343 4a4 4 0 015.657 0l6.001 6a4 4 0 010 5.656L13.828 21z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Layanan Darurat Online</h3>
                        <p class="text-sm text-gray-600 mb-4">Klik link berikut untuk mengakses bantuan langsung melalui website resmi kota pekalongan.</p>
                        <a href="https://portal.pekalongankota.go.id/front/site/telepon" target="_blank" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-full transition duration-300 transform hover:scale-105">
                            Buka Layanan Darurat
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Jenis Layanan Section -->
        <section id="achievements" class="py-12 bg-gray-100">
            <div class="max-w-5xl mx-auto text-center px-6 sm:px-8">
                <h2 class="text-3xl sm:text-4xl font-semibold text-gray-800 mb-4 transform hover:scale-105 transition-all duration-300 ease-in-out">
                    Jenis Layanan
                </h2>
                <p class="text-base sm:text-lg text-gray-600 mb-8 sm:mb-12">Informasi Jenis Layanan yang ada di Laporkan</p>

                <!-- Dekorasi garis pembatas -->
                <div class="mb-8 mx-auto w-20 sm:w-24 h-1 bg-gradient-to-r from-indigo-600 to-purple-600"></div>
                    <!-- Kontainer Isi -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Elemen 1 -->
                        <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8 bg-gradient-to-r from-pink-500 to-red-500 text-white shadow-lg hover:shadow-2xl rounded-lg p-6 transition-all duration-300 transform hover:scale-105">
                            <div class="w-full md:w-1/2 h-52 relative rounded-lg overflow-hidden">
                                <img src="{{ asset('image/SDGS PPM.png') }}" alt="Layanan Unggulan" class="w-full h-full object-cover">
                            </div>
                            <div class="text-left md:w-1/2">
                                <h3 class="text-2xl font-bold mb-4">PPM</h3>
                                <p class="leading-relaxed">
                                    Pembangunan dan Pemberdayaan Masyarakat
                                </p>
                            </div>
                        </div>

                        <!-- Elemen 2 -->
                        <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8 bg-gradient-to-r from-indigo-500 to-blue-500 text-white shadow-lg hover:shadow-2xl rounded-lg p-6 transition-all duration-300 transform hover:scale-105">
                            <div class="w-full md:w-1/2 h-52 relative rounded-lg overflow-hidden">
                                <img src="{{ asset('image/SDGS RENVAL.png') }}" alt="Inovasi Teknologi" class="w-full h-full object-cover">
                            </div>
                            <div class="text-left md:w-1/2">
                                <h3 class="text-2xl font-bold mb-4">RENVAL</h3>
                                <p class="leading-relaxed">
                                    Perencanaan, Evaluasi dan Pelaporan
                                </p>
                            </div>
                        </div>

                            <!-- Elemen 3 -->
                        <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8 bg-green-500 text-white shadow-lg hover:shadow-2xl rounded-lg p-6 transition-all duration-300 transform hover:scale-105">
                            <div class="w-full md:w-1/2 h-52 relative rounded-lg overflow-hidden">
                                <img src="{{ asset('image/SDGS PEMTRANTIB.png') }}" alt="Kolaborasi Global" class="w-full h-full object-cover">
                            </div>
                            <div class="text-left md:w-1/2">
                                <h3 class="text-2xl font-bold mb-4">PEMTRANTIB</h3>
                                <p class="leading-relaxed">
                                    Pemerintah, Ketentraman dan Ketertiban
                                </p>
                            </div>
                        </div>


                        <!-- Elemen 4 -->
                        <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8 bg-gradient-to-r from-pink-700 to-pink-600 text-white shadow-lg hover:shadow-2xl rounded-lg p-6 transition-all duration-300 transform hover:scale-105">
                            <div class="w-full md:w-1/2 h-52 relative rounded-lg overflow-hidden">
                                <img src="{{ asset('image/SDGS UMPEG.png') }}" alt="Komitmen Masa Depan" class="w-full h-full object-cover">
                            </div>
                            <div class="text-left md:w-1/2">
                                <h3 class="text-2xl font-bold mb-4">UMPEG</h3>
                                <p class="leading-relaxed">
                                    Umum dan Kepegawaian
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Link Lihat Selengkapnya -->
                    <div class="text-center mt-8 sm:mt-12">
                        <a href="{{ url('/tentang#pengenalan-layanan') }}" class="inline-block bg-blue-600 text-white py-3 px-6 sm:px-8 rounded-full text-lg shadow-lg hover:bg-blue-700 transition duration-300 transform hover:scale-105 w-full sm:w-auto">
                            Lihat Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Section -->
        <section id="blog" class="py-20 px-6 bg-gray-100">
            <div class="container mx-auto text-center px-6 sm:px-8">
                <!-- Title with animation and decorative line -->
                <h2 class="text-3xl sm:text-4xl font-semibold text-gray-800 mb-4 transform hover:scale-105 transition-all duration-300 ease-in-out">
                    Riwayat Aduan Masyarakat Kecamatan Pekalongan Selatan
                </h2>
                <p class="text-lg text-gray-600 mb-12">Temukan riwayat aduan terbaru di website kami</p>

                <!-- Decorative line -->
                <div class="mb-12 mx-auto w-24 h-1 bg-gradient-to-r from-indigo-600 to-purple-600"></div>

                <!-- Grid Blog Posts -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                    @foreach ($pengaduan as $item)
                        @php

                            // Filter kata tidak pantas
                            $filteredNamaAduan = $item->nama_aduan;
                            foreach ($katatidakpantas as $kata) {
                                $filteredNamaAduan = str_ireplace($kata, str_repeat('*', strlen($kata)), $filteredNamaAduan);
                            }

                            // Cek apakah file bukti adalah gambar
                            $buktiPath = public_path($item->bukti);
                            $isImage = file_exists($buktiPath) && Str::contains(mime_content_type($buktiPath), ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
                            $gambar = $isImage ? asset($item->bukti) : asset('image/logo.png');
                        @endphp

                        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 hover:shadow-2xl transition-all duration-300 ease-in-out">
                            <img src="{{ $gambar }}" alt="Blog Image" class="w-full h-48 object-cover">
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-4">{{ $item->kode }}</h3>
                                <p class="text-gray-600 text-sm mb-6">{{ $filteredNamaAduan }}</p>
                                <a href="{{ route('blog', $item->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    Lihat Selengkapnya &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>



                <!-- Tombol Lihat Selengkapnya Blog -->
                <div class="text-center mt-12">
                    <a href="{{ url('riwayat_aduan') }}" class="inline-block bg-blue-600 text-white py-3 px-6 rounded-full text-lg shadow-lg hover:bg-blue-700 transition duration-300 transform hover:scale-105 w-full sm:w-auto">
                        Lihat Selengkapnya
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer Section -->
        <footer class="bg-gray-900 text-white py-16">
            <div class="container mx-auto px-6 sm:px-8">
                <div class="flex flex-col lg:flex-row justify-between gap-12">
                    <!-- Perusahaan - Judul Besar dengan Tampilan Menarik -->
                    <div class="mb-4">
                        <div class="flex items-center justify-center space-x-4 mt-3">
                            <!-- Logo -->
                            <img src="{{ asset('image/laporkan_logo2.png') }}" alt="Logo Perusahaan" class="h-32 w-auto mb-4">
                        </div>
                        <h2 class="text-3xl text-center font-serif font-bold text-transparent italic bg-clip-text bg-gradient-to-r from-blue-400 to-purple-500">
                            LAPORKAN
                        </h2>
                        <p class="text-xs text-center text-white mt-2 whitespace-normal">
                            Laporan Pengaduan Warga Kecamatan Pekalongan Selatan
                        </p>
                    </div>

                    <!-- Navigasi -->
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-200 mb-4">Navigasi</h4>
                        <ul class="space-y-2">
                            <li><a href="{{ url('') }}" class="text-gray-400 hover:text-blue-400">Beranda</a></li>
                            <li><a href="{{ url('pengaduan') }}" class="text-gray-400 hover:text-blue-400">Pengaduan</a></li>
                            <li><a href="{{ url('riwayat_aduan') }}" class="text-gray-400 hover:text-blue-400">Riwayat Aduan</a></li>
                            <li><a href="{{ url('tentang') }}" class="text-gray-400 hover:text-blue-400">Tentang</a></li>
                        </ul>
                    </div>

                    <!-- Kontak -->
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-200 mb-4">Kontak</h4>
                        <ul class="space-y-2">
                            <li><a href="mailto:info@perusahaan.com" class="text-gray-400 hover:text-blue-400">selatankecamatanpkl@gmail.com</a></li>
                            <li><a href="tel:+621234567890" class="text-gray-400 hover:text-blue-400">( 0285 ) 426816</a></li>
                            <div class="w-full md:w-[400px] max-w-full h-64 md:h-[300px] mt-4 rounded overflow-hidden">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.6884786477212!2d109.6771436747571!3d-6.9277900930720016!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7023f63ef6efe3%3A0x39d60910281eced2!2sKantor%20Kecamatan%20Pekalongan%20Selatan!5e0!3m2!1sid!2sid!4v1746283435451!5m2!1sid!2sid"
                                    class="w-full h-full border-0"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>

                        </ul>
                    </div>

                    <!-- Layanan Kami -->
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-200 mb-4">Kecamatan Pekalongan Selatan</h4>
                        <p class="text-sm text-gray-400 mb-4">Kunjungi Website Resmi Kecamatan Pekalongan Selatan Mengenai Informasi Lainnya</p>
                        <a href="https://kec-selatan.pekalongankota.go.id/" class="text-blue-400 hover:text-blue-300">Lihat Selengkapnya &rarr;</a>
                    </div>
                </div>

                <!-- Ikuti Kami (Media Sosial) -->
                <!-- Ikuti Kami (Media Sosial) -->
                <div class="mt-12 text-center">
                    <h4 class="text-xl font-semibold text-gray-200 mb-4">Ikuti Kami</h4>
                    <div class="flex justify-center space-x-6">
                        <!-- Ikon Facebook -->
                        <a href="https://www.facebook.com/kec.selatanpkl?mibextid=rS40aB7S9Ucbxw6v" class="text-gray-400 hover:text-blue-500">
                            <i class="fab fa-facebook-f text-2xl"></i> <!-- Ikon Facebook -->
                        </a>
                        <!-- Ikon Twitter -->
                        <a href="https://x.com/kecselatan_pkl?t=Hc06Mwu3eAV52jLj7PErRw&s=09" class="text-gray-400 hover:text-blue-500">
                            <i class="fab fa-twitter text-2xl"></i> <!-- Ikon Twitter -->
                        </a>
                        <!-- Ikon Instagram -->
                        <a href="https://www.instagram.com/kecselatanpkl?igsh=MWpvM2N4ejl2MWh2YQ==" class="text-gray-400 hover:text-pink-500">
                            <i class="fab fa-instagram text-2xl"></i> <!-- Ikon Instagram -->
                        </a>
                        {{-- <!-- Ikon YouTube -->
                        <a href="#" class="text-gray-400 hover:text-red-500">
                            <i class="fab fa-youtube text-2xl"></i> <!-- Ikon YouTube -->
                        </a> --}}
                    </div>
                </div>

                <!-- Footer Bottom -->
                <div class="mt-12 border-t border-gray-700 pt-6 text-center">
                    <p class="text-sm text-gray-400">&copy; 2025 Laporkan. Semua Hak Dilindungi.</p>
                    <p class="text-sm text-gray-400">Jl. HOS. Cokroaminoto No. 353 Kota Pekalongan Kode Pos 51135 | Email: selatankecamatanpkl@gmail.com</p>
                </div>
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

            // Function to handle navbar background on scroll
            window.addEventListener('scroll', () => {
                const navbar = document.getElementById('navbar');
                if (window.scrollY > 0) {
                    navbar.classList.remove('bg-transparent');
                    navbar.classList.add('bg-indigo-300', 'shadow-lg', 'py-2');
                } else {
                    navbar.classList.remove('bg-indigo-300', 'shadow-lg', 'py-2');
                    navbar.classList.add('bg-transparent');
                }
            });

            // Open mobile menu with animation
            mobileMenuButton.addEventListener('click', () => {
                if (!menuOpen) {
                    mobileMenu.classList.remove('hidden');
                    mobileMenu.classList.add('opacity-100', 'scale-100');
                    body.classList.add('overflow-hidden'); // Mencegah scroll

                    // Animasi hamburger menu jadi "X"
                    hamburgerIcon.classList.add('open');

                    menuOpen = true;
                } else {
                    closeMenu();
                }
            });

            // Close mobile menu function
            function closeMenu() {
                mobileMenu.classList.remove('opacity-100', 'scale-100');
                mobileMenu.classList.add('hidden');
                body.classList.remove('overflow-hidden'); // Mengembalikan scroll

                // Animasi kembali ke hamburger icon
                hamburgerIcon.classList.remove('open');

                menuOpen = false;
            }

            // Close menu when clicking on "×"
            closeMenuButton.addEventListener('click', closeMenu);

            // Close menu when clicking outside
            window.addEventListener('click', (e) => {
                if (!e.target.closest('#mobile-menu-button') && !e.target.closest('#mobile-menu')) {
                    closeMenu();
                }
            });
        </script>

        <!-- Javascript carousel hero section -->
        <script>
            let currentIndex = 0;
            const slides = document.querySelectorAll('.hero-slide');
            const totalSlides = slides.length;

            function changeSlide() {
                // Hide the current slide
                slides[currentIndex].classList.remove('opacity-100');
                slides[currentIndex].classList.add('opacity-0');

                // Move to the next slide
                currentIndex = (currentIndex + 1) % totalSlides;

                // Show the next slide
                slides[currentIndex].classList.remove('opacity-0');
                slides[currentIndex].classList.add('opacity-100');
            }

            // Change slide every 4 seconds
            setInterval(changeSlide, 4000);
        </script>

        {{-- Javascript dropdown profil --}}
        <script>
            function toggleDropdown() {
                document.querySelector('.mobile-profile').classList.toggle('active');
            }
        </script>

        <!-- Script untuk Toggle Mobile Menu -->
        <script>
            document.getElementById("close-mobile-menu").addEventListener("click", function() {
                document.getElementById("mobile-menu").classList.add("opacity-0", "translate-x-full");
            });

            document.getElementById("mobile-menu").addEventListener("click", function(event) {
                if (event.target === this) {
                    this.classList.add("opacity-0", "translate-x-full");
                }
            });
        </script>
    </body>
</html>
