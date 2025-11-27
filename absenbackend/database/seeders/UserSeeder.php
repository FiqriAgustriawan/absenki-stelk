<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Dummy user 1
    User::updateOrCreate(
      ['username' => 'teacher1'],
      [
        'username' => 'teacher1',
        'name' => 'Guru Satu',
        'nik' => '1234567890123456',
        'kode' => 'RPL-1-1',
        'password' => Hash::make('password123')
      ]
    );

    // Dummy user 2
    User::updateOrCreate(
      ['username' => 'teacher2'],
      [
        'username' => 'teacher2',
        'name' => 'Guru Dua',
        'nik' => '9876543210987654',
        'kode' => 'TKJ-1-1',
        'password' => Hash::make('password123')
      ]
    );
  }
}
