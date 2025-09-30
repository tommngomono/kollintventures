@extends('layouts.dashboard')

@section('page-title', 'Super Admin Dashboard')

@section('content')
<div style="max-width: 1400px;">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Super Admin Dashboard
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Complete control and oversight of the Kollint Ventures platform
        </p>
    </div>

    <!-- Stats Overview -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                {{ $stats['total_projects'] }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Projects</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                {{ $stats['exhibition_projects'] }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Exhibition Projects</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                ${{ number_format($stats['total_investments'] / 1000) }}K
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Investments</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                {{ $stats['active_investors'] }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Active Investors</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                {{ $stats['pending_applications'] }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Pending Applications</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                {{ $stats['team_applications'] }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Team Applications</div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        
        <!-- Left Column -->
        <div>
            <!-- Recent Projects -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; margin-bottom: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">
                        Recent Projects
                    </h2>
                    <a href="{{ route('super-admin.projects') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                        View all →
                    </a>
                </div>

                @if($recentProjects->count() > 0)
                    @foreach($recentProjects as $project)
                    <div style="display: flex; align-items: center; padding: 15px 0; border-bottom: 1px solid var(--border-gray);">
                        <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 6px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; margin-right: 15px;">
                            {{ substr($project->name, 0, 1) }}
                        </div>
                        <div style="flex: 1;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 3px;">
                                {{ $project->name }}
                            </h4>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="background: var(--bg-light); color: var(--primary-orange); padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    {{ ucfirst($project->stage) }}
                                </span>
                                <span style="color: var(--light-gray); font-size: 12px;">{{ $project->founder->name }}</span>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 12px; color: var(--light-gray);">
                                {{ $project->created_at->format('M d') }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p style="color: var(--light-gray); text-align: center; padding: 20px;">No recent projects</p>
                @endif
            </div>

            <!-- Recent Investments -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">
                        Recent Investments
                    </h2>
                    <a href="{{ route('super-admin.investments') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                        View all →
                    </a>
                </div>

                @if($recentInvestments->count() > 0)
                    @foreach($recentInvestments as $investment)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid var(--border-gray);">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 35px; height: 35px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px; margin-right: 12px;">
                                {{ substr($investment->investor->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px;">
                                    {{ $investment->investor->name }}
                                </div>
                                <div style="color: var(--light-gray); font-size: 12px;">
                                    → {{ $investment->company->name }}
                                </div>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 600; color: var(--dark-gray); font-size: 14px;">
                                ${{ number_format($investment->amount) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 11px;">
                                {{ $investment->created_at->format('M d') }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p style="color: var(--light-gray); text-align: center; padding: 20px;">No recent investments</p>
                @endif
            </div>
        </div>

        <!-- Right Column -->
        <div>
            <!-- Quick Actions -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Quick Actions
                </h3>
                
                <div style="space-y: 15px;">
                    <a href="{{ route('super-admin.projects') }}" style="display: block; padding: 12px; background: var(--primary-orange); color: white; text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 10px;">
                        Manage Projects
                    </a>
                    
                    <a href="{{ route('super-admin.communications') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 10px;">
                        Send Communication
                    </a>
                    
                    <a href="{{ route('super-admin.users') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 10px;">
                        Manage Users
                    </a>
                    
                    <a href="{{ route('admin.companies') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500;">
                        View Companies
                    </a>
                </div>
            </div>

            <!-- Pending Applications -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Pending Applications
                </h3>
                
                @if($pendingApplications->count() > 0)
                    @foreach($pendingApplications as $application)
                    <div style="padding: 12px 0; border-bottom: 1px solid var(--border-gray);">
                        <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 3px;">
                            {{ $application->company_name }}
                        </div>
                        <div style="color: var(--light-gray); font-size: 12px;">
                            by {{ $application->user->name }}
                        </div>
                        <div style="color: var(--light-gray); font-size: 11px;">
                            {{ $application->created_at->diffForHumans() }}
                        </div>
                    </div>
                    @endforeach
                    
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="{{ route('admin.applications') }}" style="color: var(--primary-orange); text-decoration: none; font-size: 13px; font-weight: 500;">
                            Review all applications →
                        </a>
                    </div>
                @else
                    <p style="color: var(--light-gray); text-align: center; padding: 20px; font-size: 14px;">
                        No pending applications
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
