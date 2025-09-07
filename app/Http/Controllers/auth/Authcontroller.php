<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Livewire\Auth;
use Illuminate\Http\Request;
use function Termwind\render;

class Authcontroller extends Controller
{
   public function index(){
     return  app(Auth::class)->render();
   }
}
