<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Mendapatkan statistik untuk dashboard admin
     */
    public function getStats(Request $request)
    {
        try {
            // Hitung total user
            $totalUsers = User::count();
            
            // Hitung total absensi
            $totalAbsensi = Absensi::count();
            
            // Hitung absensi hari ini
            $absensiHariIni = Absensi::whereDate('tanggal', now()->toDateString())->count();
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'total_users' => $totalUsers,
                    'total_absensi' => $totalAbsensi,
                    'absensi_hari_ini' => $absensiHariIni
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data statistik',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Mendapatkan statistik bulanan untuk dashboard admin
     */
    public function getMonthlyStats(Request $request)
    {
        try {
            // Ambil data absensi per bulan
            $monthlyStats = DB::table('absensis')
                ->select(DB::raw('MONTH(tanggal) as bulan'), DB::raw('YEAR(tanggal) as tahun'), DB::raw('COUNT(*) as total'))
                ->groupBy('bulan', 'tahun')
                ->orderBy('tahun', 'desc')
                ->orderBy('bulan', 'desc')
                ->limit(12)
                ->get();
                
            return response()->json([
                'status' => 'success',
                'data' => $monthlyStats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data statistik bulanan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}