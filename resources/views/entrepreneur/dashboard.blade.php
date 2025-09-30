@extends('layouts.dashboard')

@section('page-title', 'Entrepreneur Dashboard')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Welcome back, {{ auth()->user()->name }}!
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Your entrepreneur dashboard - track your progress and access resources
        </p>
    </div>

    <!-- Success/Info Messages -->
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div style="background: #cce5ff; color: #004085; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #99d6ff;">
            {{ session('info') }}
        </div>
    @endif

    <!-- Dashboard Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; margin-bottom: 40px;">
        
        <!-- Main Content -->
        <div>
            <!-- Application Status -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; margin-bottom: 30px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Application Status
                </h2>

                @if($application)
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ $application->company_name }}
                            </h3>
                            <p style="color: var(--light-gray); font-size: 14px;">
                                Submitted {{ $application->submitted_at ? $application->submitted_at->format('M j, Y') : 'Draft' }}
                            </p>
                        </div>
                        
                        @if($application->status === 'draft')
                            <span style="background: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                Draft
                            </span>
                        @elseif($application->status === 'submitted')
                            <span style="background: #cce5ff; color: #004085; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                Under Review
                            </span>
                        @elseif($application->status === 'accepted')
                            <span style="background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                Accepted
                            </span>
                        @elseif($application->status === 'rejected')
                            <span style="background: #f8d7da; color: #721c24; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                Not Selected
                            </span>
                        @endif
                    </div>

                    <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                        {{ Str::limit($application->idea_description, 150) }}
                    </p>

                    @if($application->status === 'draft')
                        <a href="{{ route('entrepreneur.application') }}" class="btn btn-primary">
                            Complete Application
                        </a>
                    @elseif($application->status === 'accepted' && !$company)
                        <div style="background: var(--bg-light); padding: 20px; border-radius: 6px;">
                            <h4 style="color: var(--dark-gray); font-weight: 600; margin-bottom: 10px;">🎉 Congratulations!</h4>
                            <p style="color: var(--light-gray); font-size: 14px;">
                                Your application has been accepted! We'll be in touch soon to start your journey with Kollint Ventures.
                            </p>
                        </div>
                    @endif

                    @if($application->admin_notes)
                        <div style="background: var(--bg-light); padding: 15px; border-radius: 6px; margin-top: 15px;">
                            <h4 style="color: var(--dark-gray); font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                                Feedback from our team:
                            </h4>
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                                {{ $application->admin_notes }}
                            </p>
                        </div>
                    @endif
                @else
                    <div style="text-align: center; padding: 40px 20px;">
                        <div style="width: 80px; height: 80px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px;">
                            📝
                        </div>
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                            Ready to Share Your Vision?
                        </h3>
                        <p style="color: var(--light-gray); margin-bottom: 25px; line-height: 1.6;">
                            Start your journey with Kollint Ventures by telling us about your idea. 
                            Our application process is designed to be accessible and focused on your potential.
                        </p>
                        <a href="{{ route('entrepreneur.application') }}" class="btn btn-primary" style="padding: 12px 24px;">
                            Start Application
                        </a>
                    </div>
                @endif
            </div>

            <!-- Company Profile (if accepted) -->
            @if($company)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; margin-bottom: 30px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Your Company
                </h2>

                <div style="display: flex; align-items: center; margin-bottom: 20px;">
                    @if($company->logo)
                        <img src="{{ $company->logo }}" alt="{{ $company->name }}" style="width: 60px; height: 60px; border-radius: 8px; margin-right: 15px;">
                    @else
                        <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 20px; margin-right: 15px;">
                            {{ substr($company->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            {{ $company->name }}
                        </h3>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ $company->industry }} • {{ $company->location }}</div>
                    </div>
                </div>

                <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                    {{ $company->description }}
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 20px; margin-bottom: 20px;">
                    <div style="text-align: center; padding: 15px; background: var(--bg-light); border-radius: 6px;">
                        <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                            {{ $company->status }}
                        </div>
                        <div style="font-size: 12px; color: var(--light-gray);">Status</div>
                    </div>
                    <div style="text-align: center; padding: 15px; background: var(--bg-light); border-radius: 6px;">
                        <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                            {{ $company->founded_date ? $company->founded_date->format('Y') : 'N/A' }}
                        </div>
                        <div style="font-size: 12px; color: var(--light-gray);">Founded</div>
                    </div>
                </div>

                @if($company->website_url)
                    <a href="{{ $company->website_url }}" target="_blank" class="btn btn-outline">
                        Visit Website
                    </a>
                @endif
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div>
            <!-- Quick Actions -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Quick Actions
                </h3>
                
                <div style="space-y: 15px;">
                    @if(!$application || $application->status === 'draft')
                        <a href="{{ route('entrepreneur.application') }}" style="display: block; padding: 12px; background: var(--primary-orange); color: white; text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 15px;">
                            Complete Application
                        </a>
                    @endif
                    
                    <a href="{{ route('entrepreneur.profile') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 15px;">
                        Update Profile
                    </a>
                    
                    <a href="{{ route('aidia-talks.index') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 15px;">
                        Browse Aidia Talks
                    </a>
                    
                    <a href="{{ route('resources.index') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500;">
                        Access Resources
                    </a>
                </div>
            </div>

            <!-- Upcoming Talks -->
            @if($upcomingTalks->count() > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Upcoming Talks
                </h3>
                
                @foreach($upcomingTalks as $talk)
                <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border-gray);">
                    <div style="color: var(--primary-orange); font-size: 12px; font-weight: 600; margin-bottom: 5px;">
                        {{ $talk->scheduled_at->format('M j • g:i A') }}
                    </div>
                    <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                        {{ Str::limit($talk->title, 50) }}
                    </h4>
                    <p style="color: var(--light-gray); font-size: 12px; line-height: 1.4; margin-bottom: 10px;">
                        {{ Str::limit($talk->description, 80) }}
                    </p>
                    <a href="{{ route('aidia-talks.show', $talk->slug) }}" style="color: var(--primary-orange); text-decoration: none; font-size: 12px; font-weight: 500;">
                        Learn more →
                    </a>
                </div>
                @endforeach
                
                <a href="{{ route('aidia-talks.index') }}" style="color: var(--primary-orange); text-decoration: none; font-size: 14px; font-weight: 500;">
                    View all talks →
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Progress Section -->
    @if($application && $application->status === 'accepted')
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 30px;">
            Your Journey with Kollint
        </h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px;">
            <div style="text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: white; font-size: 20px;">
                    ✓
                </div>
                <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                    Application Accepted
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    Welcome to the Kollint family!
                </p>
            </div>

            <div style="text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--border-gray); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: white; font-size: 20px;">
                    2
                </div>
                <h3 style="font-size: 16px; font-weight: 600; color: var(--light-gray); margin-bottom: 8px;">
                    Onboarding
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    Complete setup and orientation
                </p>
            </div>

            <div style="text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--border-gray); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: white; font-size: 20px;">
                    3
                </div>
                <h3 style="font-size: 16px; font-weight: 600; color: var(--light-gray); margin-bottom: 8px;">
                    Program Start
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    Begin your 6-month journey
                </p>
            </div>

            <div style="text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--border-gray); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: white; font-size: 20px;">
                    4
                </div>
                <h3 style="font-size: 16px; font-weight: 600; color: var(--light-gray); margin-bottom: 8px;">
                    Demo Day
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    Showcase your progress
                </p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
