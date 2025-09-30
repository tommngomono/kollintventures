@extends('layouts.dashboard')

@section('content')
<!-- Applications -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
        </div>
    </div>
</section>

<!-- Applications List -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if($applications->count() > 0)
                <div style="display: grid; gap: 25px; margin-bottom: 40px;">
                    @foreach($applications as $application)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                        <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; flex: 1;">
                                @if($application->company->logo)
                                    <img src="{{ $application->company->logo }}" alt="{{ $application->company->name }}" style="width: 60px; height: 60px; border-radius: 12px; margin-right: 20px; object-fit: cover;">
                                @else
                                    <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 24px; margin-right: 20px;">
                                        {{ substr($application->company->name, 0, 1) }}
                                    </div>
                                @endif
                                <div style="flex: 1;">
                                    <h3 style="font-size: 20px; font-weight: 700; color: var(--dark-gray); margin-bottom: 8px;">
                                        {{ $application->company->name }}
                                    </h3>
                                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                                        <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                            {{ $application->company->industry }}
                                        </span>
                                        <span style="color: var(--light-gray); font-size: 14px;">
                                            Applied {{ $application->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div style="margin-left: 20px;">
                                <span style="padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; 
                                    @if($application->status === 'pending') background: #fff3cd; color: #856404;
                                    @elseif($application->status === 'accepted') background: #d4edda; color: #155724;
                                    @elseif($application->status === 'rejected') background: #f8d7da; color: #721c24;
                                    @else background: #e2e3e5; color: #6c757d; @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                        </div>

                        <!-- Application Message -->
                        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                            <div style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                                Your Application Message:
                            </div>
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin: 0;">
                                {{ $application->message }}
                            </p>
                        </div>

                        <!-- Skills Applied With -->
                        @if($application->skills_offered && is_array($application->skills_offered))
                            <div style="margin-bottom: 20px;">
                                <div style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 12px;">
                                    Skills You Offered:
                                </div>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    @php
                                        $skillNames = \App\Models\Skill::whereIn('id', $application->skills_offered)->pluck('name');
                                    @endphp
                                    @foreach($skillNames as $skillName)
                                        <span style="background: var(--primary-orange); color: white; padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                            {{ $skillName }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Status-specific Actions -->
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                            <div style="display: flex; align-items: center;">
                                <div style="width: 35px; height: 35px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                                    <span style="font-size: 14px; font-weight: 600; color: var(--primary-orange);">
                                        {{ substr($application->company->founder->name ?? 'F', 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <div style="font-size: 13px; font-weight: 500; color: var(--dark-gray);">
                                        {{ $application->company->founder->name ?? 'Founder' }}
                                    </div>
                                    <div style="font-size: 11px; color: var(--light-gray);">Project Founder</div>
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 10px;">
                                @if($application->status === 'accepted')
                                    <span style="background: #d4edda; color: #155724; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        🎉 Congratulations! You're part of the team
                                    </span>
                                @elseif($application->status === 'pending')
                                    <span style="color: var(--light-gray); font-size: 14px;">
                                        ⏳ Waiting for response...
                                    </span>
                                @elseif($application->status === 'rejected')
                                    <a href="{{ route('skilled-personnel.opportunities') }}" class="btn btn-outline-primary" style="padding: 8px 16px; font-size: 14px;">
                                        Find Other Projects
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="display: flex; justify-content: center;">
                    {{ $applications->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 80px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">📋</div>
                    <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        No Applications Yet
                    </h3>
                    <p style="color: var(--light-gray); margin-bottom: 30px; max-width: 400px; margin-left: auto; margin-right: auto;">
                        Start applying to projects that match your skills and interests.
                    </p>
                    <a href="{{ route('skilled-personnel.opportunities') }}" class="btn btn-primary">
                        Browse Opportunities
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
