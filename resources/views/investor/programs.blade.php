@extends('layouts.dashboard')

@section('content')
<!-- Programs -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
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

    <!-- Tabs -->
    <div style="margin-bottom: 30px;">
        <div style="border-bottom: 1px solid var(--border-gray);">
            <div style="display: flex; gap: 30px;">
                <button class="tab-btn active" onclick="showTab('aidia-talks')" style="padding: 15px 0; border: none; background: none; color: var(--primary-orange); font-weight: 600; font-size: 16px; border-bottom: 2px solid var(--primary-orange); cursor: pointer;">
                    Aidia Talks
                </button>
                <button class="tab-btn" onclick="showTab('programs')" style="padding: 15px 0; border: none; background: none; color: var(--light-gray); font-weight: 600; font-size: 16px; cursor: pointer;">
                    Other Programs
                </button>
            </div>
        </div>
    </div>

    <!-- Aidia Talks Tab -->
    <div id="aidia-talks-tab" class="tab-content">
        <div style="margin-bottom: 40px;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                <div>
                    <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        🎤 Support Aidia Talks
                    </h2>
                    <p style="color: var(--light-gray); font-size: 16px; line-height: 1.6;">
                        Aidia Talks brings field experts to speak with students about innovation, success, and real-world problems. 
                        Your investment helps us organize these awareness programs and reach more aspiring entrepreneurs across Africa.
                    </p>
                </div>
                <button onclick="showSupportModal()" style="background: var(--primary-orange); color: white; border: none; padding: 15px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; white-space: nowrap; margin-left: 20px;">
                    💰 Support Talks
                </button>
            </div>
        </div>

        @if(isset($upcomingTalks) && $upcomingTalks->count() > 0)
            <div style="display: grid; gap: 20px; margin-bottom: 40px;">
                @foreach($upcomingTalks as $talk)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; display: flex; gap: 20px; align-items: start;">
                    <!-- Speaker Avatar -->
                    <div style="flex-shrink: 0;">
                        @if($talk->host_image_url)
                            <img src="{{ $talk->host_image_url }}" alt="{{ $talk->host_name }}" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                        @else
                            <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 20px;">
                                {{ substr($talk->host_name, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <!-- Talk Content -->
                    <div style="flex: 1;">
                        <div style="margin-bottom: 15px;">
                            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                                {{ $talk->title }}
                                @if($talk->is_featured)
                                    <span style="background: var(--primary-orange); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; margin-left: 10px;">
                                        ⭐ Featured
                                    </span>
                                @endif
                            </h3>
                            
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 15px;">
                                {{ Str::limit($talk->description, 200) }}
                            </p>
                        </div>

                        <!-- Speaker Info -->
                        <div style="margin-bottom: 15px;">
                            <div style="font-weight: 600; color: var(--dark-gray); font-size: 16px; margin-bottom: 2px;">{{ $talk->host_name }}</div>
                            @if($talk->host_title || $talk->host_company)
                                <div style="color: var(--light-gray); font-size: 14px;">
                                    @if($talk->host_title){{ $talk->host_title }}@endif
                                    @if($talk->host_title && $talk->host_company) • @endif
                                    @if($talk->host_company){{ $talk->host_company }}@endif
                                </div>
                            @endif
                        </div>

                        <!-- Talk Meta -->
                        <div style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px; color: var(--light-gray); margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📅</span>
                                <span>{{ $talk->scheduled_at->format('M j, Y') }}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>⏰</span>
                                <span>{{ $talk->scheduled_at->format('g:i A') }}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📍</span>
                                <span>{{ $talk->location }}</span>
                            </div>
                            @if($talk->duration_minutes)
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <span>⏱️</span>
                                    <span>{{ $talk->formatted_duration }}</span>
                                </div>
                            @endif
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>🏷️</span>
                                <span>{{ $talk->topic }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px; text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--light-gray); font-size: 32px;">
                    🎤
                </div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    No Talks Available
                </h3>
                <p style="color: var(--light-gray); margin-bottom: 20px;">
                    There are currently no published Aidia Talks. Check back soon for upcoming events!
                </p>
                <a href="{{ route('aidia-talks.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                    View All Talks →
                </a>
            </div>
        @endif
    </div>

    <!-- Other Programs Tab -->
    <div id="programs-tab" class="tab-content" style="display: none;">
        <div style="margin-bottom: 40px;">
            <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                Other Investment Programs
            </h2>
            <p style="color: var(--light-gray); font-size: 16px; line-height: 1.6;">
                Support various Kollint Ventures initiatives that help actuate ideas and scale businesses across Africa.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
            <!-- Exhibition Program -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        Tech Exhibition Program
                    </h3>
                    <span style="background: var(--primary-orange); color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                        Annual Event
                    </span>
                </div>

                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 25px;">
                    Support our annual tech exhibition where selected projects showcase their innovations to investors, 
                    partners, and the broader tech community. Peak season is around June.
                </p>

                <div style="background: var(--bg-light); padding: 20px; border-radius: 6px; margin-bottom: 20px;">
                    <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        Your Investment Supports:
                    </h4>
                    <ul style="color: var(--light-gray); font-size: 14px; margin: 0; padding-left: 20px;">
                        <li>Venue and logistics</li>
                        <li>Marketing and promotion</li>
                        <li>Participant support</li>
                        <li>Networking events</li>
                    </ul>
                </div>

                <button onclick="showInvestmentModal('program', 'exhibition', 'Tech Exhibition Program')" 
                        class="btn btn-primary" 
                        style="width: 100%; padding: 12px; font-size: 16px;">
                    Support Exhibition
                </button>
            </div>

            <!-- Accelerator Program -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        Accelerator Program
                    </h3>
                    <span style="background: var(--primary-orange); color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                        Ongoing
                    </span>
                </div>

                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 25px;">
                    Fund our accelerator program that provides mentorship, resources, and capital to promising 
                    African startups from ideation to scaling.
                </p>

                <div style="background: var(--bg-light); padding: 20px; border-radius: 6px; margin-bottom: 20px;">
                    <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        Program Benefits:
                    </h4>
                    <ul style="color: var(--light-gray); font-size: 14px; margin: 0; padding-left: 20px;">
                        <li>3-month intensive program</li>
                        <li>Expert mentorship</li>
                        <li>Seed funding opportunities</li>
                        <li>Network access</li>
                    </ul>
                </div>

                <button onclick="showInvestmentModal('program', 'accelerator', 'Accelerator Program')" 
                        class="btn btn-primary" 
                        style="width: 100%; padding: 12px; font-size: 16px;">
                    Fund Accelerator
                </button>
            </div>

            <!-- Skills Development -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        Skills Development Initiative
                    </h3>
                    <span style="background: var(--primary-orange); color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                        Community Impact
                    </span>
                </div>

                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 25px;">
                    Support our skills development programs that train aspiring entrepreneurs and connect 
                    skilled professionals with innovative projects.
                </p>

                <div style="background: var(--bg-light); padding: 20px; border-radius: 6px; margin-bottom: 20px;">
                    <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        Initiative Impact:
                    </h4>
                    <ul style="color: var(--light-gray); font-size: 14px; margin: 0; padding-left: 20px;">
                        <li>Skills training workshops</li>
                        <li>Project matching platform</li>
                        <li>Certification programs</li>
                        <li>Community building</li>
                    </ul>
                </div>

                <button onclick="showInvestmentModal('program', 'skills', 'Skills Development Initiative')" 
                        class="btn btn-primary" 
                        style="width: 100%; padding: 12px; font-size: 16px;">
                    Support Skills Program
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Investment Modal -->
<div id="investmentModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 8px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 id="modalTitle" style="margin-bottom: 20px;">Make Investment</h3>
        
        <form method="POST" action="{{ route('investor.programs.invest', 1) }}">
            @csrf
            <input type="hidden" name="investment_type" id="investmentType">
            <input type="hidden" name="program_id" id="programId">
            <input type="hidden" name="program_name" id="programName">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Investment Amount ($)</label>
                <select name="amount" required style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                    <option value="">Select amount</option>
                    <option value="500">$500 - Bronze Sponsor</option>
                    <option value="1000">$1,000 - Silver Sponsor</option>
                    <option value="2500">$2,500 - Gold Sponsor</option>
                    <option value="5000">$5,000 - Platinum Sponsor</option>
                    <option value="custom">Custom Amount</option>
                </select>
            </div>

            <div id="customAmountDiv" style="margin-bottom: 20px; display: none;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Custom Amount ($)</label>
                <input type="number" name="custom_amount" min="100" step="50" style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Payment Method</label>
                <select name="payment_method" required style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                    <option value="">Select payment method</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="mobile_money">Mobile Money</option>
                    <option value="card">Credit/Debit Card</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Notes (Optional)</label>
                <textarea name="notes" rows="3" placeholder="Any special instructions or preferences..." style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px; resize: vertical;"></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeInvestmentModal()" style="padding: 10px 20px; border: 1px solid var(--border-gray); background: white; border-radius: 4px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                    Proceed to Payment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = 'none';
    });
    
    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.style.color = 'var(--light-gray)';
        btn.style.borderBottom = 'none';
    });
    
    // Show selected tab content
    document.getElementById(tabName + '-tab').style.display = 'block';
    
    // Add active class to selected tab button
    event.target.style.color = 'var(--primary-orange)';
    event.target.style.borderBottom = '2px solid var(--primary-orange)';
}

