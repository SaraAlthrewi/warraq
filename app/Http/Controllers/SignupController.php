<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class SignupController extends Controller
{
    /**
     * Create the account (the password is hashed by the User model, NFR-02) and log the new reader in.
     */
    public function signup(SignupRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        // A new reader starts with the book open on page 1.
        return redirect()->route('home', ['page' => 1])->with('status', "Welcome, {$user->name}. Your library card is ready.");
    }
}
