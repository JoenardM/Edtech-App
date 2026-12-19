<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function showChangePassword()
    {
        return view('account.change-password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'That isn’t your current password.',
            'password.different' => 'Choose a password different from your current one.',
        ]);

        $request->user()->update([
            'password' => $data['password'], // hashed by the model cast
            'must_change_password' => false,
        ]);

        return redirect()->route('classes.index')->with('status', 'Password updated.');
    }
}
