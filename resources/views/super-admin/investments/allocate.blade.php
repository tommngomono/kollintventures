@extends('layouts.dashboard')

@section('title', 'Allocate Investment')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                🎯 Allocate Investment
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Allocate {{ $investment->investor->name }}'s deposit to companies
            </p>
        </div>
        <a href="{{ route('super-admin.investments.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
            ← Back to Investments
        </a>
    </div>

    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
            {{ session('error') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
        <!-- Main Allocation Form -->
        <div>
            <!-- Investor Info -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    👤 Investor Details
                </h3>
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 24px; margin-right: 20px;">
                        {{ substr($investment->investor->name, 0, 1) }}
                    </div>
                    <div>
                        <div style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">{{ $investment->investor->name }}</div>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ $investment->investor->email }}</div>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-top: 20px;">
                    <div>
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Total Deposit</div>
                        <div style="color: var(--dark-gray); font-weight: 600; font-size: 18px;">KSh {{ number_format($investment->amount, 0) }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Remaining to Allocate</div>
                        <div style="color: #dc3545; font-weight: 600; font-size: 18px;" id="remainingAmount">KSh {{ number_format($remainingAmount, 0) }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Deposit Date</div>
                        <div style="color: var(--dark-gray); font-weight: 600;">{{ $investment->investment_date->format('M j, Y') }}</div>
                    </div>
                </div>

                @if($investment->notes)
                    <div style="margin-top: 15px; padding: 12px; background: var(--bg-light); border-radius: 6px;">
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 5px;">Investor Notes:</div>
                        <div style="color: var(--dark-gray); font-size: 14px;">{{ $investment->notes }}</div>
                    </div>
                @endif
            </div>

            <!-- Existing Allocations -->
            @if($existingAllocations->count() > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    📊 Existing Allocations
                </h3>
                @foreach($existingAllocations as $allocation)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: var(--bg-light); border-radius: 8px; margin-bottom: 10px;">
                    <div>
                        <div style="font-weight: 600; color: var(--dark-gray);">{{ $allocation->company->name }}</div>
                        <div style="color: var(--light-gray); font-size: 12px;">
                            {{ number_format($allocation->shares_allocated) }} shares @ KSh {{ number_format($allocation->share_price_at_allocation, 2) }}
                        </div>
                    </div>
                    <div style="font-weight: 600; color: var(--primary-orange);">
                        KSh {{ number_format($allocation->allocated_amount, 0) }}
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Allocation Form -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    🎯 New Allocations
                </h3>

                <form method="POST" action="{{ route('super-admin.investments.allocate.store', $investment) }}" id="allocationForm">
                    @csrf
                    
                    <div id="allocations-container">
                        <div class="allocation-row" style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 20px; margin-bottom: 15px;">
                            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 15px; align-items: end;">
                                <div>
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Company</label>
                                    <select name="allocations[0][company_id]" required style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px;" onchange="updateSharePrice(this, 0)">
                                        <option value="">Select Company</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}" data-current-price="{{ $company->getCurrentSharePrice()?->share_price ?? $company->share_price ?? 1 }}">
                                                {{ $company->name }} ({{ $company->industry }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Amount (KSh)</label>
                                    <input type="number" name="allocations[0][amount]" min="100" step="100" required 
                                           style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px;"
                                           onchange="calculateShares(0)" id="amount_0">
                                </div>
                                
                                <div>
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Share Price</label>
                                    <input type="number" name="allocations[0][share_price]" min="0.01" step="0.01" required 
                                           style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px;"
                                           onchange="calculateShares(0)" id="price_0">
                                </div>
                                
                                <div>
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Shares</label>
                                    <input type="number" name="allocations[0][shares]" min="1" required readonly
                                           style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; background: #f8f9fa;"
                                           id="shares_0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0;">
                        <button type="button" onclick="addAllocationRow()" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 600;">
                            ➕ Add Another Company
                        </button>
                        
                        <div style="color: var(--light-gray); font-size: 14px;">
                            Total Allocating: <span id="totalAllocating" style="font-weight: 600; color: var(--dark-gray);">KSh 0</span>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Allocation Notes</label>
                        <textarea name="allocation_notes" rows="3" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; resize: vertical;" placeholder="Notes about this allocation decision..."></textarea>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: flex-end;">
                        <a href="{{ route('super-admin.investments.index') }}" style="background: #6c757d; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 600;">
                            Cancel
                        </a>
                        <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            🎯 Allocate Investment
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <!-- Allocation Calculator -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    🧮 Quick Calculator
                </h4>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-size: 12px; color: var(--light-gray); margin-bottom: 5px;">Amount to Invest</label>
                    <input type="number" id="calcAmount" style="width: 100%; padding: 8px; border: 1px solid var(--border-gray); border-radius: 4px;" placeholder="Enter amount">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-size: 12px; color: var(--light-gray); margin-bottom: 5px;">Share Price</label>
                    <input type="number" id="calcPrice" step="0.01" style="width: 100%; padding: 8px; border: 1px solid var(--border-gray); border-radius: 4px;" placeholder="Price per share">
                </div>
                
                <div style="padding: 10px; background: var(--bg-light); border-radius: 6px; text-align: center;">
                    <div style="font-size: 12px; color: var(--light-gray);">Shares to Allocate</div>
                    <div id="calcResult" style="font-size: 18px; font-weight: 600; color: var(--primary-orange);">0</div>
                </div>
            </div>

            <!-- Available Companies -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 20px;">
                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    🏢 Available Companies
                </h4>
                
                <div style="max-height: 400px; overflow-y: auto;">
                    @foreach($companies->take(10) as $company)
                    <div style="padding: 10px; border-bottom: 1px solid var(--border-gray); font-size: 14px;">
                        <div style="font-weight: 600; color: var(--dark-gray);">{{ $company->name }}</div>
                        <div style="color: var(--light-gray); font-size: 12px;">
                            {{ $company->industry }} • 
                            KSh {{ number_format($company->getCurrentSharePrice()?->share_price ?? $company->share_price ?? 1, 2) }}/share
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let allocationCount = 1;
const remainingAmount = {{ $remainingAmount }};

function updateSharePrice(select, index) {
    const selectedOption = select.options[select.selectedIndex];
    const currentPrice = selectedOption.getAttribute('data-current-price');
    if (currentPrice) {
        document.getElementById('price_' + index).value = currentPrice;
        calculateShares(index);
    }
}

function calculateShares(index) {
    const amount = parseFloat(document.getElementById('amount_' + index).value) || 0;
    const price = parseFloat(document.getElementById('price_' + index).value) || 0;
    
    if (amount > 0 && price > 0) {
        const shares = Math.floor(amount / price);
        document.getElementById('shares_' + index).value = shares;
    }
    
    updateTotalAllocating();
}

function updateTotalAllocating() {
    let total = 0;
    document.querySelectorAll('input[name*="[amount]"]').forEach(input => {
        total += parseFloat(input.value) || 0;
    });
    
    document.getElementById('totalAllocating').textContent = 'KSh ' + total.toLocaleString();
    
    const remaining = remainingAmount - total;
    document.getElementById('remainingAmount').textContent = 'KSh ' + remaining.toLocaleString();
    document.getElementById('remainingAmount').style.color = remaining >= 0 ? '#28a745' : '#dc3545';
}

function addAllocationRow() {
    const container = document.getElementById('allocations-container');
    const newRow = document.createElement('div');
    newRow.className = 'allocation-row';
    newRow.style.cssText = 'border: 1px solid var(--border-gray); border-radius: 8px; padding: 20px; margin-bottom: 15px;';
    
    newRow.innerHTML = `
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 15px; align-items: end;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Company</label>
                <select name="allocations[${allocationCount}][company_id]" required style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px;" onchange="updateSharePrice(this, ${allocationCount})">
                    <option value="">Select Company</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" data-current-price="{{ $company->getCurrentSharePrice()?->share_price ?? $company->share_price ?? 1 }}">
                            {{ $company->name }} ({{ $company->industry }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Amount (KSh)</label>
                <input type="number" name="allocations[${allocationCount}][amount]" min="100" step="100" required 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px;"
                       onchange="calculateShares(${allocationCount})" id="amount_${allocationCount}">
            </div>
            
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Share Price</label>
                <input type="number" name="allocations[${allocationCount}][share_price]" min="0.01" step="0.01" required 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px;"
                       onchange="calculateShares(${allocationCount})" id="price_${allocationCount}">
            </div>
            
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Shares</label>
                <input type="number" name="allocations[${allocationCount}][shares]" min="1" required readonly
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; background: #f8f9fa;"
                       id="shares_${allocationCount}">
            </div>
            
            <div>
                <button type="button" onclick="removeAllocationRow(this)" style="background: #dc3545; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer;">
                    🗑️
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(newRow);
    allocationCount++;
}

function removeAllocationRow(button) {
    button.closest('.allocation-row').remove();
    updateTotalAllocating();
}

// Calculator functionality
document.getElementById('calcAmount').addEventListener('input', updateCalculator);
document.getElementById('calcPrice').addEventListener('input', updateCalculator);

function updateCalculator() {
    const amount = parseFloat(document.getElementById('calcAmount').value) || 0;
    const price = parseFloat(document.getElementById('calcPrice').value) || 0;
    
    if (amount > 0 && price > 0) {
        const shares = Math.floor(amount / price);
        document.getElementById('calcResult').textContent = shares.toLocaleString();
    } else {
        document.getElementById('calcResult').textContent = '0';
    }
}

// Form validation
document.getElementById('allocationForm').addEventListener('submit', function(e) {
    const total = Array.from(document.querySelectorAll('input[name*="[amount]"]'))
        .reduce((sum, input) => sum + (parseFloat(input.value) || 0), 0);
    
    if (total > remainingAmount) {
        e.preventDefault();
        alert('Total allocation amount exceeds remaining investment amount.');
    }
});
</script>
@endsection
