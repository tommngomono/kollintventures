<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Team Application Status Update</title>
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
        .header.accepted {
            background: linear-gradient(135deg, #27ae60, #229954);
        }
        .header.rejected {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        .content {
            padding: 30px;
        }
        .company-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .message-box {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
            font-style: italic;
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
        }
        .btn.success {
            background: #27ae60;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin: 10px 0;
        }
        .status-badge.accepted {
            background: #d4edda;
            color: #155724;
        }
        .status-badge.rejected {
            background: #f8d7da;
            color: #721c24;
        }
        .next-steps {
            background: #e8f4fd;
            border: 1px solid #bee5eb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header {{ $status }}">
            <h1>Kollint Ventures</h1>
            @if($status === 'accepted')
                <h2>🎉 Congratulations!</h2>
                <p>Your team application has been accepted!</p>
            @elseif($status === 'rejected')
                <h2>📋 Application Update</h2>
                <p>Your team application status has been updated</p>
            @else
                <h2>📋 Application Status Update</h2>
            @endif
        </div>

        <div class="content">
            <p>Dear {{ $applicant->name }},</p>
            
            @if($status === 'accepted')
                <p>We're excited to inform you that your application to join <strong>{{ $company->name }}</strong> has been <strong>accepted</strong>!</p>
                
                <div class="status-badge accepted">✅ Application Accepted</div>
                
                <div class="company-details">
                    <h3>Company Details:</h3>
                    <p><strong>Company:</strong> {{ $company->name }}</p>
                    <p><strong>Industry:</strong> {{ $company->industry }}</p>
                    <p><strong>Founder:</strong> {{ $company->founder->name }}</p>
                    <p><strong>Founder Email:</strong> {{ $company->founder->email }}</p>
                    @if($company->founder->phone)
                    <p><strong>Founder Phone:</strong> {{ $company->founder->phone }}</p>
                    @endif
                </div>

                @if($message)
                <div>
                    <h4>Message from the Founder:</h4>
                    <div class="message-box">
                        {{ $message }}
                    </div>
                </div>
                @endif

                <div class="next-steps">
                    <h4>🚀 Next Steps:</h4>
                    <ul>
                        <li><strong>Reach out to the founder</strong> using the contact information above</li>
                        <li><strong>Schedule an onboarding call</strong> to discuss your role and responsibilities</li>
                        <li><strong>Clarify expectations</strong> regarding time commitment and deliverables</li>
                        <li><strong>Get access</strong> to necessary tools, platforms, and resources</li>
                        <li><strong>Start contributing</strong> to help the company achieve its goals</li>
                    </ul>
                </div>

                <p>This is an exciting opportunity to be part of a growing startup in the Kollint Ventures ecosystem. Your skills and expertise will be valuable in helping {{ $company->name }} succeed.</p>

            @elseif($status === 'rejected')
                <p>Thank you for your interest in joining <strong>{{ $company->name }}</strong>. After careful consideration, we regret to inform you that your application was not selected at this time.</p>
                
                <div class="status-badge rejected">❌ Application Not Selected</div>

                @if($message)
                <div>
                    <h4>Feedback from the Founder:</h4>
                    <div class="message-box">
                        {{ $message }}
                    </div>
                </div>
                @endif

                <p>Please don't be discouraged! This decision doesn't reflect on your skills or potential. There are many factors that go into team selection, including timing, specific needs, and team dynamics.</p>

                <div class="next-steps">
                    <h4>💪 Keep Moving Forward:</h4>
                    <ul>
                        <li><strong>Continue exploring opportunities</strong> with other companies in our ecosystem</li>
                        <li><strong>Update your profile</strong> and skills to attract more opportunities</li>
                        <li><strong>Network with entrepreneurs</strong> through Kollint Ventures events</li>
                        <li><strong>Consider starting your own venture</strong> and apply to our accelerator program</li>
                    </ul>
                </div>

            @else
                <p>Your application status for <strong>{{ $company->name }}</strong> has been updated to: <strong>{{ ucfirst($status) }}</strong></p>
                
                @if($message)
                <div>
                    <h4>Message from the Founder:</h4>
                    <div class="message-box">
                        {{ $message }}
                    </div>
                </div>
                @endif
            @endif

            <div style="text-align: center; margin: 30px 0;">
                @if($status === 'accepted')
                    <a href="{{ route('skilled-personnel.applications') }}" class="btn success">View Your Applications</a>
                @else
                    <a href="{{ route('skilled-personnel.opportunities') }}" class="btn">Explore More Opportunities</a>
                @endif
            </div>

            <p>Thank you for being part of the Kollint Ventures community. We're committed to connecting talented individuals with innovative African startups.</p>
        </div>

        <div class="footer">
            <p>This is an automated message from Kollint Ventures.</p>
            <p>Building stronger teams for African entrepreneurship.</p>
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
