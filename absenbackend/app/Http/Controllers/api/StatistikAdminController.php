<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistikAdminController extends Controller
{
    /**
     * Mendapatkan statistik bulanan untuk semua user
     */
    public function monthlyStatistics(Request $request)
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
    
    /**
     * Mendapatkan statistik kehadiran per user
     */
    public function userStatistics(Request $request, $userId = null)
    {
        try {
            $query = User::query();
            
            // Jika ada user ID, filter berdasarkan ID tersebut
            if ($userId) {
                $query->where('id', $userId);
            }
            
            $users = $query->get();
            $result = [];
            
            foreach ($users as $user) {
                // Hitung total kehadiran
                $totalKehadiran = Absensi::where('user_id', $user->id)->count();
                
                // Hitung kehadiran bulan ini
                $bulanIni = Absensi::where('user_id', $user->id)
                    ->whereMonth('tanggal', now()->month)
                    ->whereYear('tanggal', now()->year)
                    ->count();
                
                // Hitung rata-rata kehadiran per bulan
                $avgPerBulan = DB::table('absensis')
                    ->select(DB::raw('AVG(total) as rata_rata'))
                    ->from(function($query) use ($user) {
                        $query->select(DB::raw('COUNT(*) as total'))
                            ->from('absensis')
                            ->where('user_id', $user->id)
                            ->groupBy(DB::raw('MONTH(tanggal)'), DB::raw('YEAR(tanggal)'));
                    }, 'monthly_counts')
                    ->first();
                
                $result[] = [
                    'user_id' => $user->id,
                    'nama_guru' => $user->name,
                    'total_kehadiran' => $totalKehadiran,
                    'kehadiran_bulan_ini' => $bulanIni,
                    'rata_rata_per_bulan' => round($avgPerBulan->rata_rata ?? 0, 1)
                ];
            }
            
            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data statistik user',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Mendapatkan statistik kehadiran berdasarkan kelas
     */
    public function classStatistics()
    {
        try {
            // Statistik per kelas
            $kelasStats = DB::table('absensis')
                ->select('kelas', DB::raw('COUNT(*) as total'))
                ->groupBy('kelas')
                ->orderBy('total', 'desc')
                ->get();
                
            return response()->json([
                'status' => 'success',
                'data' => $kelasStats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data statistik kelas',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}