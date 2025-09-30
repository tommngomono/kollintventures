@extends('layouts.app')

@section('content')
<!-- Companies Header -->
<section style="padding: 80px 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h1 style="font-size: 48px; font-weight: 700; margin-bottom: 20px;">
                Our Portfolio Companies
            </h1>
            <p style="font-size: 20px; opacity: 0.9; line-height: 1.6;">
                Discover innovative African startups that are changing the world through technology and entrepreneurship.
            </p>
        </div>
    </div>
</section>

<!-- Companies Grid -->
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if($companies->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px; margin-bottom: 60px;">
                    @foreach($companies as $company)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 16px; padding: 30px; transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.05)'">
                        <!-- Company Header -->
                        <div style="display: flex; align-items: center; margin-bottom: 20px;">
                            @if($company->logo)
                                <img src="{{ $company->logo }}" alt="{{ $company->name }}" style="width: 60px; height: 60px; border-radius: 12px; margin-right: 20px; object-fit: cover;">
                            @else
                                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 24px; margin-right: 20px;">
                                    {{ substr($company->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <h3 style="font-size: 20px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                                    {{ $company->name }}
                                </h3>
                                <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                    {{ $company->industry }}
                                </span>
                            </div>
                        </div>

                        <!-- Description -->
                        <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
                            {{ Str::limit($company->description, 120) }}
                        </p>

                        <!-- Company Details -->
                        <div style="margin-bottom: 20px;">
                            @if($company->stage)
                                <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 12px; color: var(--light-gray); margin-right: 10px;">Stage:</span>
                                    <span style="background: var(--primary-orange); color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600;">
                                        {{ ucfirst($company->stage) }}
                                    </span>
                                </div>
                            @endif
                            @if($company->founder)
                                <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 12px; color: var(--light-gray); margin-right: 10px;">Founder:</span>
                                    <span style="font-size: 12px; color: var(--dark-gray); font-weight: 500;">{{ $company->founder->name }}</span>
                                </div>
                            @endif
                            @if($company->location)
                                <div style="display: flex; align-items: center;">
                                    <span style="font-size: 12px; color: var(--light-gray); margin-right: 10px;">Location:</span>
                                    <span style="font-size: 12px; color: var(--dark-gray);">{{ $company->location }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Funding Progress -->
                        @if($company->funding_goal)
                            <div style="margin-bottom: 20px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 12px; font-weight: 600; color: var(--dark-gray);">Funding Progress</span>
                                    <span style="font-size: 12px; color: var(--light-gray);">
                                        ${{ number_format($company->funding_raised ?? 0) }} / ${{ number_format($company->funding_goal) }}
                                    </span>
                                </div>
                                <div style="width: 100%; height: 6px; background: var(--bg-light); border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; background: var(--primary-orange); width: {{ $company->funding_progress ?? 0 }}%; transition: width 0.3s;"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Action Button -->
                        <a href="{{ route('companies.show', $company) }}" class="btn btn-primary" style="width: 100%; text-align: center; padding: 12px;">
                            Learn More
                        </a>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="display: flex; justify-content: center;">
                    {{ $companies->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 80px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">🏢</div>
                    <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        No Companies Yet
                    </h3>
                    <p style="color: var(--light-gray); margin-bottom: 30px;">
                        We're working with amazing entrepreneurs to build the next generation of African startups. Check back soon!
                    </p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        Back to Home
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
