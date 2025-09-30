@extends('layouts.dashboard')

@section('content')
<!-- Opportunities -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
        </div>
    </div>
</section>

<!-- Opportunities Grid -->
<section style="padding: 40px 0; background: white;">
    <div class="container">
        <div style="max-width: 1200px; margin: 0 auto;">
            @if($opportunities->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px; margin-bottom: 40px;">
                    @foreach($opportunities as $opportunity)
                    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.05)'">
                        <!-- Project Header -->
                        <div style="display: flex; align-items: center; margin-bottom: 20px;">
                            @if($opportunity->logo)
                                <img src="{{ $opportunity->logo }}" alt="{{ $opportunity->name }}" style="width: 60px; height: 60px; border-radius: 12px; margin-right: 20px; object-fit: cover;">
                            @else
                                <div style="width: 60px; height: 60px; background: var(--primary-orange); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 24px; margin-right: 20px;">
                                    {{ substr($opportunity->name, 0, 1) }}
                                </div>
                            @endif
                            <div style="flex: 1;">
                                <h3 style="font-size: 20px; font-weight: 700; color: var(--dark-gray); margin-bottom: 8px;">
                                    {{ $opportunity->name }}
                                </h3>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span style="background: var(--primary-orange); color: white; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                        {{ ucfirst($opportunity->stage) }}
                                    </span>
                                    <span style="background: var(--bg-light); color: var(--primary-orange); padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                        {{ $opportunity->industry }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <p style="color: var(--light-gray); font-size: 15px; line-height: 1.6; margin-bottom: 25px;">
                            {{ Str::limit($opportunity->description, 150) }}
                        </p>

                        <!-- Required Skills -->
                        <div style="margin-bottom: 25px;">
                            <div style="font-size: 14px; font-weight: 600; color: var(--dark-gray); margin-bottom: 12px;">
                                Skills Needed:
                            </div>
                            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                @foreach($opportunity->requiredSkills->take(4) as $skill)
                                    <span style="background: var(--bg-light); color: var(--primary-orange); padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                        {{ $skill->name }}
                                    </span>
                                @endforeach
                                @if($opportunity->requiredSkills->count() > 4)
                                    <span style="color: var(--light-gray); font-size: 12px; padding: 6px 12px;">
                                        +{{ $opportunity->requiredSkills->count() - 4 }} more
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Funding Progress -->
                        @if($opportunity->funding_goal)
                            <div style="margin-bottom: 25px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 14px; font-weight: 600; color: var(--dark-gray);">Funding Progress</span>
                                    <span style="font-size: 14px; color: var(--light-gray);">
                                        ${{ number_format($opportunity->funding_raised) }} / ${{ number_format($opportunity->funding_goal) }}
                                    </span>
                                </div>
                                <div style="width: 100%; height: 6px; background: var(--bg-light); border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; background: var(--primary-orange); width: {{ $opportunity->funding_progress }}%; transition: width 0.3s;"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Founder & Apply Button -->
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                            <div style="display: flex; align-items: center;">
                                <div style="width: 35px; height: 35px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                                    <span style="font-size: 14px; font-weight: 600; color: var(--primary-orange);">
                                        {{ substr($opportunity->founder->name ?? 'F', 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <div style="font-size: 13px; font-weight: 500; color: var(--dark-gray);">
                                        {{ $opportunity->founder->name ?? 'Founder' }}
                                    </div>
                                    <div style="font-size: 11px; color: var(--light-gray);">Founder</div>
                                </div>
                            </div>
                            <button onclick="openApplyModal({{ $opportunity->id }}, '{{ $opportunity->name }}')" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
                                Apply
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="display: flex; justify-content: center;">
                    {{ $opportunities->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 80px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">💼</div>
                    <h3 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">
                        No Opportunities Found
                    </h3>
                    <p style="color: var(--light-gray); margin-bottom: 30px; max-width: 400px; margin-left: auto; margin-right: auto;">
                        Add more skills to your profile to get matched with relevant project opportunities.
                    </p>
                    <a href="{{ route('skilled-personnel.skills') }}" class="btn btn-primary">
                        Manage Your Skills
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Apply Modal -->
<div id="applyModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">Apply to Project</h3>
            <button onclick="closeApplyModal()" style="background: none; border: none; font-size: 24px; color: var(--light-gray); cursor: pointer;">×</button>
        </div>

        <form id="applyForm" method="POST">
            @csrf
            <input type="hidden" id="companyId" name="company_id">
            
            <!-- Project Name Display -->
            <div style="background: var(--bg-light); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <div style="font-size: 14px; color: var(--light-gray); margin-bottom: 5px;">Applying to:</div>
                <div id="projectName" style="font-size: 16px; font-weight: 600; color: var(--dark-gray);"></div>
            </div>

            <!-- Skills Selection -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Skills You'll Contribute *
                </label>
                <div id="skillsCheckboxes" style="max-height: 150px; overflow-y: auto; border: 1px solid var(--border-gray); border-radius: 4px; padding: 15px;">
                    <!-- Skills will be populated by JavaScript -->
                </div>
            </div>

            <!-- Application Message -->
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                    Why are you interested in this project? *
                </label>
                <textarea name="message" rows="4" required style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;" placeholder="Tell them about your experience and why you'd be a great fit for this project..."></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Submit Application
            </button>
        </form>
    </div>
</div>

<script>
let userSkills = @json(auth()->user()->skills->pluck('id'));

function openApplyModal(companyId, projectName) {
    document.getElementById('companyId').value = companyId;
    document.getElementById('projectName').textContent = projectName;
    document.getElementById('applyForm').action = `/skilled-personnel/apply/${companyId}`;
    
    // Populate skills checkboxes
    const skillsContainer = document.getElementById('skillsCheckboxes');
    skillsContainer.innerHTML = '';
    
    @json(auth()->user()->skills).forEach(skill => {
        const div = document.createElement('div');
        div.style.marginBottom = '8px';
        div.innerHTML = `
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" name="skills[]" value="${skill.id}" style="margin-right: 8px;">
                <span style="font-size: 14px;">${skill.name}</span>
            </label>
        `;
        skillsContainer.appendChild(div);
    });
    
    document.getElementById('applyModal').style.display = 'flex';
}

function closeApplyModal() {
    document.getElementById('applyModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('applyModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeApplyModal();
    }
});
</script>
@endsection
