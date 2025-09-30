<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use App\Mail\VerifyEmail;

class AuthController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:entrepreneur,investor,skilled_personnel'],
            'phone' => ['nullable', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        // Generate verification token
        $verificationToken = Str::random(64);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'country' => $request->country,
            'city' => $request->city,
            'email_verification_token' => $verificationToken,
            'is_verified' => false,
        ]);

        // Send verification email
        $verificationUrl = route('verify.email', ['token' => $verificationToken]);
        
        try {
            Mail::to($user->email)->send(new VerifyEmail($user, $verificationUrl));
            
            return redirect()->route('verification.notice')->with('success', 
                'Registration successful! Please check your email to verify your account.');
        } catch (\Exception $e) {
            // If email fails, still create the user but show a message
            return redirect()->route('verification.notice')->with('warning', 
                'Account created but we couldn\'t send the verification email. Please contact support.');
        }
    }

    /**
     * Show the login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Check if email is verified
            if (!$user->is_verified) {
                Auth::logout();
                return redirect()->route('verification.notice')->with('error', 
                    'Please verify your email address before logging in. Check your inbox for the verification link.');
            }
            
            // Update last login
            $user->update(['last_login_at' => now()]);

            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Show verification notice page
     */
    public function showVerificationNotice()
    {
        return view('auth.verify-notice');
    }

    /**
     * Handle email verification
     */
    public function verifyEmail(Request $request, $token)
    {
        $user = User::where('email_verification_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid verification link.');
        }

        if ($user->is_verified) {
            return redirect()->route('login')->with('info', 'Email already verified. You can now log in.');
        }

        // Verify the user
        $user->update([
            'is_verified' => true,
            'email_verified_at' => now(),
            'email_verification_token' => null,
        ]);

        return redirect()->route('login')->with('success', 
            'Email verified successfully! You can now log in to your account.');
    }

    /**
     * Resend verification email
     */
    public function resendVerification(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->is_verified) {
            return back()->with('info', 'Email is already verified.');
        }

        // Generate new token
        $verificationToken = Str::random(64);
        $user->update(['email_verification_token' => $verificationToken]);

        // Send verification email
        $verificationUrl = route('verify.email', ['token' => $verificationToken]);
        
        try {
            Mail::to($user->email)->send(new VerifyEmail($user, $verificationUrl));
            return back()->with('success', 'Verification email sent! Please check your inbox.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send verification email. Please try again later.');
        }
    }

    /**
     * Redirect user based on their role
     */
    private function redirectBasedOnRole(User $user)
    {
        switch ($user->role) {
            case 'entrepreneur':
                return redirect()->route('entrepreneur.dashboard');
            case 'investor':
                return redirect()->route('investor.dashboard');
            case 'skilled_personnel':
                return redirect()->route('skilled-personnel.dashboard');
            case 'admin':
                return redirect()->route('admin.dashboard');
            default:
                return redirect()->route('home');
        }
    }
}
