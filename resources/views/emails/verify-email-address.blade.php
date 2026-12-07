@extends('emails.layout')

@section('content')
    <div style="background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 12px; padding: 20px 22px; text-align: center; margin-bottom: 24px;">
        <p style="margin: 0 0 6px; color: #0f766e; font-size: 18px; font-weight: 800;">
            Confirm your email address
        </p>
        <p style="margin: 0; color: #475569; font-size: 14px;">
            Hi {{ $userName }}, verify that you can receive email at this address.
        </p>
    </div>

    <p style="color: #475569; font-size: 15px; line-height: 1.6; margin: 0 0 24px;">
        Referral commissions connected to your enrollment will remain pending until this email address is verified.
    </p>

    <div style="text-align: center; margin: 26px 0 10px;">
        <a href="{{ $verificationUrl }}" style="background-color: #05B396; color: #ffffff; padding: 14px 34px; border-radius: 8px; text-decoration: none; font-size: 15px; font-weight: 700; display: inline-block;">
            Verify Email Address
        </a>
    </div>

    <p style="color: #64748b; font-size: 13px; line-height: 1.6; margin: 20px 0 0;">
        This link expires in 24 hours. If you did not create this account, you can ignore this email.
    </p>
@endsection
