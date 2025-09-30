<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Investment Confirmation - Kollint Ventures</title>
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
        .investment-summary {
            background: #f0f8ff;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
            border: 2px solid #2196F3;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #bbdefb;
        }
        .detail-row:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 18px;
            color: #1976d2;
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
        .company-info {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #4CAF50;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">K</div>
            <h1>Investment Confirmed</h1>
            <p style="margin: 10px 0 0 0;">Thank you for supporting African innovation!</p>
        </div>
        
        <div class="content">
            <h2>Dear {{ $investor->name }},</h2>
            
            <p>Your investment in <strong>{{ $company->name }}</strong> has been successfully processed and confirmed. Thank you for supporting African entrepreneurship and innovation!</p>
            
            <div class="investment-summary">
                <h3 style="margin-top: 0; color: #1976d2;">Investment Summary</h3>
                <div class="detail-row">
                    <span>Company:</span>
                    <span><strong>{{ $company->name }}</strong></span>
                </div>
                <div class="detail-row">
                    <span>Industry:</span>
                    <span>{{ $company->industry }}</span>
                </div>
                <div class="detail-row">
                    <span>Stage:</span>
                    <span>{{ ucfirst($company->stage) }}</span>
                </div>
                <div class="detail-row">
                    <span>Investment Amount:</span>
                    <span><strong>${{ number_format($investment->amount, 2) }}</strong></span>
                </div>
                @if($investment->equity_percentage)
                <div class="detail-row">
                    <span>Equity Acquired:</span>
                    <span>{{ $investment->equity_percentage }}%</span>
                </div>
                @endif
                <div class="detail-row">
                    <span>Investment Date:</span>
                    <span>{{ $investment->investment_date->format('F d, Y') }}</span>
                </div>
            </div>
            
            <div class="company-info">
                <h3 style="margin-top: 0;">About {{ $company->name }}</h3>
                <p style="margin-bottom: 15px;">{{ $company->description }}</p>
                <p><strong>Founder:</strong> {{ $entrepreneur->name }}</p>
                @if($company->location)
                <p><strong>Location:</strong> {{ $company->location }}</p>
                @endif
            </div>
            
            <p><strong>What happens next?</strong></p>
            <ul>
                <li><strong>Legal Documentation:</strong> Investment agreements will be prepared and shared</li>
                <li><strong>Entrepreneur Introduction:</strong> We'll facilitate direct communication with the founder</li>
                <li><strong>Regular Updates:</strong> You'll receive progress reports on the company's growth</li>
                <li><strong>Portfolio Tracking:</strong> Monitor your investment through your investor dashboard</li>
                <li><strong>Community Access:</strong> Join our investor network for insights and opportunities</li>
            </ul>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('investor.portfolio') }}" class="btn">View Your Portfolio</a>
            </div>
            
            <p>Your investment receipt has been sent separately for your records. If you have any questions about this investment or would like to explore additional opportunities, please don't hesitate to contact our team.</p>
            
            <p>Thank you for being part of the Kollint Ventures community and for your commitment to fostering innovation across Africa.</p>
            
            <p>Best regards,<br>
            The Kollint Ventures Team</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
            <p>Building the future of African entrepreneurship</p>
        </div>
    </div>
</body>
</html>
