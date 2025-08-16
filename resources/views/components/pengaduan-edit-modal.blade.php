@props(['pengaduan'])

<div x-data="{ showModal: false }">
    <!-- Trigger Edit -->
    <a href="javascript:void(0)" class="text-green-600" @click="showModal = true">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-transform duration-200 hover:scale-110" viewBox="0 0 512 512" fill="currentColor">
            <path d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z" />
        </svg>
    </a>

    <!-- Modal -->
    <div x-show="showModal" x-cloak x-transition class="fixed inset-0 z-[1400] flex items-center justify-center bg-black bg-opacity-50">
        <div class="relative bg-white rounded-lg shadow-lg w-full max-w-sm p-4 sm:p-6 mx-4">
            <button @click="showModal = false" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">✕</button>

            <form action="{{ route('comment.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data"
                onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                @csrf
                @method('PUT')

                <h2 class="text-lg font-semibold mb-4">Edit Pengaduan</h2>

                <label for="status" class="block mb-2 text-sm">Status</label>
                <select name="status" id="status" class="w-full mb-4 border rounded p-2">
                    <option selected value="{{ $pengaduan->status }}">{{ ucfirst($pengaduan->status) }}</option>
                    <option value="terkirim" {{ $pengaduan->status == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                    <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <label for="komentar" class="block mb-2 text-sm">Komentar</label>
                <textarea name="komentar" id="komentar" rows="3" class="w-full mb-4 border rounded p-2">{{ old('komentar') }}</textarea>

                <label for="file_upload" class="block mb-2 text-sm">Unggah Gambar atau Dokumen</label>
                <input type="file" name="file_upload" id="file_upload" class="mb-4 w-full border rounded p-2">
                
                <label for="jenis_aduan" class="block mb-2 text-sm">Jenis Aduan</label>
<select name="jenis_aduan" id="jenis_aduan" class="w-full mb-4 border rounded p-2">
    <option value="public" {{ $pengaduan->jenis_aduan == 'public' ? 'selected' : '' }}>Public</option>
    <option value="privat" {{ $pengaduan->jenis_aduan == 'privat' ? 'selected' : '' }}>Privat</option>
</select>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
