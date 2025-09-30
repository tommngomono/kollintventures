@extends('layouts.dashboard')

@section('page-title', 'Super Admin Settings')

@section('content')
<div style="max-width: 800px;">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Super Admin Settings
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Manage your super admin account settings and security
        </p>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Account Information -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; margin-bottom: 30px;">
        <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
            Account Information
        </h2>
        
        <div style="display: grid; gap: 20px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--dark-gray);">Name</label>
                <input type="text" value="{{ auth()->user()->name }}" readonly style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; background: #f8f9fa; color: var(--light-gray);">
            </div>
            
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--dark-gray);">Email Address</label>
                <input type="email" value="{{ auth()->user()->email }}" readonly style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; background: #f8f9fa; color: var(--light-gray);">
                <small style="color: var(--light-gray); font-size: 12px;">This is the only authorized super admin email</small>
            </div>
            
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--dark-gray);">Role</label>
                <input type="text" value="Super Administrator" readonly style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; background: #f8f9fa; color: var(--light-gray);">
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
        <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
            Change Password
        </h2>
        
        <form method="POST" action="{{ route('super-admin.update-password') }}">
            @csrf
            @method('PUT')
            
            <div style="display: grid; gap: 20px;">
                <div>
                    <label for="current_password" style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--dark-gray);">
                        Current Password
                    </label>
                    <input type="password" 
                           id="current_password" 
                           name="current_password" 
                           required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px;">
                </div>
                
                <div>
                    <label for="new_password" style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--dark-gray);">
                        New Password
                    </label>
                    <input type="password" 
                           id="new_password" 
                           name="new_password" 
                           required 
                           minlength="8"
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px;">
                    <small style="color: var(--light-gray); font-size: 12px;">Minimum 8 characters</small>
                </div>
                
                <div>
                    <label for="new_password_confirmation" style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--dark-gray);">
                        Confirm New Password
                    </label>
                    <input type="password" 
                           id="new_password_confirmation" 
                           name="new_password_confirmation" 
                           required 
                           minlength="8"
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px;">
                </div>
                
                <div style="padding-top: 20px; border-top: 1px solid var(--border-gray);">
                    <button type="submit" 
                            style="background: var(--primary-orange); color: white; border: none; padding: 12px 30px; border-radius: 4px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                            onmouseover="this.style.background='#d16a4a'" 
                            onmouseout="this.style.background='var(--primary-orange)'">
                        Update Password
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Security Information -->
    <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 20px; margin-top: 30px;">
        <h3 style="font-size: 16px; font-weight: 600; color: #856404; margin-bottom: 10px;">
            🔒 Security Notice
        </h3>
        <ul style="color: #856404; font-size: 14px; margin: 0; padding-left: 20px;">
            <li>Only the email admin@kollintventures.com can access super admin functions</li>
            <li>Use a strong password with at least 8 characters</li>
            <li>Never share your super admin credentials with anyone</li>
            <li>Log out from shared or public computers</li>
        </ul>
    </div>
</div>
@endsection
