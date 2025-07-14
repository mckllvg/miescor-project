<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SAP Access Request Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4CAF50; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .footer { padding: 20px; text-align: center; color: #666; font-size: 12px; }
        .details { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #4CAF50; }
        .action-btn { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SAP Access Request Approved</h1>
        </div>
        
        <div class="content">
            <p>Hello SAP Basis Team,</p>
            
            <p>A new SAP access request has been approved and requires your attention for processing.</p>
            
            <div class="details">
                <h3>Request Details:</h3>
                <p><strong>Employee:</strong> {{ $request->user->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $request->email ?? 'N/A' }}</p>
                <p><strong>Personnel Number:</strong> {{ $request->personnel_no ?? 'N/A' }}</p>
                <p><strong>Position:</strong> {{ $request->position->position ?? 'N/A' }}</p>
                <p><strong>Cost Center:</strong> {{ $request->costcenter_id ?? 'N/A' }}</p>
                <p><strong>WBS:</strong> {{ $request->wbs_id ?? 'N/A' }}</p>
                <p><strong>Approved By:</strong> {{ $request->approver->name ?? 'N/A' }}</p>
                <p><strong>Approved At:</strong> {{ $request->approved_at ? $request->approved_at->format('M d, Y H:i') : 'N/A' }}</p>
                @if($request->approval_notes)
                    <p><strong>Notes:</strong> {{ $request->approval_notes }}</p>
                @endif
            </div>
            
            <p>Please process this request in SAP and update the status accordingly.</p>
            
            <p>Best regards,<br>
            MIESCOR Request System</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message from the MIESCOR Request Management System.</p>
        </div>
    </div>
</body>
</html>
