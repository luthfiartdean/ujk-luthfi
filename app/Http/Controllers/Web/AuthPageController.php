<?php

namespace App\Http\Controllers\Web;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthPageController extends Controller
{
    public function showRegister()
    {
        if (session('jwt_token')) {
            return redirect('/laundry-orders');
        }
        return view('auth.register');
    }

    public function doRegister(Request $request)
    {
        if (session('jwt_token')) {
            return redirect('/laundry-orders');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $token = auth('api')->login($user);
            session(['jwt_token' => $token]);

            return redirect('/laundry-orders')->with('success', 'Register berhasil, selamat datang!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Register gagal: ' . $e->getMessage());
        }
    }

    public function showLogin()
    {
        if (session('jwt_token')) {
            return redirect('/laundry-orders');
        }
        return view('auth.login');
    }

    public function doLogin(Request $request)
    {
        if (session('jwt_token')) {
            return redirect('/laundry-orders');
        }

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if (!$token = auth('api')->attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        session(['jwt_token' => $token]);

        return redirect('/laundry-orders')->with('success', 'Login berhasil!');
    }

    public function logout(Request $request)
    {
        session()->forget('jwt_token');
        auth('api')->logout();

        return redirect('/login')->with('success', 'Logout berhasil.');
    }
}