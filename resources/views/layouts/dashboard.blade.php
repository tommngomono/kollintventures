<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard - Kollint Ventures' }}</title>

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
            background: #f7f7f7;
        }

        /* Dashboard Layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: white;
            border-right: 1px solid var(--border-gray);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-gray);
        }

        .sidebar-logo {
            background: var(--primary-orange);
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 18px;
            text-decoration: none;
            display: inline-block;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .sidebar-nav ul {
            list-style: none;
        }

        .sidebar-nav li {
            margin-bottom: 5px;
        }

        .sidebar-nav a {
            display: block;
            padding: 12px 20px;
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: var(--bg-light);
            color: var(--primary-orange);
        }

        .sidebar-nav .nav-section {
            padding: 10px 20px;
            font-size: 12px;
            font-weight: 600;
            color: var(--light-gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 20px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            min-height: 100vh;
        }

        .main-header {
            background: white;
            border-bottom: 1px solid var(--border-gray);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .main-header h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark-gray);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-menu .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-menu .user-avatar {
            width: 32px;
            height: 32px;
            background: var(--primary-orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .main-body {
            padding: 30px;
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

        .btn-sm {
            padding: 8px 16px;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: block;
            }
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('home') }}" class="sidebar-logo">K</a>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    @if(auth()->user()->role === 'entrepreneur')
                        <li><a href="{{ route('entrepreneur.dashboard') }}" class="{{ request()->routeIs('entrepreneur.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('entrepreneur.company') }}" class="{{ request()->routeIs('entrepreneur.company*') ? 'active' : '' }}">Company</a></li>
                        <li><a href="{{ route('entrepreneur.documents') }}" class="{{ request()->routeIs('entrepreneur.documents*') ? 'active' : '' }}">Documents</a></li>
                        <li><a href="{{ route('entrepreneur.team-applications') }}" class="{{ request()->routeIs('entrepreneur.team-applications*') ? 'active' : '' }}">Team Applications</a></li>
                        <li><a href="{{ route('entrepreneur.investments') }}" class="{{ request()->routeIs('entrepreneur.investments*') ? 'active' : '' }}">Investments</a></li>
                        <li><a href="{{ route('entrepreneur.profile') }}" class="{{ request()->routeIs('entrepreneur.profile') ? 'active' : '' }}">Profile</a></li>
                        
                        <div class="nav-section">Resources</div>
                        <li><a href="{{ route('aidia-talks.index') }}" target="_blank">Aidia Talks</a></li>
                        <li><a href="{{ route('resources.index') }}" target="_blank">Resources</a></li>
                    @elseif(auth()->user()->role === 'investor')
                        <li><a href="{{ route('investor.dashboard') }}" class="{{ request()->routeIs('investor.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('investor.opportunities') }}" class="{{ request()->routeIs('investor.opportunities') ? 'active' : '' }}">Opportunities</a></li>
                        <li><a href="{{ route('investor.portfolio') }}" class="{{ request()->routeIs('investor.portfolio') ? 'active' : '' }}">Portfolio</a></li>
                        <li><a href="{{ route('investor.documents') }}" class="{{ request()->routeIs('investor.documents*') ? 'active' : '' }}">Documents</a></li>
                        <li><a href="{{ route('investor.programs') }}" class="{{ request()->routeIs('investor.programs*') ? 'active' : '' }}">Programs</a></li>
                        <li><a href="{{ route('investor.profile') }}" class="{{ request()->routeIs('investor.profile') ? 'active' : '' }}">Profile</a></li>
                        
                        <div class="nav-section">Community</div>
                        <li><a href="{{ route('aidia-talks.index') }}" target="_blank">Aidia Talks</a></li>
                        
                    @elseif(auth()->user()->role === 'skilled_personnel')
                        <li><a href="{{ route('skilled-personnel.dashboard') }}" class="{{ request()->routeIs('skilled-personnel.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('skilled-personnel.skills') }}" class="{{ request()->routeIs('skilled-personnel.skills*') ? 'active' : '' }}">My Skills</a></li>
                        <li><a href="{{ route('skilled-personnel.opportunities') }}" class="{{ request()->routeIs('skilled-personnel.opportunities*') ? 'active' : '' }}">Opportunities</a></li>
                        <li><a href="{{ route('skilled-personnel.applications') }}" class="{{ request()->routeIs('skilled-personnel.applications*') ? 'active' : '' }}">Applications</a></li>
                        <li><a href="{{ route('skilled-personnel.profile') }}" class="{{ request()->routeIs('skilled-personnel.profile') ? 'active' : '' }}">Profile</a></li>
                        
                    @elseif(auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('admin.applications') }}" class="{{ request()->routeIs('admin.applications*') ? 'active' : '' }}">Applications</a></li>
                        <li><a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">Users</a></li>
                        <li><a href="{{ route('admin.companies') }}" class="{{ request()->routeIs('admin.companies*') ? 'active' : '' }}">Companies</a></li>
                        <li><a href="{{ route('admin.documents') }}" class="{{ request()->routeIs('admin.documents*') ? 'active' : '' }}">Documents</a></li>
                        <li><a href="{{ route('admin.talks') }}" class="{{ request()->routeIs('admin.talks*') ? 'active' : '' }}">🎤 Aidia Talks</a></li>
                        <li><a href="{{ route('admin.exhibitions') }}" class="{{ request()->routeIs('admin.exhibitions*') ? 'active' : '' }}">🏛️ Exhibitions</a></li>
                        <li><a href="{{ route('super-admin.investments.index') }}" class="{{ request()->routeIs('super-admin.investments*') ? 'active' : '' }}">💰 Investments</a></li>
                        
                        <div class="nav-section">Investment Tools</div>
                        <li><a href="{{ route('super-admin.investments.share-prices') }}" class="{{ request()->routeIs('super-admin.investments.share-prices') ? 'active' : '' }}">📈 Share Prices</a></li>
                        <li><a href="{{ route('super-admin.investments.analytics') }}" class="{{ request()->routeIs('super-admin.investments.analytics') ? 'active' : '' }}">📊 Analytics</a></li>
                        <li><a href="{{ route('super-admin.investments.donations') }}" class="{{ request()->routeIs('super-admin.investments.donations') ? 'active' : '' }}">🎁 Donations</a></li>
                        
                        <div class="nav-section">System</div>
                        <li><a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">Settings</a></li>
                    @endif
                    
                    <div class="nav-section">General</div>
                    <li><a href="{{ route('home') }}" target="_blank">Public Site</a></li>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: none; border: none; color: var(--dark-gray); font-weight: 500; font-size: 14px; cursor: pointer; padding: 12px 20px; width: 100%; text-align: left;">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="mobile-menu-btn" onclick="toggleSidebar()">☰</button>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span style="font-weight: 500; font-size: 14px;">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            <div class="main-body">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuBtn = document.querySelector('.mobile-menu-btn');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !menuBtn.contains(event.target)) {
                sidebar.classList.remove('open');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
