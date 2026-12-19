<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(LoginRequest $request): RedirectResponse
    {
        if (Auth::attempt($request->validated())) {
            // A fresh session id after login guards against session fixation.
            $request->session()->regenerate();

            // Back to where the reader was heading, or to the open book on page 1.
            return redirect()->intended(route('home', ['page' => 1]))->with('status', "Welcome back, {$request->user()->name}.");
        }

        return redirect()->back()->withInput($request->only('email'))->withErrors(['email' => 'The entered information is not correct']);
    }
}
