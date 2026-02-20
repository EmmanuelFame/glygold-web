@component('mail::message')
# Hi {{ $recipientName }},

Your order status has been updated.

@component('mail::panel')
**Order ID:** #{{ $orderId }}  
**Store:** {{ $storeName }}  
**Plan:** {{ $planName }}  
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
