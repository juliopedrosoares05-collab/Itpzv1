<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AuthPagesController extends Controller
{
    public function forgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function novoEstudante(): View
    {
        return view('auth.novo-estudante');
    }
}
