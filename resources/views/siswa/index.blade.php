<x-app-layout>
    <!--<nav>
        <a href="{{ route('kunjungan.index') }}">Kunjungan</a>
        <a href="{{ route('siswa.index') }}">Siswa</a>
        <a href="{{ route('obat.index') }}">Obat</a>
    </nav>
    <hr>
    -->

    <h3>Tambah Siswa</h3>
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="kelas" placeholder="Kelas" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
        <input type="text" name="no_hp" placeholder="No HP" required>
        <button type="submit">Simpan</button>
    </form>

    <h3>Data Siswa</h3>
    <table>
        <tr>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Jenis Kelamin</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
        @foreach($siswas as $s)
            <tr>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->kelas }}</td>
                <td>{{ $s->jurusan }}</td>
                <td>{{ $s->jenis_kelamin }}</td>
                <td>{{ $s->no_hp }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $s->id) }}">Edit</a>
                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</x-app-layout>