<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau message de contact</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .email-header p {
            margin: 10px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .email-body {
            padding: 30px 20px;
        }
        .info-block {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-left: 4px solid #6366f1;
            border-radius: 4px;
        }
        .info-block strong {
            color: #6366f1;
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-block span {
            color: #333333;
            font-size: 16px;
        }
        .message-block {
            margin-top: 20px;
            padding: 20px;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }
        .message-block strong {
            color: #6366f1;
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: bold;
        }
        .message-content {
            color: #4b5563;
            line-height: 1.6;
            font-size: 15px;
            white-space: pre-line;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
            border-top: 1px solid #e5e7eb;
        }
        .email-footer a {
            color: #6366f1;
            text-decoration: none;
        }
        .subject-badge {
            display: inline-block;
            background-color: #fbbf24;
            color: #6366f1;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>Nouveau Message de Contact</h1>
            <p>MACSEC Consulting</p>
            <div class="subject-badge">{{ $subjectLabel }}</div>
        </div>

        <!-- Body -->
        <div class="email-body">
            <!-- Client Info -->
            <div class="info-block">
                <strong>Nom complet</strong>
                <span>{{ $contactData['name'] }}</span>
            </div>

            <div class="info-block">
                <strong>Email</strong>
                <span><a href="mailto:{{ $contactData['email'] }}" style="color: #6366f1; text-decoration: none;">{{ $contactData['email'] }}</a></span>
            </div>

            @if(!empty($contactData['phone']))
            <div class="info-block">
                <strong>Téléphone</strong>
                <span><a href="tel:{{ $contactData['phone'] }}" style="color: #6366f1; text-decoration: none;">{{ $contactData['phone'] }}</a></span>
            </div>
            @endif

            <div class="info-block">
                <strong>Sujet</strong>
                <span>{{ $subjectLabel }}</span>
            </div>

            <!-- Message -->
            <div class="message-block">
                <strong>Message du client :</strong>
                <div class="message-content">{{ $contactData['message'] }}</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p><strong>MACSEC Consulting</strong></p>
            <p>Management Appui Conseil Suivi Évaluation et Contrôle</p>
            <p>Quartier Kosseye, Niamey, Niger</p>
            <p>
                 <a href="tel:+22794790189">+227 94 79 01 89</a> | 
                <a href="tel:+22787474284">+227 87 47 42 84</a>
            </p>
            <p><a href="mailto:macsecconsult@gmail.com">macsecconsult@gmail.com</a></p>
            <p style="margin-top: 15px; color: #9ca3af; font-size: 11px;">
                Ce message a été envoyé via le formulaire de contact du site web MACSEC Consulting
            </p>
        </div>
    </div>
</body>
</html>