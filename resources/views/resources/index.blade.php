@extends('layouts.app')

@section('content')

<!-- Resource Hub Introduction -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 60px; align-items: center;">
            <div>
                <h1 style="font-size: 42px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Resource Hub
                </h1>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7; margin-bottom: 20px;">
                    Access essential guides, tools, and insights designed specifically for African entrepreneurs. 
                    Our curated resources help you navigate every stage of your startup journey.
                </p>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7;">
                    From ideation to scaling, find practical resources that address the unique challenges 
                    and opportunities in the African business landscape.
                </p>
            </div>
            <div style="text-align: center;" class="stats-circle">
                <div style="width: 300px; height: 300px; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: white;">
                    <div>
                        <div style="font-size: 48px; font-weight: 700; margin-bottom: 10px;">500+</div>
                        <div style="font-size: 18px;">Resources Available</div>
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
                    placeholder="Search resources..."
                    style="width: 100%; padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 20px; font-size: 14px;"
                >
            </div>

            <!-- Category Filter -->
            <select name="category" style="padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 20px; font-size: 14px;">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <!-- Type Filter -->
            <select name="type" style="padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 20px; font-size: 14px;">
                <option value="">All Types</option>
                <option value="guide" {{ request('type') == 'guide' ? 'selected' : '' }}>Guides</option>
                <option value="template" {{ request('type') == 'template' ? 'selected' : '' }}>Templates</option>
                <option value="tool" {{ request('type') == 'tool' ? 'selected' : '' }}>Tools</option>
                <option value="article" {{ request('type') == 'article' ? 'selected' : '' }}>Articles</option>
            </select>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-size: 14px;">
                Filter
            </button>

            @if(request()->hasAny(['search', 'category', 'type']))
                <a href="{{ route('resources.index') }}" style="color: var(--light-gray); text-decoration: none; font-size: 14px;">
                    Clear filters
                </a>
            @endif
        </form>
    </div>
</section>

<!-- Resources Grid -->
<section style="padding: 60px 0; background: white;">
    <div class="container">
        @if($resources->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; margin-bottom: 60px;">
                @foreach($resources as $resource)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s;">
                    <!-- Resource Image/Icon -->
                    @if($resource->featured_image)
                        <img src="{{ $resource->featured_image }}" alt="{{ $resource->title }}" style="width: 100%; height: 200px; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">
                            @if($resource->type === 'guide')
                                📚
                            @elseif($resource->type === 'template')
                                📄
                            @elseif($resource->type === 'tool')
                                🛠️
                            @else
                                📖
                            @endif
                        </div>
                    @endif

                    <div style="padding: 25px;">
                        <!-- Resource Type & Category -->
                        <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                            <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                {{ ucfirst($resource->type) }}
                            </span>
                            
                            @if($resource->category)
                                <span style="background: var(--bg-light); color: var(--light-gray); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    {{ $resource->category }}
                                </span>
                            @endif
                        </div>

                        <!-- Resource Title -->
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px; line-height: 1.3;">
                            {{ $resource->title }}
                        </h3>

                        <!-- Resource Description -->
                        <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px; font-size: 14px;">
                            {{ Str::limit($resource->description, 120) }}
                        </p>

                        <!-- Resource Details -->
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; font-size: 13px; color: var(--light-gray);">
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📅</span>
                                <span>{{ $resource->created_at->format('M j, Y') }}</span>
                            </div>
                            
                            @if($resource->reading_time)
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <span>⏱️</span>
                                    <span>{{ $resource->reading_time }} min read</span>
                                </div>
                            @endif
                            
                            @if($resource->difficulty_level)
                                <div style="display: flex; align-items: center; gap: 5px;">
                                    <span>📊</span>
                                    <span>{{ ucfirst($resource->difficulty_level) }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Action Button -->
                        <div style="text-align: center;">
                            @if($resource->external_url)
                                <a href="{{ $resource->external_url }}" target="_blank" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 14px;">
                                    Access Resource
                                </a>
                            @else
                                <a href="{{ route('resources.show', $resource->slug) }}" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 14px;">
                                    Read More
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="display: flex; justify-content: center;">
                {{ $resources->appends(request()->query())->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div style="text-align: center; padding: 80px 20px;">
                <div style="width: 120px; height: 120px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; font-size: 48px;">
                    📚
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No Resources Found
                </h3>
                <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 30px; max-width: 400px; margin-left: auto; margin-right: auto;">
                    @if(request()->hasAny(['search', 'category', 'type']))
                        No resources match your current filters. Try adjusting your search criteria.
                    @else
                        We're building a comprehensive resource library for African entrepreneurs. Check back soon!
                    @endif
                </p>
                @if(request()->hasAny(['search', 'category', 'type']))
                    <a href="{{ route('resources.index') }}" class="btn btn-primary">
                        View All Resources
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- Featured Categories -->
<section style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Resource Categories
            </h2>
            <p style="font-size: 18px; color: var(--light-gray);">
                Explore resources organized by topic to find exactly what you need
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div style="background: white; padding: 30px; border-radius: 8px; text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px;">
                    💡
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Business Planning
                </h3>
                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                    Business plans, market research, financial modeling, and strategic planning guides.
                </p>
            </div>

            <div style="background: white; padding: 30px; border-radius: 8px; text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px;">
                    💰
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Funding & Investment
                </h3>
                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                    Fundraising strategies, pitch decks, investor relations, and financial management.
                </p>
            </div>

            <div style="background: white; padding: 30px; border-radius: 8px; text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px;">
                    📈
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Marketing & Growth
                </h3>
                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                    Digital marketing, customer acquisition, branding, and growth hacking techniques.
                </p>
            </div>

            <div style="background: white; padding: 30px; border-radius: 8px; text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px;">
                    ⚖️
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Legal & Compliance
                </h3>
                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                    Business registration, contracts, intellectual property, and regulatory compliance.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 80px 0; background: var(--primary-orange); color: white;">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <h2 style="font-size: 36px; font-weight: 700; margin-bottom: 20px;">
                Need Personalized Guidance?
            </h2>
            <p style="font-size: 18px; margin-bottom: 40px; opacity: 0.9;">
                While our resources provide great starting points, sometimes you need personalized advice. 
                Join our program for one-on-one mentorship and support.
            </p>
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('register') }}" class="btn" style="background: white; color: var(--primary-orange); padding: 15px 30px; font-size: 16px;">
                    Apply to Program
                </a>
                <a href="{{ route('contact') }}" class="btn" style="background: transparent; color: white; border: 2px solid white; padding: 15px 30px; font-size: 16px;">
                    Get in Touch
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
@media (max-width: 768px) {
    .stats-circle {
        display: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to resource cards
    const resourceCards = document.querySelectorAll('[style*="transition: transform"]');
    
    resourceCards.forEach(card => {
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
