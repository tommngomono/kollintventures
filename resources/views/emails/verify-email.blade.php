<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email - Kollint Ventures</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f7f7f7;
        }
        .email-container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            color: #e67e22;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .content {
            margin-bottom: 30px;
        }
        .verify-button {
            text-align: center;
            margin: 30px 0;
        }
        .verify-button a {
            background: #e67e22;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
            transition: background-color 0.3s;
        }
        .verify-button a:hover {
            background: #d35400;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #7f8c8d;
            font-size: 14px;
        }
        .alternative-link {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
            color: #6c757d;
        }
        .alternative-link a {
            color: #e67e22;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="logo">
            <h1>Kollint Ventures</h1>
        </div>
        
        <div class="header">
            <h2>Welcome to Kollint Ventures!</h2>
            <p>Please verify your email address to complete your registration</p>
        </div>
        
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            
            <p>Thank you for joining Kollint Ventures! We're excited to have you as part of our community of entrepreneurs, investors, and skilled professionals working to actuate ideas across Africa.</p>
            
            <p>To complete your registration and access your dashboard, please verify your email address by clicking the button below:</p>
        </div>
        
        <div class="verify-button">
            <a href="{{ $verificationUrl }}">Verify Email Address</a>
        </div>
        
        <div class="alternative-link">
            <p><strong>Having trouble with the button?</strong> Copy and paste this link into your browser:</p>
            <p><a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a></p>
        </div>
        
        <div class="content">
            <p><strong>What happens next?</strong></p>
            <ul>
                <li>Access your personalized dashboard</li>
                <li>Complete your profile setup</li>
                <li>Start exploring opportunities that match your interests</li>
                <li>Connect with other members of our community</li>
            </ul>
            
            <p>If you didn't create an account with Kollint Ventures, you can safely ignore this email.</p>
        </div>
        
        <div class="footer">
            <p><strong>Kollint Ventures Ltd</strong><br>
            Helping actuate ideas across Africa<br>
            Nairobi, Kenya</p>
            
            <p>This verification link will expire in 24 hours for security reasons.</p>
        </div>
    </div>
</body>
</html>
