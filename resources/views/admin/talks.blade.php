@extends('layouts.dashboard')

@section('title', 'Aidia Talks Management')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                🎤 Aidia Talks Management
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Manage talks, speakers, and events for the Aidia Talks platform
            </p>
        </div>
        <button onclick="showCreateTalkModal()" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">
            ➕ Add New Talk
        </button>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Talks List -->
    @if($talks->count() > 0)
        <div style="display: grid; gap: 20px;">
            @foreach($talks as $talk)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <h3 style="font-size: 20px; font-weight: 700; color: var(--dark-gray); margin: 0;">
                                {{ $talk->title }}
                            </h3>
                            <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                                @if($talk->status === 'published') background: #d4edda; color: #155724;
                                @elseif($talk->status === 'draft') background: #fff3cd; color: #856404;
                                @elseif($talk->status === 'completed') background: #d1ecf1; color: #0c5460;
                                @else background: #f8d7da; color: #721c24; @endif">
                                {{ ucfirst($talk->status) }}
                            </span>
                            @if($talk->is_featured)
                                <span style="background: var(--primary-orange); color: white; padding: 4px 8px; border-radius: 10px; font-size: 10px; font-weight: 600;">
                                    ⭐ FEATURED
                                </span>
                            @endif
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
                            <div>
                                <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-bottom: 15px;">
                                    {{ Str::limit($talk->description, 200) }}
                                </p>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 13px;">
                                    <div>
                                        <div style="color: var(--light-gray); margin-bottom: 3px;">📍 Location</div>
                                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $talk->location }}</div>
                                    </div>
                                    <div>
                                        <div style="color: var(--light-gray); margin-bottom: 3px;">🏷️ Topic</div>
                                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $talk->topic }}</div>
                                    </div>
                                    <div>
                                        <div style="color: var(--light-gray); margin-bottom: 3px;">📅 Scheduled</div>
                                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $talk->formatted_scheduled_date }}</div>
                                    </div>
                                    <div>
                                        <div style="color: var(--light-gray); margin-bottom: 3px;">⏱️ Duration</div>
                                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $talk->formatted_duration }}</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Host/Speaker</h4>
                                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                                    @if($talk->host_image_url)
                                        <img src="{{ $talk->host_image_url }}" alt="{{ $talk->host_name }}" 
                                             style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; object-fit: cover;">
                                    @else
                                        <div style="width: 40px; height: 40px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 16px; margin-right: 10px;">
                                            {{ substr($talk->host_name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div style="font-weight: 600; color: var(--dark-gray);">{{ $talk->host_name }}</div>
                                        @if($talk->host_title)
                                            <div style="font-size: 12px; color: var(--light-gray);">{{ $talk->host_title }}</div>
                                        @endif
                                    </div>
                                </div>
                                @if($talk->host_company)
                                    <div style="font-size: 12px; color: var(--light-gray); margin-bottom: 10px;">
                                        <strong>Company:</strong> {{ $talk->host_company }}
                                    </div>
                                @endif
                                @if($talk->max_attendees)
                                    <div style="font-size: 12px; color: var(--light-gray);">
                                        <strong>Max Attendees:</strong> {{ number_format($talk->max_attendees) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-left: 20px; display: flex; gap: 10px;">
                        <button onclick="editTalk({{ $talk->id }})" 
                                style="background: #17a2b8; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer;">
                            ✏️ Edit
                        </button>
                        <button onclick="deleteTalk({{ $talk->id }}, '{{ $talk->title }}')" 
                                style="background: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer;">
                            🗑️ Delete
                        </button>
                    </div>
                </div>

                @if($talk->tags && count($talk->tags) > 0)
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--border-gray);">
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            @foreach($talk->tags as $tag)
                                <span style="background: #e3f2fd; color: #1976d2; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="margin-top: 30px;">
            {{ $talks->links() }}
        </div>
    @else
        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 40px; text-align: center;">
            <div style="width: 80px; height: 80px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--light-gray); font-size: 32px;">
                🎤
            </div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                No Talks Yet
            </h3>
            <p style="color: var(--light-gray); margin-bottom: 20px;">
                Start building your Aidia Talks program by adding your first talk.
            </p>
            <button onclick="showCreateTalkModal()" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                ➕ Add First Talk
            </button>
        </div>
    @endif
</div>

<!-- Create/Edit Talk Modal -->
<div id="talkModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto; padding: 20px 0;">
    <div style="position: relative; top: auto; left: 50%; transform: translateX(-50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 id="modalTitle" style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">🎤 Add New Talk</h3>
            <button onclick="closeTalkModal()" style="background: none; border: none; font-size: 24px; color: var(--light-gray); cursor: pointer;">×</button>
        </div>

        <form id="talkForm" method="POST" action="{{ route('admin.talks.store') }}" enctype="multipart/form-data">
            @csrf
            <div id="methodField"></div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Talk Title *
                    </label>
                    <input type="text" name="title" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., Innovation in African Tech">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Topic *
                    </label>
                    <input type="text" name="topic" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., Technology, Entrepreneurship">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Description *
                </label>
                <textarea name="description" rows="4" required 
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="Describe what this talk will cover..."></textarea>
            </div>

            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Host/Speaker Information</h4>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Host Name *
                        </label>
                        <input type="text" name="host_name" required 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                               placeholder="e.g., Dr. Jane Doe">
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Host Title
                        </label>
                        <input type="text" name="host_title" 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                               placeholder="e.g., CEO, CTO, Professor">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Company/Organization
                        </label>
                        <input type="text" name="host_company" 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                               placeholder="e.g., TechCorp, University of Nairobi">
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Host Photo
                        </label>
                        <input type="file" name="host_image" accept="image/*" 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                    </div>
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Host Bio
                    </label>
                    <textarea name="host_bio" rows="3" 
                              style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                              placeholder="Brief biography of the host/speaker..."></textarea>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Location *
                    </label>
                    <input type="text" name="location" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., Nairobi, Kenya or Online">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Scheduled Date & Time *
                    </label>
                    <input type="datetime-local" name="scheduled_at" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Duration (minutes) *
                    </label>
                    <input type="number" name="duration_minutes" min="15" max="480" value="60" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Max Attendees
                    </label>
                    <input type="number" name="max_attendees" min="1" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="Leave empty for unlimited">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Status *
                    </label>
                    <select name="status" required 
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Registration Link
                    </label>
                    <input type="url" name="registration_link" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="https://example.com/register">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Tags (comma-separated)
                    </label>
                    <input type="text" name="tags" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="innovation, tech, startup, AI">
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" style="margin-right: 10px; transform: scale(1.2);">
                    <span style="font-weight: 600; color: var(--dark-gray);">⭐ Feature this talk</span>
                </label>
                <div style="font-size: 12px; color: var(--light-gray); margin-top: 5px; margin-left: 25px;">
                    Featured talks appear prominently on the Aidia Talks page
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeTalkModal()" 
                        style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" id="submitButton"
                        style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    🎤 Create Talk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showCreateTalkModal() {
    document.getElementById('modalTitle').textContent = '🎤 Add New Talk';
    document.getElementById('talkForm').action = '{{ route("admin.talks.store") }}';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('submitButton').textContent = '🎤 Create Talk';
    
    // Reset form
    document.getElementById('talkForm').reset();
    
    document.getElementById('talkModal').style.display = 'block';
}

function editTalk(talkId) {
    window.location.href = `/admin/talks/${talkId}/edit`;
}

function deleteTalk(talkId, talkTitle) {
    if (confirm(`Are you sure you want to delete "${talkTitle}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/talks/${talkId}`;
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function closeTalkModal() {
    document.getElementById('talkModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('talkModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeTalkModal();
    }
});
</script>
@endsection
