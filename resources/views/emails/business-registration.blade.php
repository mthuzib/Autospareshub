<!DOCTYPE html>
<html>

<head>
    <title>Business Account Created</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
        }

        .content {
            padding: 20px;
            background-color: white;
        }

        .credentials {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Welcome to Our Platform!</h2>
        </div>

        <div class="content">
            <p>Dear {{ $businessName }},</p>

            <p>Thank you for registering your business with us. Your account has been created successfully.</p>

            <div class="credentials">
                <h3>Your Login Credentials:</h3>
                <p><strong>Email:</strong> {{ $email }}</p>
                <p><strong>Password:</strong> {{ $password }}</p>
            </div>

            <p><strong>Important Security Notes:</strong></p>
            <ul>
                <li>Please change your password after your first login</li>
                <li>Do not share these credentials with anyone</li>
                <li>Keep this email secure and delete it after changing your password</li>
            </ul>

            <p>You can now log in to your account and start using our services.</p>

            <p>If you have any questions, please don't hesitate to contact our support team.</p>

            <p>Best regards,<br>The Team</p>
        </div>

        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>

</html>
