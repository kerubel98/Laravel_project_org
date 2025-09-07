<?php

namespace App\Http\Controllers;

use App\Models\EmailConfiguration;
use App\Http\Requests\StoreEmailConfigurationRequest;
use App\Http\Requests\UpdateEmailConfigurationRequest;

class EmailConfigurationController extends Controller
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
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmailConfigurationRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(EmailConfiguration $emailConfiguration)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmailConfiguration $emailConfiguration)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmailConfigurationRequest $request, EmailConfiguration $emailConfiguration)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailConfiguration $emailConfiguration)
    {
        //
    }
}
