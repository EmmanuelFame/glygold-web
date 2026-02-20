@component('mail::message')
# Hi {{ $recipientName }},

Your payment status has been updated.

@component('mail::panel')
**Payment ID:** #{{ $paymentId }}  
**Provider:** {{ $provider }}  
**Method:** {{ $method }}  
**Invoice:** {{ $invoiceNumber }}  
**Amount:** {{ $amountLabel }}  
**Previous Status:** {{ $fromStatus }}  
**Current Status:** {{ $toStatus }}  
**Updated At:** {{ $updatedAt }}
@endcomponent

@if(!empty($statusMessage))
{{ $statusMessage }}
@endif

@component('mail::button', ['url' => $ordersUrl])
View My Orders
@endcomponent

Thanks,  
**GlyGold Team**

@include('emails.notifications.partials.footer')
@endcomponent
