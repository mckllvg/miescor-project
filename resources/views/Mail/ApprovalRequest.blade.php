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
            background-color: #f97316;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #d65a00;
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
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f7f7f7;">
    <table role="presentation" align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #f7f7f7;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; max-width: 600px; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); text-align: left;">
                    <tr>
                        <td class="content-cell" style="padding: 30px; text-align: left;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="text-align: left; padding-bottom: 10px;">
                                        <img src="{{ $message->embed(public_path() . '/images/miescor/logo.png') }}" alt="MIESCOR Logo"
                                    </td>
                                </tr>
                            </table>
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="padding: 20px 0;">
                                        <div style="border-top: 1px solid #e0e0e0; height: 1px; line-height: 1px; font-size: 1px;">&nbsp;</div>
                                    </td>
                                </tr>
                            </table>
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="text-align: left;">
                                        <p style="font-size: 16px; color: #333333; margin: 0 0 15px 0; padding: 0; line-height: 1.5;">
                                            Dear Approver,
                                        </p>
                                        <p style="font-size: 16px; color: #333333; margin: 0 0 15px 0; padding: 0; line-height: 1.5;">
                                            <strong>Reference Number:</strong> {{ $request->reference_number }}
                                        </p>
                                        <p style="font-size: 16px; color: #333333; margin: 0 0 15px 0; padding: 0; line-height: 1.5;">
                                            A new SAP access request has been submitted and requires your approval.
                                        </p>
                                        <p style="font-size: 16px; color: #333333; margin-top: 10px; padding: 0; line-height: 1.5;">
                                            Please review this request and take appropriate action:
                                        </p>
                                        <div style="text-align: center;">
                                            <a href="{{ $approvalUrl }}" class="button">Review &amp; Approve/Reject Request</a>
                                        </div>
                                        <p style="font-size: 16px; color: #333333; margin: 0 0 15px 0; padding: 0; line-height: 1.5;">
                                            Thank you.
                                        </p>
                                        <p class="body-text" style="font-size: 14px; color: #666666; margin: 25px 0 0 0; padding: 0; font-family: Arial, sans-serif; line-height: 1.5;">
                                            If you encounter any technical issues with this notification or the employee portal, please contact our
                                            <a href="mailto:ict.servicedesk@miescor.ph" class="contact-link">ICT Service Desk</a>.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html> 