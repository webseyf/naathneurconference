<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Partnership Proposal</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1e293b; background-color: #f8fafc; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        
        <div style="background: #0f172a; padding: 24px; text-align: center; border-bottom: 3px solid #d4af37;">
            <h1 style="color: #ffffff; font-size: 20px; margin: 0; font-family: Georgia, serif;">
                Executive Office of International Engagement
            </h1>
            <p style="color: #d4af37; font-size: 12px; margin: 4px 0 0; text-transform: uppercase; letter-spacing: 1px;">
                Naath Nuer Leadership Global Assembly
            </p>
        </div>

        <div style="padding: 24px;">
            <h2 style="font-size: 18px; color: #0f172a; margin-top: 0; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                New Institutional Partnership Proposal
            </h2>

            <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 20px;">
                <tr>
                    <td style="padding: 8px 0; color: #64748b; width: 160px; font-weight: bold;">Organization:</td>
                    <td style="padding: 8px 0; color: #0f172a;"><strong>{{ $inquiry->organization_name }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Contact Person:</td>
                    <td style="padding: 8px 0; color: #0f172a;">{{ $inquiry->contact_person }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Email:</td>
                    <td style="padding: 8px 0; color: #0f172a;"><a href="mailto:{{ $inquiry->email }}" style="color: #1e40af;">{{ $inquiry->email }}</a></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Telephone:</td>
                    <td style="padding: 8px 0; color: #0f172a;">{{ $inquiry->telephone ?? 'Not provided' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Country:</td>
                    <td style="padding: 8px 0; color: #0f172a;">{{ $inquiry->country }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Partnership Track:</td>
                    <td style="padding: 8px 0; color: #0f172a;"><span style="background: #e2e8f0; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">{{ $inquiry->partnership_type }}</span></td>
                </tr>
            </table>

            <div style="background: #f1f5f9; padding: 16px; border-radius: 8px; border-left: 4px solid #d4af37; font-size: 14px; color: #334155; margin-bottom: 24px;">
                <strong style="display: block; margin-bottom: 6px; color: #0f172a;">Proposal Summary & Scope:</strong>
                <p style="margin: 0; white-space: pre-wrap;">{{ $inquiry->proposal_summary }}</p>
            </div>

            <p style="font-size: 12px; color: #64748b; margin-bottom: 0;">
                Log in to the <a href="https://www.naathnuerassembly.com/admin/login" style="color: #1e40af; font-weight: bold;">Administrative Portal</a> to review this institutional proposal.
            </p>
        </div>

    </div>
</body>
</html>

