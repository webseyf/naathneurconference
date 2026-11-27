<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Delegate Registration</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1e293b; background-color: #f8fafc; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        
        <div style="background: #0f172a; padding: 24px; text-align: center; border-bottom: 3px solid #d4af37;">
            <h1 style="color: #ffffff; font-size: 20px; margin: 0; font-family: Georgia, serif;">
                General Conference 2026 Accreditation Desk
            </h1>
            <p style="color: #d4af37; font-size: 12px; margin: 4px 0 0; text-transform: uppercase; letter-spacing: 1px;">
                Naath Nuer Leadership Global Assembly
            </p>
        </div>

        <div style="padding: 24px;">
            <div style="background: #fefce8; border: 1px solid #fef08a; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
                <span style="font-size: 12px; color: #854d0e; text-transform: uppercase; font-weight: bold; display: block;">Official Reference Number:</span>
                <strong style="font-size: 18px; color: #713f12; font-family: monospace;">{{ $registration->reference_no }}</strong>
            </div>

            <h2 style="font-size: 18px; color: #0f172a; margin-top: 0; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                New Delegate Application
            </h2>

            <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 20px;">
                <tr>
                    <td style="padding: 8px 0; color: #64748b; width: 150px; font-weight: bold;">Delegate Name:</td>
                    <td style="padding: 8px 0; color: #0f172a;"><strong>{{ $registration->full_name }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Email:</td>
                    <td style="padding: 8px 0; color: #0f172a;"><a href="mailto:{{ $registration->email }}" style="color: #1e40af;">{{ $registration->email }}</a></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Telephone / WA:</td>
                    <td style="padding: 8px 0; color: #0f172a;">{{ $registration->telephone }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Country of Residence:</td>
                    <td style="padding: 8px 0; color: #0f172a;">{{ $registration->country }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Affiliation / Chapter:</td>
                    <td style="padding: 8px 0; color: #0f172a;">{{ $registration->organization ?? 'Independent Delegate' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; font-weight: bold;">Classification:</td>
                    <td style="padding: 8px 0; color: #0f172a;"><span style="background: #e2e8f0; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">{{ $registration->delegate_category }}</span></td>
                </tr>
            </table>

            @if($registration->message)
            <div style="background: #f1f5f9; padding: 16px; border-radius: 8px; border-left: 4px solid #d4af37; font-size: 14px; color: #334155; margin-bottom: 24px;">
                <strong style="display: block; margin-bottom: 6px; color: #0f172a;">Notes / Logistics:</strong>
                <p style="margin: 0; white-space: pre-wrap;">{{ $registration->message }}</p>
            </div>
            @endif

            <p style="font-size: 12px; color: #64748b; margin-bottom: 0;">
                Log in to the <a href="https://www.naathnuerassembly.com/admin/login" style="color: #1e40af; font-weight: bold;">Administrative Portal</a> to verify and accredit this delegate.
            </p>
        </div>

    </div>
</body>
</html>

