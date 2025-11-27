<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\User;
use App\Models\QrCode;
use App\Models\Absensi;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QRCodeGenerator;

class DummyDataSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Config
    $usersPerClass = 15; // create 15 users per selected class
    $classesToPopulateCount = 5; // only populate this many classes with users+absensi
    $absensiMin = 0;
    $absensiMax = 4;
    $alasanOptions = [
      'Sakit',
      'Izin',
      'Alpha',
      'Mengikuti Pelatihan',
      'Tugas Kantor'
    ];
    $jamOptions = [
      '07:00 - 08:30',
      '08:30 - 10:00',
      '10:15 - 11:45',
      '13:00 - 14:30',
      '14:30 - 16:00'
    ];

    $kelasList = Kelas::all();
    $kelasIndex = 0; // track position to create some classes with full attendance
    $fullAttendanceClassCount = 3; // number of classes to create full attendance for

    foreach ($kelasList as $kelas) {
      // Create QR code for kelas
      $uniqueId = Str::uuid()->toString();
      $dataPayload = json_encode([
        'kode_kelas' => $kelas->kode_kelas,
        'nama_kelas' => $kelas->nama_kelas,
        'jurusan' => $kelas->jurusan,
        'tingkat' => $kelas->tingkat,
        'tingkat_romawi' => $kelas->tingkat_romawi,
        'timestamp' => now()->timestamp,
        'id' => $uniqueId
      ]);

      // Attempt to generate png and fallback to SVG if needed
      try {
        $qrImage = QRCodeGenerator::format('png')
          ->size(300)
          ->errorCorrection('H')
          ->generate($dataPayload);
        $qrDataUri = 'data:image/png;base64,' . base64_encode($qrImage);
      } catch (\Exception $e) {
        $qrSvg = QRCodeGenerator::format('svg')
          ->size(300)
          ->errorCorrection('H')
          ->generate($dataPayload);
        $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
      }

      QrCode::updateOrCreate(
        ['kode_kelas' => $kelas->kode_kelas],
        [
          'data' => $qrDataUri,
          'expires_at' => Carbon::now()->addHours(6),
        ]
      );

      // Create users for a limited number of classes and some absensi records
      if ($kelasIndex < $classesToPopulateCount) {
        for ($i = 1; $i <= $usersPerClass; $i++) {
          $usernameBase = strtolower(str_replace([' ', '/'], ['_', '_'], $kelas->kode_kelas));
          $username = $usernameBase . "_s{$i}_" . rand(1000, 9999);

          $user = User::updateOrCreate(
            ['username' => $username],
            [
              'username' => $username,
              'name' => "Siswa {$kelas->kode_kelas} #{$i}",
              'nik' => Str::random(16),
              'kode' => $kelas->kode_kelas,
              'password' => Hash::make('password123'),
            ]
          );

          // Random number of absensi entries for this user
          $absCount = rand($absensiMin, $absensiMax);
          for ($a = 0; $a < $absCount; $a++) {
            $randomDaysAgo = rand(0, 30); // Last 30 days
            $tanggal = Carbon::now()->subDays($randomDaysAgo)->toDateString();
            $jam = $jamOptions[array_rand($jamOptions)];
            $alasan = $alasanOptions[array_rand($alasanOptions)];

            Absensi::create([
              'user_id' => $user->id,
              'nama_guru' => $user->name,
              'kelas' => $kelas->nama_kelas,
              'kode_kelas' => $kelas->kode_kelas,
              'tanggal' => $tanggal,
              'jam_mengajar' => $jam,
              'alasan' => $alasan,
              'jurusan' => $kelas->jurusan,
              'tingkat' => $kelas->tingkat,
              'tingkat_romawi' => $kelas->tingkat_romawi
            ]);
          }
        }
      }

      // Create full attendance for the first few classes (all users had attendance on a recent date)
      if ($kelasIndex < $fullAttendanceClassCount) {
        $fullDate = Carbon::now()->subDay()->toDateString();
        $usersForThisClass = User::where('kode', $kelas->kode_kelas)->get();
        foreach ($usersForThisClass as $u) {
          Absensi::create([
            'user_id' => $u->id,
            'nama_guru' => $u->name,
            'kelas' => $kelas->nama_kelas,
            'kode_kelas' => $kelas->kode_kelas,
            'tanggal' => $fullDate,
            'jam_mengajar' => $jamOptions[array_rand($jamOptions)],
            'alasan' => 'Hadir',
            'jurusan' => $kelas->jurusan,
            'tingkat' => $kelas->tingkat,
            'tingkat_romawi' => $kelas->tingkat_romawi
          ]);
        }
      }

      $kelasIndex++;
    }
  }
}
