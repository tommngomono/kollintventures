@extends('layouts.dashboard')

@section('content')
<!-- Application Details -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray);">
                    Application Details
                </h1>
                <div style="display: flex; gap: 15px;">
                    <select id="statusFilter" style="padding: 8px 12px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="submitted">Submitted</option>
                    </select>
                    <select id="stageFilter" style="padding: 8px 12px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;">
                        <option value="">All Stages</option>
                        <option value="idea">Idea</option>
                        <option value="prototype">Prototype</option>
                        <option value="mvp">MVP</option>
                        <option value="revenue">Revenue</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Applications List -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if($applications->count() > 0)
                <div style="display: grid; gap: 25px; margin-bottom: 40px;">
                    @foreach($applications as $application)
                    <div class="application-card" data-status="{{ $application->status }}" data-stage="{{ $application->stage }}" style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; transition: all 0.3s;">
                        <!-- Application Header -->
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 25px;">
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 15px;">
                                        {{ substr($application->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h3 style="font-size: 20px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                                            {{ $application->company_name }}
                                        </h3>
                                        <p style="color: var(--light-gray); font-size: 14px; margin: 0;">
                                            by {{ $application->user->name }} ({{ $application->user->email }})
                                        </p>
                                    </div>
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                                    <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                        {{ $application->industry }}
                                    </span>
                                    @if($application->stage)
                                        <span style="background: var(--primary-orange); color: white; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                            {{ ucfirst($application->stage) }}
                                        </span>
                                    @endif
                                    <span style="padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;
                                        @if($application->status === 'pending') background: #fff3cd; color: #856404;
                                        @elseif($application->status === 'approved') background: #d4edda; color: #155724;
                                        @elseif($application->status === 'rejected') background: #f8d7da; color: #721c24;
                                        @else background: #e2e3e5; color: #6c757d; @endif">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div style="margin-left: 20px; text-align: right;">
                                <div style="font-size: 12px; color: var(--light-gray); margin-bottom: 5px;">
                                    Submitted: {{ $application->submitted_at ? $application->submitted_at->format('M j, Y') : 'Draft' }}
                                </div>
                                @if($application->funding_needed)
                                    <div style="font-size: 14px; font-weight: 600; color: var(--dark-gray);">
                                        ${{ number_format($application->funding_needed) }} needed
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Application Details -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 25px;">
                            <div>
                                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                                    Idea Description
                                </h4>
                                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                                    {{ Str::limit($application->idea_description, 200) }}
                                </p>
                            </div>
                            <div>
                                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                                    Problem Solving
                                </h4>
                                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                                    {{ Str::limit($application->problem_solving, 200) }}
                                </p>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 25px;">
                            <div>
                                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                                    Target Market
                                </h4>
                                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                                    {{ Str::limit($application->target_market, 150) }}
                                </p>
                            </div>
                            <div>
                                @if($application->business_model)
                                    <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                                        Business Model
                                    </h4>
                                    <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                                        {{ Str::limit($application->business_model, 150) }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Additional Details -->
                        @if($application->competitive_advantage || $application->traction)
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 25px;">
                                @if($application->competitive_advantage)
                                    <div>
                                        <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                                            Competitive Advantage
                                        </h4>
                                        <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                                            {{ Str::limit($application->competitive_advantage, 150) }}
                                        </p>
                                    </div>
                                @endif
                                @if($application->traction)
                                    <div>
                                        <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                                            Traction
                                        </h4>
                                        <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                                            {{ Str::limit($application->traction, 150) }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Links and Funding -->
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                            <div style="display: flex; gap: 15px;">
                                @if($application->website_url)
                                    <a href="{{ $application->website_url }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-size: 14px;">
                                        🌐 Website
                                    </a>
                                @endif
                                @if($application->demo_url)
                                    <a href="{{ $application->demo_url }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-size: 14px;">
                                        🎬 Demo
                                    </a>
                                @endif
                            </div>
                            @if($application->funding_needed && $application->funding_usage)
                                <div style="text-align: right;">
                                    <div style="font-size: 12px; color: var(--light-gray);">Funding Usage:</div>
                                    <div style="font-size: 14px; color: var(--dark-gray);">{{ Str::limit($application->funding_usage, 50) }}</div>
                                </div>
                            @endif
                        </div>

                        <!-- Action Button -->
                        <div style="margin-top: 20px; text-align: right;">
                            <a href="{{ route('admin.application-details.show', $application->id) }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px; text-decoration: none;">
                                View Full Details & Review
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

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
                        Applications will appear here once entrepreneurs submit them.
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>

<script>
// Filter functionality
document.getElementById('statusFilter').addEventListener('change', function() {
    filterApplications();
});

document.getElementById('stageFilter').addEventListener('change', function() {
    filterApplications();
});

function filterApplications() {
    const statusFilter = document.getElementById('statusFilter').value;
    const stageFilter = document.getElementById('stageFilter').value;
    const cards = document.querySelectorAll('.application-card');

    cards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        const cardStage = card.getAttribute('data-stage');
        
        const statusMatch = !statusFilter || cardStatus === statusFilter;
        const stageMatch = !stageFilter || cardStage === stageFilter;
        
        if (statusMatch && stageMatch) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection
