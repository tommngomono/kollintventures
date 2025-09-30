<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }} - Kollint Ventures</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #f8f9fa;
            padding: 20px 0;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);
            padding: 30px 40px;
            text-align: center;
        }
        .logo {
            color: #ffffff;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        .tagline {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            font-weight: 400;
        }
        .email-body {
            padding: 40px;
        }
        .subject-line {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 24px;
            line-height: 1.3;
        }
        .greeting {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .message-content {
            font-size: 16px;
            line-height: 1.7;
            color: #34495e;
            margin-bottom: 32px;
        }
        .message-content p {
            margin-bottom: 16px;
        }
        .message-content p:last-child {
            margin-bottom: 0;
        }
        .signature {
            background: #f8f9fa;
            padding: 24px;
            border-radius: 8px;
            margin-bottom: 32px;
        }
        .signature-text {
            font-size: 15px;
            color: #2c3e50;
            line-height: 1.5;
        }
        .sender-name {
            font-weight: 600;
            color: #e67e22;
        }
        .sender-title {
            color: #7f8c8d;
            font-size: 14px;
        }
        .email-footer {
            background: #2c3e50;
            padding: 32px 40px;
            text-align: center;
        }
        .company-info {
            color: #ecf0f1;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 16px;
        }
        .company-name {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .contact-info {
            color: #bdc3c7;
            font-size: 13px;
        }
        .contact-link {
            color: #e67e22;
            text-decoration: none;
        }
        .contact-link:hover {
            text-decoration: underline;
        }
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #e67e22 50%, transparent 100%);
            margin: 24px 0;
        }
        
        /* Mobile Responsive */
        @media only screen and (max-width: 600px) {
            .email-wrapper {
                margin: 0 10px;
                border-radius: 8px;
            }
            .email-header {
                padding: 24px 20px;
            }
            .email-body {
                padding: 24px 20px;
            }
            .email-footer {
                padding: 24px 20px;
            }
            .subject-line {
                font-size: 20px;
            }
            .logo {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <!-- Header -->
        <div class="email-header">
            <div class="logo">Kollint Ventures</div>
            <div class="tagline">Helping actuate ideas across Africa</div>
        </div>
        
        <!-- Body -->
        <div class="email-body">
            <h1 class="subject-line">{{ $subject }}</h1>
            
            <div class="greeting">
                Hello {{ $user->name }},
            </div>
            
            <div class="message-content">
                {!! nl2br(e($emailBody)) !!}
            </div>
            
            <div class="divider"></div>
            
            <div class="signature">
                <div class="signature-text">
                    Best regards,<br>
                    <span class="sender-name">{{ $sender_name }}</span><br>
                    <span class="sender-title">Kollint Ventures Team</span>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="email-footer">
            <div class="company-info">
                <div class="company-name">Kollint Ventures Ltd</div>
                <div>Nairobi, Kenya</div>
            </div>
            
            <div class="contact-info">
                Questions? Contact us at 
                <a href="mailto:support@kollintventures.com" class="contact-link">support@kollintventures.com</a>
            </div>
        </div>
    </div>
</body>
</html>
