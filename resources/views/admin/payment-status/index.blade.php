@extends('admin.layouts.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Payment Status Management</h4>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Payment Type</th>
                    <th>Payment Status</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $key => $order)
                    @php
                        $paymentMethod = strtolower((string) ($order->payment_method ?? $order->payment->payment_method ?? ''));
                        $isOnline = in_array($paymentMethod, ['stripe', 'razorpay_upi'], true);
                        $rawStatus = strtolower((string) ($order->payment->payment_status ?? 'pending'));
                        $currentStatus = $isOnline ? 'paid' : (in_array($rawStatus, ['pending', 'paid'], true) ? $rawStatus : 'pending');
                        $isLockedPaid = $currentStatus === 'paid';
                    @endphp
                    <tr>
                        <td>{{ $orders->firstItem() + $key }}</td>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->name ?? $order->full_name ?? 'N/A' }}</td>
                        <td>{{ $order->payer_email ?? $order->user?->email ?? 'N/A' }}</td>
                        <td>{{ strtoupper($order->payment_method ?? $order->payment->payment_method ?? 'N/A') }}</td>
                        <td>
                            <form action="{{ route('admin.payment.update', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <select name="payment_status" class="form-control form-control-sm"
                                    {{ $isLockedPaid ? 'disabled' : '' }}
                                    onchange="this.form.submit()">

                                        @if(!$isOnline && !$isLockedPaid)
                                            <option value="pending"
                                                {{ $currentStatus == 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>
                                        @endif

                                        <option value="paid" {{ $currentStatus == 'paid' ? 'selected' : '' }}>Paid</option>

                                </select>
                                @if($isLockedPaid)
                                    <input type="hidden" name="payment_status" value="paid">
                                @endif
                            </form>
                        </td>
                        <td>{{ $order->currency }} {{ number_format($order->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $orders->links() }}

    </div>
</div>

@endsection
