@extends('layouts.app')

@section('content')
<!-- Header Section -->
<section style="background: #f7f7f7; padding: 80px 0;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h1 style="font-size: 48px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                {{ date('Y') }} Exhibition Projects
            </h1>
            <p style="font-size: 20px; color: var(--light-gray); line-height: 1.6;">
                Discover the innovative projects selected for this year's tech exhibition. 
                These entrepreneurs are ready to scale and looking for strategic partnerships.
            </p>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section style="padding: 60px 0; background: white;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 60px;">
            <div style="text-align: center;">
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-orange); margin-bottom: 10px;">
                    {{ $currentYearProjects->count() }}
                </div>
                <div style="color: var(--light-gray); font-size: 16px;">Projects Selected</div>
            </div>
            
            <div style="text-align: center;">
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-orange); margin-bottom: 10px;">
                    ${{ number_format($currentYearProjects->sum('funding_goal') / 1000000, 1) }}M
                </div>
                <div style="color: var(--light-gray); font-size: 16px;">Total Funding Goal</div>
            </div>
            
            <div style="text-align: center;">
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-orange); margin-bottom: 10px;">
                    {{ $currentYearProjects->where('stage', 'scaling')->count() }}
                </div>
                <div style="color: var(--light-gray); font-size: 16px;">Ready to Scale</div>
            </div>
            
            <div style="text-align: center;">
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-orange); margin-bottom: 10px;">
                    {{ $currentYearProjects->pluck('industry')->unique()->count() }}
                </div>
                <div style="color: var(--light-gray); font-size: 16px;">Industries</div>
            </div>
        </div>
    </div>
</section>

<!-- Current Year Projects -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                {{ date('Y') }} Featured Projects
            </h2>
            <p style="color: var(--light-gray); font-size: 18px;">
                These projects have been selected to participate in our annual tech exhibition
            </p>
        </div>

        @if($currentYearProjects->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px; margin-bottom: 60px;">
                @foreach($currentYearProjects as $project)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                    <!-- Project Header -->
                    <div style="display: flex; align-items: center; margin-bottom: 20px;">
                        @if($project->logo)
                            <img src="{{ $project->logo }}" alt="{{ $project->name }}" style="width: 70px; height: 70px; border-radius: 12px; margin-right: 20px; object-fit: cover;">
                        @else
                            <div style="width: 70px; height: 70px; background: var(--primary-orange); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 28px; margin-right: 20px;">
                                {{ substr($project->name, 0, 1) }}
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <h3 style="font-size: 22px; font-weight: 700; color: var(--dark-gray); margin-bottom: 8px;">
                                {{ $project->name }}
                            </h3>
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 5px;">
                                <span style="background: var(--primary-orange); color: white; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                    {{ ucfirst($project->stage) }}
                                </span>
                                <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                    {{ $project->industry }}
                                </span>
                            </div>
                            @if($project->location)
                                <div style="color: var(--light-gray); font-size: 14px;">📍 {{ $project->location }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    <p style="color: var(--light-gray); font-size: 15px; line-height: 1.6; margin-bottom: 25px;">
                        {{ Str::limit($project->description, 150) }}
                    </p>

                    <!-- Funding Progress -->
                    @if($project->funding_goal)
                        <div style="margin-bottom: 25px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span style="font-size: 14px; font-weight: 600; color: var(--dark-gray);">Funding Progress</span>
                                <span style="font-size: 14px; color: var(--light-gray);">
                                    ${{ number_format($project->funding_raised) }} / ${{ number_format($project->funding_goal) }}
                                </span>
                            </div>
                            <div style="width: 100%; height: 8px; background: var(--bg-light); border-radius: 4px; overflow: hidden;">
                                <div style="height: 100%; background: var(--primary-orange); width: {{ $project->funding_progress }}%; transition: width 0.3s;"></div>
                            </div>
                            <div style="text-align: right; margin-top: 5px;">
                                <span style="font-size: 12px; color: var(--primary-orange); font-weight: 600;">{{ number_format($project->funding_progress, 1) }}%</span>
                            </div>
                        </div>
                    @endif

                    <!-- Founder Info -->
                    <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 16px; margin-right: 12px;">
                                {{ substr($project->founder->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 600; color: var(--dark-gray); font-size: 15px;">{{ $project->founder->name }}</div>
                                <div style="color: var(--light-gray); font-size: 13px;">Founder & CEO</div>
                            </div>
                        </div>
                        
                        @auth
                            @if(auth()->user()->isInvestor())
                                <form method="POST" action="{{ route('investor.interest', $project) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                                        Invest Now
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('register') }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                                    Learn More
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600;">
                                Invest Now
                            </a>
                        @endauth
                    </div>

                    <!-- Exhibition Date -->
                    @if($project->exhibition_date)
                        <div style="margin-top: 15px; padding: 10px; background: #fff3cd; border-radius: 6px; text-align: center;">
                            <div style="font-size: 12px; color: #856404; font-weight: 600;">Exhibition Date</div>
                            <div style="font-size: 14px; color: #856404;">{{ $project->exhibition_date->format('M d, Y') }}</div>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 60px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 20px;">🚀</div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Projects Coming Soon
                </h3>
                <p style="color: var(--light-gray); font-size: 18px;">
                    We're currently selecting projects for {{ date('Y') }}'s exhibition. Check back soon!
                </p>
            </div>
        @endif
    </div>
</section>

<!-- Previous Projects -->
@if($previousProjects->count() > 0)
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                Previous Exhibition Projects
            </h2>
            <p style="color: var(--light-gray); font-size: 18px;">
                Successful projects from our past exhibitions
            </p>
        </div>

        <!-- Years Filter -->
        <div style="display: flex; justify-content: center; gap: 15px; margin-bottom: 40px;">
            @foreach($previousYears as $year)
                <a href="{{ route('this-year-projects', ['year' => $year]) }}" 
                   style="padding: 8px 20px; border: 1px solid var(--border-gray); border-radius: 20px; text-decoration: none; font-size: 14px; font-weight: 500; 
                          {{ request('year') == $year ? 'background: var(--primary-orange); color: white;' : 'background: white; color: var(--dark-gray);' }}">
                    {{ $year }}
                </a>
            @endforeach
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;">
            @foreach($previousProjects as $project)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                <!-- Project Header -->
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    @if($project->logo)
                        <img src="{{ $project->logo }}" alt="{{ $project->name }}" style="width: 50px; height: 50px; border-radius: 8px; margin-right: 15px; object-fit: cover;">
                    @else
                        <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 15px;">
                            {{ substr($project->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <h4 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            {{ $project->name }}
                        </h4>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="background: var(--bg-light); color: var(--primary-orange); padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                {{ $project->industry }}
                            </span>
                            <span style="color: var(--light-gray); font-size: 12px;">{{ $project->exhibition_year }}</span>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin-bottom: 15px;">
                    {{ Str::limit($project->description, 100) }}
                </p>

                <!-- Status -->
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid var(--border-gray);">
                    <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 500; 
                        {{ $project->stage === 'funded' ? 'background: #d4edda; color: #155724;' : 
                           ($project->stage === 'scaling' ? 'background: #cce5ff; color: #004085;' : 
                           'background: var(--bg-light); color: var(--light-gray);') }}">
                        {{ ucfirst($project->stage) }}
                    </span>
                    @if($project->funding_raised > 0)
                        <span style="color: var(--primary-orange); font-size: 14px; font-weight: 600;">
                            ${{ number_format($project->funding_raised / 1000) }}K raised
                        </span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
