<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user && $user->mustChangePassword()) {
            return redirect()->route('password.change');
        }

        return redirect()->route('painel');
    }
}
