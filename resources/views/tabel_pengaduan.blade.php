<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>LAPORKAN - Tabel Pengaduan</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
        <script src="https://kit.fontawesome.com/a076d05399.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="sweetalert2.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="icon" href="{{ asset('image/logo_bulat2revisi.png') }}" alt="Logo Laporkan" class="h-96 w-96 mr-2">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        {{-- style css tabel --}}
        <style>
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f7fafc;
                margin: 0;
                padding: 0;
            }

            .table-wrapper {
                overflow-x: auto;
                margin-top: 20px;
                border-radius: 8px;
                background-color: transparent; /* transparan */
            }

            table {
                width: 100%;
                border-collapse: collapse;
                background-color: transparent; /* transparan */
                border-radius: 8px;
                overflow: hidden;
            }

            thead {
                background-color: #2563eb; /* biru */
                color: #ffffff;
            }

            th, td {
                padding: 12px 16px;
                font-size: 14px;
                text-align: left;
                border-bottom: 1px solid #e2e8f0; /* abu muda */
            }

            th {
                text-transform: capitalize;
                font-weight: 600;
                font-size: 15px;
            }

            tbody tr {
                transition: background-color 0.2s ease;
            }

            tbody tr:hover {
                background-color: #e5e7eb; /* hover abu muda */
            }

            .status-badge {
                padding: 5px 10px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 600;
                display: inline-block;
                text-transform: capitalize;
            }

            .status-terkirim {
                background-color: #dbeafe;
                color: #2563eb;
            }

            .status-proses {
                background-color: #fef3c7;
                color: #f59e0b;
            }

            .status-ditolak {
                background-color: #fee2e2;
                color: #ef4444;
            }

            .status-selesai {
                background-color: #d1fae5;
                color: #10b981;
            }

            .jam-wrapper {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                font-size: 13px;
                color: #333;
            }

            .jam-wrapper .time {
                color: #2563eb;
                font-weight: 600;
            }

            .jam-wrapper .date {
                color: #6b7280;
            }
        </style>

        {{-- css tambahan untuk responsif Humberger Menu --}}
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

        {{-- style dataTables --}}
        <style>
            /* Responsive Show Entries dan Search */
            @media (max-width: 640px) {
                div.dataTables_wrapper > div.row {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 10px;
                }

                div.dataTables_length, div.dataTables_filter {
                    width: 100%;
                    justify-content: center;
                    gap: 10px;
                }

                div.dataTables_length label,
                div.dataTables_filter label {
                    display: flex;
                    align-items: center;
                    gap: 5px;
                    font-size: 14px;
                }

                div.dataTables_filter input,
                div.dataTables_length select {
                    width: auto;
                    min-width: 80px;
                    padding: 6px 10px;
                    font-size: 14px;
                }
            }

            /* Bagian atas: Show entries + Search */
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                margin-bottom: 1rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .dataTables_wrapper .dataTables_length {
                margin-left: 1rem;
            }

            .dataTables_wrapper .dataTables_filter {
                margin-right: 1rem;
                justify-content: flex-end;
            }

            .dataTables_wrapper .dataTables_filter input {
                border: 1px solid #d1d5db;
                border-radius: 0.5rem;
                padding: 0.5rem 0.75rem;
                font-size: 14px;
                background: #f9fafb;
                transition: border 0.3s ease;
            }

            .dataTables_wrapper .dataTables_filter input:focus {
                border-color: #3b82f6;
            }

            .dataTables_wrapper .dataTables_length select {
                border: 1px solid #d1d5db;
                border-radius: 0.5rem;
                padding: 5px 8px;
                font-size: 14px;
                background: white;
                appearance: none;
            }

            /* Bagian Tabel */
            table.dataTable {
                width: 100%;
                border-collapse: collapse; /* <-- Ini penting! */
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                overflow: hidden;
                background-color: white;
            }

            table.dataTable th,
            table.dataTable td {
                border: 1px solid #e5e7eb; /* <-- Garis pembatas antar kolom dan baris */
            }

            table.dataTable thead {
                background-color: #2563eb;
                color: white;
            }

            table.dataTable thead th {
                padding: 1rem;
                font-size: 14px;
                font-weight: 600;
            }

            table.dataTable tbody td {
                padding: 1rem;
                font-size: 14px;
                color: #374151;
            }

            table.dataTable tbody tr:nth-child(odd) {
                background-color: #f9fafb;
            }

            table.dataTable tbody tr:nth-child(even) {
                background-color: #ffffff;
            }

            table.dataTable tbody tr:hover {
                background-color: #dbeafe;
            }

            /* Bagian bawah: Info + Pagination */
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                margin-top: 1rem;
                padding: 0.5rem 1rem;
                font-size: 14px;
                color: #6b7280;
            }

            /* Tombol Pagination */
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                margin: 0 0.25rem;
                padding: 0.375rem 0.75rem;
                border-radius: 0.5rem;
                background: #f9fafb;
                border: 1px solid #d1d5db;
                font-size: 14px;
                color: #374151 !important;
                transition: all 0.3s;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background: #3b82f6;
                color: #fff !important;
                border-color: #3b82f6;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background: #dbeafe;
                color: #1e40af !important;
            }

            /* Hilangkan background pembungkus tabel */
            .dataTables_wrapper {
                background: transparent;
                box-shadow: none;
            }
            /* Hilangkan efek biru pada input pencarian */
            #customSearchInput:focus {
                outline: none !important;
                box-shadow: none !important;
            }
            /* Hilangkan efek biru pada select jumlah halaman */
            .dataTables_wrapper .dataTables_length select:focus {
                outline: none !important;
                box-shadow: none !important;
            }
        </style>

        {{-- css tambahan tabel --}}
        <style>
            table {
                font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                font-size: 14px;
                color: #111827; /* warna teks seperti gambar kedua, lebih gelap */
            }

            th {
                background-color: #2563eb;
                color: white;
                font-weight: 600;
                text-align: center;
                padding: 12px 8px;
            }

            td {
                padding: 10px 8px;
                vertical-align: middle;
            }

            /* Kolom No: kasih titik */
            td:first-child::after {
                content: '.';
                margin-left: 2px;
            }

            /* Kolom Kode: diperlebar */
            td:nth-child(2), th:nth-child(2) {
                min-width: 140px; /* tambah lebar agar kode tidak mepet atau spasi */
            }

            /* Responsif Mobile */
            @media (max-width: 768px) {
                table {
                    font-size: 12px;
                }
                th, td {
                    padding: 8px 6px;
                }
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
        <!-- Sidebar dan Navbar -->
        <div class="flex h-screen bg-gray-100">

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

            <!-- Main Content -->
            <div class="flex-1  overflow-y-auto">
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
                    <!-- Judul Tabel -->
                    <h1 class="text-lg md:text-3xl font-semibold text-gray-800 whitespace-nowrap">Table Pengaduan</h1>

                    <!-- Dropdown Status -->
                    <div class="relative w-32 md:w-40 ml-auto">
                        <form method="GET" action="{{ url('tabel_pengaduan') }}">
                            <select name="status"
                                class="block w-full max-w-[12rem] appearance-none bg-white border border-gray-300 text-gray-700 text-sm md:text-base py-2 px-3 rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="terkirim" {{ request('status') == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                                <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="belum_selesai" {{ request('status') == 'belum_selesai' ? 'selected' : '' }}>Belum Selesai</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Table Section -->
                <div class="table-wrapper w-11/12 mx-auto">
                    <div class="overflow-x-auto" id="table-container">
                        <table id="tabelPengaduan">
                            <thead class="bg-blue-500 text-white">
                                <tr>
                                    <th class="px-4 py-4 text-center">No</th>
                                    <th class="px-4 py-4">Kode</th>
                                    <th class="px-4 py-4">Nama Aduan</th>
                                    <th class="px-4 py-4">Nama Pengadu</th>
                                    <th class="px-4 py-4">Kategori</th>
                                    <th class="px-4 py-4 text-center">Status</th>
                                    <th class="px-4 py-4">Pengaduan Dibuat</th>
                                    @php
                                        $role = auth()->user()->role;
                                    @endphp

                                    @if (in_array(auth()->user()->role, ['admin', 'superadmin', 'support_admin']))
                                        <th class="px-4 py-4 text-center">Aksi</th>
                                    @endif
                                    <th class="hidden">Extra Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengaduan as $item)
                                    <tr class="border-b hover:bg-gray-100">
                                        <td class="px-4 py-4 text-center">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-4">{{ $item->kode }}</td>
                                        <td class="px-4 py-4">{{ Str::words($item->nama_aduan, 5, '...') }}</td>
                                        <td class="px-4 py-4">{{ $item->nama_sesuai_ktp }}</td>
                                        <td class="px-4 py-4">{{ $item->category->jenis_kategori }}</td>
                                        <td class="px-4 py-4 text-center">
                                            <span class="
                                                px-3 py-1 rounded-full text-xs font-medium
                                                {{ $item->status == 'terkirim' ? 'bg-blue-100 text-blue-500' : '' }}
                                                {{ $item->status == 'proses' ? 'bg-orange-100 text-orange-600' : '' }}
                                                {{ $item->status == 'ditolak' ? 'bg-red-100 text-red-500' : '' }}
                                                {{ $item->status == 'selesai' ? 'bg-green-100 text-green-500' : '' }}
                                            ">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">
                                            <div class="jam-wrapper flex flex-col items-center md:items-start">
                                                 <span class="hidden">{{ $item->created_at->format('d M Y H:i') }}</span>
                                                <span class="time font-medium">{{ $item->created_at->format('H:i') }}</span>
                                                <span class="date text-gray-500 whitespace-nowrap">{{ $item->created_at->format('d M Y') }}</span>
                                            </div>
                                        </td>

                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center gap-4">
                                                @if (in_array(auth()->user()->role, ['admin', 'superadmin']))
                                                    <!-- Tombol Edit pakai Komponen -->
                                                    <x-pengaduan-edit-modal :pengaduan="$item" />
                                                @endif

                                                @if (in_array(auth()->user()->role, ['admin', 'superadmin', 'support_admin']))
                                                    <!-- Tombol Detail -->
                                                    <button @click="$dispatch('open-detail-modal-{{ $item->id }}')" class="text-blue-600 hover:text-blue-800">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" class="w-5 h-5 transition-transform duration-200 hover:scale-110">
                                                            <path d="M217.9 105.9L340.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L217.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1L32 320c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9z" />
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="hidden">
                                            {{ $item->email }}
                                            {{ $item->jenis_aduan }}
                                            {{ $item->no_hp }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- link modal --}}
                    @foreach ($pengaduan as $item)
                        <x-detail-aduan-modal :pengaduan="$item" />
                    @endforeach



                    <!-- Tombol Navigasi di pojok kanan bawah -->
                    {{-- <div id="scroll-buttons" class="fixed bottom-4 right-4 flex gap-2 z-50 hidden">
                        <button onclick="scrollTable(-100)" class="p-3 rounded-full bg-blue-500 text-white shadow-lg hover:bg-blue-600">
                            ⬅️
                        </button>
                        <button onclick="scrollTable(100)" class="p-3 rounded-full bg-blue-500 text-white shadow-lg hover:bg-blue-600">
                            ➡️
                        </button>
                    </div> --}}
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
        {{-- javascript dataTables --}}
        <script>
            $(document).ready(function () {
                $('#tabelPengaduan').DataTable({
                    responsive: true,
                    autoWidth: false,
                    language: {
                        lengthMenu: "Tampilkan _MENU_ Halaman",
                        zeroRecords: "Tidak ada data yang ditemukan",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                        infoFiltered: "(disaring dari _MAX_ total data)",
                        search: "Cari:",
                        paginate: {
                            first: "Awal",
                            last: "Akhir",
                            next: "Berikutnya",
                            previous: "Sebelumnya"
                        }
                    },
                    initComplete: function() {
                        var table = this.api(); // <- API instance DataTables
                        var searchDiv = $('div.dataTables_filter');
                        var searchInput = searchDiv.find('input');

                        if (searchInput.length) {
                            var placeholder = 'Cari data pengaduan..';
                            var originalInput = searchInput;

                             // Hapus teks "Cari:" bawaan
                            $('div.dataTables_filter label').contents().filter(function() {
                                return this.nodeType === 3;
                            }).remove();

                            // Sembunyikan input bawaan
                            originalInput.hide();

                            // Tambahkan input baru
                            searchDiv.append(`
                                <div style="display:flex;align-items:stretch;border:1px solid #ccc;border-radius:0.5rem;overflow:hidden;background:#fff;height:42px;max-width:360px;width:100%;">
                                    <span style="padding:0 12px;color:#6b7280;background:#f3f4f6;display:flex;align-items:center;justify-content:center;">
                                        <i class="fa fa-search"></i>
                                    </span>
                                    <input id="customSearchInput" type="search" placeholder="${placeholder}" style="border:none;outline:none;padding:10px;width:100%;font-size:14px;background:transparent;">
                                </div>
                            `);

                            // Buat input custom tetap trigger search DataTables
                            $('#customSearchInput').on('input', function() {
                                table.search(this.value).draw();
                            });
                        }

                        // Responsive mobile adjustment
                        if (window.innerWidth <= 640) {
                            $('div.dataTables_filter div').css({
                                'max-width': '250px',
                                'width': '90%'
                            });
                            $('div.dataTables_length, div.dataTables_filter').css({
                                'justify-content': 'center',
                                'padding': '0 10px'
                            });
                        }
                    }
                });
            });
        </script>

        {{-- js notifikasi --}}
        @if (session('update_success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    })

                    Toast.fire({
                        icon: 'success',
                        title: @json(session('update_success'))
                    })
                });
            </script>
        @endif

        {{-- js modal detail aduan --}}
        <script>
            function toggleModal(id) {
                const modal = document.getElementById(id);
                if (modal) {
                    modal.classList.toggle('hidden');
                }
            }
        </script>
        {{-- js kata kasar --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const kataKasar = ['goblok', 'anjing', 'tai', 'tolol', 'ngentot'];
                const sensor = '***'; // Ganti dengan bintang atau kata lain

                // Pilih semua kolom "Nama Aduan"
                const namaAduanCells = document.querySelectorAll('td:nth-child(3)');

                namaAduanCells.forEach(cell => {
                    let teks = cell.innerText.toLowerCase();
                    kataKasar.forEach(kata => {
                        const regex = new RegExp(kata, 'gi'); // case insensitive
                        teks = teks.replace(regex, sensor);
                    });
                    cell.innerText = teks;
                });
            });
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



