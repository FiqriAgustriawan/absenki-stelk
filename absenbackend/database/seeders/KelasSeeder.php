<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Jurusan RPL (1-4)
        for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
            $tingkat_romawi = $this->angkaKeRomawi($tingkat);
            for ($kelas = 1; $kelas <= 4; $kelas++) {
                $kode_kelas = "RPL-{$tingkat}-{$kelas}";
                Kelas::updateOrCreate(
                    ['kode_kelas' => $kode_kelas],
                    [
                        'nama_kelas' => "{$tingkat_romawi} RPL {$kelas}",
                        'jurusan' => 'RPL',
                        'tingkat' => "Kelas {$tingkat}",
                        'tingkat_romawi' => $tingkat_romawi
                    ]
                );
            }
        }

        // Jurusan TKJ (1-5)
        for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
            $tingkat_romawi = $this->angkaKeRomawi($tingkat);
            for ($kelas = 1; $kelas <= 5; $kelas++) {
                $kode_kelas = "TKJ-{$tingkat}-{$kelas}";
                Kelas::updateOrCreate(
                    ['kode_kelas' => $kode_kelas],
                    [
                        'nama_kelas' => "{$tingkat_romawi} TKJ {$kelas}",
                        'jurusan' => 'TKJ',
                        'tingkat' => "Kelas {$tingkat}",
                        'tingkat_romawi' => $tingkat_romawi
                    ]
                );
            }
        }

        // Jurusan DBP (1-2)
        for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
            $tingkat_romawi = $this->angkaKeRomawi($tingkat);
            for ($kelas = 1; $kelas <= 2; $kelas++) {
                $kode_kelas = "DBP-{$tingkat}-{$kelas}";
                Kelas::updateOrCreate(
                    ['kode_kelas' => $kode_kelas],
                    [
                        'nama_kelas' => "{$tingkat_romawi} DBP {$kelas}",
                        'jurusan' => 'DBP',
                        'tingkat' => "Kelas {$tingkat}",
                        'tingkat_romawi' => $tingkat_romawi
                    ]
                );
            }
        }

        // Jurusan TEL (1-2)
        for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
            $tingkat_romawi = $this->angkaKeRomawi($tingkat);
            for ($kelas = 1; $kelas <= 2; $kelas++) {
                $kode_kelas = "TEL-{$tingkat}-{$kelas}";
                Kelas::updateOrCreate(
                    ['kode_kelas' => $kode_kelas],
                    [
                        'nama_kelas' => "{$tingkat_romawi} TEL {$kelas}",
                        'jurusan' => 'TEL',
                        'tingkat' => "Kelas {$tingkat}",
                        'tingkat_romawi' => $tingkat_romawi
                    ]
                );
            }
        }
    }

    /**
     * Konversi angka ke angka Romawi
     */
    private function angkaKeRomawi($angka)
    {
        $romawi = [
            1 => 'X',
            2 => 'XI',
            3 => 'XII'
        ];

        return $romawi[$angka] ?? '';
    }
}
