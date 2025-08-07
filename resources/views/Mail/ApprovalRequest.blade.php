<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Approval Required</title>
    <style type="text/css">
        body {
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        table, td {
            border-collapse: collapse;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }
        img {
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
            -ms-interpolation-mode: bicubic;
        }
        .employee-name {
            font-weight: bold;
            color: #333333;
        }
        .contact-link {
            color: #007bff;
            text-decoration: none;
        }
        .contact-link:hover {
            text-decoration: underline;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            margin: 10px 10px 10px 0;
        }
        .button:hover {
            opacity: 0.9;
        }
        .button-approve {
            background-color: #22c55e !important; /* green */
            color: white !important;
        }
        .button-approve:hover {
            background-color: #15803d !important;
        }
        .button-reject {
            background-color: #ef4444 !important; /* red */
            color: white !important;
        }
        .button-reject:hover {
            background-color: #b91c1c !important;
        }
        @media screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
            }
            .content-cell {
                padding: 20px !important;
            }
            .body-text {
                font-size: 12px !important;
            }
            .button {
                display: block !important;
                width: 100% !important;
                text-align: center !important;
                margin-bottom: 10px !important;
            }
        }
    </style>
</head>
<body>
    <table role="presentation" align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f7f7f7;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
                    <tr>
                        <td class="content-cell" style="padding: 30px;">
                            <table width="100%" role="presentation">
                                <tr>
                                    <td style="text-align: left; padding-bottom: 10px;">
                                        <img src="{{ $message->embed(public_path() . '/images/miescor/logo.png') }}" alt="MIESCOR Logo">
                                    </td>
                                </tr>
                            </table>

                            <hr style="border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;">

                            <p style="font-size: 16px; color: #333333; margin-bottom: 15px;">Dear Approver,</p>

                            <p style="font-size: 16px; color: #333333; margin-bottom: 15px;">
                                <strong>Reference Number:</strong> {{ $request->reference_number }}
                            </p>

                            <p style="font-size: 16px; color: #333333; margin-bottom: 15px;">
                                A new SAP request has been submitted and requires your approval.
                            </p>

                            <p style="font-size: 16px; color: #333333; margin-bottom: 15px;">
                                Please review this request and take appropriate action:
                            </p>

                            <!-- Buttons -->
                            <div>
                                <a href="{{ $approvalUrl }}?action=approve" class="button button-approve">Approve Request</a>
                                <a href="{{ $approvalUrl }}?action=reject" class="button button-reject">Reject Request</a>
                            </div>

                            <p style="font-size: 16px; color: #333333; margin-top: 30px;">
                                Thank you.
                            </p>

                            <p class="body-text" style="font-size: 14px; color: #666666; margin-top: 25px; line-height: 1.5;">
                                If you encounter any technical issues with this notification or the employee portal, please contact our
                                <a href="mailto:ict.servicedesk@miescor.ph" class="contact-link">ICT Service Desk</a>.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
