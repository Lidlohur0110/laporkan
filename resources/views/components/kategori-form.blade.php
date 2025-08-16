<form method="POST" action="{{ url('/tabel_kategori') }}">
    @csrf
    <div class="mb-5">
        <label for="kode" class="block mb-2 text-sm font-medium text-gray-900">Kode</label>
        <input name="kode" type="text" id="kode" required
            class="input-style" placeholder="Masukkan Kode" />
    </div>
    <div class="mb-5">
        <label for="jenis_kategori" class="block mb-2 text-sm font-medium text-gray-900">Jenis Kategori</label>
        <input name="jenis_kategori" type="text" id="jenis_kategori" required
            class="input-style" placeholder="Masukkan Jenis kategori" />
    </div>
    <button type="submit" class="btn-blue">Simpan</button>
</form>
