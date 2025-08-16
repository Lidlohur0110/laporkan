<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LAPORKAN - Dashboard</title>
        @vite('resources/css/app.css') <!-- Link Tailwind CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="icon" href="{{ asset('image/logo_bulat2revisi.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        {{-- css tambahan untuk responsif humberger menu --}}
        <style>
            /* Hamburger button */
            #menu-toggle {
                z-index: 1100; /* Tombol hamburger tetap paling atas */
            }

            /* Overlay hitam */
            #overlay {
                z-index: 900; /* Di bawah sidebar */
            }

            /* Sidebar */
            #sidebar {
                z-index: 1000; /* Di atas overlay */
            }

            /* Konten tabel */
            @media (max-width: 640px) {
                table.dataTable {
                    position: relative;
                    z-index: 1; /* Konten biasa di bawah */
                }
            }
            .swal2-container {
                z-index: 2000 !important;
            }

        </style>
    </head>
    <body class="bg-gray-50 font-sans leading-normal tracking-normal">
        @include('components.notifikasi-login-logout')

        <!-- Sidebar dan Navbar -->
        <div class="flex h-screen bg-gray-200">

            <!-- Overlay -->
            <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden transition-opacity duration-500"></div>

            <!-- Sidebar -->
            <div id="sidebar" class="fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 md:relative md:min-h-screen w-64 md:w-72 bg-gradient-to-b from-blue-800 to-blue-600 text-white p-3 shadow-lg transition-transform duration-500 ease-in-out z-30">

                <!-- Header Sidebar -->
                <div class="flex items-center justify-start mt-6 md:mt-4 pl-12 md:pl-6 pr-4 w-full">
                    <h2 class="text-lg font-semibold italic tracking-wide md:text-2xl md:mt-[-4px] -mt-2">LAPORKAN</h2>
                </div>

               <!-- Garis -->
                <div class="w-full border-t-2 border-white mt-6 md:mt-4 mb-4"></div>

                <!-- Navigation Menu -->
                <ul class="space-y-4"> <!-- Jarak antar elemen diperbesar -->
                    <li>
                        <a href="{{ url('dashboard') }}" class="flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition {{ request()->is('dashboard') ? 'bg-blue-700 text-white shadow-md' : 'hover:bg-blue-700 hover:shadow-sm' }}">
                            <i class="fas fa-home text-sm md:text-xl w-5 md:w-6 text-center {{ request()->is('dashboard') ? 'text-yellow-300' : 'group-hover:text-yellow-300' }}"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        @if (auth()->user()->role === 'superadmin')
                            <a href="{{ url('tabel_user') }}" class="flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition {{ request()->is('tabel_user') ? 'bg-blue-700 text-white shadow-md' : 'hover:bg-blue-700 hover:shadow-sm' }}">
                                <i class="fas fa-users text-sm md:text-xl w-5 md:w-6 text-center {{ request()->is('tabel_user') ? 'text-yellow-300' : 'group-hover:text-yellow-300' }}"></i>
                                <span>Tabel User</span>
                            </a>
                        @endif
                    </li>
                    <li>
                        <a href="{{ url('tabel_pengaduan') }}" class="flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition {{ request()->is('tabel_pengaduan') ? 'bg-blue-700 text-white shadow-md' : 'hover:bg-blue-700 hover:shadow-sm' }}">
                            <i class="fas fa-file-alt text-sm md:text-xl w-5 md:w-6 text-center {{ request()->is('tabel_pengaduan') ? 'text-yellow-300' : 'group-hover:text-yellow-300' }}"></i>
                            <span>Tabel Pengaduan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('tabel_kategori') }}" class="flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition {{ request()->is('tabel_kategori') ? 'bg-blue-700 text-white shadow-md' : 'hover:bg-blue-700 hover:shadow-sm' }}">
                            <i class="fas fa-tags text-sm md:text-xl w-5 md:w-6 text-center {{ request()->is('tabel_kategori') ? 'text-yellow-300' : 'group-hover:text-yellow-300' }}"></i>
                            <span>Tabel Kategori</span>
                        </a>
                    </li>
                    <li>
                        @if (auth()->user()->role === 'superadmin')
                            <a href="{{ url('tabel_import') }}" class="flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition {{ request()->is('tabel_import') ? 'bg-blue-700 text-white shadow-md' : 'hover:bg-blue-700 hover:shadow-sm' }}">
                                <i class="fas fa-file-import text-sm md:text-xl w-5 md:w-6 text-center {{ request()->is('tabel_import') ? 'text-yellow-300' : 'group-hover:text-yellow-300' }}"></i>
                                <span>Tabel Import</span>
                            </a>
                        @endif
                    </li>
                    <li>
                        <a href="{{ route('cetak_laporan') }}"
                        class="group flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition
                                @if (request()->routeIs('cetak_laporan'))
                                    bg-blue-700 text-white shadow-md
                                @else
                                    hover:bg-blue-700 hover:shadow-sm
                                @endif">

                            <i class="fas fa-file-pdf text-sm md:text-xl w-5 md:w-6 text-center
                                    {{ request()->routeIs('cetak_laporan') ? 'text-yellow-300' : 'text-white' }}">
                            </i>

                            Cetak Laporan
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Main Content --}}
            <div class="flex-1 overflow-y-auto">
                <!-- Greeting Message -->
                <div class="flex justify-between md:justify-end items-center mb-8 border-b-2 border-gray-200 p-5 bg-gray-100 shadow-md">
                    <!-- Tombol Hamburger -->
                    <button id="menu-toggle" class="md:hidden p-2 text-white bg-blue-800 rounded-lg">
                        <i class="fas fa-bars text-base"></i>
                    </button>

                    <!-- Profil -->
                    <div x-data="{ open: false }" class="relative flex items-center space-x-4">
                        <button @click="open = !open" class="profile-btn inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-900 hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            {{ Auth::user()->name }}
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute right-0 top-7 mt-2 w-48 bg-white shadow-lg rounded-lg border border-gray-200 z-10">
                            <div class="py-2">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="button" onclick="confirmLogout(event)" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Keluar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content Wripper --}}
                <div class="w-full px-4 sm:px-6 md:px-8 lg:px-10">
                    <div class="grid gap-6 w-full grid-cols-[repeat(auto-fit,minmax(200px,1fr))]">
                        <!-- Card 1 -->
                        <div class="bg-blue-500 text-white shadow-lg rounded-xl p-4 sm:p-6 w-full md:w-full transition-transform duration-300 hover:scale-105 hover:shadow-2xl animate-fade-in-up">
                            <div class="flex items-center">
                                <div class="p-3 sm:p-4 rounded-full bg-white text-blue-500">
                                    <!-- Icon: Mail Inbox -->
                                    <svg class="h-8 sm:h-10 w-8 sm:w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m0-2a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V6z" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h4 class="text-2xl sm:text-3xl font-extrabold">{{ $totalcomplant }}</h4>
                                    <p class="text-base sm:text-lg font-medium">Jumlah Pengaduan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="bg-yellow-500 text-white shadow-lg rounded-xl p-4 sm:p-6 w-full md:w-full transition-transform duration-300 hover:scale-105 hover:shadow-2xl animate-fade-in-up [animation-delay:.1s]">
                            <div class="flex items-center">
                                <div class="p-3 sm:p-4 rounded-full bg-white text-yellow-500">
                                    <!-- Icon: Clock -->
                                    <svg class="h-8 sm:h-10 w-8 sm:w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h4 class="text-2xl sm:text-3xl font-extrabold">{{ $totallaporanbelumselesai }}</h4>
                                    <p class="text-base sm:text-lg font-medium">Laporan Belum Selesai</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="bg-green-500 text-white shadow-lg rounded-xl p-4 sm:p-6 w-full md:w-full transition-transform duration-300 hover:scale-105 hover:shadow-2xl animate-fade-in-up [animation-delay:.2s]">
                            <div class="flex items-center">
                                <div class="p-3 sm:p-4 rounded-full bg-white text-green-500">
                                    <!-- Icon: Check Circle -->
                                    <svg class="h-8 sm:h-10 w-8 sm:w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h4 class="text-2xl sm:text-3xl font-extrabold">{{ $totallaporanselesai }}</h4>
                                    <p class="text-base sm:text-lg font-medium">Laporan Selesai</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="bg-red-500 text-white shadow-lg rounded-xl p-4 sm:p-6 w-full md:w-full transition-transform duration-300 hover:scale-105 hover:shadow-2xl animate-fade-in-up [animation-delay:.3s]">
                            <div class="flex items-center">
                                <div class="p-3 sm:p-4 rounded-full bg-white text-red-500">
                                    <!-- Icon: X Circle -->
                                    <svg class="h-8 sm:h-10 w-8 sm:w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h4 class="text-2xl sm:text-3xl font-extrabold">{{ $totallaporanditolak }}</h4>
                                    <p class="text-base sm:text-lg font-medium">Laporan Ditolak</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="grid gap-6 w-full grid-cols-[repeat(auto-fit,minmax(200px,1fr))]">
                        <!-- Card 1 -->
                        <div class="bg-blue-500 text-white shadow-lg rounded-xl p-4 sm:p-6 w-full md:w-full">
                            <div class="flex items-center">
                                <div class="p-3 sm:p-4 rounded-full bg-white text-blue-500">
                                    <svg class="h-8 sm:h-10 w-8 sm:w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h4 class="text-2xl sm:text-3xl font-extrabold">{{ $totaluser }}</h4>
                                    <p class="text-base sm:text-lg font-medium">Jumlah Pengaduan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="bg-yellow-500 text-white shadow-lg rounded-xl p-4 sm:p-6 w-full md:w-full">
                            <div class="flex items-center">
                                <div class="p-3 sm:p-4 rounded-full bg-white text-yellow-500">
                                    <svg class="h-8 sm:h-10 w-8 sm:w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 0a2 2 0 002-2m0-2a2 2 0 00-2-2M7 12a2 2 0 11-4 0m0-2a2 2 0 014 0m0 4v4a2 2 0 002 2h6a2 2 0 002-2v-4m-8 0h6" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h4 class="text-2xl sm:text-3xl font-extrabold">{{ $totalcomplant }}</h4>
                                    <p class="text-base sm:text-lg font-medium">Laporan Belum Selesai</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="bg-green-500 text-white shadow-lg rounded-xl p-4 sm:p-6 w-full md:w-full">
                            <div class="flex items-center">
                                <div class="p-3 sm:p-4 rounded-full bg-white text-green-500">
                                    <svg class="h-8 sm:h-10 w-8 sm:w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7m-7 13V5m5 4H5" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h4 class="text-2xl sm:text-3xl font-extrabold">{{ $totallaporanselesai }}</h4>
                                    <p class="text-base sm:text-lg font-medium">Laporan Selesai</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="bg-red-500 text-white shadow-lg rounded-xl p-4 sm:p-6 w-full md:w-full">
                            <div class="flex items-center">
                                <div class="p-3 sm:p-4 rounded-full bg-white text-red-500">
                                    <svg class="h-8 sm:h-10 w-8 sm:w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h2m0 0h2m-2 0v6h6m0 0v-6h2" />
                                    </svg>
                                </div>
                                <div class="ml-3 sm:ml-4">
                                    <h4 class="text-2xl sm:text-3xl font-extrabold">{{ $totallaporanbelumselesai }}</h4>
                                    <p class="text-base sm:text-lg font-medium">Laporan Ditolak</p>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script> <!-- AlpineJS for interactivity -->
        <script src="https://fonts.googleapis.com/icon?family=Material+Icons" ></script> <!-- Material Icons -->

        {{-- JavaScript Sidebar --}}
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const menuToggle = document.getElementById("menu-toggle");
                const sidebar = document.getElementById("sidebar");
                const overlay = document.getElementById("overlay");
                const actionButtons = document.querySelectorAll(".edit-btn, .delete-btn, #tambah-kategori-btn, .profile-btn");
                const dropdown = document.querySelector("select[name='status']");
                const tableNav = document.getElementById("table-nav");

                function toggleElements(disable) {
                    actionButtons.forEach(button => {
                        button.classList.toggle("opacity-50", disable);
                        button.classList.toggle("pointer-events-none", disable);
                    });

                    if (window.innerWidth < 768) {
                        dropdown.classList.toggle("opacity-50", disable);
                        dropdown.classList.toggle("pointer-events-none", disable);

                        // Buat tombol navigasi transparan dan tidak aktif
                        tableNav.classList.toggle("opacity-50", disable);
                        tableNav.classList.toggle("pointer-events-none", disable);

                        // ✨ Update efek untuk DataTables
                    const dataTablesWrapper = document.querySelector('.dataTables_wrapper');
                    if (dataTablesWrapper) {
                        dataTablesWrapper.classList.toggle('opacity-50', disable);
                        dataTablesWrapper.classList.toggle('pointer-events-none', disable);
                    }
                    }
                }

                function closeSidebar() {
                    sidebar.classList.add("-translate-x-full");
                    overlay.classList.add("hidden");
                    document.body.classList.remove("overflow-hidden");

                    toggleElements(false); // Aktifkan kembali elemen setelah sidebar tertutup
                }

                menuToggle.addEventListener("click", function () {
                    const isSidebarOpen = !sidebar.classList.contains("-translate-x-full");

                    sidebar.classList.toggle("-translate-x-full");
                    overlay.classList.toggle("hidden");
                    document.body.classList.toggle("overflow-hidden");

                    toggleElements(!isSidebarOpen); // Nonaktifkan elemen saat sidebar terbuka
                });

                overlay.addEventListener("click", closeSidebar);
            });

            function scrollTable(amount) {
                const container = document.getElementById('table-container');
                container.scrollBy({ left: amount, behavior: 'smooth' });
            }
        </script>

        <!-- Konfirmasi Logout -->
        <script>
            function confirmLogout(event) {
                event.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin keluar?',
                    text: "Sesi kamu akan diakhiri.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        event.target.closest('form').submit();
                    }
                });
            }
        </script>
    </body>
</html>
