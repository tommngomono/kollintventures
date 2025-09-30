@extends('layouts.dashboard')

@section('title', 'Investment Documents')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                Investment Documents
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Upload documents that require action from Kollint Ventures. Our team will review and process all submissions.
            </p>
            
            <div style="margin-top: 20px;">
                <button onclick="showUploadModal()" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    📄 Upload Document
                </button>
            </div>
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
                        @if($document->status === 'completed')
                            <span style="background: #d4edda; color: #155724; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                ✅ Processed
                            </span>
                        @elseif($document->requires_action)
                            <span style="background: #fff3cd; color: #856404; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                📋 {{ ucfirst(str_replace('_', ' ', $document->status)) }}
                            </span>
                        @else
                            <span style="background: #e2e3e5; color: #6c757d; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                📄 Informational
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

                        <!-- Document Status -->
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Document Status</h4>
                            <div style="padding: 15px; background: white; border-radius: 6px; text-align: center;">
                                @if($document->isFullySigned())
                                    <div style="color: #155724; font-weight: 600; margin-bottom: 5px;">✅ Document Completed</div>
                                    <div style="color: #155724; font-size: 12px;">All required signatures collected</div>
                                @elseif($document->getNextRequiredSigner() === 'investor' && $document->specific_investor_id === auth()->id())
                                    <div style="color: #856404; font-weight: 600; margin-bottom: 5px;">⏳ Your Action Required</div>
                                    <div style="color: #856404; font-size: 12px;">Please download, sign, and re-upload this document</div>
                                @elseif($document->investor_signed_at)
                                    <div style="color: #155724; font-weight: 600; margin-bottom: 5px;">✅ You've Signed</div>
                                    <div style="color: #155724; font-size: 12px;">Waiting for other parties to complete</div>
                                @else
                                    <div style="color: #6c757d; font-weight: 600; margin-bottom: 5px;">📋 In Progress</div>
                                    <div style="color: #6c757d; font-size: 12px;">Other parties are working on this document</div>
                                @endif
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
                                <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 5px;">Uploaded By</div>
                                <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->uploadedBy->name }}</div>
                            </div>

                            <!-- Download Original -->
                            <div style="margin-bottom: 15px;">
                                <a href="{{ $document->file_url }}" target="_blank" style="width: 100%; background: white; color: var(--primary-orange); border: 1px solid var(--primary-orange); padding: 10px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; text-align: center; display: block; transition: all 0.2s;" onmouseover="this.style.background='var(--primary-orange)'; this.style.color='white'" onmouseout="this.style.background='white'; this.style.color='var(--primary-orange)'">
                                    📥 Download Original
                                </a>
                            </div>

                            @if($document->getNextRequiredSigner() === 'investor' && $document->specific_investor_id === auth()->id())
                            <!-- Upload Signed Document -->
                            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px; padding: 15px; margin-bottom: 15px;">
                                <div style="color: #856404; font-weight: 600; margin-bottom: 5px;">📝 Action Required</div>
                                <div style="color: #856404; font-size: 12px;">
                                    Download, sign, and re-upload this document
                                </div>
                            </div>
                            
                            <button onclick="showInvestorUploadModal({{ $document->id }}, '{{ $document->name }}')" style="width: 100%; background: var(--primary-orange); color: white; border: none; padding: 12px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s; margin-bottom: 15px;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                                ✍️ Upload Signed Document
                            </button>
                            @elseif($document->investor_signed_at)
                            <div style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 6px; padding: 15px; text-align: center;">
                                <div style="color: #155724; font-weight: 600; margin-bottom: 5px;">✅ You've Signed</div>
                                <div style="color: #155724; font-size: 12px;">
                                    Signed on {{ $document->investor_signed_at->format('M j, Y g:i A') }}
                                </div>
                                @if($document->investor_signed_path)
                                <a href="{{ $document->investor_signed_url }}" target="_blank" style="display: inline-block; margin-top: 10px; color: #155724; text-decoration: none; font-size: 12px;">
                                    📄 View Your Signed Copy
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
                No Documents Requiring Signature
            </h3>
            <p style="color: var(--light-gray); font-size: 16px; max-width: 400px; margin: 0 auto;">
                When companies you've invested in upload legal documents that require your signature, they will appear here for your review and action.
            </p>
        </div>
    @endif
</div>

<!-- Investor Upload Modal -->
<div id="investorUploadModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 id="investorUploadModalTitle" style="margin-bottom: 20px; color: var(--dark-gray);">Upload Signed Document</h3>
        
        <form id="investorUploadForm" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Upload Type
                </label>
                <select name="upload_type" style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;" required>
                    <option value="signed">Signed Document</option>
                    <option value="feedback">Document with Feedback</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Signed Document File
                </label>
                <input type="file" name="document_file" accept=".pdf,.doc,.docx" 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;" required>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    PDF, DOC, DOCX (Max 10MB)
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Description / Comments
                </label>
                <textarea name="upload_description" rows="3" placeholder="Describe any changes made or provide feedback..." 
                          style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px; resize: vertical;" required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeInvestorUploadModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                    Upload Document
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showInvestorUploadModal(documentId, documentName) {
    document.getElementById('investorUploadModalTitle').textContent = 'Upload Signed: ' + documentName;
    document.getElementById('investorUploadForm').action = '/investor/documents/' + documentId + '/upload';
    document.getElementById('investorUploadModal').style.display = 'block';
}

function closeInvestorUploadModal() {
    document.getElementById('investorUploadModal').style.display = 'none';
    document.getElementById('investorUploadForm').reset();
}

function showUploadModal() {
    document.getElementById('uploadModal').style.display = 'block';
}

function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
    document.getElementById('uploadForm').reset();
}

// Close modal when clicking outside
document.getElementById('investorUploadModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeInvestorUploadModal();
    }
});

document.getElementById('uploadModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeUploadModal();
    }
});
</script>

<!-- Upload Modal -->
<div id="uploadModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 style="margin-bottom: 20px; color: var(--dark-gray);">📄 Upload Document</h3>
        
        <form id="uploadForm" method="POST" action="{{ route('investor.documents.upload') }}" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Document Title *
                </label>
                <input type="text" name="title" required
                       style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                       placeholder="e.g., Investment Agreement, Tax Documents">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Document File *
                </label>
                <input type="file" name="document" accept=".pdf,.doc,.docx" required
                       style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;">
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    Accepted formats: PDF, DOC, DOCX (Max: 10MB)
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Description
                </label>
                <textarea name="description" rows="3"
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="Brief description of the document and any action required..."></textarea>
            </div>

            <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <div style="color: #856404; font-size: 12px; line-height: 1.5;">
                    <strong>📋 Note:</strong> This document will be sent to Kollint Ventures for review and processing. Our team will handle all necessary actions and keep you updated on the status.
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeUploadModal()" 
                        style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    Cancel
                </button>
                <button type="submit" 
                        style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    📤 Upload Document
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
