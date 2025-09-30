@extends('layouts.dashboard')

@section('title', 'Document Management')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                Document Management
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Review and sign legal documents requiring admin approval
            </p>
        </div>
    </div>

    @if($documents->count() > 0)
        <div style="display: grid; gap: 25px;">
            @foreach($documents as $document)
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
                <!-- Document Header -->
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            {{ $document->name }}
                        </h3>
                        <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 10px;">
                            {{ $document->company->name }} • {{ ucfirst($document->file_type) }} Document
                        </div>
                        @if($document->description)
                        <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin-bottom: 15px;">
                            {{ $document->description }}
                        </p>
                        @endif
                    </div>
                    
                    <!-- Status Badge -->
                    <div style="text-align: right;">
                        @if($document->getNextRequiredSigner() === 'admin')
                            <span style="background: #fff3cd; color: #856404; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                ⏳ Awaiting Admin Signature
                            </span>
                        @else
                            <span style="background: #e2e3e5; color: #6c757d; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                📋 In Progress
                            </span>
                        @endif
                        <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                            Uploaded {{ $document->created_at->format('M j, Y') }}
                        </div>
                    </div>
                </div>

                <!-- Document Details -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
                    <div>
                        <!-- Company Information -->
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Company Information</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Company</div>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->company->name }}</div>
                                </div>
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Industry</div>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->company->industry }}</div>
                                </div>
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Founder</div>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->company->founder->name }}</div>
                                </div>
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Contact</div>
                                    <div style="color: var(--primary-orange); font-size: 14px;">
                                        <a href="mailto:{{ $document->company->founder->email }}" style="text-decoration: none; color: inherit;">
                                            {{ $document->company->founder->email }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Investor Information -->
                        @if($document->specificInvestor)
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Specific Investor</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Name</div>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->specificInvestor->name }}</div>
                                </div>
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Email</div>
                                    <div style="color: var(--primary-orange); font-size: 14px;">
                                        <a href="mailto:{{ $document->specificInvestor->email }}" style="text-decoration: none; color: inherit;">
                                            {{ $document->specificInvestor->email }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Signing Progress -->
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Signing Progress</h4>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <!-- Entrepreneur -->
                                <div style="display: flex; align-items: center; padding: 10px; background: white; border-radius: 6px;">
                                    <div style="width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; 
                                        {{ $document->entrepreneur_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #f8d7da; color: #721c24;' }}">
                                        {{ $document->entrepreneur_signed_at ? '✓' : '○' }}
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-weight: 500; color: var(--dark-gray);">Entrepreneur</div>
                                        <div style="font-size: 12px; color: var(--light-gray);">
                                            {{ $document->entrepreneur_signed_at ? 'Signed ' . $document->entrepreneur_signed_at->format('M j, Y') : 'Pending signature' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Investor -->
                                @if($document->specific_investor_id)
                                <div style="display: flex; align-items: center; padding: 10px; background: white; border-radius: 6px;">
                                    <div style="width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; 
                                        {{ $document->investor_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #fff3cd; color: #856404;' }}">
                                        {{ $document->investor_signed_at ? '✓' : '○' }}
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-weight: 500; color: var(--dark-gray);">Investor</div>
                                        <div style="font-size: 12px; color: var(--light-gray);">
                                            {{ $document->investor_signed_at ? 'Signed ' . $document->investor_signed_at->format('M j, Y') : 'Awaiting signature' }}
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Super Admin -->
                                <div style="display: flex; align-items: center; padding: 10px; background: white; border-radius: 6px;">
                                    <div style="width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; 
                                        {{ $document->admin_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #fff3cd; color: #856404;' }}">
                                        {{ $document->admin_signed_at ? '✓' : '○' }}
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-weight: 500; color: var(--dark-gray);">Super Admin (You)</div>
                                        <div style="font-size: 12px; color: var(--light-gray);">
                                            {{ $document->admin_signed_at ? 'Signed ' . $document->admin_signed_at->format('M j, Y') : 'Awaiting your signature' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions Sidebar -->
                    <div>
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Document Actions</h4>
                            
                            <div style="margin-bottom: 20px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 5px;">File Size</div>
                                <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->formatted_file_size }}</div>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 5px;">Original Upload</div>
                                <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->uploadedBy->name }}</div>
                            </div>

                            @if($document->last_uploaded_by && $document->last_uploaded_by !== $document->uploaded_by)
                            <div style="margin-bottom: 20px;">
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 5px;">Last Updated By</div>
                                <div style="color: var(--primary-orange); font-weight: 500;">{{ $document->lastUploadedBy->name }}</div>
                                @if($document->last_upload_description)
                                <div style="color: var(--light-gray); font-size: 11px; margin-top: 3px; font-style: italic;">
                                    "{{ $document->last_upload_description }}"
                                </div>
                                @endif
                            </div>
                            @endif

                            <!-- Download Original -->
                            <div style="margin-bottom: 15px;">
                                <a href="{{ $document->file_url }}" target="_blank" style="width: 100%; background: white; color: var(--primary-orange); border: 1px solid var(--primary-orange); padding: 10px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; text-align: center; display: block; transition: all 0.2s;" onmouseover="this.style.background='var(--primary-orange)'; this.style.color='white'" onmouseout="this.style.background='white'; this.style.color='var(--primary-orange)'">
                                    📥 Download Original
                                </a>
                            </div>

                            @if($document->getNextRequiredSigner() === 'admin' && !$document->admin_signed_at)
                            <!-- Upload Signed Document -->
                            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px; padding: 15px; margin-bottom: 15px;">
                                <div style="color: #856404; font-weight: 600; margin-bottom: 5px;">📝 Admin Action Required</div>
                                <div style="color: #856404; font-size: 12px;">
                                    Download, review, sign, and re-upload this document
                                </div>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;">
                                <button onclick="showAdminUploadModal({{ $document->id }}, '{{ $document->name }}')" style="background: var(--primary-orange); color: white; border: none; padding: 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                    ✍️ Upload Signed
                                </button>
                                <button onclick="showFeedbackModal({{ $document->id }}, '{{ $document->name }}')" style="background: #17a2b8; color: white; border: none; padding: 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                    💬 Send Feedback
                                </button>
                            </div>
                            @elseif($document->admin_signed_at)
                            <div style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 6px; padding: 15px; text-align: center;">
                                <div style="color: #155724; font-weight: 600; margin-bottom: 5px;">✅ Admin Signed</div>
                                <div style="color: #155724; font-size: 12px;">
                                    Signed on {{ $document->admin_signed_at->format('M j, Y g:i A') }}
                                </div>
                                @if($document->admin_signed_path)
                                <a href="{{ $document->admin_signed_url }}" target="_blank" style="display: inline-block; margin-top: 10px; color: #155724; text-decoration: none; font-size: 12px;">
                                    📄 View Admin Signed Copy
                                </a>
                                @endif
                            </div>
                            @else
                            <div style="background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 6px; padding: 15px; text-align: center;">
                                <div style="color: #721c24; font-weight: 600; margin-bottom: 5px;">⏳ Waiting</div>
                                <div style="color: #721c24; font-size: 12px;">
                                    Other parties must sign first
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="display: flex; justify-content: center; margin-top: 30px;">
            {{ $documents->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div style="text-align: center; padding: 60px 20px;">
            <div style="width: 80px; height: 80px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--light-gray); font-size: 32px;">
                📝
            </div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                No Documents Requiring Admin Signature
            </h3>
            <p style="color: var(--light-gray); font-size: 16px; max-width: 400px; margin: 0 auto;">
                When companies upload legal documents that require admin approval, they will appear here for your review and signature.
            </p>
        </div>
    @endif
</div>

<!-- Admin Upload Modal -->
<div id="adminUploadModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 id="adminUploadModalTitle" style="margin-bottom: 20px; color: var(--dark-gray);">Upload Admin Signed Document</h3>
        
        <form id="adminUploadForm" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Admin Signed Document
                </label>
                <input type="file" name="document_file" accept=".pdf,.doc,.docx" 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;" required>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    PDF, DOC, DOCX (Max 10MB)
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Admin Notes / Changes Made
                </label>
                <textarea name="upload_description" rows="3" placeholder="Describe any changes made or administrative notes..." 
                          style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px; resize: vertical;" required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeAdminUploadModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                    Upload Document
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Feedback Modal -->
<div id="feedbackModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 id="feedbackModalTitle" style="margin-bottom: 20px; color: var(--dark-gray);">Send Document Feedback</h3>
        
        <form id="feedbackForm" method="POST">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Feedback for Entrepreneur
                </label>
                <textarea name="feedback" rows="5" placeholder="Provide detailed feedback about the document. What changes are needed? What issues were found?" 
                          style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px; resize: vertical;" required></textarea>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    This feedback will be sent via email to the entrepreneur
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeFeedbackModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: #17a2b8; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                    Send Feedback
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showAdminUploadModal(documentId, documentName) {
    document.getElementById('adminUploadModalTitle').textContent = 'Upload Admin Signed: ' + documentName;
    document.getElementById('adminUploadForm').action = '/admin/documents/' + documentId + '/upload';
    document.getElementById('adminUploadModal').style.display = 'block';
}

function closeAdminUploadModal() {
    document.getElementById('adminUploadModal').style.display = 'none';
    document.getElementById('adminUploadForm').reset();
}

function showFeedbackModal(documentId, documentName) {
    document.getElementById('feedbackModalTitle').textContent = 'Send Feedback: ' + documentName;
    document.getElementById('feedbackForm').action = '/admin/documents/' + documentId + '/feedback';
    document.getElementById('feedbackModal').style.display = 'block';
}

function closeFeedbackModal() {
    document.getElementById('feedbackModal').style.display = 'none';
    document.getElementById('feedbackForm').reset();
}

// Close modals when clicking outside
document.getElementById('adminUploadModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAdminUploadModal();
    }
});

document.getElementById('feedbackModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeFeedbackModal();
    }
});
</script>
@endsection
