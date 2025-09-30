@extends('layouts.dashboard')

@section('page-title', 'Profile')

@section('content')
<div style="max-width: 800px;">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Profile Settings
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Manage your investor account information and investment preferences
        </p>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Profile Form -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px;">
        <form method="POST" action="{{ route('investor.profile.update') }}">
            @csrf
            @method('PUT')

            <!-- Personal Information -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border-gray);">
                    Personal Information
                </h2>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                            Full Name *
                        </label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                        @error('name')
                            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                            Email Address *
                        </label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                        @error('email')
                            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                            Phone Number
                        </label>
                        <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                        @error('phone')
                            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                            Location
                        </label>
                        <input type="text" name="location" value="{{ old('location', auth()->user()->location) }}"
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                        @error('location')
                            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Investment Profile -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border-gray);">
                    Investment Profile
                </h2>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                            Investment Focus
                        </label>
                        <select name="investment_focus" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                            <option value="">Select focus area</option>
                            <option value="early_stage" {{ old('investment_focus', auth()->user()->investment_focus) == 'early_stage' ? 'selected' : '' }}>Early Stage</option>
                            <option value="growth_stage" {{ old('investment_focus', auth()->user()->investment_focus) == 'growth_stage' ? 'selected' : '' }}>Growth Stage</option>
                            <option value="seed" {{ old('investment_focus', auth()->user()->investment_focus) == 'seed' ? 'selected' : '' }}>Seed</option>
                            <option value="series_a" {{ old('investment_focus', auth()->user()->investment_focus) == 'series_a' ? 'selected' : '' }}>Series A</option>
                        </select>
                        @error('investment_focus')
                            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                            Preferred Industries
                        </label>
                        <input type="text" name="preferred_industries" value="{{ old('preferred_industries', auth()->user()->preferred_industries) }}" 
                               placeholder="e.g., Fintech, Healthtech, Agtech"
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                        @error('preferred_industries')
                            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div>
                    <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                        Investment Bio
                    </label>
                    <textarea name="bio" rows="4" placeholder="Tell us about your investment philosophy, experience, and what you look for in startups..."
                              style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;">{{ old('bio', auth()->user()->bio) }}</textarea>
                    @error('bio')
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Change Password -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border-gray);">
                    Change Password
                </h2>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                            New Password
                        </label>
                        <input type="password" name="password"
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                        @error('password')
                            <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label style="display: block; font-weight: 500; color: var(--dark-gray); margin-bottom: 8px; font-size: 14px;">
                            Confirm Password
                        </label>
                        <input type="password" name="password_confirmation"
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                    </div>
                </div>

                <p style="color: var(--light-gray); font-size: 12px; margin-top: 10px;">
                    Leave blank to keep current password
                </p>
            </div>

            <!-- Submit Button -->
            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
