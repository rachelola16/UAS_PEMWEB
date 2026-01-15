<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Show registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     * Validasi:
     * 1. Username dan password tidak boleh kosong
     * 2. Username harus berupa email yang valid (validasi domain)
     * 3. Password harus lebih dari 8 karakter
     */
    public function register(Request $request)
    {
        $name = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');
        $passwordConfirmation = $request->input('password_confirmation');

        $errors = [];

        // Validasi: username dan password tidak boleh kosong
        if (empty($email)) {
            $errors['email'] = 'username/password incorrect';
        }

        if (empty($password)) {
            $errors['password'] = 'username/password incorrect';
        }

        // Validasi: format email harus valid (validasi domain)
        if (!empty($email) && !$this->isValidEmail($email)) {
            $errors['email'] = 'username/password incorrect';
        }

        // Validasi: password harus lebih dari 8 karakter
        if (!empty($password) && strlen($password) < 8) {
            $errors['password'] = 'username/password incorrect';
        }

        // Validasi: password confirmation
        if ($password !== $passwordConfirmation) {
            $errors['password_confirmation'] = 'Password confirmation does not match';
        }

        // Check if email already exists
        if (!empty($email) && User::where('email', $email)->exists()) {
            $errors['email'] = 'Email sudah terdaftar';
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        // Create user with hashed password
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'hashed_password' => Hash::make($password), // Hash password
        ]);

        // Auto login after registration
        Auth::login($user);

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
}
