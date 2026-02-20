@component('mail::message')
# Hi {{ $recipientName }},

This is a reminder that your maintenance period is ending in **{{ $daysBefore }} day{{ $daysBefore === 1 ? '' : 's' }}**.

@component('mail::panel')
**Store:** {{ $storeName }}  
**Plan:** {{ $planName }}  
**Next Billing Date:** {{ $nextBillingAt }}  
**Maintenance Amount:** {{ $amountLabel }}
@endcomponent

If you want to renew ahead of time, contact support or create a new maintenance order in your dashboard.

@component('mail::button', ['url' => $dashboardUrl])
Open Dashboard
@endcomponent

Thanks,  
**GlyGold Team**

@include('emails.notifications.partials.footer')
@endcomponent
