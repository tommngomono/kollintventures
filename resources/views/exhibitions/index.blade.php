@extends('layouts.app')

@section('content')

<!-- Exhibitions Introduction -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 60px; align-items: center;">
            <div>
                <h1 style="font-size: 42px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Exhibitions
                </h1>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7; margin-bottom: 20px;">
                    Showcase your innovative projects and connect with fellow entrepreneurs, investors, and industry experts. 
                    Our exhibitions provide a platform for students and professionals to demonstrate their solutions to real-world problems.
                </p>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7;">
                    Join our community of innovators and get the opportunity to present your ideas, 
                    receive feedback, and potentially secure funding or partnerships for your projects.
                </p>
            </div>
            <div style="text-align: center;">
                <div style="width: 300px; height: 300px; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: white;">
                    <div>
                        <div style="font-size: 48px; font-weight: 700; margin-bottom: 10px;">{{ $upcomingCount }}+</div>
                        <div style="font-size: 18px;">Upcoming Events</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter & Search Section -->
<section style="padding: 40px 0; background: white; border-bottom: 1px solid var(--border-gray);">
    <div class="container">
        <!-- Filter & Search -->
        <form method="GET" style="display: flex; flex-wrap: wrap; gap: 20px; align-items: center; justify-content: center;">
            <!-- Search -->
            <div style="flex: 1; min-width: 250px; max-width: 400px;">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Search exhibitions, themes, locations..."
                    style="width: 100%; padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 20px; font-size: 14px;"
                >
            </div>

            <!-- Time Filter -->
            <select name="time" style="padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 20px; font-size: 14px;">
                <option value="">All Exhibitions</option>
                <option value="upcoming" {{ request('time') == 'upcoming' ? 'selected' : '' }}>Upcoming ({{ $upcomingCount }})</option>
                <option value="past" {{ request('time') == 'past' ? 'selected' : '' }}>Past ({{ $pastCount }})</option>
            </select>

            <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-size: 14px;">
                Filter
            </button>

            @if(request()->hasAny(['search', 'time']))
                <a href="{{ route('exhibitions.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                    Clear filters →
                </a>
            @endif
        </form>
    </div>
</section>

<!-- Exhibitions Grid -->
<section id="exhibitions" style="padding: 60px 0; background: white;">
    <div class="container">
        @if($exhibitions->count() > 0)
            <div style="display: grid; gap: 20px; margin-bottom: 60px;">
                @foreach($exhibitions as $exhibition)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; display: flex; gap: 20px; align-items: start;">
                    <!-- Exhibition Icon -->
                    <div style="flex-shrink: 0;">
                        <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 24px;">
                            🏛️
                        </div>
                    </div>

                    <!-- Exhibition Content -->
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                            <div style="flex: 1;">
                                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px; line-height: 1.3;">
                                    {{ $exhibition->name }}
                                    @if($exhibition->is_featured)
                                        <span style="background: var(--primary-orange); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; margin-left: 10px;">
                                            ⭐ Featured
                                        </span>
                                    @endif
                                </h3>
                                
                                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 15px;">
                                    {{ Str::limit($exhibition->description, 200) }}
                                </p>
                            </div>
                        </div>

                        <!-- Exhibition Details -->
                        <div style="margin-bottom: 15px;">
                            <div style="font-weight: 600; color: var(--dark-gray); font-size: 16px; margin-bottom: 2px;">Theme: {{ $exhibition->theme }}</div>
                        </div>

                        <!-- Exhibition Meta -->
                        <div style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px; color: var(--light-gray); margin-bottom: 15px;">
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📅</span>
                                <span>{{ $exhibition->formatted_date }}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📍</span>
                                <span>{{ $exhibition->location }}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>👥</span>
                                <span>{{ $exhibition->approved_participants_count }} participants</span>
                            </div>
                            @if($exhibition->max_participants)
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <span>🎯</span>
                                    <span>Max: {{ $exhibition->max_participants }}</span>
                                </div>
                            @endif
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>⏰</span>
                                <span>Apply by: {{ $exhibition->formatted_deadline }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <a href="{{ route('exhibitions.show', $exhibition) }}" 
                               style="background: var(--primary-orange); color: white; text-decoration: none; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500;">
                                View Details
                            </a>
                            
                            @if($exhibition->approved_participants_count > 0)
                                <a href="{{ route('exhibitions.projects', $exhibition) }}" 
                                   style="border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500;">
                                    View Projects
                                </a>
                            @endif

                            @if($exhibition->isRegistrationOpen())
                                <span style="background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    Registration Open
                                </span>
                            @elseif($exhibition->isUpcoming())
                                <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    Registration Closed
                                </span>
                            @else
                                <span style="background: var(--bg-light); color: var(--light-gray); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    Completed
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="display: flex; justify-content: center;">
                {{ $exhibitions->appends(request()->query())->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 80px 20px;">
                <div style="font-size: 64px; margin-bottom: 20px; opacity: 0.5;">🏛️</div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No Exhibitions Found
                </h3>
                <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 30px;">
                    @if(request()->hasAny(['search', 'time']))
                        No exhibitions match your current filters. Try adjusting your search criteria.
                    @else
                        There are currently no published exhibitions. Check back soon for upcoming events!
                    @endif
                </p>
                @if(request()->hasAny(['search', 'time']))
                    <a href="{{ route('exhibitions.index') }}" class="btn btn-primary">
                        View All Exhibitions
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 80px 0; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 32px; font-weight: 700; margin-bottom: 20px;">
            Ready to Showcase Your Innovation?
        </h2>
        <p style="font-size: 18px; margin-bottom: 40px; opacity: 0.9;">
            Join our upcoming exhibitions and present your projects to investors, mentors, and fellow entrepreneurs. 
            No account required - simply apply directly to any exhibition that interests you!
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="#exhibitions" class="btn btn-light" style="padding: 15px 30px; font-size: 16px; font-weight: 600;">
                Browse Exhibitions
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-light" style="padding: 15px 30px; font-size: 16px; font-weight: 600;">
                Learn More
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to exhibition cards
    const cards = document.querySelectorAll('[style*="background: white; border: 1px solid var(--border-gray)"]');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
});
</script>
@endpush
