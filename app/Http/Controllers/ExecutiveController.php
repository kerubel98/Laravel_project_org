<?php

namespace App\Http\Controllers;

use App\Models\Executive;
use App\Http\Requests\StoreExecutiveRequest;
use App\Http\Requests\UpdateExecutiveRequest;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ExecutiveController extends Controller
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
            $position = Executive::create([
                'organization_id' => $validated['organization_id'],
                'is_enabled' => $validated['is_enabled'],
            ]);
            return response()->json(['data' => $position->id]);

        } catch (ValidationException $e) {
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
    public function store(StoreExecutiveRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Executive $executive)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Executive $executive)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            $validatedData = $request->validate(
                [
                    'id'=>'required|integer|',
                    'number_of_departments'=>'required|integer'
                ]);
            $executive = Executive::find($validatedData['id']);

            $updated = $executive->update(
                [
                    'number_of_departments' => $validatedData['number_of_departments'],
                    'is_enabled'=>true
                ]);

            return response ()->json(
                [
                    'success' => $executive,
                ]);

        }catch (ValidationException $e) {
            return response()->json(
                [
                    'error' => 'Validation error',
                    'messages' => $e->errors()
                ]);
        };
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Executive $executive)
    {
        //
    }
}
