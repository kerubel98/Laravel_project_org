<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Directorate;
use App\Models\Executive;
use App\Models\OrganizationConfig;
use App\Http\Requests\StoreOrganizationConfigRequest;
use App\Http\Requests\UpdateOrganizationConfigRequest;
use App\Models\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrganizationConfigController extends Controller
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
                'structure' => 'required',
                'ceo_id'=>'nullable|',
                'department_id'=>'nullable|',
                'directorate_id'=>'nullable|',
                'teams_id'=>'nullable|',
            ]);
            $position = OrganizationConfig::create([
                'organization_id' => $validated['organization_id'],
                'structure' => $validated['structure'],
                'ceo_id' => $validated['ceo_id'],
                'department_id' => $validated['department_id'],
                'directorate_id' => $validated['directorate_id'],
                'teams_id' => $validated['teams_id'],
            ]);
            return response()->json(['data' => $position]);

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
    public function store(StoreOrganizationConfigRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(OrganizationConfig $organizationConfig)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrganizationConfig $organizationConfig)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrganizationConfigRequest $request, OrganizationConfig $organizationConfig)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrganizationConfig $organizationConfig)
    {
        //
    }

    public function renderComponents(Request $request): JsonResponse
    {
        try {
            $id = (int) $request->input('id', 0);
            $type = $request->input('type'); // ceo, department, etc.

            // Validate input
            if (!$type) {
                return response()->json([
                    'success' => false,
                    'error' => 'Type parameter is required'
                ], 400);
            }

            // Fetch model and prepare view data
            $viewData = [];
            $view = null;
            if(!$id){
                return response()->json([
                    'success' => false,
                    'error' => 'Id parameter is required'
                ], 400);
            }


            switch ($type) {
                case 'ceo':
                    $model = Executive::find($id);
                    $viewData = [
                        'id'=>$model->id,
                        'number_of_departments'=>$model->number_of_departments,
                        'is_enabled'=>$model->is_enabled,
                        'model' =>  $model,
                        'position'=>$model->position
                    ];
                    \Log::error('ceo data passed: ' . json_encode($viewData));
                    $view = view('components.admin.organization.setting.organization.ceo-form', $viewData);
                    break;
                case 'department':
                    $model = Department::find($id);
                    $viewData = [
                        'model' => $model,
                        'id' =>  $model->id,
                        'is_enabled'=>$model->is_enabled,
                        'number_of_teams'=>$model->number_of_teams,
                        'position'=>$model->position
                    ];
                    $view = view('components.admin.organization.setting.organization.department', $viewData);
                    break;

                case 'directorate':
                    $model = Directorate::find($id);
                    $viewData = [
                        'model' => $model,
                        'id' => $model->id,
                        'position'=>$model->position
                    ];
                    $view = view('components.admin.organization.setting.organization.directorate', $viewData);
                    break;

                case 'team':
                    $model = Team::find($id);
                    $viewData = [
                        'model' => $model,
                        'id' => $model->id,
                        'position'=>$model->position
                    ];
                    $view = view('components.admin.organization.setting.organization.teams', $viewData);
                    break;

                default:
                    return response()->json([
                        'success' => false,
                        'error' => 'Invalid component type: ' . $type
                    ], 400);
            }

            if (!$view) {
                return response()->json([
                    'success' => false,
                    'error' => 'View not found for type: ' . $type
                ], 400);
            }


            return response()->json([
                'success' => true,
                'html' => $view->render(),
                'model' => $model ? $model->toArray() : null, // Optional: send model data
                'type' => $type,
                'viewData'=>$viewData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }
}
