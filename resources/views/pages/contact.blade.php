@extends('layouts.app')

@section('content')
<!-- Header Section -->
<section style="background: #f7f7f7; padding: 80px 0;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h1 style="font-size: 48px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Get In Touch
            </h1>
            <p style="font-size: 20px; color: var(--light-gray); line-height: 1.6;">
                Have questions about our programs? Want to learn more about Kollint Ventures? 
                We'd love to hear from you.
            </p>
        </div>
    </div>
</section>

<!-- Contact Form & Info -->
<section style="padding: 80px 0; background: white;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 60px;">
            <!-- Contact Form -->
            <div>
                <h2 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Send Us a Message
                </h2>

                @if(session('success'))
                    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.submit') }}" style="space-y: 20px;">
                    @csrf

                    <!-- Name -->
                    <div style="margin-bottom: 20px;">
                        <label for="name" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Full Name *
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                            placeholder="Your full name"
                        >
                        @error('name')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div style="margin-bottom: 20px;">
                        <label for="email" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Email Address *
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                            placeholder="your@email.com"
                        >
                        @error('email')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Subject -->
                    <div style="margin-bottom: 20px;">
                        <label for="subject" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Subject *
                        </label>
                        <select 
                            id="subject" 
                            name="subject" 
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                        >
                            <option value="">Select a subject</option>
                            <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>
                                General Inquiry
                            </option>
                            <option value="Program Information" {{ old('subject') == 'Program Information' ? 'selected' : '' }}>
                                Program Information
                            </option>
                            <option value="Partnership Opportunity" {{ old('subject') == 'Partnership Opportunity' ? 'selected' : '' }}>
                                Partnership Opportunity
                            </option>
                            <option value="Investment Inquiry" {{ old('subject') == 'Investment Inquiry' ? 'selected' : '' }}>
                                Investment Inquiry
                            </option>
                            <option value="Speaking Opportunity" {{ old('subject') == 'Speaking Opportunity' ? 'selected' : '' }}>
                                Speaking Opportunity (Aidia Talks)
                            </option>
                            <option value="Media & Press" {{ old('subject') == 'Media & Press' ? 'selected' : '' }}>
                                Media & Press
                            </option>
                            <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>
                                Other
                            </option>
                        </select>
                        @error('subject')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Message -->
                    <div style="margin-bottom: 30px;">
                        <label for="message" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Message *
                        </label>
                        <textarea 
                            id="message" 
                            name="message" 
                            required
                            rows="6"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                            placeholder="Tell us more about your inquiry..."
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="btn btn-primary" 
                        style="width: 100%; padding: 15px; font-size: 16px; font-weight: 600;"
                    >
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div>
                <h2 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 30px;">
                    Contact Information
                </h2>

                <div style="space-y: 30px;">
                    <!-- Office Location -->
                    <div style="margin-bottom: 30px;">
                        <div style="display: flex; align-items: center; margin-bottom: 15px;">
                            <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px; margin-right: 15px;">
                                📍
                            </div>
                            <div>
                                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                    Office Location
                                </h3>
                                <p style="color: var(--light-gray); font-size: 14px;">
                                    Nairobi, Kenya<br>
                                    East Africa
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div style="margin-bottom: 30px;">
                        <div style="display: flex; align-items: center; margin-bottom: 15px;">
                            <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px; margin-right: 15px;">
                                ✉️
                            </div>
                            <div>
                                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                    Email Us
                                </h3>
                                <p style="color: var(--light-gray); font-size: 14px;">
                                    <a href="mailto:hello@kollintventures.com" style="color: var(--primary-orange); text-decoration: none;">
                                        hello@kollintventures.com
                                    </a><br>
                                    We typically respond within 24 hours
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div style="margin-bottom: 30px;">
                        <div style="display: flex; align-items: center; margin-bottom: 15px;">
                            <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px; margin-right: 15px;">
                                🌐
                            </div>
                            <div>
                                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                    Follow Us
                                </h3>
                                <div style="display: flex; gap: 15px; margin-top: 10px;">
                                    <a href="#" style="color: var(--primary-orange); text-decoration: none; font-size: 14px;">LinkedIn</a>
                                    <a href="#" style="color: var(--primary-orange); text-decoration: none; font-size: 14px;">Twitter</a>
                                    <a href="#" style="color: var(--primary-orange); text-decoration: none; font-size: 14px;">Facebook</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div style="background: var(--bg-light); padding: 30px; border-radius: 8px; margin-top: 40px;">
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                        Quick Links
                    </h3>
                    <ul style="list-style: none; padding: 0; space-y: 10px;">
                        <li style="margin-bottom: 10px;">
                            <a href="{{ route('register') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                                → Apply to Our Program
                            </a>
                        </li>
                        <li style="margin-bottom: 10px;">
                            <a href="{{ route('aidia-talks.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                                → Join Aidia Talks
                            </a>
                        </li>
                        <li style="margin-bottom: 10px;">
                            <a href="{{ route('portfolio') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                                → View Our Portfolio
                            </a>
                        </li>
                        <li style="margin-bottom: 10px;">
                            <a href="{{ route('programs') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                                → Learn About Programs
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px;">
                Frequently Asked Questions
            </h2>
            <p style="font-size: 18px; color: var(--light-gray);">
                Quick answers to common questions about Kollint Ventures
            </p>
        </div>

        <div style="max-width: 800px; margin: 0 auto;">
            <div style="space-y: 20px;">
                <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 20px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        How is Kollint Ventures different from other accelerators?
                    </h3>
                    <p style="color: var(--light-gray); line-height: 1.6;">
                        We focus on promising ideas and committed entrepreneurs rather than perfect pitches. 
                        Our approach is more accessible, and we're specifically designed for the African market with local expertise and networks.
                    </p>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 20px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        What kind of support do you provide?
                    </h3>
                    <p style="color: var(--light-gray); line-height: 1.6;">
                        We provide skills training, capital (up to $50K), mentorship, access to our investor network, 
                        legal support, and ongoing community access. Our goal is to give you everything you need to succeed.
                    </p>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 20px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        Do I need to be based in Kenya to apply?
                    </h3>
                    <p style="color: var(--light-gray); line-height: 1.6;">
                        No! We support entrepreneurs across Africa. While our main office is in Nairobi, 
                        we work with founders from all African countries and provide virtual support when needed.
                    </p>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 20px;">
                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        How can I participate in Aidia Talks?
                    </h3>
                    <p style="color: var(--light-gray); line-height: 1.6;">
                        Aidia Talks are open to everyone! You can register for upcoming talks through our website. 
                        If you're an expert who'd like to speak, please reach out to us through this contact form.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 80px 0; background: var(--primary-orange); color: white;">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <h2 style="font-size: 36px; font-weight: 700; margin-bottom: 20px;">
                Ready to Get Started?
            </h2>
            <p style="font-size: 18px; margin-bottom: 40px; opacity: 0.9;">
                Don't wait to turn your idea into reality. Join the community of African entrepreneurs 
                who are building the future with Kollint Ventures.
            </p>
            <a href="{{ route('register') }}" class="btn" style="background: white; color: var(--primary-orange); padding: 15px 30px; font-size: 18px; font-weight: 600;">
                Share Your Vision
            </a>
        </div>
    </div>
</section>
@endsection
