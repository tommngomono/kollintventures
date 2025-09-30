@extends('layouts.dashboard')

@section('content')
<!-- Dashboard -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">

            <!-- Stats Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                                {{ $userSkills }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Your Skills</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">🎯</span>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                                {{ $matchingOpportunities }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Matching Projects</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">💼</span>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                                {{ $applications->count() }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Applications</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">📋</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Applications -->
@if($applications->count() > 0)
<section style="padding: 60px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray);">
                    Recent Applications
                </h2>
                <a href="{{ route('skilled-personnel.applications') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                    View All →
                </a>
            </div>

            <div style="display: grid; gap: 20px;">
                @foreach($applications as $application)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                                {{ $application->company->name }}
                            </h3>
                            <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 10px;">
                                Applied {{ $application->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <span style="padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; 
                            @if($application->status === 'pending') background: #fff3cd; color: #856404;
                            @elseif($application->status === 'accepted') background: #d4edda; color: #155724;
                            @else background: #f8d7da; color: #721c24; @endif">
                            {{ ucfirst($application->status) }}
                        </span>
                    </div>
                    <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                        {{ Str::limit($application->message, 150) }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<!-- Recent Opportunities -->
<section style="padding: 60px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray);">
                    Recent Opportunities
                </h2>
                <a href="{{ route('skilled-personnel.opportunities') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                    View All →
                </a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px;">
                @forelse($recentOpportunities as $opportunity)
                <div style="background: white; border-radius: 8px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; margin-bottom: 20px;">
                        @if($opportunity->logo)
                            <img src="{{ $opportunity->logo }}" alt="{{ $opportunity->name }}" style="width: 50px; height: 50px; border-radius: 8px; margin-right: 15px; object-fit: cover;">
                        @else
                            <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 20px; margin-right: 15px;">
                                {{ substr($opportunity->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ $opportunity->name }}
                            </h3>
                            <p style="color: var(--light-gray); font-size: 14px;">
                                {{ $opportunity->industry }}
                            </p>
                        </div>
                    </div>

                    <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin-bottom: 20px;">
                        {{ Str::limit($opportunity->description, 120) }}
                    </p>

                    <!-- Required Skills -->
                    <div style="margin-bottom: 20px;">
                        <div style="font-size: 12px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                            Skills Needed:
                        </div>
                        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                            @foreach($opportunity->requiredSkills->take(3) as $skill)
                                <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    {{ $skill->name }}
                                </span>
                            @endforeach
                            @if($opportunity->requiredSkills->count() > 3)
                                <span style="color: var(--light-gray); font-size: 11px; padding: 4px 8px;">
                                    +{{ $opportunity->requiredSkills->count() - 3 }} more
                                </span>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('skilled-personnel.opportunities') }}" class="btn btn-outline-primary" style="width: 100%; text-align: center;">
                        View Details
                    </a>
                </div>
                @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                    <p style="color: var(--light-gray); font-size: 16px;">
                        No opportunities available at the moment. Check back later!
                    </p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
