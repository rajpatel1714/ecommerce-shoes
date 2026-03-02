@extends('admin.layouts.admin')

@section('content')
<style>
    .admin-orders-actions {
        display: flex;
        align-items: center;
        width: 100%;
        gap: 8px;
        white-space: nowrap;
    }

    .admin-orders-actions .stripe-label {
        margin: 0;
        color: #8f9bad;
        font-size: 14px;
    }

    .admin-orders-actions .btn {
        margin-left: auto;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                <h4 class="card-title text-white">Orders Management</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr class="text-secondary">
                                <th>#Order ID</th>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>{{ $order->order_no ?? ('#ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT)) }}</td>
                                    <td>{{ $order->full_name ?? 'N/A' }}</td>
                                    <td>{{ $order->payer_email ?? $order->user?->email ?? 'N/A' }}</td>
                                    <td>{{ strtoupper($order->currency) }} {{ number_format($order->amount, 2) }}</td>

                                    <td>
                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <select name="order_status"
                                                    class="form-control">
                                                <option value="order_placed" {{ $order->order_status == 'order_placed' ? 'selected' : '' }}>Order Placed</option>
                                                <option value="dispatched" {{ $order->order_status == 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                                                <option value="out_for_delivery" {{ $order->order_status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                                <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            </select>
                                    </td>

                                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>

                                    <td class="admin-orders-actions">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            Update
                                        </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
