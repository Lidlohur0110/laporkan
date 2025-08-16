{{-- resources/views/cetak_laporan.blade.php --}}
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LAPORKAN - Cetak Laporan</title>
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
                        @php
                            $role = auth()->user()->role;
                        @endphp
                        @if (in_array($role, ['support_admin', 'superadmin']))
                            <a href="{{ url('tabel_kategori') }}" class="flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition {{ request()->is('tabel_kategori') ? 'bg-blue-700 text-white shadow-md' : 'hover:bg-blue-700 hover:shadow-sm' }}">
                                <i class="fas fa-tags text-sm md:text-xl w-5 md:w-6 text-center {{ request()->is('tabel_kategori') ? 'text-yellow-300' : 'group-hover:text-yellow-300' }}"></i>
                                <span>Tabel Kategori</span>
                            </a>
                        @endif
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

            <!-- Main Content -->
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
                {{-- content Wrapper --}}
                <div class="p-6 md:p-10">
                    <h1 class="text-2xl font-semibold text-gray-700 mb-6">Cetak Laporan Pengaduan</h1>

                    <div class="bg-white shadow-md rounded-xl p-6 md:p-10">
                        <form action="{{ route('laporan.preview') }}" method="GET" target="_blank" class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Pilih Tahun</label>
                                    <select name="tahun" id="tahun" required class="block w-full border border-gray-300 rounded-lg shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="" disabled selected>-- Pilih Tahun --</option>
                                        @foreach ($tahunList as $tahun)
                                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow-md transition duration-300 ease-in-out">
                                    <i class="fas fa-print mr-2"></i> Cetak
                                </button>
                            </div>
                        </form>
                    </div>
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
