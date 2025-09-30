@extends('layouts.dashboard')

@section('title', 'Investments Received')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                Investments Received
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Track all investments received for {{ $company->name }}
            </p>
        </div>
    </div>

    <!-- Investment Summary -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                ${{ number_format($company->funding_raised ?? 0, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Raised</div>
        </div>
        
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 24px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                {{ $investments->total() }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Investors</div>
        </div>
        
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 24px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                ${{ number_format($company->funding_goal ?? 0, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Funding Goal</div>
        </div>
        
        @if($company->funding_goal > 0)
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                {{ number_format((($company->funding_raised ?? 0) / $company->funding_goal) * 100, 1) }}%
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Progress</div>
        </div>
        @endif
    </div>

    @if($investments->count() > 0)
        <!-- Investments List -->
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; overflow: hidden;">
            <div style="padding: 25px; border-bottom: 1px solid var(--border-gray);">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin: 0;">
                    Investment History
                </h2>
            </div>
            
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--bg-light);">
                            <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Investor</th>
                            <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Amount</th>
                            <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Type</th>
                            <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Equity</th>
                            <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Date</th>
                            <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($investments as $investment)
                        <tr style="border-bottom: 1px solid var(--border-gray);">
                            <td style="padding: 15px;">
                                <div style="display: flex; align-items: center;">
                                    <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 16px; margin-right: 12px;">
                                        {{ substr($investment->investor->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 500; color: var(--dark-gray); margin-bottom: 2px;">
                                            {{ $investment->investor->name }}
                                        </div>
                                        @if($investment->investor->company)
                                        <div style="color: var(--light-gray); font-size: 12px;">
                                            {{ $investment->investor->company }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 15px;">
                                <div style="font-weight: 600; color: var(--primary-orange); font-size: 16px;">
                                    ${{ number_format($investment->amount, 0) }}
                                </div>
                            </td>
                            <td style="padding: 15px;">
                                <span style="background: var(--bg-light); color: var(--dark-gray); padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                    {{ ucfirst(str_replace('_', ' ', $investment->type)) }}
                                </span>
                            </td>
                            <td style="padding: 15px;">
                                <div style="font-weight: 500; color: var(--dark-gray);">
                                    {{ number_format($investment->equity_percentage, 2) }}%
                                </div>
                            </td>
                            <td style="padding: 15px;">
                                <div style="color: var(--dark-gray);">
                                    {{ $investment->investment_date->format('M j, Y') }}
                                </div>
                                <div style="color: var(--light-gray); font-size: 12px;">
                                    {{ $investment->investment_date->format('g:i A') }}
                                </div>
                            </td>
                            <td style="padding: 15px;">
                                <div style="display: flex; flex-direction: column; gap: 5px;">
                                    <a href="mailto:{{ $investment->investor->email }}" style="color: var(--primary-orange); text-decoration: none; font-size: 13px;">
                                        {{ $investment->investor->email }}
                                    </a>
                                    @if($investment->investor->phone)
                                    <a href="tel:{{ $investment->investor->phone }}" style="color: var(--primary-orange); text-decoration: none; font-size: 13px;">
                                        {{ $investment->investor->phone }}
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div style="display: flex; justify-content: center; margin-top: 30px;">
            {{ $investments->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div style="text-align: center; padding: 60px 20px;">
            <div style="width: 80px; height: 80px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--light-gray); font-size: 32px;">
                💰
            </div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                No Investments Yet
            </h3>
            <p style="color: var(--light-gray); font-size: 16px; max-width: 400px; margin: 0 auto;">
                When investors invest in {{ $company->name }}, their investments will appear here. You'll be able to track all funding received and investor contact information.
            </p>
        </div>
    @endif
</div>
@endsection
