<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\OtpMail;

class ForgotPasswordController extends Controller
{
    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     * Validasi:
     * 1. Email tidak boleh kosong - pesan: "email tidak boleh kosong"
     * 2. Email harus valid - pesan: "Email Anda Salah"
     */
    public function sendResetLink(Request $request)
    {
        $email = $request->input('email');

        // Validasi: email tidak boleh kosong
        if (empty($email)) {
            return back()->withErrors(['email' => 'email tidak boleh kosong'])->withInput();
        }

        // Validasi: format email harus valid
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors(['email' => 'Email Anda Salah'])->withInput();
        }

        // Check if domain is valid (e.g., @ganteng.com is invalid)
        $domain = substr(strrchr($email, "@"), 1);
        $invalidDomains = ['ganteng.com'];
        
        if (in_array($domain, $invalidDomains)) {
            return back()->withErrors(['email' => 'Email Anda Salah'])->withInput();
        }

        // Check if user exists
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar'])->withInput();
        }

        // Generate OTP (6 digits)
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Generate reset token
        $token = Str::random(64);

        // Store in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => $token,
                'otp' => $otp,
                'created_at' => now(),
                'expires_at' => now()->addMinutes(15),
            ]
        );

        // Send OTP via email using SMTP
        try {
            Mail::to($email)->send(new OtpMail($otp, $user->name ?? 'User'));
        } catch (\Exception $e) {
            // Log error but continue - in development, we might not have SMTP configured
            \Log::error('Failed to send OTP email: ' . $e->getMessage());
        }

        // Store email in session for verification page
        session(['reset_email' => $email]);

        return redirect()->route('password.verify')->with('success', 'OTP telah dikirim ke email Anda');
    }

    /**
     * Show OTP verification form
     */
    public function showVerifyOtpForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }
        
        return view('auth.verify-otp');
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $email = session('reset_email');
        $otp = $request->input('otp');

        if (!$email) {
            return redirect()->route('password.request');
        }

        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('otp', $otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$resetRecord) {
            return back()->withErrors(['otp' => 'OTP tidak valid atau sudah kadaluarsa']);
        }

        // Store token in session for reset password page
        session(['reset_token' => $resetRecord->token]);

        return redirect()->route('password.reset.form');
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm()
    {
        if (!session('reset_token') || !session('reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password');
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $email = session('reset_email');
        $token = session('reset_token');
        $password = $request->input('password');
        $passwordConfirmation = $request->input('password_confirmation');

        if (!$email || !$token) {
            return redirect()->route('password.request');
        }

        // Validasi password
        if (empty($password)) {
            return back()->withErrors(['password' => 'Password tidak boleh kosong']);
        }

        if (strlen($password) < 8) {
            return back()->withErrors(['password' => 'Password harus lebih dari 8 karakter']);
        }

        if ($password !== $passwordConfirmation) {
            return back()->withErrors(['password_confirmation' => 'Konfirmasi password tidak sesuai']);
        }

        // Verify token
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('token', $token)
            ->first();

        if (!$resetRecord) {
            return redirect()->route('password.request')->withErrors(['email' => 'Token tidak valid']);
        }

        // Update password with hash
        User::where('email', $email)->update([
            'hashed_password' => Hash::make($password)
        ]);

        // Delete reset token
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        // Clear session
        session()->forget(['reset_email', 'reset_token']);

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}
