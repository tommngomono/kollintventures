<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investment Allocated - Kollint Ventures</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #ff6b35;
            margin-bottom: 10px;
        }
        .title {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #6c757d;
            font-size: 16px;
        }
        .highlight-box {
            background: linear-gradient(135deg, #ff6b35, #f39c12);
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            margin: 25px 0;
        }
        .amount {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .allocation-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            margin: 10px 0;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #ff6b35;
        }
        .company-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 16px;
        }
        .company-details {
            color: #6c757d;
            font-size: 14px;
            margin-top: 2px;
        }
        .allocation-amount {
            font-weight: bold;
            color: #ff6b35;
            font-size: 18px;
        }
        .info-section {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .info-title {
            font-weight: 600;
            color: #0066cc;
            margin-bottom: 10px;
        }
        .cta-button {
            display: inline-block;
            background: #ff6b35;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 20px 0;
            text-align: center;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 14px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }
        .stat-item {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #ff6b35;
        }
        .stat-label {
            color: #6c757d;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🚀 Kollint Ventures</div>
            <div class="title">Your Investment Has Been Allocated!</div>
            <div class="subtitle">We've successfully invested your funds across promising African startups</div>
        </div>

        <div class="highlight-box">
            <div class="amount">KSh {{ number_format($totalAllocated, 0) }}</div>
            <div>Successfully Allocated Across {{ $companiesCount }} {{ Str::plural('Company', $companiesCount) }}</div>
        </div>

        <p>Dear {{ $investor->name }},</p>

        <p>Great news! We've successfully allocated your general deposit of <strong>KSh {{ number_format($investment->amount, 0) }}</strong> across our carefully selected portfolio companies. Our investment team has strategically distributed your funds to maximize growth potential while minimizing risk.</p>

        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">{{ $companiesCount }}</div>
                <div class="stat-label">{{ Str::upper(Str::plural('COMPANY', $companiesCount)) }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ number_format($investment->allocations->sum('shares_allocated')) }}</div>
                <div class="stat-label">TOTAL SHARES</div>
            </div>
        </div>

        <h3 style="color: #2c3e50; margin-top: 30px;">📊 Your Investment Breakdown</h3>
        
        @foreach($investment->allocations as $allocation)
        <div class="allocation-item">
            <div>
                <div class="company-name">{{ $allocation->company->name }}</div>
                <div class="company-details">
                    {{ number_format($allocation->shares_allocated) }} shares @ KSh {{ number_format($allocation->share_price_at_allocation, 2) }} per share
                    <br>{{ $allocation->company->industry }} • Allocated {{ $allocation->allocated_at->format('M j, Y') }}
                </div>
            </div>
            <div class="allocation-amount">
                KSh {{ number_format($allocation->allocated_amount, 0) }}
            </div>
        </div>
        @endforeach

        <div class="info-section">
            <div class="info-title">🎯 What Happens Next?</div>
            <ul style="margin: 0; padding-left: 20px;">
                <li><strong>Track Performance:</strong> Monitor your investment growth in real-time through your portfolio dashboard</li>
                <li><strong>Regular Updates:</strong> Receive quarterly reports on company performance and portfolio growth</li>
                <li><strong>Growth Calculations:</strong> Your returns are calculated based on actual share price movements of each company</li>
                <li><strong>Professional Management:</strong> Our team continues to monitor and optimize your investment allocations</li>
            </ul>
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/investor/portfolio') }}" class="cta-button">
                📈 View Your Portfolio
            </a>
        </div>

        <div class="info-section">
            <div class="info-title">💡 Why This Approach Works</div>
            <p style="margin: 0;">By diversifying your investment across multiple companies, we reduce risk while maximizing your exposure to Africa's most promising startups. Each company was selected based on rigorous due diligence, market potential, and growth trajectory.</p>
        </div>

        <p>Thank you for trusting Kollint Ventures with your investment. We're committed to helping you achieve strong returns while supporting the growth of innovative African businesses.</p>

        <p>If you have any questions about your allocations or would like to discuss your investment strategy, please don't hesitate to reach out to our investment team.</p>

        <div class="footer">
            <p><strong>Kollint Ventures Ltd</strong><br>
            Empowering African Innovation<br>
            <a href="mailto:investments@kollintventures.com" style="color: #ff6b35;">investments@kollintventures.com</a></p>
            
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                This email contains confidential investment information. Please keep this information secure and do not share with unauthorized parties.
            </p>
        </div>
    </div>
</body>
</html>
