<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Your Email - Kollint Ventures</title>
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
        .btn {
            display: inline-block;
            background: #E07A5F;
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">K</div>
            <h1>Welcome to Kollint Ventures!</h1>
        </div>
        
        <div class="content">
            <h2>Hello {{ $user->name }},</h2>
            
            <p>Thank you for joining Kollint Ventures! We're excited to have you as part of our community that's actuating ideas across Africa.</p>
            
            <p>To complete your registration and start your journey with us, please verify your email address by clicking the button below:</p>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $verificationUrl }}" class="btn">Verify Email Address</a>
            </div>
            
            <p>If the button doesn't work, you can copy and paste this link into your browser:</p>
            <p style="word-break: break-all; color: #666; font-size: 14px;">{{ $verificationUrl }}</p>
            
            <p><strong>What's next?</strong></p>
            <ul>
                <li>Complete your profile to get personalized recommendations</li>
                <li>Explore investment opportunities in African startups</li>
                <li>Join our Aidia Talks to learn from industry experts</li>
                <li>Connect with entrepreneurs and fellow investors</li>
            </ul>
            
            <p>If you didn't create an account with Kollint Ventures, you can safely ignore this email.</p>
            
            <p>Best regards,<br>
            The Kollint Ventures Team</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
            <p>Actuating Ideas in Africa</p>
        </div>
    </div>
</body>
</html>
