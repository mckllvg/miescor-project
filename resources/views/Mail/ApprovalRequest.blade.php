<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Request Approval Required</title>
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
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #0056b3;
        }
        .details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>🔔 New Request Requires Your Approval</h2>
    </div>

    <div class="content">
        <p>Hello,</p>
        
        <p>A new request has been submitted and requires your approval:</p>

        <div class="details">
            <h3>Request Details:</h3>
            <p><strong>Employee:</strong> {{ $request->name }}</p>
            <p><strong>Email:</strong> {{ $request->email }}</p>
            <p><strong>Personnel Number:</strong> {{ $request->personnel_no }}</p>
            <p><strong>Position:</strong> {{ $request->position->position ?? 'N/A' }}</p>
            <p><strong>Cost Center:</strong> {{ $request->costcenter_id ?? 'N/A' }}</p>
            <p><strong>WBS:</strong> {{ $request->wbs_id ?? 'N/A' }}</p>
            <p><strong>Submitted:</strong> {{ $request->created_at->format('M d, Y g:i A') }}</p>
        </div>

        <p>Please review this request and take appropriate action:</p>

        <div style="text-align: center;">
            <a href="{{ $approvalUrl }}" class="button">Review & Approve/Reject Request</a>
        </div>

        <p><strong>Note:</strong> Click the button above to access the approval page where you can approve or reject this request with comments.</p>
    </div>

    <div class="footer">
        <p>This is an automated notification from the MIESCOR Request Management System.</p>
        <p>If you have any questions, please contact the system administrator.</p>
    </div>
</body>
</html> 