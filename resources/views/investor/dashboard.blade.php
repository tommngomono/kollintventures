@extends('layouts.dashboard')

@section('page-title', 'Investor Dashboard')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Investor Dashboard
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Welcome back, {{ auth()->user()->name }}! Discover promising African startups and manage your investments.
        </p>
    </div>

    <!-- Stats Overview -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                KSh {{ number_format($totalInvested, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Invested</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: #28a745; margin-bottom: 8px;">
                KSh {{ number_format($currentValue, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Current Value</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: {{ $growthPercentage >= 0 ? '#28a745' : '#dc3545' }}; margin-bottom: 8px;">
                {{ $growthPercentage >= 0 ? '+' : '' }}{{ number_format($growthPercentage, 2) }}%
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Growth</div>
            <div style="font-size: 12px; color: {{ $profitLoss >= 0 ? '#28a745' : '#dc3545' }}; margin-top: 5px;">
                {{ $profitLoss >= 0 ? '+' : '' }}KSh {{ number_format(abs($profitLoss), 0) }}
            </div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                KSh {{ number_format($totalDividends, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Dividends</div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        
        <!-- Recent Opportunities -->
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray);">
                    Recent Opportunities
                </h2>
                <a href="{{ route('investor.opportunities') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                    View all →
                </a>
            </div>

            @if($recentOpportunities->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
                    @foreach($recentOpportunities as $company)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                        <!-- Company Header -->
                        <div style="display: flex; align-items: center; margin-bottom: 15px;">
                            @if($company->logo)
                                <img src="{{ $company->logo }}" alt="{{ $company->name }}" style="width: 50px; height: 50px; border-radius: 6px; margin-right: 12px;">
                            @else
                                <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 6px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 12px;">
                                    {{ substr($company->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 3px;">
                                    {{ $company->name }}
                                </h3>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="background: var(--bg-light); color: var(--primary-orange); padding: 2px 6px; border-radius: 8px; font-size: 11px; font-weight: 500;">
                                        {{ $company->industry }}
                                    </span>
                                    <span style="color: var(--light-gray); font-size: 12px;">{{ $company->location }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin-bottom: 15px;">
                            {{ Str::limit($company->description, 100) }}
                        </p>

                        <!-- Founder & Details -->
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center;">
                                <div style="width: 30px; height: 30px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 12px; margin-right: 8px;">
                                    {{ substr($company->founder->name, 0, 1) }}
                                </div>
                                <div>
                                    <div style="font-weight: 500; color: var(--dark-gray); font-size: 13px;">{{ $company->founder->name }}</div>
                                    <div style="color: var(--light-gray); font-size: 11px;">Founder</div>
                                </div>
                            </div>
                            
                            <a href="{{ route('investor.companies.details', $company) }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 500;">
                                View Details
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px; text-align: center; margin-bottom: 40px;">
                    <div style="font-size: 48px; margin-bottom: 20px;">🚀</div>
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        New Opportunities Coming Soon
                    </h3>
                    <p style="color: var(--light-gray); font-size: 14px;">
                        We're working with promising entrepreneurs. Check back soon for investment opportunities.
                    </p>
                </div>
            @endif

            <!-- My Recent Investments -->
            @if($myInvestments->count() > 0)
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray);">
                        Recent Investments
                    </h2>
                    <a href="{{ route('investor.portfolio') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                        View portfolio →
                    </a>
                </div>

                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 25px;">
                    <div style="font-size: 14px; opacity: 0.9; margin-bottom: 8px;">Portfolio Overview</div>
                    <div style="font-size: 32px; font-weight: 700; margin-bottom: 15px;">KSh {{ number_format($totalInvested, 0) }}</div>
                    <div style="display: flex; gap: 30px; font-size: 14px;">
                        <div>
                            <div style="opacity: 0.8;">Growth</div>
                            <div style="font-size: 18px; font-weight: 600; color: {{ $growthPercentage >= 0 ? '#a7f3d0' : '#fca5a5' }};">{{ $growthPercentage >= 0 ? '+' : '' }}{{ number_format($growthPercentage, 2) }}%</div>
                        </div>
                        <div>
                            <div style="opacity: 0.8;">Profit/Loss</div>
                            <div style="font-size: 18px; font-weight: 600;">{{ $profitLoss >= 0 ? '+' : '-' }}KSh {{ number_format(abs($profitLoss), 0) }}</div>
                        </div>
                    </div>
                </div>

                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; overflow: hidden;">
                    @foreach($myInvestments as $investment)
                    @php
                        $monthsSince = $investment->investment_date->diffInMonths(now());
                        $growth = 1 + (0.10 * ($monthsSince / 12));
                        $currentWorth = $investment->amount * $growth;
                        $individualGrowth = (($currentWorth - $investment->amount) / $investment->amount) * 100;
                    @endphp
                    <div style="padding: 20px; border-bottom: 1px solid var(--border-gray); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 13px; color: var(--light-gray); margin-bottom: 5px;">{{ $investment->investment_date->format('M j, Y') }}</div>
                            <div style="font-size: 16px; font-weight: 600; color: var(--dark-gray);">KSh {{ number_format($investment->amount, 0) }}</div>
                        </div>
                        
                        <div style="text-align: right;">
                            <div style="font-size: 14px; font-weight: 600; color: #28a745;">
                                KSh {{ number_format($currentWorth, 0) }}
                            </div>
                            <div style="font-size: 12px; color: {{ $individualGrowth >= 0 ? '#28a745' : '#dc3545' }};">
                                {{ $individualGrowth >= 0 ? '+' : '' }}{{ number_format($individualGrowth, 2) }}%
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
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
                    <a href="{{ route('investor.opportunities') }}" style="display: block; padding: 12px; background: var(--primary-orange); color: white; text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 15px;">
                        Browse Opportunities
                    </a>
                    
                    <a href="{{ route('investor.portfolio') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 15px;">
                        View Portfolio
                    </a>
                    
                    <a href="{{ route('investor.documents') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500; margin-bottom: 15px;">
                        My Documents
                    </a>
                    
                    <a href="{{ route('investor.programs') }}" style="display: block; padding: 12px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; text-align: center; font-weight: 500;">
                        Support Programs
                    </a>
                </div>
            </div>


            <!-- Investment Focus -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Investment Focus Areas
                </h3>
                
                <div style="space-y: 12px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-gray);">
                        <span style="color: var(--dark-gray); font-size: 14px;">Fintech</span>
                        <span style="background: var(--primary-orange); color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px;">Hot</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-gray);">
                        <span style="color: var(--dark-gray); font-size: 14px;">Healthtech</span>
                        <span style="background: var(--bg-light); color: var(--light-gray); padding: 2px 8px; border-radius: 10px; font-size: 11px;">Growing</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-gray);">
                        <span style="color: var(--dark-gray); font-size: 14px;">Agritech</span>
                        <span style="background: var(--bg-light); color: var(--light-gray); padding: 2px 8px; border-radius: 10px; font-size: 11px;">Emerging</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
                        <span style="color: var(--dark-gray); font-size: 14px;">Edtech</span>
                        <span style="background: var(--bg-light); color: var(--light-gray); padding: 2px 8px; border-radius: 10px; font-size: 11px;">Stable</span>
                    </div>
                </div>
            </div>

            <!-- Market Insights -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Market Insights
                </h3>
                
                <div style="margin-bottom: 20px;">
                    <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                        African Startup Ecosystem
                    </h4>
                    <p style="color: var(--light-gray); font-size: 13px; line-height: 1.5;">
                        African startups raised $4.9B in 2023, with fintech leading at 31% of total funding.
                    </p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                        Top Growth Sectors
                    </h4>
                    <p style="color: var(--light-gray); font-size: 13px; line-height: 1.5;">
                        Healthtech and agritech showing 40%+ growth year-over-year across East Africa.
                    </p>
                </div>
                
                <a href="#" style="color: var(--primary-orange); text-decoration: none; font-size: 13px; font-weight: 500;">
                    Read full report →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
