<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#ffffff">
        <title>LAPORKAN - Tentang</title>
        @vite('resources/css/app.css')
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        <link rel="icon" href="{{ asset('image/logo_bulat2revisi.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        <!-- Alpine.js for dropdown functionality -->
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script>

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>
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
        {{-- style bawaan hp --}}
        <style>
            html {
                background-color: #ffffff !important;
            }
            body {
                background-color: #ffffff !important;
                padding-bottom: env(safe-area-inset-bottom); /* adaptasi ke layar HP penuh */
            }
        </style>
    </head>
    <body class=" overflow-x-hidden bg-indigo-300 text-gray-800">
        {{-- navbar --}}
        <header class=" text-white shadow-md fixed w-full top-0 z-50" style="background-color: #3a53de">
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
                            <div id="hamburger-icon" class="w-6 h-6 flex flex-col justify-between items-center space-y-1 transition-all duration-300 ease-in-out">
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
            <div id="mobile-menu" class="lg:hidden fixed inset-0 bg-black bg-opacity-90 hidden transition-all duration-300 ease-in-out z-40 overflow-y-auto">
                {{-- <div class="flex justify-end p-4">
                    <button id="close-mobile-menu" class="text-white text-3xl">×</button>
                </div> --}}
                <div class="flex justify-center items-center h-full">
                    <nav class="flex flex-col space-y-6 text-white text-lg text-center">
                        <span class="text-2xl font-bold italic tracking-wider">
                            <a href="{{ asset('image/laporkan.png') }}" class="text-white hover:text-blue-400 transition duration-300 ease-in-out italic tracking-wider">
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

        <!-- Hero Section -->
        <section id="about" class="relative bg-gradient-to-r from-blue-600 via-blue-500 to-blue-400 py-48 md:py-64 px-4 md:px-12">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16 items-center">
                <!-- Teks -->
                <div class="space-y-6 text-white text-center md:text-left">
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight tracking-wide">
                        <span class="text-yellow-400">Apa Itu LAPORKAN?</span>
                    </h1>
                    <p class="text-base md:text-lg text-gray-100">
                        Laporan Pengaduan Warga Kecamatan Pekalongan Selatan
                    </p>
                    <div class="flex justify-center md:justify-start gap-4">
                        <a href="#Definisi-visi-misi" class="inline-block px-6 py-3 bg-yellow-400 text-blue-800 rounded-full text-sm font-semibold shadow-lg hover:bg-yellow-500 hover:shadow-xl transition duration-300">
                            Lihat Selengkapnya
                        </a>
                    </div>
                </div>
                <!-- Gambar -->
                <div class="relative flex justify-center md:justify-end">
                    <img src="{{ asset('image/PENGADUAN.png') }}" alt="Gambar Perusahaan" class="object-cover rounded-xl shadow-2xl opacity-90 w-full max-w-md md:max-w-full">
                </div>
            </div>
        </section>

        <!-- Definisi,Visi & Misi -->
        <section id="Definisi-visi-misi" class="scroll-mt-24 py-24 bg-gradient-to-b from-blue-50 to-indigo-100">
            <div class="max-w-7xl mx-auto px-6">
                <!-- Judul -->
                <h3 class="text-4xl font-extrabold text-gray-900 tracking-wide mb-10 text-center max-w-4xl mx-auto">
                    Visi & Misi
                </h3>

                <!-- Deskripsi -->
                <p class="text-lg text-gray-700 font-light mb-20 text-center max-w-4xl mx-auto">
                    Dengan visi dan misi yang jelas, kami berkomitmen untuk meningkatkan pelayanan publik dan membangun komunikasi yang lebih efektif antara masyarakat dan pemerintah Kecamatan Pekalongan Selatan.
                </p>

                <!-- Kontainer Isi -->
                <div class="space-y-40">
                    <!-- Misi -->
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-16">
                        <!-- Gambar -->
                        <div class="w-full md:w-2/5">
                            <div class="relative w-full h-60 md:h-80 rounded-xl overflow-hidden">
                                <img src="{{ asset('image/SDGS VISI.png') }}" alt="Visi Kami" class="object-cover w-full h-full">
                            </div>
                        </div>
                        <!-- Konten -->
                        <div class="flex-1 text-left md:pl-16">
                            <h4 class="text-3xl font-bold text-gray-900 mb-6">Visi</h4>
                            <p class="text-lg text-gray-700 leading-relaxed">
                                Mewujudkan Kota Pekalongan yang Lebih Sejahtera, Mandiri dan Religius
                                Untuk mewujudkan visi tersebut di atas, RPJMD (Rencana PEmbanguann Jangka Menengah) maka dirumuskan 7 (tujuh) misi yang
                                akan menjadi pemandu tugas bersama antara Pemerintah dan seluruh komponen
                                masyarakat.
                            </p>
                        </div>
                    </div>

                    <!-- Misi -->
                    <div class="flex flex-col md:flex-row-reverse items-center md:items-start gap-16">
                        <!-- Gambar -->
                        <div class="w-full md:w-2/5">
                            <div class="relative w-full h-auto rounded-xl overflow-hidden">
                                <img src="{{ asset('image/SDGS MISI.png') }}" alt="Misi Kami" class="w-full h-auto object-contain">
                            </div>
                        </div>

                        <!-- Konten -->
                        <div class="flex-1 text-left md:pr-8 md:pl-4"> <!-- Ganti pr-16 ke pr-8 dan tambahkan pl-4 -->
                            <h4 class="text-3xl font-bold text-gray-900 mb-6">Misi</h4>
                            <ol class="list-decimal list-outside pl-6 text-lg text-gray-700 leading-relaxed space-y-2">
                                <li><span class="block">Meningkatkan Kualitas Pelayanan Bidang Kesehatan dan Kesejahteraan Masyarakat</span></li>
                                <li><span class="block">Mewujudkan Sumber Daya Manusia Yang Religius, Kompeten dan Produktif Guna Menjawab Tantangan Era Perubahan</span></li>
                                <li><span class="block">Mewujudkan Lingkungan Pemukiman yang Nyaman</span></li>
                                <li><span class="block">Mewujudkan Sarana dan Prasarana Perkotaan Berdasarkan Prinsip Pembangunan Kota Yang Berkelanjutan</span></li>
                                <li><span class="block">Membangun Ekonomi Kreatif Berbasis Potensi Lokal</span></li>
                                <li><span class="block">Melestarikan Budaya, Kearifan Lokal serta Mengembangkan Tata Kehidupan yang Berakhlaqul Karimah</span></li>
                                <li><span class="block">Mewujudkan Tata Kelola Pemerintahan yang Efektif dan Efisien Berdasarkan Prinsip-prinsip Good Governance dan Clean Government</span></li>
                            </ol>
                        </div>
                    </div>

                    {{-- <!-- Misi -->
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-16">
                        <!-- Gambar -->
                        <div class="w-full md:w-2/5">
                            <div class="relative w-full h-60 md:h-80 rounded-xl overflow-hidden">
                                <img src="{{ asset('image/pengaduan14.png') }}" alt="Visi Kami" class="object-cover w-full h-full">
                            </div>
                        </div>
                        <!-- Konten -->
                        <div class="flex-1 text-left md:pl-16">
                            <h4 class="text-3xl font-bold text-gray-900 mb-6">Misi</h4>
                            <p class="text-lg text-gray-700 leading-relaxed">
                                Meningkatkan Kualitas Pelayanan Bidang Kesehatan dan Kesejahteraan Masyarakat, Mewujudkan Sumber Daya Manusia Yang Religius, Kompeten dan Produktif Guna Menjawab Tantangan Era Perubahan, Mewujudkan Lingkungan Pemukiman yang Nyaman, Mewujudkan Sarana dan Prasarana Perkotaan Berdasarkan Prinsip Pembangunan Kota Yang Berkelanjutan, Membangun Ekonomi Kreatif Berbasis Potensi Lokal, Melestarikan Budaya, Kearifan Lokal serta Mengembangkan Tata Kehidupan yang Berakhlaqul Karimah, Mewujudkan Tata Kelola Pemerintahan yang Efektif dan Efisien Berdasarkan Prinsip-prinsip Good Governance dan Clean Government.
                            </p>
                        </div>
                    </div> --}}
                </div>
            </div>
        </section>


        <!-- Pengenalan LAPORKAN -->
        <section id="pengenalan-layanan" class="scroll-mt-24 py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-6 md:px-12">
                <!-- Judul Bagian -->
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-extrabold text-gray-900 tracking-wide mb-4">
                        Detail Layanan
                    </h2>
                    <p class="text-lg text-gray-700 font-light max-w-2xl mx-auto">
                        Informasi mengenai tugas dari setiap bagian yang ada di LAPORKAN
                    </p>
                </div>

                <!-- Kontainer Isi -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Elemen 1 -->
                    <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8 bg-gradient-to-r from-pink-500 to-red-500 text-white shadow-lg rounded-lg p-6">
                        <div class="w-full md:w-1/2 h-52 relative rounded-lg overflow-hidden">
                            <img src="{{ asset('image/SDGS PPM.png') }}" alt="Layanan Unggulan" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left md:w-1/2">
                            <h3 class="text-2xl font-bold mb-4">PPM</h3>
                            <p class="leading-relaxed">
                                Bagian Pembangunan dan Pemberdayaan Masyarakat (PPM) membangun infrastruktur seperti jalan, jamban, dan rumah, serta program pemberdayaan masyarakat seperti bantuan sosial, kegiatan PKK, Posyandu, penanganan Anak Putus Sekolah (ATS),kelembagaan desa, dan pemberian dispensasi terkait nikes.
                            </p>
                        </div>
                    </div>

                    <!-- Elemen 2 -->
                    <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8 bg-gradient-to-r from-indigo-500 to-blue-500 text-white shadow-lg rounded-lg p-6">
                        <div class="w-full md:w-1/2 h-52 relative rounded-lg overflow-hidden">
                            <img src="{{ asset('image/SDGS RENVAL.png') }}" alt="Inovasi Teknologi" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left md:w-1/2">
                            <h3 class="text-2xl font-bold mb-4">RENVAL</h3>
                            <p class="leading-relaxed">
                                Bagian Perencanaan, Evaluasi, dan Pelaporan (Renval) bertugas menyusun perencanaan program kegiatan, melakukan evaluasi terhadap pelaksanaan kegiatan, serta menyusun laporan pelaksanaan kegiatan.
                            </p>
                        </div>
                    </div>

                    <!-- Elemen 3 -->
                    <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8 bg-gradient-to-r from-green-500 to-teal-500 text-white shadow-lg rounded-lg p-6">
                        <div class="w-full md:w-1/2 h-52 relative rounded-lg overflow-hidden">
                            <img src="{{ asset('image/SDGS PEMTRANTIB.png') }}" alt="Kolaborasi Global" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left md:w-1/2">
                            <h3 class="text-2xl font-bold mb-4">PEMTRANTIB</h3>
                            <p class="leading-relaxed">
                                Bagian Pemerintahan, Ketentraman, dan Ketertiban (Pemtrantib) bertugas menangani administrasi kependudukan dan pendelegasian kewenangan (termasuk pengesahan). Selain itu, menangani orang dengan gangguan jiwa (ODGJ), kenakalan remaja, serta upaya menjaga ketertiban dan keamanan lingkungan.
                            </p>
                        </div>
                    </div>

                    <!-- Elemen 4 -->
                    <div class="flex flex-col md:flex-row items-center md:items-start text-white shadow-lg rounded-lg p-6 space-y-6 md:space-y-0 md:space-x-6" style="background: linear-gradient(to right, #A21942, #D94F7C);">
                        <div class="w-full md:w-1/2 h-52 relative rounded-lg overflow-hidden">
                            <img src="{{ asset('image/SDGS UMPEG.png') }}" alt="Komitmen Masa Depan" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left md:w-1/2">
                            <h3 class="text-2xl font-bold mb-4">UMPEG</h3>
                            <p class="leading-relaxed">
                                Bagian Umum dan Kepegawaian.
                            </p>
                        </div>
                    </div>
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
                            <li><a href="tel:+621234567890" class="text-gray-400 hover:text-blue-400"> ( 0285 ) 426816</a></li>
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

        <script>
            document.getElementById('menu-toggle').addEventListener('click', () => {
                const menu = document.getElementById('menu');
                menu.classList.toggle('hidden');
            });
        </script>

        <script>
            function scrollToHash() {
                if (window.location.hash) {
                    const el = document.querySelector(window.location.hash);
                    if (el) {
                        setTimeout(() => {
                            el.scrollIntoView({ behavior: "smooth" });
                        }, 300);
                    }
                }
            }

            document.addEventListener("DOMContentLoaded", scrollToHash);
            window.addEventListener("load", scrollToHash); // Tambahan penting
        </script>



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
    </body>
</html>
