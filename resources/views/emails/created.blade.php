<x-mail::message>
# Order Confirmed: {{ $orderLabel }}

Hi {{ $user->name }},

Your order has been successfully placed.

**Order Number:** {{ $orderLabel }}  
**Order Date:** {{ $order->created_at?->format('d M Y, h:i A') }}  
**Payment:** {{ strtoupper($order->payment_method ?? 'N/A') }}  
**Total:** {{ strtoupper($order->currency) }} {{ number_format((float)$order->amount, 2) }}

**Delivery Address:**  
{{ $order->full_name }}  
{{ $order->address }}  
{{ $order->city }}, {{ $order->state }} {{ $order->zip }}  
Phone: {{ $order->phone }}

<table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse;">
    <thead>
    <tr>
        <th align="left">Product</th>
        <th align="left">Qty</th>
        <th align="left">Price</th>
        <th align="left">Total</th>
    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        @php
            $img = $item->product?->image
                ?? optional($item->product?->images->firstWhere('is_primary', true))->image_path
                ?? optional($item->product?->images->first())->image_path
                ?? 'images/placeholder.png';
        @endphp
        <tr>
            <td>
                <img src="{{ asset($img) }}" width="46" height="46" style="border-radius:6px;vertical-align:middle;">
                <span style="vertical-align:middle;"> {{ $item->product_name }} @if($item->size) ({{ $item->size }}) @endif</span>
            </td>
            <td>{{ $item->quantity }}</td>
            <td>{{ strtoupper($order->currency) }} {{ number_format((float)$item->price, 2) }}</td>
            <td>{{ strtoupper($order->currency) }} {{ number_format((float)$item->total, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<x-mail::button :url="$trackUrl">
Track Order
</x-mail::button>
Thank you for showing interest.

Team Footwear Studio
</x-mail::message>
