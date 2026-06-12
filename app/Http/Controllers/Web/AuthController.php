<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginUser()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }
        return view('auth.login-user');
    }

    public function showLoginAdmin()
    {
        // Jika sudah login sebagai admin, redirect ke dashboard
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login-admin');
    }

    public function login(Request $request)
    {
        \Log::info('Login Attempt', [
            'email' => $request->email,
        ]);

        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            \Log::info('Login Validation Passed', [
                'email' => $credentials['email'],
            ]);

            if (Auth::attempt($credentials, $request->filled('remember'))) {
                $user = Auth::user();
                
                \Log::info('Login Success', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'role' => $user->role,
                ]);

                // Regenerate session untuk security (session sudah pasti ada di web route)
                $request->session()->regenerate();
                
                // Validasi role untuk admin login
                if ($request->routeIs('login.admin.post')) {
                    if (!$user->isAdmin()) {
                        Auth::logout();
                        return back()->withErrors([
                            'email' => 'Anda bukan admin. Silakan login sebagai user.',
                        ])->onlyInput('email');
                    }
                    return redirect()->intended(route('dashboard'))->with('success', 'Login admin berhasil!');
                }
                
                // Redirect berdasarkan role untuk user login
                if ($user->isAdmin()) {
                    // Admin yang login via user login page, tetap redirect ke admin dashboard
                    return redirect()->intended(route('dashboard'))->with('success', 'Login berhasil!');
                } else {
                    return redirect()->intended(route('user.dashboard'))->with('success', 'Login berhasil!');
                }
            }

            \Log::warning('Login Failed', [
                'email' => $credentials['email'],
            ]);

            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Login Validation Error', [
                'errors' => $e->errors(),
            ]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Login Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->withErrors([
                'email' => 'Terjadi kesalahan saat login. Silakan coba lagi.',
            ])->onlyInput('email');
        }
    }

    public function showRegisterUser()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }
        return view('auth.register-user');
    }

    public function showRegisterAdmin()
    {
        // Jika sudah login sebagai admin, redirect ke dashboard
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register-admin');
    }

    public function registerUser(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'user', // Role user
            ]);

            Auth::login($user);

            // Regenerate session setelah login
            $request->session()->regenerate();

            \Log::info('User Registration Success', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            return redirect()->route('user.dashboard')->with('success', 'Registrasi berhasil! Anda sudah login otomatis.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('User Registration Validation Error', [
                'errors' => $e->errors(),
            ]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('User Registration Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat registrasi: ' . $e->getMessage(),
            ])->withInput();
        }
    }

    public function registerAdmin(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'admin', // Role admin
            ]);

            Auth::login($user);

            // Regenerate session setelah login
            $request->session()->regenerate();

            \Log::info('Admin Registration Success', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            return redirect()->route('dashboard')->with('success', 'Registrasi admin berhasil!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Admin Registration Validation Error', [
                'errors' => $e->errors(),
            ]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Admin Registration Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat registrasi: ' . $e->getMessage(),
            ])->withInput();
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::logout();
            
            // Invalidate session (session sudah pasti ada di web route)
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login.user')->with('success', 'Logout berhasil!');
        } catch (\Exception $e) {
            \Log::error('Logout Error', [
                'message' => $e->getMessage(),
            ]);
            
            return redirect()->route('login.user');
        }
    }
}
