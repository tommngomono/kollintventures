@extends('layouts.dashboard')

@section('content')
<!-- Profile -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
        </div>
    </div>
</section>

<!-- Profile Form -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('skilled-personnel.profile.update') }}" style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 40px;">
                @csrf
                @method('PUT')

                <!-- Personal Information Section -->
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid var(--bg-light);">
                        Personal Information
                    </h3>

                    <!-- Name -->
                    <div style="margin-bottom: 25px;">
                        <label for="name" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Full Name *
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name', $user->name) }}" 
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                        >
                        @error('name')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div style="margin-bottom: 25px;">
                        <label for="email" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Email Address *
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email', $user->email) }}" 
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                        >
                        @error('email')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div style="margin-bottom: 25px;">
                        <label for="phone" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Phone Number
                        </label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            value="{{ old('phone', $user->phone) }}"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                            placeholder="+254 700 000 000"
                        >
                        @error('phone')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                        <div>
                            <label for="country" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                                Country *
                            </label>
                            <select 
                                id="country" 
                                name="country" 
                                required
                                style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                            >
                                <option value="Kenya" {{ old('country', $user->country) == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                                <option value="Uganda" {{ old('country', $user->country) == 'Uganda' ? 'selected' : '' }}>Uganda</option>
                                <option value="Tanzania" {{ old('country', $user->country) == 'Tanzania' ? 'selected' : '' }}>Tanzania</option>
                                <option value="Rwanda" {{ old('country', $user->country) == 'Rwanda' ? 'selected' : '' }}>Rwanda</option>
                                <option value="Ethiopia" {{ old('country', $user->country) == 'Ethiopia' ? 'selected' : '' }}>Ethiopia</option>
                                <option value="Nigeria" {{ old('country', $user->country) == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                                <option value="Ghana" {{ old('country', $user->country) == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                                <option value="South Africa" {{ old('country', $user->country) == 'South Africa' ? 'selected' : '' }}>South Africa</option>
                                <option value="Other" {{ old('country', $user->country) == 'Other' ? 'selected' : '' }}>Other</option>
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
                                value="{{ old('city', $user->city) }}"
                                style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                                placeholder="Your city"
                            >
                            @error('city')
                                <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Bio -->
                    <div style="margin-bottom: 25px;">
                        <label for="bio" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Professional Bio
                        </label>
                        <textarea 
                            id="bio" 
                            name="bio" 
                            rows="4"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                            placeholder="Tell us about your professional background and experience..."
                        >{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Social Links Section -->
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid var(--bg-light);">
                        Social Links
                    </h3>

                    <!-- LinkedIn -->
                    <div style="margin-bottom: 20px;">
                        <label for="linkedin_url" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            LinkedIn Profile
                        </label>
                        <input 
                            type="url" 
                            id="linkedin_url" 
                            name="linkedin_url" 
                            value="{{ old('linkedin_url', $user->linkedin_url) }}"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                            placeholder="https://linkedin.com/in/yourprofile"
                        >
                        @error('linkedin_url')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Twitter -->
                    <div style="margin-bottom: 20px;">
                        <label for="twitter_url" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Twitter Profile
                        </label>
                        <input 
                            type="url" 
                            id="twitter_url" 
                            name="twitter_url" 
                            value="{{ old('twitter_url', $user->twitter_url) }}"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                            placeholder="https://twitter.com/yourusername"
                        >
                        @error('twitter_url')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Website -->
                    <div style="margin-bottom: 20px;">
                        <label for="website_url" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Personal Website
                        </label>
                        <input 
                            type="url" 
                            id="website_url" 
                            name="website_url" 
                            value="{{ old('website_url', $user->website_url) }}"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                            placeholder="https://yourwebsite.com"
                        >
                        @error('website_url')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Password Section -->
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid var(--bg-light);">
                        Change Password
                    </h3>
                    <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 20px;">
                        Leave blank if you don't want to change your password
                    </p>

                    <!-- Current Password -->
                    <div style="margin-bottom: 20px;">
                        <label for="current_password" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Current Password
                        </label>
                        <input 
                            type="password" 
                            id="current_password" 
                            name="current_password"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                        >
                        @error('current_password')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div style="margin-bottom: 20px;">
                        <label for="password" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            New Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                        >
                        @error('password')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div style="margin-bottom: 20px;">
                        <label for="password_confirmation" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Confirm New Password
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                        >
                    </div>
                </div>

                <!-- Submit Button -->
                <div style="text-align: center;">
                    <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 16px; font-weight: 600;">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
