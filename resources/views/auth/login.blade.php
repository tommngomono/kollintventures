@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div style="max-width: 400px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
                Welcome Back
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Sign in to your Kollint Ventures account
            </p>
        </div>

        <form method="POST" action="{{ route('login') }}" style="background: white; padding: 40px; border: 1px solid var(--border-gray); border-radius: 8px;">
            @csrf

            <!-- Email -->
            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Email Address
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                    style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    placeholder="your@email.com"
                >
                @error('email')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div style="margin-bottom: 20px;">
                <label for="password" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Password
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    placeholder="Enter your password"
                >
                @error('password')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div style="margin-bottom: 30px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="remember" style="margin-right: 8px;">
                    <span style="font-size: 14px; color: var(--light-gray);">Remember me</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="btn btn-primary" 
                style="width: 100%; padding: 12px; font-size: 16px; font-weight: 600;"
            >
                Sign In
            </button>

            <!-- Links -->
            <div style="text-align: center; margin-top: 20px;">
                <p style="color: var(--light-gray); font-size: 14px;">
                    Don't have an account? 
                    <a href="{{ route('register') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                        Share your vision
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
