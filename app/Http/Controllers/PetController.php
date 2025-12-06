<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PetController extends Controller
{
    public function __construct()
    {
        // Retain authorization for all resource methods
        $this->authorizeResource(Pet::class, 'pet');
    }

    public function index()
    {
        // Obtain pets belonging to the authenticated user
        $pets = Auth::user()->pets;
        return view('pets.index', compact('pets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
    {

        // 1. Verify input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'age' => 'required|integer',
            'image' => 'nullable|image|max:2048',
            'notes' => 'nullable|string',
        ]);
        // 2. Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('pets', 'public');
            $validated['image'] = $path;
        }

        // 3. Create new pet record associated with the authenticated user
        $request->user()->pets()->create($validated);

        return redirect()->route('pets.index')
            ->with('success', 'Pet added successfully! 🐾');
    }

    public function show(Pet $pet)
    {
        return view('pets.show', compact('pet'));
    }


    public function edit(Pet $pet)
    {
        return view('pets.edit', compact('pet'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pet $pet)
    {
        // 1. Verify input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'age' => 'required|integer',
            'image' => 'nullable|image|max:2048',
            'notes' => 'nullable|string',
        ]);

        // 2. Handle image upload
        if ($request->hasFile('image')) {
            // If there's an existing image, delete it
            if ($pet->image) {
                Storage::disk('public')->delete($pet->image);
            }
            // Store the new image
            $path = $request->file('image')->store('pets', 'public');
            $validated['image'] = $path;
        }

        // 3. Update pet record
        $pet->update($validated);

        return redirect()->route('pets.index')
            ->with('success', 'Pet details updated successfully! ✨');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pet $pet)
    {
        // Delete associated image if it exists
        if ($pet->image) {
            Storage::disk('public')->delete($pet->image);
        }

        $pet->delete();

        return redirect()->route('pets.index')
            ->with('success', 'Pet removed successfully.');
    }
}
