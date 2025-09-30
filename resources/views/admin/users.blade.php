@extends('layouts.dashboard')

@section('content')
<!-- Users -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
        </div>
    </div>
</section>

<!-- Users List -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if($users->count() > 0)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; overflow: hidden;">
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">User</th>
                                    <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Role</th>
                                    <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Status</th>
                                    <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Joined</th>
                                    <th style="padding: 15px; text-align: left; font-weight: 600; color: var(--dark-gray); border-bottom: 1px solid var(--border-gray);">Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr style="border-bottom: 1px solid #f1f1f1;">
                                    <td style="padding: 15px;">
                                        <div style="display: flex; align-items: center;">
                                            <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; margin-right: 12px;">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div style="font-weight: 500; color: var(--dark-gray);">{{ $user->name }}</div>
                                                <div style="font-size: 14px; color: var(--light-gray);">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 15px;">
                                        <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                        </span>
                                    </td>
                                    <td style="padding: 15px;">
                                        @if($user->is_verified)
                                            <span style="background: #d4edda; color: #155724; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                                ✅ Verified
                                            </span>
                                        @else
                                            <span style="background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                                ⏳ Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td style="padding: 15px; color: var(--light-gray); font-size: 14px;">
                                        {{ $user->created_at->format('M j, Y') }}
                                    </td>
                                    <td style="padding: 15px; color: var(--light-gray); font-size: 14px;">
                                        {{ $user->city ? $user->city . ', ' : '' }}{{ $user->country }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div style="margin-top: 30px; display: flex; justify-content: center;">
                    {{ $users->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 80px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">👥</div>
                    <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        No Users Found
                    </h3>
                    <p style="color: var(--light-gray);">
                        Users will appear here once they register on the platform.
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
