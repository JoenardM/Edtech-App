<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeanController extends Controller
{
    public function professors()
    {
        $professors = User::where('role', 'instructor')
            ->withCount('taughtCourses')
            ->orderBy('name')
            ->get();

        return view('dean.professors', compact('professors'));
    }

    public function storeProfessor(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8', 'max:72'],
        ], [
            'email.unique' => 'An account with this email already exists.',
        ]);

        $temp = $data['password'] ?? Str::random(10);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $temp, // hashed by the model cast
            'role' => 'instructor',
            'must_change_password' => true,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('dean.professors')
            ->with('status', 'Professor account created.')
            ->with('credentials', ['email' => $data['email'], 'password' => $temp]);
    }

    public function resetPassword(User $professor)
    {
        abort_unless($professor->isInstructor(), 404);

        $temp = Str::random(10);
        $professor->update(['password' => $temp, 'must_change_password' => true]);

        return redirect()->route('dean.professors')
            ->with('status', 'Password reset for ' . $professor->name . '.')
            ->with('credentials', ['email' => $professor->email, 'password' => $temp]);
    }

    public function destroyProfessor(User $professor)
    {
        abort_unless($professor->isInstructor(), 404);

        if ($professor->taughtCourses()->exists()) {
            return redirect()->route('dean.professors')
                ->withErrors(['delete' => $professor->name . ' still has classes, so the account can’t be removed.']);
        }

        $professor->delete();

        return redirect()->route('dean.professors')->with('status', 'Professor account removed.');
    }
}
