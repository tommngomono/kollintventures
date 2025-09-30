@extends('layouts.dashboard')

@section('content')
<!-- Skills -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1000px; margin: 0 auto;">
            <div style="text-align: right; margin-bottom: 30px;">
                <button onclick="openAddSkillModal()" class="btn btn-primary">
                    Add New Skill
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Current Skills -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 1000px; margin: 0 auto;">

            @if($userSkills->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 20px;">
                    @foreach($userSkills as $userSkill)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px;">
                        <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 15px;">
                            <div style="flex: 1;">
                                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                                    {{ $userSkill->name }}
                                </h3>
                                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                                    <span style="background: var(--primary-orange); color: white; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                        {{ ucfirst($userSkill->pivot->proficiency_level) }}
                                    </span>
                                    <span style="background: var(--bg-light); color: var(--dark-gray); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                        {{ $userSkill->pivot->years_experience }} years
                                    </span>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('skilled-personnel.skills.remove', $userSkill) }}" style="margin-left: 15px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Remove this skill?')" style="background: none; border: none; color: #e74c3c; cursor: pointer; font-size: 16px;">
                                    ✕
                                </button>
                            </form>
                        </div>
                        
                        @if($userSkill->pivot->description)
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5;">
                                {{ $userSkill->pivot->description }}
                            </p>
                        @endif
                    </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 60px 20px; background: #f7f7f7; border-radius: 8px;">
                    <div style="font-size: 48px; margin-bottom: 20px;">🎯</div>
                    <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        No Skills Added Yet
                    </h3>
                    <p style="color: var(--light-gray); margin-bottom: 20px;">
                        Add your skills to get matched with relevant project opportunities
                    </p>
                    <button onclick="openAddSkillModal()" class="btn btn-primary">
                        Add Your First Skill
                    </button>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Add Skill Modal -->
<div id="addSkillModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 8px; padding: 30px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">Add New Skill</h3>
            <button onclick="closeAddSkillModal()" style="background: none; border: none; font-size: 24px; color: var(--light-gray); cursor: pointer;">×</button>
        </div>

        <form method="POST" action="{{ route('skilled-personnel.skills.add') }}">
            @csrf
            
            <!-- Skill Selection -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Skill *
                </label>
                <select name="skill_id" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                    <option value="">Select a skill</option>
                    @foreach($availableSkills->groupBy('category') as $category => $skills)
                        <optgroup label="{{ ucfirst($category) }}">
                            @foreach($skills as $skill)
                                <option value="{{ $skill->id }}">{{ $skill->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <!-- Proficiency Level -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Proficiency Level *
                </label>
                <select name="proficiency_level" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;">
                    <option value="">Select level</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                    <option value="expert">Expert</option>
                </select>
            </div>

            <!-- Years of Experience -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Years of Experience *
                </label>
                <input type="number" name="years_experience" min="0" max="50" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;" placeholder="0">
            </div>

            <!-- Description -->
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Description (Optional)
                </label>
                <textarea name="description" rows="3" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;" placeholder="Describe your experience with this skill..."></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Add Skill
            </button>
        </form>
    </div>
</div>

<script>
function openAddSkillModal() {
    document.getElementById('addSkillModal').style.display = 'flex';
}

function closeAddSkillModal() {
    document.getElementById('addSkillModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('addSkillModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddSkillModal();
    }
});
</script>
@endsection
