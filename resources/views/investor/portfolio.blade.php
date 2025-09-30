@extends('layouts.dashboard')

@section('page-title', 'My Portfolio')

@section('content')
<div style="max-width: 1200px;">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            My Investment Portfolio
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Track your investment performance and portfolio growth
        </p>
        
        <div style="display: flex; gap: 15px; margin-top: 20px;">
            <a href="{{ route('investor.opportunities') }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 600;">
                🏢 Company Investment
            </a>
            <button onclick="showDepositModal()" style="background: #28a745; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                💰 General Deposit
            </button>
        </div>
    </div>

    <!-- Portfolio Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                KSh {{ number_format($totalInvested, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Invested</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: #28a745; margin-bottom: 8px;">
                KSh {{ number_format($totalCurrentValue, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Current Value</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: {{ $totalGrowth >= 0 ? '#28a745' : '#dc3545' }}; margin-bottom: 8px;">
                {{ $totalGrowth >= 0 ? '+' : '' }}{{ number_format($totalGrowth, 2) }}%
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Growth</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; text-align: center;">
            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                {{ $investmentsWithValues->count() }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total Investments</div>
        </div>
    </div>

    <!-- Investment History Header -->
    <div style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
            💼 Investment History
        </h2>
        <p style="color: var(--light-gray); font-size: 14px;">
            All your investments with current performance metrics
        </p>
    </div>

    <!-- Investments Tab -->
    <div id="investments-tab" class="tab-content">
        @if($investmentsWithValues->count() > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; overflow: hidden; margin-bottom: 30px;">
                @foreach($investmentsWithValues as $investment)
                <div style="padding: 25px; border-bottom: 1px solid var(--border-gray); display: flex; justify-content: space-between; align-items: center;">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px;">
                            <div style="width: 40px; height: 40px; background: {{ $investment['type'] === 'general_deposit' ? '#28a745' : 'var(--primary-orange)' }}; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; margin-right: 15px;">
                                {{ $investment['type'] === 'general_deposit' ? '💰' : '🏢' }}
                            </div>
                            <div>
                                <div style="font-size: 16px; font-weight: 600; color: var(--dark-gray);">
                                    @if($investment['type'] === 'general_deposit')
                                        General Investment #{{ $investment['id'] }}
                                    @else
                                        Investment #{{ $investment['id'] }}
                                    @endif
                                </div>
                                <div style="color: var(--light-gray); font-size: 13px;">
                                    {{ $investment['investment_date']->format('M j, Y') }} • 
                                    @if($investment['type'] === 'general_deposit')
                                        @if($investment['is_allocated'])
                                            Allocated across {{ $investment['allocations_count'] }} {{ Str::plural('company', $investment['allocations_count']) }}
                                        @else
                                            Pending allocation by Kollint Ventures
                                        @endif
                                    @else
                                        {{ ucfirst($investment['type']) }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; font-size: 14px;">
                            <div>
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Original Investment</div>
                                <div style="color: var(--dark-gray); font-weight: 600;">KSh {{ number_format($investment['amount'], 0) }}</div>
                            </div>
                            <div>
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Current Value</div>
                                <div style="color: #28a745; font-weight: 600;">KSh {{ number_format($investment['current_value'], 0) }}</div>
                            </div>
                            <div>
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Performance</div>
                                <div style="color: {{ $investment['growth_percentage'] >= 0 ? '#28a745' : '#dc3545' }}; font-weight: 600;">
                                    {{ $investment['growth_percentage'] >= 0 ? '+' : '' }}{{ number_format($investment['growth_percentage'], 2) }}%
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status & Profit/Loss -->
                    <div style="text-align: right; margin-left: 20px;">
                        <div style="margin-bottom: 8px;">
                            <span style="padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 600; 
                                {{ $investment['status'] === 'completed' ? 'background: #d4edda; color: #155724;' : 
                                   ($investment['status'] === 'pending' ? 'background: #fff3cd; color: #856404;' : 
                                   'background: var(--bg-light); color: var(--light-gray);') }}">
                                {{ ucfirst($investment['status']) }}
                            </span>
                        </div>
                        <div style="font-size: 16px; font-weight: 700; color: {{ $investment['profit_loss'] >= 0 ? '#28a745' : '#dc3545' }};">
                            {{ $investment['profit_loss'] >= 0 ? '+' : '' }}KSh {{ number_format(abs($investment['profit_loss']), 0) }}
                        </div>
                        <div style="color: var(--light-gray); font-size: 11px;">
                            {{ $investment['profit_loss'] >= 0 ? 'Profit' : 'Loss' }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        @else
                <div style="font-size: 48px; margin-bottom: 20px;">💼</div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No Investments yet
                </h3>
                <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 25px;">
                    Start building your portfolio by exploring investment opportunities.
                    <a href="{{ route('investor.opportunities') }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; display: inline-block;">
                    </a>
                </p>
            </div>
        @endif
    </div>
</div>

<!-- General deposit Modal -->
<div id="depositModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 style="margin-bottom: 20px; color: var(--dark-gray);">💰 General Investment deposit</h3>
        
        <form id="depositForm" method="POST" action="{{ route('investor.deposit') }}">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Deposit Amount (KSh) *
                </label>
                <input type="number" name="amount" min="1000" step="500" required
                       style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                       placeholder="Enter amount (min KSh 1,000)">
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    Minimum deposit: KSh 1,000
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Notes (Optional)
                </label>
                <textarea name="notes" rows="3"
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="Any specific instructions or preferences for your investment..."></textarea>
            </div>

            <div style="background: #e7f3ff; border: 1px solid #b3d9ff; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <div style="color: #0066cc; font-size: 12px; line-height: 1.5;">
                    <strong>🎯 How it works:</strong> Your deposit will be managed by Kollint Ventures' investment team. We'll allocate your funds across our portfolio of promising African startups to maximize returns while minimizing risk. You'll receive regular updates on performance and can track your investment growth here.
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeDepositModal()" 
                        style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    Cancel
                </button>
                <button type="submit" 
                        style="background: #28a745; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    💰 Make deposit
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showDepositModal() {
    document.getElementById('depositModal').style.display = 'block';
}

function closeDepositModal() {
    document.getElementById('depositModal').style.display = 'none';
    document.getElementById('depositForm').reset();
}

// Close modal when clicking outside
document.getElementById('depositModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDepositModal();
    }
});
</script>

@endsection
