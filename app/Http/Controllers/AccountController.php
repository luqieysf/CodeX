<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function login()
    {
        return view('login', ['demo' => config('codex.demo')
            ? User::whereIn('handle', ['aina', 'daniel'])->with('team')->orderBy('handle')->get() : collect()]);
    }

    public function authenticate(Request $request)
    {
        $data = $request->validate(['handle' => 'required|string', 'password' => 'required|string']);
        if (! Auth::attempt($data, $request->boolean('remember'))) {
            return back()->withInput($request->only('handle'))->withErrors(['handle' => 'That username and password do not match.']);
        }
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function register()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'handle' => ['required', 'string', 'max:24', 'regex:/^[A-Za-z0-9._-]+$/', 'unique:users'],
            'specialty' => ['required', Rule::in(config('codex.specialties'))],
            'password' => 'required|string|min:8|max:72|confirmed',
        ], ['handle.regex' => 'Use only letters, numbers, dots and dashes in the username.', 'handle.unique' => 'That username is taken.']);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->route('join')->with('success', 'Your account is ready.');
    }

    /** Steps into the made-up team. Does not exist unless DEMO is on. */
    public function demo(Request $request, string $handle)
    {
        abort_unless(config('codex.demo') && in_array($handle, ['aina', 'daniel'], true), 404);
        Auth::login(User::where('handle', $handle)->firstOrFail());
        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function edit()
    {
        return view('account');
    }

    public function update(Request $request)
    {
        $this->me()->update($request->validate([
            'name' => 'required|string|max:80',
            'specialty' => ['required', Rule::in(config('codex.specialties'))],
        ]));

        return back()->with('success', 'Saved.');
    }

    public function password(Request $request)
    {
        // In the demo, one visitor must not lock out the next.
        abort_if(config('codex.demo') && $this->me()->team?->tag === 'RUN', 403, 'The demo accounts keep their password.');
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|max:72|confirmed',
        ], ['current_password.current_password' => 'That is not your current password.']);
        $this->me()->forceFill(['password' => $data['password'], 'remember_token' => null])->save();
        $request->session()->regenerate();

        return back()->with('success', 'Your password is changed.');
    }
}
