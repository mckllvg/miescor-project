<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAP Access Request Approved</title>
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
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #218838;
        }
        .details-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 20px;
            margin: 20px 0;
        }
        .detail-row {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.5;
        }
        .detail-label {
            font-weight: bold;
            color: #495057;
            display: inline-block;
            width: 140px;
        }
        .detail-value {
            color: #333333;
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
            .detail-label {
                width: 100px !important;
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
                                        <img src="{{ $message->embed(public_path() . '/images/miescor/logo.png') }}" alt="MIESCOR Logo" style="max-height: 60px;">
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
                                            Hello IT Team,
                                        </p>
                                        
                                        <p style="font-size: 16px; color: #333333; margin: 0 0 15px 0; padding: 0; line-height: 1.5;">
                                            A new SAP access request has been approved and requires your attention for processing.
                                        </p>
                                        
                                        <div class="details-box">
                                            <h3 style="margin: 0 0 15px 0; color: #333333; font-size: 18px;">Request Details:</h3>
                                            <div class="detail-row">
                                                <span class="detail-label">Employee:</span>
                                                <span class="detail-value">{{ $request->user->name ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Email:</span>
                                                <span class="detail-value">{{ $request->email ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Personnel Number:</span>
                                                <span class="detail-value">{{ $request->personnel_no ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Position:</span>
                                                <span class="detail-value">{{ $request->position->position ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Cost Center:</span>
                                                <span class="detail-value">{{ $request->costcenter_id ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">WBS:</span>
                                                <span class="detail-value">{{ $request->wbs_id ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Reference #:</span>
                                                <span class="detail-value">{{ $request->reference_number }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Approved By:</span>
                                                <span class="detail-value">{{ $request->approver->name ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Approved At:</span>
                                                <span class="detail-value">{{ $request->approved_at ? $request->approved_at->format('M d, Y H:i') : 'N/A' }}</span>
                                            </div>
                                            @if($request->approval_notes)
                                                <div class="detail-row">
                                                    <span class="detail-label">Notes:</span>
                                                    <span class="detail-value">{{ $request->approval_notes }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <p style="font-size: 16px; color: #333333; margin: 0 0 15px 0; padding: 0; line-height: 1.5;">
                                            Please process this request and update the status accordingly.
                                        </p>
                                        
                                        <p style="font-size: 16px; color: #333333; margin: 0 0 15px 0; padding: 0; line-height: 1.5;">
                                            Best regards,<br>
                                            MIESCOR Request System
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
