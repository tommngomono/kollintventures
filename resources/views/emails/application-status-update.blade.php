<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status Update - Kollint Ventures</title>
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
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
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
        .greeting {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .content {
            font-size: 16px;
            line-height: 1.7;
            color: #34495e;
            margin-bottom: 25px;
        }
        .application-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .detail-item {
            margin-bottom: 10px;
        }
        .detail-label {
            font-weight: 600;
            color: #2c3e50;
        }
        .detail-value {
            color: #34495e;
        }
        .feedback-section {
            background: #e8f4fd;
            border-left: 4px solid #3498db;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .feedback-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .next-steps {
            background: #d4edda;
            border-left: 4px solid #27ae60;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .cta-button {
            display: inline-block;
            background: #e67e22;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 20px 0;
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
        
        @media only screen and (max-width: 600px) {
            .email-wrapper {
                margin: 0 10px;
                border-radius: 8px;
            }
            .email-header, .email-body, .email-footer {
                padding: 24px 20px;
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
            <!-- Status Badge -->
            <div class="status-badge status-{{ $status }}">
                @if($status === 'approved')
                    ✅ Application Approved
                @elseif($status === 'rejected')
                    ❌ Application Not Approved
                @else
                    ⏳ Application Under Review
                @endif
            </div>

            <div class="greeting">
                Hello {{ $user->name }},
            </div>
            
            <div class="content">
                @if($status === 'approved')
                    <p><strong>Congratulations!</strong> We are excited to inform you that your application for <strong>{{ $application->company_name }}</strong> has been approved for the Kollint Ventures accelerator program.</p>
                    
                    <p>We were impressed by your innovative approach and believe your startup has great potential to make a significant impact in the African market.</p>
                @elseif($status === 'rejected')
                    <p>Thank you for submitting your application for <strong>{{ $application->company_name }}</strong> to the Kollint Ventures accelerator program.</p>
                    
                    <p>After careful review, we have decided not to move forward with your application at this time. This decision was not easy, as we received many high-quality applications.</p>
                @else
                    <p>Thank you for submitting your application for <strong>{{ $application->company_name }}</strong> to the Kollint Ventures accelerator program.</p>
                    
                    <p>Your application is currently under review by our team. We will get back to you with a decision soon.</p>
                @endif
            </div>

            <!-- Application Details -->
            <div class="application-details">
                <div class="detail-item">
                    <span class="detail-label">Company:</span>
                    <span class="detail-value">{{ $application->company_name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Industry:</span>
                    <span class="detail-value">{{ $application->industry }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Stage:</span>
                    <span class="detail-value">{{ ucfirst($application->stage) }}</span>
                </div>
                @if($status === 'approved' && $company_stage)
                <div class="detail-item">
                    <span class="detail-label">Program Stage:</span>
                    <span class="detail-value">{{ ucfirst($company_stage) }}</span>
                </div>
                @endif
                <div class="detail-item">
                    <span class="detail-label">Submitted:</span>
                    <span class="detail-value">{{ $application->submitted_at->format('M j, Y') }}</span>
                </div>
            </div>

            <!-- Feedback Section -->
            @if($feedback)
            <div class="feedback-section">
                <div class="feedback-title">Feedback from our Review Team:</div>
                <div>{{ $feedback }}</div>
            </div>
            @endif

            <!-- Next Steps -->
            @if($status === 'approved')
            <div class="next-steps">
                <div class="feedback-title">🎉 Next Steps:</div>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>You will receive a welcome package with program details within 24 hours</li>
                    <li>Our team will contact you to schedule an onboarding call</li>
                    <li>Access your entrepreneur dashboard to track your progress</li>
                    <li>Join our community of African entrepreneurs and mentors</li>
                </ul>
            </div>

            <a href="{{ route('entrepreneur.dashboard') }}" class="cta-button">
                Access Your Dashboard
            </a>
            @elseif($status === 'rejected')
            <div class="content">
                <p>We encourage you to continue developing your idea and consider reapplying in the future. The African startup ecosystem needs innovative entrepreneurs like you.</p>
                
                <p>Feel free to reach out if you have any questions about the feedback or would like guidance on strengthening your application.</p>
            </div>
            @else
            <div class="content">
                <p>In the meantime, you can access your entrepreneur dashboard to view your application status and make any necessary updates.</p>
            </div>

            <a href="{{ route('entrepreneur.dashboard') }}" class="cta-button">
                View Application Status
            </a>
            @endif

            <div class="content">
                <p>Thank you for choosing Kollint Ventures as your partner in building the future of African entrepreneurship.</p>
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
