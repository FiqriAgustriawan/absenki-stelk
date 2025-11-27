<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoriAbsensiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized'
                ], 401);
            }

            $historiAbsensi = Absensi::where('user_id', $user->id)
                ->orderBy('tanggal', 'desc')
                ->orderBy('created_at', 'desc')
                ->get(['id', 'nama_guru', 'kelas', 'tanggal', 'jam_mengajar', 'alasan']);

            return response()->json([
                'status' => 'success',
                'data' => $historiAbsensi
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Histori Absensi Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Internal Server Error',
                'debug_message' => $e->getMessage()
            ], 500);
        }
    }

    // Menambahkan endpoint untuk filter berdasarkan tanggal
    public function getByDateRange(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized'
                ], 401);
            }

            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $startDate = $request->start_date;
            $endDate = $request->end_date;

            $historiAbsensi = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', '>=', $startDate)
                ->whereDate('tanggal', '<=', $endDate)
                ->orderBy('tanggal', 'desc')
                ->orderBy('created_at', 'desc')
                ->get(['id', 'nama_guru', 'kelas', 'tanggal', 'jam_mengajar', 'alasan']);

            return response()->json([
                'status' => 'success',
                'data' => $historiAbsensi
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Histori Absensi Date Range Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Internal Server Error',
                'debug_message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'kelas' => 'required|string',
            'tanggal' => 'required|date',
            'jam_mengajar' => 'required|string',
            'alasan' => 'required|string'
        ]);

        // Create new absence record
        $absensi = new Absensi();
        $absensi->user_id = $request->user_id;
        $absensi->nama_guru = auth()->user()->name;
        $absensi->kelas = $request->kelas;
        $absensi->tanggal = $request->tanggal;
        $absensi->jam_mengajar = $request->jam_mengajar;
        $absensi->alasan = $request->alasan;
        $absensi->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Absensi berhasil disimpan',
            'data' => $absensi
        ], 201);
    }
}
