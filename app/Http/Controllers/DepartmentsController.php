<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Http\Requests\StoreDepartmentsRequest;
use App\Http\Requests\UpdateDepartmentsRequest;
use App\Models\Executive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;

class DepartmentsController extends Controller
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
            $position = Department::create([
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
    public function store(StoreDepartmentsRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $departments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $departments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentsRequest $request, Department $departments)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $departments)
    {
        //
    }
    public function readerFormComponent(Request $request): JsonResponse
    {
        $index = $request->get('index', 1);
        $total = $request->get('total', 1);
        $isLast = $index == $total;
       $view = view('components.admin.organization.setting.organization.department-form', ['index' => $index,'total' => $total, 'isLast' => $isLast]);

        return response()->json([
            'success' => true,
            'html' => $view->render()
        ]);
    }
}
