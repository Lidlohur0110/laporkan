@props(['kategori'])
<!-- Wrapper modal -->
<div id="editKategoriModal{{ $kategori->id }}" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-[1100] flex items-center justify-center hidden bg-black bg-opacity-50 transition-opacity duration-300 ease-out">
    <!-- Modal box -->
    <div id="modalBox{{ $kategori->id }}"
        class="bg-white rounded-xl shadow-lg w-full max-w-sm sm:max-w-lg p-6 transform scale-95 opacity-0 transition-all duration-300 ease-out relative">
        <!-- Modal header -->
        <div class="flex items-center justify-between mb-4 border-b pb-3">
            <h3 class="text-xl font-semibold text-gray-800">Edit Kategori</h3>
            <button type="button"
                class="text-gray-400 hover:text-gray-900 text-2xl"
                onclick="closeEditKategoriModal({{ $kategori->id }})">
                &times;
            </button>
        </div>

        <!-- Modal body -->
        <form method="POST" action="{{ url('update_kategori/' . $kategori->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label for="kode" class="block text-sm font-medium text-gray-700">Kode</label>
                <input type="text" name="kode" id="kode" value="{{ $kategori->kode }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <div class="space-y-2 mt-4">
                <label for="jenis_kategori" class="block text-sm font-medium text-gray-700">Kategori Aduan</label>
                <input type="text" name="jenis_kategori" id="jenis_kategori" value="{{ $kategori->jenis_kategori }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <div class="text-right pt-4">
                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
