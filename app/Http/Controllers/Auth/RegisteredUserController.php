<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\StudentId;
use Closure;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $throttleKey = 'register:' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            abort(429);
        }

        RateLimiter::hit($throttleKey, 60);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:5',
                'max:255',
                'regex:/^[\pL][\pL\s.\'-]*$/u',
                'regex:/^\S+(\s+\S+)+$/',
            ],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'student_id' => [
                'required',
                'regex:/^\d{4}-\d{5}$/',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (User::where('student_id_hash', StudentId::hash($value))->exists()) {
                        $fail('This student ID cannot be used.');
                    }
                },
            ],
            'required_hours' => ['required', 'integer', 'min:1', 'max:1000'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.regex' => 'Enter your full name (first and last name) using letters only, for example: Juan Dela Cruz.',
            'required_hours.min' => 'Required hours must be at least 1.',
            'required_hours.max' => 'Required hours cannot be more than 1000.',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->student_id = StudentId::encrypt($validated['student_id']);
        $user->student_id_hash = StudentId::hash($validated['student_id']);
        $user->required_hours = (int) $validated['required_hours'];
        $user->account_status = 'pending';
        $user->save();

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('status', 'Registration received. An admin must approve your account before you can log in.');
    }
}
