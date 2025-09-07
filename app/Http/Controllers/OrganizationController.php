<?php

namespace App\Http\Controllers;

use App\Models\EmailConfiguration;
use App\Models\Organization;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class OrganizationController
{
        public function index(){
            return view('organization.index');
        }
    public function store(){
        $validated = request()->validate([
            'name' => 'required',
            'description'=>'required',
        ]);
        $user = auth()->user();
        $user->ownedOrganizations()->create($validated);
        return redirect()->back()->with('created', 'Organization created successfully');
    }
    public function show(Request $request)
    {
        try {
            $data = $request->json()->all(); // Get JSON data
            $organization = $data['organization'];
            $organization = Organization::findOrFail($organization['id']);
            $navigations = $data['navigations'];
            return view('components.admin.organization.show', [
                'organization' => $organization,
                'navigations' => $navigations,
            ]);


        } catch (\Exception $e) {
            \Log::error('Organization Show Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => env('APP_DEBUG') ? $e->getMessage() : 'An error occurred'
            ], 500);
        }
    }
}
