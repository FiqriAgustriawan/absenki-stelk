<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\QrCode;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QRCodeGenerator;
use Illuminate\Support\Str;

class GeneratorController extends Controller
{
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
            $uniqueId = Str::uuid()->toString();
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
            $uniqueId = Str::uuid()->toString();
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
     * Mendapatkan daftar kelas berdasarkan jurusan
     */
    public function getKelasByJurusan($jurusan)
    {
        $kelas = Kelas::where('jurusan', $jurusan)->get();

        if ($kelas->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada kelas untuk jurusan ini'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $kelas
        ]);
    }

    /**
     * Mendapatkan daftar semua kelas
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
     * Get RPL classes (specific for frontend)
     */
    public function getKelasRPL()
    {
        return $this->getKelasByJurusan('RPL');
    }

    /**
     * Mendapatkan semua QR code yang tersimpan
     */
    public function getAllQrCodes()
    {
        $qrCodes = QrCode::with('kelas')->get();

        $formattedQrCodes = $qrCodes->map(function ($qrCode) {
            $kelas = $qrCode->kelas;
            return [
                'id' => $qrCode->id,
                'qr_code' => $qrCode->data,
                'kode_kelas' => $qrCode->kode_kelas,
                'nama_kelas' => $kelas ? $kelas->nama_kelas : null,
                'jurusan' => $kelas ? $kelas->jurusan : null,
                'tingkat' => $kelas ? $kelas->tingkat : null,
                'expires_at' => $qrCode->expires_at,
                'created_at' => $qrCode->created_at
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $formattedQrCodes
        ]);
    }

    /**
     * Mendapatkan QR code berdasarkan jurusan
     */
    public function getQrCodesByJurusan($jurusan)
    {
        $qrCodes = QrCode::whereHas('kelas', function ($query) use ($jurusan) {
            $query->where('jurusan', $jurusan);
        })->with('kelas')->get();

        $formattedQrCodes = $qrCodes->map(function ($qrCode) {
            $kelas = $qrCode->kelas;
            return [
                'id' => $qrCode->id,
                'qr_code' => $qrCode->data,
                'kode_kelas' => $qrCode->kode_kelas,
                'nama_kelas' => $kelas ? $kelas->nama_kelas : null,
                'jurusan' => $kelas ? $kelas->jurusan : null,
                'tingkat' => $kelas ? $kelas->tingkat : null,
                'expires_at' => $qrCode->expires_at,
                'created_at' => $qrCode->created_at
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $formattedQrCodes
        ]);
    }

    /**
     * Generate QR Code untuk semua kelas
     */
    public function generateAll()
    {
        // Ambil semua kelas
        $allKelas = Kelas::all();

        if ($allKelas->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada kelas yang ditemukan'
            ], 404);
        }

        $generatedQrCodes = [];

        foreach ($allKelas as $kelas) {
            $kodeKelas = $kelas->kode_kelas;

            // Cek apakah QR code untuk kelas ini sudah ada
            $existingQrCode = QrCode::where('kode_kelas', $kodeKelas)->first();

            if ($existingQrCode) {
                // Jika QR code sudah ada, gunakan yang ada
                $qrImage = $existingQrCode->data;
                $expiresAt = $existingQrCode->expires_at;
            } else {
                // Jika QR code belum ada, buat QR code baru
                $uniqueId = Str::uuid()->toString();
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

            $generatedQrCodes[] = [
                'qr_code' => $qrImage,
                'kode_kelas' => $kodeKelas,
                'nama_kelas' => $kelas->nama_kelas,
                'jurusan' => $kelas->jurusan,
                'tingkat' => $kelas->tingkat,
                'expires_at' => $expiresAt
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $generatedQrCodes
        ]);
    }

    /**
     * Helper untuk generate QR image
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
            // Fallback to svg if png generation fails (e.g., imagick not installed)
            try {
                $qrCodeSvg = QRCodeGenerator::format('svg')
                    ->size(300)
                    ->errorCorrection('H')
                    ->generate($data);

                return 'data:image/svg+xml;base64,' . base64_encode($qrCodeSvg);
            } catch (\Exception $inner) {
                // Rethrow the original exception so caller can handle it
                throw $e;
            }
        }
    }
}
