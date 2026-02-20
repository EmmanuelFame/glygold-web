@component('mail::message')
# Hi {{ $recipientName }},

We received a request to reset your **GlyGold** password.

@component('mail::panel')
For security, this link expires in **{{ $expireMinutes }} minutes**.
@endcomponent

@component('mail::button', ['url' => $resetUrl])
Reset Password
@endcomponent

If you did not request a password reset, you can ignore this email.

Thanks,  
**GlyGold Team**

@include('emails.notifications.partials.footer')
@endcomponent
