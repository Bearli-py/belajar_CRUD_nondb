<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin() {
        return view('login');
    }

    public function login() {
        // logic login
    }

    public function logout() {
        // logic logout
    }

    public function dashboard() {
        return view('dashboard');
    }
}
