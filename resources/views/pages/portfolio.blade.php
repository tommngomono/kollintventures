@extends('layouts.app')

@section('content')
<!-- Portfolio Introduction -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1000px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 60px;">
                <h1 style="font-size: 42px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Our Portfolio Companies
                </h1>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7; max-width: 700px; margin: 0 auto;">
                    Meet the innovative companies we're proud to support across Africa. These entrepreneurs are building 
                    solutions that matter, creating jobs, and driving positive change in their communities.
                </p>
            </div>
            
            <!-- Portfolio Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 40px;">
                <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">25+</div>
                    <div style="color: var(--dark-gray); font-weight: 600; font-size: 16px;">Active Companies</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">$2M+</div>
                    <div style="color: var(--dark-gray); font-weight: 600; font-size: 16px;">Total Funding</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">15+</div>
                    <div style="color: var(--dark-gray); font-weight: 600; font-size: 16px;">Countries</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 8px;">500+</div>
                    <div style="color: var(--dark-gray); font-weight: 600; font-size: 16px;">Jobs Created</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- This Year's Exhibition Projects -->
@if($exhibitionProjects && $exhibitionProjects->count() > 0)
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                {{ date('Y') }} Exhibition Projects
            </h2>
            <p style="color: var(--light-gray); font-size: 18px;">
                Featured projects selected for this year's tech exhibition
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px; margin-bottom: 40px;">
            @foreach($exhibitionProjects as $project)
            <div style="background: white; border: 2px solid var(--primary-orange); border-radius: 12px; padding: 30px; position: relative; overflow: hidden;">
                <!-- Exhibition Badge -->
                <div style="position: absolute; top: 15px; right: 15px; background: var(--primary-orange); color: white; padding: 6px 12px; border-radius: 15px; font-size: 11px; font-weight: 600;">
                    {{ date('Y') }} Exhibition
                </div>

                <!-- Project Header -->
                <div style="display: flex; align-items: center; margin-bottom: 20px;">
                    @if($project->logo)
                        <img src="{{ $project->logo }}" alt="{{ $project->name }}" style="width: 70px; height: 70px; border-radius: 12px; margin-right: 20px; object-fit: cover;">
                    @else
                        <div style="width: 70px; height: 70px; background: var(--primary-orange); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 28px; margin-right: 20px;">
                            {{ substr($project->name, 0, 1) }}
                        </div>
                    @endif
                    <div style="flex: 1;">
                        <h3 style="font-size: 22px; font-weight: 700; color: var(--dark-gray); margin-bottom: 8px;">
                            {{ $project->name }}
                        </h3>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="background: var(--primary-orange); color: white; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                {{ ucfirst($project->stage) }}
                            </span>
                            <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                {{ $project->industry }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <p style="color: var(--light-gray); font-size: 15px; line-height: 1.6; margin-bottom: 25px;">
                    {{ Str::limit($project->description, 150) }}
                </p>

                <!-- Funding Progress -->
                @if($project->funding_goal)
                    <div style="margin-bottom: 25px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-size: 14px; font-weight: 600; color: var(--dark-gray);">Funding Progress</span>
                            <span style="font-size: 14px; color: var(--light-gray);">
                                ${{ number_format($project->funding_raised) }} / ${{ number_format($project->funding_goal) }}
                            </span>
                        </div>
                        <div style="width: 100%; height: 8px; background: var(--bg-light); border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; background: var(--primary-orange); width: {{ $project->funding_progress }}%; transition: width 0.3s;"></div>
                        </div>
                        <div style="text-align: right; margin-top: 5px;">
                            <span style="font-size: 12px; color: var(--primary-orange); font-weight: 600;">{{ number_format($project->funding_progress, 1) }}%</span>
                        </div>
                    </div>
                @endif

                <!-- Exhibition Date -->
                @if($project->exhibition_date)
                    <div style="background: #fff3cd; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center;">
                        <div style="font-size: 12px; color: #856404; font-weight: 600;">Exhibition Date</div>
                        <div style="font-size: 14px; color: #856404;">{{ $project->exhibition_date->format('M d, Y') }}</div>
                    </div>
                @endif

                <!-- Founder & Action -->
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                    <div style="display: flex; align-items: center;">
                        <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 16px; margin-right: 12px;">
                            {{ substr($project->founder->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--dark-gray); font-size: 15px;">{{ $project->founder->name }}</div>
                            <div style="color: var(--light-gray); font-size: 13px;">Founder & CEO</div>
                        </div>
                    </div>
                    
                    <a href="{{ route('companies.show', $project->slug) }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600;">
                        View Project
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align: center;">
            <a href="{{ route('this-year-projects') }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 12px 30px; border-radius: 6px; font-size: 16px; font-weight: 600;">
                View All Exhibition Projects
            </a>
        </div>
    </div>
</section>
@endif

<!-- Filter Section -->
<section style="padding: 40px 0; background: #f7f7f7; border-bottom: 1px solid var(--border-gray);">
    <div class="container">
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 15px;">
            <button class="filter-btn active" data-filter="all" style="padding: 8px 20px; border: 1px solid var(--border-gray); border-radius: 20px; background: var(--primary-orange); color: white; font-size: 14px; cursor: pointer;">
                All Industries
            </button>
            <button class="filter-btn" data-filter="fintech" style="padding: 8px 20px; border: 1px solid var(--border-gray); border-radius: 20px; background: white; color: var(--dark-gray); font-size: 14px; cursor: pointer;">
                Fintech
            </button>
            <button class="filter-btn" data-filter="healthtech" style="padding: 8px 20px; border: 1px solid var(--border-gray); border-radius: 20px; background: white; color: var(--dark-gray); font-size: 14px; cursor: pointer;">
                Healthtech
            </button>
            <button class="filter-btn" data-filter="edtech" style="padding: 8px 20px; border: 1px solid var(--border-gray); border-radius: 20px; background: white; color: var(--dark-gray); font-size: 14px; cursor: pointer;">
                Edtech
            </button>
            <button class="filter-btn" data-filter="agritech" style="padding: 8px 20px; border: 1px solid var(--border-gray); border-radius: 20px; background: white; color: var(--dark-gray); font-size: 14px; cursor: pointer;">
                Agritech
            </button>
            <button class="filter-btn" data-filter="logistics" style="padding: 8px 20px; border: 1px solid var(--border-gray); border-radius: 20px; background: white; color: var(--dark-gray); font-size: 14px; cursor: pointer;">
                Logistics
            </button>
        </div>
    </div>
</section>

<!-- Companies Grid -->
<section style="padding: 60px 0; background: white;">
    <div class="container">
        @if($companies->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; margin-bottom: 60px;">
                @foreach($companies as $company)
                <div class="company-card" data-industry="{{ strtolower($company->industry) }}" style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; background: white; transition: transform 0.2s, box-shadow 0.2s;">
                    <!-- Company Header -->
                    <div style="display: flex; align-items: center; margin-bottom: 20px;">
                        @if($company->logo)
                            <img src="{{ $company->logo }}" alt="{{ $company->name }}" style="width: 60px; height: 60px; border-radius: 8px; margin-right: 15px; object-fit: cover;">
                        @else
                            <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 20px; margin-right: 15px;">
                                {{ substr($company->name, 0, 1) }}
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ $company->name }}
                            </h3>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                    {{ $company->industry }}
                                </span>
                                <span style="color: var(--light-gray); font-size: 14px;">{{ $company->location }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Company Description -->
                    <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px; font-size: 15px;">
                        {{ Str::limit($company->description, 150) }}
                    </p>

                    <!-- Company Stats -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; padding: 15px; background: var(--bg-light); border-radius: 6px;">
                        <div style="text-align: center;">
                            <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                                {{ $company->founded_date ? $company->founded_date->format('Y') : 'N/A' }}
                            </div>
                            <div style="font-size: 12px; color: var(--light-gray);">Founded</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                                {{ $company->employee_count ?? 'N/A' }}
                            </div>
                            <div style="font-size: 12px; color: var(--light-gray);">Team Size</div>
                        </div>
                    </div>

                    <!-- Founder Info -->
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 35px; height: 35px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px; margin-right: 10px;">
                                {{ substr($company->founder->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px;">{{ $company->founder->name }}</div>
                                <div style="color: var(--light-gray); font-size: 12px;">Founder</div>
                            </div>
                        </div>
                        
                        @if($company->status === 'active')
                            <span style="background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                Active
                            </span>
                        @elseif($company->status === 'graduated')
                            <span style="background: #cce5ff; color: #004085; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                                Graduated
                            </span>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('companies.show', $company->slug) }}" style="flex: 1; text-align: center; padding: 10px; background: var(--primary-orange); color: white; text-decoration: none; border-radius: 4px; font-weight: 500; font-size: 14px;">
                            View Details
                        </a>
                        @if($company->website_url)
                            <a href="{{ $company->website_url }}" target="_blank" style="padding: 10px 15px; border: 1px solid var(--border-gray); color: var(--dark-gray); text-decoration: none; border-radius: 4px; font-weight: 500; font-size: 14px;">
                                Website
                            </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="display: flex; justify-content: center;">
                {{ $companies->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div style="text-align: center; padding: 80px 20px;">
                <div style="width: 120px; height: 120px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; font-size: 48px;">
                    🚀
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Building Our Portfolio
                </h3>
                <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 30px; max-width: 400px; margin-left: auto; margin-right: auto;">
                    We're actively working with promising entrepreneurs across Africa. 
                    Check back soon to see the amazing companies we're supporting.
                </p>
                <a href="{{ route('register') }}" class="btn btn-primary">
                    Share Your Vision
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Success Stories Section -->
<section style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Success Stories
            </h2>
            <p style="font-size: 18px; color: var(--light-gray);">
                Celebrating the achievements of our portfolio companies
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
            <div style="background: white; padding: 40px; border-radius: 8px; text-align: center;">
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-orange); margin-bottom: 10px;">
                    $2M+
                </div>
                <div style="color: var(--dark-gray); font-weight: 600; margin-bottom: 5px;">Total Funding Raised</div>
                <div style="color: var(--light-gray); font-size: 14px;">By our portfolio companies</div>
            </div>

            <div style="background: white; padding: 40px; border-radius: 8px; text-align: center;">
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-orange); margin-bottom: 10px;">
                    500+
                </div>
                <div style="color: var(--dark-gray); font-weight: 600; margin-bottom: 5px;">Jobs Created</div>
                <div style="color: var(--light-gray); font-size: 14px;">Across Africa</div>
            </div>

            <div style="background: white; padding: 40px; border-radius: 8px; text-align: center;">
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-orange); margin-bottom: 10px;">
                    15+
                </div>
                <div style="color: var(--dark-gray); font-weight: 600; margin-bottom: 5px;">Countries</div>
                <div style="color: var(--light-gray); font-size: 14px;">With active companies</div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 80px 0; background: var(--primary-orange); color: white;">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <h2 style="font-size: 36px; font-weight: 700; margin-bottom: 20px;">
                Join Our Portfolio
            </h2>
            <p style="font-size: 18px; margin-bottom: 40px; opacity: 0.9;">
                Have a promising idea and the commitment to make it happen? 
                We'd love to hear from you and potentially support your journey.
            </p>
            <a href="{{ route('register') }}" class="btn" style="background: white; color: var(--primary-orange); padding: 15px 30px; font-size: 18px; font-weight: 600;">
                Share Your Vision
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const companyCards = document.querySelectorAll('.company-card');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.style.background = 'white';
                btn.style.color = 'var(--dark-gray)';
            });
            
            this.classList.add('active');
            this.style.background = 'var(--primary-orange)';
            this.style.color = 'white';
            
            // Filter companies
            companyCards.forEach(card => {
                if (filter === 'all' || card.getAttribute('data-industry') === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // Add hover effects to company cards
    companyCards.forEach(card => {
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
