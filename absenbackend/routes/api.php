<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Api\QRCodeController;
use App\Http\Controllers\Api\HistoriAbsensiController;
use App\Http\Controllers\Api\StatistikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeacherDataController;
use App\Http\Controllers\Api\GuruController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\HistoriAdminController;
use App\Http\Controllers\Api\StatistikAdminController;
use App\Http\Controllers\Api\GeneratorController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\Api\DaftarUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// ===== PUBLIC ROUTES =====
// Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Public teacher data route
Route::get('teacher/{userId}', [TeacherDataController::class, 'getTeacherName']);

// Certificate routes
Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
Route::get('/certificates/create', [CertificateController::class, 'create'])->name('certificates.create');
Route::post('/certificates', [CertificateController::class, 'store'])->name('certificates.store');
Route::get('/certificates/verify/{id}', [CertificateController::class, 'verify'])->name('certificates.verify');
Route::get('/certificates/share/{id}', [CertificateController::class, 'shareQrCode'])->name('certificates.shareQrCode');

// ===== ADMIN PUBLIC ROUTES =====
Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/register', [AdminAuthController::class, 'register']);
});

// ===== PROTECTED USER ROUTES =====
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // User info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Nama guru route
    Route::get('/nama-guru', function (Request $request) {
        return response()->json([
            'status' => 'success',
            'nama_guru' => $request->user()->name
        ]);
    });
    
    // Profile routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index']);
        Route::post('/update', [ProfileController::class, 'update']);
        Route::post('/upload-image', [ProfileController::class, 'uploadImage']);
    });
    
    // Guru routes
    Route::prefix('guru')->group(function () {
        Route::get('/nama', [GuruController::class, 'getNamaGuru']);
        Route::get('/detail', [GuruController::class, 'getDetailGuru']);
        Route::get('/statistik-kehadiran', [GuruController::class, 'getStatistikKehadiran']);
    });
    
    // Absensi routes
    Route::prefix('absensi')->group(function () {
        Route::post('/', [AbsensiController::class, 'store']);
        Route::get('/histori', [HistoriAbsensiController::class, 'index']);
        Route::get('/histori/range', [HistoriAbsensiController::class, 'getByDateRange']);
    });
    
    // Statistik routes
    Route::prefix('statistik')->group(function () {
        Route::get('/bulanan', [StatistikController::class, 'getMonthlyStatistics']);
    });
    
    // Leaderboard routes
    Route::prefix('leaderboard')->group(function () {
        Route::get('/', [LeaderboardController::class, 'getStatistics']);
        Route::get('/user/{userId}', [LeaderboardController::class, 'getUserStatistics']);
    });
    
    // QR Code and Kelas routes
    Route::prefix('kelas')->group(function () {
        Route::get('/', [QRCodeController::class, 'getAllKelas']);
        Route::get('/{kodeKelas}', [QRCodeController::class, 'getKelasByKode']);
    });
    
    Route::prefix('qr-code')->group(function () {
        Route::post('/generate', [QRCodeController::class, 'generate']);
        Route::get('/{kodeKelas}', [QRCodeController::class, 'getByKodeKelas']);
    });
});

// ===== PROTECTED ADMIN ROUTES =====
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    // Auth routes
    Route::post('/logout', [AdminAuthController::class, 'logout']);
    
    // Admin profile
    Route::get('/profile', [AdminAuthController::class, 'profile']);
    
    // Dashboard stats
    Route::get('/stats', [AdminDashboardController::class, 'getStats']);
    
    // History routes
    Route::get('/history', [HistoriAdminController::class, 'index']);
    Route::get('/history/{id}', [HistoriAdminController::class, 'show']);
    Route::get('/history/summary', [HistoriAdminController::class, 'summary']);
    
    // Export Admin absensi to CSV
    Route::get('/export-absensi', [HistoriAdminController::class, 'export']);
    
    // Statistics routes
    Route::prefix('statistics')->group(function () {
        Route::get('/monthly', [StatistikAdminController::class, 'monthlyStatistics']);
        Route::get('/users', [StatistikAdminController::class, 'userStatistics']);
        Route::get('/users/{id}', [StatistikAdminController::class, 'userStatistics']);
        Route::get('/classes', [StatistikAdminController::class, 'classStatistics']);
    });
    
    // User management
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/{id}', [UserController::class, 'show']);
    });
    
    // Absensi management
    Route::prefix('absensi')->group(function () {
        Route::get('/', [AbsensiController::class, 'index']);
        Route::get('/{id}', [AbsensiController::class, 'show']);
    });
    
    // Daftar User routes
    Route::prefix('daftar-user')->group(function () {
        Route::get('/', [DaftarUserController::class, 'index']);
        Route::get('/{id}', [DaftarUserController::class, 'show']);
        Route::post('/', [DaftarUserController::class, 'store']);
        Route::put('/{id}', [DaftarUserController::class, 'update']);
        Route::delete('/{id}', [DaftarUserController::class, 'destroy']);
    });
    
    // QR Generator routes
    Route::prefix('generator')->group(function () {
        Route::post('/generate', [GeneratorController::class, 'generate']);
        Route::post('/generate-all', [GeneratorController::class, 'generateAll']);
        Route::get('/kelas-rpl', [GeneratorController::class, 'getKelasRPL']);
        Route::get('/kelas/{kodeKelas}', [GeneratorController::class, 'getByKodeKelas']);
        Route::get('/kelas-by-jurusan/{jurusan}', [GeneratorController::class, 'getKelasByJurusan']);
        Route::get('/all-kelas', [GeneratorController::class, 'getAllKelas']);
        Route::get('/all-qrcodes', [GeneratorController::class, 'getAllQrCodes']);
        Route::get('/qrcodes-by-jurusan/{jurusan}', [GeneratorController::class, 'getQrCodesByJurusan']);
    });
});