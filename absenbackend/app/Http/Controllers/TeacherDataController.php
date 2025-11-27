<?php

// TeacherDataController.php
namespace App\Http\Controllers;

use App\Models\User;  // Assuming you are fetching based on the User model
use Illuminate\Http\Request;

class TeacherDataController extends Controller
{
    public function getTeacherName($userId)
    {
        // Assuming you're fetching the teacher name based on the user's ID or a specific logic
        $teacher = User::find($userId); // Adjust this to match your logic, such as querying the user or another model

        if ($teacher) {
            return response()->json(['name' => $teacher->name]); // Return the teacher's name
        }

        return response()->json(['error' => 'Teacher not found'], 404);
    }
}
