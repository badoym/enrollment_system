<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrarDashboard extends Controller
{
    public function index(){
        return view('registrar.dashboard.index');
    }
}
