<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Kollint Ventures - Actuating Ideas in Africa' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <style>
        :root {
            --primary-orange: #E07A5F;
            --dark-gray: #333;
            --light-gray: #666;
            --border-gray: #e5e5e5;
            --bg-light: #f9f9f9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--dark-gray);
            background: {{ Route::is('home') ? 'white' : '#f7f7f7' }};
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        .main-nav {
            background: #f7f7f7;
            border-bottom: 1px solid var(--border-gray);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav-logo {
            background: var(--primary-orange);
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 18px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: var(--primary-orange);
        }

        .nav-auth {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .nav-auth a {
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
        }

        .nav-auth .btn {
            padding: 8px 16px;
            font-size: 14px;
        }

        /* Sub-navigation line for non-home pages */
        .sub-nav-line {
            height: 1px;
            background: var(--border-gray);
            margin: 0 auto;
            width: 90%;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            text-align: center;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: var(--primary-orange);
            color: white;
        }

        .btn-primary:hover {
            background: #d16a4a;
        }

        .btn-outline {
            background: transparent;
            color: var(--dark-gray);
            border: 1px solid var(--border-gray);
        }

        .btn-outline:hover {
            background: var(--bg-light);
        }

        /* Footer */
        .footer {
            background: var(--bg-light);
            border-top: 1px solid var(--border-gray);
            padding: 60px 0 20px;
            margin-top: 60px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-section h4 {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 15px;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 8px;
        }

        .footer-section ul li a {
            color: var(--light-gray);
            text-decoration: none;
            font-size: 14px;
        }

        .footer-section ul li a:hover {
            color: var(--primary-orange);
        }

        .footer-bottom {
            padding-top: 20px;
            border-top: 1px solid var(--border-gray);
            text-align: center;
            color: var(--light-gray);
            font-size: 14px;
        }
            margin-top: 60px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-section h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark-gray);
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 8px;
        }

        .footer-section ul li a {
            color: var(--light-gray);
            text-decoration: none;
            font-size: 14px;
        }

        .footer-section ul li a:hover {
            color: var(--primary-orange);
        }

        .footer-bottom {
            border-top: 1px solid var(--border-gray);
            padding-top: 20px;
            text-align: center;
            color: var(--light-gray);
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .nav-container {
                padding: 0 15px;
            }
            
            .container {
                padding: 0 15px;
            }
        }

        /* Utility Classes */
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .mt-1 { margin-top: 0.25rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; }
        .mt-5 { margin-top: 3rem; }
        .mb-1 { margin-bottom: 0.25rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mb-5 { margin-bottom: 3rem; }
        .py-1 { padding-top: 0.25rem; padding-bottom: 0.25rem; }
        .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .py-3 { padding-top: 1rem; padding-bottom: 1rem; }
        .py-4 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
        .py-5 { padding-top: 3rem; padding-bottom: 3rem; }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="main-nav">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="nav-logo">K</a>
            
            <div class="nav-links">
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('portfolio') }}">Companies</a>
                <a href="{{ route('programs') }}">Programs</a>
                <a href="{{ route('aidia-talks.index') }}">Aidia Talks</a>
                <a href="{{ route('exhibitions.index') }}">Exhibitions</a>
                <a href="{{ route('resources.index') }}">Resources</a>
            </div>

            <div class="nav-auth">
                @auth
                    @if(auth()->user()->role === 'entrepreneur')
                        <a href="{{ route('entrepreneur.dashboard') }}">Dashboard</a>
                    @elseif(auth()->user()->role === 'investor')
                        <a href="{{ route('investor.dashboard') }}">Dashboard</a>
                    @elseif(auth()->user()->role === 'skilled_personnel')
                        <a href="{{ route('skilled-personnel.dashboard') }}">Dashboard</a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: var(--dark-gray); font-weight: 500; font-size: 14px; cursor: pointer;">Logout</button>
                    </form>
                @else
                    <span style="color: var(--light-gray); font-size: 14px;">Apply for W2026 batch</span>
                    <a href="{{ route('register') }}" class="btn btn-primary">Apply</a>
                @endauth
            </div>
        </div>
    </nav>

    @if(!Route::is('home'))
        <div class="sub-nav-line"></div>
    @endif

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Programs</h4>
                    <ul>
                        <li><a href="{{ route('programs') }}">Kollint Program</a></li>
                        <li><a href="{{ route('aidia-talks.index') }}">Aidia Talks</a></li>
                        <li><a href="{{ route('resources.index') }}">Resources</a></li>
                        <li><a href="#">Mentorship</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        <li><a href="#">Team</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
                        <li><a href="{{ route('resources.index') }}">Library</a></li>
                        <li><a href="#">For Investors</a></li>
                        <li><a href="#">Success Stories</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Actuating Ideas in Africa</h4>
                    <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 15px;">
                        Empowering African entrepreneurs with skills, capital, and community to build the future.
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
