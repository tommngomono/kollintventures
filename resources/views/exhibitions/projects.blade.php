@extends('layouts.app')

@section('content')

<!-- Exhibition Header -->
<section style="padding: 40px 0; background: #f7f7f7; border-bottom: 1px solid var(--border-gray);">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="margin-bottom: 20px;">
                <a href="{{ route('exhibitions.show', $exhibition) }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                    ← Back to Exhibition
                </a>
            </div>
            
            <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
                Projects at {{ $exhibition->name }}
            </h1>
            
            <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 20px;">
                {{ $exhibition->theme }} • {{ $exhibition->formatted_date }} • {{ $exhibition->location }}
            </p>
            
            <div style="background: white; padding: 15px 20px; border-radius: 8px; border: 1px solid var(--border-gray);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <span style="font-weight: 600; color: var(--dark-gray);">{{ $projects->total() }} Projects</span>
                        <span style="color: var(--light-gray); margin-left: 10px;">Approved for exhibition</span>
                    </div>
                    <div style="font-size: 14px; color: var(--light-gray);">
                        Showcasing innovation from across Africa
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section style="padding: 60px 0;">
    <div class="container">
        @if($projects->count() > 0)
            <div style="display: grid; gap: 30px; max-width: 1000px; margin: 0 auto;">
                @foreach($projects as $project)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; transition: transform 0.2s, box-shadow 0.2s;">
                    <!-- Project Header -->
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <h3 style="font-size: 22px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px; line-height: 1.3;">
                                {{ $project->project_title }}
                            </h3>
                            
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                <div style="font-weight: 500; color: var(--primary-orange);">
                                    {{ $project->participant_name }}
                                </div>
                                
                                @if($project->is_student && $project->institution_name)
                                    <div style="font-size: 14px; color: var(--light-gray);">
                                        🎓 {{ $project->institution_name }}
                                    </div>
                                @endif
                                
                                @if($project->project_category)
                                    <span style="background: var(--bg-light); color: var(--dark-gray); padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                        {{ $project->project_category }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div style="text-align: right;">
                            <div style="background: #d4edda; color: #155724; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 5px;">
                                ✓ Approved
                            </div>
                            <div style="font-size: 12px; color: var(--light-gray);">
                                {{ $project->participant_type }}
                            </div>
                        </div>
                    </div>

                    <!-- Project Description -->
                    <div style="margin-bottom: 20px;">
                        <p style="color: var(--light-gray); font-size: 15px; line-height: 1.6;">
                            {{ $project->project_description }}
                        </p>
                    </div>

                    <!-- Project Details -->
                    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 20px; font-size: 14px; color: var(--light-gray);">
                        @if($project->team_members && count($project->team_members) > 0)
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>👥</span>
                                <span>Team: {{ $project->formatted_team_members }}</span>
                            </div>
                        @else
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>👤</span>
                                <span>Solo Project</span>
                            </div>
                        @endif
                        
                        @if($project->course_of_study)
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📚</span>
                                <span>{{ $project->course_of_study }}</span>
                            </div>
                        @endif
                        
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <span>📅</span>
                            <span>Applied {{ $project->created_at->format('M j, Y') }}</span>
                        </div>
                    </div>

                    <!-- Project Links -->
                    @if($project->demo_link || $project->video_demo_link)
                    <div style="display: flex; gap: 10px; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                        @if($project->demo_link)
                            <a href="{{ $project->demo_link }}" target="_blank" rel="noopener" 
                               style="background: var(--primary-orange); color: white; text-decoration: none; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500;">
                                🔗 View Demo
                            </a>
                        @endif
                        
                        @if($project->video_demo_link)
                            <a href="{{ $project->video_demo_link }}" target="_blank" rel="noopener" 
                               style="border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500;">
                                🎥 Watch Video
                            </a>
                        @endif
                    </div>
                    @endif
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="display: flex; justify-content: center; margin-top: 60px;">
                {{ $projects->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 80px 20px;">
                <div style="font-size: 64px; margin-bottom: 20px; opacity: 0.5;">📋</div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No Projects Yet
                </h3>
                <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 30px;">
                    Projects will appear here once they are approved for the exhibition.
                </p>
                <a href="{{ route('exhibitions.show', $exhibition) }}" class="btn btn-primary">
                    Back to Exhibition
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Call to Action -->
@if($exhibition->isRegistrationOpen())
<section style="padding: 60px 0; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 15px;">
            Want to Join This Exhibition?
        </h2>
        <p style="font-size: 16px; margin-bottom: 30px; opacity: 0.9;">
            Registration is still open! Submit your project and be part of this amazing showcase.
        </p>
        <a href="{{ route('exhibitions.show', $exhibition) }}" class="btn btn-light" style="padding: 12px 24px; font-size: 16px; font-weight: 600;">
            Apply Now
        </a>
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to project cards
    const cards = document.querySelectorAll('[style*="background: white; border: 1px solid var(--border-gray); border-radius: 12px"]');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
            this.style.boxShadow = '0 15px 35px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
});
</script>
@endpush
