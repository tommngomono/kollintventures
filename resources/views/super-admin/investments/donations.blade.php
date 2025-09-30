@extends('layouts.dashboard')

@section('title', 'Program Donations')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
                🎁 Program Donations
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Track donations for Aidia Talks and other programs
            </p>
        </div>
        
        <a href="{{ route('super-admin.investments.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
            ← Back to Investments
        </a>
    </div>

    <!-- Stats Overview -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: #6f42c1; margin-bottom: 8px;">
                KSh {{ number_format($donationStats['total_aidia_talks'], 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Aidia Talks Donations</div>
            <div style="color: #6f42c1; font-size: 12px; font-weight: 600;">Supporting student programs</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: #28a745; margin-bottom: 8px;">
                KSh {{ number_format($donationStats['total_general'], 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">General Program Donations</div>
            <div style="color: #28a745; font-size: 12px; font-weight: 600;">Other program support</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                KSh {{ number_format($donationStats['total_all'], 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Total Donations</div>
            <div style="color: var(--primary-orange); font-size: 12px; font-weight: 600;">All programs combined</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: #17a2b8; margin-bottom: 8px;">
                {{ $donationStats['count_donors'] }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Unique Donors</div>
            <div style="color: #17a2b8; font-size: 12px; font-weight: 600;">Community supporters</div>
        </div>
    </div>

    <!-- Donations List -->
    @if($donations->count() > 0)
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid var(--border-gray); background: var(--bg-light);">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin: 0;">
                    Recent Donations
                </h3>
            </div>

            @foreach($donations as $donation)
            <div style="padding: 25px; border-bottom: 1px solid var(--border-gray); display: flex; justify-content: space-between; align-items: center;">
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: {{ $donation->program_type === 'aidia_talks' ? '#6f42c1' : '#28a745' }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 15px;">
                            {{ $donation->program_type === 'aidia_talks' ? '🎤' : '🎯' }}
                        </div>
                        <div>
                            <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                                {{ $donation->user->name }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 14px;">
                                {{ $donation->user->email }} • {{ $donation->created_at->format('M j, Y g:i A') }}
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; font-size: 14px;">
                        <div>
                            <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Program Type</div>
                            <div style="color: var(--dark-gray); font-weight: 600;">
                                @if($donation->program_type === 'aidia_talks')
                                    🎤 Aidia Talks
                                @else
                                    🎯 General Program
                                @endif
                            </div>
                        </div>
                        <div>
                            <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Status</div>
                            <span style="padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; 
                                {{ $donation->status === 'completed' ? 'background: #d4edda; color: #155724;' : 
                                   ($donation->status === 'pending' ? 'background: #fff3cd; color: #856404;' : 
                                   'background: #f8d7da; color: #721c24;') }}">
                                {{ ucfirst($donation->status) }}
                            </span>
                        </div>
                        <div>
                            <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Payment Method</div>
                            <div style="color: var(--dark-gray); font-weight: 600;">{{ $donation->payment_method ?? 'Not specified' }}</div>
                        </div>
                    </div>

                    @if($donation->message)
                        <div style="margin-top: 15px; padding: 12px; background: var(--bg-light); border-radius: 6px;">
                            <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 5px;">Donor Message:</div>
                            <div style="color: var(--dark-gray); font-size: 14px; font-style: italic;">"{{ $donation->message }}"</div>
                        </div>
                    @endif
                </div>
                
                <div style="margin-left: 20px; text-align: right;">
                    <div style="font-size: 24px; font-weight: 700; color: {{ $donation->program_type === 'aidia_talks' ? '#6f42c1' : '#28a745' }}; margin-bottom: 5px;">
                        KSh {{ number_format($donation->amount, 0) }}
                    </div>
                    @if($donation->transaction_id)
                        <div style="color: var(--light-gray); font-size: 11px;">
                            ID: {{ $donation->transaction_id }}
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="margin-top: 20px; display: flex; justify-content: center;">
            {{ $donations->withQueryString()->links() }}
        </div>
    @else
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 60px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 20px;">🎁</div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                No Donations Yet
            </h3>
            <p style="color: var(--light-gray); font-size: 16px;">
                Program donations will appear here once investors start supporting Aidia Talks and other initiatives.
            </p>
        </div>
    @endif

    <!-- Program Impact Summary -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-top: 30px;">
        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
            📊 Program Impact Summary
        </h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div>
                <h4 style="font-size: 16px; font-weight: 600; color: #6f42c1; margin-bottom: 15px;">
                    🎤 Aidia Talks Program
                </h4>
                <div style="background: #f8f5ff; border-radius: 8px; padding: 20px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div style="text-align: center;">
                            <div style="font-size: 20px; font-weight: 700; color: #6f42c1;">
                                KSh {{ number_format($donationStats['total_aidia_talks'], 0) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 12px;">Total Raised</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 20px; font-weight: 700; color: #6f42c1;">
                                {{ \App\Models\ProgramDonation::where('program_type', 'aidia_talks')->distinct('user_id')->count() }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 12px;">Supporters</div>
                        </div>
                    </div>
                    <p style="color: #6f42c1; font-size: 14px; margin: 0;">
                        Supporting awareness programs that bring field experts to speak with students about innovation and entrepreneurship.
                    </p>
                </div>
            </div>

            <div>
                <h4 style="font-size: 16px; font-weight: 600; color: #28a745; margin-bottom: 15px;">
                    🎯 General Programs
                </h4>
                <div style="background: #f8fff8; border-radius: 8px; padding: 20px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div style="text-align: center;">
                            <div style="font-size: 20px; font-weight: 700; color: #28a745;">
                                KSh {{ number_format($donationStats['total_general'], 0) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 12px;">Total Raised</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 20px; font-weight: 700; color: #28a745;">
                                {{ \App\Models\ProgramDonation::where('program_type', 'general_program')->distinct('user_id')->count() }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 12px;">Supporters</div>
                        </div>
                    </div>
                    <p style="color: #28a745; font-size: 14px; margin: 0;">
                        Supporting various initiatives that help scale African businesses and provide skills development opportunities.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
