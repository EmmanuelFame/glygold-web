@component('mail::message')
# Hi {{ $recipientName }},

Welcome to **GlyGold**.

Please verify your email address to secure your account and continue using dashboard features.

@component('mail::button', ['url' => $verificationUrl])
Verify Email Address
@endcomponent

If you did not create this account, no further action is required.

Thanks,  
**GlyGold Team**

@include('emails.notifications.partials.footer')
@endcomponent
