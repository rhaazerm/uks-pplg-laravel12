<x-app-layout>
    <h3>Edit Siswa</h3>
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf @method('PUT')
        <input type="text" name="nama" value="{{ $siswa->nama }}" required>
        <input type="text" name="kelas" value="{{ $siswa->kelas }}" required>
        <input type="text" name="jurusan" value="{{ $siswa->jurusan }}" required>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
        <input type="text" name="no_hp" value="{{ $siswa->no_hp }}" required>
        <button type="submit">Update</button>
    </form>
</x-app-layout>