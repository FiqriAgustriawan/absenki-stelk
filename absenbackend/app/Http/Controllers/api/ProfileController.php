<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function index()
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 404);
            }
            
            // Format profile image URL if exists
            $profileImage = null;
            if ($user->profil_image) {
                $profileImage = url('storage/' . $user->profil_image);
            }
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'nik' => $user->nik,
                    'kode' => $user->kode,
                    'profil_image' => $profileImage
                ]
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error fetching profile', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengambil data profil',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function update(Request $request)
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 404);
            }
            
            // Validate request data
            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|string|max:255',
                'nik' => 'sometimes|string|max:255',
                'kode' => 'sometimes|string|max:255',
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            // Update user data
            if ($request->has('name')) {
                $user->name = $request->name;
            }
            
            if ($request->has('nik')) {
                $user->nik = $request->nik;
            }
            
            if ($request->has('kode')) {
                $user->kode = $request->kode;
            }
            
            $user->save();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Profil berhasil diperbarui',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'nik' => $user->nik,
                    'kode' => $user->kode
                ]
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error updating profile', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat memperbarui profil',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function uploadImage(Request $request)
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 404);
            }
            
            // Validate request data - Fix field name to match frontend
            $validator = Validator::make($request->all(), [
                'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            
            if ($validator->fails()) {
                Log::error('Profile image validation failed', [
                    'errors' => $validator->errors()->toArray()
                ]);
                
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            // Store new image with unique name to prevent overwrite
            $imagePath = $request->file('profile_image')->store('profile-images/'.time().'_'.uniqid(), 'public');
            
            // Update user data
            $user->profil_image = $imagePath;
            $user->save();
            
            // Log for debugging
            Log::info('User profile image updated', [
                'user_id' => $user->id, 
                'image_path' => $imagePath,
                'full_url' => url('storage/'.$imagePath)
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Foto profil berhasil diperbarui',
                'data' => [
                    'profil_image' => url('storage/'.$imagePath)
                ]
            ], 200);
            
        } catch (\Exception $e) {
            // Log error for debugging
            Log::error('Error uploading profile image', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengunggah foto profil',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}