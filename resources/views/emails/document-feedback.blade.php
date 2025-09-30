<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document Feedback - {{ $document->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { background: #e67e22; color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .btn { display: inline-block; background: #e67e22; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .info-box { background: #f8f9fa; border-left: 4px solid #e67e22; padding: 15px; margin: 20px 0; }
        .feedback-box { background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px; padding: 20px; margin: 20px 0; }
        .feedback-content { background: white; padding: 15px; border-radius: 4px; margin: 10px 0; font-style: italic; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💬 Document Feedback</h1>
            <p>{{ $document->name }}</p>
        </div>
        
        <div class="content">
            <p>Hello {{ $company->founder->name }},</p>
            
            <p>You have received feedback from our Super Admin team regarding your document submission.</p>
            
            <div class="info-box">
                <h3>Document Details</h3>
                <p><strong>Document:</strong> {{ $document->name }}</p>
                <p><strong>Company:</strong> {{ $company->name }}</p>
                <p><strong>Type:</strong> {{ ucfirst($document->file_type) }}</p>
                <p><strong>Feedback From:</strong> {{ $admin->name }} (Super Admin)</p>
                <p><strong>Date:</strong> {{ now()->format('F j, Y g:i A') }}</p>
            </div>

            <div class="feedback-box">
                <h3 style="color: #856404; margin-top: 0;">📝 Admin Feedback</h3>
                <div class="feedback-content">
                    {{ $feedback }}
                </div>
            </div>

            <div class="info-box">
                <h3>📋 Next Steps</h3>
                <p>Please review the feedback provided and make any necessary changes to your document. You can then upload a revised version through your dashboard.</p>
                
                <p><strong>How to respond:</strong></p>
                <ul>
                    <li>Log into your Kollint Ventures dashboard</li>
                    <li>Navigate to the Documents section</li>
                    <li>Find this document and upload a new version</li>
                    <li>Include a description of the changes made</li>
                </ul>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ config('app.url') }}/entrepreneur/documents" class="btn">View My Documents</a>
            </div>

            <p>If you have any questions about this feedback, please don't hesitate to reach out to our support team.</p>
            
            <p>Best regards,<br>
            <strong>Kollint Ventures Team</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
            <p>Empowering African Innovation • Building Tomorrow's Success Stories</p>
        </div>
    </div>
</body>
</html>
