@extends('layouts.dashboard')

@section('page-title', 'Skills & Teaming Portal')

@section('content')
<div style="max-width: 1200px;">
    <!-- Header -->
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 10px;">
            Skills & Teaming Portal
        </h1>
        <p style="color: var(--light-gray); font-size: 16px;">
            Showcase your skills and find projects that match your expertise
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

    <!-- Tabs -->
    <div style="margin-bottom: 30px;">
        <div style="border-bottom: 1px solid var(--border-gray);">
            <div style="display: flex; gap: 30px;">
                <button class="tab-btn active" onclick="showTab('skills')" style="padding: 15px 0; border: none; background: none; color: var(--primary-orange); font-weight: 600; font-size: 16px; border-bottom: 2px solid var(--primary-orange); cursor: pointer;">
                    My Skills
                </button>
                <button class="tab-btn" onclick="showTab('projects')" style="padding: 15px 0; border: none; background: none; color: var(--light-gray); font-weight: 600; font-size: 16px; cursor: pointer;">
                    Matching Projects ({{ $matchingProjects->count() }})
                </button>
                <button class="tab-btn" onclick="showTab('applications')" style="padding: 15px 0; border: none; background: none; color: var(--light-gray); font-weight: 600; font-size: 16px; cursor: pointer;">
                    My Applications ({{ $myApplications->count() }})
                </button>
            </div>
        </div>
    </div>

    <!-- My Skills Tab -->
    <div id="skills-tab" class="tab-content">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            <!-- Current Skills -->
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray);">
                        Your Skills
                    </h2>
                    <button onclick="showAddSkillModal()" class="btn btn-primary" style="padding: 10px 20px;">
                        Add Skill
                    </button>
                </div>

                @if($userSkills->count() > 0)
                    <div style="display: grid; gap: 20px;">
                        @foreach($userSkills as $skill)
                        <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                            <div style="display: flex; justify-content: between; align-items: flex-start; margin-bottom: 15px;">
                                <div style="flex: 1;">
                                    <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                                        {{ $skill->name }}
                                    </h3>
                                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                                        <span style="background: var(--primary-orange); color: white; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                            {{ ucfirst($skill->pivot->proficiency_level) }}
                                        </span>
                                        <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                            {{ $skill->category }}
                                        </span>
                                        @if($skill->pivot->years_experience)
                                            <span style="color: var(--light-gray); font-size: 13px;">
                                                {{ $skill->pivot->years_experience }} years experience
                                            </span>
                                        @endif
                                    </div>
                                    @if($skill->pivot->description)
                                        <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                                            {{ $skill->pivot->description }}
                                        </p>
                                    @endif
                                </div>
                                <div style="display: flex; gap: 10px;">
                                    <button onclick="editSkill({{ $skill->id }}, '{{ $skill->pivot->proficiency_level }}', {{ $skill->pivot->years_experience ?? 'null' }}, '{{ addslashes($skill->pivot->description ?? '') }}')" style="background: none; border: 1px solid var(--border-gray); color: var(--dark-gray); padding: 6px 12px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('skills.remove', $skill) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Remove this skill?')" style="background: none; border: 1px solid #dc3545; color: #dc3545; padding: 6px 12px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            @if($skill->companies->count() > 0)
                                <div style="border-top: 1px solid var(--border-gray); padding-top: 15px;">
                                    <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                                        Projects seeking this skill:
                                    </h4>
                                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                        @foreach($skill->companies->take(3) as $company)
                                            <a href="{{ route('skills.project', $company) }}" style="background: var(--bg-light); color: var(--dark-gray); padding: 4px 8px; border-radius: 12px; font-size: 11px; text-decoration: none;">
                                                {{ $company->name }}
                                            </a>
                                        @endforeach
                                        @if($skill->companies->count() > 3)
                                            <span style="color: var(--light-gray); font-size: 11px;">+{{ $skill->companies->count() - 3 }} more</span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @else
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 60px; text-align: center;">
                        <div style="font-size: 48px; margin-bottom: 20px;">🛠️</div>
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                            No skills added yet
                        </h3>
                        <p style="color: var(--light-gray); font-size: 16px; margin-bottom: 25px;">
                            Add your skills to find matching projects and collaboration opportunities.
                        </p>
                        <button onclick="showAddSkillModal()" class="btn btn-primary">
                            Add Your First Skill
                        </button>
                    </div>
                @endif
            </div>

            <!-- Skill Categories -->
            <div>
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Available Skills
                </h3>
                
                @foreach($allSkills as $category => $skills)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                    <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        {{ ucfirst($category) }}
                    </h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach($skills as $skill)
                            <button onclick="quickAddSkill({{ $skill->id }}, '{{ $skill->name }}')" 
                                    style="background: var(--bg-light); color: var(--dark-gray); border: 1px solid var(--border-gray); padding: 6px 12px; border-radius: 15px; font-size: 12px; cursor: pointer; transition: all 0.2s;"
                                    onmouseover="this.style.background='var(--primary-orange)'; this.style.color='white';"
                                    onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--dark-gray)';">
                                {{ $skill->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Matching Projects Tab -->
    <div id="projects-tab" class="tab-content" style="display: none;">
        @if($matchingProjects->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px;">
                @foreach($matchingProjects as $project)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                    <!-- Project Header -->
                    <div style="display: flex; align-items: center; margin-bottom: 20px;">
                        <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; margin-right: 15px;">
                            {{ substr($project->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ $project->name }}
                            </h3>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="background: var(--bg-light); color: var(--primary-orange); padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    {{ $project->industry }}
                                </span>
                                <span style="color: var(--light-gray); font-size: 12px;">{{ ucfirst($project->stage) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin-bottom: 20px;">
                        {{ Str::limit($project->description, 120) }}
                    </p>

                    <!-- Required Skills -->
                    <div style="margin-bottom: 20px;">
                        <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                            Skills Needed:
                        </h4>
                        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                            @foreach($project->requiredSkills as $skill)
                                <span style="background: {{ in_array($skill->id, $userSkills->pluck('id')->toArray()) ? 'var(--primary-orange)' : 'var(--bg-light)' }}; 
                                             color: {{ in_array($skill->id, $userSkills->pluck('id')->toArray()) ? 'white' : 'var(--dark-gray)' }}; 
                                             padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                    {{ $skill->name }}
                                    @if($skill->pivot->is_required)
                                        *
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Founder & Action -->
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid var(--border-gray);">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 30px; height: 30px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 12px; margin-right: 8px;">
                                {{ substr($project->founder->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray); font-size: 13px;">{{ $project->founder->name }}</div>
                                <div style="color: var(--light-gray); font-size: 11px;">Founder</div>
                            </div>
                        </div>
                        
                        <a href="{{ route('skills.project', $project) }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 13px;">
                            View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 60px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 20px;">🔍</div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No matching projects found
                </h3>
                <p style="color: var(--light-gray); font-size: 16px;">
                    Add more skills to your profile to find projects that match your expertise.
                </p>
            </div>
        @endif
    </div>

    <!-- My Applications Tab -->
    <div id="applications-tab" class="tab-content" style="display: none;">
        @if($myApplications->count() > 0)
            <div style="display: grid; gap: 20px;">
                @foreach($myApplications as $application)
                <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                                {{ $application->company->name }}
                            </h3>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                                <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 500; 
                                    {{ $application->status === 'accepted' ? 'background: #d4edda; color: #155724;' : 
                                       ($application->status === 'rejected' ? 'background: #f8d7da; color: #721c24;' : 
                                       'background: #fff3cd; color: #856404;') }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                                <span style="color: var(--light-gray); font-size: 12px;">
                                    Applied {{ $application->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin-bottom: 15px;">
                        <strong>Your message:</strong> {{ Str::limit($application->message, 150) }}
                    </p>

                    @if($application->admin_notes)
                        <div style="background: var(--bg-light); padding: 15px; border-radius: 6px; margin-top: 15px;">
                            <strong style="color: var(--dark-gray); font-size: 14px;">Admin Notes:</strong>
                            <p style="color: var(--light-gray); font-size: 13px; margin: 5px 0 0 0;">{{ $application->admin_notes }}</p>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 60px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 20px;">📝</div>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                    No applications yet
                </h3>
                <p style="color: var(--light-gray); font-size: 16px;">
                    Apply to join projects that match your skills and interests.
                </p>
            </div>
        @endif
    </div>
</div>

<!-- Add Skill Modal -->
<div id="addSkillModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 8px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 style="margin-bottom: 20px;">Add Skill</h3>
        <form method="POST" action="{{ route('skills.add') }}">
            @csrf
            <input type="hidden" name="skill_id" id="modalSkillId">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Skill</label>
                <select name="skill_id" id="skillSelect" style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                    <option value="">Select a skill</option>
                    @foreach($allSkills as $category => $skills)
                        <optgroup label="{{ ucfirst($category) }}">
                            @foreach($skills as $skill)
                                <option value="{{ $skill->id }}">{{ $skill->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Proficiency Level</label>
                <select name="proficiency_level" required style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                    <option value="beginner">Beginner</option>
                    <option value="intermediate" selected>Intermediate</option>
                    <option value="advanced">Advanced</option>
                    <option value="expert">Expert</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Years of Experience</label>
                <input type="number" name="years_experience" min="0" max="50" style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Description (Optional)</label>
                <textarea name="description" rows="3" placeholder="Describe your experience with this skill..." style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px; resize: vertical;"></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeAddSkillModal()" style="padding: 10px 20px; border: 1px solid var(--border-gray); background: white; border-radius: 4px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                    Add Skill
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = 'none';
    });
    
    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.style.color = 'var(--light-gray)';
        btn.style.borderBottom = 'none';
    });
    
    // Show selected tab content
    document.getElementById(tabName + '-tab').style.display = 'block';
    
    // Add active class to selected tab button
    event.target.style.color = 'var(--primary-orange)';
    event.target.style.borderBottom = '2px solid var(--primary-orange)';
}

function showAddSkillModal() {
    document.getElementById('addSkillModal').style.display = 'block';
}

function closeAddSkillModal() {
    document.getElementById('addSkillModal').style.display = 'none';
    document.getElementById('skillSelect').value = '';
    document.getElementById('modalSkillId').value = '';
}

function quickAddSkill(skillId, skillName) {
    document.getElementById('modalSkillId').value = skillId;
    document.getElementById('skillSelect').value = skillId;
    showAddSkillModal();
}

function editSkill(skillId, level, experience, description) {
    // Implementation for edit skill modal would go here
    alert('Edit functionality would open a modal similar to add skill');
}

// Close modal when clicking outside
document.getElementById('addSkillModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddSkillModal();
    }
});
</script>
@endsection
