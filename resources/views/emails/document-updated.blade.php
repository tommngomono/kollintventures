<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document Updated - {{ $document->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { background: #e67e22; color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .btn { display: inline-block; background: #e67e22; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .info-box { background: #f8f9fa; border-left: 4px solid #e67e22; padding: 15px; margin: 20px 0; }
        .status-badge { display: inline-block; background: #28a745; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📄 Document Updated</h1>
            <p>{{ $document->name }}</p>
        </div>
        
        <div class="content">
            <p>Hello,</p>
            
            <p>A document has been updated by <strong>{{ $uploader->name }}</strong> ({{ ucfirst($uploader->role) }}).</p>
            
            <div class="info-box">
                <h3>Document Details</h3>
                <p><strong>Document:</strong> {{ $document->name }}</p>
                <p><strong>Company:</strong> {{ $company->name }}</p>
                <p><strong>Type:</strong> {{ ucfirst($document->file_type) }}</p>
                <p><strong>Updated By:</strong> {{ $uploader->name }} ({{ ucfirst($uploader->role) }})</p>
                <p><strong>Update Description:</strong></p>
                <p style="background: white; padding: 10px; border-radius: 4px; margin: 10px 0;">{{ $description }}</p>
            </div>

            @if($document->requires_action)
            <div class="info-box">
                <h3>📋 Action Status</h3>
                <p><strong>Current Status:</strong> 
                    @if($document->isFullySigned())
                        <span class="status-badge" style="background: #28a745;">✅ Fully Signed</span>
                    @else
                        <span class="status-badge" style="background: #ffc107; color: #000;">⏳ {{ ucfirst(str_replace('_', ' ', $document->status)) }}</span>
                    @endif
                </p>
                
                @if(!$document->isFullySigned())
                <p><strong>Next Required Signer:</strong> {{ ucfirst($document->getNextRequiredSigner() ?? 'None') }}</p>
                @endif
            </div>
            @endif

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ config('app.url') }}" class="btn">View in Dashboard</a>
            </div>

            <p>This is an automated notification from the Kollint Ventures document management system.</p>
            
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
