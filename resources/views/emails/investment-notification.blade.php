<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Investment Notification</title>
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
        .content {
            padding: 30px;
        }
        .investment-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #e67e22;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kollint Ventures</h1>
            @if($type === 'new_investment')
                <h2>🎉 New Investment Received!</h2>
            @else
                <h2>✅ Investment Confirmed</h2>
            @endif
        </div>

        <div class="content">
            @if($type === 'new_investment')
                <!-- Email to Entrepreneur -->
                <p>Dear {{ $company->founder->name }},</p>
                
                <p>Congratulations! You have received a new investment in <strong>{{ $company->name }}</strong>.</p>
                
                <div class="investment-details">
                    <h3>Investment Details:</h3>
                    <p><strong>Investor:</strong> {{ $investor->name }}</p>
                    <p><strong>Investment Amount:</strong> <span class="amount">${{ number_format($investment->amount, 2) }}</span></p>
                    <p><strong>Investment Type:</strong> {{ ucfirst(str_replace('_', ' ', $investment->type)) }}</p>
                    <p><strong>Equity Percentage:</strong> {{ number_format($investment->equity_percentage, 2) }}%</p>
                    <p><strong>Investment Date:</strong> {{ $investment->investment_date->format('F j, Y') }}</p>
                </div>

                <p>This investment will help accelerate your company's growth. The investor's contact information:</p>
                <p><strong>Email:</strong> {{ $investor->email }}</p>
                @if($investor->phone)
                <p><strong>Phone:</strong> {{ $investor->phone }}</p>
                @endif

                <p>We recommend reaching out to thank them and discuss next steps for your partnership.</p>

            @else
                <!-- Email to Investor -->
                <p>Dear {{ $investor->name }},</p>
                
                <p>Thank you for your investment in <strong>{{ $company->name }}</strong>! Your investment has been successfully processed.</p>
                
                <div class="investment-details">
                    <h3>Your Investment Summary:</h3>
                    <p><strong>Company:</strong> {{ $company->name }}</p>
                    <p><strong>Investment Amount:</strong> <span class="amount">${{ number_format($investment->amount, 2) }}</span></p>
                    <p><strong>Investment Type:</strong> {{ ucfirst(str_replace('_', ' ', $investment->type)) }}</p>
                    <p><strong>Equity Acquired:</strong> {{ number_format($investment->equity_percentage, 2) }}%</p>
                    <p><strong>Investment Date:</strong> {{ $investment->investment_date->format('F j, Y') }}</p>
                </div>

                <p>You now own {{ number_format($investment->equity_percentage, 2) }}% equity in {{ $company->name }}.</p>
                
                <p><strong>Entrepreneur Contact:</strong></p>
                <p>{{ $company->founder->name }} - {{ $company->founder->email }}</p>
                
                <p>You can track your investment progress in your investor dashboard.</p>
            @endif

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/') }}" class="btn">Visit Dashboard</a>
            </div>
        </div>

        <div class="footer">
            <p>This is an automated message from Kollint Ventures.</p>
            <p>Supporting African entrepreneurship and innovation.</p>
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
