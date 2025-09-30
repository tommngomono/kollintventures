@extends('layouts.app')

@section('content')
<!-- Our Mission -->
<section style="padding: 80px 0; background: #f7f7f7;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 60px; align-items: center;">
            <div>
                <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Our Mission
                </h2>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7; margin-bottom: 20px;">
                    Kollint Ventures exists to bridge the gap between great ideas and successful businesses in Africa. 
                    We believe that with the right support, African entrepreneurs can solve the continent's biggest challenges 
                    while building sustainable, profitable companies.
                </p>
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.7;">
                    Unlike traditional accelerators with strict acceptance criteria, we focus on the entrepreneur's 
                    commitment and the potential impact of their idea. If you're willing to put in the work, 
                    we're here to help you succeed.
                </p>
            </div>
            <div style="text-align: center;" class="stats-circle">
                <div style="width: 300px; height: 300px; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: white;">
                    <div>
                        <div style="font-size: 48px; font-weight: 700; margin-bottom: 10px;">100+</div>
                        <div style="font-size: 18px;">Ideas Actuated</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What Makes Us Different -->
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                What Makes Us Different
            </h2>
            <p style="font-size: 18px; color: var(--light-gray); max-width: 600px; margin: 0 auto;">
                We take a more accessible approach to supporting entrepreneurs across Africa
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
            <div style="background: white; padding: 40px; border-radius: 8px; text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    🌍
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Africa-First Approach
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6;">
                    We understand the unique challenges and opportunities in African markets, 
                    and we tailor our support accordingly.
                </p>
            </div>

            <div style="background: white; padding: 40px; border-radius: 8px; text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    🤝
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Accessible Support
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6;">
                    We believe in promising ideas and committed entrepreneurs, not just perfect pitches. 
                    Our acceptance criteria focus on potential and dedication.
                </p>
            </div>

            <div style="background: white; padding: 40px; border-radius: 8px; text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    🎓
                </div>
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    Skills + Capital
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6;">
                    We provide both the skills training and capital you need, plus ongoing mentorship 
                    and community support throughout your journey.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Programs -->
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Our Programs
            </h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px;">
            <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px;">
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Kollint Accelerator
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                    Our flagship program provides 6 months of intensive support including skills training, 
                    mentorship, capital, and access to our network of investors and partners.
                </p>
                <ul style="list-style: none; padding: 0;">
                    <li style="color: var(--light-gray); margin-bottom: 10px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">✓</span>
                        Skills development workshops
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 10px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">✓</span>
                        Seed funding up to $50K
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 10px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">✓</span>
                        1-on-1 mentorship
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 10px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">✓</span>
                        Investor connections
                    </li>
                </ul>
            </div>

            <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px;">
                <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Aidia Talks
                </h3>
                <p style="color: var(--light-gray); line-height: 1.6; margin-bottom: 20px;">
                    Educational events that bring together students, entrepreneurs, and industry experts 
                    to discuss innovation, success stories, and real-world challenges.
                </p>
                <ul style="list-style: none; padding: 0;">
                    <li style="color: var(--light-gray); margin-bottom: 10px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">✓</span>
                        Monthly expert sessions
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 10px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">✓</span>
                        Student engagement programs
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 10px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">✓</span>
                        Innovation workshops
                    </li>
                    <li style="color: var(--light-gray); margin-bottom: 10px; padding-left: 20px; position: relative;">
                        <span style="position: absolute; left: 0; color: var(--primary-orange);">✓</span>
                        Networking opportunities
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Our Team
            </h2>
            <p style="font-size: 18px; color: var(--light-gray);">
                Experienced entrepreneurs and business leaders committed to African innovation
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
            <div style="text-align: center;">
                <div style="width: 150px; height: 150px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 48px; font-weight: 700;">
                    KV
                </div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    Kollint Ventures Team
                </h3>
                <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 15px;">
                    Founders & Partners
                </p>
                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                    A diverse team of entrepreneurs, investors, and industry experts 
                    passionate about supporting African innovation.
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
                Join Our Mission
            </h2>
            <p style="font-size: 18px; margin-bottom: 40px; opacity: 0.9;">
                Whether you're an entrepreneur with a promising idea, an investor looking for opportunities, 
                or an expert wanting to share your knowledge, there's a place for you at Kollint Ventures.
            </p>
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('register') }}" class="btn" style="background: white; color: var(--primary-orange); padding: 15px 30px; font-size: 16px;">
                    Share Your Vision
                </a>
                <a href="{{ route('contact') }}" class="btn" style="background: transparent; color: white; border: 2px solid white; padding: 15px 30px; font-size: 16px;">
                    Get In Touch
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
