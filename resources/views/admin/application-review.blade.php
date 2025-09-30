@extends('layouts.dashboard')

@section('content')
<!-- Application Review Header -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div>
                    <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                        Application Review
                    </h1>
                    <p style="color: var(--light-gray); font-size: 16px;">
                        Review and make decision on entrepreneur application
                    </p>
                </div>
                <a href="{{ route('admin.applications') }}" class="btn btn-outline-primary">
                    ← Back to Applications
                </a>
            </div>

            <!-- Application Status -->
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                <span style="padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; 
                    @if($application->status === 'pending') background: #fff3cd; color: #856404;
                    @elseif($application->status === 'approved') background: #d4edda; color: #155724;
                    @elseif($application->status === 'rejected') background: #f8d7da; color: #721c24;
                    @else background: #e2e3e5; color: #6c757d; @endif">
                    Status: {{ ucfirst($application->status) }}
                </span>
                <span style="color: var(--light-gray); font-size: 14px;">
                    Submitted: {{ $application->submitted_at ? $application->submitted_at->format('M j, Y \a\t g:i A') : 'Draft' }}
                </span>
            </div>
        </div>
    </div>
</section>

<!-- Application Details and Review Form -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
                
                <!-- Application Details Column -->
                <div>
                    <!-- Company Header -->
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 30px;">
                        <div style="display: flex; align-items: center; margin-bottom: 20px;">
                            <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 24px; margin-right: 20px;">
                                {{ substr($application->company_name, 0, 1) }}
                            </div>
                            <div>
                                <h2 style="font-size: 24px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                                    {{ $application->company_name }}
                                </h2>
                                <p style="color: var(--light-gray); font-size: 16px; margin: 0;">
                                    {{ $application->industry }} • {{ ucfirst($application->stage) }} Stage
                                </p>
                            </div>
                        </div>

                        <!-- Entrepreneur Info -->
                        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                                Entrepreneur Information
                            </h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div>
                                    <span style="color: var(--light-gray); font-size: 14px;">Name:</span>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $application->user->name }}</div>
                                </div>
                                <div>
                                    <span style="color: var(--light-gray); font-size: 14px;">Email:</span>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $application->user->email }}</div>
                                </div>
                                @if($application->user->phone)
                                <div>
                                    <span style="color: var(--light-gray); font-size: 14px;">Phone:</span>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $application->user->phone }}</div>
                                </div>
                                @endif
                                @if($application->user->country)
                                <div>
                                    <span style="color: var(--light-gray); font-size: 14px;">Location:</span>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $application->user->country }}{{ $application->user->city ? ', ' . $application->user->city : '' }}</div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Idea Description -->
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 30px;">
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                            Idea Description
                        </h3>
                        <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.7;">
                            {{ $application->idea_description }}
                        </p>
                    </div>

                    <!-- Problem Solving -->
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 30px;">
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                            Problem Solving
                        </h3>
                        <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.7;">
                            {{ $application->problem_solving }}
                        </p>
                    </div>

                    <!-- Market & Business Model -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                                Target Market
                            </h3>
                            <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.7;">
                                {{ $application->target_market }}
                            </p>
                        </div>
                        @if($application->business_model)
                        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                                Business Model
                            </h3>
                            <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.7;">
                                {{ $application->business_model }}
                            </p>
                        </div>
                        @endif
                    </div>

                    <!-- Additional Details -->
                    @if($application->competitive_advantage || $application->traction)
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                        @if($application->competitive_advantage)
                        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                                Competitive Advantage
                            </h3>
                            <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.7;">
                                {{ $application->competitive_advantage }}
                            </p>
                        </div>
                        @endif
                        @if($application->traction)
                        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                                Traction
                            </h3>
                            <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.7;">
                                {{ $application->traction }}
                            </p>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Funding Information -->
                    @if($application->funding_needed)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 30px;">
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                            Funding Requirements
                        </h3>
                        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                            <div>
                                <span style="color: var(--light-gray); font-size: 14px;">Amount Needed:</span>
                                <div style="color: var(--primary-orange); font-weight: 700; font-size: 24px;">
                                    ${{ number_format($application->funding_needed) }}
                                </div>
                            </div>
                            @if($application->funding_usage)
                            <div>
                                <span style="color: var(--light-gray); font-size: 14px;">Usage Plan:</span>
                                <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.7; margin-top: 5px;">
                                    {{ $application->funding_usage }}
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Links -->
                    @if($application->website_url || $application->demo_url)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                            Links & Resources
                        </h3>
                        <div style="display: flex; gap: 20px;">
                            @if($application->website_url)
                                <a href="{{ $application->website_url }}" target="_blank" class="btn btn-outline-primary" style="padding: 10px 20px;">
                                    Visit Website
                                </a>
                            @endif
                            @if($application->demo_url)
                                <a href="{{ $application->demo_url }}" target="_blank" class="btn btn-outline-primary" style="padding: 10px 20px;">
                                    View Demo
                                </a>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Review Actions Column -->
                <div>
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; position: sticky; top: 20px;">
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 25px;">
                            Review & Decision
                        </h3>

                        @if(session('success'))
                            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                                {{ session('error') }}
                            </div>
                        @endif

                        <!-- Current Status -->
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">Current Status</h4>
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <span style="padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; 
                                    @if($application->status === 'pending') background: #fff3cd; color: #856404;
                                    @elseif($application->status === 'approved') background: #d4edda; color: #155724;
                                    @elseif($application->status === 'rejected') background: #f8d7da; color: #721c24;
                                    @else background: #e2e3e5; color: #6c757d; @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                                @if($application->reviewed_at)
                                <div style="font-size: 12px; color: var(--light-gray);">
                                    Reviewed {{ $application->reviewed_at->format('M j, Y') }}
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: grid; gap: 10px; margin-bottom: 25px;">
                            <button onclick="showReviewModal('approved')" style="width: 100%; background: #28a745; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#218838'" onmouseout="this.style.background='#28a745'">
                                ✅ Approve Application
                            </button>
                            <button onclick="showReviewModal('rejected')" style="width: 100%; background: #dc3545; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#c82333'" onmouseout="this.style.background='#dc3545'">
                                ❌ Reject Application
                            </button>
                            <button onclick="showReviewModal('pending')" style="width: 100%; background: #ffc107; color: #000; border: none; padding: 15px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#e0a800'" onmouseout="this.style.background='#ffc107'">
                                ⏳ Keep Pending
                            </button>
                        </div>

                        <!-- Quick Info -->
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 15px;">
                            <h5 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">Application Summary</h5>
                            <div style="font-size: 12px; color: var(--light-gray); line-height: 1.5;">
                                <div><strong>Industry:</strong> {{ $application->industry }}</div>
                                <div><strong>Submitted:</strong> {{ $application->submitted_at ? $application->submitted_at->format('M j, Y') : 'Draft' }}</div>
                                @if($application->company)
                                <div><strong>Company:</strong> {{ $application->company->name }}</div>
                                @endif
                            </div>
                        </div>

                        <!-- Previous Reviews -->
                        @if($application->feedback && $application->reviewed_at)
                        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                                Previous Review
                            </h4>
                            <div style="font-size: 12px; color: var(--light-gray); margin-bottom: 8px;">
                                Reviewed: {{ $application->reviewed_at->format('M j, Y \a\t g:i A') }}
                            </div>
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; font-size: 14px; color: var(--dark-gray);">
                                {{ $application->feedback }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Review Modal -->
<div id="reviewModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto;">
        <h3 id="reviewModalTitle" style="margin-bottom: 20px; color: var(--dark-gray);">Review Application</h3>
        
        <form id="reviewForm" method="POST" action="{{ route('admin.applications.update', $application->id) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" id="reviewStatus">
            
            <!-- Company Stage (only show if approving) -->
            <div id="stageSection" style="margin-bottom: 20px; display: none;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Company Stage *
                </label>
                <select name="stage" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                    <option value="">Select stage</option>
                    <option value="idea">Idea Stage</option>
                    <option value="implementation">Implementation</option>
                    <option value="scaling">Scaling</option>
                </select>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    This will be the company's initial stage in the program
                </div>
            </div>

            <!-- Investment Configuration (only show if approving) -->
            <div id="fundingSection" style="margin-bottom: 20px; display: none;">
                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Investment Configuration
                </h4>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Shares Available for Investment (%)
                    </label>
                    <input type="number" name="investment_percentage" min="1" max="49" step="0.1" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., 20">
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        Percentage of company shares available to investors
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Minimum Investment Amount ($)
                    </label>
                    <input type="number" name="min_investment" min="100" step="100" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., 1000">
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        Minimum amount an investor can invest
                    </div>
                </div>
            </div>

            <!-- Feedback -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Feedback & Comments
                </label>
                <textarea name="feedback" rows="4" 
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="Provide feedback to the entrepreneur...">{{ $application->feedback }}</textarea>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    This feedback will be sent to the entrepreneur via email
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeReviewModal()" style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" id="reviewSubmitBtn" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    Update Decision
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showReviewModal(status) {
    const modal = document.getElementById('reviewModal');
    const title = document.getElementById('reviewModalTitle');
    const statusInput = document.getElementById('reviewStatus');
    const stageSection = document.getElementById('stageSection');
    const fundingSection = document.getElementById('fundingSection');
    const submitBtn = document.getElementById('reviewSubmitBtn');
    
    statusInput.value = status;
    
    // Update modal content based on status
    switch(status) {
        case 'approved':
            title.textContent = '✅ Approve Application';
            submitBtn.textContent = 'Approve Application';
            submitBtn.style.background = '#28a745';
            stageSection.style.display = 'block';
            fundingSection.style.display = 'block';
            break;
        case 'rejected':
            title.textContent = '❌ Reject Application';
            submitBtn.textContent = 'Reject Application';
            submitBtn.style.background = '#dc3545';
            stageSection.style.display = 'none';
            fundingSection.style.display = 'none';
            break;
        case 'pending':
            title.textContent = '⏳ Keep Pending';
            submitBtn.textContent = 'Keep Pending';
            submitBtn.style.background = '#ffc107';
            submitBtn.style.color = '#000';
            stageSection.style.display = 'none';
            fundingSection.style.display = 'none';
            break;
    }
    
    modal.style.display = 'block';
}

function closeReviewModal() {
    document.getElementById('reviewModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('reviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReviewModal();
    }
});
</script>
@endsection
