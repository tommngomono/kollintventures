@extends('layouts.app')

@section('content')

<!-- Exhibition Header -->
<section style="padding: 60px 0; background: linear-gradient(135deg, var(--primary-orange), #d16a4a); color: white;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 15px;">
                🏛️ {{ $exhibition->name }}
            </h1>
            
            <p style="font-size: 18px; opacity: 0.9; margin-bottom: 30px;">
                {{ $exhibition->theme }}
            </p>
            
            <div style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; margin-bottom: 30px;">
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: 700;">{{ $exhibition->formatted_date }}</div>
                    <div style="font-size: 14px; opacity: 0.8;">Exhibition Date</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: 700;">{{ $exhibition->location }}</div>
                    <div style="font-size: 14px; opacity: 0.8;">Location</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: 700;">{{ $exhibition->approved_participants_count }}</div>
                    <div style="font-size: 14px; opacity: 0.8;">Participants</div>
                </div>
            </div>

            @if($exhibition->isRegistrationOpen())
                <button onclick="openParticipationModal()" class="btn btn-light" style="padding: 15px 30px; font-size: 16px; font-weight: 600;">
                    🚀 Participate Now
                </button>
            @else
                <div style="background: rgba(255,255,255,0.2); padding: 12px 24px; border-radius: 8px; display: inline-block;">
                    Registration Closed
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Exhibition Content -->
<section style="padding: 60px 0;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <!-- Description -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    About This Exhibition
                </h2>
                <div style="color: var(--light-gray); font-size: 16px; line-height: 1.7;">
                    {!! nl2br(e($exhibition->description)) !!}
                </div>
            </div>

            <!-- Event Details -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 25px; margin-bottom: 30px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Event Details
                </h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div>
                        <div style="font-weight: 600; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">📅 Date</div>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ $exhibition->exhibition_date->format('F j, Y') }}</div>
                    </div>
                    
                    <div>
                        <div style="font-weight: 600; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">⏰ Deadline</div>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ $exhibition->formatted_deadline }}</div>
                    </div>
                    
                    <div>
                        <div style="font-weight: 600; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">📍 Location</div>
                        <div style="color: var(--light-gray); font-size: 14px;">{{ $exhibition->location }}</div>
                    </div>
                    
                    <div>
                        <div style="font-weight: 600; color: var(--dark-gray); font-size: 14px; margin-bottom: 5px;">👥 Participants</div>
                        <div style="color: var(--light-gray); font-size: 14px;">
                            {{ $exhibition->approved_participants_count }}
                            @if($exhibition->max_participants) / {{ $exhibition->max_participants }} @endif
                        </div>
                    </div>
                </div>
            </div>

            @if($exhibition->approved_participants_count > 0)
            <div style="text-align: center; margin-bottom: 40px;">
                <a href="{{ route('exhibitions.projects', $exhibition) }}" class="btn btn-primary">
                    View Participating Projects
                </a>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Participation Modal -->
<div id="participationModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto;">
    <div style="background: white; max-width: 600px; margin: 50px auto; border-radius: 8px; position: relative;">
        <div style="padding: 25px; border-bottom: 1px solid var(--border-gray); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin: 0;">
                🚀 Apply for {{ $exhibition->name }}
            </h3>
            <button onclick="closeParticipationModal()" style="background: none; border: none; font-size: 24px; color: var(--light-gray); cursor: pointer;">×</button>
        </div>

        <div style="padding: 25px;">
            <form method="POST" action="{{ route('exhibitions.apply', $exhibition) }}">
                @csrf
                
                <!-- Personal Information -->
                <div style="margin-bottom: 20px;">
                    <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 15px;">Personal Information</h4>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Name *</label>
                            <input type="text" name="participant_name" value="{{ old('participant_name') }}" required 
                                   style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;"
                                   placeholder="Your full name">
                        </div>
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Email *</label>
                            <input type="email" name="participant_email" value="{{ old('participant_email') }}" required 
                                   style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;"
                                   placeholder="your.email@example.com">
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 5px;">Phone *</label>
                        <input type="tel" name="participant_phone" value="{{ old('participant_phone') }}" required 
                               style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;"
                               placeholder="+254 700 000 000">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" name="is_student" value="1" {{ old('is_student') ? 'checked' : '' }} 
                                   onchange="toggleStudentFields()" style="margin-right: 10px;">
                            <span>I am a student</span>
                        </label>
                    </div>
                    
                    <div id="studentFields" style="display: none;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Institution</label>
                                <input type="text" name="institution_name" value="{{ old('institution_name') }}" 
                                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Course</label>
                                <input type="text" name="course_of_study" value="{{ old('course_of_study') }}" 
                                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project Information -->
                <div style="margin-bottom: 20px;">
                    <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 15px;">Project Information</h4>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 5px;">Project Title *</label>
                        <input type="text" name="project_title" value="{{ old('project_title') }}" required 
                               style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 5px;">Project Description *</label>
                        <textarea name="project_description" rows="4" required 
                                  style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px; resize: vertical;">{{ old('project_description') }}</textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Demo Link</label>
                            <input type="url" name="demo_link" value="{{ old('demo_link') }}" 
                                   style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                        </div>
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Video Demo</label>
                            <input type="url" name="video_demo_link" value="{{ old('video_demo_link') }}" 
                                   style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 4px;">
                        </div>
                    </div>
                </div>

                <div style="text-align: center; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                    <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">
                        🚀 Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openParticipationModal() {
    document.getElementById('participationModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeParticipationModal() {
    document.getElementById('participationModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function toggleStudentFields() {
    const checkbox = document.querySelector('input[name="is_student"]');
    const fields = document.getElementById('studentFields');
    fields.style.display = checkbox.checked ? 'block' : 'none';
}

// Close modal when clicking outside
document.getElementById('participationModal').addEventListener('click', function(e) {
    if (e.target === this) closeParticipationModal();
});

document.addEventListener('DOMContentLoaded', function() {
    toggleStudentFields();
    @if(session('success') || session('error') || $errors->any())
        openParticipationModal();
    @endif
});
</script>
@endpush
