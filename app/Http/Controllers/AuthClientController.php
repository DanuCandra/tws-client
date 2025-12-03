<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthClientController extends Controller
{
    private $api = "http://127.0.0.1:8000/api";

    public function showRegister()
    {
        if (session('token')) {
            return redirect('/employees');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $response = Http::post("$this->api/register", $request->all());

        if ($response->failed()) {
            return back()->with('error', $response->json()['message'] ?? 'Register failed');
        }

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function showLogin()
    {
        if (session('token')) {
            return redirect('/employees');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $response = Http::post("$this->api/login", $request->only('email', 'password'));

        if ($response->failed()) {
            return back()->with('error', 'Email atau password salah');
        }

        session(['token' => $response['token']]);

        return redirect('/employees');
    }



    public function logout()
    {
        if (session('token')) {
            Http::withToken(session('token'))->post("$this->api/logout");
        }

        session()->forget('token');

        return redirect('/login');
    }
}
