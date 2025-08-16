<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
        <title>LAPORKAN - Detail Aduan</title>
        <link rel="stylesheet" href="css/style.css">
        <!-- FontAwesome CDN untuk ikon -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <link rel="icon" href="{{ asset('image/logo_bulat2revisi.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        <style>
            /* Menambahkan sedikit custom style untuk tombol Kirim Komentar */
            .btn-kirim-komentar {
                background-color: #1E40AF;
                color: white;
                font-weight: 600;
                border-radius: 0.375rem;
                padding: 0.75rem 1.5rem;
                border: none;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .btn-kirim-komentar:hover {
                background-color: #2563EB;
                transform: scale(1.05);
            }

            .btn-kirim-komentar:disabled {
                background-color: #B0BEC5;
                cursor: not-allowed;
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

    <body class="bg-gray-50">
        <!-- Header -->
        <header class="bg-blue-600 text-white py-4">
            <div class="container mx-auto text-center">
                <h1 class="text-4xl font-bold">Detail Aduan</h1>
                <p class="mt-2 text-lg">Informasi Terbaru Status Aduan</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="py-12">
            <div class="container mx-auto px-4">
                <!-- Flexbox container untuk Detail Aduan dan Riwayat aduan lain -->
                <div class="flex flex-col lg:flex-row gap-6">
                    <!-- Kolom Kiri: Detail Aduan dan Status -->
                    <div class="flex flex-col gap-6 w-full lg:w-3/5">
                        <!-- Detail Aduan -->
                        <div class="bg-white rounded-lg shadow-lg p-4 md:p-6 w-full">
                            @if (!$pengaduan)
                                <h2 class="text-2xl font-semibold text-red-600">Kode aduan tidak ditemukan</h2>
                            @else
                                <!-- Header (Kode, Status, Jenis Aduan) -->
                                <div class="mb-6 pb-4 border-b-4 border-blue-600 flex items-center justify-between flex-wrap gap-y-2">
                                    <!-- Kode -->
                                    <h2 class="text-sm md:text-3xl font-semibold text-blue-700 truncate">
                                        {{ $pengaduan->kode }}
                                    </h2>

                                    <!-- Status dan Jenis Aduan -->
                                    <div class="flex items-center space-x-2">
                                        <!-- Status -->
                                        <span class="px-4 md:px-6 py-2 text-sm md:text-base capitalize {{
                                                    $pengaduan->status == 'terkirim' ? 'bg-blue-500 focus:ring-blue-500' :
                                                    ($pengaduan->status == 'proses' ? 'bg-orange-500 focus:ring-orange-500' :
                                                    ($pengaduan->status == 'ditolak' ? 'bg-red-500 focus:ring-red-500' :
                                                    ($pengaduan->status == 'selesai' ? 'bg-green-500 focus:ring-green-500' : 'text-gray-500 focus:ring-gray-500')))
                                                }} text-white font-semibold rounded-lg shadow-lg text-center">
                                            {{ $pengaduan->status }}
                                        </span>
                                        @isset($pengaduan->jenis_aduan)
                                            
                                        <span class="px-4 md:px-6 py-2 text-sm md:text-base bg-yellow-500 text-white font-semibold rounded-lg shadow-lg text-center">
                                            {{ $pengaduan->jenis_aduan }}
                                        </span>
                                        @endisset
                                        <!-- Jenis Aduan -->
                                    </div>
                                </div>

                                <!-- Modal Gambar -->
                                <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center hidden z-50 p-4">
                                    <div class="rounded-lg overflow-hidden w-full max-w-3xl relative">
                                        <!-- Gambar -->
                                        <img id="modalImage" src="" alt="Gambar Modal"
                                            class="w-full h-auto object-contain max-h-[80vh] transition-all duration-300 cursor-zoom-in"
                                            onclick="toggleZoom(this)">

                                        <!-- Tombol Tutup di bawah gambar (tanpa background putih) -->
                                        <div class="flex justify-center mt-4">
                                            <button onclick="closeImageModal()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-all">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>


                                <!-- Gambar Aduan -->
                                <div class="mb-6 overflow-hidden">
                                    @if ($pengaduan->bukti && Str::endsWith(mime_content_type(public_path($pengaduan->bukti)), ['image/jpeg', 'image/png', 'image/gif']))
                                        <img
                                            src="{{ asset($pengaduan->bukti) }}"
                                            alt="Aduan"
                                            class="w-full h-full object-cover object-center rounded-lg shadow-md cursor-pointer transition-all duration-300"
                                            onclick="toggleImageModal(this)"
                                        >
                                    @else
                                        <img
                                            src="{{ asset('image/logo.png') }}"
                                            alt="Fallback Aduan"
                                            class="w-full h-full object-cover object-center rounded-lg shadow-md cursor-pointer transition-all duration-300"
                                            onclick="toggleImageModal(this)"
                                        >
                                    @endif
                                </div>

                                <!-- Detail Aduan -->
                                <div class="text-gray-600 leading-relaxed text-sm">
                                    <p class="mb-2 text-center md:text-left">
                                        {{ $pengaduan->alamat }}, {{ $pengaduan->created_at }}
                                    </p>

                                    @php
                                        $filteredNamaAduan = $pengaduan->nama_aduan;
                                        foreach ($katatidakpantas as $kata) {
                                            $filteredNamaAduan = str_ireplace($kata, str_repeat('*', strlen($kata)), $filteredNamaAduan);
                                        }
                                    @endphp

                                    <p class="mb-4 font-semibold text-gray-800 text-center md:text-left">
                                        {{ $filteredNamaAduan }}
                                    </p>
                                </div>


                                <!-- Bagikan Link -->
                                <div class="mt-4 flex justify-center md:justify-start items-center space-x-4">
                                    <!-- Tombol Bagikan -->
                                    <button id="copyLink" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-xl shadow hover:bg-blue-700 transition-all duration-300">
                                        <span class="text-base">Bagikan Link</span>
                                        <i class="fas fa-share-alt text-white text-lg"></i>
                                    </button>
                                </div>
                            @endif
                        </div>

                        @if ($pengaduan)
                            <!-- Kontainer Status -->
                            <div class="bg-white rounded-lg shadow-lg p-6 w-full">                                <!-- Judul Status -->
                                <div class="text-center mb-6 pb-4 border-b-4 border-blue-600">
                                    <h3 class="text-xl font-semibold text-blue-600">STATUS</h3>
                                </div>
                                <!-- Daftar Status dengan Scroll -->
                                <div class="space-y-4 max-h-96 overflow-y-auto">
                                    <!-- Komentar dari Database -->
                                    @foreach($pengaduan->comments as $comment)
                                        <div class="flex items-start space-x-3 p-4 rounded-lg border border-gray-200 bg-white">
                                            <!-- Status Icon -->
                                            <div class="flex items-center space-x-2 pt-1">
                                                <div class="w-4 h-4 rounded-full border-2
                                                    {{ $comment->status == 'terkirim' ? 'border-blue-500 bg-blue-500' : '' }}
                                                    {{ $comment->status == 'proses' ? 'border-orange-500 bg-orange-500' : '' }}
                                                    {{ $comment->status == 'ditolak' ? 'border-red-500 bg-red-500' : '' }}
                                                    {{ $comment->status == 'selesai' ? 'border-green-500 bg-green-500' : '' }}">
                                                </div>
                                                <span class="text-sm font-semibold
                                                    {{ $comment->status == 'terkirim' ? 'text-blue-500' : '' }}
                                                    {{ $comment->status == 'proses' ? 'text-orange-600' : '' }}
                                                    {{ $comment->status == 'ditolak' ? 'text-red-500' : '' }}
                                                    {{ $comment->status == 'selesai' ? 'text-green-600' : '' }}">
                                                    {{ $comment->status }}
                                                </span>
                                            </div>

                                            <!-- Info Komentar -->
                                            <div class="flex-1">
                                                <div class="flex justify-between items-center">
                                                    <p class="text-xs text-gray-500">{{ $comment->created_at->format('d-m-Y H:i') }}</p>
                                                </div>
                                                <p class="text-sm font-bold text-black">
                                                    {{ $comment->status == 'terkirim' && $comment->user_id === null ? 'Admin Kecamatan' : ($comment->user->name ?? 'Sistem') }}
                                                </p>
                                                <p class="text-sm text-gray-700">{{ $comment->comment }}</p>

                                                @if($comment->attachment)
                                                <a href="{{ asset('storage/' . $comment->attachment) }}"
                                                        class="inline-block mt-2 px-3 py-1 text-sm text-white bg-blue-600 hover:bg-blue-700 font-semibold rounded-full">
                                                        Lihat Bukti
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Riwayat Aduan Lain -->
                    <aside class="bg-white rounded-lg shadow-lg p-6 w-full lg:w-2/5">
                        <div class="text-center mb-6 pb-4 border-b-4 border-blue-600">
                            <h3 class="text-xl font-semibold text-blue-600">Riwayat Aduan Lain</h3>
                        </div>
                        <ul class="space-y-6">
                            @foreach ($complaint as $item)
                                @php
                                    $filteredNamaAduan = $item->nama_aduan;
                                    foreach ($katatidakpantas as $kata) {
                                        $filteredNamaAduan = str_ireplace($kata, str_repeat('*', strlen($kata)), $filteredNamaAduan);
                                    }
                                @endphp
                                <li class="flex items-center gap-4 py-4 bg-gray-100 rounded-lg">
                                    @if ($item->bukti && Str::endsWith(mime_content_type(public_path($item->bukti)), ['image/jpeg', 'image/png', 'image/gif']))
                                        <img src="{{ asset($item->bukti) }}" alt="Aduan" class="w-20 h-20 object-cover rounded-lg">
                                    @else
                                        <img src="{{ asset('image/logo.png') }}" alt="Fallback Aduan" class="w-20 h-20 object-cover rounded-lg">
                                    @endif

                                    {{-- Tambahkan min-w-0 agar truncate bisa bekerja di dalam flex --}}
                                    <div class="flex-1 min-w-0">
                                        <a href="{{ route('blog', $item->id) }}"
                                           class="block truncate text-base font-medium text-gray-800 hover:text-blue-600 w-full">
                                            {{ $filteredNamaAduan }}
                                        </a>
                                        <div class="text-sm text-gray-500 mt-2">{{ $item->created_at }}</div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                </div>
            </div>
        </main>
        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-4">
            <div class="container mx-auto text-center">
                <p>&copy; 2025 Detail Aduan. Semua hak Dilindungi.</p>
            </div>
        </footer>
        {{-- javascrip gambar --}}
        <script>
            // Fungsi untuk membuka modal gambar
            function toggleImageModal(imgElement) {
                const modal = document.getElementById('imageModal');
                const modalImage = document.getElementById('modalImage');
                const body = document.querySelector('body');

                modalImage.src = imgElement.src; // Atur gambar yang ditampilkan
                modalImage.style.cursor = "zoom-in"; // Kursor awal adalah plus

                modal.classList.remove('hidden');
                modal.classList.add('flex'); // Tampilkan modal
                body.classList.add('overflow-hidden'); // Hilangkan scroll di background
            }

            // Fungsi untuk menutup modal gambar
            function closeImageModal() {
                const modal = document.getElementById('imageModal');
                const body = document.querySelector('body');

                modal.classList.add('hidden');
                modal.classList.remove('flex'); // Sembunyikan modal
                body.classList.remove('overflow-hidden'); // Tampilkan kembali scroll
            }

            // Fungsi untuk toggle zoom pada gambar modal
            function toggleZoom(image) {
                if (image.classList.contains('zoomed')) {
                    image.classList.remove('zoomed');
                    image.style.transform = "scale(1)"; // Ukuran normal
                    image.style.cursor = "zoom-in"; // Atur kursor ke plus
                } else {
                    image.classList.add('zoomed');
                    image.style.transform = "scale(1.5)"; // Perbesar sedikit (1.5x)
                    image.style.cursor = "zoom-out"; // Atur kursor ke minus
                }
            }
        </script>
        {{-- Bagikan Aduan --}}
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const copyBtn = document.getElementById('copyLink');
                const linkToCopy = window.location.href;// ambil dari server

                copyBtn.addEventListener('click', async function () {
                    if (navigator.clipboard && window.isSecureContext) {
                        try {
                            await navigator.clipboard.writeText(linkToCopy);
                            showSuccessAlert();
                            return;
                        } catch (err) {
                            fallbackCopy();
                        }
                    } else {
                        fallbackCopy();
                    }

                    function fallbackCopy() {
                        const tempTextArea = document.createElement('textarea');
                        tempTextArea.value = linkToCopy;
                        tempTextArea.setAttribute('readonly', '');
                        tempTextArea.style.position = 'fixed';
                        tempTextArea.style.top = '-1000px';
                        tempTextArea.style.left = '-1000px';
                        document.body.appendChild(tempTextArea);

                        tempTextArea.select();
                        tempTextArea.setSelectionRange(0, 99999);

                        try {
                            document.execCommand('copy');
                        } catch (err) {
                            console.error('Fallback gagal:', err);
                        }

                        document.body.removeChild(tempTextArea);
                        showSuccessAlert();
                    }

                    function showSuccessAlert() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Link berhasil disalin!',
                            showConfirmButton: false,
                            timer: 2000,
                            position: 'center',
                            width: '28rem',
                            background: '#fff',
                            color: '#333',
                            iconColor: '#22c55e',
                            timerProgressBar: true,
                            showClass: {
                                popup: 'swal2-show',
                            },
                            hideClass: {
                                popup: 'swal2-hide',
                            },
                            customClass: {
                                popup: 'rounded-xl shadow-lg',
                            }
                        });

                    }
                });
            });
        </script>

        {{-- <script>
            document.addEventListener('DOMContentLoaded', () => {
                const copyBtn = document.getElementById('copyLink');
                const toast = document.getElementById('toastSuccess');
                const linkToCopy = "{{ url()->current() }}"; // langsung ambil dari server

                copyBtn.addEventListener('click', async function () {
                    if (navigator.clipboard && window.isSecureContext) {
                        try {
                            await navigator.clipboard.writeText(linkToCopy);
                            showToast();
                            return;
                        } catch (err) {
                            fallbackCopy();
                        }
                    } else {
                        fallbackCopy();
                    }

                    function fallbackCopy() {
                        const tempTextArea = document.createElement('textarea');
                        tempTextArea.value = linkToCopy;
                        tempTextArea.setAttribute('readonly', '');
                        tempTextArea.style.position = 'fixed';
                        tempTextArea.style.top = '-1000px';
                        tempTextArea.style.left = '-1000px';
                        document.body.appendChild(tempTextArea);

                        // hanya select tanpa focus
                        tempTextArea.select();
                        tempTextArea.setSelectionRange(0, 99999); // untuk iOS

                        try {
                            document.execCommand('copy');
                        } catch (err) {
                            console.error('Fallback gagal:', err);
                        }

                        document.body.removeChild(tempTextArea);
                        showToast();
                    }

                    function showToast() {
                        toast.classList.remove('opacity-0', 'pointer-events-none');
                        toast.classList.add('opacity-100');

                        setTimeout(() => {
                            toast.classList.remove('opacity-100');
                            toast.classList.add('opacity-0', 'pointer-events-none');
                        }, 2000);
                    }
                });
            });
        </script> --}}

        {{-- <script>
            document.addEventListener('DOMContentLoaded', () => {
                const copyBtn = document.getElementById('copyLink');
                const linkInput = document.getElementById('linkToCopy');
                const toast = document.getElementById('toastSuccess');

                copyBtn.addEventListener('click', async function () {
                    const text = linkInput.value;

                    if (navigator.clipboard && window.isSecureContext) {
                        try {
                            await navigator.clipboard.writeText(text);
                            showToast();
                        } catch (err) {
                            fallbackCopy();
                        }
                    } else {
                        fallbackCopy();
                    }

                    function fallbackCopy() {
                        const tempTextArea = document.createElement('textarea');
                        tempTextArea.value = text;
                        tempTextArea.setAttribute('readonly', '');
                        tempTextArea.style.position = 'absolute';
                        tempTextArea.style.left = '-9999px';
                        document.body.appendChild(tempTextArea);
                        tempTextArea.select();
                        document.execCommand('copy');
                        document.body.removeChild(tempTextArea);
                        showToast();
                    }

                    function showToast() {
                        toast.classList.remove('opacity-0', 'pointer-events-none');
                        toast.classList.add('opacity-100');

                        setTimeout(() => {
                            toast.classList.remove('opacity-100');
                            toast.classList.add('opacity-0', 'pointer-events-none');
                        }, 2000);
                    }
                });
            });
        </script> --}}

        <!-- JavaScript notifikasi-->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const copyBtn = document.getElementById('copyLink');
                const linkInput = document.getElementById('linkToCopy');
                const toast = document.getElementById('toastSuccess');

                copyBtn.addEventListener('click', function () {
                    // Pilih dan salin teks dari input tersembunyi
                    linkInput.select();
                    linkInput.setSelectionRange(0, 99999); // Untuk mobile support

                    // Eksekusi perintah salin
                    document.execCommand('copy');

                    // Tampilkan toast
                    toast.classList.remove('opacity-0', 'pointer-events-none');
                    toast.classList.add('opacity-100');

                    // Sembunyikan toast setelah 2 detik
                    setTimeout(() => {
                        toast.classList.remove('opacity-100');
                        toast.classList.add('opacity-0', 'pointer-events-none');
                    }, 2000);
                });
            });
        </script>

        {{-- <script>
            document.addEventListener('DOMContentLoaded', function () {
                const shareButton = document.getElementById('copyLink');

                shareButton.addEventListener('click', async function () {
                    try {
                        // Ambil elemen gambar utama
                        const imageElement = document.querySelector('.mb-6 img');

                        // Ambil isi konten artikel
                        const kode = document.querySelector('h2')?.textContent.trim() || 'Tidak ada kode';
                        const status = document.querySelector('span.capitalize')?.textContent.trim() || 'Tidak ada status';
                        const jenisAduan = document.querySelector('span.bg-yellow-500')?.textContent.trim() || 'Tidak ada jenis aduan';
                        const alamat = document.querySelector('div.text-gray-600 p')?.textContent.trim() || 'Tidak ada alamat';
                        const namaAduan = document.querySelector('div.text-gray-600 p:nth-of-type(2)')?.textContent.trim() || 'Tidak ada nama aduan';

                        // Gabungkan konten yang akan dibagikan
                        const contentText = `Informasi Pengaduan\n\nKode: ${kode}\nStatus: ${status}\nJenis Aduan: ${jenisAduan}\nAlamat: ${alamat}\nNama Aduan: ${namaAduan}`;

                        // Buat file teks dari detail aduan
                        const textBlob = new Blob([contentText], { type: 'text/plain' });
                        const textFile = new File([textBlob], 'informasi-pengaduan.txt', { type: 'text/plain' });

                        // Siapkan array file untuk dibagikan
                        const filesArray = [textFile];

                        // Jika gambar tersedia, tambahkan ke filesArray
                        if (imageElement) {
                            const response = await fetch(imageElement.src);
                            const blob = await response.blob();
                            const imageFile = new File([blob], 'gambar-aduan.jpg', { type: blob.type });
                            filesArray.push(imageFile);
                        }

                        // Jika perangkat mendukung berbagi file
                        if (navigator.canShare && navigator.canShare({ files: filesArray })) {
                            await navigator.share({
                                title: 'Informasi Pengaduan',
                                files: filesArray
                            });
                            console.log('Berhasil membagikan gambar dan detail aduan dalam satu proses');
                        } else {
                            // Gunakan clipboard sebagai cadangan
                            await navigator.clipboard.writeText(contentText);
                            alert('Detail aduan telah disalin ke clipboard!');
                        }
                    } catch (error) {
                        console.error('Terjadi kesalahan saat membagikan:', error);
                        alert('Gagal membagikan konten');
                    }
                });
            });

        </script> --}}
    </body>
</html>

