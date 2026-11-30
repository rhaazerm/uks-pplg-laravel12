<x-app-layout>
    <!--<nav>
        <a href="{{ route('kunjungan.index') }}">Kunjungan</a>
        <a href="{{ route('siswa.index') }}">Siswa</a>
        <a href="{{ route('obat.index') }}">Obat</a>
    </nav>
    <hr>
-->

    <h3>Tambah Obat</h3>
    <form action="{{ route('obat.store') }}" method="POST">
        @csrf
        <input type="text" name="nama_obat" placeholder="Nama Obat" required>
        <input type="text" name="kategori" placeholder="Kategori" required>
        <input type="number" name="jumlah_stok" placeholder="Stok" required>
        <input type="text" name="satuan" placeholder="Satuan (tablet/pcs)" required>
        <input type="date" name="tanggal_kadaluarsa" required>
        <button type="submit">Simpan</button>
    </form>

    <h3>Data Obat</h3>
    <table>
        <tr>
            <th>Nama Obat</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Kadaluarsa</th>
            <th>Aksi</th>
        </tr>
        @foreach($obats as $o)
            <tr>
                <td>{{ $o->nama_obat }}</td>
                <td>{{ $o->kategori }}</td>
                <td>{{ $o->jumlah_stok }} {{ $o->satuan }}</td>
                <td>{{ $o->tanggal_kadaluarsa }}</td>
                <td>
                    <a href="{{ route('obat.edit', $o->id) }}">Edit</a>
                    <form action="{{ route('obat.destroy', $o->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</x-app-layout>