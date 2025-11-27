<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kelas')->unique();
            $table->string('nama_kelas');
            $table->string('jurusan');
            $table->string('tingkat');
            $table->string('tingkat_romawi');
            $table->timestamps();
        });

        // Insert data for SMK Telkom Makassar classes
        
        // Jurusan RPL (1-4)
        for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
            $tingkat_romawi = $this->angkaKeRomawi($tingkat);
            for ($kelas = 1; $kelas <= 4; $kelas++) {
                DB::table('kelas')->insert([
                    'kode_kelas' => "RPL-{$tingkat}-{$kelas}",
                    'nama_kelas' => "{$tingkat_romawi} RPL {$kelas}",
                    'jurusan' => 'RPL',
                    'tingkat' => "Kelas {$tingkat}",
                    'tingkat_romawi' => $tingkat_romawi,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // Jurusan TKJ (1-5)
        for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
            $tingkat_romawi = $this->angkaKeRomawi($tingkat);
            for ($kelas = 1; $kelas <= 5; $kelas++) {
                DB::table('kelas')->insert([
                    'kode_kelas' => "TKJ-{$tingkat}-{$kelas}",
                    'nama_kelas' => "{$tingkat_romawi} TKJ {$kelas}",
                    'jurusan' => 'TKJ',
                    'tingkat' => "Kelas {$tingkat}",
                    'tingkat_romawi' => $tingkat_romawi,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // Jurusan DBP (1-2)
        for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
            $tingkat_romawi = $this->angkaKeRomawi($tingkat);
            for ($kelas = 1; $kelas <= 2; $kelas++) {
                DB::table('kelas')->insert([
                    'kode_kelas' => "DBP-{$tingkat}-{$kelas}",
                    'nama_kelas' => "{$tingkat_romawi} DBP {$kelas}",
                    'jurusan' => 'DBP',
                    'tingkat' => "Kelas {$tingkat}",
                    'tingkat_romawi' => $tingkat_romawi,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // Jurusan TEL (1-2)
        for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
            $tingkat_romawi = $this->angkaKeRomawi($tingkat);
            for ($kelas = 1; $kelas <= 2; $kelas++) {
                DB::table('kelas')->insert([
                    'kode_kelas' => "TEL-{$tingkat}-{$kelas}",
                    'nama_kelas' => "{$tingkat_romawi} TEL {$kelas}",
                    'jurusan' => 'TEL',
                    'tingkat' => "Kelas {$tingkat}",
                    'tingkat_romawi' => $tingkat_romawi,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};