{{-- <script>
    $(document).ready(function () {
        var table = $('#tabelPengaduan').DataTable({
            responsive: true,
            autoWidth: false,
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("pengaduan.data") }}',
                data: function (d) {
                    d.status = $('select[name=status]').val();
                    d.jenis_aduan = $('input[name=jenis_aduan]').val();
                    d.no_hp = $('input[name=no_hp]').val();
                    d.email = $('input[name=email]').val();
                }
            },
            language: {
                lengthMenu: "Tampilkan _MENU_ Halaman",
                zeroRecords: "Tidak ada data yang ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                search: "Cari:",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            },
            initComplete: function () {
                var api = this.api();
                var searchDiv = $('div.dataTables_filter');
                var searchInput = searchDiv.find('input');

                if (searchInput.length) {
                    var placeholder = 'Cari data pengaduan..';
                    searchInput.hide();
                    searchDiv.append(`
                        <div style="display:flex;align-items:stretch;border:1px solid #ccc;border-radius:0.5rem;overflow:hidden;background:#fff;height:42px;max-width:360px;width:100%;">
                            <span style="padding:0 12px;color:#6b7280;background:#f3f4f6;display:flex;align-items:center;justify-content:center;">
                                <i class="fa fa-search"></i>
                            </span>
                            <input id="customSearchInput" type="search" placeholder="${placeholder}" style="border:none;outline:none;padding:10px;width:100%;font-size:14px;background:transparent;">
                        </div>
                    `);

                    $('#customSearchInput').on('input', function () {
                        api.search(this.value).draw();
                    });
                }

                if (window.innerWidth <= 640) {
                    $('div.dataTables_filter div').css({
                        'max-width': '250px',
                        'width': '90%'
                    });
                    $('div.dataTables_length, div.dataTables_filter').css({
                        'justify-content': 'center',
                        'padding': '0 10px'
                    });
                }
            }
        });

        // Trigger filter manual saat form dikirim
        $('#advancedSearchForm').on('submit', function (e) {
            e.preventDefault();
            table.draw();
        });
    });
</script> --}}
