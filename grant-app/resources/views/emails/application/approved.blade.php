<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Congratulations! Application Approved</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="margin: 0; font-size: 28px;">Congratulations! 🎉</h1>
        <p style="margin: 10px 0 0 0; font-size: 16px; opacity: 0.9;">Your grant application has been approved</p>
    </div>
    
    <div style="background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;">
        <p>Congratulations {{ $user->name }}!</p>
        
        <p>We are thrilled to inform you that your grant application has been <strong>approved</strong>! Your proposal impressed our review committee and we're excited to support your project.</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #4facfe;">
            <h3 style="margin: 0 0 15px 0; color: #4facfe;">Approval Details:</h3>
            <p style="margin: 5px 0;"><strong>Grant:</strong> {{ $grant->title }}</p>
            <p style="margin: 5px 0;"><strong>Approved Amount:</strong> ${{ number_format($application->requested_amount, 2) }}</p>
            <p style="margin: 5px 0;"><strong>Application ID:</strong> #{{ $application->id }}</p>
            <p style="margin: 5px 0;"><strong>Approved On:</strong> {{ $application->reviewed_at->format('M d, Y h:i A') }}</p>
            @if($application->review_notes)
                <p style="margin: 15px 0 0 0;"><strong>Review Notes:</strong></p>
                <p style="margin: 5px 0; font-style: italic;">{{ $application->review_notes }}</p>
            @endif
        </div>
        
        <p><strong>What happens next?</strong></p>
        <ul style="padding-left: 20px;">
            <li>You'll receive disbursement instructions within 5-7 business days</li>
            <li>Our finance team will contact you regarding payment details</li>
            <li>You may be required to provide additional documentation</li>
            <li>Progress reports will be scheduled according to grant terms</li>
        </ul>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('applicant.applications.show', $application->id) }}" 
               style="background: #4facfe; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                View Approval Details
            </a>
        </div>
        
        <p style="margin: 30px 0 0 0; padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 14px; color: #6c757d;">
            We look forward to seeing the amazing work you'll accomplish with this grant.<br>
            Congratulations once again on this achievement!<br>
            Best regards,<br>
            The Grant Committee
        </p>
    </div>
</body>
</html>