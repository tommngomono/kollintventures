<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document Signature Required</title>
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
            background: linear-gradient(135deg, #e67e22, #d35400);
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
        .company-info {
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
            background: #e67e22;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px 0;
            font-weight: 600;
        }
        .urgent-notice {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .document-icon {
            font-size: 48px;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kollint Ventures</h1>
            <h2>📝 Document Signature Required</h2>
        </div>

        <div class="content">
            <p>Dear {{ $investor->name }},</p>
            
            <p>A new document has been uploaded by <strong>{{ $company->name }}</strong> that requires your signature and action.</p>

            <div class="urgent-notice">
                <div style="color: #856404; font-weight: 600; margin-bottom: 5px;">⚠️ Action Required</div>
                <div style="color: #856404; font-size: 14px;">
                    This document requires your signature to proceed with the investment process.
                </div>
            </div>

            <div class="document-details">
                <h3>Document Information:</h3>
                <p><strong>Document Name:</strong> {{ $document->name }}</p>
                <p><strong>Type:</strong> {{ ucfirst($document->file_type) }} Document</p>
                <p><strong>File Size:</strong> {{ $document->formatted_file_size }}</p>
                <p><strong>Uploaded:</strong> {{ $document->created_at->format('F j, Y g:i A') }}</p>
                
                @if($document->description)
                <p><strong>Description:</strong></p>
                <p style="font-style: italic; color: #666;">{{ $document->description }}</p>
                @endif
            </div>

            <div class="company-info">
                <h3>Company Information:</h3>
                <p><strong>Company:</strong> {{ $company->name }}</p>
                <p><strong>Industry:</strong> {{ $company->industry }}</p>
                <p><strong>Founder:</strong> {{ $entrepreneur->name }}</p>
                <p><strong>Founder Email:</strong> {{ $entrepreneur->email }}</p>
                @if($entrepreneur->phone)
                <p><strong>Founder Phone:</strong> {{ $entrepreneur->phone }}</p>
                @endif
            </div>

            <div class="document-icon">
                @if($document->file_type === 'legal')
                    ⚖️
                @elseif($document->file_type === 'financial')
                    📊
                @else
                    📄
                @endif
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $document->file_url }}" class="btn" target="_blank">
                    📥 Download Document
                </a>
            </div>

            <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; margin: 20px 0;">
                <h4>📋 Next Steps:</h4>
                <ol>
                    <li><strong>Download the document</strong> using the button above</li>
                    <li><strong>Review the document carefully</strong> and ensure you understand all terms</li>
                    <li><strong>Sign the document</strong> as required</li>
                    <li><strong>Upload the signed document</strong> back to the platform</li>
                    <li><strong>Notify relevant parties</strong> once completed</li>
                </ol>
            </div>

            <div style="background: #e8f4fd; border: 1px solid #bee5eb; border-radius: 8px; padding: 15px; margin: 20px 0;">
                <div style="color: #0c5460; font-weight: 600; margin-bottom: 5px;">💡 Important Notes:</div>
                <ul style="color: #0c5460; font-size: 14px; margin: 0; padding-left: 20px;">
                    <li>This document is specific to your investment in {{ $company->name }}</li>
                    <li>Please review all terms carefully before signing</li>
                    <li>Contact the founder if you have any questions</li>
                    <li>The super admin will also need to sign this document</li>
                </ul>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('investor.companies.details', $company->id) }}" class="btn">
                    🏢 View Company Details
                </a>
            </div>

            <p>If you have any questions about this document or the signing process, please don't hesitate to contact:</p>
            <ul>
                <li><strong>Founder:</strong> {{ $entrepreneur->name }} ({{ $entrepreneur->email }})</li>
                <li><strong>Kollint Ventures Support:</strong> support@kollintventures.com</li>
            </ul>
        </div>

        <div class="footer">
            <p>This is an automated message from Kollint Ventures.</p>
            <p>Facilitating secure document signing for African startups.</p>
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
