<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #059669;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .field {
            margin-bottom: 20px;
        }
        .field-label {
            font-weight: bold;
            color: #059669;
            margin-bottom: 5px;
            display: block;
        }
        .field-value {
            padding: 10px;
            background-color: white;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Contact Form Submission</h1>
        <p>National Local Government Finance Committee</p>
    </div>
    
    <div class="content">
        <p>You have received a new message from the NLGFC website contact form:</p>
        
        <div class="field">
            <span class="field-label">Name:</span>
            <div class="field-value">{{ $name }}</div>
        </div>
        
        <div class="field">
            <span class="field-label">Email:</span>
            <div class="field-value">
                <a href="mailto:{{ $email }}">{{ $email }}</a>
            </div>
        </div>
        
        <div class="field">
            <span class="field-label">Message:</span>
            <div class="field-value" style="white-space: pre-wrap;">{{ $message }}</div>
        </div>
    </div>
    
    <div class="footer">
        <p>This email was sent from the NLGFC website contact form.</p>
        <p>You can reply directly to this email to respond to {{ $name }}.</p>
    </div>
</body>
</html>

