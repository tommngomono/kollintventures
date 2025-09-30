@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Back Link -->
    <div style="margin-bottom: 30px;">
        <a href="{{ route('resources.index') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
            ← Back to Resources
        </a>
    </div>

    <!-- Resource Header -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; overflow: hidden; margin-bottom: 40px;">
        @if($resource->featured_image)
            <img src="{{ $resource->featured_image }}" alt="{{ $resource->title }}" style="width: 100%; height: 300px; object-fit: cover;">
        @else
            <div style="width: 100%; height: 300px; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); display: flex; align-items: center; justify-content: center; color: white; font-size: 72px;">
                @if($resource->type === 'guide')
                    📚
                @elseif($resource->type === 'template')
                    📄
                @elseif($resource->type === 'tool')
                    🛠️
                @else
                    📖
                @endif
            </div>
        @endif

        <div style="padding: 40px;">
            <!-- Resource Meta -->
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                <div style="display: flex; gap: 10px; align-items: center;">
                    <span style="background: var(--bg-light); color: var(--primary-orange); padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                        {{ ucfirst($resource->type) }}
                    </span>
                    
                    @if($resource->category)
                        <span style="background: var(--bg-light); color: var(--light-gray); padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                            {{ $resource->category }}
                        </span>
                    @endif
                    
                    @if($resource->difficulty_level)
                        <span style="background: var(--bg-light); color: var(--light-gray); padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                            {{ ucfirst($resource->difficulty_level) }}
                        </span>
                    @endif
                </div>
                
                <div style="color: var(--light-gray); font-size: 14px;">
                    {{ $resource->created_at->format('F j, Y') }}
                    @if($resource->reading_time)
                        • {{ $resource->reading_time }} min read
                    @endif
                </div>
            </div>

            <!-- Title -->
            <h1 style="font-size: 36px; font-weight: 700; color: var(--dark-gray); margin-bottom: 20px; line-height: 1.2;">
                {{ $resource->title }}
            </h1>

            <!-- Description -->
            @if($resource->description)
                <p style="font-size: 18px; color: var(--light-gray); line-height: 1.6; margin-bottom: 30px;">
                    {{ $resource->description }}
                </p>
            @endif

            <!-- External Link Action -->
            @if($resource->external_url)
                <div style="text-align: center; margin-bottom: 30px;">
                    <a href="{{ $resource->external_url }}" target="_blank" class="btn btn-primary" style="padding: 15px 30px; font-size: 16px;">
                        Access Resource →
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Content Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        
        <!-- Resource Content -->
        <div>
            @if($resource->content)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px; margin-bottom: 30px;">
                    <div style="color: var(--dark-gray); line-height: 1.8; font-size: 16px;">
                        {!! nl2br(e($resource->content)) !!}
                    </div>
                </div>
            @endif

            <!-- Key Takeaways -->
            @if($resource->key_takeaways && count($resource->key_takeaways) > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; margin-bottom: 30px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Key Takeaways
                </h2>
                <ul style="list-style: none; padding: 0;">
                    @foreach($resource->key_takeaways as $takeaway)
                        <li style="margin-bottom: 15px; padding: 15px; background: var(--bg-light); border-radius: 6px; position: relative; padding-left: 40px;">
                            <span style="position: absolute; left: 15px; color: var(--primary-orange); font-weight: 600;">✓</span>
                            {{ $takeaway }}
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Additional Resources -->
            @if($resource->additional_links && count($resource->additional_links) > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Additional Resources
                </h2>
                <ul style="list-style: none; padding: 0;">
                    @foreach($resource->additional_links as $link)
                        <li style="margin-bottom: 15px; padding: 15px; background: var(--bg-light); border-radius: 6px;">
                            <a href="{{ $link['url'] ?? '#' }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                                {{ $link['title'] ?? 'Resource' }} →
                            </a>
                            @if(isset($link['description']))
                                <p style="color: var(--light-gray); font-size: 14px; margin: 5px 0 0 0;">
                                    {{ $link['description'] }}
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
            <!-- Resource Details -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Resource Details
                </h3>
                
                <div style="space-y: 15px;">
                    <div style="margin-bottom: 15px;">
                        <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Type</div>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ ucfirst($resource->type) }}</div>
                    </div>
                    
                    @if($resource->category)
                        <div style="margin-bottom: 15px;">
                            <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Category</div>
                            <div style="color: var(--light-gray); font-size: 14px;">{{ $resource->category }}</div>
                        </div>
                    @endif
                    
                    @if($resource->difficulty_level)
                        <div style="margin-bottom: 15px;">
                            <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Difficulty</div>
                            <div style="color: var(--light-gray); font-size: 14px;">{{ ucfirst($resource->difficulty_level) }}</div>
                        </div>
                    @endif
                    
                    @if($resource->reading_time)
                        <div style="margin-bottom: 15px;">
                            <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Reading Time</div>
                            <div style="color: var(--light-gray); font-size: 14px;">{{ $resource->reading_time }} minutes</div>
                        </div>
                    @endif
                    
                    <div style="margin-bottom: 15px;">
                        <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Published</div>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ $resource->created_at->format('F j, Y') }}</div>
                    </div>
                    
                    @if($resource->updated_at != $resource->created_at)
                        <div>
                            <div style="font-weight: 500; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">Last Updated</div>
                            <div style="color: var(--light-gray); font-size: 14px;">{{ $resource->updated_at->format('F j, Y') }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Share Resource -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Share This Resource
                </h3>
                
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($resource->title) }}&url={{ urlencode(request()->fullUrl()) }}" 
                       target="_blank" 
                       style="display: block; padding: 10px; background: #1da1f2; color: white; text-decoration: none; border-radius: 4px; text-align: center; font-size: 14px;">
                        Share on Twitter
                    </a>
                    
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}" 
                       target="_blank" 
                       style="display: block; padding: 10px; background: #0077b5; color: white; text-decoration: none; border-radius: 4px; text-align: center; font-size: 14px;">
                        Share on LinkedIn
                    </a>
                    
                    <button onclick="copyToClipboard('{{ request()->fullUrl() }}')" 
                            style="padding: 10px; background: var(--border-gray); color: var(--dark-gray); border: none; border-radius: 4px; text-align: center; font-size: 14px; cursor: pointer;">
                        Copy Link
                    </button>
                </div>
            </div>

            <!-- Related Resources -->
            @if($relatedResources->count() > 0)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Related Resources
                </h3>
                
                @foreach($relatedResources as $relatedResource)
                <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border-gray);">
                    <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                        {{ Str::limit($relatedResource->title, 60) }}
                    </h4>
                    <p style="color: var(--light-gray); font-size: 12px; line-height: 1.4; margin-bottom: 10px;">
                        {{ Str::limit($relatedResource->description, 80) }}
                    </p>
                    <a href="{{ route('resources.show', $relatedResource->slug) }}" style="color: var(--primary-orange); text-decoration: none; font-size: 12px; font-weight: 500;">
                        Read more →
                    </a>
                </div>
                @endforeach
                
                <a href="{{ route('resources.index') }}" style="color: var(--primary-orange); text-decoration: none; font-size: 14px; font-weight: 500;">
                    View all resources →
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Link copied to clipboard!');
    });
}
</script>
@endsection
