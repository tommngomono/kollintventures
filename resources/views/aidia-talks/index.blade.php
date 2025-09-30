@extends('layouts.app')

@section('content')

<!-- Aidia Talks Introduction -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 60px; align-items: center;">
            <div>
                <h1 style="font-size: 42px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Aidia Talks
                </h1>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7; margin-bottom: 20px;">
                    Learn from industry experts and successful entrepreneurs who are shaping Africa's innovation landscape. 
                    Our awareness programs help students and aspiring entrepreneurs understand their role in building the future.
                </p>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7;">
                    Join conversations about real-world problems, innovative solutions, and the entrepreneurial mindset 
                    needed to drive meaningful change across the continent.
                </p>
            </div>
            <div style="text-align: center; display: none;" class="stats-circle">
                <div style="width: 300px; height: 300px; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: white;">
                    <div>
                        <div style="font-size: 48px; font-weight: 700; margin-bottom: 10px;">50+</div>
                        <div style="font-size: 18px;">Expert Speakers</div>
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
                    placeholder="Search talks, speakers, topics..."
                    style="width: 100%; padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 20px; font-size: 14px;"
                >
            </div>

            <!-- Time Filter -->
            <select name="time" style="padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 20px; font-size: 14px;">
                <option value="">All Talks</option>
                <option value="upcoming" {{ request('time') == 'upcoming' ? 'selected' : '' }}>
                    Upcoming ({{ $upcomingCount }})
                </option>
                <option value="past" {{ request('time') == 'past' ? 'selected' : '' }}>
                    Past Talks ({{ $pastCount }})
                </option>
            </select>

            <!-- Type Filter -->
            <select name="type" style="padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 20px; font-size: 14px;">
                <option value="">All Types</option>
                <option value="in_person" {{ request('type') == 'in_person' ? 'selected' : '' }}>In Person</option>
                <option value="virtual" {{ request('type') == 'virtual' ? 'selected' : '' }}>Virtual</option>
                <option value="hybrid" {{ request('type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
            </select>

            <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-size: 14px;">
                Filter
            </button>

            @if(request()->hasAny(['search', 'time', 'type']))
                <a href="{{ route('aidia-talks.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                    Clear filters →
                </a>
            @endif
        </form>
    </div>
</section>


<!-- Talks Grid -->
<section style="padding: 60px 0; background: white;">
    <div class="container">
        @if($talks->count() > 0)
            <div style="display: grid; gap: 20px; margin-bottom: 60px;">
                @foreach($talks as $talk)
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
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                            <div style="flex: 1;">
                                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px; line-height: 1.3;">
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
                        <div style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px; color: var(--light-gray);">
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

            <!-- Pagination -->
            <div style="display: flex; justify-content: center;">
                {{ $talks->appends(request()->query())->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div style="text-align: center; padding: 80px 20px;">
                <div style="width: 120px; height: 120px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; font-size: 48px;">
                    🎤
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No Talks Found
                </h3>
                <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 30px; max-width: 400px; margin-left: auto; margin-right: auto;">
                    @if(request()->hasAny(['search', 'time', 'type']))
                        No talks match your current filters. Try adjusting your search criteria.
                    @else
                        We're planning exciting Aidia Talks with industry experts. Check back soon!
                    @endif
                </p>
                @if(request()->hasAny(['search', 'time', 'type']))
                    <a href="{{ route('aidia-talks.index') }}" class="btn btn-primary">
                        View All Talks
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 80px 0; background: var(--primary-orange); color: white;">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <h2 style="font-size: 36px; font-weight: 700; margin-bottom: 20px;">
                Want to Share Your Expertise?
            </h2>
            <p style="font-size: 18px; margin-bottom: 40px; opacity: 0.9;">
                Are you an industry expert with insights to share? We're always looking for speakers 
                who can inspire and educate our community of entrepreneurs and students.
            </p>
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('contact') }}" class="btn" style="background: white; color: var(--primary-orange); padding: 15px 30px; font-size: 16px;">
                    Become a Speaker
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn" style="background: transparent; color: white; border: 2px solid white; padding: 15px 30px; font-size: 16px;">
                        Join Our Community
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to talk cards
    const talkCards = document.querySelectorAll('[style*="transition: transform"]');
    
    talkCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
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
