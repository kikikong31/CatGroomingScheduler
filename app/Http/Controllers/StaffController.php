<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function schedule()
    {
        $user = Auth::user();

        // 1. Check if the user is a staff member
        if ($user->role !== 'staff' || !$user->staff) {
            abort(403, 'Access denied. You are not a registered staff member.');
        }

        // 2. Access staff member's appointments
        // Retrieve data using the $user->staff->appointments relationship
        $appointments = $user->staff->appointments()
            ->with(['pet', 'groomingService', 'user']) 
            ->orderBy('start_time', 'asc') 
            ->get();

        return view('staff.schedule', compact('appointments'));
    }
}
