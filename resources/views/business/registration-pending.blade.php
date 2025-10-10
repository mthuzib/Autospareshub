<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Under Review</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #cc0000 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .header {
            background: linear-gradient(135deg, #cc0000 0%, #800000 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .header::before {
            content: '✓';
            font-size: 60px;
            font-weight: bold;
            display: block;
            margin-bottom: 15px;
            animation: checkmark 0.8s ease-out 0.3s both;
        }

        @keyframes checkmark {
            from {
                transform: scale(0) rotate(180deg);
                opacity: 0;
            }

            to {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 16px;
            opacity: 0.9;
        }

        .content {
            padding: 40px 30px;
        }

        .status-card {
            background: #ffe6e6;
            border-left: 4px solid #cc0000;
            padding: 25px;
            margin-bottom: 30px;
            border-radius: 0 8px 8px 0;
        }

        .status-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .status-title::before {
            content: '⏳';
            margin-right: 10px;
            font-size: 20px;
        }

        .status-description {
            color: #666;
            line-height: 1.6;
        }

        .timeline {
            margin: 30px 0;
        }

        .timeline-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            padding-left: 20px;
            position: relative;
        }

        .timeline-item::before {
            content: '';
            width: 12px;
            height: 12px;
            background: #cc0000;
            border-radius: 50%;
            position: absolute;
            left: 0;
            top: 6px;
        }

        .timeline-item.pending::before {
            background: #ff4444;
        }

        .timeline-item.future::before {
            background: #666;
        }

        .timeline-content h3 {
            font-size: 16px;
            color: #333;
            margin-bottom: 5px;
        }

        .timeline-content p {
            color: #666;
            font-size: 14px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .info-box {
            background: white;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .info-box-icon {
            font-size: 30px;
            margin-bottom: 15px;
            display: block;
        }

        .info-box h3 {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
        }

        .info-box p {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }

        .contact-info {
            background: #1a1a1a;
            color: white;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
        }

        .contact-info h3 {
            color: white;
            margin-bottom: 15px;
        }

        .contact-info p {
            color: #ccc;
            margin-bottom: 8px;
        }

        .actions {
            text-align: center;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #cc0000 0%, #800000 100%);
            color: white;
            border: none;
        }

        .btn-secondary {
            background: transparent;
            color: #cc0000;
            border: 2px solid #cc0000;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .reference-number {
            background: #ffe6e6;
            border: 1px solid #ffb3b3;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }

        .reference-number strong {
            color: #cc0000;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
            }

            .header,
            .content {
                padding: 30px 20px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Registration Submitted Successfully!</h1>
            <p>Thank you for your business registration</p>
        </div>

        <div class="content">
            <div class="status-card">
    <div class="status-title">
        Your Application is Under Review
    </div>
    <div class="status-description">
        We've received your business registration and our team is currently reviewing your application.
        <strong>You'll receive an email with your login password once approved.</strong>
        This process typically takes 1-3 business days.
    </div>
</div>

            {{-- <div class="reference-number">
                <p>Your Reference Number:</p>
                <strong>{{ session('reference_number', 'BR-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT)) }}</strong>
                <p><small>Please save this number for future reference</small></p>
            </div> --}}

            <div class="timeline">
                <h3 style="margin-bottom: 20px; color: #333;">Application Process</h3>

                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>✅ Application Submitted</h3>
                        <p>Your registration form has been successfully submitted</p>
                    </div>
                </div>

                <div class="timeline-item pending">
                    <div class="timeline-content">
                        <h3>🔍 Under Review</h3>
                        <p>Our team is verifying your business information and documents</p>
                    </div>
                </div>

                <div class="timeline-item future">
                    <div class="timeline-content">
                        <h3>📧 Email Notification</h3>
                        <p>You'll receive an email with the review outcome</p>
                    </div>
                </div>

                <div class="timeline-item future">
                    <div class="timeline-content">
                        <h3>🚀 Account Activation</h3>
                        <p>If approved, you'll receive your login credentials</p>
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-box">
                    <span class="info-box-icon">⏱️</span>
                    <h3>Review Time</h3>
                    <p>Applications are typically reviewed within 1-3 business days</p>
                </div>

                <div class="info-box">
                    <span class="info-box-icon">📱</span>
                    <h3>Email Updates</h3>
                    <p>Check your email regularly for updates on your application status</p>
                </div>
            </div>

            <div class="contact-info">
                <h3>Need Help?</h3>
                <p><strong>📧 Email:</strong> business-support@autospareshub.com</p>
                <p><strong>📞 Phone:</strong> +20765578843</p>
                <p><strong>🕒 Support Hours:</strong> Monday - Friday, 9:00 AM - 5:00 PM</p>
            </div>

            <div class="actions">
                <a href="{{ route('home') }}" class="btn btn-primary">Return to Homepage</a>
            </div>
        </div>
    </div>

    <script>
        // Add some interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Animate timeline items
            const timelineItems = document.querySelectorAll('.timeline-item');
            timelineItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '0';
                    item.style.transform = 'translateX(-20px)';
                    item.style.transition = 'all 0.5s ease-out';

                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateX(0)';
                    }, 100);
                }, index * 200);
            });
        });
    </script>
</body>

</html>
