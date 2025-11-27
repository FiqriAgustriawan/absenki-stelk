<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QRCodeGenerator;

class QRCodeController extends Controller
{
    /**
     * Mendapatkan semua kelas
     */
    public function getAllKelas()
    {
        $kelas = Kelas::all();

        return response()->json([
            'status' => 'success',
            'data' => $kelas
        ]);
    }

    /**
     * Mendapatkan kelas berdasarkan kode
     */
    public function getKelasByKode($kodeKelas)
    {
        $kelas = Kelas::where('kode_kelas', $kodeKelas)->first();

        if (!$kelas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $kelas
        ]);
    }

    /**
     * Generate QR Code untuk kelas
     */
    public function generate(Request $request)
    {
        $request->validate([
            'kode_kelas' => 'required|string'
        ]);

        $kodeKelas = $request->input('kode_kelas');

        // Cek apakah kelas ada di database
        $kelas = Kelas::where('kode_kelas', $kodeKelas)->first();
        if (!$kelas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        // Cek apakah QR code untuk kelas ini sudah ada
        $existingQrCode = QrCode::where('kode_kelas', $kodeKelas)->first();

        if ($existingQrCode) {
            // Jika QR code sudah ada, kembalikan QR code yang ada
            $qrImage = $existingQrCode->data;
            $expiresAt = $existingQrCode->expires_at;
        } else {
            // Jika QR code belum ada, buat QR code baru
            $uniqueId = \Illuminate\Support\Str::uuid()->toString();
            $data = json_encode([
                'kode_kelas' => $kodeKelas,
                'nama_kelas' => $kelas->nama_kelas,
                'jurusan' => $kelas->jurusan,
                'tingkat' => $kelas->tingkat,
                'tingkat_romawi' => $kelas->tingkat_romawi,
                'timestamp' => now()->timestamp,
                'id' => $uniqueId
            ]);

            // Generate QR code image sebagai base64
            $qrImage = $this->generateQRImage($data);

            // Set expiration time (6 hours from now)
            $expiresAt = now()->addHours(6);

            // Simpan QR code ke database
            QrCode::create([
                'kode_kelas' => $kodeKelas,
                'data' => $qrImage,
                'expires_at' => $expiresAt
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'qr_code' => $qrImage,
                'kode_kelas' => $kodeKelas,
                'nama_kelas' => $kelas->nama_kelas,
                'jurusan' => $kelas->jurusan,
                'tingkat' => $kelas->tingkat,
                'tingkat_romawi' => $kelas->tingkat_romawi,
                'expires_at' => $expiresAt
            ]
        ]);
    }

    /**
     * Mendapatkan QR Code berdasarkan kode kelas
     */
    public function getByKodeKelas($kodeKelas)
    {
        // Cek apakah kelas ada di database
        $kelas = Kelas::where('kode_kelas', $kodeKelas)->first();
        if (!$kelas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        // Cek apakah QR code untuk kelas ini sudah ada
        $existingQrCode = QrCode::where('kode_kelas', $kodeKelas)->first();

        if ($existingQrCode) {
            // Jika QR code sudah ada, kembalikan QR code yang ada
            $qrImage = $existingQrCode->data;
            $expiresAt = $existingQrCode->expires_at;
        } else {
            // Jika QR code belum ada, buat QR code baru
            $uniqueId = \Illuminate\Support\Str::uuid()->toString();
            $data = json_encode([
                'kode_kelas' => $kodeKelas,
                'nama_kelas' => $kelas->nama_kelas,
                'jurusan' => $kelas->jurusan,
                'tingkat' => $kelas->tingkat,
                'timestamp' => now()->timestamp,
                'id' => $uniqueId
            ]);

            // Generate QR code image sebagai base64
            $qrImage = $this->generateQRImage($data);

            // Set expiration time (6 hours from now)
            $expiresAt = now()->addHours(6);

            // Simpan QR code ke database
            QrCode::create([
                'kode_kelas' => $kodeKelas,
                'data' => $qrImage,
                'expires_at' => $expiresAt
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'qr_code' => $qrImage,
                'kode_kelas' => $kodeKelas,
                'nama_kelas' => $kelas->nama_kelas,
                'jurusan' => $kelas->jurusan,
                'tingkat' => $kelas->tingkat,
                'expires_at' => $expiresAt
            ]
        ]);
    }

    /**
     * Helper function untuk generate QR code image
     */
    private function generateQRImage($data)
    {
        try {
            $qrCode = QRCodeGenerator::format('png')
                ->size(300)
                ->errorCorrection('H')
                ->generate($data);

            return 'data:image/png;base64,' . base64_encode($qrCode);
        } catch (\Exception $e) {
            // Fallback to SVG if PNG generation fails (e.g., imagick not available)
            try {
                $qrCodeSvg = QRCodeGenerator::format('svg')
                    ->size(300)
                    ->errorCorrection('H')
                    ->generate($data);

                return 'data:image/svg+xml;base64,' . base64_encode($qrCodeSvg);
            } catch (\Exception $inner) {
                // Rethrow the original exception so the caller can handle it
                throw $e;
            }
        }
    }
}
