<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f0f5;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 520px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        /* ✅ Purple Conclave Header */
        .header {
            background: linear-gradient(135deg, #0b0e75 0%, #2d57ed 60%, #a855f7 100%);
            padding: 28px 24px;
            text-align: center;
            position: relative;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #a855f7, #e879f9, #a855f7);
        }

        .header h2 {
            color: #fff;
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .header .subtitle {
            color: #e0d0ff;
            font-size: 12px;
            margin-top: 6px;
            font-style: italic;
            letter-spacing: 0.5px;
        }

        .body-content {
            padding: 28px 24px;
        }

        .greeting {
            font-size: 16px;
            color: #0b0e75;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .message {
            font-size: 14px;
            line-height: 1.7;
            color: #555;
            margin-bottom: 18px;
        }

        /* ✅ Success Badge */
        .success-badge {
            display: inline-block;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            border: 1px solid #c8e6c9;
        }

        /* ✅ Details Card */
        .details {
            background: #faf5ff;
            border: 1px solid #e9d5ff;
            border-radius: 8px;
            padding: 18px 20px;
            margin: 20px 0;
        }

        .details h3 {
            margin: 0 0 12px 0;
            font-size: 13px;
            color: #2d57ed;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #e9d5ff;
            font-size: 14px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #888;
            font-size: 13px;
        }

        .detail-value {
            color: #333;
            font-weight: 600;
            font-size: 13px;
            text-align: right;
        }

        .detail-value.id {
            color: #2d57ed;
            font-size: 14px;
        }

        .closing {
            font-size: 14px;
            color: #555;
            line-height: 1.7;
            margin-top: 20px;
        }

        .closing a {
            color: #2d57ed;
            text-decoration: none;
            font-weight: 600;
        }

        .closing a:hover {
            text-decoration: underline;
        }

        /* ✅ Footer */
        .footer {
            background: #f8f8fc;
            padding: 20px 24px;
            text-align: center;
            border-top: 1px solid #eee;
        }

        .footer .team {
            font-size: 14px;
            color: #0b0e75;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .footer .org {
            font-size: 12px;
            color: #999;
            margin: 0;
        }

        .footer .org a {
            color: #2d57ed;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">

        <!-- ✅ Header -->
        <div class="header">
            <h2>PGI Alumni Association</h2>

        </div>

        <!-- ✅ Body -->
        <div class="body-content">

            <p class="greeting">Dear {{ $profile->title }} {{ $profile->firstname }} {{ $profile->lastname }},</p>

            <p class="message">
                We are pleased to inform you that your registration for the
                <strong>Global PGI Alumni Summit 2026</strong> is successful.
                We look forward to seeing you at this grand event.
            </p>

            <div class="success-badge">✅ Registration Approved</div>

            <!-- ✅ Details -->
            <div class="details">
                <h3>Your Registration Details</h3>

                <div class="detail-row">
                    <span class="detail-label">Alumni ID: </span>
                    <span class="detail-value id">{{ $membershipId }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Full Name: </span>
                    <span class="detail-value">{{ $profile->title }} {{ $profile->firstname }}
                        {{ $profile->lastname }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email: </span>
                    <span class="detail-value">{{ $alumni->email }}</span>
                </div>

            </div>

            <p class="closing">
                Feel free to contact us in case of any clarifications.<br>
                For more information, visit
                <a href="https://pgialumni.teemac.co.in">pgialumni.teemac.co.in</a>
            </p>

        </div>

        <!-- ✅ Footer -->
        <div class="footer">
            <p class="team">Regards,<br>PGI Alumni Team</p>
            <p class="org"><a href="https://pgialumni.teemac.co.in">pgialumni.teemac.co.in</a></p>
        </div>

    </div>
</body>

</html>