@extends('layouts.dashboard')

@section('content')
<!-- Applications -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
        </div>
    </div>
</section>

<!-- Applications List -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            @if($applications->count() > 0)
                <div style="display: grid; gap: 25px; margin-bottom: 40px;">
                    @foreach($applications as $application)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 15px;">
                                        {{ substr($application->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                            {{ $application->user->name }}
                                        </h3>
                                        <p style="color: var(--light-gray); font-size: 14px; margin: 0;">
                                            {{ $application->user->email }}
                                        </p>
                                    </div>
                                </div>
                                
                                @if($application->company)
                                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                                        <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                                            {{ $application->company->name }}
                                        </h4>
                                        <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 8px;">
                                            <strong>Industry:</strong> {{ $application->company->industry }}
                                        </p>
                                        @if($application->company->stage)
                                            <p style="color: var(--light-gray); font-size: 14px; margin: 0;">
                                                <strong>Current Stage:</strong> {{ ucfirst($application->company->stage) }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                                
                                <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 10px;">
                                    <strong>Applied:</strong> {{ $application->created_at->format('M j, Y \a\t g:i A') }}
                                </p>
                            </div>
                            
                            <div style="margin-left: 20px; text-align: right;">
                                <span style="padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; 
                                    @if($application->status === 'pending') background: #fff3cd; color: #856404;
                                    @elseif($application->status === 'approved') background: #d4edda; color: #155724;
                                    @else background: #f8d7da; color: #721c24; @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                                
                                    @if($application->status === 'pending')
                                        <a href="{{ route('admin.applications.show', $application->id) }}" 
                                           class="btn btn-primary" style="padding: 8px 16px; font-size: 14px; text-decoration: none;">
                                            Review
                                        </a>
                                    @else
                                        <a href="{{ route('admin.applications.show', $application->id) }}" 
                                           class="btn btn-outline-primary" style="padding: 8px 16px; font-size: 14px; text-decoration: none;">
                                            View Details
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                <!-- Pagination -->
                <div style="display: flex; justify-content: center;">
                    {{ $applications->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 80px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">📋</div>
                    <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        No Applications Yet
                    </h3>
                    <p style="color: var(--light-gray);">
                        Applications from entrepreneurs will appear here for review.
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Review Modal -->
<div id="reviewModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">Review Application</h3>
            <button onclick="closeReviewModal()" style="background: none; border: none; font-size: 24px; color: var(--light-gray); cursor: pointer;">×</button>
        </div>

        <form id="reviewForm" method="POST">
            @csrf
            @method('PUT')
            
            <div id="applicationInfo" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <!-- Application info will be populated by JavaScript -->
            </div>

            <!-- Status -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Decision *
                </label>
                <select name="status" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                    <option value="">Select decision</option>
                    <option value="approved">Approve</option>
                    <option value="rejected">Reject</option>
                    <option value="pending">Keep Pending</option>
                </select>
            </div>

            <!-- Stage (shown only for approval) -->
            <div id="stageDiv" style="margin-bottom: 20px; display: none;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Company Stage
                </label>
                <select name="stage" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                    <option value="">Select stage</option>
                    <option value="idea">Idea Stage</option>
                    <option value="implementation">Implementation</option>
                    <option value="scaling">Scaling</option>
                </select>
            </div>

            <!-- Feedback -->
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Feedback (Optional)
                </label>
                <textarea name="feedback" rows="4" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;" placeholder="Provide feedback to the entrepreneur..."></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Update Application
            </button>
        </form>
    </div>
</div>

<script>
function openReviewModal(applicationId, userName, companyName) {
    document.getElementById('reviewForm').action = `/admin/applications/${applicationId}`;
    document.getElementById('applicationInfo').innerHTML = `
        <div><strong>Entrepreneur:</strong> ${userName}</div>
        ${companyName ? `<div><strong>Company:</strong> ${companyName}</div>` : ''}
    `;
    document.getElementById('reviewModal').style.display = 'flex';
}

function closeReviewModal() {
    document.getElementById('reviewModal').style.display = 'none';
}

// Show/hide stage selection based on status
document.querySelector('select[name="status"]').addEventListener('change', function() {
    const stageDiv = document.getElementById('stageDiv');
    if (this.value === 'approved') {
        stageDiv.style.display = 'block';
        document.querySelector('select[name="stage"]').required = true;
    } else {
        stageDiv.style.display = 'none';
        document.querySelector('select[name="stage"]').required = false;
    }
});

// Close modal when clicking outside
document.getElementById('reviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReviewModal();
    }
});
</script>
@endsection
