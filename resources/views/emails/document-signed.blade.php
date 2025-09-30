<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document Signed Notification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .content {
            padding: 30px;
        }
        .document-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .signer-info {
            background: #e8f4fd;
            border: 1px solid #bee5eb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px 0;
            font-weight: 600;
        }
        .success-notice {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .progress-indicator {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kollint Ventures</h1>
            @if($completed)
                <h2>✅ Document Fully Signed!</h2>
            @else
                <h2>✍️ Document Signed</h2>
            @endif
        </div>

        <div class="content">
            @if($completed)
                <p>Great news! The document <strong>{{ $document->name }}</strong> for <strong>{{ $company->name }}</strong> has been fully signed by all required parties.</p>
                
                <div class="success-notice">
                    <div style="color: #155724; font-weight: 600; margin-bottom: 5px;">🎉 Process Complete</div>
                    <div style="color: #155724; font-size: 14px;">
                        All signatures have been collected and the document is now legally binding.
                    </div>
                </div>
            @else
                <p>The document <strong>{{ $document->name }}</strong> for <strong>{{ $company->name }}</strong> has been signed by the {{ $signer_type }}.</p>
                
                <div class="progress-indicator">
                    <div style="color: #856404; font-weight: 600; margin-bottom: 5px;">📋 Signing Progress</div>
                    <div style="color: #856404; font-size: 14px;">
                        @if($document->getNextRequiredSigner())
                            Next required signer: {{ ucfirst($document->getNextRequiredSigner()) }}
                        @else
                            All signatures collected - document processing complete!
                        @endif
                    </div>
                </div>
            @endif

            <div class="document-details">
                <h3>Document Information:</h3>
                <p><strong>Document Name:</strong> {{ $document->name }}</p>
                <p><strong>Type:</strong> {{ ucfirst($document->file_type) }} Document</p>
                <p><strong>Company:</strong> {{ $company->name }}</p>
                <p><strong>Original Upload:</strong> {{ $document->created_at->format('F j, Y g:i A') }}</p>
                
                @if($document->description)
                <p><strong>Description:</strong></p>
                <p style="font-style: italic; color: #666;">{{ $document->description }}</p>
                @endif
            </div>

            <div class="signer-info">
                <h3>Signature Details:</h3>
                <p><strong>Signed by:</strong> {{ $signer->name }} ({{ ucfirst($signer_type) }})</p>
                <p><strong>Signed on:</strong> {{ now()->format('F j, Y g:i A') }}</p>
                <p><strong>Email:</strong> {{ $signer->email }}</p>
                @if($signer->phone)
                <p><strong>Phone:</strong> {{ $signer->phone }}</p>
                @endif
            </div>

            @if($completed)
                <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; margin: 20px 0;">
                    <h4>📄 Available Documents:</h4>
                    <ul>
                        <li><strong>Original Document:</strong> <a href="{{ $document->file_url }}" target="_blank">Download</a></li>
                        @if($document->entrepreneur_signed_path)
                        <li><strong>Entrepreneur Signed:</strong> <a href="{{ $document->entrepreneur_signed_url }}" target="_blank">Download</a></li>
                        @endif
                        @if($document->investor_signed_path)
                        <li><strong>Investor Signed:</strong> <a href="{{ $document->investor_signed_url }}" target="_blank">Download</a></li>
                        @endif
                        @if($document->admin_signed_path)
                        <li><strong>Admin Signed:</strong> <a href="{{ $document->admin_signed_url }}" target="_blank">Download</a></li>
                        @endif
                        @if($document->final_signed_path)
                        <li><strong>Final Signed Document:</strong> <a href="{{ $document->final_signed_url }}" target="_blank">Download</a></li>
                        @endif
                    </ul>
                </div>
            @endif

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('investor.companies.details', $company->id) }}" class="btn">
                    🏢 View Company Details
                </a>
            </div>

            @if($completed)
                <div style="background: #e8f4fd; border: 1px solid #bee5eb; border-radius: 8px; padding: 15px; margin: 20px 0;">
                    <div style="color: #0c5460; font-weight: 600; margin-bottom: 5px;">🎯 What's Next:</div>
                    <ul style="color: #0c5460; font-size: 14px; margin: 0; padding-left: 20px;">
                        <li>The signed document is now legally binding</li>
                        <li>All parties have access to the final signed version</li>
                        <li>Investment process can proceed as outlined in the agreement</li>
                        <li>Keep copies of all documents for your records</li>
                    </ul>
                </div>
            @else
                <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 15px; margin: 20px 0;">
                    <div style="color: #856404; font-weight: 600; margin-bottom: 5px;">⏳ Pending Actions:</div>
                    <ul style="color: #856404; font-size: 14px; margin: 0; padding-left: 20px;">
                        @if(!$document->entrepreneur_signed_at)
                        <li>Awaiting entrepreneur signature</li>
                        @endif
                        @if($document->specific_investor_id && !$document->investor_signed_at)
                        <li>Awaiting investor signature</li>
                        @endif
                        @if(!$document->admin_signed_at)
                        <li>Awaiting super admin signature</li>
                        @endif
                    </ul>
                </div>
            @endif

            <p>For any questions about this document or the signing process, please contact:</p>
            <ul>
                <li><strong>Company Founder:</strong> {{ $company->founder->name }} ({{ $company->founder->email }})</li>
                <li><strong>Kollint Ventures Support:</strong> support@kollintventures.com</li>
            </ul>
        </div>

        <div class="footer">
            <p>This is an automated message from Kollint Ventures.</p>
            <p>Securing legal agreements for African entrepreneurship.</p>
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
