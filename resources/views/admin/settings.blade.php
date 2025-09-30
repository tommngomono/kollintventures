@extends('layouts.dashboard')

@section('content')
<!-- Super Admin Settings -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                Super Admin Settings
            </h1>

            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Change Password Section -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 40px; margin-bottom: 30px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; display: flex; align-items: center;">
                    <span style="background: #e74c3c; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; font-size: 18px;">🔒</span>
                    Change Admin Password
                </h2>
                
                <p style="color: var(--light-gray); margin-bottom: 30px; line-height: 1.6;">
                    Change your super admin password. Make sure to use a strong password with at least 8 characters, 
                    including uppercase, lowercase, numbers, and special characters.
                </p>

                <form method="POST" action="{{ route('admin.settings.password') }}">
                    @csrf
                    
                    <!-- Current Password -->
                    <div style="margin-bottom: 25px;">
                        <label for="current_password" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Current Password *
                        </label>
                        <input 
                            type="password" 
                            id="current_password" 
                            name="current_password" 
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                            placeholder="Enter your current password"
                        >
                    </div>

                    <!-- New Password -->
                    <div style="margin-bottom: 25px;">
                        <label for="password" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            New Password *
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            minlength="8"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                            placeholder="Enter new password (min. 8 characters)"
                        >
                        <div style="font-size: 12px; color: var(--light-gray); margin-top: 5px;">
                            Password should contain uppercase, lowercase, numbers, and special characters
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div style="margin-bottom: 30px;">
                        <label for="password_confirmation" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Confirm New Password *
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required
                            minlength="8"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                            placeholder="Confirm your new password"
                        >
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn" style="background: #e74c3c; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.3s;" onmouseover="this.style.background='#c0392b'" onmouseout="this.style.background='#e74c3c'">
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- System Information -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 40px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; display: flex; align-items: center;">
                    <span style="background: var(--primary-orange); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; font-size: 18px;">ℹ️</span>
                    System Information
                </h2>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div>
                        <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                            Admin Details
                        </h4>
                        <div style="space-y: 10px;">
                            <div style="margin-bottom: 10px;">
                                <span style="color: var(--light-gray); font-size: 14px;">Name:</span>
                                <span style="color: var(--dark-gray); font-weight: 500; margin-left: 10px;">{{ auth()->user()->name }}</span>
                            </div>
                            <div style="margin-bottom: 10px;">
                                <span style="color: var(--light-gray); font-size: 14px;">Email:</span>
                                <span style="color: var(--dark-gray); font-weight: 500; margin-left: 10px;">{{ auth()->user()->email }}</span>
                            </div>
                            <div style="margin-bottom: 10px;">
                                <span style="color: var(--light-gray); font-size: 14px;">Role:</span>
                                <span style="background: #e74c3c; color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; margin-left: 10px;">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </div>
                            <div>
                                <span style="color: var(--light-gray); font-size: 14px;">Last Login:</span>
                                <span style="color: var(--dark-gray); font-weight: 500; margin-left: 10px;">{{ auth()->user()->updated_at->format('M j, Y g:i A') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                            Platform Stats
                        </h4>
                        <div style="space-y: 10px;">
                            <div style="margin-bottom: 10px;">
                                <span style="color: var(--light-gray); font-size: 14px;">Total Users:</span>
                                <span style="color: var(--dark-gray); font-weight: 500; margin-left: 10px;">{{ \App\Models\User::count() }}</span>
                            </div>
                            <div style="margin-bottom: 10px;">
                                <span style="color: var(--light-gray); font-size: 14px;">Applications:</span>
                                <span style="color: var(--dark-gray); font-weight: 500; margin-left: 10px;">{{ \App\Models\Application::count() }}</span>
                            </div>
                            <div style="margin-bottom: 10px;">
                                <span style="color: var(--light-gray); font-size: 14px;">Companies:</span>
                                <span style="color: var(--dark-gray); font-weight: 500; margin-left: 10px;">{{ \App\Models\Company::count() }}</span>
                            </div>
                            <div>
                                <span style="color: var(--light-gray); font-size: 14px;">Laravel Version:</span>
                                <span style="color: var(--dark-gray); font-weight: 500; margin-left: 10px;">{{ app()->version() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Security Notice -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 12px; padding: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: #856404; margin-bottom: 15px; display: flex; align-items: center;">
                    <span style="margin-right: 10px; font-size: 20px;">⚠️</span>
                    Security Notice
                </h3>
                <ul style="color: #856404; line-height: 1.8; padding-left: 20px; margin: 0;">
                    <li>Always use strong, unique passwords for admin accounts</li>
                    <li>Never share your admin credentials with anyone</li>
                    <li>Regularly review user activities and system logs</li>
                    <li>Keep the system updated with latest security patches</li>
                    <li>Use two-factor authentication when possible</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<script>
// Password strength indicator
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strength = calculatePasswordStrength(password);
    // You can add visual password strength indicator here
});

function calculatePasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    return strength;
}

// Confirm password match
document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password !== confirmPassword) {
        this.style.borderColor = '#e74c3c';
    } else {
        this.style.borderColor = '#27ae60';
    }
});
</script>
@endsection
