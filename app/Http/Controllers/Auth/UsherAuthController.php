<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Usher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsherAuthController extends Controller
{
    public function showLoginForm()
    {
        // Ambil semua client yang active, sort by slug
        $clients = Client::where('is_active', true)
            ->orderBy('slug', 'asc')
            ->get();
        
        return view('scanner.auth.login', compact('clients'));
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $clientId = $credentials['client_id'];
        unset($credentials['client_id']);
        
        // Cari usher dengan username, password, dan client_id yang sesuai
        $usher = Usher::where('username', $credentials['username'])
            ->where('client_id', $clientId)
            ->first();

        if ($usher && \Hash::check($credentials['password'], $usher->password)) {
            Auth::guard('usher')->login($usher, $request->remember);
            $request->session()->regenerate();
            return redirect()->intended('/scanner/dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah untuk client yang dipilih.',
        ])->withInput($request->except('password'));
    }
    
    public function logout(Request $request)
    {
        Auth::guard('usher')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/scanner/login');
    }
}
