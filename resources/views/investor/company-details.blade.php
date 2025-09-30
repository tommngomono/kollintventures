@extends('layouts.dashboard')

@section('title', $company->name . ' - Company Details')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                {{ $company->name }}
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                {{ $company->industry }} • Founded {{ $company->founded_date ? $company->founded_date->format('Y') : 'Recently' }}
            </p>
        </div>
        <a href="{{ route('investor.opportunities') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
            ← Back to Opportunities
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Main Content -->
        <div>
            <!-- Company Overview -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 25px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Company Overview
                </h2>
                <p style="color: var(--light-gray); font-size: 16px; line-height: 1.6;">
                    {{ $company->description }}
                </p>
            </div>

            <!-- Financial Information -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 25px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Financial Performance
                </h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    @if($company->monthly_revenue)
                    <div style="text-align: center; padding: 20px; background: var(--bg-light); border-radius: 8px;">
                        <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                            ${{ number_format($company->monthly_revenue, 0) }}
                        </div>
                        <div style="color: var(--light-gray); font-size: 14px;">Monthly Revenue</div>
                    </div>
                    @endif

                    @if($company->annual_revenue)
                    <div style="text-align: center; padding: 20px; background: var(--bg-light); border-radius: 8px;">
                        <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                            ${{ number_format($company->annual_revenue, 0) }}
                        </div>
                        <div style="color: var(--light-gray); font-size: 14px;">Annual Revenue</div>
                    </div>
                    @endif

                    @if($company->revenue_growth_rate)
                    <div style="text-align: center; padding: 20px; background: var(--bg-light); border-radius: 8px;">
                        <div style="font-size: 24px; font-weight: 700; color: {{ $company->revenue_growth_rate >= 0 ? '#28a745' : '#dc3545' }}; margin-bottom: 5px;">
                            {{ $company->revenue_growth_rate > 0 ? '+' : '' }}{{ number_format($company->revenue_growth_rate, 1) }}%
                        </div>
                        <div style="color: var(--light-gray); font-size: 14px;">Growth Rate</div>
                    </div>
                    @endif
                </div>

                @if(!$company->monthly_revenue && !$company->annual_revenue)
                <p style="color: var(--light-gray); text-align: center; padding: 20px;">
                    Revenue information not yet provided by the entrepreneur.
                </p>
                @endif
            </div>

            <!-- Documents -->
            @if($company->documents->count() > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 25px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Company Documents
                </h2>
                
                @if($company->financialDocuments->count() > 0)
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">Financial Documents</h3>
                    @foreach($company->financialDocuments as $doc)
                    <div style="display: flex; align-items: center; padding: 12px; background: var(--bg-light); border-radius: 6px; margin-bottom: 8px; position: relative;">
                        <span style="color: var(--primary-orange); margin-right: 10px; font-size: 16px;">📄</span>
                        <div style="flex: 1;">
                            <div style="color: var(--dark-gray); font-weight: 500;">{{ $doc->name }}</div>
                            <div style="color: var(--light-gray); font-size: 12px;">
                                {{ $doc->formatted_file_size }} • Uploaded {{ $doc->created_at->format('M j, Y') }}
                                @if($doc->description)
                                <br>{{ $doc->description }}
                                @endif
                            </div>
                        </div>
                        
                        @if($doc->requires_action)
                            @if($doc->specific_investor_id === auth()->id() || !$doc->specific_investor_id)
                                <div style="margin-right: 10px;">
                                    @if($doc->getNextRequiredSigner() === 'investor' && $doc->specific_investor_id === auth()->id())
                                        <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            Awaiting Your Signature
                                        </span>
                                    @elseif($doc->isFullySigned())
                                        <span style="background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            ✓ Fully Signed
                                        </span>
                                    @else
                                        <span style="background: #e2e3e5; color: #6c757d; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            In Progress
                                        </span>
                                    @endif
                                </div>
                            @endif
                        @endif
                        
                        <a href="{{ $doc->file_url }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-size: 14px; font-weight: 500;">
                            Download
                        </a>
                    </div>
                    @endforeach
                </div>
                @endif

                @if($company->legalDocuments->count() > 0)
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">Legal Documents</h3>
                    @foreach($company->legalDocuments as $doc)
                    <div style="display: flex; align-items: center; padding: 12px; background: var(--bg-light); border-radius: 6px; margin-bottom: 8px; position: relative;">
                        <span style="color: var(--primary-orange); margin-right: 10px; font-size: 16px;">⚖️</span>
                        <div style="flex: 1;">
                            <div style="color: var(--dark-gray); font-weight: 500;">{{ $doc->name }}</div>
                            <div style="color: var(--light-gray); font-size: 12px;">
                                {{ $doc->formatted_file_size }} • Uploaded {{ $doc->created_at->format('M j, Y') }}
                                @if($doc->description)
                                <br>{{ $doc->description }}
                                @endif
                            </div>
                        </div>
                        
                        @if($doc->requires_action)
                            @if($doc->specific_investor_id === auth()->id() || !$doc->specific_investor_id)
                                <div style="margin-right: 10px;">
                                    @if($doc->getNextRequiredSigner() === 'investor' && $doc->specific_investor_id === auth()->id())
                                        <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            Awaiting Your Signature
                                        </span>
                                    @elseif($doc->isFullySigned())
                                        <span style="background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            ✓ Fully Signed
                                        </span>
                                    @else
                                        <span style="background: #e2e3e5; color: #6c757d; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            In Progress
                                        </span>
                                    @endif
                                </div>
                            @endif
                        @endif
                        
                        <a href="{{ $doc->file_url }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-size: 14px; font-weight: 500;">
                            Download
                        </a>
                    </div>
                    @endforeach
                </div>
                @endif

                @if($company->businessDocuments->count() > 0)
                <div>
                    <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">Business Documents</h3>
                    @foreach($company->businessDocuments as $doc)
                    <div style="display: flex; align-items: center; padding: 12px; background: var(--bg-light); border-radius: 6px; margin-bottom: 8px; position: relative;">
                        <span style="color: var(--primary-orange); margin-right: 10px; font-size: 16px;">📊</span>
                        <div style="flex: 1;">
                            <div style="color: var(--dark-gray); font-weight: 500;">{{ $doc->name }}</div>
                            <div style="color: var(--light-gray); font-size: 12px;">
                                {{ $doc->formatted_file_size }} • Uploaded {{ $doc->created_at->format('M j, Y') }}
                                @if($doc->description)
                                <br>{{ $doc->description }}
                                @endif
                            </div>
                        </div>
                        
                        @if($doc->requires_action)
                            @if($doc->specific_investor_id === auth()->id() || !$doc->specific_investor_id)
                                <div style="margin-right: 10px;">
                                    @if($doc->getNextRequiredSigner() === 'investor' && $doc->specific_investor_id === auth()->id())
                                        <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            Awaiting Your Signature
                                        </span>
                                    @elseif($doc->isFullySigned())
                                        <span style="background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            ✓ Fully Signed
                                        </span>
                                    @else
                                        <span style="background: #e2e3e5; color: #6c757d; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            In Progress
                                        </span>
                                    @endif
                                </div>
                            @endif
                        @endif
                        
                        <a href="{{ $doc->file_url }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-size: 14px; font-weight: 500;">
                            Download
                        </a>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div>
            <!-- Investment Information -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Investment Details
                </h3>
                
                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Funding Goal</div>
                    <div style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">
                        ${{ number_format($company->funding_goal ?? 0, 0) }}
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Raised So Far</div>
                    <div style="font-size: 20px; font-weight: 600; color: var(--primary-orange);">
                        ${{ number_format($company->funding_raised ?? 0, 0) }}
                    </div>
                </div>

                @if($company->investment_percentage)
                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Equity Available</div>
                    <div style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">
                        {{ number_format($company->investment_percentage, 1) }}%
                    </div>
                </div>
                @endif

                @if($company->min_investment)
                <div style="margin-bottom: 20px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Minimum Investment</div>
                    <div style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">
                        ${{ number_format($company->min_investment, 0) }}
                    </div>
                </div>
                @endif

                @php
                    $totalInvestments = $company->investments->where('investor_id', auth()->id());
                    $totalInvested = $totalInvestments->sum('amount');
                @endphp

                @if($totalInvestments->count() > 0)
                    <!-- Existing Investment Summary -->
                    <div style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 15px; margin-bottom: 15px;">
                        <div style="color: #155724; font-weight: 600; margin-bottom: 10px;">Your Investments</div>
                        <div style="font-size: 14px;">
                            <div>
                                <div style="color: #155724; opacity: 0.8; font-size: 12px;">Total Invested</div>
                                <div style="color: #155724; font-weight: 600; font-size: 18px;">KSh {{ number_format($totalInvested, 0) }}</div>
                            </div>
                            <div style="color: #155724; opacity: 0.8; font-size: 11px; margin-top: 8px;">
                                Kollint Ventures manages all equity and share allocations
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Investment Button -->
                <button onclick="showInvestmentModal()" style="width: 100%; background: var(--primary-orange); color: white; border: none; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s; margin-bottom: 15px;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                    💰 {{ $totalInvestments->count() > 0 ? 'Invest More' : 'Invest in ' . $company->name }}
                </button>
                
                <!-- Investment Information -->
                <div style="background: var(--bg-light); border-radius: 8px; padding: 15px; font-size: 12px; color: var(--light-gray);">
                    <div style="margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">Investment Information</div>
                    <div style="line-height: 1.6;">
                        <div style="margin-bottom: 5px;"><strong>Stage:</strong> {{ ucfirst($company->stage) }}</div>
                        @if($company->funding_needed)
                        <div style="margin-bottom: 5px;"><strong>Funding Goal:</strong> KSh {{ number_format($company->funding_needed) }}</div>
                        @endif
                        @if($company->funding_raised)
                        <div style="margin-bottom: 5px;"><strong>Funding Raised:</strong> KSh {{ number_format($company->funding_raised) }}</div>
                        @endif
                    </div>
                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #ddd; font-size: 11px; font-style: italic;">
                        All equity allocations are managed by Kollint Ventures
                    </div>
                </div>
            </div>

            <!-- Founder Information -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
                    Founder
                </h3>
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 18px; margin-right: 15px;">
                        {{ substr($company->founder->name, 0, 1) }}
                    </div>
                    <div>
                        <div style="font-weight: 600; color: var(--dark-gray); margin-bottom: 3px;">{{ $company->founder->name }}</div>
                        <div style="color: var(--light-gray); font-size: 14px;">Founder & CEO</div>
                    </div>
                </div>
                @if($company->founder->bio)
                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                    {{ $company->founder->bio }}
                </p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Investment Modal -->
<div id="investmentModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto; padding: 20px 0;">
    <div style="position: relative; top: auto; left: 50%; transform: translateX(-50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 500px; margin: 0 auto;">
        <h3 style="margin-bottom: 20px; color: var(--dark-gray);">💰 Invest in {{ $company->name }}</h3>
        
        <form method="POST" action="{{ route('investor.companies.invest', $company->id) }}">
            @csrf
            
            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Share Investment Details</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
                    <div>
                        <div style="color: var(--light-gray); margin-bottom: 3px;">Share Price</div>
                        <div style="color: var(--primary-orange); font-weight: 600;">{{ $company->formatted_share_price }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); margin-bottom: 3px;">Available Shares</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ number_format($company->shares_available) }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); margin-bottom: 3px;">Company Valuation</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->formatted_current_valuation }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); margin-bottom: 3px;">Remaining Equity</div>
                        <div style="color: var(--primary-orange); font-weight: 600;">{{ number_format($company->remaining_equity_percentage, 1) }}%</div>
                    </div>
                </div>
                
                @if($totalInvestments->count() > 0)
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
                    <div style="color: var(--dark-gray); font-weight: 600; margin-bottom: 8px;">Your Current Holdings</div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 12px;">
                        <div>
                            <span style="color: var(--light-gray);">Shares Owned:</span>
                            <span style="color: var(--dark-gray); font-weight: 500;">{{ number_format($totalShares) }}</span>
                        </div>
                        <div>
                            <span style="color: var(--light-gray);">Equity:</span>
                            <span style="color: var(--dark-gray); font-weight: 500;">{{ number_format($totalEquity, 2) }}%</span>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Investment Amount (KSh) *
                </label>
                <input type="number" name="amount" id="investmentAmount" min="1000" step="1000" 
                       style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                       placeholder="Enter amount (min KSh 1,000)" required>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    Minimum investment: KSh 1,000
                </div>
            </div>

            <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <div style="color: #856404; font-size: 12px; line-height: 1.5;">
                    <strong>📋 Note:</strong> Your investment will be processed by Kollint Ventures. Our team will handle all equity allocations, documentation, and legal agreements. You'll receive confirmation once your investment is approved.
                </div>
            </div>



            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Investment Notes (Optional)
                </label>
                <textarea name="notes" rows="3" 
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="Any additional notes or conditions for this investment..."></textarea>
            </div>

            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <div style="color: #856404; font-size: 12px; line-height: 1.4;">
                    <strong>⚠️ Investment Disclaimer:</strong> This investment is subject to due diligence and final agreement terms. 
                    By proceeding, you acknowledge that you understand the risks associated with startup investments.
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeInvestmentModal()" style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    💰 Submit Investment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showInvestmentModal() {
    document.getElementById('investmentModal').style.display = 'block';
}

function closeInvestmentModal() {
    document.getElementById('investmentModal').style.display = 'none';
    document.getElementById('investmentAmount').value = '';
}

// Close modal when clicking outside
document.getElementById('investmentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeInvestmentModal();
    }
});
</script>
@endsection
