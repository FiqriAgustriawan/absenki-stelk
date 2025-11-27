<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user
     */
    public function index(Request $request)
    {
        try {
            // Filter berdasarkan pencarian jika ada
            $search = $request->input('search');
            $query = User::query();
            
            if ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%");
            }
            
            // Pagination
            $perPage = $request->input('per_page', 10);
            $users = $query->paginate($perPage);
            
            return response()->json([
                'status' => 'success',
                'data' => $users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data user',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Menampilkan detail user
     */
    public function show($id)
    {
        try {
            $user = User::findOrFail($id);
            
            return response()->json([
                'status' => 'success',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * Membuat user baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|unique:users',
            'password' => 'required|string|min:8',
            'name' => 'required|string|max:255',
            'nik' => 'required|string|max:255',
            'kode' => 'required|string|max:255',
            'profil_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Upload gambar profil jika ada
            $profilImagePath = null;
            if ($request->hasFile('profil_image')) {
                $profilImagePath = $request->file('profil_image')->store('profiles', 'public');
            }
            
            // Buat user baru
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'name' => $request->name,
                'nik' => $request->nik,
                'kode' => $request->kode,
                'profil_image' => $profilImagePath,
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'User berhasil dibuat',
                'data' => $user
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal membuat user',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Mengupdate user
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'string|unique:users,username,' . $id,
            'password' => 'nullable|string|min:8',
            'name' => 'string|max:255',
            'nik' => 'string|max:255',
            'kode' => 'string|max:255',
            'profil_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::findOrFail($id);
            
            // Update data user
            if ($request->has('username')) $user->username = $request->username;
            if ($request->has('name')) $user->name = $request->name;
            if ($request->has('nik')) $user->nik = $request->nik;
            if ($request->has('kode')) $user->kode = $request->kode;
            
            // Update password jika ada
            if ($request->has('password')) {
                $user->password = Hash::make($request->password);
            }
            
            // Update gambar profil jika ada
            if ($request->hasFile('profil_image')) {
                $user->profil_image = $request->file('profil_image')->store('profiles', 'public');
            }
            
            $user->save();
            
            return response()->json([
                'status' => 'success',
                'message' => 'User berhasil diupdate',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan atau gagal diupdate',
                'error' => $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * Menghapus user
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'User berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan atau gagal dihapus',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}