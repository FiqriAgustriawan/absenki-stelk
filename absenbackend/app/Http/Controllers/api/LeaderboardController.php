<?php

namespace App\Http\Controllers\Api;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    public function getStatistics(Request $request)
    {
        try {
            // Filter berdasarkan bulan dan tahun jika ada
            $month = $request->input('month');
            $year = $request->input('year', date('Y'));
            
            $query = Absensi::select('user_id', 'nama_guru', DB::raw('COUNT(*) as total_absensi'))
                ->groupBy('user_id', 'nama_guru');
            
            // Filter berdasarkan bulan jika parameter bulan diberikan
            if ($month) {
                $query->whereMonth('tanggal', $month)
                      ->whereYear('tanggal', $year);
            }
            
            $statistics = $query->orderBy('total_absensi', 'desc')->get();
            
            // Dapatkan detail per bulan jika diminta
            $monthlyStats = [];
            if ($request->input('include_monthly', false)) {
                $monthlyStats = DB::table('absensis')
                    ->select(DB::raw('MONTH(tanggal) as month'), DB::raw('YEAR(tanggal) as year'), DB::raw('COUNT(*) as total'))
                    ->groupBy(DB::raw('MONTH(tanggal)'), DB::raw('YEAR(tanggal)'))
                    ->orderBy('year', 'desc')
                    ->orderBy('month', 'desc')
                    ->get();
            }
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'leaderboard' => $statistics,
                    'monthly_statistics' => $monthlyStats
                ]
            ], 200);
            
        } catch (\Exception $e) {
            \Log::error('Leaderboard Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Internal Server Error',
                'debug_message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getUserStatistics(Request $request, $userId)
    {
        try {
            $user = User::find($userId);
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 404);
            }
            
            // Statistik total
            $totalAbsensi = Absensi::where('user_id', $userId)->count();
            
            // Statistik per bulan
            $monthlyStats = DB::table('absensis')
                ->select(DB::raw('MONTH(tanggal) as month'), DB::raw('YEAR(tanggal) as year'), DB::raw('COUNT(*) as total'))
                ->where('user_id', $userId)
                ->groupBy(DB::raw('MONTH(tanggal)'), DB::raw('YEAR(tanggal)'))
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get();
                
            // Statistik per kelas
            $kelasStats = Absensi::where('user_id', $userId)
                ->select('kelas', DB::raw('COUNT(*) as total'))
                ->groupBy('kelas')
                ->orderBy('total', 'desc')
                ->get();
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name
                    ],
                    'total_absensi' => $totalAbsensi,
                    'monthly_statistics' => $monthlyStats,
                    'kelas_statistics' => $kelasStats
                ]
            ], 200);
            
        } catch (\Exception $e) {
            \Log::error('User Statistics Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Internal Server Error',
                'debug_message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getMonthlyStatistics(Request $request)
    {
        try {
            // Ambil data statistik bulanan untuk semua user
            $users = User::all();
            $result = [];
            
            // Ambil bulan saat ini dan bulan sebelumnya
            $currentMonth = now()->month;
            $previousMonth = now()->subMonth()->month;
            $currentYear = now()->year;
            $previousYear = $currentMonth == 1 ? $currentYear - 1 : $currentYear;
            
            foreach ($users as $user) {
                // Absensi bulan ini
                $currentMonthAbsensi = Absensi::where('user_id', $user->id)
                    ->whereMonth('tanggal', $currentMonth)
                    ->whereYear('tanggal', $currentYear)
                    ->count();
                    
                // Absensi bulan sebelumnya
                $previousMonthAbsensi = Absensi::where('user_id', $user->id)
                    ->whereMonth('tanggal', $previousMonth)
                    ->whereYear('tanggal', $previousYear)
                    ->count();
                    
                // Hitung perubahan
                $perubahan = $currentMonthAbsensi - $previousMonthAbsensi;
                
                // Nama bulan
                $bulanNames = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                ];
                
                // Tambahkan data bulan sebelumnya
                $result[] = [
                    'user_id' => $user->id,
                    'nama_guru' => $user->name,
                    'bulan' => $bulanNames[$previousMonth],
                    'hadir' => $previousMonthAbsensi,
                    'perubahan' => 0
                ];
                
                // Tambahkan data bulan ini
                $result[] = [
                    'user_id' => $user->id,
                    'nama_guru' => $user->name,
                    'bulan' => $bulanNames[$currentMonth],
                    'hadir' => $currentMonthAbsensi,
                    'perubahan' => $perubahan
                ];
            }
            
            return response()->json([
                'status' => 'success',
                'data' => $result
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