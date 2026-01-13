<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status Update</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #4f46e5;
            margin: 0;
            font-size: 28px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            margin: 20px 0;
        }
        .status-submitted { background-color: #fef3c7; color: #92400e; }
        .status-under_review { background-color: #e9d5ff; color: #6b21a8; }
        .status-approved { background-color: #d1fae5; color: #065f46; }
        .status-rejected { background-color: #fee2e2; color: #991b1b; }
        .info-box {
            background-color: #f8fafc;
            border-left: 4px solid #4f46e5;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 5px 5px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
        }
        .btn:hover {
            background-color: #4338ca;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Grant Application System</h1>
        </div>

        @if($isAdminNotification)
            <p>Hello Admin,</p>
            <p>An application has been <strong>approved</strong> in the grant system:</p>
        @else
            <p>Hello {{ $application->user->name }},</p>
            <p>Your grant application status has been updated:</p>
        @endif

        <div style="text-align: center; margin: 30px 0;">
            <span class="status-badge status-{{ $status }}">
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </span>
        </div>

        <div class="info-box">
            <h3>Application Details</h3>
            <p><strong>Application ID:</strong> #{{ $application->id }}</p>
            <p><strong>Grant:</strong> {{ $application->grant->title }}</p>
            <p><strong>Requested Amount:</strong> ${{ number_format($application->requested_amount, 2) }}</p>
            <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $status)) }}</p>
            <p><strong>Progress:</strong> {{ $application->progress }}%</p>
            
            @if($notes)
                <p><strong>{{ $isAdminNotification ? 'Approval' : 'Review' }} Notes:</strong> {{ $notes }}</p>
            @endif
        </div>

        @if($status === 'approved')
            <div style="text-align: center;">
                <p>Congratulations! Your grant application has been approved.</p>
                @if(!$isAdminNotification)
                    <a href="{{ route('applicant.applications.show', $application->id) }}" class="btn">
                        View Application Details
                    </a>
                @endif
            </div>
        @elseif($status === 'rejected')
            <div class="info-box" style="background-color: #fef2f2; border-color: #dc2626;">
                <p>We regret to inform you that your application was not approved. {{ $notes ?? 'Please review the feedback provided and consider reapplying in the future.' }}</p>
            </div>
        @elseif($status === 'under_review')
            <div class="info-box">
                <p>Your application is currently under review. Our team will carefully evaluate your submission and you will receive an update once a decision has been made.</p>
            </div>
        @endif

        <div class="footer">
            <p>This is an automated message from the Grant Application System.</p>
            <p>If you have any questions, please contact our support team.</p>
        </div>
    </div>
</body>
</html>