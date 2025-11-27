<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class GuruController extends Controller
{
    /**
     * Get the teacher's name for the authenticated user.
     */
    public function getGuruName(Request $request)
    {
        $user = $request->user();  // Get the authenticated user
        $guruName = $user->name;  // Assuming the name is stored in the 'name' field
        
        return response()->json([
            'nama_guru' => $guruName
        ]);
    }
}
