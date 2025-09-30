@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section style="background: #f7f7f7; padding: 60px 0 80px 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; min-height: 280px;">
            <!-- Left Content -->
            <div style="display: flex; flex-direction: column; justify-content: center; height: 400px;">
                <h1 style="font-size: 64px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px; line-height: 1.1;">
                    Kollint Ventures
                </h1>
                <p style="font-size: 24px; color: var(--dark-gray); line-height: 1.4; margin-bottom: 40px;">
                    Make something people want.
                </p>
                <div>
                    <a href="{{ route('register') }}" style="background: var(--primary-orange); color: white; padding: 15px 30px; text-decoration: none; border-radius: 4px; font-size: 16px; font-weight: 600;">
                        Apply to Kollint
                    </a>
                </div>
            </div>
            
            <!-- Right Image with Floating Cards -->
            <div style="position: relative;">
                <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                     alt="Kollint Ventures" 
                     style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px;">
                
                <!-- Floating Cards - Half on image, half outside -->
                <div style="position: absolute; top: 20px; left: -60px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center; min-width: 140px; z-index: 10;">
                    <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                        {{ $stats['funded_startups'] ?? '25' }}
                    </div>
                    <div style="font-size: 14px; color: var(--light-gray);">funded startups</div>
                </div>
                
                <div style="position: absolute; bottom: 60px; right: -60px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center; min-width: 140px; z-index: 10;">
                    <div style="font-size: 32px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                        ${{ number_format(($stats['combined_valuation'] ?? 50000000) / 1000000) }}M
                    </div>
                    <div style="font-size: 14px; color: var(--light-gray);">combined valuation</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- We Help Founders Section -->
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 600; color: var(--dark-gray);">
                We help <span style="color: var(--primary-orange);">founders</span> make something people want and the results speak for themselves.
            </h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
            <div style="border-left: 4px solid var(--primary-orange); padding-left: 20px;">
                <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.6;">
                    We help founders at their earliest stages regardless of their age.
                </p>
            </div>

            <div style="border-left: 4px solid var(--primary-orange); padding-left: 20px;">
                <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.6;">
                    We improve the success rate of our startups.
                </p>
            </div>

            <div style="border-left: 4px solid var(--primary-orange); padding-left: 20px;">
                <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.6;">
                    We give startups a huge fundraising advantage.
                </p>
            </div>

            <div style="border-left: 4px solid var(--primary-orange); padding-left: 20px;">
                <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.6;">
                    Our companies have a track record of becoming successful businesses.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How We Craft Success Section -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 600; color: var(--dark-gray);">
                Our formula for <span style="color: var(--primary-orange);">success</span>.
            </h2>
        </div>

        <div style="text-align: center;">
            <!-- Video Placeholder -->
            <div style="background: #ddd; width: 100%; max-width: 800px; height: 450px; margin: 0 auto; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #666; font-size: 18px;">
                Video Coming Soon
            </div>
        </div>
    </div>
</section>

