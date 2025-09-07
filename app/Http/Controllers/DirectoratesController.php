<?php

namespace App\Http\Controllers;

use App\Models\Directorate;
use App\Http\Requests\StoreDirectoratesRequest;
use App\Http\Requests\UpdateDirectoratesRequest;
use App\Models\Executive;
use Illuminate\Http\Request;

class DirectoratesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'organization_id'=>'required',
                'is_enabled' => 'required',
            ]);
            $position = Directorate::create([
                'organization_id' => $validated['organization_id'],
                'is_enabled' => $validated['is_enabled'],
            ]);
            return response()->json(['data' => $position->id]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation error',
                'messages' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('position not created error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to create position.',
                'message' => $e->getMessage() // Only return message in development
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDirectoratesRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Directorate $directorates)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Directorate $directorates)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDirectoratesRequest $request, Directorate $directorates)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Directorate $directorates)
    {
        //
    }
}
