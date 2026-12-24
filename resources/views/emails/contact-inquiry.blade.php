@extends('emails.layout')

@section('content')
    <!-- Inquiry Alert Banner -->
    <div style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border: 1px solid #a7f3d0; border-radius: 12px; padding: 18px 22px; text-align: center; margin-bottom: 24px;">
        <p style="margin: 0 0 4px; color: #065f46; font-size: 17px; font-weight: 800; letter-spacing: -0.2px;">
            📩 New Contact Form Inquiry
        </p>
        <p style="margin: 0; color: #047857; font-size: 14px; font-weight: 500;">
            A visitor submitted a message via the Contact Us page
        </p>
    </div>

    <!-- Sender Details Card -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 22px;">
        <tr>
            <td style="padding: 18px 20px;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 14px; line-height: 1.7;">
                    <tr>
                        <td style="color: #64748b; width: 110px; font-weight: 600; padding: 4px 0;">Name:</td>
                        <td style="color: #0f172a; font-weight: 700; padding: 4px 0;">{{ $senderName }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; width: 110px; font-weight: 600; padding: 4px 0;">Email:</td>
                        <td style="color: #05B396; font-weight: 700; padding: 4px 0;">
                            <a href="mailto:{{ $senderEmail }}" style="color: #05B396; text-decoration: none;">{{ $senderEmail }}</a>
                        </td>
                    </tr>
                    @if(!empty($senderPhone))
                    <tr>
                        <td style="color: #64748b; width: 110px; font-weight: 600; padding: 4px 0;">Phone:</td>
                        <td style="color: #0f172a; font-weight: 600; padding: 4px 0;">{{ $senderPhone }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="color: #64748b; width: 110px; font-weight: 600; padding: 4px 0;">Subject:</td>
                        <td style="color: #0f172a; font-weight: 700; padding: 4px 0;">{{ $inquirySubject }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Message Body -->
    <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #05B396; border-radius: 8px; padding: 16px 18px; margin-bottom: 20px;">
        <p style="margin: 0 0 8px; color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px;">
            Message
        </p>
        <p style="margin: 0; color: #1e293b; font-size: 14px; line-height: 1.65; white-space: pre-line;">{{ $messageBody }}</p>
    </div>

    <p style="color: #64748b; font-size: 13px; line-height: 1.5; margin: 0;">
        You can reply directly to this email to respond to <strong>{{ $senderName }}</strong> ({{ $senderEmail }}).
    </p>
@endsection
