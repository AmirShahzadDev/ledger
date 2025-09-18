<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to the Team</title>
    <style>
        /* Tailwind CSS styles for email compatibility */
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #374151;
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 20px;
            text-align: center;
            border-radius: 12px 12px 0 0;
        }
        .email-content {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .welcome-title {
            color: #ffffff;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .welcome-subtitle {
            color: #e5e7eb;
            font-size: 16px;
            margin: 8px 0 0 0;
        }
        .content-title {
            color: #111827;
            font-size: 24px;
            font-weight: 600;
            margin: 0 0 20px 0;
        }
        .content-text {
            color: #6b7280;
            font-size: 16px;
            margin: 0 0 24px 0;
        }
        .credentials-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 24px;
            margin: 24px 0;
        }
        .credential-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .credential-item:last-child {
            border-bottom: none;
        }
        .credential-label {
            font-weight: 600;
            color: #374151;
        }
        .credential-value {
            color: #6b7280;
            font-family: 'Courier New', monospace;
            background: #ffffff;
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #d1d5db;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            margin: 24px 0;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #9ca3af;
            font-size: 14px;
        }
        .logo {
            width: 60px;
            height: 60px;
            background: #ffffff;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
        }
        .highlight-box {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 1px solid #f59e0b;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
        }
        .highlight-title {
            color: #92400e;
            font-weight: 600;
            margin: 0 0 8px 0;
        }
        .highlight-text {
            color: #78350f;
            margin: 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="logo">
                <span class="logo-text">CL</span>
            </div>
            <h1 class="welcome-title">Welcome to the Team!</h1>
            <p class="welcome-subtitle">You're now part of our amazing organization</p>
        </div>

        <!-- Content -->
        <div class="email-content">
            <h2 class="content-title">Hello {{ $user->name }}!</h2>
            
            <p class="content-text">
                Welcome to the team! We're excited to have you on board. Your account has been successfully created and you're now ready to start collaborating with your team members.
            </p>

            <div class="highlight-box">
                <h3 class="highlight-title">🎉 Account Created Successfully</h3>
                <p class="highlight-text">
                    Your team member account has been set up with the following details. Please keep these credentials safe for your first login.
                </p>
            </div>

            <!-- Credentials Box -->
            <div class="credentials-box">
                <h3 style="color: #374151; font-size: 18px; font-weight: 600; margin: 0 0 16px 0;">Your Account Details</h3>
                
                <div class="credential-item">
                    <span class="credential-label">Full Name:</span>
                    <span class="credential-value">{{ $user->name }}</span>
                </div>
                
                <div class="credential-item">
                    <span class="credential-label">Email Address:</span>
                    <span class="credential-value">{{ $user->email }}</span>
                </div>
                
                <div class="credential-item">
                    <span class="credential-label">Position:</span>
                    <span class="credential-value">{{ $user->position }}</span>
                </div>
                
                <div class="credential-item">
                    <span class="credential-label">Phone:</span>
                    <span class="credential-value">{{ $user->phone }}</span>
                </div>
                
                <div class="credential-item">
                    <span class="credential-label">Temporary Password:</span>
                    <span class="credential-value">12345678</span>
                </div>
            </div>

            <p class="content-text">
                <strong>Important:</strong> Please change your password immediately after your first login for security purposes.
            </p>

            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/login" class="cta-button">
                    🚀 Login to Your Account
                </a>
            </div>

            <p class="content-text">
                If you have any questions or need assistance, please don't hesitate to reach out to your team lead or our support team.
            </p>

            <p class="content-text">
                Welcome aboard!<br>
                <strong>The Constroot Team</strong>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This email was sent to {{ $user->email }} from Constroot Ledger System.</p>
            <p>© {{ date('Y') }} Constroot. All rights reserved.</p>
        </div>
    </div>
</body>
</html> 