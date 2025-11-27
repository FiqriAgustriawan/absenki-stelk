<?php

namespace App\Http\Controllers\Api;

use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    // Menampilkan semua absensi (untuk admin)
    public function index(Request $request)
    {
        try {
            // Filter berdasarkan tanggal jika ada
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $search = $request->input('search');
            
            $query = Absensi::query();
            
            // Filter berdasarkan tanggal
            if ($startDate) {
                $query->whereDate('tanggal', '>=', $startDate);
            }
            
            if ($endDate) {
                $query->whereDate('tanggal', '<=', $endDate);
            }
            
            // Filter berdasarkan pencarian
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('nama_guru', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%");
                });
            }
            
            // Pagination
            $perPage = $request->input('per_page', 10);
            $absensi = $query->orderBy('tanggal', 'desc')
                            ->orderBy('jam_mengajar', 'desc')
                            ->paginate($perPage);
            
            return response()->json([
                'status' => 'success',
                'data' => $absensi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data absensi',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // Menampilkan detail absensi
    public function show($id)
    {
        try {
            $absensi = Absensi::findOrFail($id);
            
            return response()->json([
                'status' => 'success',
                'data' => $absensi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Absensi tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    
    // Create - Tambah Absensi Baru
    public function store(Request $request)
    {
        // Validasi request
        $validator = Validator::make($request->all(), [
            'nama_guru' => 'required|string',
            'kelas' => 'required|string',
            'kode_kelas' => 'required|string',
            'tanggal' => 'required|date',
            'jam_mengajar' => 'required|string',
            'alasan' => 'required|string',
            'jurusan' => 'required|string',
            'tingkat' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            // Jika kode_kelas tersedia, ambil data kelas dari database
            $tingkat_romawi = null;
            if ($request->kode_kelas) {
                $kelas = Kelas::where('kode_kelas', $request->kode_kelas)->first();
                if ($kelas) {
                    $tingkat_romawi = $kelas->tingkat_romawi;
                }
            }
            
            $absensi = Absensi::create([
                'user_id' => auth()->id(),
                'nama_guru' => $request->nama_guru,
                'kelas' => $request->kelas,
                'kode_kelas' => $request->kode_kelas,
                'tanggal' => $request->tanggal,
                'jam_mengajar' => $request->jam_mengajar,
                'alasan' => $request->alasan,
                'jurusan' => $request->jurusan,
                'tingkat' => $request->tingkat,
                'tingkat_romawi' => $tingkat_romawi
            ]);

            return response()->json([
                'message' => 'Absensi berhasil ditambahkan',
                'data' => $absensi
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Absensi Error: ' . $e->getMessage() . ' | Data: ' . json_encode($request->all()));
            return response()->json([
                'message' => 'Gagal menyimpan absensi',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // Mendapatkan statistik absensi
    public function getStatistics(Request $request)
    {
        try {
            // Statistik per bulan
            $monthlyStats = DB::table('absensis')
                ->select(DB::raw('MONTH(tanggal) as bulan'), DB::raw('YEAR(tanggal) as tahun'), DB::raw('COUNT(*) as total'))
                ->groupBy('bulan', 'tahun')
                ->orderBy('tahun', 'desc')
                ->orderBy('bulan', 'desc')
                ->get();
                
            // Statistik per kelas
            $kelasStats = DB::table('absensis')
                ->select('kelas', DB::raw('COUNT(*) as total'))
                ->groupBy('kelas')
                ->orderBy('total', 'desc')
                ->get();
                
            // Statistik per guru
            $guruStats = DB::table('absensis')
                ->select('nama_guru', DB::raw('COUNT(*) as total'))
                ->groupBy('nama_guru')
                ->orderBy('total', 'desc')
                ->get();
                
            return response()->json([
                'status' => 'success',
                'data' => [
                    'monthly_statistics' => $monthlyStats,
                    'kelas_statistics' => $kelasStats,
                    'guru_statistics' => $guruStats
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
}