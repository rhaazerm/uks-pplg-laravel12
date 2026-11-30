<x-app-layout>
    <!--<nav>
        <a href="{{ route('kunjungan.index') }}">Kunjungan</a>
        <a href="{{ route('siswa.index') }}">Siswa</a>
        <a href="{{ route('obat.index') }}">Obat</a>
    </nav>
    <hr>
-->

    <h3>Catat Kunjungan</h3>
    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf
        <select name="siswa_id" required>
            @foreach($siswas as $s)
                <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas }})</option>
            @endforeach
        </select>
        <select name="obat_id" required>
            @foreach($obats as $o)
                <option value="{{ $o->id }}">{{ $o->nama_obat }} ({{ $o->jumlah_stok }} {{ $o->satuan }})</option>
            @endforeach
        </select>
        <input type="date" name="tanggal_kunjungan" value="{{ now()->toDateString() }}" required>
        <input type="text" name="keluhan" placeholder="Keluhan" required>
        <input type="number" name="jumlah_obat" value="1" min="1" required>
        <button type="submit">Simpan</button>
    </form>

    <h3>Data Kunjungan</h3>
    <form action="{{ route('kunjungan.index') }}" method="GET">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama siswa / keluhan...">
        <button type="submit">Cari</button>
        @if(request('cari'))
            <a href="{{ route('kunjungan.index') }}">Reset</a>
        @endif
    </form>

    <table>
        <tr>
            <th>Tanggal</th>
            <th>Siswa</th>
            <th>Keluhan</th>
            <th>Obat Diberikan</th>
            <th>Aksi</th>
        </tr>
        @foreach($kunjungans as $k)
            <tr>
                <td>{{ $k->tanggal_kunjungan }}</td>
                <td>{{ $k->siswa->nama }}</td>
                <td>{{ $k->keluhan }}</td>
                <td>{{ $k->obat->nama_obat }} ({{ $k->jumlah_obat }} {{ $k->obat->satuan }})</td>
                <td>
                    <a href="{{ route('kunjungan.edit', $k->id) }}">Edit</a>
                    <form action="{{ route('kunjungan.destroy', $k->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</x-app-layout>