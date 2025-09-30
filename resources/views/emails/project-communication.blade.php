<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $communication->subject }} - Kollint Ventures</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: #E07A5F;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .content {
            padding: 40px 30px;
        }
        .message-content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #E07A5F;
        }
        .footer {
            background: #f9f9f9;
            padding: 20px 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .logo {
            background: #E07A5F;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 18px;
            display: inline-block;
            margin-bottom: 10px;
        }
        .project-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
            border: 1px solid #ffeaa7;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">K</div>
            <h1>{{ $communication->subject }}</h1>
        </div>
        
        <div class="content">
            <p>Hello {{ $recipient->name }},</p>
            
            @if($communication->company)
            <div class="project-info">
                <strong>Regarding Project:</strong> {{ $communication->company->name }}
                <br>
                <small>{{ $communication->company->industry }} • {{ ucfirst($communication->company->stage) }}</small>
            </div>
            @endif
            
            <div class="message-content">
                {!! nl2br(e($communication->message)) !!}
            </div>
            
            <p><small>
                <strong>From:</strong> {{ $sender->name }}<br>
                <strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $communication->type)) }}<br>
                <strong>Sent:</strong> {{ $communication->sent_at->format('F d, Y \a\t g:i A') }}
            </small></p>
            
            @if($communication->company)
            <p>You can view more details about your project and respond through your dashboard:</p>
            <div style="text-align: center; margin: 20px 0;">
                <a href="{{ route('entrepreneur.dashboard') }}" style="display: inline-block; background: #E07A5F; color: white; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 600;">
                    View Dashboard
                </a>
            </div>
            @endif
            
            <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
            
            <p>Best regards,<br>
            The Kollint Ventures Team</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
            <p>This message was sent from the Kollint Ventures platform.</p>
        </div>
    </div>
</body>
</html>
