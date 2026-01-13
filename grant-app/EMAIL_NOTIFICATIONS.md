# Email Notification System Implementation

## Overview
This document outlines the complete email notification system implemented for the Laravel grant application system. The system automatically sends emails to applicants and administrators when application status changes occur.

## Features Implemented

### 1. Email Notifications for Applicants
- **Application Submitted**: Confirmation email when application is received
- **Application Under Review**: Notification when review process starts
- **Application Approved**: Congratulations email with approval details
- **Application Rejected**: Rejection email with feedback (if provided)

### 2. Email Notifications for Administrators
- **New Application Submitted**: Alert when new applications need review

## Components Created

### Mailable Classes
- `App\Mail\ApplicationSubmitted` - Handles submission confirmation
- `App\Mail\ApplicationUnderReview` - Handles under review notification  
- `App\Mail\ApplicationApproved` - Handles approval notification
- `App\Mail\ApplicationRejected` - Handles rejection notification
- `App\Mail\NewApplicationForAdmin` - Handles admin notifications

### Notification Classes
- `App\Notifications\ApplicationStatusChanged` - Central notification handler
- `App\Notifications\NewApplicationSubmitted` - Admin notification handler

### Job Queue System
- `App\Jobs\SendApplicationEmailNotification` - Queued email processor with retry logic

### Controllers
- `App\Http\Controllers\Admin\ApplicationManagementController` - Admin interface for managing applications

### Email Templates
- `resources/views/emails/application/` - Applicant email templates
- `resources/views/emails/admin/` - Admin email templates

## How It Works

### Application Submission Flow
1. Applicant submits application via `ApplicationController@store`
2. Uses `Application::createWithNotifications()` method
3. Automatically dispatches two email jobs:
   - Confirmation email to applicant
   - Notification email to all admin users

### Status Change Flow
1. Admin updates application status via `ApplicationManagementController`
2. Model methods automatically dispatch email jobs:
   - `markAsUnderReview()` → Under review email
   - `approve()` → Approval email
   - `reject()` → Rejection email

### Queue Processing
- All emails are processed via Laravel queue system for performance
- Jobs have retry logic: 3 attempts with exponential backoff (1min, 5min, 15min)
- Failed jobs are logged with detailed error information

## Configuration

### Mail Settings
Update `.env` file for email configuration:
```env
MAIL_MAILER=smtp
MAIL_HOST=your-mail-server
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Queue Configuration
```env
QUEUE_CONNECTION=database
```

## Admin Routes Added
- `GET /admin/applications` - List all applications with filters
- `GET /admin/applications/dashboard` - Application statistics
- `GET /admin/applications/{application}` - View application details
- `PUT /admin/applications/{application}` - Update application status
- `POST /admin/applications/{application}/approve` - Quick approve
- `POST /admin/applications/{application}/reject` - Quick reject
- `POST /admin/applications/{application}/start-review` - Start review
- `DELETE /admin/applications/{application}` - Delete application

## Applicant Routes Added
- `GET /applicant/applications` - List user's applications
- `GET /applicant/applications/{application}` - View application details
- `GET /applicant/applications/create/{grant}` - Create new application
- `POST /applicant/applications` - Store new application

## Database Schema
The system uses existing tables with these key fields:

### Applications Table
- `status` (enum: submitted, under_review, approved, rejected)
- `progress` (integer: 0-100)
- `review_notes` (text: optional feedback)
- `submitted_at` (timestamp)
- `reviewed_at` (timestamp)

## Testing
Comprehensive test suite included in `tests/Unit/ApplicationEmailTest.php`:
- Tests all email triggers
- Validates queue job creation
- Tests retry configuration
- Validates status changes

## Performance Considerations
1. **Queue-based Processing**: All emails sent asynchronously
2. **Retry Logic**: Failed emails automatically retried with exponential backoff
3. **Error Logging**: Detailed logging for troubleshooting
4. **Minimal Database Queries**: Eager loading used in controllers

## Security Considerations
1. **Authorization Checks**: All routes protected with authentication and role-based access
2. **Input Validation**: All form inputs validated
3. **CSRF Protection**: All form submissions protected
4. **SQL Injection Prevention**: Using Eloquent ORM

## Usage Instructions

### For Applicants
1. Submit application through grant form
2. Receive email confirmation
3. Get status update emails as application progresses
4. View application history in dashboard

### For Administrators
1. Login to admin panel
2. View new applications dashboard
3. Review application details
4. Update status (approve/reject/start review)
5. Applicants automatically notified via email

## Customization

### Email Templates
Modify blade templates in:
- `resources/views/emails/application/`
- `resources/views/emails/admin/`

### Notification Content
Update content in Mailable classes in `app/Mail/`

### Adding New Notifications
1. Create new Mailable class
2. Add new type to `SendApplicationEmailNotification` job
3. Update model methods to dispatch new notification type

## Troubleshooting

### Common Issues
1. **Emails not sending**: Check mail configuration in `.env`
2. **Queue not processing**: Run `php artisan queue:work`
3. **Missing translations**: Ensure all templates exist
4. **Authorization errors**: Check user roles and middleware

### Monitoring
- Check Laravel logs for email job failures
- Monitor queue worker status
- Track application status changes in database

This email notification system provides a robust, scalable solution for keeping all stakeholders informed throughout the grant application lifecycle.