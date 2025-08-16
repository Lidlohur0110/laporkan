<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>LAPORKAN - Pengaduan</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        <link rel="icon" href="{{ asset('image/logo_bulat2revisi.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /* ! tailwindcss v3.4.1 | MIT License | https://tailwindcss.com */*,::after,::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}::after,::before{--tw-content:''}:host,html{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}body{margin:0;line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,pre,samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}small{font-size:80%}sub,sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}button,input,optgroup,select,textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;color:inherit;margin:0;padding:0}button,select{text-transform:none}[type=button],[type=reset],[type=submit],button{-webkit-appearance:button;background-color:transparent;background-image:none}:-moz-focusring{outline:auto}:-moz-ui-invalid{box-shadow:none}progress{vertical-align:baseline}::-webkit-inner-spin-button,::-webkit-outer-spin-button{height:auto}[type=search]{-webkit-appearance:textfield;outline-offset:-2px}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}summary{display:list-item}blockquote,dd,dl,figure,h1,h2,h3,h4,h5,h6,hr,p,pre{margin:0}fieldset{margin:0;padding:0}legend{padding:0}menu,ol,ul{list-style:none;margin:0;padding:0}dialog{padding:0}textarea{resize:vertical}input::placeholder,textarea::placeholder{opacity:1;color:#9ca3af}[role=button],button{cursor:pointer}:disabled{cursor:default}audio,canvas,embed,iframe,img,object,svg,video{display:block;vertical-align:middle}img,video{max-width:100%;height:auto}[hidden]{display:none}*, ::before, ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }.absolute{position:absolute}.relative{position:relative}.-left-20{left:-5rem}.top-0{top:0px}.-bottom-16{bottom:-4rem}.-left-16{left:-4rem}.-mx-3{margin-left:-0.75rem;margin-right:-0.75rem}.mt-4{margin-top:1rem}.mt-6{margin-top:1.5rem}.flex{display:flex}.grid{display:grid}.hidden{display:none}.aspect-video{aspect-ratio:16 / 9}.size-12{width:3rem;height:3rem}.size-5{width:1.25rem;height:1.25rem}.size-6{width:1.5rem;height:1.5rem}.h-12{height:3rem}.h-40{height:10rem}.h-full{height:100%}.min-h-screen{min-height:100vh}.w-full{width:100%}.w-\[calc\(100\%\+8rem\)\]{width:calc(100% + 8rem)}.w-auto{width:auto}.max-w-\[877px\]{max-width:877px}.max-w-2xl{max-width:42rem}.flex-1{flex:1 1 0%}.shrink-0{flex-shrink:0}.grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.flex-col{flex-direction:column}.items-start{align-items:flex-start}.items-center{align-items:center}.items-stretch{align-items:stretch}.justify-end{justify-content:flex-end}.justify-center{justify-content:center}.gap-2{gap:0.5rem}.gap-4{gap:1rem}.gap-6{gap:1.5rem}.self-center{align-self:center}.overflow-hidden{overflow:hidden}.rounded-\[10px\]{border-radius:10px}.rounded-full{border-radius:9999px}.rounded-lg{border-radius:0.5rem}.rounded-md{border-radius:0.375rem}.rounded-sm{border-radius:0.125rem}.bg-\[\#FF2D20\]\/10{background-color:rgb(255 45 32 / 0.1)}.bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity))}.bg-gradient-to-b{background-image:linear-gradient(to bottom, var(--tw-gradient-stops))}.from-transparent{--tw-gradient-from:transparent var(--tw-gradient-from-position);--tw-gradient-to:rgb(0 0 0 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.via-white{--tw-gradient-to:rgb(255 255 255 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #fff var(--tw-gradient-via-position), var(--tw-gradient-to)}.to-white{--tw-gradient-to:#fff var(--tw-gradient-to-position)}.stroke-\[\#FF2D20\]{stroke:#FF2D20}.object-cover{object-fit:cover}.object-top{object-position:top}.p-6{padding:1.5rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.py-10{padding-top:2.5rem;padding-bottom:2.5rem}.px-3{padding-left:0.75rem;padding-right:0.75rem}.py-16{padding-top:4rem;padding-bottom:4rem}.py-2{padding-top:0.5rem;padding-bottom:0.5rem}.pt-3{padding-top:0.75rem}.text-center{text-align:center}.font-sans{font-family:Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji}.text-sm{font-size:0.875rem;line-height:1.25rem}.text-sm\/relaxed{font-size:0.875rem;line-height:1.625}.text-xl{font-size:1.25rem;line-height:1.75rem}.font-semibold{font-weight:600}.text-black{--tw-text-opacity:1;color:rgb(0 0 0 / var(--tw-text-opacity))}.text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.underline{-webkit-text-decoration-line:underline;text-decoration-line:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.shadow-\[0px_14px_34px_0px_rgba\(0\2c 0\2c 0\2c 0\.08\)\]{--tw-shadow:0px 14px 34px 0px rgba(0,0,0,0.08);--tw-shadow-colored:0px 14px 34px 0px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.ring-1{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.ring-transparent{--tw-ring-color:transparent}.ring-white\/\[0\.05\]{--tw-ring-color:rgb(255 255 255 / 0.05)}.drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.06\)\]{--tw-drop-shadow:drop-shadow(0px 4px 34px rgba(0,0,0,0.06));filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.25\)\]{--tw-drop-shadow:drop-shadow(0px 4px 34px rgba(0,0,0,0.25));filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.transition{transition-property:color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.duration-300{transition-duration:300ms}.selection\:bg-\[\#FF2D20\] *::selection{--tw-bg-opacity:1;background-color:rgb(255 45 32 / var(--tw-bg-opacity))}.selection\:text-white *::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.selection\:bg-\[\#FF2D20\]::selection{--tw-bg-opacity:1;background-color:rgb(255 45 32 / var(--tw-bg-opacity))}.selection\:text-white::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.hover\:text-black:hover{--tw-text-opacity:1;color:rgb(0 0 0 / var(--tw-text-opacity))}.hover\:text-black\/70:hover{color:rgb(0 0 0 / 0.7)}.hover\:ring-black\/20:hover{--tw-ring-color:rgb(0 0 0 / 0.2)}.focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.focus-visible\:ring-1:focus-visible{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.focus-visible\:ring-\[\#FF2D20\]:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 45 32 / var(--tw-ring-opacity))}@media (min-width: 640px){.sm\:size-16{width:4rem;height:4rem}.sm\:size-6{width:1.5rem;height:1.5rem}.sm\:pt-5{padding-top:1.25rem}}@media (min-width: 768px){.md\:row-span-3{grid-row:span 3 / span 3}}@media (min-width: 1024px){.lg\:col-start-2{grid-column-start:2}.lg\:h-16{height:4rem}.lg\:max-w-7xl{max-width:80rem}.lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.lg\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.lg\:flex-col{flex-direction:column}.lg\:items-end{align-items:flex-end}.lg\:justify-center{justify-content:center}.lg\:gap-8{gap:2rem}.lg\:p-10{padding:2.5rem}.lg\:pb-10{padding-bottom:2.5rem}.lg\:pt-0{padding-top:0px}.lg\:text-\[\#FF2D20\]{--tw-text-opacity:1;color:rgb(255 45 32 / var(--tw-text-opacity))}}@media (prefers-color-scheme: dark){.dark\:block{display:block}.dark\:hidden{display:none}.dark\:bg-black{--tw-bg-opacity:1;background-color:rgb(0 0 0 / var(--tw-bg-opacity))}.dark\:bg-zinc-900{--tw-bg-opacity:1;background-color:rgb(24 24 27 / var(--tw-bg-opacity))}.dark\:via-zinc-900{--tw-gradient-to:rgb(24 24 27 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #18181b var(--tw-gradient-via-position), var(--tw-gradient-to)}.dark\:to-zinc-900{--tw-gradient-to:#18181b var(--tw-gradient-to-position)}.dark\:text-white\/50{color:rgb(255 255 255 / 0.5)}.dark\:text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:text-white\/70{color:rgb(255 255 255 / 0.7)}.dark\:ring-zinc-800{--tw-ring-opacity:1;--tw-ring-color:rgb(39 39 42 / var(--tw-ring-opacity))}.dark\:hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:hover\:text-white\/70:hover{color:rgb(255 255 255 / 0.7)}.dark\:hover\:text-white\/80:hover{color:rgb(255 255 255 / 0.8)}.dark\:hover\:ring-zinc-700:hover{--tw-ring-opacity:1;--tw-ring-color:rgb(63 63 70 / var(--tw-ring-opacity))}.dark\:focus-visible\:ring-\[\#FF2D20\]:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 45 32 / var(--tw-ring-opacity))}.dark\:focus-visible\:ring-white:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 255 255 / var(--tw-ring-opacity))}}
            </style>
        @endif
    </head>
    <body class="bg-gradient-to-r from-indigo-100 via-purple-100 to-indigo-200 text-gray-900">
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
            <div id="mobile-menu" class="lg:hidden fixed inset-0 bg-black bg-opacity-90 hidden transition-all duration-300 ease-in-out z-40">
                {{-- <div class="flex justify-end p-4">
                    <button id="close-mobile-menu" class="text-white text-3xl">×</button>
                </div> --}}
                <div class="flex justify-center items-center h-full">
                    <nav class="flex flex-col space-y-6 text-white text-lg text-center"> <!-- Perkecil ukuran font di mobile -->
                        <span class="text-2xl font-bold italic tracking-wider">
                            <a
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

        <!-- Main Content -->
        <div class="mt-10 px-4 sm:px-6 lg:px-8">
            <!-- Decorative Line -->
            <div class="mb-12 mx-auto w-24 h-1 bg-gradient-to-r from-indigo-600 to-purple-600"></div>

            <!-- Title and Description Section -->
            <div class="space-y-1 text-center mt-16"> <!-- Diperlebar menjadi mt-16 -->
                <h1 class="text-3xl font-semibold text-indigo-700">Ajukan Pengaduan Anda</h1>
                <p class="text-lg text-gray-600">Menuju Kecamatan Pekalongan Selatan yang Lebih Baik</p>
            </div>

                <!-- Form -->
            <div class="bg-gradient-to-br from-white to-gray-100 p-8 md:p-12 rounded-xl shadow-2xl max-w-3xl mx-auto mt-12 mb-20">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-800 mb-3 text-center font-montserrat leading-tight">Form Pengaduan Laporkan</h2>
                <p class="text-sm sm:text-base text-gray-600 text-center mb-6 font-montserrat max-w-lg mx-auto">Adukan keluhan Anda kepada kami secara mudah dan cepat</p>
                <form class="space-y-8" action="{{ url('pengaduanstore2') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Aduan Textarea -->
                    <div>
                        <label for="aduan" class="block text-lg font-semibold text-gray-800 mb-4">Isi Aduan</label>
                        <textarea id="aduan" rows="4" class="w-full p-4 text-lg rounded-lg border border-gray-300 focus:ring focus:ring-blue-500 focus:outline-none bg-white text-gray-800 placeholder-gray-400 shadow-md transition-all duration-300" placeholder="Masukkan aduan dengan jelas dan lengkap..." name="nama_aduan" required></textarea>
                    </div>

                    <!-- Alamat Textarea -->
                    <div>
                        <label for="alamat" class="block text-lg font-semibold text-gray-800 mb-4">Alamat Lokasi Kejadian</label>
                        <textarea id="alamat" rows="4" class="w-full p-4 text-lg rounded-lg border border-gray-300 focus:ring focus:ring-blue-500 focus:outline-none bg-white text-gray-800 placeholder-gray-400 shadow-md transition-all duration-300" placeholder="Contoh: Kelurahan, Jln, Gang..." name="alamat" required></textarea>
                    </div>

                    <!-- Upload Section -->
                    <div class="mb-6">
                        <label class="block text-lg font-semibold text-gray-800 mb-4" for="file_input">Unggah Bukti</label>
                        <div
                            class="flex flex-col items-center justify-center border-2 border-dashed border-blue-400 rounded-xl bg-white p-6 shadow-md transition-all duration-300 hover:bg-blue-100"
                            ondragover="event.preventDefault();"
                            ondrop="handleDrop(event)"
                        >
                            <!-- Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500 mb-3 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 9l5-5 5 5M12 4v12"/>
                            </svg>

                            <p class="text-gray-600 text-base mb-1">Seret & jatuhkan berkas di sini</p>
                            <p class="text-sm text-gray-500 mb-4">atau</p>

                            <!-- Label sebagai trigger -->
                            <label for="bukti" class="cursor-pointer bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg shadow-md transition">
                                Pilih Berkas
                            </label>

                            <p class="text-sm text-gray-500 italic mt-4">
                                Jika file lebih dari satu, ubah dalam bentuk satu file
                            </p>

                            <!-- Info format dan ukuran file -->
                            <div class="mt-2 p-3 bg-blue-100 border border-blue-300 rounded-lg text-sm text-blue-700 shadow-sm">
                                <strong>Format diizinkan:</strong> JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX, TXT, ZIP, RAR<br>
                                <strong>Maksimal ukuran:</strong> <span class="font-semibold">1 MB</span>
                            </div>


                            <!-- Input file tersembunyi -->
                            <input
                                id="bukti"
                                name="bukti"
                                type="file"
                                required
                                style="display: none"
                                onchange="showSelectedFiles(this)"
                                accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip,.rar"
                            >

                            <!-- Daftar file -->
                            <div id="fileList" class="mt-3 text-sm text-gray-600"></div>
                        </div>
                    </div>

                    <!-- Select Dropdown (Kategori Aduan) -->
                    <div>
                        <label for="category_id" class="block text-lg font-semibold text-gray-800 mb-4">Pilih Jenis Layanan</label>
                        <select id="category_id" class="w-full p-5 text-xl rounded-lg border border-gray-300 focus:ring focus:ring-blue-500 focus:outline-none bg-white text-gray-800 shadow-md cursor-pointer appearance-none transition-all duration-300" name="category_id" required>
                            @foreach ($category as $item)
                                <option value="{{ $item->id }}">{{ $item->jenis_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Select Dropdown (Jenis Aduan) -->

                    <!-- reCAPTCHA -->
                    <div class="text-center">
                        <div class="inline-block overflow-hidden" style="transform:scale(0.85); transform-origin:0 0;">
                            <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                        </div>

                        @if ($errors->any())
                            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg shadow">
                                <ul class="list-disc list-inside text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center mt-6">
                        <button type="submit" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 focus:ring focus:ring-blue-500 focus:outline-none transform transition-all duration-300 hover:scale-105 shadow-lg">
                            Kirim Aduan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- footer --}}
        <footer class="w-full bg-gray-900 ">
                <!-- Footer Bottom -->
                <div class="mt-12 border-t border-gray-700 pt-6 text-center py-16">
                    <p class="text-sm text-gray-400">&copy; 2024 LAPORKAN. Semua Hak Dilindungi.</p>
                    <p class="text-sm text-gray-400">Alamat Laporkan | Email: laporkan@gmail.com</p>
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
        {{-- js upload--}}
        <script>
            function showSelectedFiles(input) {
                const fileList = document.getElementById('fileList');
                fileList.innerHTML = "";

                for (const file of input.files) {
                    const p = document.createElement("p");
                    p.textContent = `📄 ${file.name}`;
                    fileList.appendChild(p);
                }
            }

            function handleDrop(event) {
                event.preventDefault();
                const files = event.dataTransfer.files;

                const input = document.getElementById('bukti');
                const dataTransfer = new DataTransfer();
                for (const file of files) {
                    dataTransfer.items.add(file);
                }
                input.files = dataTransfer.files;

                showSelectedFiles(input);
            }
        </script>
        {{-- js notifikasi --}}
        <script>
            @if ($errors->has('bukti'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: '{{ $errors->first('bukti') }}',
                });
            @endif

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                });
            @endif
        </script>
        {{-- js bukti--}}
        <script>
            document.getElementById('bukti').addEventListener('change', function () {
                const allowedTypes = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'zip', 'rar'];
                const maxSize = 1024; // 1 MB
                const file = this.files[0];

                if (file) {
                    const ext = file.name.split('.').pop().toLowerCase();
                    if (!allowedTypes.includes(ext)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Format tidak didukung!',
                            text: 'Hanya file: ' + allowedTypes.join(', ')
                        });
                        this.value = '';
                        return;
                    }

                    if (file.size > maxSize * 1024) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran terlalu besar!',
                            text: 'Ukuran file maksimal 1 MB.'
                        });
                        this.value = '';
                    }
                }
            });
        </script>
        {{-- js warning --}}
        <script>
            document.querySelector("form").addEventListener("submit", function(e) {
                const aduan = document.getElementById("aduan").value.trim();
                const alamat = document.getElementById("alamat").value.trim();
                const bukti = document.getElementById("bukti").files.length;
                const kategori = document.getElementById("category_id").value;
                const jenis = document.getElementById("jenis_aduan").value;

                if (!aduan || !alamat || !bukti || !kategori || !jenis) {
                    e.preventDefault(); // Cegah form dari pengiriman
                    alert("Harap lengkapi semua kolom sebelum mengirimkan aduan!");
                }
            });
        </script>
    </body>
</html>














