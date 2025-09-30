@extends('layouts.dashboard')

@section('title', 'Share Price Management')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
                📈 Share Price Management
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Update and track share prices for portfolio companies
            </p>
        </div>
        
        <a href="{{ route('super-admin.investments.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
            ← Back to Investments
        </a>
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

    <!-- Companies Grid -->
    <div style="display: grid; gap: 25px;">
        @foreach($companies as $company)
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 15px;">
                            {{ substr($company->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ $company->name }}
                            </h3>
                            <div style="color: var(--light-gray); font-size: 14px;">
                                {{ $company->industry }} • Founded {{ $company->founded_date ? $company->founded_date->format('Y') : 'Recently' }}
                            </div>
                        </div>
                    </div>

                    <!-- Current Share Price -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px;">
                        <div style="text-align: center; padding: 15px; background: var(--bg-light); border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                                KSh {{ number_format($company->getCurrentSharePrice()?->share_price ?? $company->share_price ?? 0, 2) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 12px;">Current Price</div>
                        </div>
                        
                        <div style="text-align: center; padding: 15px; background: var(--bg-light); border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ number_format($company->total_shares ?? 0) }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 12px;">Total Shares</div>
                        </div>
                        
                        <div style="text-align: center; padding: 15px; background: var(--bg-light); border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: 700; color: #28a745; margin-bottom: 5px;">
                                {{ $company->investmentAllocations->sum('shares_allocated') }}
                            </div>
                            <div style="color: var(--light-gray); font-size: 12px;">Allocated Shares</div>
                        </div>
                    </div>

                    <!-- Recent Price History -->
                    @if($company->sharePrices->count() > 0)
                    <div style="margin-bottom: 20px;">
                        <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">Recent Price History</h4>
                        <div style="display: grid; gap: 8px;">
                            @foreach($company->sharePrices->take(3) as $priceHistory)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #f8f9fa; border-radius: 6px; font-size: 13px;">
                                <span style="color: var(--dark-gray);">{{ $priceHistory->effective_date->format('M j, Y') }}</span>
                                <span style="font-weight: 600; color: var(--primary-orange);">KSh {{ number_format($priceHistory->share_price, 2) }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Update Price Form -->
                <div style="margin-left: 30px; min-width: 300px;">
                    <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                        <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                            📊 Update Share Price
                        </h4>
                        
                        <form method="POST" action="{{ route('super-admin.investments.update-share-price', $company) }}">
                            @csrf
                            
                            <div style="margin-bottom: 15px;">
                                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray); font-size: 14px;">
                                    New Share Price (KSh)
                                </label>
                                <input type="number" name="share_price" step="0.01" min="0.01" required
                                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;"
                                       placeholder="Enter new price"
                                       value="{{ $company->getCurrentSharePrice()?->share_price ?? $company->share_price ?? '' }}">
                            </div>

                            <div style="margin-bottom: 15px;">
                                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray); font-size: 14px;">
                                    Effective Date
                                </label>
                                <input type="date" name="effective_date" required
                                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;"
                                       value="{{ now()->toDateString() }}">
                            </div>

                            <div style="margin-bottom: 20px;">
                                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray); font-size: 14px;">
                                    Notes (Optional)
                                </label>
                                <textarea name="notes" rows="2"
                                          style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px; resize: vertical;"
                                          placeholder="Reason for price update..."></textarea>
                            </div>

                            <button type="submit" style="width: 100%; background: var(--primary-orange); color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 14px;">
                                📈 Update Price
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($companies->count() === 0)
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 60px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 20px;">📈</div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                No Active Companies
            </h3>
            <p style="color: var(--light-gray); font-size: 16px;">
                No companies are currently available for share price management.
            </p>
        </div>
    @endif

    <!-- Pagination -->
    @if($companies->hasPages())
    <div style="margin-top: 30px; display: flex; justify-content: center;">
        {{ $companies->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
