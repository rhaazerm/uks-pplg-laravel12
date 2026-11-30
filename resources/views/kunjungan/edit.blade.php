<x-app-layout>
    <h3>Edit Kunjungan</h3>
    <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST">
        @csrf @method('PUT')
        <select name="siswa_id" required>
            @foreach($siswas as $s)
                <option value="{{ $s->id }}" {{ $kunjungan->siswa_id == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
            @endforeach
        </select>
        <select name="obat_id" required>
            @foreach($obats as $o)
                <option value="{{ $o->id }}" {{ $kunjungan->obat_id == $o->id ? 'selected' : '' }}>{{ $o->nama_obat }}
                </option>
            @endforeach
        </select>
        <input type="date" name="tanggal_kunjungan" value="{{ $kunjungan->tanggal_kunjungan }}" required>
        <input type="text" name="keluhan" value="{{ $kunjungan->keluhan }}" required>
        <input type="number" name="jumlah_obat" value="{{ $kunjungan->jumlah_obat }}" required>
        <button type="submit">Update</button>
    </form>
</x-app-layout>