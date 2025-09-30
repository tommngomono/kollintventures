@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div style="max-width: 500px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 40px;">
            <div style="width: 80px; height: 80px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 32px;">
                ✉️
            </div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 15px;">
                Check Your Email
            </h1>
            <p style="color: var(--light-gray); font-size: 16px; line-height: 1.6;">
                We've sent a verification link to your email address. Please click the link to verify your account and complete your registration.
            </p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #f5c6cb;">
                {{ session('error') }}
            </div>
        @endif

        @if(session('warning'))
            <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #ffeaa7;">
                {{ session('warning') }}
            </div>
        @endif

        @if(session('info'))
            <div style="background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #bee5eb;">
                {{ session('info') }}
            </div>
        @endif

        <!-- Instructions -->
        <div style="background: white; padding: 30px; border: 1px solid var(--border-gray); border-radius: 8px; margin-bottom: 30px;">
            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                What to do next:
            </h3>
            <ol style="color: var(--light-gray); line-height: 1.8; padding-left: 20px;">
                <li>Check your email inbox (and spam folder)</li>
                <li>Look for an email from Kollint Ventures</li>
                <li>Click the "Verify Email Address" button in the email</li>
                <li>Return here to log in to your account</li>
            </ol>
        </div>

        <!-- Resend Email Form -->
        <div style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin-bottom: 30px;">
            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                Didn't receive the email?
            </h4>
            <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 20px;">
                If you don't see the verification email in your inbox within a few minutes, you can request a new one.
            </p>
            
            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <div style="display: flex; gap: 10px;">
                    <input 
                        type="email" 
                        name="email" 
                        placeholder="Enter your email address"
                        required
                        style="flex: 1; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    >
                    <button 
                        type="submit" 
                        class="btn btn-outline-primary"
                        style="padding: 12px 20px; font-size: 14px; white-space: nowrap;"
                    >
                        Resend Email
                    </button>
                </div>
                @error('email')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </form>
        </div>

        <!-- Additional Help -->
        <div style="text-align: center;">
            <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 15px;">
                Having trouble? Contact our support team at 
                <a href="mailto:support@kollintventures.com" style="color: var(--primary-orange); text-decoration: none;">
                    support@kollintventures.com
                </a>
            </p>
            <a href="{{ route('login') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                ← Back to Login
            </a>
        </div>
    </div>
</div>
@endsection
