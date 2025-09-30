@extends('layouts.dashboard')

@section('title', 'Team Applications')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                Team Applications
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Review and manage applications from skilled personnel who want to join {{ $company->name }}
            </p>
        </div>
    </div>

    @if($teamApplications->count() > 0)
        <div style="display: grid; gap: 25px;">
            @foreach($teamApplications as $application)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
                <!-- Applicant Header -->
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center;">
                        <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 20px; margin-right: 15px;">
                            {{ substr($application->user->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 3px;">
                                {{ $application->user->name }}
                            </h3>
                            <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">
                                {{ $application->user->email }}
                            </div>
                            @if($application->user->phone)
                            <div style="color: var(--light-gray); font-size: 14px;">
                                📞 {{ $application->user->phone }}
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Status Badge -->
                    <span style="padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; 
                        @if($application->status === 'pending') background: #fff3cd; color: #856404;
                        @elseif($application->status === 'accepted') background: #d4edda; color: #155724;
                        @else background: #f8d7da; color: #721c24; @endif">
                        {{ ucfirst($application->status) }}
                    </span>
                </div>

                <!-- Applicant Details -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
                    <div>
                        <!-- Bio -->
                        @if($application->user->bio)
                        <div style="margin-bottom: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">About</h4>
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                                {{ $application->user->bio }}
                            </p>
                        </div>
                        @endif

                        <!-- Application Message -->
                        @if($application->message)
                        <div style="margin-bottom: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">Application Message</h4>
                            <div style="background: var(--bg-light); border-radius: 8px; padding: 15px;">
                                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.5; margin: 0;">
                                    {{ $application->message }}
                                </p>
                            </div>
                        </div>
                        @endif

                        <!-- Skills Offered -->
                        @if($application->skills_offered && count($application->skills_offered) > 0)
                        <div style="margin-bottom: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">Skills Offered</h4>
                            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                @foreach($application->skills_offered as $skillId)
                                    @php
                                        $skill = \App\Models\Skill::find($skillId);
                                    @endphp
                                    @if($skill)
                                        <span style="background: var(--primary-orange); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                            {{ $skill->name }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Response Message (if any) -->
                        @if($application->response_message)
                        <div style="margin-bottom: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">Your Response</h4>
                            <div style="background: #e8f4fd; border: 1px solid #bee5eb; border-radius: 8px; padding: 15px;">
                                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.5; margin: 0;">
                                    {{ $application->response_message }}
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Actions Sidebar -->
                    <div>
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Application Details</h4>
                            
                            <div style="margin-bottom: 15px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Applied</div>
                                <div style="color: var(--dark-gray); font-size: 14px; font-weight: 500;">
                                    {{ $application->created_at->format('M j, Y') }}
                                </div>
                            </div>

                            @if($application->user->city || $application->user->country)
                            <div style="margin-bottom: 15px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Location</div>
                                <div style="color: var(--dark-gray); font-size: 14px;">
                                    @if($application->user->city){{ $application->user->city }}@endif
                                    @if($application->user->city && $application->user->country), @endif
                                    @if($application->user->country){{ $application->user->country }}@endif
                                </div>
                            </div>
                            @endif

                            @if($application->status === 'pending')
                            <!-- Decision Form -->
                            <form method="POST" action="{{ route('entrepreneur.team-applications.status', $application->id) }}" style="margin-top: 20px;">
                                @csrf
                                @method('PUT')
                                
                                <div style="margin-bottom: 15px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Decision</label>
                                    <select name="status" style="width: 100%; padding: 8px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;" required>
                                        <option value="">Select decision</option>
                                        <option value="accepted">Accept</option>
                                        <option value="rejected">Decline</option>
                                    </select>
                                </div>

                                <div style="margin-bottom: 15px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">Message (Optional)</label>
                                    <textarea name="message" rows="3" style="width: 100%; padding: 8px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px; resize: vertical;" placeholder="Add a message for the applicant..."></textarea>
                                </div>

                                <button type="submit" style="width: 100%; background: var(--primary-orange); color: white; border: none; padding: 10px; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                                    Submit Decision
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="display: flex; justify-content: center; margin-top: 30px;">
            {{ $teamApplications->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div style="text-align: center; padding: 60px 20px;">
            <div style="width: 80px; height: 80px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--light-gray); font-size: 32px;">
                👥
            </div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                No Team Applications Yet
            </h3>
            <p style="color: var(--light-gray); font-size: 16px; max-width: 400px; margin: 0 auto;">
                When skilled personnel apply to join your team, their applications will appear here for you to review and respond to.
            </p>
        </div>
    @endif
</div>
@endsection
