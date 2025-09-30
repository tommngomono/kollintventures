@extends('layouts.dashboard')

@section('title', 'My Documents')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                My Documents
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Manage and track your company's legal documents
            </p>
        </div>
        <a href="{{ route('entrepreneur.company') }}" style="background: var(--primary-orange); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 500;">
            + Upload New Document
        </a>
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
                            {{ ucfirst($document->file_type) }} Document • {{ $document->formatted_file_size }}
                        </div>
                        @if($document->description)
                        <p style="color: var(--light-gray); font-size: 14px; line-height: 1.5; margin-bottom: 15px;">
                            {{ $document->description }}
                        </p>
                        @endif
                    </div>
                    
                    <!-- Status Badge -->
                    <div style="text-align: right;">
                        @if($document->requires_action)
                            @if($document->isFullySigned())
                                <span style="background: #d4edda; color: #155724; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    ✅ Fully Signed
                                </span>
                            @else
                                <span style="background: #fff3cd; color: #856404; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    📋 {{ ucfirst(str_replace('_', ' ', $document->status)) }}
                                </span>
                            @endif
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
                        <!-- Document Information -->
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Document Details</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Original Filename</div>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->original_filename }}</div>
                                </div>
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">File Type</div>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ strtoupper($document->mime_type) }}</div>
                                </div>
                                @if($document->requires_action && $document->specificInvestor)
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Specific Investor</div>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->specificInvestor->name }}</div>
                                </div>
                                @endif
                                <div>
                                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Uploaded By</div>
                                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $document->uploadedBy->name }}</div>
                                </div>
                            </div>
                        </div>

                        @if($document->requires_action)
                        <!-- Progress Summary -->
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Progress Summary</h4>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <!-- Progress Items -->
                                <div style="display: flex; align-items: center; padding: 8px; background: white; border-radius: 6px;">
                                    <div style="width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 12px;
                                        {{ $document->entrepreneur_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #f8d7da; color: #721c24;' }}">
                                        {{ $document->entrepreneur_signed_at ? '✓' : '○' }}
                                    </div>
                                    <span style="font-size: 14px; color: var(--dark-gray);">
                                        Entrepreneur {{ $document->entrepreneur_signed_at ? 'Signed' : 'Pending' }}
                                    </span>
                                </div>

                                @if($document->specific_investor_id)
                                <div style="display: flex; align-items: center; padding: 8px; background: white; border-radius: 6px;">
                                    <div style="width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 12px;
                                        {{ $document->investor_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #fff3cd; color: #856404;' }}">
                                        {{ $document->investor_signed_at ? '✓' : '○' }}
                                    </div>
                                    <span style="font-size: 14px; color: var(--dark-gray);">
                                        Investor {{ $document->investor_signed_at ? 'Signed' : 'Pending' }}
                                    </span>
                                </div>
                                @endif

                                <div style="display: flex; align-items: center; padding: 8px; background: white; border-radius: 6px;">
                                    <div style="width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 12px;
                                        {{ $document->admin_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #e2e3e5; color: #6c757d;' }}">
                                        {{ $document->admin_signed_at ? '✓' : '○' }}
                                    </div>
                                    <span style="font-size: 14px; color: var(--dark-gray);">
                                        Admin {{ $document->admin_signed_at ? 'Signed' : 'Pending' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Actions Sidebar -->
                    <div>
                        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Actions</h4>
                            
                            <!-- Download Original -->
                            <div style="margin-bottom: 15px;">
                                <a href="{{ $document->file_url }}" target="_blank" style="width: 100%; background: white; color: var(--primary-orange); border: 1px solid var(--primary-orange); padding: 10px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; text-align: center; display: block; transition: all 0.2s;" onmouseover="this.style.background='var(--primary-orange)'; this.style.color='white'" onmouseout="this.style.background='white'; this.style.color='var(--primary-orange)'">
                                    📥 Download Original
                                </a>
                            </div>

                            @if($document->requires_action)
                                <!-- Current Status -->
                                <div style="margin-bottom: 15px; padding: 12px; background: white; border-radius: 6px; border-left: 4px solid var(--primary-orange);">
                                    <div style="font-size: 12px; color: var(--light-gray); margin-bottom: 3px;">Current Status</div>
                                    <div style="font-size: 14px; color: var(--dark-gray); font-weight: 500;">
                                        @if($document->getNextRequiredSigner())
                                            Awaiting {{ ucfirst($document->getNextRequiredSigner()) }} Signature
                                        @else
                                            Fully Signed & Complete
                                        @endif
                                    </div>
                                </div>

                                <!-- Download Signed Versions -->
                                @if($document->entrepreneur_signed_path)
                                <div style="margin-bottom: 10px;">
                                    <a href="{{ $document->entrepreneur_signed_url }}" target="_blank" style="width: 100%; background: #f8f9fa; color: var(--dark-gray); border: 1px solid var(--border-gray); padding: 8px; border-radius: 4px; text-decoration: none; font-size: 12px; text-align: center; display: block;">
                                        📄 Entrepreneur Signed
                                    </a>
                                </div>
                                @endif

                                @if($document->investor_signed_path)
                                <div style="margin-bottom: 10px;">
                                    <a href="{{ $document->investor_signed_url }}" target="_blank" style="width: 100%; background: #f8f9fa; color: var(--dark-gray); border: 1px solid var(--border-gray); padding: 8px; border-radius: 4px; text-decoration: none; font-size: 12px; text-align: center; display: block;">
                                        📄 Investor Signed
                                    </a>
                                </div>
                                @endif

                                @if($document->admin_signed_path)
                                <div style="margin-bottom: 10px;">
                                    <a href="{{ $document->admin_signed_url }}" target="_blank" style="width: 100%; background: #f8f9fa; color: var(--dark-gray); border: 1px solid var(--border-gray); padding: 8px; border-radius: 4px; text-decoration: none; font-size: 12px; text-align: center; display: block;">
                                        📄 Admin Signed
                                    </a>
                                </div>
                                @endif

                                @if($document->final_signed_path)
                                <div style="margin-bottom: 15px;">
                                    <a href="{{ $document->final_signed_url }}" target="_blank" style="width: 100%; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; text-align: center; display: block;">
                                        📄 Final Signed Document
                                    </a>
                                </div>
                                @endif
                            @endif

                            <!-- Upload New Version -->
                            @if($document->requires_action)
                            <div style="margin-bottom: 15px;">
                                <button onclick="showUploadModal({{ $document->id }}, '{{ $document->name }}')" style="width: 100%; background: var(--primary-orange); color: white; border: none; padding: 12px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                                    📤 Upload New Version
                                </button>
                            </div>
                            @endif

                            <!-- Document Stats -->
                            <div style="background: white; border-radius: 6px; padding: 12px; font-size: 12px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <span style="color: var(--light-gray);">Created:</span>
                                    <span style="color: var(--dark-gray);">{{ $document->created_at->format('M j, Y') }}</span>
                                </div>
                                @if($document->last_uploaded_by)
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <span style="color: var(--light-gray);">Last Updated By:</span>
                                    <span style="color: var(--dark-gray);">{{ $document->lastUploadedBy->name }}</span>
                                </div>
                                @endif
                                @if($document->completed_at)
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="color: var(--light-gray);">Completed:</span>
                                    <span style="color: #155724; font-weight: 500;">{{ $document->completed_at->format('M j, Y') }}</span>
                                </div>
                                @endif
                            </div>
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
                📄
            </div>
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">
                No Documents Uploaded Yet
            </h3>
            <p style="color: var(--light-gray); font-size: 16px; max-width: 400px; margin: 0 auto 20px;">
                Start by uploading your company's legal and business documents. You can specify if they require signatures from investors or admin.
            </p>
            <a href="{{ route('entrepreneur.company') }}" style="background: var(--primary-orange); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 500;">
                Upload Your First Document
            </a>
        </div>
    @endif
</div>

<!-- Upload Modal -->
<div id="uploadModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 500px;">
        <h3 id="uploadModalTitle" style="margin-bottom: 20px; color: var(--dark-gray);">Upload New Document Version</h3>
        
        <form id="uploadForm" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Upload Type
                </label>
                <select name="upload_type" id="uploadType" style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;" required>
                    <option value="">Select upload type</option>
                    <option value="signed">Signed Document</option>
                    <option value="revision">Document Revision</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Document File
                </label>
                <input type="file" name="document_file" accept=".pdf,.doc,.docx" 
                       style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px;" required>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    PDF, DOC, DOCX (Max 10MB)
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-gray);">
                    Description of Changes
                </label>
                <textarea name="upload_description" rows="3" placeholder="Describe what changes were made to this document..." 
                          style="width: 100%; padding: 10px; border: 1px solid var(--border-gray); border-radius: 6px; font-size: 14px; resize: vertical;" required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeUploadModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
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
function showUploadModal(documentId, documentName) {
    document.getElementById('uploadModalTitle').textContent = 'Upload New Version: ' + documentName;
    document.getElementById('uploadForm').action = '/entrepreneur/documents/' + documentId + '/upload';
    document.getElementById('uploadModal').style.display = 'block';
}

function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
    document.getElementById('uploadForm').reset();
}

// Close modal when clicking outside
document.getElementById('uploadModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeUploadModal();
    }
});
</script>
@endsection
