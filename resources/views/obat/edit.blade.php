<x-app-layout>
    <h3>Edit Obat</h3>
    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
        @csrf @method('PUT')
        <input type="text" name="nama_obat" value="{{ $obat->nama_obat }}" required>
        <input type="text" name="kategori" value="{{ $obat->kategori }}" required>
        <input type="number" name="jumlah_stok" value="{{ $obat->jumlah_stok }}" required>
        <input type="text" name="satuan" value="{{ $obat->satuan }}" required>
        <input type="date" name="tanggal_kadaluarsa" value="{{ $obat->tanggal_kadaluarsa }}" required>
        <button type="submit">Update</button>
    </form>
</x-app-layout>