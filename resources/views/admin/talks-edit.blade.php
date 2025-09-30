@extends('layouts.dashboard')

@section('title', 'Edit Talk - Aidia Talks Management')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                ✏️ Edit Talk
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Update talk information and speaker details
            </p>
        </div>
        <a href="{{ route('admin.talks') }}" style="background: #6c757d; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 600;">
            ← Back to Talks
        </a>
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

    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Edit Form -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
        <form method="POST" action="{{ route('admin.talks.update', $talk) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Talk Title *
                    </label>
                    <input type="text" name="title" value="{{ old('title', $talk->title) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., Innovation in African Tech">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Topic *
                    </label>
                    <input type="text" name="topic" value="{{ old('topic', $talk->topic) }}" required 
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
                          placeholder="Describe what this talk will cover...">{{ old('description', $talk->description) }}</textarea>
            </div>

            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Host/Speaker Information</h4>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Host Name *
                        </label>
                        <input type="text" name="host_name" value="{{ old('host_name', $talk->host_name) }}" required 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                               placeholder="e.g., Dr. Jane Doe">
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Host Title
                        </label>
                        <input type="text" name="host_title" value="{{ old('host_title', $talk->host_title) }}" 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                               placeholder="e.g., CEO, CTO, Professor">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Company/Organization
                        </label>
                        <input type="text" name="host_company" value="{{ old('host_company', $talk->host_company) }}" 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                               placeholder="e.g., TechCorp, University of Nairobi">
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Host Photo
                        </label>
                        <input type="file" name="host_image" accept="image/*" 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                        @if($talk->host_image_url)
                            <div style="margin-top: 10px;">
                                <img src="{{ $talk->host_image_url }}" alt="Current host photo" 
                                     style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                                <span style="font-size: 12px; color: var(--light-gray); margin-left: 10px;">Current photo</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Host Bio
                    </label>
                    <textarea name="host_bio" rows="3" 
                              style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                              placeholder="Brief biography of the host/speaker...">{{ old('host_bio', $talk->host_bio) }}</textarea>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Location *
                    </label>
                    <input type="text" name="location" value="{{ old('location', $talk->location) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="e.g., Nairobi, Kenya or Online">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Scheduled Date & Time *
                    </label>
                    <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $talk->scheduled_at->format('Y-m-d\TH:i')) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Duration (minutes) *
                    </label>
                    <input type="number" name="duration_minutes" min="15" max="480" value="{{ old('duration_minutes', $talk->duration_minutes) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Max Attendees
                    </label>
                    <input type="number" name="max_attendees" min="1" value="{{ old('max_attendees', $talk->max_attendees) }}" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="Leave empty for unlimited">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Status *
                    </label>
                    <select name="status" required 
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                        <option value="draft" {{ old('status', $talk->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $talk->status) === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="completed" {{ old('status', $talk->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $talk->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Registration Link
                    </label>
                    <input type="url" name="registration_link" value="{{ old('registration_link', $talk->registration_link) }}" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="https://example.com/register">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Tags (comma-separated)
                    </label>
                    <input type="text" name="tags" value="{{ old('tags', $talk->tags ? implode(', ', $talk->tags) : '') }}" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="innovation, tech, startup, AI">
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $talk->is_featured) ? 'checked' : '' }} style="margin-right: 10px; transform: scale(1.2);">
                    <span style="font-weight: 600; color: var(--dark-gray);">⭐ Feature this talk</span>
                </label>
                <div style="font-size: 12px; color: var(--light-gray); margin-top: 5px; margin-left: 25px;">
                    Featured talks appear prominently on the Aidia Talks page
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <a href="{{ route('admin.talks') }}" 
                   style="background: #6c757d; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; cursor: pointer;">
                    Cancel
                </a>
                <button type="submit"
                        style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    💾 Update Talk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
