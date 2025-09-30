@extends('layouts.dashboard')

@section('title', 'Investment Management')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
                💰 Investment Management
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Manage general deposits and allocate investor funds to companies
            </p>
        </div>
        
        <div style="display: flex; gap: 15px;">
            <a href="{{ route('super-admin.investments.share-prices') }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 12px 20px; border-radius: 8px; font-weight: 600;">
                📈 Share Prices
            </a>
            <a href="{{ route('super-admin.investments.analytics') }}" style="background: #28a745; color: white; text-decoration: none; padding: 12px 20px; border-radius: 8px; font-weight: 600;">
                📊 Analytics
            </a>
            <a href="{{ route('super-admin.investments.donations') }}" style="background: #6f42c1; color: white; text-decoration: none; padding: 12px 20px; border-radius: 8px; font-weight: 600;">
                🎁 Donations
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Stats Overview -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: #dc3545; margin-bottom: 8px;">
                KSh {{ number_format($totalPendingAmount, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Pending Deposits</div>
            <div style="color: #dc3545; font-size: 12px; font-weight: 600;">{{ $pendingDeposits->total() }} deposits awaiting allocation</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: #28a745; margin-bottom: 8px;">
                KSh {{ number_format($totalAllocatedAmount, 0) }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Allocated Funds</div>
            <div style="color: #28a745; font-size: 12px; font-weight: 600;">{{ $allocatedDeposits->total() }} deposits allocated</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; text-align: center;">
            <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">
                {{ number_format((($totalAllocatedAmount + $totalPendingAmount) > 0 ? ($totalAllocatedAmount / ($totalAllocatedAmount + $totalPendingAmount)) * 100 : 0), 1) }}%
            </div>
            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Allocation Rate</div>
            <div style="color: var(--primary-orange); font-size: 12px; font-weight: 600;">Funds successfully allocated</div>
        </div>
    </div>

    <!-- Tabs -->
    <div style="margin-bottom: 30px;">
        <div style="border-bottom: 1px solid var(--border-gray);">
            <div style="display: flex; gap: 30px;">
                <button class="tab-btn active" onclick="showTab('pending')" style="padding: 15px 0; border: none; background: none; color: var(--primary-orange); font-weight: 600; font-size: 16px; border-bottom: 2px solid var(--primary-orange); cursor: pointer;">
                    🔄 Pending Deposits ({{ $pendingDeposits->total() }})
                </button>
                <button class="tab-btn" onclick="showTab('allocated')" style="padding: 15px 0; border: none; background: none; color: var(--light-gray); font-weight: 600; font-size: 16px; cursor: pointer;">
                    ✅ Allocated Deposits ({{ $allocatedDeposits->total() }})
                </button>
            </div>
        </div>
    </div>

    <!-- Pending Deposits Tab -->
    <div id="pending-tab" class="tab-content">
        @if($pendingDeposits->count() > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; overflow: hidden;">
                @foreach($pendingDeposits as $deposit)
                <div style="padding: 25px; border-bottom: 1px solid var(--border-gray); display: flex; justify-content: space-between; align-items: center;">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; margin-bottom: 15px;">
                            <div style="width: 50px; height: 50px; background: #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 15px;">
                                {{ substr($deposit->investor->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                                    {{ $deposit->investor->name }}
                                </div>
                                <div style="color: var(--light-gray); font-size: 14px;">
                                    {{ $deposit->investor->email }} • Deposit #{{ $deposit->id }}
                                </div>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; font-size: 14px;">
                            <div>
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Deposit Amount</div>
                                <div style="color: var(--dark-gray); font-weight: 600; font-size: 16px;">KSh {{ number_format($deposit->amount, 0) }}</div>
                            </div>
                            <div>
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Deposit Date</div>
                                <div style="color: var(--dark-gray); font-weight: 600;">{{ $deposit->investment_date->format('M j, Y') }}</div>
                            </div>
                            <div>
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Days Pending</div>
                                <div style="color: #dc3545; font-weight: 600;">{{ $deposit->investment_date->diffInDays(now()) }} days</div>
                            </div>
                        </div>

                        @if($deposit->notes)
                            <div style="margin-top: 15px; padding: 12px; background: var(--bg-light); border-radius: 6px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 5px;">Investor Notes:</div>
                                <div style="color: var(--dark-gray); font-size: 14px;">{{ $deposit->notes }}</div>
                            </div>
                        @endif
                    </div>
                    
                    <div style="margin-left: 20px;">
                        <a href="{{ route('super-admin.investments.allocate', $deposit) }}" 
                           style="background: var(--primary-orange); color: white; text-decoration: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; display: inline-block;">
                            🎯 Allocate Funds
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="margin-top: 20px; display: flex; justify-content: center;">
                {{ $pendingDeposits->withQueryString()->links() }}
            </div>
        @else
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 60px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 20px;">🎯</div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No Pending Deposits
                </h3>
                <p style="color: var(--light-gray); font-size: 16px;">
                    All general deposits have been allocated to companies.
                </p>
            </div>
        @endif
    </div>

    <!-- Allocated Deposits Tab -->
    <div id="allocated-tab" class="tab-content" style="display: none;">
        @if($allocatedDeposits->count() > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; overflow: hidden;">
                @foreach($allocatedDeposits as $deposit)
                <div style="padding: 25px; border-bottom: 1px solid var(--border-gray);">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 50px; height: 50px; background: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 15px;">
                                {{ substr($deposit->investor->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                                    {{ $deposit->investor->name }}
                                </div>
                                <div style="color: var(--light-gray); font-size: 14px;">
                                    KSh {{ number_format($deposit->amount, 0) }} • Allocated {{ $deposit->updated_at->format('M j, Y') }}
                                </div>
                            </div>
                        </div>
                        
                        <span style="background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                            ✅ Allocated
                        </span>
                    </div>

                    @if($deposit->allocations->count() > 0)
                        <div style="margin-left: 65px;">
                            <div style="color: var(--dark-gray); font-weight: 600; margin-bottom: 10px; font-size: 14px;">Company Allocations:</div>
                            <div style="display: grid; gap: 10px;">
                                @foreach($deposit->allocations as $allocation)
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: var(--bg-light); border-radius: 6px;">
                                    <div>
                                        <span style="font-weight: 600; color: var(--dark-gray);">{{ $allocation->company->name }}</span>
                                        <span style="color: var(--light-gray); font-size: 12px; margin-left: 10px;">
                                            {{ number_format($allocation->shares_allocated) }} shares @ KSh {{ number_format($allocation->share_price_at_allocation, 2) }}
                                        </span>
                                    </div>
                                    <div style="font-weight: 600; color: var(--primary-orange);">
                                        KSh {{ number_format($allocation->allocated_amount, 0) }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="margin-top: 20px; display: flex; justify-content: center;">
                {{ $allocatedDeposits->withQueryString()->links() }}
            </div>
        @else
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 60px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 20px;">✅</div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No Allocated Deposits Yet
                </h3>
                <p style="color: var(--light-gray); font-size: 16px;">
                    Start allocating pending deposits to see them here.
                </p>
            </div>
        @endif
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = 'none';
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.style.color = 'var(--light-gray)';
        btn.style.borderBottom = 'none';
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').style.display = 'block';
    
    // Add active class to clicked button
    event.target.style.color = 'var(--primary-orange)';
    event.target.style.borderBottom = '2px solid var(--primary-orange)';
}
</script>
@endsection
