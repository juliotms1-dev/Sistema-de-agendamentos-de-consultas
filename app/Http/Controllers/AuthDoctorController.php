<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthDoctorController extends Controller
{
    //
    public function index() {
        return view('doctor/login');
    }
}
