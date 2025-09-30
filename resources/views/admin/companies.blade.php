@extends('layouts.dashboard')

@section('content')
<!-- Companies -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
        </div>
    </div>
</section>

<!-- Companies List -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            @if($companies->count() > 0)
                <div style="display: grid; gap: 25px; margin-bottom: 40px;">
                    @foreach($companies as $company)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; flex: 1;">
                                @if($company->logo)
                                    <img src="{{ $company->logo }}" alt="{{ $company->name }}" style="width: 60px; height: 60px; border-radius: 12px; margin-right: 20px; object-fit: cover;">
                                @else
                                    <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 24px; margin-right: 20px;">
                                        {{ substr($company->name, 0, 1) }}
                                    </div>
                                @endif
                                <div style="flex: 1;">
                                    <h3 style="font-size: 20px; font-weight: 700; color: var(--dark-gray); margin-bottom: 8px;">
                                        {{ $company->name }}
                                    </h3>
                                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                                        <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                            {{ $company->industry }}
                                        </span>
                                        @if($company->stage)
                                            <span style="background: var(--primary-orange); color: white; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                                {{ ucfirst($company->stage) }}
                                            </span>
                                        @endif
                                        <span style="padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;
                                            @if($company->status === 'active') background: #d4edda; color: #155724;
                                            @elseif($company->status === 'inactive') background: #f8d7da; color: #721c24;
                                            @else background: #e2e3e5; color: #6c757d; @endif">
                                            {{ ucfirst($company->status) }}
                                        </span>
                                    </div>
                                    <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin-bottom: 10px;">
                                        {{ Str::limit($company->description, 120) }}
                                    </p>
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <span style="color: var(--light-gray); font-size: 14px;">
                                            <strong>Founder:</strong> {{ $company->founder->name ?? 'N/A' }}
                                        </span>
                                        <span style="color: var(--light-gray); font-size: 14px;">
                                            <strong>Created:</strong> {{ $company->created_at->format('M j, Y') }}
                                        </span>
                                        @if($company->is_public)
                                            <span style="background: #d4edda; color: #155724; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600;">
                                                Public
                                            </span>
                                        @else
                                            <span style="background: #f8d7da; color: #721c24; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600;">
                                                Private
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div style="margin-left: 20px; display: flex; gap: 10px;">
                                <a href="{{ route('admin.companies.details', $company->id) }}" 
                                   style="background: var(--primary-orange); color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500;">
                                    📊 View Details
                                </a>
                                <button onclick="openCompanyModal({{ $company->id }}, '{{ $company->name }}', '{{ $company->stage }}', '{{ $company->status }}', {{ $company->is_public ? 'true' : 'false' }}, {{ $company->total_shares }}, {{ $company->share_price }}, {{ $company->current_valuation }})" 
                                        style="background: #17a2b8; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer;">
                                    ⚙️ Manage
                                </button>
                            </div>
                        </div>

                        @if($company->funding_goal)
                            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 14px; font-weight: 600; color: var(--dark-gray);">Funding Progress</span>
                                    <span style="font-size: 14px; color: var(--light-gray);">
                                        ${{ number_format($company->funding_raised ?? 0) }} / ${{ number_format($company->funding_goal) }}
                                    </span>
                                </div>
                                <div style="width: 100%; height: 6px; background: var(--bg-light); border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; background: var(--primary-orange); width: {{ $company->funding_progress ?? 0 }}%; transition: width 0.3s;"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="display: flex; justify-content: center;">
                    {{ $companies->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 80px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">🏢</div>
                    <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        No Companies Yet
                    </h3>
                    <p style="color: var(--light-gray);">
                        Companies will appear here once entrepreneurs submit applications.
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Enhanced Company Management Modal -->
<div id="companyModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 700px; max-height: 90vh; overflow-y: auto; margin: 20px 0;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">⚙️ Manage Company</h3>
            <button onclick="closeCompanyModal()" style="background: none; border: none; font-size: 24px; color: var(--light-gray); cursor: pointer;">×</button>
        </div>

        <!-- Tab Navigation -->
        <div style="display: flex; border-bottom: 1px solid var(--border-gray); margin-bottom: 25px;">
            <button onclick="switchTab('basic')" id="basicTab" style="background: none; border: none; padding: 12px 20px; cursor: pointer; font-weight: 600; color: var(--primary-orange); border-bottom: 2px solid var(--primary-orange);">
                Basic Info
            </button>
            <button onclick="switchTab('shares')" id="sharesTab" style="background: none; border: none; padding: 12px 20px; cursor: pointer; font-weight: 500; color: var(--light-gray); border-bottom: 2px solid transparent;">
                Share Structure
            </button>
            <button onclick="switchTab('valuation')" id="valuationTab" style="background: none; border: none; padding: 12px 20px; cursor: pointer; font-weight: 500; color: var(--light-gray); border-bottom: 2px solid transparent;">
                Valuation Update
            </button>
        </div>

        <!-- Basic Info Tab -->
        <div id="basicContent" style="display: block;">
            <form id="companyForm" method="POST">
                @csrf
                @method('PUT')
                
                <div id="companyInfo" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <!-- Company info will be populated by JavaScript -->
                </div>

                <!-- Stage -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Company Stage *
                    </label>
                    <select name="stage" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                        <option value="">Select stage</option>
                        <option value="idea">Idea Stage</option>
                        <option value="implementation">Implementation</option>
                        <option value="scaling">Scaling</option>
                    </select>
                    <div style="font-size: 12px; color: var(--light-gray); margin-top: 5px;">
                        <strong>Idea:</strong> Concept stage, needs development<br>
                        <strong>Implementation:</strong> Building the product/service<br>
                        <strong>Scaling:</strong> Ready to grow and expand
                    </div>
                </div>

                <!-- Status -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Status *
                    </label>
                    <select name="status" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                        <option value="">Select status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                <!-- Public Visibility -->
                <div style="margin-bottom: 25px;">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="is_public" value="1" style="margin-right: 10px; transform: scale(1.2);">
                        <span style="font-weight: 600; color: var(--dark-gray);">Make company public</span>
                    </label>
                    <div style="font-size: 12px; color: var(--light-gray); margin-top: 5px; margin-left: 25px;">
                        Public companies appear on the portfolio page and are visible to investors
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" style="width: 100%; background: var(--primary-orange); color: white; border: none; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer;">
                    Update Company Info
                </button>
            </form>
        </div>

        <!-- Share Structure Tab -->
        <div id="sharesContent" style="display: none;">
            <div id="shareStructureInfo" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <!-- Share structure info will be populated by JavaScript -->
            </div>
            
            <form id="shareForm" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Total Shares *
                    </label>
                    <input type="number" name="total_shares" min="1000" step="100" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., 10000" required>
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        Total number of company shares (minimum 1,000)
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Available Shares for Investment *
                    </label>
                    <input type="number" name="available_shares" min="100" step="100" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., 4900" required>
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        Shares available for investor purchase (max 49% of total shares)
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Price Per Share (KSh) *
                    </label>
                    <input type="number" name="share_price" min="1" step="0.01" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., 50.00" required>
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        Price per individual share in Kenyan Shillings
                    </div>
                </div>

                <!-- Calculated Values Display -->
                <div id="shareCalculations" style="background: #e3f2fd; border-radius: 8px; padding: 15px; margin-bottom: 20px; display: none;">
                    <h5 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">📊 Calculated Values</h5>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 12px;">
                        <div>
                            <span style="color: var(--light-gray);">Total Company Valuation:</span>
                            <span id="calculatedValuation" style="color: var(--dark-gray); font-weight: 600;">KSh 0</span>
                        </div>
                        <div>
                            <span style="color: var(--light-gray);">Available Equity:</span>
                            <span id="availableEquity" style="color: var(--primary-orange); font-weight: 600;">0%</span>
                        </div>
                        <div>
                            <span style="color: var(--light-gray);">Max Investment Value:</span>
                            <span id="maxInvestmentValue" style="color: var(--dark-gray); font-weight: 600;">KSh 0</span>
                        </div>
                        <div>
                            <span style="color: var(--light-gray);">Formula:</span>
                            <span style="color: var(--light-gray); font-size: 10px;">Total Shares × Price = Valuation</span>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Supporting Document
                    </label>
                    <input type="file" name="supporting_document" accept=".pdf,.doc,.docx" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        Upload supporting document for share structure changes (PDF, DOC, DOCX - Max 10MB)
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Notes
                    </label>
                    <textarea name="notes" rows="3" 
                              style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                              placeholder="Reason for share structure changes..."></textarea>
                </div>

                <button type="submit" style="width: 100%; background: #17a2b8; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer;">
                    Update Share Structure
                </button>
            </form>
        </div>

        <!-- Valuation Update Tab -->
        <div id="valuationContent" style="display: none;">
            <div id="valuationInfo" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <!-- Valuation info will be populated by JavaScript -->
            </div>
            
            <form id="valuationForm" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        New Company Valuation (KSh) *
                    </label>
                    <input type="number" name="valuation_amount" min="1000" step="1000" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., 5000000" required>
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        Total company valuation in Kenyan Shillings
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Supporting Document *
                    </label>
                    <input type="file" name="supporting_document" accept=".pdf,.doc,.docx" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;" required>
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        Upload valuation report, financial statements, or other supporting documents (PDF, DOC, DOCX - Max 10MB)
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Valuation Notes
                    </label>
                    <textarea name="valuation_notes" rows="4" 
                              style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                              placeholder="Explain the basis for this valuation, methodology used, key assumptions, etc..."></textarea>
                </div>

                <button type="submit" style="width: 100%; background: #28a745; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer;">
                    📊 Update Valuation
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function openCompanyModal(companyId, companyName, stage, status, isPublic, totalShares, sharePrice, currentValuation) {
    // Set form actions
    document.getElementById('companyForm').action = `/admin/companies/${companyId}/update-basic`;
    document.getElementById('shareForm').action = `/admin/companies/${companyId}/update-shares`;
    document.getElementById('valuationForm').action = `/admin/companies/${companyId}/update-valuation`;
    
    // Populate company info
    document.getElementById('companyInfo').innerHTML = `
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
            <div><strong>Company:</strong> ${companyName}</div>
            <div><strong>Current Stage:</strong> ${stage || 'Not set'}</div>
            <div><strong>Status:</strong> ${status || 'Not set'}</div>
            <div><strong>Visibility:</strong> ${isPublic ? 'Public' : 'Private'}</div>
        </div>
    `;
    
    // Populate share structure info
    document.getElementById('shareStructureInfo').innerHTML = `
        <h5 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Current Share Structure</h5>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
            <div><strong>Total Shares:</strong> ${totalShares ? Number(totalShares).toLocaleString() : 'Not set'}</div>
            <div><strong>Share Price:</strong> ${sharePrice ? 'KSh ' + Number(sharePrice).toLocaleString() : 'Not set'}</div>
            <div><strong>Available Shares:</strong> ${totalShares ? Number(totalShares * 0.49).toLocaleString() : 'Not set'}</div>
            <div><strong>Max Equity:</strong> 49%</div>
        </div>
    `;
    
    // Populate valuation info
    document.getElementById('valuationInfo').innerHTML = `
        <h5 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Current Valuation</h5>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
            <div><strong>Company Valuation:</strong> ${currentValuation ? 'KSh ' + Number(currentValuation).toLocaleString() : 'Not set'}</div>
            <div><strong>Share Price:</strong> ${sharePrice ? 'KSh ' + Number(sharePrice).toLocaleString() : 'Calculated automatically'}</div>
            <div><strong>Total Shares:</strong> ${totalShares ? Number(totalShares).toLocaleString() : 'Not set'}</div>
            <div><strong>Formula:</strong> Valuation ÷ Total Shares = Share Price</div>
        </div>
    `;
    
    // Set form values
    document.querySelector('select[name="stage"]').value = stage || '';
    document.querySelector('select[name="status"]').value = status || '';
    document.querySelector('input[name="is_public"]').checked = isPublic;
    document.querySelector('input[name="total_shares"]').value = totalShares || '';
    document.querySelector('input[name="available_shares"]').value = totalShares ? Math.floor(totalShares * 0.49) : '';
    document.querySelector('input[name="share_price"]').value = sharePrice || '';
    document.querySelector('input[name="valuation_amount"]').value = currentValuation || '';
    
    // Reset to first tab
    switchTab('basic');
    
    document.getElementById('companyModal').style.display = 'block';
}

function switchTab(tabName) {
    // Hide all content
    document.getElementById('basicContent').style.display = 'none';
    document.getElementById('sharesContent').style.display = 'none';
    document.getElementById('valuationContent').style.display = 'none';
    
    // Reset all tab styles
    document.getElementById('basicTab').style.color = 'var(--light-gray)';
    document.getElementById('basicTab').style.borderBottom = '2px solid transparent';
    document.getElementById('sharesTab').style.color = 'var(--light-gray)';
    document.getElementById('sharesTab').style.borderBottom = '2px solid transparent';
    document.getElementById('valuationTab').style.color = 'var(--light-gray)';
    document.getElementById('valuationTab').style.borderBottom = '2px solid transparent';
    
    // Show selected content and style tab
    if (tabName === 'basic') {
        document.getElementById('basicContent').style.display = 'block';
        document.getElementById('basicTab').style.color = 'var(--primary-orange)';
        document.getElementById('basicTab').style.borderBottom = '2px solid var(--primary-orange)';
    } else if (tabName === 'shares') {
        document.getElementById('sharesContent').style.display = 'block';
        document.getElementById('sharesTab').style.color = 'var(--primary-orange)';
        document.getElementById('sharesTab').style.borderBottom = '2px solid var(--primary-orange)';
    } else if (tabName === 'valuation') {
        document.getElementById('valuationContent').style.display = 'block';
        document.getElementById('valuationTab').style.color = 'var(--primary-orange)';
        document.getElementById('valuationTab').style.borderBottom = '2px solid var(--primary-orange)';
    }
}

function closeCompanyModal() {
    document.getElementById('companyModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('companyModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCompanyModal();
    }
});

// Auto-calculate available shares when total shares changes
document.querySelector('input[name="total_shares"]').addEventListener('input', function() {
    const totalShares = parseInt(this.value) || 0;
    const availableShares = Math.floor(totalShares * 0.49);
    document.querySelector('input[name="available_shares"]').value = availableShares;
    calculateShareValues();
});

// Calculate values when share price changes
document.querySelector('input[name="share_price"]').addEventListener('input', calculateShareValues);
document.querySelector('input[name="available_shares"]').addEventListener('input', calculateShareValues);

function calculateShareValues() {
    const totalShares = parseInt(document.querySelector('input[name="total_shares"]').value) || 0;
    const sharePrice = parseFloat(document.querySelector('input[name="share_price"]').value) || 0;
    const availableShares = parseInt(document.querySelector('input[name="available_shares"]').value) || 0;
    
    const calculationsDiv = document.getElementById('shareCalculations');
    
    if (totalShares > 0 && sharePrice > 0) {
        calculationsDiv.style.display = 'block';
        
        // Calculate total valuation
        const totalValuation = totalShares * sharePrice;
        document.getElementById('calculatedValuation').textContent = 'KSh ' + totalValuation.toLocaleString();
        
        // Calculate available equity percentage
        const availableEquityPercent = totalShares > 0 ? (availableShares / totalShares) * 100 : 0;
        document.getElementById('availableEquity').textContent = availableEquityPercent.toFixed(1) + '%';
        
        // Calculate max investment value
        const maxInvestmentValue = availableShares * sharePrice;
        document.getElementById('maxInvestmentValue').textContent = 'KSh ' + maxInvestmentValue.toLocaleString();
    } else {
        calculationsDiv.style.display = 'none';
    }
}
</script>
@endsection
