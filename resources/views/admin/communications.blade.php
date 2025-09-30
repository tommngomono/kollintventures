@extends('layouts.dashboard')

@section('content')

<!-- Communications -->
<section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="max-width: 1000px; margin: 0 auto;">
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.communications.send') }}" style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 40px;">
                @csrf

                <!-- Recipient Groups -->
                <div style="margin-bottom: 30px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 15px; color: var(--dark-gray); font-size: 18px;">
                        Select Recipient Groups *
                    </label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-gray); border-radius: 8px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--primary-orange)'" onmouseout="this.style.borderColor='var(--border-gray)'">
                            <input type="checkbox" name="recipient_groups[]" value="all" style="margin-right: 12px; transform: scale(1.2);">
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray);">All Users</div>
                                <div style="font-size: 14px; color: var(--light-gray);">{{ $userCounts['all'] }} users</div>
                            </div>
                        </label>

                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-gray); border-radius: 8px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--primary-orange)'" onmouseout="this.style.borderColor='var(--border-gray)'">
                            <input type="checkbox" name="recipient_groups[]" value="entrepreneurs" style="margin-right: 12px; transform: scale(1.2);">
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray);">Entrepreneurs</div>
                                <div style="font-size: 14px; color: var(--light-gray);">{{ $userCounts['entrepreneurs'] }} users</div>
                            </div>
                        </label>

                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-gray); border-radius: 8px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--primary-orange)'" onmouseout="this.style.borderColor='var(--border-gray)'">
                            <input type="checkbox" name="recipient_groups[]" value="investors" style="margin-right: 12px; transform: scale(1.2);">
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray);">Investors</div>
                                <div style="font-size: 14px; color: var(--light-gray);">{{ $userCounts['investors'] }} users</div>
                            </div>
                        </label>

                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-gray); border-radius: 8px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--primary-orange)'" onmouseout="this.style.borderColor='var(--border-gray)'">
                            <input type="checkbox" name="recipient_groups[]" value="skilled_personnel" style="margin-right: 12px; transform: scale(1.2);">
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray);">Skilled Personnel</div>
                                <div style="font-size: 14px; color: var(--light-gray);">{{ $userCounts['skilled_personnel'] }} users</div>
                            </div>
                        </label>

                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-gray); border-radius: 8px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--primary-orange)'" onmouseout="this.style.borderColor='var(--border-gray)'">
                            <input type="checkbox" name="recipient_groups[]" value="verified" style="margin-right: 12px; transform: scale(1.2);">
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray);">Verified Users</div>
                                <div style="font-size: 14px; color: var(--light-gray);">{{ $userCounts['verified'] }} users</div>
                            </div>
                        </label>

                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-gray); border-radius: 8px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--primary-orange)'" onmouseout="this.style.borderColor='var(--border-gray)'">
                            <input type="checkbox" name="recipient_groups[]" value="unverified" style="margin-right: 12px; transform: scale(1.2);">
                            <div>
                                <div style="font-weight: 500; color: var(--dark-gray);">Unverified Users</div>
                                <div style="font-size: 14px; color: var(--light-gray);">{{ $userCounts['unverified'] }} users</div>
                            </div>
                        </label>
                    </div>
                    @error('recipient_groups')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 8px;">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email Subject -->
                <div style="margin-bottom: 25px;">
                    <label for="subject" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Email Subject *
                    </label>
                    <input 
                        type="text" 
                        id="subject" 
                        name="subject" 
                        value="{{ old('subject') }}" 
                        required
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                        placeholder="Enter email subject..."
                    >
                    @error('subject')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email Message -->
                <div style="margin-bottom: 30px;">
                    <label for="message" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Email Message *
                    </label>
                    <textarea 
                        id="message" 
                        name="message" 
                        rows="10"
                        required
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical; font-family: inherit;"
                        placeholder="Write your message here...

You can use line breaks and formatting.
The message will be sent exactly as typed."
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Preview Info -->
                <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
                    <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                        📧 Email Preview
                    </h4>
                    <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 10px;">
                        Your email will be sent with the Kollint Ventures branding and will include:
                    </p>
                    <ul style="color: var(--light-gray); font-size: 14px; line-height: 1.6; margin-left: 20px;">
                        <li>Kollint Ventures header and logo</li>
                        <li>Personalized greeting with recipient's name</li>
                        <li>Your message content</li>
                        <li>Your name as sender</li>
                        <li>Professional footer with contact information</li>
                    </ul>
                </div>

                <!-- Send Button -->
                <div style="text-align: center;">
                    <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 16px; font-weight: 600;">
                        Send Email Communication
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
// Add visual feedback for checkbox selection
document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const label = this.closest('label');
        if (this.checked) {
            label.style.borderColor = 'var(--primary-orange)';
            label.style.backgroundColor = '#fff5f0';
        } else {
            label.style.borderColor = 'var(--border-gray)';
            label.style.backgroundColor = 'white';
        }
    });
});

// Debug form submission
document.querySelector('form').addEventListener('submit', function(e) {
    console.log('Form submitted');
    const formData = new FormData(this);
    console.log('Form data:', Object.fromEntries(formData));
    
    // Check if at least one recipient group is selected
    const checkboxes = document.querySelectorAll('input[name="recipient_groups[]"]:checked');
    if (checkboxes.length === 0) {
        e.preventDefault();
        alert('Please select at least one recipient group.');
        return false;
    }
    
    // Check if subject and message are filled
    const subject = document.querySelector('input[name="subject"]').value.trim();
    const message = document.querySelector('textarea[name="message"]').value.trim();
    
    if (!subject) {
        e.preventDefault();
        alert('Please enter a subject.');
        return false;
    }
    
    if (!message) {
        e.preventDefault();
        alert('Please enter a message.');
        return false;
    }
});
</script>
@endsection
