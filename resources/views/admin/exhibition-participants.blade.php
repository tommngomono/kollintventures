@extends('layouts.dashboard')

@section('title', 'Exhibition Participants - ' . $exhibition->name)

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="margin-bottom: 30px;">
        <div style="margin-bottom: 15px;">
            <a href="{{ route('admin.exhibitions') }}" style="color: var(--primary-orange); text-decoration: none; font-weight: 500;">
                ← Back to Exhibitions
            </a>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: start; gap: 20px;">
            <div>
                <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                    👥 {{ $exhibition->name }} - Applications
                </h1>
                <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 10px;">
                    {{ $exhibition->theme }} • {{ $exhibition->formatted_date }}
                </p>
                <div style="display: flex; gap: 20px; font-size: 14px; color: var(--light-gray);">
                    <span>📝 {{ $projects->count() }} Total Applications</span>
                    <span>✅ {{ $projects->where('status', 'approved')->count() }} Approved</span>
                    <span>⏳ {{ $projects->where('status', 'pending')->count() }} Pending</span>
                    <span>❌ {{ $projects->where('status', 'rejected')->count() }} Rejected</span>
                </div>
            </div>
            
            <a href="{{ route('exhibitions.show', $exhibition) }}" target="_blank" class="btn btn-outline" style="padding: 10px 20px;">
                View Public Page
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Applications List -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; overflow: hidden;">
        @if($projects->count() > 0)
            @foreach($projects as $project)
            <div style="padding: 25px; border-bottom: 1px solid var(--border-gray); {{ $loop->last ? 'border-bottom: none;' : '' }}">
                <div style="display: flex; justify-content: space-between; align-items: start; gap: 20px;">
                    <!-- Project Info -->
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin: 0;">
                                {{ $project->project_title }}
                            </h3>
                            
                            <span style="background: {{ $project->status === 'approved' ? '#d4edda' : ($project->status === 'pending' ? '#fff3cd' : '#f8d7da') }}; 
                                         color: {{ $project->status === 'approved' ? '#155724' : ($project->status === 'pending' ? '#856404' : '#721c24') }}; 
                                         padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                {{ $project->status === 'approved' ? '✅ Approved' : ($project->status === 'pending' ? '⏳ Pending' : '❌ Rejected') }}
                            </span>
                            
                            @if($project->project_category)
                                <span style="background: var(--bg-light); color: var(--dark-gray); padding: 2px 8px; border-radius: 12px; font-size: 11px;">
                                    {{ $project->project_category }}
                                </span>
                            @endif
                        </div>
                        
                        <!-- Participant Info -->
                        <div style="margin-bottom: 15px;">
                            <div style="font-weight: 600; color: var(--primary-orange); margin-bottom: 5px;">
                                {{ $project->participant_name }}
                                @if($project->is_student)
                                    <span style="background: #e3f2fd; color: #1976d2; padding: 1px 6px; border-radius: 8px; font-size: 10px; margin-left: 5px;">STUDENT</span>
                                @endif
                            </div>
                            
                            <div style="display: flex; flex-wrap: wrap; gap: 15px; font-size: 14px; color: var(--light-gray);">
                                <span>📧 {{ $project->participant_email }}</span>
                                <span>📞 {{ $project->participant_phone }}</span>
                                @if($project->institution_name)
                                    <span>🎓 {{ $project->institution_name }}</span>
                                @endif
                                @if($project->course_of_study)
                                    <span>📚 {{ $project->course_of_study }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Project Description -->
                        <div style="margin-bottom: 15px;">
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                                {{ Str::limit($project->project_description, 200) }}
                            </p>
                        </div>
                        
                        <!-- Project Links -->
                        @if($project->demo_link || $project->video_demo_link)
                        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                            @if($project->demo_link)
                                <a href="{{ $project->demo_link }}" target="_blank" rel="noopener" 
                                   style="background: #e3f2fd; color: #1976d2; text-decoration: none; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                    🔗 Demo
                                </a>
                            @endif
                            @if($project->video_demo_link)
                                <a href="{{ $project->video_demo_link }}" target="_blank" rel="noopener" 
                                   style="background: #fce4ec; color: #c2185b; text-decoration: none; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                    🎥 Video
                                </a>
                            @endif
                        </div>
                        @endif
                        
                        <!-- Team Members -->
                        @if($project->team_members && count($project->team_members) > 0)
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 12px; color: var(--light-gray); margin-bottom: 5px;">Team Members:</div>
                            <div style="font-size: 14px; color: var(--dark-gray);">{{ $project->formatted_team_members }}</div>
                        </div>
                        @endif
                        
                        <!-- Admin Notes -->
                        @if($project->admin_notes)
                        <div style="background: #f8f9fa; border-left: 3px solid #6c757d; padding: 10px; margin-bottom: 15px;">
                            <div style="font-size: 12px; color: var(--light-gray); margin-bottom: 5px;">Admin Notes:</div>
                            <div style="font-size: 14px; color: var(--dark-gray);">{{ $project->admin_notes }}</div>
                        </div>
                        @endif
                        
                        <div style="font-size: 12px; color: var(--light-gray);">
                            Applied {{ $project->created_at->format('M j, Y \a\t g:i A') }}
                            @if($project->reviewed_at)
                                • Reviewed {{ $project->reviewed_at->format('M j, Y') }}
                                @if($project->reviewer)
                                    by {{ $project->reviewer->name }}
                                @endif
                            @endif
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div style="display: flex; flex-direction: column; gap: 10px; min-width: 120px;">
                        @if($project->status === 'pending')
                            <button onclick="updateProjectStatus({{ $project->id }}, 'approved')" 
                                    style="background: #28a745; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                                ✅ Approve
                            </button>
                            <button onclick="showRejectModal({{ $project->id }})" 
                                    style="background: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                                ❌ Reject
                            </button>
                        @elseif($project->status === 'approved')
                            <button onclick="showRejectModal({{ $project->id }})" 
                                    style="background: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                                ❌ Reject
                            </button>
                        @else
                            <button onclick="updateProjectStatus({{ $project->id }}, 'approved')" 
                                    style="background: #28a745; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                                ✅ Approve
                            </button>
                        @endif
                        
                        <button onclick="showNotesModal({{ $project->id }}, '{{ addslashes($project->admin_notes) }}')" 
                                style="background: #17a2b8; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                            📝 Notes
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div style="padding: 60px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 20px; opacity: 0.5;">📋</div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                    No Applications Yet
                </h3>
                <p style="color: var(--light-gray);">
                    Applications will appear here once participants start applying for this exhibition.
                </p>
            </div>
        @endif
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="background: white; max-width: 500px; margin: 100px auto; border-radius: 8px; padding: 25px;">
        <h3 style="margin-bottom: 20px;">Reject Application</h3>
        <form id="rejectForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="rejected">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Reason for Rejection</label>
                <textarea name="admin_notes" rows="4" required 
                          style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px; resize: vertical;"
                          placeholder="Please provide a reason for rejection..."></textarea>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeRejectModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #dc3545; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">
                    Reject Application
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Notes Modal -->
<div id="notesModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="background: white; max-width: 500px; margin: 100px auto; border-radius: 8px; padding: 25px;">
        <h3 style="margin-bottom: 20px;">Admin Notes</h3>
        <form id="notesForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" id="currentStatus">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Notes</label>
                <textarea name="admin_notes" id="notesTextarea" rows="4" 
                          style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px; resize: vertical;"
                          placeholder="Add notes about this application..."></textarea>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeNotesModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #17a2b8; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">
                    Save Notes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateProjectStatus(projectId, status) {
    if (confirm(`Are you sure you want to ${status} this application?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/exhibitions/projects/${projectId}/status`;
        form.innerHTML = `
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="${status}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function showRejectModal(projectId) {
    document.getElementById('rejectForm').action = `/admin/exhibitions/projects/${projectId}/status`;
    document.getElementById('rejectModal').style.display = 'block';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}

function showNotesModal(projectId, currentNotes) {
    document.getElementById('notesForm').action = `/admin/exhibitions/projects/${projectId}/status`;
    document.getElementById('notesTextarea').value = currentNotes;
    document.getElementById('notesModal').style.display = 'block';
}

function closeNotesModal() {
    document.getElementById('notesModal').style.display = 'none';
}

// Close modals when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});

document.getElementById('notesModal').addEventListener('click', function(e) {
    if (e.target === this) closeNotesModal();
});
</script>
@endpush