function showInvestmentModal(type, id, name) {
    document.getElementById('investmentType').value = type;
    document.getElementById('programId').value = id;
    document.getElementById('programName').value = name;
    document.getElementById('modalTitle').textContent = 'Invest in ' + name;
    document.getElementById('investmentModal').style.display = 'block';
}

function closeInvestmentModal() {
    document.getElementById('investmentModal').style.display = 'none';
}

// Handle custom amount selection
document.querySelector('select[name="amount"]').addEventListener('change', function() {
    const customDiv = document.getElementById('customAmountDiv');
    if (this.value === 'custom') {
        customDiv.style.display = 'block';
        document.querySelector('input[name="custom_amount"]').required = true;
    } else {
        customDiv.style.display = 'none';
        document.querySelector('input[name="custom_amount"]').required = false;
    }
});

function showSupportModal() {
    document.getElementById('supportModal').style.display = 'block';
}

function closeSupportModal() {
    document.getElementById('supportModal').style.display = 'none';
    document.getElementById('supportForm').reset();
}

// Close modal when clicking outside
document.getElementById('investmentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeInvestmentModal();
    }
});

document.getElementById('supportModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeSupportModal();
    }
});
</script>

<!-- Support Modal -->
<div id="supportModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 style="margin-bottom: 20px; color: var(--dark-gray);">💰 Support Aidia Talks</h3>
        
        <form id="supportForm" method="POST" action="{{ route('investor.programs.support-talks') }}">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Support Amount (KSh) *
                </label>
                <select name="amount" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                    <option value="">Select amount</option>
                    <option value="500">KSh 500 - Basic Support</option>
                    <option value="1000">KSh 1,000 - Standard Support</option>
                    <option value="2500">KSh 2,500 - Premium Support</option>
                    <option value="5000">KSh 5,000 - Major Supporter</option>
                    <option value="custom">Custom Amount</option>
                </select>
            </div>

            <div id="customAmountDiv" style="display: none; margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Custom Amount (KSh)
                </label>
                <input type="number" name="custom_amount" min="100" step="50"
                       style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                       placeholder="Enter custom amount (min KSh 100)">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Message (Optional)
                </label>
                <textarea name="message" rows="3"
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="Share why you're supporting Aidia Talks..."></textarea>
            </div>

            <div style="background: #e7f3ff; border: 1px solid #b3d9ff; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <div style="color: #0066cc; font-size: 12px; line-height: 1.5;">
                    <strong>🎤 Impact:</strong> Your support helps us bring industry experts to speak with students about innovation, entrepreneurship, and real-world problem solving. Every contribution makes a difference in inspiring the next generation of African entrepreneurs.
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeSupportModal()" 
                        style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    Cancel
                </button>
                <button type="submit" 
                        style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    💰 Support Now
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
