@extends('layouts.dashboard')

@section('page-title', 'Investment Opportunities')

@section('content')
<div style="max-width: 1200px;">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Investment Opportunities
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Discover promising African startups looking for investment
        </p>
    </div>

    <!-- Filters -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
        <form method="GET" style="display: flex; flex-wrap: wrap; gap: 20px; align-items: center;">
            <!-- Search -->
            <div style="flex: 1; min-width: 250px;">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Search companies, industries, or descriptions..."
                    style="width: 100%; padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                >
            </div>

            <!-- Industry Filter -->
            <div style="min-width: 150px;">
                <select name="industry" style="width: 100%; padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                    <option value="">All Industries</option>
                    @foreach($industries as $industry)
                        <option value="{{ $industry }}" {{ request('industry') == $industry ? 'selected' : '' }}>
                            {{ $industry }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Stage Filter -->
            <div style="min-width: 150px;">
                <select name="stage" style="width: 100%; padding: 10px 15px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                    <option value="">All Stages</option>
                    <option value="idea" {{ request('stage') == 'idea' ? 'selected' : '' }}>Idea</option>
                    <option value="prototype" {{ request('stage') == 'prototype' ? 'selected' : '' }}>Prototype</option>
                    <option value="mvp" {{ request('stage') == 'mvp' ? 'selected' : '' }}>MVP</option>
                    <option value="growth" {{ request('stage') == 'growth' ? 'selected' : '' }}>Growth</option>
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                Filter
            </button>

            @if(request()->hasAny(['search', 'industry', 'stage']))
                <a href="{{ route('investor.opportunities') }}" style="color: var(--light-gray); text-decoration: none; font-size: 14px;">
                    Clear filters
                </a>
            @endif
        </form>
    </div>

    <!-- Results Summary -->
    <div style="margin-bottom: 30px;">
        <p style="color: var(--light-gray); font-size: 14px;">
            Showing {{ $companies->count() }} of {{ $companies->total() }} opportunities
        </p>
    </div>

    <!-- Companies Grid -->
    @if($companies->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px; margin-bottom: 40px;">
            @foreach($companies as $company)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; transition: box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 4px 20px rgba(0,0,0,0.1)'" onmouseout="this.style.boxShadow='none'">
                <!-- Company Header -->
                <div style="display: flex; align-items: center; margin-bottom: 20px;">
                    @if($company->logo)
                        <img src="{{ $company->logo }}" alt="{{ $company->name }}" style="width: 60px; height: 60px; border-radius: 8px; margin-right: 15px; object-fit: cover;">
                    @else
                        <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 24px; margin-right: 15px;">
                            {{ substr($company->name, 0, 1) }}
                        </div>
                    @endif
                    <div style="flex: 1;">
                        <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            {{ $company->name }}
                        </h3>
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                            <span style="background: var(--bg-light); color: var(--primary-orange); padding: 3px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                {{ $company->industry }}
                            </span>
                            @if($company->location)
                                <span style="color: var(--light-gray); font-size: 12px;">{{ $company->location }}</span>
                            @endif
                        </div>
                        @if($company->valuation)
                            <div style="color: var(--dark-gray); font-size: 14px; font-weight: 600;">
                                Valuation: ${{ number_format($company->valuation) }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
                    {{ Str::limit($company->description, 120) }}
                </p>

                <!-- Founder Info -->
                <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                    <div style="display: flex; align-items: center;">
                        <div style="width: 35px; height: 35px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px; margin-right: 10px;">
                            {{ substr($company->founder->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px;">{{ $company->founder->name }}</div>
                            <div style="color: var(--light-gray); font-size: 12px;">Founder & CEO</div>
                        </div>
                    </div>
                    
                    <a href="{{ route('investor.companies.details', $company) }}" style="background: var(--primary-orange); color: white; text-decoration: none; padding: 8px 16px; border-radius: 4px; font-size: 13px; font-weight: 500; display: inline-block;">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="display: flex; justify-content: center;">
            {{ $companies->withQueryString()->links() }}
        </div>
    @else
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 60px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 20px;">🔍</div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                No opportunities found
            </h3>
            <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 25px;">
                @if(request()->hasAny(['search', 'industry', 'stage']))
                    Try adjusting your filters to see more results.
                @else
                    We're working with promising entrepreneurs. Check back soon for new opportunities.
                @endif
            </p>
            @if(request()->hasAny(['search', 'industry', 'stage']))
                <a href="{{ route('investor.opportunities') }}" class="btn btn-outline">
                    Clear Filters
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
