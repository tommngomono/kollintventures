@extends('layouts.dashboard')

@section('title', 'Exhibitions Management')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                🏛️ Exhibitions Management
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Create and manage exhibitions for student and entrepreneur projects
            </p>
        </div>
        <button onclick="openExhibitionModal()" class="btn btn-primary" style="padding: 12px 24px; font-size: 14px; font-weight: 600;">
            + Create Exhibition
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

    <!-- Exhibitions List -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; overflow: hidden;">
        @if($exhibitions->count() > 0)
            @foreach($exhibitions as $exhibition)
            <div style="padding: 25px; border-bottom: 1px solid var(--border-gray); {{ $loop->last ? 'border-bottom: none;' : '' }}">
                <div style="display: flex; justify-content: space-between; align-items: start; gap: 20px;">
                    <!-- Exhibition Info -->
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin: 0;">
                                {{ $exhibition->name }}
                            </h3>
                            
                            @if($exhibition->is_featured)
                                <span style="background: var(--primary-orange); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    ⭐ Featured
                                </span>
                            @endif
                            
                            <span style="background: {{ $exhibition->status === 'published' ? '#d4edda' : ($exhibition->status === 'draft' ? '#fff3cd' : '#f8d7da') }}; 
                                         color: {{ $exhibition->status === 'published' ? '#155724' : ($exhibition->status === 'draft' ? '#856404' : '#721c24') }}; 
                                         padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                {{ ucfirst($exhibition->status) }}
                            </span>
                        </div>
                        
                        <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 15px; line-height: 1.5;">
                            <strong>Theme:</strong> {{ $exhibition->theme }}
                        </p>
                        
                        <div style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px; color: var(--light-gray); margin-bottom: 15px;">
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📅</span>
                                <span>{{ $exhibition->formatted_date }}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📍</span>
                                <span>{{ $exhibition->location }}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>👥</span>
                                <span>{{ $exhibition->approved_projects_count }} approved</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>⏳</span>
                                <span>{{ $exhibition->pending_projects_count }} pending</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📝</span>
                                <span>{{ $exhibition->projects_count }} total applications</span>
                            </div>
                        </div>
                        
                        <div style="font-size: 12px; color: var(--light-gray);">
                            Created {{ $exhibition->created_at->format('M j, Y') }} by {{ $exhibition->creator->name }}
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        @if($exhibition->projects_count > 0)
                            <a href="{{ route('admin.exhibitions.participants', $exhibition) }}" 
                               style="background: #17a2b8; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; font-size: 12px; font-weight: 500;">
                                View Applications ({{ $exhibition->projects_count }})
                            </a>
                        @endif
                        
                        <a href="{{ route('exhibitions.show', $exhibition) }}" target="_blank"
                           style="background: #6c757d; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; font-size: 12px; font-weight: 500;">
                            Preview
                        </a>
                        
                        <button onclick="editExhibition({{ $exhibition->id }})" 
                                style="background: #28a745; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                            Edit
                        </button>
                        
                        <button onclick="deleteExhibition({{ $exhibition->id }}, '{{ $exhibition->name }}')" 
                                style="background: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div style="padding: 60px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 20px; opacity: 0.5;">🏛️</div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    No Exhibitions Yet
                </h3>
                <p style="color: var(--light-gray); margin-bottom: 20px;">
                    Create your first exhibition to start showcasing student and entrepreneur projects.
                </p>
                <button onclick="openExhibitionModal()" class="btn btn-primary">
                    Create First Exhibition
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Create/Edit Exhibition Modal -->
<div id="exhibitionModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto;">
    <div style="background: white; max-width: 700px; margin: 50px auto; border-radius: 8px; position: relative;">
        <div style="padding: 25px; border-bottom: 1px solid var(--border-gray); display: flex; justify-content: space-between; align-items: center;">
            <h3 id="modalTitle" style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin: 0;">
                Create New Exhibition
            </h3>
            <button onclick="closeExhibitionModal()" style="background: none; border: none; font-size: 24px; color: var(--light-gray); cursor: pointer;">×</button>
        </div>

        <div style="padding: 25px;">
            <form id="exhibitionForm" method="POST" action="{{ route('admin.exhibitions.store') }}">
                @csrf
                <div id="methodField"></div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Exhibition Name *</label>
                        <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px;">
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Theme *</label>
                        <input type="text" name="theme" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">Description *</label>
                    <textarea name="description" rows="4" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; resize: vertical;"></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Location *</label>
                        <input type="text" name="location" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px;">
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Max Participants</label>
                        <input type="number" name="max_participants" min="1" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Exhibition Date *</label>
                        <input type="datetime-local" name="exhibition_date" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px;">
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Registration Deadline *</label>
                        <input type="datetime-local" name="registration_deadline" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Contact Email</label>
                        <input type="email" name="contact_email" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px;">
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Status *</label>
                        <select name="status" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px;">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1" style="margin-right: 10px; transform: scale(1.2);">
                        <span style="font-weight: 600;">⭐ Feature this exhibition</span>
                    </label>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeExhibitionModal()" style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer;">
                        Cancel
                    </button>
                    <button type="submit" id="submitButton" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                        🏛️ Create Exhibition
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openExhibitionModal() {
    document.getElementById('modalTitle').textContent = 'Create New Exhibition';
    document.getElementById('exhibitionForm').action = '{{ route("admin.exhibitions.store") }}';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('submitButton').textContent = '🏛️ Create Exhibition';
    document.getElementById('exhibitionForm').reset();
    document.getElementById('exhibitionModal').style.display = 'block';
}

function closeExhibitionModal() {
    document.getElementById('exhibitionModal').style.display = 'none';
}

function editExhibition(exhibitionId) {
    window.location.href = `/admin/exhibitions/${exhibitionId}/edit`;
}

function deleteExhibition(exhibitionId, exhibitionName) {
    if (confirm(`Are you sure you want to delete "${exhibitionName}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/exhibitions/${exhibitionId}`;
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

// Close modal when clicking outside
document.getElementById('exhibitionModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeExhibitionModal();
    }
});
</script>
@endpush
