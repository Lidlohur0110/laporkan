<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>LAPORKAN - Edit User</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
        <script src="https://kit.fontawesome.com/a076d05399.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="icon" href="{{ asset('image/laporkan_logo2.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        <style>
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f7fafc;
                margin: 0;
                padding: 0;
            }

            .container {
                width: 100%;
                max-width: 1200px;
                margin: 20px auto;
                padding-top: 20px;
            }

            .table-wrapper {
                overflow-x: auto;
                margin-top: 20px;
                border-radius: 8px;
                background-color: #fff;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            table {
                width: 100%;
                border-collapse: collapse;
                background-color: #ffffff;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            th, td {
                padding: 15px;
                text-align: left;
                font-size: 14px;
                border-bottom: 1px solid #ddd;
            }

            th {
                background-color: #2563eb;
                color: #fff;
                font-weight: 500; /* Lebih ringan dari bold */
                text-transform: capitalize; /* Hanya huruf pertama yang kapital */
                font-size: 14px; /* Ukuran teks lebih kecil */
                }



            tbody tr:hover {
                background-color: #f9f9f9;
                transition: background-color 0.3s ease;
            }

            tbody tr:nth-child(even) {
                background-color: #f3f3f3;
            }

            tbody td:first-child::after {
                content: ".";
                margin-left: 2px;
            }

            tbody tr:hover td {
                color: #333;
                transition: color 0.3s ease;
            }


            .status-active {
                color: #28a745;
                font-weight: bold;
            }

            .status-inactive {
                color: #dc3545;
                font-weight: bold;
            }

            .status {
                padding: 6px 12px;
                border-radius: 4px;
                display: inline-block;
            }

            .avatar-img {
                width: 35px;
                height: 35px;
                border-radius: 50%;
                object-fit: cover;
            }

            .avatar-container {
                display: flex;
                align-items: center;
            }

            .avatar-container div {
                margin-left: 10px;
            }

            /* Sidebar Styles */
            .sidebar {
                width: 250px;
                background-color: #333;
                height: 100vh;
                position: fixed;
                top: 0;
                left: 0;
                padding-top: 20px;
            }

            .sidebar a {
                color: white;
                display: block;
                padding: 10px;
                text-decoration: none;
                font-size: 16px;
            }

            .sidebar a:hover {
                background-color: #575757;
            }

            .sidebar .title {
                font-size: 24px;
                text-align: center;
                color: #fff;
                margin-bottom: 20px;
            }

            /* Add clear dividing lines between columns */
            .table-wrapper table td, .table-wrapper table th {
                border-right: 2px solid #ddd;
            }

            /* Remove the right border for last column */
            .table-wrapper table td:last-child, .table-wrapper table th:last-child {
                border-right: none;
            }

            /* Improve table appearance */
            .table-wrapper table td,
            .table-wrapper table th {
                border-bottom: 2px solid #ddd;
            }

            /* Untuk Kolom 'Nama Aduan' */
            td:nth-child(3), th:nth-child(3) {
            text-transform: capitalize; /* Mengubah huruf pertama setiap kata menjadi kapital */
            }

            /* Untuk Kolom 'Nama Pengadu' */
            td:nth-child(4), th:nth-child(4) {
            text-transform: capitalize; /* Mengubah huruf pertama setiap kata menjadi kapital */
            }

            /* Untuk Kolom 'Kategori' */
            td:nth-child(5), th:nth-child(5) {
            text-transform: capitalize; /* Mengubah huruf pertama setiap kata menjadi kapital */
            }

            /* Styling untuk tabel dan kolom */
            table {
                width: 100%;
                border-collapse: collapse; /* Menggabungkan border */
                background-color: #ffffff;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            /* Styling untuk th (judul tabel) */
            th {
                background-color: #2563eb;
                color: #fff;
                font-weight: 500; /* Lebih ringan dari bold */
                text-transform: capitalize; /* Hanya huruf pertama yang kapital */
                font-size: 14px;
                text-align: left; /* Menyelaraskan teks kiri untuk judul tabel */
                padding: 15px; /* Padding yang seragam */
            }

            /* Styling untuk td (konten tabel) */
            td {
                padding: 15px; /* Padding yang seragam */
                text-align: left; /* Menyelaraskan teks kiri untuk konten tabel */
                font-size: 14px;
                border-bottom: 1px solid #ddd; /* Garis bawah untuk pemisahan */
            }

            /* Menghapus border di akhir kolom */
            th:last-child, td:last-child {
                border-right: none;
            }

            /* Styling untuk kolom Jam Pendaftaran */
            .jam-wrapper {
                display: flex;
                align-items: center; /* Menyusun waktu dan tanggal secara horizontal */
                justify-content: flex-start; /* Menyusun elemen di kiri */
                font-size: 14px;
                color: #333;
                padding: 8px 12px;
                background-color: transparent; /* Menghilangkan background */
                border: none;
            }

            /* Waktu dengan ukuran seragam dan warna */
            .jam-wrapper .time {
                font-size: 14px;
                color: #007bff;
                font-weight: 600;
                margin-right: 8px;
            }

            /* Tanggal dengan ukuran seragam dan warna lebih ringan */
            .jam-wrapper .date {
                font-size: 14px;
                color: #555;
            }

            /* Menghilangkan efek hover pada baris tabel */
            tbody tr:hover {
                background-color: transparent;
            }
        </style>
        <!-- Add the following CSS to style the edit button -->
        <style>
            .edit-button {
                color: #007bff;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                padding: 5px 10px;
                border-radius: 5px;
                background-color: #f0f0f0;
                transition: background-color 0.3s, color 0.3s;
            }

            .edit-button:hover {
                background-color: #007bff;
                color: white;
            }

            .edit-button i {
                margin-right: 5px;
            }
        </style>
    </head>
    <body class="bg-gray-50 font-sans leading-normal tracking-normal">
        <!-- Sidebar dan Navbar -->
        <div class="flex h-screen bg-gray-100">
            <!-- Tombol Hamburger -->
            <button id="menu-toggle" class="md:hidden p-2 text-white bg-blue-800 rounded-lg fixed top-7 left-4 z-50">
                <i class="fas fa-bars text-base"></i> <!-- Ikon lebih kecil -->
            </button>

            <!-- Overlay -->
            <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden transition-opacity duration-500"></div>

            <!-- Sidebar -->
            <div id="sidebar" class="fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 md:relative md:min-h-screen w-44 md:w-72 bg-gradient-to-b from-blue-800 to-blue-600 text-white p-3 shadow-lg transition-transform duration-500 ease-in-out">
                <!-- Header -->
                <div class="flex items-center justify-start gap-3 mt-6 md:mt-4"> <!-- Hanya mode desktop yang berubah -->
                    <h2 class="text-lg font-semibold italic tracking-wide ml-10 md:ml-8 md:text-2xl md:mt-[-4px]">LAPORKAN</h2> <!-- Naikkan teks di mode desktop -->
                </div>

                <!-- Garis Pemisah -->
                <div class="border-t-2 border-white opacity-80 mb-4 mt-6 md:mt-4"></div> <!-- Hanya mode desktop yang berubah -->

                <!-- Navigation Menu -->
                <ul class="space-y-4"> <!-- Jarak antar elemen diperbesar -->
                    <li>
                        <a href="{{ url('dashboard') }}" class="flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition {{ request()->is('dashboard') ? 'bg-blue-700 text-white shadow-md' : 'hover:bg-blue-700 hover:shadow-sm' }}">
                            <i class="fas fa-home text-sm md:text-xl w-5 md:w-6 text-center {{ request()->is('dashboard') ? 'text-yellow-300' : 'group-hover:text-yellow-300' }}"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('tabel_user') }}" class="flex items-center gap-2 md:gap-4 py-2 px-2 md:py-3 md:px-6 rounded-md text-sm md:text-lg transition {{ request()->is('tabel_user') ? 'bg-blue-700 text-white shadow-md' : 'hover:bg-blue-700 hover:shadow-sm' }}">
                            <i class="fas fa-users text-sm md:text-xl w-5 md:w-6 text-center {{ request()->is('tabel_user') ? 'text-yellow-300' : 'group-hover:text-yellow-300' }}"></i>
                            <span>Tabel User</span>
                        </a>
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
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1  overflow-y-auto">
                <!-- Greeting Message -->
                <div class="flex flex-col-reverse lg:flex-row justify-end items-center mb-8 border-b-2 border-gray-200 p-5 bg-gray-100 shadow-md">
                    <div x-data="{ open: false }" class="relative flex items-center space-x-4 mt-4 lg:mt-0 ml-auto">
                        <!-- Profil sebagai tombol dengan Border dan Shadow -->
                        <button @click="open = !open" class="profile-btn inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-900 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <!-- Nama Pengguna -->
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
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Log Out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Wrapper -->
                <div class="px-8">
                    <form method="POST" action="/update_user/{{ $user->id }}">
                        @method('PUT')
                        @csrf
                        <div class="mb-5">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                            <input value="{{ $user->name }}" name="name" type="text" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Masukkan Nama" required>
                        </div>
                        <div class="mb-5">
                            <label for="role" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Role</label>
                            <select name="role" id="role" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option selected value="{{ $user->role }}"> {{ $user->role }}</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                            <option value="superadmin">Superadmin</option>
                            </select>
                        </div>
                        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
                    </form>
                </div>
            </div>
        </div>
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
    </body>
</html>



