<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GuruController extends Controller
{
    /**
     * Mendapatkan nama guru dari user yang sedang login
     */
    public function getNamaGuru()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            return response()->json([
                'status' => 'success',
                'nama_guru' => $user->name
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting guru name: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengambil nama guru',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // Menambahkan method baru untuk mendapatkan detail guru
    public function getDetailGuru()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            // Log untuk debugging
            Log::info('Detail guru diakses', ['user_id' => $user->id]);
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'nik' => $user->nik,
                    'kode' => $user->kode,
                    'username' => $user->username,
                    'created_at' => $user->created_at
                ]
            ], 200);
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Error mengambil detail guru', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil detail guru',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // Menambahkan method untuk statistik kehadiran guru
    public function getStatistikKehadiran()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            // Ambil data absensi dari bulan ini
            $bulanIni = now()->startOfMonth();
            $hariIni = now();
            
            // Hitung jumlah hari kerja (Senin-Jumat) dalam bulan ini sampai hari ini
            $jumlahHariKerja = 0;
            $currentDate = clone $bulanIni;
            
            while ($currentDate <= $hariIni) {
                $dayOfWeek = $currentDate->dayOfWeek;
                // 1 (Senin) sampai 5 (Jumat) dianggap hari kerja
                if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
                    $jumlahHariKerja++;
                }
                $currentDate->addDay();
            }
            
            // Ambil jumlah kehadiran dari database
            // Catatan: Ini perlu disesuaikan dengan struktur tabel absensi Anda
            $jumlahKehadiran = \App\Models\Absensi::where('user_id', $user->id)
                ->whereDate('created_at', '>=', $bulanIni)
                ->whereDate('created_at', '<=', $hariIni)
                ->count();
            
            // Hitung persentase kehadiran
            $persentaseKehadiran = $jumlahHariKerja > 0 ? 
                round(($jumlahKehadiran / $jumlahHariKerja) * 100, 2) : 0;
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'jumlah_hari_kerja' => $jumlahHariKerja,
                    'jumlah_kehadiran' => $jumlahKehadiran,
                    'persentase_kehadiran' => $persentaseKehadiran,
                    'bulan' => $bulanIni->format('F Y')
                ]
            ], 200);
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Error mengambil statistik kehadiran', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil statistik kehadiran',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}