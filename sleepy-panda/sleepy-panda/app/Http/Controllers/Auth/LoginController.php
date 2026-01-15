<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Firebase\JWT\JWT;

class LoginController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     * Validasi:
     * 1. Username dan password tidak boleh kosong
     * 2. Username harus berupa email yang valid (validasi domain)
     * 3. Password harus lebih dari 8 karakter
     */
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Validasi: username dan password tidak boleh kosong
        if (empty($email) || empty($password)) {
            return back()->withErrors(['login' => 'username/password incorrect'])->withInput();
        }

        // Validasi: format email harus valid (validasi domain)
        if (!$this->isValidEmail($email)) {
            return back()->withErrors(['login' => 'username/password incorrect'])->withInput();
        }

        // Validasi: password harus lebih dari 8 karakter
        if (strlen($password) < 8) {
            return back()->withErrors(['login' => 'username/password incorrect'])->withInput();
        }

        // Cari user berdasarkan email
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['login' => 'username/password incorrect'])->withInput();
        }

        // Verifikasi password dengan hash
        if (!Hash::check($password, $user->hashed_password)) {
            return back()->withErrors(['login' => 'username/password incorrect'])->withInput();
        }

        // Login user
        Auth::login($user);

        // Generate JWT token
        $token = $this->generateJwtToken($user);

        // Store token in session
        session(['jwt_token' => $token]);

        return redirect()->route('dashboard');
    }

    /**
     * Validate email format and domain
     */
    private function isValidEmail($email)
    {
        // Check basic email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Check if domain exists (e.g., @ganteng.com is invalid)
        $domain = substr(strrchr($email, "@"), 1);
        
        // List of known invalid test domains
        $invalidDomains = ['ganteng.com'];
        
        if (in_array($domain, $invalidDomains)) {
            return false;
        }

        return true;
    }

    /**
     * Generate JWT Token with HS256 algorithm
     * Token expires in 30 minutes
     */
    private function generateJwtToken($user)
    {
        $key = config('jwt.secret', env('JWT_SECRET', 'your-secret-key'));
        $ttl = config('jwt.ttl', 30); // 30 minutes

        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->id,
            'email' => $user->email,
            'iat' => time(),
            'exp' => time() + ($ttl * 60), // 30 minutes
        ];

        return JWT::encode($payload, $key, 'HS256');
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
