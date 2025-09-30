@extends('layouts.app')

@section('content')
<!-- Kollint Accelerator Program -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 60px; align-items: center;">
            <div>
                <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Kollint Accelerator Program
                </h2>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7; margin-bottom: 30px;">
                    Our flagship 6-month intensive program provides everything you need to build a successful startup. 
                    Unlike traditional accelerators, we focus on your commitment and potential rather than perfect pitches.
                </p>
                
                <div style="margin-bottom: 30px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        What You Get:
                    </h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Seed funding up to $50,000
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Weekly skills development workshops
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            1-on-1 mentorship with industry experts
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Access to our investor network
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Legal and business setup support
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Demo Day presentation opportunity
                        </li>
                    </ul>
                </div>

                <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 15px 30px; font-size: 16px;">
                    Apply Now
                </a>
            </div>

            <div style="background: var(--bg-light); padding: 40px; border-radius: 12px;">
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; text-align: center;">
                    Program Timeline
                </h3>
                
                <div style="position: relative;">
                    <div style="position: absolute; left: 20px; top: 0; bottom: 0; width: 2px; background: var(--primary-orange);"></div>
                    
                    <div style="margin-bottom: 30px; padding-left: 50px; position: relative;">
                        <div style="position: absolute; left: 11px; top: 5px; width: 18px; height: 18px; background: var(--primary-orange); border-radius: 50%;"></div>
                        <h4 style="font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">Month 1-2: Foundation</h4>
                        <p style="color: var(--light-gray); font-size: 14px;">Business model validation, market research, team building</p>
                    </div>
                    
                    <div style="margin-bottom: 30px; padding-left: 50px; position: relative;">
                        <div style="position: absolute; left: 11px; top: 5px; width: 18px; height: 18px; background: var(--primary-orange); border-radius: 50%;"></div>
                        <h4 style="font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">Month 3-4: Development</h4>
                        <p style="color: var(--light-gray); font-size: 14px;">Product development, MVP creation, initial testing</p>
                    </div>
                    
                    <div style="margin-bottom: 30px; padding-left: 50px; position: relative;">
                        <div style="position: absolute; left: 11px; top: 5px; width: 18px; height: 18px; background: var(--primary-orange); border-radius: 50%;"></div>
                        <h4 style="font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">Month 5-6: Growth</h4>
                        <p style="color: var(--light-gray); font-size: 14px;">Customer acquisition, scaling strategies, investor preparation</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Aidia Talks Program -->
<section style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 60px; align-items: center;">
            <div style="background: white; padding: 40px; border-radius: 12px;">
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; text-align: center;">
                    Upcoming Talks
                </h3>
                
                <div style="space-y: 20px;">
                    <div style="border-bottom: 1px solid var(--border-gray); padding-bottom: 20px; margin-bottom: 20px;">
                        <div style="color: var(--primary-orange); font-size: 14px; font-weight: 600; margin-bottom: 5px;">
                            Next Week
                        </div>
                        <h4 style="font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            "Building Fintech Solutions for Africa"
                        </h4>
                        <p style="color: var(--light-gray); font-size: 14px;">
                            Learn from successful fintech founders about the unique challenges and opportunities in African markets.
                        </p>
                    </div>
                    
                    <div style="border-bottom: 1px solid var(--border-gray); padding-bottom: 20px; margin-bottom: 20px;">
                        <div style="color: var(--primary-orange); font-size: 14px; font-weight: 600; margin-bottom: 5px;">
                            This Month
                        </div>
                        <h4 style="font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            "From Idea to IPO: An African Success Story"
                        </h4>
                        <p style="color: var(--light-gray); font-size: 14px;">
                            Inspiring journey of a Kenyan startup that went from concept to public listing.
                        </p>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="{{ route('aidia-talks.index') }}" class="btn btn-outline">View All Talks</a>
                </div>
            </div>

            <div>
                <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Aidia Talks
                </h2>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7; margin-bottom: 30px;">
                    Educational events that create awareness about innovation and entrepreneurship. 
                    We bring field experts to share their success stories, challenges, and insights with students and aspiring entrepreneurs.
                </p>
                
                <div style="margin-bottom: 30px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        What to Expect:
                    </h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Monthly expert sessions
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Interactive Q&A sessions
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Networking opportunities
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Innovation workshops
                        </li>
                        <li style="color: var(--light-gray); margin-bottom: 12px; padding-left: 25px; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--primary-orange); font-weight: 600;">✓</span>
                            Student engagement programs
                        </li>
                    </ul>
                </div>

                <a href="{{ route('aidia-talks.index') }}" class="btn btn-primary" style="padding: 15px 30px; font-size: 16px;">
                    Join Next Talk
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Mentorship Program -->
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Ongoing Support Programs
            </h2>
            <p style="font-size: 18px; color: var(--light-gray); max-width: 600px; margin: 0 auto;">
                Beyond our main programs, we offer continuous support to help you succeed
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
            <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px; text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    🎯
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Mentorship Network
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                    Connect with experienced entrepreneurs and industry experts who provide ongoing guidance and support.
                </p>
                <ul style="list-style: none; padding: 0; text-align: left;">
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        1-on-1 mentoring sessions
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        Industry-specific guidance
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        Strategic planning support
                    </li>
                </ul>
            </div>

            <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px; text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    💡
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Skills Development
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                    Continuous learning opportunities through workshops, courses, and hands-on training programs.
                </p>
                <ul style="list-style: none; padding: 0; text-align: left;">
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        Business development workshops
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        Technical skills training
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        Leadership development
                    </li>
                </ul>
            </div>

            <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px; text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    🤝
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Community Access
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                    Join a vibrant community of entrepreneurs, investors, and supporters across Africa.
                </p>
                <ul style="list-style: none; padding: 0; text-align: left;">
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        Networking events
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        Peer-to-peer learning
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 8px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">•</span>
                        Collaboration opportunities
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Application Process -->
<section style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                How to Apply
            </h2>
            <p style="font-size: 18px; color: var(--light-gray); max-width: 600px; margin: 0 auto;">
                Our application process is designed to be accessible and focused on your potential
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; max-width: 800px; margin: 0 auto;">
            <div style="text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 20px; font-weight: 700;">
                    1
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    Share Your Vision
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    Tell us about your idea, the problem you're solving, and your commitment to making it happen.
                </p>
            </div>

            <div style="text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 20px; font-weight: 700;">
                    2
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    Initial Review
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    Our team reviews your application focusing on potential impact and your dedication.
                </p>
            </div>

            <div style="text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 20px; font-weight: 700;">
                    3
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    Conversation
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    We have a relaxed conversation about your vision, goals, and how we can support you.
                </p>
            </div>

            <div style="text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 20px; font-weight: 700;">
                    4
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    Welcome Aboard
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    Join our community and start your journey with full support from day one.
                </p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 50px;">
            <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 15px 40px; font-size: 18px;">
                Start Your Application
            </a>
        </div>
    </div>
</section>
@endsection
