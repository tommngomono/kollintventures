<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Great News! Your Project Has Been Funded - Kollint Ventures</title>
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
            background: linear-gradient(135deg, #E07A5F, #d16a4a);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .celebration {
            font-size: 48px;
            margin-bottom: 15px;
        }
        .content {
            padding: 40px 30px;
        }
        .investment-details {
            background: #e8f5e8;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
            border: 2px solid #4CAF50;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #c8e6c9;
        }
        .detail-row:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 18px;
            color: #2e7d32;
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
        .next-steps {
            background: #fff3cd;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">K</div>
            <div class="celebration">🎉</div>
            <h1>Congratulations!</h1>
            <p style="margin: 10px 0 0 0; font-size: 18px;">Your project has been funded!</p>
        </div>
        
        <div class="content">
            <h2>Dear {{ $entrepreneur->name }},</h2>
            
            <p>We're thrilled to inform you that <strong>{{ $company->name }}</strong> has received a new investment! This is a significant milestone in your entrepreneurial journey.</p>
            
            <div class="investment-details">
                <h3 style="margin-top: 0; color: #2e7d32;">Investment Details</h3>
                <div class="detail-row">
                    <span>Investor:</span>
                    <span>{{ $investor->name }}</span>
                </div>
                <div class="detail-row">
                    <span>Investment Amount:</span>
                    <span><strong>${{ number_format($investment->amount, 2) }}</strong></span>
                </div>
                @if($investment->equity_percentage)
                <div class="detail-row">
                    <span>Equity:</span>
                    <span>{{ $investment->equity_percentage }}%</span>
                </div>
                @endif
                <div class="detail-row">
                    <span>Investment Type:</span>
                    <span>{{ ucfirst($investment->type) }}</span>
                </div>
                <div class="detail-row">
                    <span>Date:</span>
                    <span>{{ $investment->investment_date->format('F d, Y') }}</span>
                </div>
            </div>
            
            <div class="next-steps">
                <h3 style="margin-top: 0;">What's Next?</h3>
                <ul style="margin: 10px 0;">
                    <li><strong>Legal Documentation:</strong> Our legal team will prepare the investment agreements</li>
                    <li><strong>Investor Introduction:</strong> We'll facilitate a meeting between you and your investor</li>
                    <li><strong>Mentorship:</strong> Access to our network of mentors and advisors</li>
                    <li><strong>Progress Updates:</strong> Regular check-ins to track your growth</li>
                    <li><strong>Additional Support:</strong> Continued access to our accelerator resources</li>
                </ul>
            </div>
            
            <p><strong>About Your Investor:</strong></p>
            <p>{{ $investor->name }} has chosen to invest in {{ $company->name }} because they believe in your vision and potential. This investment represents not just capital, but also confidence in your ability to execute and scale your business.</p>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('entrepreneur.dashboard') }}" class="btn">View Your Dashboard</a>
            </div>
            
            <p>This is just the beginning of an exciting journey. We're here to support you every step of the way as you scale {{ $company->name }} and make a positive impact across Africa.</p>
            
            <p>Once again, congratulations on this achievement!</p>
            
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
