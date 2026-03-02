<x-mail::message>
# Delivered: {{ $orderLabel }}

Hi {{ $user->name }},

Your order **{{ $orderLabel }}** has been succesfully delivered.

**Delivered At:**  
{{ $order->full_name }}  
{{ $order->address }}  
{{ $order->city }}, {{ $order->state }} {{ $order->zip }}  
Phone: {{ $order->phone }}

<x-mail::button :url="$trackUrl">
View Order
</x-mail::button>
Thank you for showing interest.

Team Footwear Studio
</x-mail::message>
