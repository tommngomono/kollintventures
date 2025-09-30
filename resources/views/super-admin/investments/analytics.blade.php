@extends('layouts.dashboard')

@section('title', 'Investment Analytics')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
                📊 Investment Analytics
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Portfolio performance and investment insights
            </p>
        </div>
        
        <a href="{{ route('super-admin.investments.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
            ← Back to Investments
        </a>
    </div>

    <!-- Overall Performance Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                KSh {{ number_format($totalInvestments, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Total Investments</div>
            <div style="color: var(--primary-orange); font-size: 12px; font-weight: 600;">General deposits received</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: #17a2b8; margin-bottom: 8px;">
                KSh {{ number_format($totalAllocated, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Total Allocated</div>
            <div style="color: #17a2b8; font-size: 12px; font-weight: 600;">Funds deployed to companies</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: #28a745; margin-bottom: 8px;">
                KSh {{ number_format($totalCurrentValue, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Current Value</div>
            <div style="color: #28a745; font-size: 12px; font-weight: 600;">Based on current share prices</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: {{ $growthPercentage >= 0 ? '#28a745' : '#dc3545' }}; margin-bottom: 8px;">
                {{ $growthPercentage >= 0 ? '+' : '' }}{{ number_format($growthPercentage, 2) }}%
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Portfolio Growth</div>
            <div style="color: {{ $growthPercentage >= 0 ? '#28a745' : '#dc3545' }}; font-size: 12px; font-weight: 600;">Overall performance</div>
        </div>
    </div>

    <!-- Company Performance -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 30px;">
        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 25px;">
            🏢 Company Performance Breakdown
        </h3>

        @if($companyPerformance->count() > 0)
            <div style="display: grid; gap: 20px;">
                @foreach($companyPerformance as $performance)
                <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; margin-bottom: 10px;">
                                <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; margin-right: 15px;">
                                    {{ substr($performance['company']->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 3px;">
                                        {{ $performance['company']->name }}
                                    </h4>
                                    <div style="color: var(--light-gray); font-size: 14px;">
                                        {{ $performance['company']->industry }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div style="text-align: right;">
                            <div style="font-size: 24px; font-weight: 700; color: {{ $performance['growth_percentage'] >= 0 ? '#28a745' : '#dc3545' }}; margin-bottom: 5px;">
                                {{ $performance['growth_percentage'] >= 0 ? '+' : '' }}{{ number_format($performance['growth_percentage'], 2) }}%
                            </div>
                            <div style="color: var(--light-gray); font-size: 12px;">Growth Rate</div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                        <div style="text-align: center; padding: 12px; background: var(--bg-light); border-radius: 6px;">
                            <div style="font-size: 16px; font-weight: 600; color: var(--dark-gray);">
                                KSh {{ number_format($performance['total_allocated'], 0) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 11px;">Allocated</div>
                        </div>
                        
                        <div style="text-align: center; padding: 12px; background: var(--bg-light); border-radius: 6px;">
                            <div style="font-size: 16px; font-weight: 600; color: #28a745;">
                                KSh {{ number_format($performance['current_value'], 0) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 11px;">Current Value</div>
                        </div>
                        
                        <div style="text-align: center; padding: 12px; background: var(--bg-light); border-radius: 6px;">
                            <div style="font-size: 16px; font-weight: 600; color: var(--primary-orange);">
                                {{ number_format($performance['total_shares']) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 11px;">Total Shares</div>
                        </div>
                        
                        <div style="text-align: center; padding: 12px; background: var(--bg-light); border-radius: 6px;">
                            <div style="font-size: 16px; font-weight: 600; color: var(--dark-gray);">
                                KSh {{ number_format($performance['current_value'] - $performance['total_allocated'], 0) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 11px;">Profit/Loss</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 40px;">
                <div style="font-size: 48px; margin-bottom: 15px;">📊</div>
                <h4 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    No Allocations Yet
                </h4>
                <p style="color: var(--light-gray); font-size: 14px;">
                    Company performance data will appear here once investments are allocated.
                </p>
            </div>
        @endif
    </div>

    <!-- Investment Insights -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
            <h4 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                💡 Key Insights
            </h4>
            
            <div style="space-y: 15px;">
                <div style="padding: 15px; background: #e7f3ff; border-radius: 8px; margin-bottom: 15px;">
                    <div style="font-weight: 600; color: #0066cc; margin-bottom: 5px;">Portfolio Diversification</div>
                    <div style="color: #0066cc; font-size: 14px;">
                        Funds allocated across {{ $companyPerformance->count() }} {{ Str::plural('company', $companyPerformance->count()) }}
                    </div>
                </div>
                
                <div style="padding: 15px; background: {{ $growthPercentage >= 0 ? '#d4edda' : '#f8d7da' }}; border-radius: 8px; margin-bottom: 15px;">
                    <div style="font-weight: 600; color: {{ $growthPercentage >= 0 ? '#155724' : '#721c24' }}; margin-bottom: 5px;">
                        {{ $growthPercentage >= 0 ? 'Positive' : 'Negative' }} Returns
                    </div>
                    <div style="color: {{ $growthPercentage >= 0 ? '#155724' : '#721c24' }}; font-size: 14px;">
                        Portfolio {{ $growthPercentage >= 0 ? 'gaining' : 'losing' }} value overall
                    </div>
                </div>
                
                @if($companyPerformance->count() > 0)
                <div style="padding: 15px; background: #fff3cd; border-radius: 8px;">
                    <div style="font-weight: 600; color: #856404; margin-bottom: 5px;">Top Performer</div>
                    <div style="color: #856404; font-size: 14px;">
                        {{ $companyPerformance->first()['company']->name }} 
                        ({{ $companyPerformance->first()['growth_percentage'] >= 0 ? '+' : '' }}{{ number_format($companyPerformance->first()['growth_percentage'], 1) }}%)
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
            <h4 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                📈 Allocation Summary
            </h4>
            
            <div style="space-y: 10px;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-gray);">
                    <span style="color: var(--dark-gray);">Allocation Rate</span>
                    <span style="font-weight: 600; color: var(--primary-orange);">
                        {{ $totalInvestments > 0 ? number_format(($totalAllocated / $totalInvestments) * 100, 1) : 0 }}%
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-gray);">
                    <span style="color: var(--dark-gray);">Average Growth</span>
                    <span style="font-weight: 600; color: {{ $growthPercentage >= 0 ? '#28a745' : '#dc3545' }};">
                        {{ $growthPercentage >= 0 ? '+' : '' }}{{ number_format($growthPercentage, 2) }}%
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-gray);">
                    <span style="color: var(--dark-gray);">Total Profit/Loss</span>
                    <span style="font-weight: 600; color: {{ ($totalCurrentValue - $totalAllocated) >= 0 ? '#28a745' : '#dc3545' }};">
                        {{ ($totalCurrentValue - $totalAllocated) >= 0 ? '+' : '' }}KSh {{ number_format(abs($totalCurrentValue - $totalAllocated), 0) }}
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
                    <span style="color: var(--dark-gray);">Companies in Portfolio</span>
                    <span style="font-weight: 600; color: var(--dark-gray);">{{ $companyPerformance->count() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
