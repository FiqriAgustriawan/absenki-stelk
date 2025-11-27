<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    public function getMonthlyStatistics(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }
            
            // Mendapatkan tahun saat ini jika tidak ada parameter tahun
            $year = $request->input('year', date('Y'));
            
            // Mengambil statistik bulanan untuk tahun yang dipilih
            $monthlyStats = DB::table('absensis')
                ->select(
                    DB::raw('MONTH(tanggal) as bulan'),
                    DB::raw('COUNT(*) as total_absensi')
                )
                ->where('user_id', $user->id)
                ->whereYear('tanggal', $year)
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get();
            
            // Membuat array untuk semua bulan (1-12)
            $result = [];
            for ($i = 1; $i <= 12; $i++) {
                $found = false;
                foreach ($monthlyStats as $stat) {
                    if ($stat->bulan == $i) {
                        $result[] = [
                            'bulan' => $i,
                            'nama_bulan' => $this->getNamaBulan($i),
                            'total_absensi' => $stat->total_absensi
                        ];
                        $found = true;
                        break;
                    }
                }
                
                if (!$found) {
                    $result[] = [
                        'bulan' => $i,
                        'nama_bulan' => $this->getNamaBulan($i),
                        'total_absensi' => 0
                    ];
                }
            }
            
            // Mendapatkan statistik untuk bulan ini
            $currentMonth = date('n');
            $currentYear = date('Y');
            
            $hadirTepatWaktu = Absensi::where('user_id', $user->id)
                ->whereMonth('tanggal', $currentMonth)
                ->whereYear('tanggal', $currentYear)
                ->where('jam_mengajar', 'like', '%Tepat Waktu%')
                ->count();
                
            $hadirTerlambat = Absensi::where('user_id', $user->id)
                ->whereMonth('tanggal', $currentMonth)
                ->whereYear('tanggal', $currentYear)
                ->where('jam_mengajar', 'like', '%Terlambat%')
                ->count();
                
            $totalAbsensi = Absensi::where('user_id', $user->id)
                ->whereMonth('tanggal', $currentMonth)
                ->whereYear('tanggal', $currentYear)
                ->count();
                
            // Hitung tidak hadir (asumsi: total hari kerja dalam sebulan adalah 22)
            $hariKerja = 22;
            $tidakHadir = $hariKerja - $totalAbsensi;
            $tidakHadir = $tidakHadir > 0 ? $tidakHadir : 0;
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'statistik_bulanan' => $result,
                    'statistik_bulan_ini' => [
                        'hadir_tepat_waktu' => $hadirTepatWaktu,
                        'hadir_terlambat' => $hadirTerlambat,
                        'tidak_hadir' => $tidakHadir,
                        'bulan' => $this->getNamaBulan($currentMonth),
                        'tahun' => $currentYear
                    ]
                ]
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengambil statistik',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    private function getNamaBulan($bulan)
    {
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        
        return $namaBulan[$bulan] ?? '';
    }
}