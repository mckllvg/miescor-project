<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SAP Access Request {{ ucfirst($status) }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: {{ $status === 'approved' ? '#4CAF50' : '#f44336' }}; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .footer { padding: 20px; text-align: center; color: #666; font-size: 12px; }
        .details { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid {{ $status === 'approved' ? '#4CAF50' : '#f44336' }}; }
        .status-badge { display: inline-block; padding: 5px 10px; background: {{ $status === 'approved' ? '#4CAF50' : '#f44336' }}; color: white; border-radius: 3px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SAP Access Request {{ ucfirst($status) }}</h1>
        </div>
        
        <div class="content">
            <p>Hello {{ $request->user->name ?? 'User' }},</p>
            
            @if($status === 'approved')
                <p>Your access request has been <span class="status-badge">APPROVED</span> and is now being processed by the IT team.</p>
                
                <div class="details">
                    <h3>Request Details:</h3>
                    <p><strong>Employee:</strong> {{ $request->user->name ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $request->email ?? 'N/A' }}</p>
                    <p><strong>Personnel Number:</strong> {{ $request->personnel_no ?? 'N/A' }}</p>
                    <p><strong>Position:</strong> {{ $request->position->position ?? 'N/A' }}</p>
                    <p><strong>Cost Center:</strong> {{ $request->costcenter_id ?? 'N/A' }}</p>
                    <p><strong>WBS:</strong> {{ $request->wbs_id ?? 'N/A' }}</p>
                    <p><strong>Reference #:</strong> {{ $request->reference_number }}</p>
                    <p><strong>Approved By:</strong> {{ $request->approver->name ?? 'N/A' }}</p>
                    <p><strong>Approved At:</strong> {{ $request->approved_at ? $request->approved_at->format('M d, Y H:i') : 'N/A' }}</p>
                    @if($request->approval_notes)
                        <p><strong>Notes:</strong> {{ $request->approval_notes }}</p>
                    @endif
                </div>
                
                <p>The IT team will process your request and you will receive access once the setup is complete.</p>
                
            @else
                <p>Your access request has been <span class="status-badge">REJECTED</span>.</p>
                
                <div class="details">
                    <h3>Request Details:</h3>
                    <p><strong>Employee:</strong> {{ $request->user->name ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $request->email ?? 'N/A' }}</p>
                    <p><strong>Personnel Number:</strong> {{ $request->personnel_no ?? 'N/A' }}</p>
                    <p><strong>Position:</strong> {{ $request->position->position ?? 'N/A' }}</p>
                    <p><strong>Cost Center:</strong> {{ $request->costcenter_id ?? 'N/A' }}</p>
                    <p><strong>WBS:</strong> {{ $request->wbs_id ?? 'N/A' }}</p>
                    <p><strong>Reference #:</strong> {{ $request->reference_number }}</p>
                    <p><strong>Rejected By:</strong> {{ $request->approver->name ?? 'N/A' }}</p>
                    <p><strong>Rejected At:</strong> {{ $request->rejected_at ? $request->rejected_at->format('M d, Y H:i') : 'N/A' }}</p>
                    @if($request->approval_notes)
                        <p><strong>Reason for Rejection:</strong> {{ $request->approval_notes }}</p>
                    @endif
                </div>
                
                <p>If you have any questions about this decision, please contact your approver or the IT department.</p>
            @endif
            
            <p>Best regards,<br>
            MIESCOR Request System</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message from the MIESCOR Request Management System.</p>
        </div>
    </div>
</body>
</html>
