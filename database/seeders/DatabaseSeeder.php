<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin UKS',
            'email' => 'admin@uks.com',
            'password' => bcrypt('password'),
        ]);

        // Data Awal Siswa sesuai soal
        $s1 = Siswa::create([
            'nama' => 'Ahmad Fauzan',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
        ]);
        $s2 = Siswa::create([
            'nama' => 'Rizky Pratama',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
        ]);
        $s3 = Siswa::create([
            'nama' => 'Dinda Putri',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '081234567890',
        ]);
        $s4 = Siswa::create(['nama' => 'Rakha Azhar', 'kelas' => 'XI-C PPLG', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'Laki-laki', 'no_hp' => '082158546587']);
        

        // Data Awal Obat sesuai soal
        $o1 = Obat::create(['nama_obat' => 'Paracetamol', 'kategori' => 'Obat Demam', 'jumlah_stok' => 50, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => '2027-12-31']);
        $o2 = Obat::create(['nama_obat' => 'Antasida', 'kategori' => 'Obat Maag', 'jumlah_stok' => 30, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => '2027-12-31']);
        $o3 = Obat::create(['nama_obat' => 'Plester Luka', 'kategori' => 'Perlengkapan P3K', 'jumlah_stok' => 100, 'satuan' => 'pcs', 'tanggal_kadaluarsa' => '2027-12-31']);

        // Contoh 1 Kunjungan awal
        Kunjungan::create([
            'siswa_id' => $s1->id,
            'obat_id' => $o1->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Demam',
            'jumlah_obat' => 1,
        ]);
    }
}
