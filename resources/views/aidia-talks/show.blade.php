@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Back Link -->
    <div style="margin-bottom: 30px;">
        <a href="{{ route('aidia-talks.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
            ← Back to Aidia Talks
        </a>
    </div>

    <!-- Talk Header -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; overflow: hidden; margin-bottom: 40px;">
        @if($talk->cover_image)
            <img src="{{ $talk->cover_image }}" alt="{{ $talk->title }}" style="width: 100%; height: 300px; object-fit: cover;">
        @else
            <div style="width: 100%; height: 300px; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); display: flex; align-items: center; justify-content: center; color: white; font-size: 72px;">
                🎤
            </div>
        @endif

        <div style="padding: 40px;">
            <!-- Status & Date -->
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                <div>
                    <div style="color: var(--primary-orange); font-size: 16px; font-weight: 600; margin-bottom: 5px;">
                        {{ $talk->scheduled_at->format('l, F j, Y') }}
                    </div>
                    <div style="color: var(--light-gray); font-size: 14px;">
                        {{ $talk->scheduled_at->format('g:i A T') }}
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px; align-items: center;">
                    @if($talk->scheduled_at->isFuture())
                        <span style="background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                            Upcoming
                        </span>
                    @else
                        <span style="background: var(--bg-light); color: var(--light-gray); padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                            Completed
                        </span>
                    @endif
                    
                    @if($talk->is_featured)
                        <span style="background: var(--primary-orange); color: white; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                            Featured
                        </span>
                    @endif
                </div>
            </div>

            <!-- Title -->
            <h1 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px; line-height: 1.2;">
                {{ $talk->title }}
            </h1>

            <!-- Talk Details -->
            <div style="display: flex; flex-wrap: wrap; gap: 25px; margin-bottom: 30px; font-size: 14px; color: var(--light-gray);">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px;">⏱️</span>
                    <span>{{ $talk->duration_minutes }} minutes</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 8px;">
                    @if($talk->type === 'virtual')
                        <span style="font-size: 16px;">💻</span>
                        <span>Virtual Event</span>
                    @elseif($talk->type === 'in_person')
                        <span style="font-size: 16px;">📍</span>
                        <span>In-Person Event</span>
                    @else
                        <span style="font-size: 16px;">🔄</span>
                        <span>Hybrid Event</span>
                    @endif
                </div>
                
                @if($talk->venue)
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">🏢</span>
                        <span>{{ $talk->venue }}</span>
                    </div>
                @endif
                
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px;">👥</span>
                    <span>{{ $talk->registrations->count() }} registered</span>
                </div>
            </div>

            <!-- Registration/Action Section -->
            @if($talk->scheduled_at->isFuture())
                @auth
                    @if(!$isRegistered)
                        @if(!$talk->max_attendees || $talk->registrations->count() < $talk->max_attendees)
                            <form method="POST" action="{{ route('aidia-talks.register', $talk) }}" style="background: var(--bg-light); padding: 25px; border-radius: 8px; margin-bottom: 30px;">
                                @csrf
                                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                                    Register for this Talk
                                </h3>
                                
                                <div style="margin-bottom: 20px;">
                                    <label for="questions" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                                        Questions for the Speaker (Optional)
                                    </label>
                                    <textarea 
                                        id="questions" 
                                        name="questions" 
                                        rows="3"
                                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                                        placeholder="What would you like to ask the speaker?"
                                    ></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">
                                    Register Now
                                </button>
                            </form>
                        @else
                            <div style="background: #fff3cd; color: #856404; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                                <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">Talk is Full</h3>
                                <p style="margin: 0;">This talk has reached its maximum capacity of {{ $talk->max_attendees }} attendees.</p>
                            </div>
                        @endif
                    @else
                        <div style="background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                            <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">✅ You're Registered!</h3>
                            <p style="margin-bottom: 15px;">You're all set for this talk. We'll send you a reminder before it starts.</p>
                            
                            @if($talk->meeting_link)
                                <div style="margin-bottom: 15px;">
                                    <strong>Join Link:</strong> 
                                    <a href="{{ $talk->meeting_link }}" target="_blank" style="color: #155724; text-decoration: underline;">
                                        {{ $talk->meeting_link }}
                                    </a>
                                </div>
                            @endif
                            
                            <form method="POST" action="{{ route('aidia-talks.unregister', $talk) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: transparent; color: #155724; border: 1px solid #155724; padding: 8px 16px; border-radius: 4px; font-size: 14px; cursor: pointer;">
                                    Unregister
                                </button>
                            </form>
                        </div>
                    @endif
                @else
                    <div style="background: var(--bg-light); padding: 25px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                        <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                            Register to Attend
                        </h3>
                        <p style="color: var(--light-gray); margin-bottom: 20px;">
                            Please log in or create an account to register for this talk.
                        </p>
                        <div style="display: flex; gap: 15px; justify-content: center;">
                            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
                        </div>
                    </div>
                @endauth
            @else
                @if($talk->recording_url)
                    <div style="background: var(--bg-light); padding: 25px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                        <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                            Watch Recording
                        </h3>
                        <p style="color: var(--light-gray); margin-bottom: 20px;">
                            This talk has been completed. You can watch the recording below.
                        </p>
                        <a href="{{ $talk->recording_url }}" target="_blank" class="btn btn-primary">
                            Watch Now
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Main Content Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        
        <!-- Talk Description & Details -->
        <div>
            <!-- Description -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; margin-bottom: 30px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    About This Talk
                </h2>
                <div style="color: var(--light-gray); line-height: 1.7; font-size: 16px;">
                    {!! nl2br(e($talk->description)) !!}
                </div>
            </div>

            <!-- Topics Covered -->
            @if($talk->topics && count($talk->topics) > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; margin-bottom: 30px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Topics Covered
                </h2>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    @foreach($talk->topics as $topic)
                        <span style="background: var(--bg-light); color: var(--primary-orange); padding: 8px 15px; border-radius: 20px; font-size: 14px; font-weight: 500;">
                            {{ $topic }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Resources -->
            @if($talk->resources && count($talk->resources) > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Additional Resources
                </h2>
                <ul style="list-style: none; padding: 0;">
                    @foreach($talk->resources as $resource)
                        <li style="margin-bottom: 15px; padding: 15px; background: var(--bg-light); border-radius: 6px;">
                            <a href="{{ $resource['url'] ?? '#' }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                                {{ $resource['title'] ?? 'Resource' }} →
                            </a>
                            @if(isset($resource['description']))
                                <p style="color: var(--light-gray); font-size: 14px; margin: 5px 0 0 0;">
                                    {{ $resource['description'] }}
                                </p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div>
            <!-- Speaker Info -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Speaker
                </h3>
                
                <div style="text-align: center; margin-bottom: 20px;">
                    @if($talk->host_image_url)
                        <img src="{{ $talk->host_image_url }}" alt="{{ $talk->host_name }}" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin: 0 auto 15px;">
                    @else
                        <div style="width: 80px; height: 80px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: white; font-size: 28px; font-weight: 700;">
                            {{ substr($talk->host_name, 0, 1) }}
                        </div>
                    @endif
                    <h4 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                        {{ $talk->host_name }}
                    </h4>
                    @if($talk->host_title || $talk->host_company)
                        <p style="color: var(--light-gray); font-size: 14px;">
                            @if($talk->host_title){{ $talk->host_title }}@endif
                            @if($talk->host_title && $talk->host_company) at @endif
                            @if($talk->host_company){{ $talk->host_company }}@endif
                        </p>
                    @endif
                </div>

                @if($talk->host_bio)
                    <div style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
                        {{ $talk->host_bio }}
                    </div>
                @endif
            </div>

            <!-- Talk Details -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Event Details
                </h3>
                
                <div style="space-y: 15px;">
                    <div style="margin-bottom: 15px;">
                        <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Date & Time</div>
                        <div style="color: var(--light-gray); font-size: 14px;">
                            {{ $talk->scheduled_at->format('l, F j, Y') }}<br>
                            {{ $talk->scheduled_at->format('g:i A T') }}
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Duration</div>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ $talk->duration_minutes }} minutes</div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Format</div>
                        <div style="color: var(--light-gray); font-size: 14px;">
                            {{ ucfirst(str_replace('_', ' ', $talk->type)) }}
                        </div>
                    </div>
                    
                    @if($talk->target_audience)
                        <div style="margin-bottom: 15px;">
                            <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Target Audience</div>
                            <div style="color: var(--light-gray); font-size: 14px;">{{ $talk->target_audience }}</div>
                        </div>
                    @endif
                    
                    <div>
                        <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Registered</div>
                        <div style="color: var(--light-gray); font-size: 14px;">
                            {{ $talk->registrations->count() }}{{ $talk->max_attendees ? ' / ' . $talk->max_attendees : '' }} attendees
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Talks -->
            @if($relatedTalks->count() > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Upcoming Talks
                </h3>
                
                @foreach($relatedTalks as $relatedTalk)
                <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border-gray);">
                    <div style="color: var(--primary-orange); font-size: 12px; font-weight: 600; margin-bottom: 5px;">
                        {{ $relatedTalk->scheduled_at->format('M j • g:i A') }}
                    </div>
                    <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                        {{ Str::limit($relatedTalk->title, 60) }}
                    </h4>
                    <p style="color: var(--light-gray); font-size: 12px; line-height: 1.4; margin-bottom: 10px;">
                        by {{ $relatedTalk->host_name }}
                    </p>
                    <a href="{{ route('aidia-talks.show', $relatedTalk->id) }}" style="color: var(--primary-orange); text-decoration: none; font-size: 12px; font-weight: 500;">
                        Learn more →
                    </a>
                </div>
                @endforeach
                
                <a href="{{ route('aidia-talks.index') }}" style="color: var(--primary-orange); text-decoration: none; font-size: 14px; font-weight: 500;">
                    View all talks →
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
