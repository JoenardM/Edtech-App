<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function landing()
    {
        return view('landing');
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('classes.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($data, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Those credentials don’t match our records.',
            ]);
        }

        $request->session()->regenerate();

        return response()->json(['redirect' => route('classes.index')]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'confirm' => ['required', 'same:password'],
        ], [
            'email.unique' => 'An account with this email already exists.',
            'confirm.same' => 'Passwords don’t match. Check both fields and try again.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'], // hashed by the model cast
            'role' => 'student', // professors are created by the dean; deans via artisan/seeder
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json(['redirect' => route('classes.index')]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