<!-- Run by Startup Founders Section -->
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 600; color: var(--dark-gray);">
                Kollint is <span style="color: var(--primary-orange);">run by startup founders</span> who have built exactly what they wanted when starting and growing a startup.
            </h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 40px;">
            <!-- Card 1 -->
            <div style="background: #f7f7f7; padding: 40px; border-radius: 8px;">
                <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                     alt="The most experienced partners" 
                     style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                <div style="border-left: 4px solid var(--primary-orange); padding-left: 15px; margin-bottom: 15px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">The most experienced partners</h3>
                </div>
                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.6;">
                    Each founder is assigned a dedicated Kollint partner who has mentored hundreds of companies. They have more data on what works than anyone else in the world.
                </p>
            </div>

            <!-- Card 2 -->
            <div style="background: #f7f7f7; padding: 40px; border-radius: 8px;">
                <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                     alt="Investor network" 
                     style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                <div style="border-left: 4px solid var(--primary-orange); padding-left: 15px; margin-bottom: 15px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">Investor network</h3>
                </div>
                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.6;">
                    Kollint companies have raised millions from the best investors in Africa. Our founders have access to the Kollint investor network and our partners.
                </p>
            </div>

            <!-- Card 3 -->
            <div style="background: #f7f7f7; padding: 40px; border-radius: 8px;">
                <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                     alt="Private social network" 
                     style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                <div style="border-left: 4px solid var(--primary-orange); padding-left: 15px; margin-bottom: 15px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">Private social network only for founders</h3>
                </div>
                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.6;">
                    Kollint founders get to benefit from the collective wisdom of our alumni. They can access these alums through our private social network.
                </p>
            </div>

            <!-- Card 4 -->
            <div style="background: #f7f7f7; padding: 40px; border-radius: 8px;">
                <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                     alt="Exclusive deals" 
                     style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                <div style="border-left: 4px solid var(--primary-orange); padding-left: 15px; margin-bottom: 15px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">Exclusive deals</h3>
                </div>
                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.6;">
                    Kollint founders have access to over 1000 deals from leading software companies. Every company gets free credits or significant discounts.
                </p>
            </div>

            <!-- Card 5 -->
            <div style="background: #f7f7f7; padding: 40px; border-radius: 8px;">
                <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                     alt="The best written advice" 
                     style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                <div style="border-left: 4px solid var(--primary-orange); padding-left: 15px; margin-bottom: 15px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">The best written advice</h3>
                </div>
                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.6;">
                    Kollint founders get to benefit from our collective experience funding companies across almost 20 years. We have extensive documentation for common questions.
                </p>
            </div>

            <!-- Card 6 -->
            <div style="background: #f7f7f7; padding: 40px; border-radius: 8px;">
                <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                     alt="Networks to build your team" 
                     style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                <div style="border-left: 4px solid var(--primary-orange); padding-left: 15px; margin-bottom: 15px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">Networks to build your team</h3>
                </div>
                <p style="color: var(--dark-gray); font-size: 14px; line-height: 1.6;">
                    Through our network, we help our founders hire the small number of early engineers and other team members critical to finding product market fit.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Founders' Interests First Section -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 600; color: var(--dark-gray);">
                We put <span style="color: var(--primary-orange);">founders' interests</span> first.
            </h2>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; margin-bottom: 60px;">
            <div>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 15px; display: flex; align-items: center;">
                        <span style="color: var(--primary-orange); margin-right: 10px;">♦</span>
                        <span style="color: var(--dark-gray);">We don't take a board seat.</span>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: center;">
                        <span style="color: var(--primary-orange); margin-right: 10px;">♦</span>
                        <span style="color: var(--dark-gray);">We don't take weeks/months to decide to invest.</span>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: center;">
                        <span style="color: var(--primary-orange); margin-right: 10px;">♦</span>
                        <span style="color: var(--dark-gray);">We don't require decks, business plans, or MBAs.</span>
                    </li>
                </ul>
            </div>
            <div>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 15px; display: flex; align-items: center;">
                        <span style="color: var(--primary-orange); margin-right: 10px;">♦</span>
                        <span style="color: var(--dark-gray);">We don't demand 20% of your company.</span>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: center;">
                        <span style="color: var(--primary-orange); margin-right: 10px;">♦</span>
                        <span style="color: var(--dark-gray);">We don't charge fees.</span>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: center;">
                        <span style="color: var(--primary-orange); margin-right: 10px;">♦</span>
                        <span style="color: var(--dark-gray);">We don't tell you what to do. We only offer advice.</span>
                    </li>
                </ul>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                 alt="Founders" 
                 style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
            <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                 alt="Founders" 
                 style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
            <img src="https://www.ycombinator.com/vite/assets/garry_and_sam-BDiyZpUw.webp" 
                 alt="Founders" 
                 style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 600; color: var(--dark-gray);">
                Hear more from the community.
            </h2>
        </div>

        <div style="space-y: 40px;">
            <!-- Testimonial 1 -->
            <div style="display: flex; align-items: flex-start; gap: 20px; margin-bottom: 40px;">
                <img src="https://www.ycombinator.com/vite/assets/marc-andreessen-B6IB5XEE.jpg" 
                     alt="Marc Andreessen" 
                     style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                <div>
                    <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.6; margin-bottom: 10px; font-style: italic;">
                        "Kollint Ventures is the best program for creating top-end entrepreneurs that has ever existed."
                    </p>
                    <div style="color: var(--light-gray); font-size: 14px;">
                        <strong>Marc Andreessen</strong>, General Partner, Andreessen Horowitz
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div style="display: flex; align-items: flex-start; gap: 20px; margin-bottom: 40px;">
                <img src="https://www.ycombinator.com/vite/assets/ron-conway-DahY8Lgh.jpg" 
                     alt="Ron Conway" 
                     style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                <div>
                    <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.6; margin-bottom: 10px; font-style: italic;">
                        "Kollint Ventures is the best startup accelerator in Africa. They help their companies a lot, and the community is a huge asset for the companies that go through the program."
                    </p>
                    <div style="color: var(--light-gray); font-size: 14px;">
                        <strong>Ron Conway</strong>, Founder, SV Angel
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div style="display: flex; align-items: flex-start; gap: 20px; margin-bottom: 40px;">
                <img src="https://www.ycombinator.com/vite/assets/brian-chesky-Dok3kT1b.jpg" 
                     alt="Brian Chesky" 
                     style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                <div>
                    <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.6; margin-bottom: 10px; font-style: italic;">
                        "At Kollint, we were challenged to do things that don't scale – to start with the perfect experience for one person, then work backwards and scale it to 100 people who love us. This was the best piece of advice we've ever received."
                    </p>
                    <div style="color: var(--light-gray); font-size: 14px;">
                        <strong>Brian Chesky</strong>, Founder, Airbnb (Kollint W09)
                    </div>
                </div>
            </div>

            <!-- Testimonial 4 -->
            <div style="display: flex; align-items: flex-start; gap: 20px;">
                <img src="https://www.ycombinator.com/vite/assets/patrick-collinson-MjupD62W.jpg" 
                     alt="Patrick Collison" 
                     style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                <div>
                    <p style="color: var(--dark-gray); font-size: 16px; line-height: 1.6; margin-bottom: 10px; font-style: italic;">
                        "I doubt that Stripe would have worked without Kollint. It's that simple. Acquiring early customers, figuring out who to hire, closing deals with banks, raising money – Kollint's partners were closely involved and crucially helpful."
                    </p>
                    <div style="color: var(--light-gray); font-size: 14px;">
                        <strong>Patrick Collison</strong>, Founder, Stripe (Kollint S09)
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Companies -->
@if($featuredCompanies->count() > 0)
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Portfolio Highlights
            </h2>
            <p style="font-size: 18px; color: var(--light-gray);">
                Meet some of the innovative companies we're proud to support
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
            @foreach($featuredCompanies as $company)
            <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; background: white;">
                <div style="display: flex; align-items: center; margin-bottom: 20px;">
                    @if($company->logo)
                        <img src="{{ $company->logo }}" alt="{{ $company->name }}" style="width: 50px; height: 50px; border-radius: 8px; margin-right: 15px;">
                    @else
                        <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; margin-right: 15px;">
                            {{ substr($company->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            {{ $company->name }}
                        </h3>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ $company->industry }}</div>
                    </div>
                </div>
                <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                    {{ Str::limit($company->description, 120) }}
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: var(--light-gray); font-size: 14px;">{{ $company->location }}</span>
                    <a href="{{ route('companies.show', $company->slug) }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                        Learn more →
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('portfolio') }}" class="btn btn-outline">View All Companies</a>
        </div>
    </div>
