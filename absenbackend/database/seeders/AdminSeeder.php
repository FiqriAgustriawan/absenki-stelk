<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Buat atau update admin default
    Admin::updateOrCreate(
      ['username' => 'admin'],
      [
        'username' => 'admin',
        'name' => 'Super Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password123')
      ]
    );
  }
}
