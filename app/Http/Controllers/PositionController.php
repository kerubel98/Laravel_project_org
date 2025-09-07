<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Directorate;
use App\Models\EmailConfiguration;
use App\Models\Executive;
use App\Models\Position;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PositionController extends Controller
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
                'organization_id'=>'required|integer',
                'title' => 'required',
                'type' => 'required',
                'is_enabled' => 'required',
                'positionable_type'=>'required|string',
                'positionable_id'=>'required|integer',
            ]);
            $positionableClass = $this->mapPositionableType($validated['positionable_type']);

            if (!class_exists($positionableClass)) {
                return response()->json([
                    'error' => 'Invalid positionable type',
                    'positionable_type' => $validated['positionable_type']
                ], 400);
            }
            $positionable = $positionableClass::find($validated['positionable_id']);
            if (!$positionable) {
                return response()->json([
                    'error' => 'Positionable not found'
                ], 404);
            }
            $position = new Position([
                'organization_id' => $validated['organization_id'],
                'title' => $validated['title'],
                'type' => $validated['type'],
                'is_enabled' => $validated['is_enabled'] ?? true,
            ]);
            $position->positionable()->associate($positionable);
            $position->save();


            return response()->json([
                'success' => true,
                'position' => $position->id,
            ]);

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
    public function store(StorePositionRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePositionRequest $request, Position $position)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Position $position)
    {
        //
    }
    protected function mapPositionableType($typeString)
    {
        $mapping = [
            'App\\Models\\Executive' => Executive::class,
            'App\\Models\\Department' => Department::class,
            'App\\Models\\Directorate' => Directorate::class,
            'App\\Models\\Team' => Team::class,
        ];

        return $mapping[$typeString] ?? $typeString;
    }
    protected function mapPostionType ($positionType)
    {
        $mapping = [
            'executive'=>Executive::class,
            'Department'=>Department::class,
            'Directorate'=>Directorate::class,
            'Team'=>Team::class,
        ];
        return $mapping[$positionType] ?? $positionType;
    }

    public function assignPosition(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'organization_id' => 'required|integer',
            'positionable_type' => 'required|string',
            'positionable_id' => 'required|integer',
            'title' => 'required',
            'type' => 'required',
            'user_id' => 'required|integer',
        ]);

        try {
            $positionableClass = $this->mapPostionType($validated['type']);

            if (!class_exists($positionableClass)) {
                return response()->json([
                    'error' => 'Invalid positionable type: ' . $validated['type'],
                    'positionable_type' => $validated['positionable_type']
                ], 400);
            }

            // Find the positionable model (Executive, etc.)
            $positionable = $positionableClass::find($validated['positionable_id']);

            if (!$positionable) {
                return response()->json([
                    'error' => 'Positionable not found'
                ], 404);
            }

            // Check if the positionable has a position
            if (!$positionable->position) {
                return response()->json([
                    'error' => 'Positionable does not have an associated position'
                ], 404);
            }
            $user = User::find($validated['user_id']);
            if (!$user) {
                return response()->json([
                    'error' => 'User not found'
                ], 404);
            }

            // Assign the user to the position
            $assignment = $positionable->position->assignUser($user);

            return response()->json([
                'message' => 'Position assigned successfully',
                'assignment' => $assignment
            ]);

        } catch (\Exception $e) {
            // Log the full error for debugging
            \Log::error('Position assignment error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to assign position',
                'details' => 'Please check your database relationships and foreign key constraints'.$e->getMessage()
            ], 500);
        }
    }
}
