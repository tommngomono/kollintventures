<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Team Application</title>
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
        .applicant-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 10px 0;
        }
        .skill-tag {
            background: #e67e22;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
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
        .message-box {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kollint Ventures</h1>
            <h2>👥 New Team Application</h2>
        </div>

        <div class="content">
            <p>Dear {{ $company->founder->name }},</p>
            
            <p>You have received a new team application for <strong>{{ $company->name }}</strong>!</p>
            
            <div class="applicant-details">
                <h3>Applicant Information:</h3>
                <p><strong>Name:</strong> {{ $applicant->name }}</p>
                <p><strong>Email:</strong> {{ $applicant->email }}</p>
                @if($applicant->phone)
                <p><strong>Phone:</strong> {{ $applicant->phone }}</p>
                @endif
                @if($applicant->city || $applicant->country)
                <p><strong>Location:</strong> 
                    @if($applicant->city){{ $applicant->city }}@endif
                    @if($applicant->city && $applicant->country), @endif
                    @if($applicant->country){{ $applicant->country }}@endif
                </p>
                @endif
                
                @if($applicant->bio)
                <p><strong>Bio:</strong></p>
                <p>{{ $applicant->bio }}</p>
                @endif
            </div>

            @if($application->skills_offered && count($application->skills_offered) > 0)
            <div style="margin: 20px 0;">
                <h4>Skills Offered:</h4>
                <div class="skills-list">
                    @foreach($application->skills_offered as $skillId)
                        @php
                            $skill = \App\Models\Skill::find($skillId);
                        @endphp
                        @if($skill)
                            <span class="skill-tag">{{ $skill->name }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            @if($application->message)
            <div>
                <h4>Application Message:</h4>
                <div class="message-box">
                    {{ $application->message }}
                </div>
            </div>
            @endif

            <p>You can review this application and make a decision in your entrepreneur dashboard.</p>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('entrepreneur.team-applications') }}" class="btn">Review Application</a>
            </div>

            <p><strong>Next Steps:</strong></p>
            <ul>
                <li>Review the applicant's profile and skills</li>
                <li>Consider how they can contribute to your team</li>
                <li>Accept or decline the application with feedback</li>
                <li>If accepted, reach out to discuss next steps</li>
            </ul>
        </div>

        <div class="footer">
            <p>This is an automated message from Kollint Ventures.</p>
            <p>Building stronger teams for African startups.</p>
            <p>&copy; {{ date('Y') }} Kollint Ventures Ltd. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
