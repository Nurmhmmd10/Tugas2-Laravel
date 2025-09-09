<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Mahasiswaseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    protected int $totalMahasiswa = 50;

    public function run(): void
    {
        $namaDepan = ['Muhammad', 'Adi', 'Achsan', 'Rizky', 'Rezky', 'Raka', 'Naufal', 'Iqbal', 'Andika', 'Marsya', 'Icha', 'Olivia', 'Ahmad', 'Salman', 'Ryan', 'Daffa', 'Gabriela', 'Zahwa', 'Najwa', 'Andre', 'Ilham'];
        $namaBelakang = ['Ramadhan', 'Prasetyo', 'Fadilah', 'Fatih', 'Pramono', 'Hartanta', 'Widjaya', 'Saputro', 'Agatha', 'Casandra'];

        $fakultasProdi = [
            'Teknik' => ['Teknik Mesin', 'Teknik Elektro', 'Teknik Industri'],
            'Ekonomi' => ['Manajemen', 'Akuntansi'],
            'Ilmu Komputer' => ['Informatika', 'Sistem Informasi'],
            'Hukum' => ['Hukum'],
        ];

        $fakultasList = array_keys($fakultasProdi);

        $npmSemester = [
            25 => 1,
            24 => 3,
            23 => 5,
            22 => 7,
            21 => 9,
        ];

        for ($i = 1; $i <= $this->totalMahasiswa; $i++) {
            $fakultas = $fakultasList[array_rand($fakultasList)];
            $prodi = $fakultasProdi[$fakultas][array_rand($fakultasProdi[$fakultas])];

            $awal = rand(20, 25);
            $sisa = str_pad(rand(0, 9999999999), 11, '0', STR_PAD_LEFT);
            $npm = $awal . $sisa;

            $semster = $npmSemester[$awal];

            $nama = $namaDepan[array_rand($namaDepan)] . ' ' . $namaBelakang[array_rand($namaBelakang)];

            DB::table('mahasiswa')->insert([
                'nama' => $nama,
                'npm' => $npm,
                'prodi' => $prodi,
                'fakultas' => $fakultas,
                'semester' => $semster,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
