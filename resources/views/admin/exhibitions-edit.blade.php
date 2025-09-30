@extends('layouts.dashboard')

@section('title', 'Edit Exhibition')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                ✏️ Edit Exhibition
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Update exhibition details and settings
            </p>
        </div>
        <a href="{{ route('admin.exhibitions') }}" style="background: #6c757d; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 600;">
            ← Back to Exhibitions
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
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
        <form method="POST" action="{{ route('admin.exhibitions.update', $exhibition) }}">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Exhibition Name *
                    </label>
                    <input type="text" name="name" value="{{ old('name', $exhibition->name) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Theme *
                    </label>
                    <input type="text" name="theme" value="{{ old('theme', $exhibition->theme) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Description *
                </label>
                <textarea name="description" rows="4" required 
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;">{{ old('description', $exhibition->description) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Location *
                    </label>
                    <input type="text" name="location" value="{{ old('location', $exhibition->location) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Max Participants
                    </label>
                    <input type="number" name="max_participants" min="1" value="{{ old('max_participants', $exhibition->max_participants) }}" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Exhibition Date *
                    </label>
                    <input type="datetime-local" name="exhibition_date" value="{{ old('exhibition_date', $exhibition->exhibition_date->format('Y-m-d\TH:i')) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Registration Deadline *
                    </label>
                    <input type="datetime-local" name="registration_deadline" value="{{ old('registration_deadline', $exhibition->registration_deadline->format('Y-m-d\TH:i')) }}" required 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Contact Email
                    </label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $exhibition->contact_email) }}" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Contact Phone
                    </label>
                    <input type="tel" name="contact_phone" value="{{ old('contact_phone', $exhibition->contact_phone) }}" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Requirements
                </label>
                <textarea name="requirements" rows="3" 
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="List any specific requirements for participants...">{{ old('requirements', $exhibition->requirements) }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Prizes & Recognition
                </label>
                <textarea name="prizes" rows="3" 
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="Describe prizes, awards, or recognition for participants...">{{ old('prizes', $exhibition->prizes) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Tags (comma-separated)
                    </label>
                    <input type="text" name="tags" value="{{ old('tags', $exhibition->tags ? implode(', ', $exhibition->tags) : '') }}" 
                           style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                           placeholder="innovation, tech, startup, student">
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                        Status *
                    </label>
                    <select name="status" required 
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                        <option value="draft" {{ old('status', $exhibition->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $exhibition->status) === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="completed" {{ old('status', $exhibition->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $exhibition->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $exhibition->is_featured) ? 'checked' : '' }} style="margin-right: 10px; transform: scale(1.2);">
                    <span style="font-weight: 600; color: var(--dark-gray);">⭐ Feature this exhibition</span>
                </label>
                <div style="font-size: 12px; color: var(--light-gray); margin-top: 5px; margin-left: 25px;">
                    Featured exhibitions appear prominently on the exhibitions page
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <a href="{{ route('admin.exhibitions') }}" 
                   style="background: #6c757d; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; cursor: pointer;">
                    Cancel
                </a>
                <button type="submit"
                        style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    💾 Update Exhibition
                </button>
            </div>
        </form>
    </div>

    <!-- Exhibition Stats -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-top: 30px;">
        <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
            Exhibition Statistics
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div style="text-align: center; padding: 20px; background: var(--bg-light); border-radius: 8px;">
                <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                    {{ $exhibition->projects_count }}
                </div>
                <div style="font-size: 14px; color: var(--light-gray);">Total Applications</div>
            </div>
            
            <div style="text-align: center; padding: 20px; background: var(--bg-light); border-radius: 8px;">
                <div style="font-size: 24px; font-weight: 700; color: #28a745; margin-bottom: 5px;">
                    {{ $exhibition->approved_projects_count }}
                </div>
                <div style="font-size: 14px; color: var(--light-gray);">Approved Projects</div>
            </div>
            
            <div style="text-align: center; padding: 20px; background: var(--bg-light); border-radius: 8px;">
                <div style="font-size: 24px; font-weight: 700; color: #ffc107; margin-bottom: 5px;">
                    {{ $exhibition->pending_projects_count }}
                </div>
                <div style="font-size: 14px; color: var(--light-gray);">Pending Review</div>
            </div>
            
            <div style="text-align: center; padding: 20px; background: var(--bg-light); border-radius: 8px;">
                <div style="font-size: 24px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                    {{ $exhibition->exhibition_date->diffForHumans() }}
                </div>
                <div style="font-size: 14px; color: var(--light-gray);">Exhibition Date</div>
            </div>
        </div>
        
        @if($exhibition->projects_count > 0)
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('admin.exhibitions.participants', $exhibition) }}" class="btn btn-primary">
                Manage Applications
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
