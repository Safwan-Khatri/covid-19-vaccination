<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // Check if input is email or username
        $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        
        $credentials = [
            $field => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            
            // Debug: Log user role
            \Log::info('User login attempt', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'isAdmin' => $user->isAdmin(),
                'isHospital' => $user->isHospital(),
                'isPatient' => $user->isPatient()
            ]);
            
            // Direct role check for better debugging
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'hospital') {
                return redirect()->route('hospital.dashboard');
            } elseif ($user->role === 'patient') {
                return redirect()->route('patient.dashboard');
            }

            return redirect('/');
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'role' => 'required|in:patient,hospital',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => $request->role,
        ]);

        Auth::login($user);

        return redirect()->route('patient.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    /**
     * Reset admin password (development helper)
     * Route: /admin/reset-password
     */
    public function resetAdminPassword()
    {
        $admin = User::where('email', 'admin@covid.com')->first();
        
        if ($admin) {
            $admin->update([
                'password' => Hash::make('password'),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Admin password reset to: password',
                'email' => 'admin@covid.com',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Admin user not found',
        ], 404);
    }
}
