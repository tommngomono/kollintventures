@extends('layouts.dashboard')

@section('page-title', 'Communications Management')

@section('content')
<div style="max-width: 1200px;">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Communications Management
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Send communications to entrepreneurs, investors, and other users
        </p>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
        
        <!-- Send Communication Form -->
        <div>
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 25px;">
                    Send Communication
                </h2>
                
                <form method="POST" action="{{ route('super-admin.send-communication') }}">
                    @csrf
                    
                    <!-- Communication Type -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--dark-gray);">
                            Communication Type
                        </label>
                        <select name="communication_mode" id="communicationMode" required onchange="toggleRecipientFields()" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px;">
                            <option value="">Select type</option>
                            <option value="individual">Individual Message</option>
                            <option value="group">Group Broadcast</option>
                        </select>
                    </div>

                    <!-- Individual Recipient -->
                    <div id="individualFields" style="display: none;">
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--dark-gray);">
                                Recipient
                            </label>
                            <select name="recipient_id" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px;">
                                <option value="">Select recipient</option>
                                @foreach($entrepreneurs as $entrepreneur)
                                    <option value="{{ $entrepreneur->id }}">{{ $entrepreneur->name }} ({{ $entrepreneur->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--dark-gray);">
                                Related Project (Optional)
                            </label>
                            <select name="company_id" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px;">
                                <option value="">Select project</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Group Recipients -->
                    <div id="groupFields" style="display: none;">
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--dark-gray);">
                                Target Groups
                            </label>
                            <div style="display: grid; gap: 10px;">
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="checkbox" name="target_groups[]" value="all" onchange="toggleAllUsers(this)">
                                    <span>All Users</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="checkbox" name="target_groups[]" value="entrepreneur" class="group-checkbox">
                                    <span>Entrepreneurs</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="checkbox" name="target_groups[]" value="investor" class="group-checkbox">
                                    <span>Investors</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="checkbox" name="target_groups[]" value="speaker" class="group-checkbox">
                                    <span>Speakers</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Message Type -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--dark-gray);">
                            Message Type
                        </label>
                        <select name="type" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px;">
                            <option value="project_update">Project Update</option>
                            <option value="general">General Communication</option>
                            <option value="announcement">Announcement</option>
                        </select>
                    </div>

                    <!-- Subject -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--dark-gray);">
                            Subject
                        </label>
                        <input type="text" 
                               name="subject" 
                               required 
                               maxlength="255"
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px;">
                    </div>

                    <!-- Message -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--dark-gray);">
                            Message
                        </label>
                        <textarea name="message" 
                                  required 
                                  rows="6" 
                                  maxlength="2000"
                                  placeholder="Write your message here..."
                                  style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 16px; resize: vertical;"></textarea>
                        <small style="color: var(--light-gray); font-size: 12px;">Maximum 2000 characters</small>
                    </div>

                    <!-- Send Options -->
                    <div style="margin-bottom: 25px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="send_email" value="1" checked>
                            <span style="font-weight: 500; color: var(--dark-gray);">Also send via email</span>
                        </label>
                    </div>

                    <button type="submit" 
                            style="width: 100%; background: var(--primary-orange); color: white; border: none; padding: 15px; border-radius: 4px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                            onmouseover="this.style.background='#d16a4a'" 
                            onmouseout="this.style.background='var(--primary-orange)'">
                        Send Communication
                    </button>
                </form>
            </div>
        </div>

        <!-- Recent Communications -->
        <div>
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 25px;">
                    Recent Communications
                </h2>

                @if($communications->count() > 0)
                    <div style="display: grid; gap: 20px;">
                        @foreach($communications as $communication)
                        <div style="border: 1px solid var(--border-gray); border-radius: 6px; padding: 20px;">
                            <!-- Header -->
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                                <div>
                                    <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                        {{ $communication->subject }}
                                    </h4>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span style="background: var(--bg-light); color: var(--primary-orange); padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                            {{ ucfirst(str_replace('_', ' ', $communication->type)) }}
                                        </span>
                                        @if($communication->is_broadcast)
                                            <span style="background: #e3f2fd; color: #1976d2; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                                Broadcast
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <span style="color: var(--light-gray); font-size: 12px;">
                                    {{ $communication->sent_at->format('M d, Y g:i A') }}
                                </span>
                            </div>

                            <!-- Recipients -->
                            <div style="margin-bottom: 15px;">
                                @if($communication->is_broadcast)
                                    <div style="color: var(--light-gray); font-size: 13px;">
                                        <strong>To:</strong> 
                                        @if(in_array('all', $communication->target_groups ?? []))
                                            All Users
                                        @else
                                            {{ implode(', ', array_map('ucfirst', $communication->target_groups ?? [])) }}
                                        @endif
                                        ({{ $communication->recipients_count }} recipients)
                                    </div>
                                @else
                                    <div style="color: var(--light-gray); font-size: 13px;">
                                        <strong>To:</strong> {{ $communication->recipient->name ?? 'N/A' }}
                                    </div>
                                @endif
                                
                                @if($communication->company)
                                    <div style="color: var(--light-gray); font-size: 13px;">
                                        <strong>Project:</strong> {{ $communication->company->name }}
                                    </div>
                                @endif
                            </div>

                            <!-- Message Preview -->
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin: 0;">
                                {{ Str::limit($communication->message, 120) }}
                            </p>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div style="margin-top: 25px; display: flex; justify-content: center;">
                        {{ $communications->links() }}
                    </div>
                @else
                    <div style="text-align: center; padding: 40px; color: var(--light-gray);">
                        <div style="font-size: 48px; margin-bottom: 15px;">📨</div>
                        <p>No communications sent yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function toggleRecipientFields() {
    const mode = document.getElementById('communicationMode').value;
    const individualFields = document.getElementById('individualFields');
    const groupFields = document.getElementById('groupFields');
    
    if (mode === 'individual') {
        individualFields.style.display = 'block';
        groupFields.style.display = 'none';
        
        // Make individual fields required
        document.querySelector('select[name="recipient_id"]').required = true;
        
        // Remove group field requirements
        document.querySelectorAll('input[name="target_groups[]"]').forEach(cb => {
            cb.required = false;
        });
    } else if (mode === 'group') {
        individualFields.style.display = 'none';
        groupFields.style.display = 'block';
        
        // Remove individual field requirements
        document.querySelector('select[name="recipient_id"]').required = false;
        
        // Make at least one group required (handled by form validation)
    } else {
        individualFields.style.display = 'none';
        groupFields.style.display = 'none';
    }
}

function toggleAllUsers(allCheckbox) {
    const groupCheckboxes = document.querySelectorAll('.group-checkbox');
    
    if (allCheckbox.checked) {
        groupCheckboxes.forEach(cb => {
            cb.checked = false;
            cb.disabled = true;
        });
    } else {
        groupCheckboxes.forEach(cb => {
            cb.disabled = false;
        });
    }
}

// Handle group checkbox changes
document.querySelectorAll('.group-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const allCheckbox = document.querySelector('input[value="all"]');
        if (this.checked && allCheckbox.checked) {
            allCheckbox.checked = false;
            document.querySelectorAll('.group-checkbox').forEach(gcb => {
                gcb.disabled = false;
            });
        }
    });
});
</script>
@endsection
