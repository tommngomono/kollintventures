@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div style="max-width: 500px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
                Share Your Vision
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Join Kollint Ventures and start actuating your ideas
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" style="background: white; padding: 40px; border: 1px solid var(--border-gray); border-radius: 8px;">
            @csrf

            <!-- Name -->
            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Full Name *
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus
                    style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    placeholder="Your full name"
                >
                @error('name')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Email Address *
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required
                    style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    placeholder="your@email.com"
                >
                @error('email')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Role -->
            <div style="margin-bottom: 20px;">
                <label for="role" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    I am a... *
                </label>
                <select 
                    id="role" 
                    name="role" 
                    required
                    style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                >
                    <option value="">Select your role</option>
                    <option value="entrepreneur" {{ old('role') == 'entrepreneur' ? 'selected' : '' }}>
                        Entrepreneur / Startup Founder
                    </option>
                    <option value="investor" {{ old('role') == 'investor' ? 'selected' : '' }}>
                        Investor
                    </option>
                    <option value="skilled_personnel" {{ old('role') == 'skilled_personnel' ? 'selected' : '' }}>
                        Skilled Personnel / Professional
                    </option>
                </select>
                @error('role')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Phone -->
            <div style="margin-bottom: 20px;">
                <label for="phone" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Phone Number
                </label>
                <input 
                    type="tel" 
                    id="phone" 
                    name="phone" 
                    value="{{ old('phone') }}"
                    style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    placeholder="+254 700 000 000"
                >
                @error('phone')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Location -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label for="country" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Country *
                    </label>
                    <select 
                        id="country" 
                        name="country" 
                        required
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    >
                        <option value="Kenya" {{ old('country') == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                        <option value="Uganda" {{ old('country') == 'Uganda' ? 'selected' : '' }}>Uganda</option>
                        <option value="Tanzania" {{ old('country') == 'Tanzania' ? 'selected' : '' }}>Tanzania</option>
                        <option value="Rwanda" {{ old('country') == 'Rwanda' ? 'selected' : '' }}>Rwanda</option>
                        <option value="Ethiopia" {{ old('country') == 'Ethiopia' ? 'selected' : '' }}>Ethiopia</option>
                        <option value="Nigeria" {{ old('country') == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                        <option value="Ghana" {{ old('country') == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                        <option value="South Africa" {{ old('country') == 'South Africa' ? 'selected' : '' }}>South Africa</option>
                        <option value="Other" {{ old('country') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('country')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="city" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        City
                    </label>
                    <input 
                        type="text" 
                        id="city" 
                        name="city" 
                        value="{{ old('city') }}"
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                        placeholder="Your city"
                    >
                    @error('city')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Password -->
            <div style="margin-bottom: 20px;">
                <label for="password" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Password *
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    placeholder="Create a strong password"
                >
                @error('password')
                    <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div style="margin-bottom: 30px;">
                <label for="password_confirmation" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Confirm Password *
                </label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required
                    style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    placeholder="Confirm your password"
                >
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="btn btn-primary" 
                style="width: 100%; padding: 12px; font-size: 16px; font-weight: 600;"
            >
                Join Kollint Ventures
            </button>

            <!-- Links -->
            <div style="text-align: center; margin-top: 20px;">
                <p style="color: var(--light-gray); font-size: 14px;">
                    Already have an account? 
                    <a href="{{ route('login') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                        Sign in
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
