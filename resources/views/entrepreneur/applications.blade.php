@extends('layouts.dashboard')

@section('title', 'My Applications')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                My Applications
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Track the status of your applications to Kollint Ventures
            </p>
        </div>
        <a href="{{ route('entrepreneur.application') }}" style="background: var(--primary-orange); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 500; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
            New Application
        </a>
    </div>

    @if($applications->count() > 0)
        <div style="display: grid; gap: 25px;">
            @foreach($applications as $application)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
                <!-- Application Header -->
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                    <div>
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            {{ $application->company_name }}
                        </h3>
                        <div style="color: var(--light-gray); font-size: 14px;">
                            {{ $application->industry }} • Submitted {{ $application->submitted_at ? $application->submitted_at->format('M j, Y') : $application->created_at->format('M j, Y') }}
                        </div>
                    </div>
                    
                    <!-- Status Badge -->
                    <span style="padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; 
                        @if($application->status === 'pending') background: #fff3cd; color: #856404;
                        @elseif($application->status === 'approved') background: #d4edda; color: #155724;
                        @elseif($application->status === 'rejected') background: #f8d7da; color: #721c24;
                        @else background: #e2e3e5; color: #6c757d; @endif">
                        {{ ucfirst($application->status) }}
                    </span>
                </div>

                <!-- Application Details -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
                    <div>
                        <!-- Idea Description -->
                        <div style="margin-bottom: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">Idea Description</h4>
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                                {{ Str::limit($application->idea_description, 200) }}
                            </p>
                        </div>

                        <!-- Problem Solving -->
                        <div style="margin-bottom: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">Problem Solving</h4>
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                                {{ Str::limit($application->problem_solving, 150) }}
                            </p>
                        </div>

                        <!-- Feedback (if any) -->
                        @if($application->feedback)
                        <div style="margin-bottom: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">Feedback from Review</h4>
                            <div style="background: #e8f4fd; border: 1px solid #bee5eb; border-radius: 8px; padding: 15px;">
                                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.5; margin: 0;">
                                    {{ $application->feedback }}
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Application Sidebar -->
                    <div>
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Application Details</h4>
                            
                            <div style="margin-bottom: 15px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Target Market</div>
                                <div style="color: var(--dark-gray); font-size: 14px;">
                                    {{ Str::limit($application->target_market, 50) }}
                                </div>
                            </div>

                            @if($application->funding_needed)
                            <div style="margin-bottom: 15px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Funding Needed</div>
                                <div style="color: var(--primary-orange); font-size: 16px; font-weight: 600;">
                                    ${{ number_format($application->funding_needed, 0) }}
                                </div>
                            </div>
                            @endif

                            @if($application->stage)
                            <div style="margin-bottom: 15px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Stage</div>
                                <div style="color: var(--dark-gray); font-size: 14px; font-weight: 500;">
                                    {{ ucfirst($application->stage) }}
                                </div>
                            </div>
                            @endif

                            @if($application->reviewed_at)
                            <div style="margin-bottom: 15px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Reviewed</div>
                                <div style="color: var(--dark-gray); font-size: 14px;">
                                    {{ $application->reviewed_at->format('M j, Y') }}
                                </div>
                            </div>
                            @endif

                            @if($application->website_url)
                            <div style="margin-bottom: 15px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Website</div>
                                <a href="{{ $application->website_url }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-size: 14px;">
                                    Visit Website →
                                </a>
                            </div>
                            @endif

                            @if($application->status === 'draft')
                            <div style="margin-top: 20px;">
                                <a href="{{ route('entrepreneur.application.edit') }}" style="width: 100%; background: var(--primary-orange); color: white; padding: 10px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; text-align: center; display: block; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                                    Continue Editing
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if($application->status === 'approved')
                <!-- Success Message for Approved Applications -->
                <div style="margin-top: 20px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 15px;">
                    <div style="color: #155724; font-weight: 600; margin-bottom: 5px;">🎉 Congratulations!</div>
                    <div style="color: #155724; font-size: 14px;">
                        Your application has been approved! You can now access your company dashboard and start building your venture with Kollint Ventures.
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="display: flex; justify-content: center; margin-top: 30px;">
            {{ $applications->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div style="text-align: center; padding: 60px 20px;">
            <div style="width: 80px; height: 80px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--light-gray); font-size: 32px;">
                📋
            </div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                No Applications Yet
            </h3>
            <p style="color: var(--light-gray); font-size: 16px; max-width: 400px; margin: 0 auto 20px;">
                Ready to join the Kollint Ventures accelerator program? Submit your first application and take the first step toward building your startup.
            </p>
            <a href="{{ route('entrepreneur.application') }}" style="background: var(--primary-orange); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 500; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                Submit Your First Application
            </a>
        </div>
    @endif
</div>
@endsection
