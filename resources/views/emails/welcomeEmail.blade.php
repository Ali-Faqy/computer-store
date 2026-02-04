<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Email</title>
    <style>
        /* Reset some default styles */
        body, html {
            margin: 0;
            padding: 0;
            background-color: #f4f6f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .email-container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 30px;
        }

        .header {
            background-color: #4CAF50;
            color: #ffffff;
            text-align: center;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
            border-radius: 10px 10px 0 0;
        }

        .content {
            padding: 20px;
            color: #333333;
            line-height: 1.6;
            font-size: 16px;
        }

        .content p {
            margin: 15px 0;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #888888;
            font-size: 14px;
        }

        @media (max-width: 620px) {
            .email-container {
                margin: 20px;
                padding: 20px;
            }

            .header {
                font-size: 20px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            Welcome to Our Platform!
        </div>

        <div class="content">
            <h2>Hello, {{ $user->name }} 👋</h2>
            <p>We're excited to have you on board. Thank you for joining us!</p>
            <p>Get ready to explore all the features we offer and make the most out of your experience.</p>
            <p>Best Regards,<br>Faqy Tech Team</p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Our Platform. All rights reserved.
        </div>
    </div>
</body>
</html>
