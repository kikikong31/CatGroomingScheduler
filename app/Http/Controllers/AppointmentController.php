<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\GroomingService;
use App\Models\Pet;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    
    public function index()
    {
        // Retrieve appointments for the authenticated user
        $appointments = Appointment::where('user_id', Auth::id())
            ->with(['pet', 'groomingService', 'staff']) 
            ->orderBy('start_time', 'desc')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new appointment
     */
    public function create()
    {
        $services = GroomingService::all();
        // Only get pets of the authenticated user
        $pets = Auth::user()->pets; 
        // Acquire all staff members
        $staffMembers = Staff::with('user')->get();

        return view('appointments.create', compact('services', 'pets', 'staffMembers'));
    }

    /**
     * Save a new appointment
     */
    public function store(Request $request)
    {
        // 1. Validate input data
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'grooming_service_id' => 'required|exists:grooming_services,id',
            'start_time' => 'required|date|after:now', 
            'staff_id' => 'nullable|exists:staff,id',  
        ]);

        // 2. Check staff availability if selected
        if ($request->filled('staff_id')) {
            $isBusy = Appointment::where('staff_id', $request->staff_id)
                ->where('start_time', $validated['start_time'])
                ->where('status', '!=', 'cancelled') 
                ->exists();

            if ($isBusy) {
                return back()
                    ->withErrors(['start_time' => 'Sorry, this staff member is already booked at this time.'])
                    ->withInput();
            }
        }

        // 3. Auto-assign staff if none selected
        if (empty($validated['staff_id'])) {
            // Find an available staff member
            $availableStaff = Staff::whereDoesntHave('appointments', function($query) use ($validated) {
                $query->where('start_time', $validated['start_time'])
                      ->where('status', '!=', 'cancelled');
            })->inRandomOrder()->first();

            if (!$availableStaff) {
                return back()
                    ->withErrors(['start_time' => 'No staff available at this time slot. Please choose another time.'])
                    ->withInput();
            }
            
            $validated['staff_id'] = $availableStaff->id;
        }

        // 4. Create the appointment
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'booked';

        Appointment::create($validated);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment booked successfully!');
    }

    /**
     * Cancel an appointment
     */
    public function destroy(Appointment $appointment)
    {
	if ($appointment->user_id !== Auth::id() && Auth::user()->role !== 'manager') {
            abort(403, 'Unauthorized action.');
        }

        $appointment->delete();

        if (Auth::user()->role === 'manager') {
            return redirect()->route('admin.appointments')
                ->with('success', 'Appointment cancelled by Manager.');
        }

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

    
    public function show(Appointment $appointment)
    {
        //
    }

    public function edit(Appointment $appointment)
    {
        //
    }

    public function update(Request $request, Appointment $appointment)
    {
        //
    }
}
