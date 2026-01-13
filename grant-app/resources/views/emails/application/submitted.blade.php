<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grant Application Received</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="margin: 0; font-size: 28px;">Grant Application Received!</h1>
        <p style="margin: 10px 0 0 0; font-size: 16px; opacity: 0.9;">Your application has been successfully submitted</p>
    </div>
    
    <div style="background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;">
        <p>Hello {{ $user->name }},</p>
        
        <p>Thank you for applying for our grant program. We're pleased to confirm that your application has been received and is now being processed.</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea;">
            <h3 style="margin: 0 0 15px 0; color: #667eea;">Application Details:</h3>
            <p style="margin: 5px 0;"><strong>Grant:</strong> {{ $grant->title }}</p>
            <p style="margin: 5px 0;"><strong>Requested Amount:</strong> ${{ number_format($application->requested_amount, 2) }}</p>
            <p style="margin: 5px 0;"><strong>Application ID:</strong> #{{ $application->id }}</p>
            <p style="margin: 5px 0;"><strong>Submitted At:</strong> {{ $application->submitted_at->format('M d, Y h:i A') }}</p>
        </div>
        
        <p><strong>What happens next?</strong></p>
        <ul style="padding-left: 20px;">
            <li>Your application will be reviewed by our grant committee</li>
            <li>You'll receive email notifications as your application status changes</li>
            <li>The review process typically takes 2-3 weeks</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('applicant.applications.show', $application->id) }}" 
               style="background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                View Your Application
            </a>
        </div>
        
        <p style="margin: 30px 0 0 0; padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 14px; color: #6c757d;">
            If you have any questions, please don't hesitate to contact our support team.<br>
            Best regards,<br>
            The Grant Application Team
        </p>
    </div>
</body>
</html>