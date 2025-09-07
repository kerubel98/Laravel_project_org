<?php

use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\DirectoratesController;
use App\Http\Controllers\ExecutiveController;
use App\Http\Controllers\OrganizationConfigController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Livewire\Admin\Home;
use App\Livewire\Auth;
use App\Models\Executive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
Route::get ('/', function (){
    return redirect ('home');
});

Route::get('/home', Home::class)->name('home')->middleware('auth');
Route::controller(OrganizationController::class)
    ->middleware('auth')
    ->group(function() {
        Route::post('/organization/create', 'store');
        Route::get('/organization', 'index');
    });


Route::get('/logout', function (){
    auth()->logout();
    return redirect('/home');
});

Route::get('/login', Auth::class)->name('login');

// routes/api.php
Route::post('/initiate-oauth', [AuthController::class, 'initiateOAuth']);
Route::get('organization/oauth/callback', [AuthController::class, 'oauthCallback']);

Route::post('/organization-show', [OrganizationController::class, 'show']);
Route::get('/department-form',[DepartmentsController::class,'readerFormComponent']);

Route::post ('position/create', [PositionController::class, 'create']);
Route::post('/ceo/create', [ExecutiveController::class, 'create']);
Route::post ('department/create', [DepartmentsController::class, 'create']);
Route::post ('directorate/create', [DirectoratesController::class, 'create']);
Route::post ('teams/create', [TeamController::class, 'create']);
Route::post ('configuration/save', [OrganizationConfigController::class, 'create']);
Route::post('/render-component', [OrganizationConfigController::class, 'renderComponents']);
Route::post ('update-ceo/{id}',[ExecutiveController::class, 'update'])->name ('ceo.update');

Route::get('/search-users', [UserController::class, 'search'])->name('users.search');
Route::post ('assignPosition', [PositionController::class, 'assignPosition']);
