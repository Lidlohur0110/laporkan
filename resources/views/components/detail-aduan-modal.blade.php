@props(['pengaduan'])

<div x-data="{ open: false }"
    @open-detail-modal-{{ $pengaduan->id }}.window="open = true"
    x-show="open"
    @keydown.escape.window="open = false"
    x-cloak
    class="fixed inset-0 z-[1100] flex items-center justify-center bg-black bg-opacity-50 px-4 py-6 overflow-y-auto">

    <div @click.away="open = false"
        class="bg-white w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-xl shadow-2xl p-6 sm:p-8 transition-all"
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95">

        <h2 class="text-xl font-semibold text-gray-800 mb-6">Detail Aduan</h2>

        <div class="space-y-4">
            <x-detail-input label="Kode Aduan" :value="$pengaduan->kode" />
            <x-detail-textarea label="Isi Aduan" :value="$pengaduan->nama_aduan" />
            <x-detail-input label="Alamat Lengkap" :value="$pengaduan->alamat" />

            @if($pengaduan->bukti)
                <button
                    @click="$dispatch('open-bukti-modal-{{ $pengaduan->id }}', { url: '{{ asset($pengaduan->bukti) }}' })"
                    class="text-sm text-blue-600 hover:underline">
                    Lihat Bukti
                </button>
            @else
                <p class="text-sm text-gray-500 italic">Belum ada bukti yang diunggah.</p>
            @endif

            <x-detail-input label="Kategori Aduan" :value="$pengaduan->category->jenis_kategori" />
            <x-detail-input label="Jenis Aduan" :value="$pengaduan->jenis_aduan" />
            <x-detail-input label="Nomor Handphone" :value="$pengaduan->no_hp" />
            <x-detail-input label="Nama Sesuai KTP" :value="$pengaduan->nama_sesuai_ktp" />
            <x-detail-input label="Email" :value="$pengaduan->email" />
        </div>

        <div class="mt-6 text-right">
            <button @click="open = false"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-sm font-medium">
                Tutup
            </button>
        </div>

        {{-- Modal preview gambar bukti --}}
        @if($pengaduan->bukti)
            <div
                x-data="{ show: false, imageUrl: '' }"
                x-show="show"
                @open-bukti-modal-{{ $pengaduan->id }}.window="show = true; imageUrl = $event.detail.url"
                @keydown.escape.window="show = false"
                x-cloak
                class="fixed inset-0 z-[999] flex items-center justify-center bg-black bg-opacity-80 p-4"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
            >
                <div @click.away="show = false" class="bg-white rounded-lg p-4 w-full max-w-3xl shadow-lg relative">
                    <!-- Gambar -->
                    <img :src="imageUrl" alt="Bukti Aduan" class="w-full max-h-[70vh] object-contain rounded-md mb-4" />

                    <!-- Tombol Download -->
                    <div class="text-right">
                        <!-- Tombol Tutup -->
                        <button @click="show = false"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Tutup
                        </button>
                        <a :href="imageUrl" download
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                            </svg>
                            Download
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
