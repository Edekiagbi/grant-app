<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Under Review</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="margin: 0; font-size: 28px;">Your Grant is Under Review!</h1>
        <p style="margin: 10px 0 0 0; font-size: 16px; opacity: 0.9;">Your application is now being carefully evaluated</p>
    </div>
    
    <div style="background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;">
        <p>Hello {{ $user->name }},</p>
        
        <p>Good news! Your grant application has moved to the review stage and is now being carefully evaluated by our grant committee.</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #f093fb;">
            <h3 style="margin: 0 0 15px 0; color: #f093fb;">Application Details:</h3>
            <p style="margin: 5px 0;"><strong>Grant:</strong> {{ $grant->title }}</p>
            <p style="margin: 5px 0;"><strong>Requested Amount:</strong> ${{ number_format($application->requested_amount, 2) }}</p>
            <p style="margin: 5px 0;"><strong>Application ID:</strong> #{{ $application->id }}</p>
            <p style="margin: 5px 0;"><strong>Review Started At:</strong> {{ $application->reviewed_at->format('M d, Y h:i A') }}</p>
        </div>
        
        <p><strong>What happens during review?</strong></p>
        <ul style="padding-left: 20px;">
            <li>Your application is reviewed by multiple committee members</li>
            <li>Each application is evaluated against specific criteria</li>
            <li>All applications receive careful consideration</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('applicant.applications.show', $application->id) }}" 
               style="background: #f093fb; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                Track Your Application
            </a>
        </div>
        
        <p style="margin: 30px 0 0 0; padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 14px; color: #6c757d;">
            You'll receive another notification once a decision has been made.<br>
            We appreciate your patience during this review process.<br>
            Best regards,<br>
            The Grant Review Team
        </p>
    </div>
</body>
</html>