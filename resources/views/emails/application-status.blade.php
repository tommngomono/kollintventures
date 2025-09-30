<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status Update - Kollint Ventures</title>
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
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin: 10px 0;
        }
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .content {
            margin-bottom: 30px;
        }
        .company-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #7f8c8d;
            font-size: 14px;
        }
        .cta-button {
            display: inline-block;
            background: #e67e22;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="logo">
            <h1>Kollint Ventures</h1>
        </div>
        
        <div class="content">
            <h2>Application Status Update</h2>
            
            <p>Hello {{ $user->name }},</p>
            
            <p>We have an update regarding your application to the Kollint Ventures program.</p>
            
            @if($company)
            <div class="company-info">
                <h3>{{ $company->name }}</h3>
                <p><strong>Industry:</strong> {{ $company->industry }}</p>
                @if($company->stage)
                    <p><strong>Stage:</strong> {{ ucfirst($company->stage) }}</p>
                @endif
            </div>
            @endif
            
            <p><strong>Application Status:</strong> 
                <span class="status-badge status-{{ $status }}">
                    {{ ucfirst($status) }}
                </span>
            </p>
            
            @if($status === 'approved')
                <p>🎉 <strong>Congratulations!</strong> Your application has been approved and you are now part of the Kollint Ventures program.</p>
                
                @if($company && $company->is_public)
                    <p>Your company profile is now live on our platform and visible to potential investors and partners.</p>
                @endif
                
                <p><strong>Next Steps:</strong></p>
                <ul>
                    <li>Log in to your dashboard to access program resources</li>
                    <li>Complete your company profile if you haven't already</li>
                    <li>Join our upcoming orientation session</li>
                    <li>Connect with your assigned mentor</li>
                </ul>
                
                <div style="text-align: center;">
                    <a href="{{ route('entrepreneur.dashboard') }}" class="cta-button">Access Your Dashboard</a>
                </div>
                
            @elseif($status === 'rejected')
                <p>Thank you for your interest in the Kollint Ventures program. After careful review, we have decided not to move forward with your application at this time.</p>
                
                @if($application->admin_feedback)
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin: 15px 0;">
                        <strong>Feedback:</strong>
                        <p>{{ $application->admin_feedback }}</p>
                    </div>
                @endif
                
                <p>We encourage you to continue developing your idea and consider reapplying in the future. We also invite you to:</p>
                <ul>
                    <li>Attend our Aidia Talks for learning opportunities</li>
                    <li>Access our free resources and guides</li>
                    <li>Connect with our community of entrepreneurs</li>
                </ul>
                
            @else
                <p>Your application is currently under review. We will notify you of any updates to your application status.</p>
                
                <p>In the meantime, feel free to:</p>
                <ul>
                    <li>Update your company profile</li>
                    <li>Attend our Aidia Talks sessions</li>
                    <li>Explore our resources section</li>
                </ul>
            @endif
            
            @if($application->admin_feedback && $status !== 'rejected')
                <div style="background: #e8f4fd; padding: 15px; border-radius: 6px; margin: 15px 0;">
                    <strong>Additional Notes:</strong>
                    <p>{{ $application->admin_feedback }}</p>
                </div>
            @endif
        </div>
        
        <div class="footer">
            <p><strong>Kollint Ventures Ltd</strong><br>
            Helping actuate ideas across Africa<br>
            Nairobi, Kenya</p>
            
            <p>If you have any questions, please contact us at <a href="mailto:support@kollintventures.com" style="color: #e67e22;">support@kollintventures.com</a></p>
        </div>
    </div>
</body>
</html>
