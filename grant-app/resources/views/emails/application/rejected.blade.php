<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update on Your Grant Application</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="margin: 0; font-size: 28px;">Application Update</h1>
        <p style="margin: 10px 0 0 0; font-size: 16px; opacity: 0.9;">A decision has been made on your application</p>
    </div>
    
    <div style="background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;">
        <p>Hello {{ $user->name }},</p>
        
        <p>We have completed the careful review of your grant application. After thorough consideration by our review committee, we must inform you that your application was not approved at this time.</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #fa709a;">
            <h3 style="margin: 0 0 15px 0; color: #fa709a;">Application Details:</h3>
            <p style="margin: 5px 0;"><strong>Grant:</strong> {{ $grant->title }}</p>
            <p style="margin: 5px 0;"><strong>Requested Amount:</strong> ${{ number_format($application->requested_amount, 2) }}</p>
            <p style="margin: 5px 0;"><strong>Application ID:</strong> #{{ $application->id }}</p>
            <p style="margin: 5px 0;"><strong>Reviewed On:</strong> {{ $application->reviewed_at->format('M d, Y h:i A') }}</p>
            @if($application->review_notes)
                <p style="margin: 15px 0 0 0;"><strong>Reason:</strong></p>
                <p style="margin: 5px 0; font-style: italic;">{{ $application->review_notes }}</p>
            @endif
        </div>
        
        <p><strong>Why wasn't it approved?</strong></p>
        <ul style="padding-left: 20px;">
            <li>Funding was limited and competition was strong</li>
            <li>Your application may not have fully met all criteria</li>
            <li>Priority was given to projects with different focus areas</li>
        </ul>
        
        <p><strong>What you can do now:</strong></p>
        <ul style="padding-left: 20px;">
            <li>Review the feedback provided and strengthen your proposal</li>
            <li>Consider applying for our next funding cycle</li>
            <li>Explore other grant opportunities that may be better aligned</li>
            <li>Contact our team for guidance on future applications</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('applicant.applications.show', $application->id) }}" 
               style="background: #fa709a; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                View Application & Feedback
            </a>
        </div>
        
        <p style="margin: 30px 0 0 0; padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 14px; color: #6c757d;">
            Please don't be discouraged. Many successful grant recipients were not approved on their first attempt.<br>
            We encourage you to apply again in the future.<br>
            Best regards,<br>
            The Grant Review Committee
        </p>
    </div>
</body>
</html>