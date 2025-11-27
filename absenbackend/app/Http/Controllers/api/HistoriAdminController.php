<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HistoriAdminController extends Controller
{
    /**
     * Mendapatkan histori absensi untuk admin
     */
    public function index(Request $request)
    {
        try {
            // Filter berdasarkan tanggal jika ada
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $search = $request->input('search');
            $status = $request->input('status');
            $tingkat = $request->input('tingkat');
            $jurusan = $request->input('jurusan');
            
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
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhere('alasan', 'like', "%{$search}%");
                });
            }
            
            // Filter berdasarkan status jika ada
            if ($status && $status !== 'all') {
                $query->where('status', $status);
            }
            
            // Filter berdasarkan tingkat jika ada
            if ($tingkat && $tingkat !== 'all') {
                $query->where('tingkat', $tingkat);
            }
            
            // Filter berdasarkan jurusan jika ada
            if ($jurusan && $jurusan !== 'all') {
                $query->where('jurusan', $jurusan);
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
                'message' => 'Gagal mengambil data histori absensi',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Mendapatkan detail histori absensi
     */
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
                'message' => 'Data absensi tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * Mendapatkan ringkasan histori absensi
     */
    public function summary()
    {
        try {
            // Total absensi per hari dalam 30 hari terakhir
            $dailySummary = DB::table('absensis')
                ->select(DB::raw('DATE(tanggal) as tanggal'), DB::raw('COUNT(*) as total'))
                ->whereDate('tanggal', '>=', now()->subDays(30))
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'desc')
                ->get();
            
            // Total absensi per guru dalam 30 hari terakhir
            $userSummary = DB::table('absensis')
                ->select('user_id', 'nama_guru', DB::raw('COUNT(*) as total'))
                ->whereDate('tanggal', '>=', now()->subDays(30))
                ->groupBy('user_id', 'nama_guru')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get();
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'daily_summary' => $dailySummary,
                    'user_summary' => $userSummary
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil ringkasan histori absensi',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Export absensi records to CSV
     */
    public function export(Request $request)
    {
        try {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $search = $request->input('search');
            $tingkat = $request->input('tingkat');
            $jurusan = $request->input('jurusan');

            $filters = [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'search' => $search,
                'tingkat' => $tingkat,
                'jurusan' => $jurusan,
            ];

            $fileNameBase = 'absensi_export_' . now()->format('Ymd_His');
            $fileNameCsv = $fileNameBase . '.csv';

            // Force CSV export (avoid Excel dependency issues)
            // Previously: if (class_exists('\Maatwebsite\Excel\Facades\Excel') && class_exists('App\Exports\AbsensiExport')) { ... }

            // Fallback to CSV streaming (always used now)
            $query = Absensi::query();

            if ($startDate) {
                $query->whereDate('tanggal', '>=', $startDate);
            }

            if ($endDate) {
                $query->whereDate('tanggal', '<=', $endDate);
            }

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_guru', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhere('alasan', 'like', "%{$search}%");
                });
            }

            if ($tingkat && $tingkat !== 'all') {
                $query->where('tingkat', $tingkat);
            }

            if ($jurusan && $jurusan !== 'all') {
                $query->where('jurusan', $jurusan);
            }

            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $fileNameCsv . '"',
            ];

            $columns = [
                'id', 'user_id', 'nama_guru', 'kelas', 'kode_kelas', 'tanggal', 'jam_mengajar', 'alasan', 'jurusan', 'tingkat', 'tingkat_romawi', 'created_at', 'updated_at'
            ];

            $callback = function() use ($query, $columns) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($file, $columns);

                $query->orderBy('tanggal', 'desc')
                    ->chunk(500, function($items) use ($file) {
                        foreach ($items as $item) {
                            fputcsv($file, [
                                $item->id,
                                $item->user_id,
                                $item->nama_guru,
                                $item->kelas,
                                $item->kode_kelas,
                                $item->tanggal,
                                $item->jam_mengajar,
                                $item->alasan,
                                $item->jurusan,
                                $item->tingkat,
                                $item->tingkat_romawi,
                                $item->created_at,
                                $item->updated_at
                            ]);
                        }
                    });

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Export absensi error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengekspor data absensi',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}