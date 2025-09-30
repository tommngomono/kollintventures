@extends('layouts.dashboard')

@section('content')
<!-- Dashboard -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">

            <!-- Platform Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                                {{ $stats['total_users'] }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Total Users</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">👥</span>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                                {{ $stats['entrepreneurs'] }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Entrepreneurs</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">🚀</span>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                                {{ $stats['investors'] }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Investors</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">💰</span>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                                {{ $stats['skilled_personnel'] }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Skilled Personnel</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">🎯</span>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: #27ae60; margin-bottom: 5px;">
                                {{ $stats['verified_users'] }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Verified Users</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">✅</span>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div style="font-size: 28px; font-weight: 700; color: #e74c3c; margin-bottom: 5px;">
                                {{ $stats['unverified_users'] }}
                            </div>
                            <div style="color: var(--dark-gray); font-weight: 600;">Unverified Users</div>
                        </div>
                        <div style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;">⏳</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Quick Actions -->
<section style="padding: 60px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 30px;">
                Quick Actions
            </h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;">
                <a href="{{ route('admin.users') }}" style="background: white; padding: 25px; border-radius: 12px; text-decoration: none; color: inherit; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <span style="color: white; font-size: 20px;">👥</span>
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                Manage Users
                            </h3>
                            <p style="color: var(--light-gray); font-size: 14px; margin: 0;">
                                View and manage all platform users
                            </p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.companies') }}" style="background: white; padding: 25px; border-radius: 12px; text-decoration: none; color: inherit; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <span style="color: white; font-size: 20px;">🏢</span>
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                Manage Companies
                            </h3>
                            <p style="color: var(--light-gray); font-size: 14px; margin: 0;">
                                Review and manage portfolio companies
                            </p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.applications') }}" style="background: white; padding: 25px; border-radius: 12px; text-decoration: none; color: inherit; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <span style="color: white; font-size: 20px;">📋</span>
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                Review Applications
                            </h3>
                            <p style="color: var(--light-gray); font-size: 14px; margin: 0;">
                                Process entrepreneur applications
                            </p>
                        </div>
                    </div>
                </a>


                <a href="{{ route('admin.settings') }}" style="background: white; padding: 25px; border-radius: 12px; text-decoration: none; color: inherit; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: #e74c3c; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <span style="color: white; font-size: 20px;">⚙️</span>
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                Super Admin Settings
                            </h3>
                            <p style="color: var(--light-gray); font-size: 14px; margin: 0;">
                                Change admin password and system settings
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
