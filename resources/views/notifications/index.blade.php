@extends('layouts.dashboard')

@section('page-title', 'Notifications')

@section('content')
<div style="max-width: 800px;">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Notifications
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Stay updated with communications and announcements from Kollint Ventures
        </p>
    </div>

    <!-- Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 20px; text-align: center;">
            <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                {{ $unreadCount }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Unread</div>
        </div>

        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 20px; text-align: center;">
            <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                {{ $totalCount }}
            </div>
            <div style="color: var(--light-gray); font-size: 14px;">Total</div>
        </div>

        <div style="text-align: right;">
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.mark-all-read') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 10px 20px; border-radius: 4px; font-size: 14px; cursor: pointer;">
                        Mark All Read
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Filter Tabs -->
    <div style="margin-bottom: 30px;">
        <div style="border-bottom: 1px solid var(--border-gray);">
            <div style="display: flex; gap: 30px;">
                <a href="{{ route('notifications.index') }}" 
                   style="padding: 15px 0; text-decoration: none; font-weight: 600; font-size: 16px; 
                          {{ !request('filter') ? 'color: var(--primary-orange); border-bottom: 2px solid var(--primary-orange);' : 'color: var(--light-gray);' }}">
                    All ({{ $totalCount }})
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" 
                   style="padding: 15px 0; text-decoration: none; font-weight: 600; font-size: 16px;
                          {{ request('filter') === 'unread' ? 'color: var(--primary-orange); border-bottom: 2px solid var(--primary-orange);' : 'color: var(--light-gray);' }}">
                    Unread ({{ $unreadCount }})
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'project']) }}" 
                   style="padding: 15px 0; text-decoration: none; font-weight: 600; font-size: 16px;
                          {{ request('filter') === 'project' ? 'color: var(--primary-orange); border-bottom: 2px solid var(--primary-orange);' : 'color: var(--light-gray);' }}">
                    Project Updates
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'announcement']) }}" 
                   style="padding: 15px 0; text-decoration: none; font-weight: 600; font-size: 16px;
                          {{ request('filter') === 'announcement' ? 'color: var(--primary-orange); border-bottom: 2px solid var(--primary-orange);' : 'color: var(--light-gray);' }}">
                    Announcements
                </a>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    @if($notifications->count() > 0)
        <div style="display: grid; gap: 15px; margin-bottom: 30px;">
            @foreach($notifications as $notification)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; 
                        {{ !$notification->is_read ? 'border-left: 4px solid var(--primary-orange);' : '' }}">
                
                <!-- Notification Header -->
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                            {{ $notification->subject }}
                            @if(!$notification->is_read)
                                <span style="background: var(--primary-orange); color: white; padding: 2px 6px; border-radius: 10px; font-size: 10px; font-weight: 600; margin-left: 8px;">
                                    NEW
                                </span>
                            @endif
                        </h3>
                        
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                            <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                            </span>
                            
                            <span style="color: var(--light-gray); font-size: 13px;">
                                From: {{ $notification->sender->name }}
                            </span>
                            
                            <span style="color: var(--light-gray); font-size: 13px;">
                                {{ $notification->sent_at->diffForHumans() }}
                            </span>
                        </div>

                        @if($notification->company)
                            <div style="background: #fff3cd; padding: 8px 12px; border-radius: 4px; margin-bottom: 10px;">
                                <span style="color: #856404; font-size: 12px; font-weight: 600;">
                                    Project: {{ $notification->company->name }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div style="display: flex; gap: 10px;">
                        @if(!$notification->is_read)
                            <form method="POST" action="{{ route('notifications.mark-read', $notification) }}" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: none; border: 1px solid var(--border-gray); color: var(--dark-gray); padding: 6px 12px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                                    Mark Read
                                </button>
                            </form>
                        @endif
                        
                        <form method="POST" action="{{ route('notifications.delete', $notification) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this notification?')" style="background: none; border: 1px solid #dc3545; color: #dc3545; padding: 6px 12px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Notification Content -->
                <div style="color: var(--light-gray); font-size: 15px; line-height: 1.6; margin-bottom: 15px;">
                    {!! nl2br(e($notification->message)) !!}
                </div>

                <!-- Attachments -->
                @if($notification->attachments && count($notification->attachments) > 0)
                    <div style="border-top: 1px solid var(--border-gray); padding-top: 15px;">
                        <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                            Attachments:
                        </h4>
                        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                            @foreach($notification->attachments as $attachment)
                                <a href="{{ $attachment['url'] ?? '#' }}" 
                                   target="_blank"
                                   style="background: var(--bg-light); color: var(--dark-gray); padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px;">
                                    📎 {{ $attachment['name'] ?? 'Attachment' }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                @if($notification->company)
                    <div style="border-top: 1px solid var(--border-gray); padding-top: 15px; text-align: right;">
                        @if(auth()->user()->role === 'entrepreneur')
                            <a href="{{ route('entrepreneur.dashboard') }}" 
                               style="background: var(--primary-orange); color: white; text-decoration: none; padding: 8px 16px; border-radius: 4px; font-size: 13px; font-weight: 500;">
                                View Dashboard
                            </a>
                        @elseif(auth()->user()->role === 'investor')
                            <a href="{{ route('investor.opportunities') }}" 
                               style="background: var(--primary-orange); color: white; text-decoration: none; padding: 8px 16px; border-radius: 4px; font-size: 13px; font-weight: 500;">
                                View Opportunities
                            </a>
                        @endif
                    </div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="display: flex; justify-content: center;">
            {{ $notifications->withQueryString()->links() }}
        </div>
    @else
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 60px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 20px;">📬</div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                @if(request('filter') === 'unread')
                    No unread notifications
                @else
                    No notifications yet
                @endif
            </h3>
            <p style="color: var(--light-gray); font-size: 16px;">
                @if(request('filter') === 'unread')
                    All caught up! You have no unread notifications.
                @else
                    You'll receive notifications here when there are updates about your projects or announcements from Kollint Ventures.
                @endif
            </p>
        </div>
    @endif
</div>
@endsection