</section>
@endif

<!-- Upcoming Aidia Talks -->
@if($upcomingTalks->count() > 0)
<section style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Upcoming Aidia Talks
            </h2>
            <p style="font-size: 18px; color: var(--light-gray);">
                Learn from industry experts and successful entrepreneurs
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
            @foreach($upcomingTalks as $talk)
            <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; background: white;">
                <div style="color: var(--primary-orange); font-size: 14px; font-weight: 600; margin-bottom: 10px;">
                    {{ $talk->scheduled_at->format('M j, Y • g:i A') }}
                </div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    {{ $talk->title }}
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                    {{ Str::limit($talk->description, 120) }}
                </p>
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center;">
                        <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; margin-right: 10px;">
                            {{ substr($talk->speaker->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px;">{{ $talk->speaker->name }}</div>
                            <div style="color: var(--light-gray); font-size: 12px;">{{ $talk->type }}</div>
                        </div>
                    </div>
                    <a href="{{ route('aidia-talks.show', $talk->slug) }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
                        Register
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('aidia-talks.index') }}" class="btn btn-outline">View All Talks</a>
        </div>
    </div>
</section>
@endif

<!-- Call to Action -->
<section style="padding: 80px 0; background: var(--primary-orange); color: white;">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <h2 style="font-size: 36px; font-weight: 700; margin-bottom: 20px;">
                Ready to Actuate Your Ideas?
            </h2>
            <p style="font-size: 18px; margin-bottom: 40px; opacity: 0.9;">
                Join the community of African entrepreneurs who are building the future. 
                We believe in promising ideas and people willing to work hard.
            </p>
            <a href="{{ route('register') }}" class="btn" style="background: white; color: var(--primary-orange); padding: 15px 30px; font-size: 18px; font-weight: 600;">
                Get Started Today
            </a>
        </div>
    </div>
</section>
@endsection
