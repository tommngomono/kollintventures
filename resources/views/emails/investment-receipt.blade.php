<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Investment Receipt - Kollint Ventures</title>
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
        .receipt-details {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e5e5e5;
        }
        .detail-row:last-child {
            border-bottom: none;
            font-weight: 600;
            font-size: 18px;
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
            <h1>Investment Receipt</h1>
        </div>
        
        <div class="content">
            <h2>Thank you for your investment!</h2>
            
            <p>Dear {{ $investor->name }},</p>
            
            <p>We have successfully processed your investment. Below are the details of your transaction:</p>
            
            <div class="receipt-details">
                <div class="detail-row">
                    <span>Receipt Number:</span>
                    <span><strong>{{ $receiptNumber }}</strong></span>
                </div>
                <div class="detail-row">
                    <span>Date:</span>
                    <span>{{ $date }}</span>
                </div>
                <div class="detail-row">
                    <span>Investment Type:</span>
                    <span>{{ ucfirst($investment->investment_type) }}</span>
                </div>
                @if($investment->company)
                <div class="detail-row">
                    <span>Company:</span>
                    <span>{{ $investment->company->name }}</span>
                </div>
                <div class="detail-row">
                    <span>Industry:</span>
                    <span>{{ $investment->company->industry }}</span>
                </div>
                @endif
                @if($investment->aidia_talk_id)
                <div class="detail-row">
                    <span>Aidia Talk:</span>
                    <span>{{ $investment->aidiaTask->title ?? 'N/A' }}</span>
                </div>
                @endif
                <div class="detail-row">
                    <span>Investment Amount:</span>
                    <span><strong>${{ number_format($investment->amount, 2) }}</strong></span>
                </div>
                @if($investment->equity_percentage)
                <div class="detail-row">
                    <span>Equity Percentage:</span>
                    <span>{{ $investment->equity_percentage }}%</span>
                </div>
                @endif
                <div class="detail-row">
                    <span>Status:</span>
                    <span>{{ ucfirst($investment->status) }}</span>
                </div>
                @if($investment->payment_reference)
                <div class="detail-row">
                    <span>Payment Reference:</span>
                    <span>{{ $investment->payment_reference }}</span>
                </div>
                @endif
            </div>
            
            <p><strong>What happens next?</strong></p>
            <ul>
                <li>You will receive regular updates on the project's progress</li>
                <li>Our team will facilitate communication between you and the entrepreneur</li>
                <li>You can track your investment performance in your dashboard</li>
                <li>Legal documentation will be processed and shared with you</li>
            </ul>
            
            <p>If you have any questions about this investment or need assistance, please don't hesitate to contact our support team.</p>
            
            <p>Thank you for supporting African innovation!</p>
            
            <p>Best regards,<br>
            The Kollint Ventures Team</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
            <p>This is an automated receipt. Please keep this for your records.</p>
        </div>
    </div>
</body>
</html>
