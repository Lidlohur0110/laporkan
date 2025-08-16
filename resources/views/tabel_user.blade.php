<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>LAPORKAN - Tabel User</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
        <script src="https://kit.fontawesome.com/a076d05399.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="sweetalert2.min.css">
        <!-- Tambahkan di <head> untuk Heroicons (opsional, jika pakai CDN) -->
        <script src="https://unpkg.com/lucide@latest"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="icon" href="{{ asset('image/logo_bulat2revisi.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        {{-- css tabel --}}
        <style>
            body {
                font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: #f7fafc;
                margin: 0;
                padding: 0;
            }

            .container {
                width: 95%;
                max-width: 1280px;
                margin: 30px auto;
                padding-top: 20px;
            }

            .table-wrapper {
                overflow-x: auto;
                margin-top: 20px;
                border-radius: 10px;
                background-color: #ffffff;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 14px; /* Ukuran normal untuk body tabel */
                min-width: 600px;
                font-family: 'Poppins', sans-serif;
            }

            thead {
                background-color: #2563eb;
                color: white;
            }

            th {
                padding: 14px 16px;
                text-align: left;
                border-bottom: 1px solid #e5e7eb;
                border-right: 1px solid #e5e7eb;
                font-weight: 700; /* Header tabel TEBAL */
                font-size: 14px; /* Header sedikit lebih besar */
                text-transform: capitalize;
            }

            td {
                padding: 19px 16px;
                text-align: left;
                border-bottom: 1px solid #e5e7eb;
                border-right: 1px solid #e5e7eb;
                font-weight: 400; /* <-- Isi tabel NORMAL, tidak bold */
                font-size: 14px; /* Ukuran normal isi */
                color: #111827; /* Warna teks isi (abu gelap) */
            }

            tbody tr:nth-child(even) {
                background-color: #f9fafb;
            }

            tbody tr:hover {
                background-color: #e0f2fe;
                transition: background-color 0.3s;
            }

            /* khusus kolom nomor */
            td:first-child {
                text-align: center;
                font-weight: 400;
                width: 50px;
                position: relative;
            }

            /*angka dan titik*/
            td:first-child::after {
                content: ".";
                margin-left: 2px; /* sedikit jarak */
            }

            .aksi-icons {
                display: flex;
                gap: 10px;
            }

            .aksi-icons i {
                cursor: pointer;
                font-size: 18px;
                transition: transform 0.2s;
            }

            .aksi-icons i:hover {
                transform: scale(1.2);
            }

            /* Biar kolom Role teksnya center */
            td:nth-child(4),
            th:nth-child(4) {
                text-align: center;
            }


            @media (max-width: 768px) {
                th, td {
                    padding: 10px;
                    font-size: 12px;
                }

                table {
                    min-width: 100%;
                }
            }
        </style>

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
        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /* ! tailwindcss v3.4.1 | MIT License | https://tailwindcss.com */*,::after,::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}::after,::before{--tw-content:''}:host,html{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}body{margin:0;line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,pre,samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}small{font-size:80%}sub,sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}button,input,optgroup,select,textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;color:inherit;margin:0;padding:0}button,select{text-transform:none}[type=button],[type=reset],[type=submit],button{-webkit-appearance:button;background-color:transparent;background-image:none}:-moz-focusring{outline:auto}:-moz-ui-invalid{box-shadow:none}progress{vertical-align:baseline}::-webkit-inner-spin-button,::-webkit-outer-spin-button{height:auto}[type=search]{-webkit-appearance:textfield;outline-offset:-2px}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}summary{display:list-item}blockquote,dd,dl,figure,h1,h2,h3,h4,h5,h6,hr,p,pre{margin:0}fieldset{margin:0;padding:0}legend{padding:0}menu,ol,ul{list-style:none;margin:0;padding:0}dialog{padding:0}textarea{resize:vertical}input::placeholder,textarea::placeholder{opacity:1;color:#9ca3af}[role=button],button{cursor:pointer}:disabled{cursor:default}audio,canvas,embed,iframe,img,object,svg,video{display:block;vertical-align:middle}img,video{max-width:100%;height:auto}[hidden]{display:none}*, ::before, ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }.absolute{position:absolute}.relative{position:relative}.-left-20{left:-5rem}.top-0{top:0px}.-bottom-16{bottom:-4rem}.-left-16{left:-4rem}.-mx-3{margin-left:-0.75rem;margin-right:-0.75rem}.mt-4{margin-top:1rem}.mt-6{margin-top:1.5rem}.flex{display:flex}.grid{display:grid}.hidden{display:none}.aspect-video{aspect-ratio:16 / 9}.size-12{width:3rem;height:3rem}.size-5{width:1.25rem;height:1.25rem}.size-6{width:1.5rem;height:1.5rem}.h-12{height:3rem}.h-40{height:10rem}.h-full{height:100%}.min-h-screen{min-height:100vh}.w-full{width:100%}.w-\[calc\(100\%\+8rem\)\]{width:calc(100% + 8rem)}.w-auto{width:auto}.max-w-\[877px\]{max-width:877px}.max-w-2xl{max-width:42rem}.flex-1{flex:1 1 0%}.shrink-0{flex-shrink:0}.grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.flex-col{flex-direction:column}.items-start{align-items:flex-start}.items-center{align-items:center}.items-stretch{align-items:stretch}.justify-end{justify-content:flex-end}.justify-center{justify-content:center}.gap-2{gap:0.5rem}.gap-4{gap:1rem}.gap-6{gap:1.5rem}.self-center{align-self:center}.overflow-hidden{overflow:hidden}.rounded-\[10px\]{border-radius:10px}.rounded-full{border-radius:9999px}.rounded-lg{border-radius:0.5rem}.rounded-md{border-radius:0.375rem}.rounded-sm{border-radius:0.125rem}.bg-\[\#FF2D20\]\/10{background-color:rgb(255 45 32 / 0.1)}.bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity))}.bg-gradient-to-b{background-image:linear-gradient(to bottom, var(--tw-gradient-stops))}.from-transparent{--tw-gradient-from:transparent var(--tw-gradient-from-position);--tw-gradient-to:rgb(0 0 0 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.via-white{--tw-gradient-to:rgb(255 255 255 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #fff var(--tw-gradient-via-position), var(--tw-gradient-to)}.to-white{--tw-gradient-to:#fff var(--tw-gradient-to-position)}.stroke-\[\#FF2D20\]{stroke:#FF2D20}.object-cover{object-fit:cover}.object-top{object-position:top}.p-6{padding:1.5rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.py-10{padding-top:2.5rem;padding-bottom:2.5rem}.px-3{padding-left:0.75rem;padding-right:0.75rem}.py-16{padding-top:4rem;padding-bottom:4rem}.py-2{padding-top:0.5rem;padding-bottom:0.5rem}.pt-3{padding-top:0.75rem}.text-center{text-align:center}.font-sans{font-family:Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji}.text-sm{font-size:0.875rem;line-height:1.25rem}.text-sm\/relaxed{font-size:0.875rem;line-height:1.625}.text-xl{font-size:1.25rem;line-height:1.75rem}.font-semibold{font-weight:600}.text-black{--tw-text-opacity:1;color:rgb(0 0 0 / var(--tw-text-opacity))}.text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.underline{-webkit-text-decoration-line:underline;text-decoration-line:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.shadow-\[0px_14px_34px_0px_rgba\(0\2c 0\2c 0\2c 0\.08\)\]{--tw-shadow:0px 14px 34px 0px rgba(0,0,0,0.08);--tw-shadow-colored:0px 14px 34px 0px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.ring-1{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.ring-transparent{--tw-ring-color:transparent}.ring-white\/\[0\.05\]{--tw-ring-color:rgb(255 255 255 / 0.05)}.drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.06\)\]{--tw-drop-shadow:drop-shadow(0px 4px 34px rgba(0,0,0,0.06));filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.25\)\]{--tw-drop-shadow:drop-shadow(0px 4px 34px rgba(0,0,0,0.25));filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.transition{transition-property:color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.duration-300{transition-duration:300ms}.selection\:bg-\[\#FF2D20\] *::selection{--tw-bg-opacity:1;background-color:rgb(255 45 32 / var(--tw-bg-opacity))}.selection\:text-white *::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.selection\:bg-\[\#FF2D20\]::selection{--tw-bg-opacity:1;background-color:rgb(255 45 32 / var(--tw-bg-opacity))}.selection\:text-white::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.hover\:text-black:hover{--tw-text-opacity:1;color:rgb(0 0 0 / var(--tw-text-opacity))}.hover\:text-black\/70:hover{color:rgb(0 0 0 / 0.7)}.hover\:ring-black\/20:hover{--tw-ring-color:rgb(0 0 0 / 0.2)}.focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.focus-visible\:ring-1:focus-visible{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.focus-visible\:ring-\[\#FF2D20\]:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 45 32 / var(--tw-ring-opacity))}@media (min-width: 640px){.sm\:size-16{width:4rem;height:4rem}.sm\:size-6{width:1.5rem;height:1.5rem}.sm\:pt-5{padding-top:1.25rem}}@media (min-width: 768px){.md\:row-span-3{grid-row:span 3 / span 3}}@media (min-width: 1024px){.lg\:col-start-2{grid-column-start:2}.lg\:h-16{height:4rem}.lg\:max-w-7xl{max-width:80rem}.lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.lg\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.lg\:flex-col{flex-direction:column}.lg\:items-end{align-items:flex-end}.lg\:justify-center{justify-content:center}.lg\:gap-8{gap:2rem}.lg\:p-10{padding:2.5rem}.lg\:pb-10{padding-bottom:2.5rem}.lg\:pt-0{padding-top:0px}.lg\:text-\[\#FF2D20\]{--tw-text-opacity:1;color:rgb(255 45 32 / var(--tw-text-opacity))}}@media (prefers-color-scheme: dark){.dark\:block{display:block}.dark\:hidden{display:none}.dark\:bg-black{--tw-bg-opacity:1;background-color:rgb(0 0 0 / var(--tw-bg-opacity))}.dark\:bg-zinc-900{--tw-bg-opacity:1;background-color:rgb(24 24 27 / var(--tw-bg-opacity))}.dark\:via-zinc-900{--tw-gradient-to:rgb(24 24 27 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #18181b var(--tw-gradient-via-position), var(--tw-gradient-to)}.dark\:to-zinc-900{--tw-gradient-to:#18181b var(--tw-gradient-to-position)}.dark\:text-white\/50{color:rgb(255 255 255 / 0.5)}.dark\:text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:text-white\/70{color:rgb(255 255 255 / 0.7)}.dark\:ring-zinc-800{--tw-ring-opacity:1;--tw-ring-color:rgb(39 39 42 / var(--tw-ring-opacity))}.dark\:hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:hover\:text-white\/70:hover{color:rgb(255 255 255 / 0.7)}.dark\:hover\:text-white\/80:hover{color:rgb(255 255 255 / 0.8)}.dark\:hover\:ring-zinc-700:hover{--tw-ring-opacity:1;--tw-ring-color:rgb(63 63 70 / var(--tw-ring-opacity))}.dark\:focus-visible\:ring-\[\#FF2D20\]:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 45 32 / var(--tw-ring-opacity))}.dark\:focus-visible\:ring-white:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 255 255 / var(--tw-ring-opacity))}}
            </style>
        @endif
    </head>
    <body class="bg-gray-50 font-sans leading-normal tracking-normal">
        <div class="flex h-screen bg-gray-100">

            <!-- Overlay -->
            <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden transition-opacity duration-500 z-40"></div>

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

                <!-- Content Wrapper -->
                <div id="content-wrapper" class="w-11/12 mx-auto mb-6 flex items-center justify-between transition-opacity duration-500">
                    <h1 class="text-lg sm:text-3xl font-semibold text-gray-800">
                        Tabel User
                    </h1>
                    <!-- Tombol Tambah User (Trigger Modal) -->
                    <div>
                        <button data-modal-show="tambah-user-modal"
                            class="inline-flex items-center gap-1 sm:gap-2 px-3 sm:px-5 py-1.5 sm:py-2 text-sm sm:text-base bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg shadow-md hover:from-blue-600 hover:to-indigo-700 transform hover:scale-105 transition-all duration-300 ease-in-out">
                            <svg class="w-4 sm:w-5 h-4 sm:h-5" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20">
                                <path
                                    d="M10 5a1 1 0 00-1 1v3H6a1 1 0 100 2h3v3a1 1 0 102 0v-3h3a1 1 0 100-2h-3V6a1 1 0 00-1-1z" />
                            </svg>
                            Tambah User
                        </button>
                    </div>
                </div>

                <!-- Table Section -->
                <div class="table-wrapper w-11/12 mx-auto">
                    <!-- Wrapper scroll hanya untuk tampilan mobile -->
                    <div class="relative w-full">
                        <div id="table-container" class="overflow-x-auto">
                            <table class="w-full min-w-max">
                                <thead>
                                    <tr>
                                        <th class="min-w-[50px]">No</th>
                                        <th class="min-w-[200px]">Nama</th>
                                        <th class="min-w-[250px]">Email</th>
                                        <th class="min-w-[150px]">Role</th>
                                        <th class="min-w-[150px]">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td class="text-center">
                                            @if ($item->role === 'admin')
                                                <span class="px-3 py-1 font-normal text-xs text-white bg-gradient-to-r from-blue-600 to-blue-400 rounded-full shadow-xl">
                                                    Admin
                                                </span>
                                            @elseif ($item->role === 'user')
                                                <span class="px-3 py-1 font-normal text-xs text-white bg-gradient-to-r from-green-600 to-green-400 rounded-full shadow-xl">
                                                    User
                                                </span>
                                            @elseif ($item->role === 'superadmin')
                                                <span class="px-3 py-1 font-normal text-xs text-white bg-gradient-to-r from-red-600 to-red-400 rounded-full shadow-xl">
                                                    Superadmin
                                                </span>
                                            @elseif ($item->role === 'support_admin')
                                                <span class="px-3 py-1 font-normal text-xs text-white bg-gradient-to-r from-violet-600 to-violet-400 rounded-full shadow-xl">
                                                    support_admin
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="flex gap-3">
                                                <!-- Tombol Edit -->
                                                <button data-user-id="{{ $item->id }}" class="edit-user-btn">
                                                    <svg class="w-6 h-6 transition-transform duration-200 hover:scale-110" fill="#28a745" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                        <path d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z"/>
                                                    </svg>
                                                </button>

                                                <!-- Tombol Hapus -->
                                                <button type="button" onclick="confirmDelete({{ $item->id }})" class="inline-flex">
                                                    <svg class="w-6 h-6 transition-transform duration-200 hover:scale-110" fill="#FF4500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                        <path d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z"/>
                                                    </svg>
                                                </button>

                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- <!-- Tombol Navigasi di pojok kanan bawah -->
                    <div id="scroll-buttons" class="fixed bottom-4 right-4 flex gap-2 z-50 hidden">
                        <button onclick="scrollTable(-100)" class="p-3 rounded-full bg-blue-600 text-white shadow-lg hover:bg-blue-700 transition-all duration-200 ease-in-out">
                            <i data-lucide="arrow-left" class="w-3 h-3"></i>
                        </button>
                        <button onclick="scrollTable(100)" class="p-3 rounded-full bg-blue-600 text-white shadow-lg hover:bg-blue-700 transition-all duration-200 ease-in-out">
                            <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </button>
                    </div> --}}
                </div>

                <!-- Modal Tambah User -->
                <div id="tambah-user-modal" tabindex="-1" aria-hidden="true"
                class="fixed top-0 left-0 right-0 z-[1100] hidden w-full p-4 overflow-x-hidden overflow-y-auto inset-0 max-h-full flex justify-center items-center bg-black bg-opacity-50 transition-opacity duration-300">
                    <div class="relative w-full max-w-2xl max-h-full transform transition-all duration-300 opacity-0 scale-95" id="tambahUserModalContent">
                        <!-- Modal Content -->
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <!-- Modal Header -->
                            <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Tambah User
                                </h3>
                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="tambah-user-modal">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>

                            <!-- Modal Body -->
                            <form method="POST" action="{{ url('tabel_user') }}" class="p-6 space-y-4">
                                <input type="hidden" name="_from" value="create">
                                @csrf
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                                    <input type="text" name="name" id="name"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        placeholder="Masukkan Nama" required>
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-900 dark:text-white">Email</label>
                                    <input type="email" name="email" id="email"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        placeholder="email@example.com" required>
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="block text-sm font-medium text-gray-900 dark:text-white">Password</label>
                                    <div class="relative">
                                        <input type="password" name="password" id="password"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 pr-10 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                            required>

                                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" id="toggle-password">
                                            <i class="fas fa-eye text-gray-500" id="password-icon"></i>
                                        </span>
                                    </div>
                                </div>

                                <!-- Font Awesome (CSS CDN) -->
                                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" />


                                <div>
                                    <label for="role" class="block text-sm font-medium text-gray-900 dark:text-white">Role</label>
                                    <select name="role" id="role"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                        required>
                                        <option value="" selected disabled>Pilih Role</option>
                                        <option value="user">User</option>
                                        <option value="admin">Admin</option>
                                        <option value="superadmin">Superadmin</option>
                                        <option value="support_admin">support_admin</option>
                                    </select>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal edit user-->
                <div id="editUserModal" tabindex="-1" aria-hidden="true"
                class="fixed inset-0 z-[1100] hidden w-full min-h-screen p-4 flex justify-center items-center bg-black bg-opacity-50 transition-opacity duration-300">
                    <div class="relative w-full max-w-md transform transition-all duration-300 opacity-0 scale-95" id="editUserModalContent">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Edit User
                                </h3>
                                <button type="button" id="closeEditModal"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 011.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <form id="editUserForm" method="POST" class="p-6 space-y-4">
                                <input type="hidden" name="_from" value="edit">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label for="editName" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                                    <input type="text" name="name" id="editName"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                        required>
                                </div>
                                <div>
                                    <label for="editRole" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Role</label>
                                    <select id="editRole" name="role"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                                        <option value="user">User</option>
                                        <option value="admin">Admin</option>
                                        <option value="superadmin">Superadmin</option>
                                        <option value="support_admin">support_admin</option>
                                    </select>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-4 py-2 text-center">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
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
        {{-- javascript tombol navigasi tabel --}}
        {{-- <script>
            function scrollTable(amount) {
                const container = document.getElementById('table-container');
                if (container) {
                    container.scrollBy({
                        left: amount,
                        behavior: 'smooth'
                    });
                }
            }

            function checkScrollButtons() {
                const container = document.getElementById('table-container');
                const scrollButtons = document.getElementById('scroll-buttons');
                if (container.scrollWidth > container.clientWidth) {
                    scrollButtons.classList.remove('hidden');
                } else {
                    scrollButtons.classList.add('hidden');
                }
            }

            window.addEventListener('load', checkScrollButtons);
            window.addEventListener('resize', checkScrollButtons);
        </script> --}}
        {{-- js modal --}}
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // === EDIT USER MODAL ===
                const editModal = document.getElementById('editUserModal');
                const editModalContent = document.getElementById('editUserModalContent');
                const closeEditModal = document.getElementById('closeEditModal');

                document.querySelectorAll('.edit-user-btn').forEach(button => {
                    button.addEventListener('click', async function () {
                        const userId = this.dataset.userId;

                        try {
                            const response = await fetch(`/get_user/${userId}`);
                            const user = await response.json();

                            document.getElementById('editName').value = user.name;
                            document.getElementById('editRole').value = user.role;
                            document.getElementById('editUserForm').action = `/update_user/${userId}`;

                            editModal.classList.remove('hidden');
                            setTimeout(() => {
                                editModalContent.classList.remove('opacity-0', 'scale-95');
                                editModalContent.classList.add('opacity-100', 'scale-100');
                            }, 10);
                        } catch (error) {
                            alert('Gagal mengambil data user.');
                        }
                    });
                });

                closeEditModal.addEventListener('click', () => {
                    editModalContent.classList.add('opacity-0', 'scale-95');
                    editModalContent.classList.remove('opacity-100', 'scale-100');
                    setTimeout(() => {
                        editModal.classList.add('hidden');
                    }, 300); // Sesuai durasi animasi
                });

                // === TAMBAH USER MODAL ===
                const tambahModal = document.getElementById('tambah-user-modal');
                const tambahModalContent = document.getElementById('tambahUserModalContent');

                document.querySelectorAll('[data-modal-show="tambah-user-modal"]').forEach(button => {
                    button.addEventListener('click', () => {
                        tambahModal.classList.remove('hidden');
                        setTimeout(() => {
                            tambahModalContent.classList.remove('opacity-0', 'scale-95');
                            tambahModalContent.classList.add('opacity-100', 'scale-100');
                        }, 10);
                    });
                });

                document.querySelectorAll('[data-modal-hide="tambah-user-modal"]').forEach(button => {
                    button.addEventListener('click', () => {
                        tambahModalContent.classList.add('opacity-0', 'scale-95');
                        tambahModalContent.classList.remove('opacity-100', 'scale-100');
                        setTimeout(() => {
                            tambahModal.classList.add('hidden');
                        }, 300);
                    });
                });
            });
        </script>

        {{-- <script>
            document.addEventListener('DOMContentLoaded', () => {
                const modal = document.getElementById('editUserModal');
                const closeModal = document.getElementById('closeEditModal');

                document.querySelectorAll('.edit-user-btn').forEach(button => {
                    button.addEventListener('click', async function () {
                        const userId = this.dataset.userId;

                        try {
                            const response = await fetch(`/get_user/${userId}`);
                            const user = await response.json();

                            document.getElementById('editName').value = user.name;
                            document.getElementById('editRole').value = user.role;
                            document.getElementById('editUserForm').action = `/update_user/${userId}`;

                            modal.classList.remove('hidden');
                        } catch (error) {
                            alert('Gagal mengambil data user.');
                        }
                    });
                });

                closeModal.addEventListener('click', () => {
                    modal.classList.add('hidden');
                });
            });
        </script> --}}
        {{-- js modal hapus --}}
        <script>
            function confirmDelete(id) {
                Swal.fire({
                    title: 'Hapus User?',
                    text: "Yakin ingin menghapus user ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e3342f',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Buat dan submit form secara dinamis
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/hapususer/${id}`;

                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'DELETE';
                        form.appendChild(methodInput);

                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = '{{ csrf_token() }}';
                        form.appendChild(csrfInput);

                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        </script>
        {{-- js notifikasi --}}
        <script>
            @if (session('create_success'))
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: '{{ session('create_success') }}',
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif

            @if (session('update_success'))
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: '{{ session('update_success') }}',
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif

            @if (session('delete_success'))
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: '{{ session('delete_success') }}',
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif
        </script>
        {{-- js mata --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toggle = document.getElementById('toggle-password');
                const input = document.getElementById('password');
                const icon = document.getElementById('password-icon');

                toggle.addEventListener('click', function () {
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    icon.classList.toggle('fa-eye', !isPassword);
                    icon.classList.toggle('fa-eye-slash', isPassword);
                });
            });
        </script>
        <script src="//unpkg.com/alpinejs" defer></script>
        <!-- Inisialisasi ikon Lucide -->
        <script>
            lucide.createIcons();
        </script>
        {{-- js error input user --}}
        <script>
            @if ($errors->any())
                const formContext = @json(old('_from')); // Ambil context: 'create' atau 'edit'
                const title = formContext === 'edit' ? 'Gagal Mengubah User' : 'Gagal Menambahkan User';

                Swal.fire({
                    icon: 'error',
                    title: title,
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                    confirmButtonColor: '#3085d6'
                }).then(() => {
                    if (formContext === 'edit') {
                        document.getElementById('edit-user-modal').classList.remove('hidden');
                        document.getElementById('editUserModalContent').classList.remove('opacity-0', 'scale-95');
                    } else {
                        document.getElementById('tambah-user-modal').classList.remove('hidden');
                        document.getElementById('tambahUserModalContent').classList.remove('opacity-0', 'scale-95');
                    }
                });
            @endif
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
