<?php

namespace App\Http\Controllers;

use App\Models\PortalUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TikusAuthController extends Controller
{
    public function showLogin()
    {
        if (session('tikus_user_id')) {
            return redirect()->route('tikus.index');
        }

        return view('proyek.tikus.auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $user = PortalUser::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['email' => 'Email atau password salah'])->withInput();
        }

        session()->put('tikus_user_id', $user->id);
        session()->put('tikus_user_role', $user->role);

        return redirect()->route('tikus.index');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['tikus_user_id', 'tikus_user_role']);

        return redirect()->route('tikus.login');
    }
}
