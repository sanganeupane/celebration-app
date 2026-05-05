@extends('admin.layout')

@section('title', 'Celebration Orders')
@section('page_title', '📋 Celebration Orders Management')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-2">Total Orders</h5>
                        <h2 class="mb-0">{{ $totalOrders }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-warning text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-2">Pending Orders</h5>
                        <h2 class="mb-0">{{ $pendingOrders }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-2">Completed Orders</h5>
                        <h2 class="mb-0">{{ $completedOrders }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <div class="card text-center bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-2">Total Revenue</h5>
                        <h2 class="mb-0">${{ number_format($totalAmount, 2) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-1 mb-3">
                <div class="card text-center bg-danger text-white {{ $trashedCount > 0 ? 'cursor-pointer' : '' }}" 
                     @if($trashedCount > 0) onclick="window.location='{{ route('order.trashed') }}'" title="Click to view trashed orders" @endif
                     style="@if($trashedCount > 0) cursor: pointer; @endif">
                    <div class="card-body">
                        <h5 class="card-title mb-2">🗑️ Trash</h5>
                        <h2 class="mb-0">{{ $trashedCount }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders List Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="bi bi-list-check icon-love-pink"></i> All Celebration Orders
                    </h5>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('order.create') }}" class="btn btn-sm btn-love">
                        <i class="bi bi-plus-circle"></i> New Order
                    </a>
                    <a href="{{ route('order.export') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-download"></i> Export CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Name & Email</th>
                                    <th>Celebration Type</th>
                                    <th>Celebration Date</th>
                                    <th>Payment Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>
                                            <strong>#{{ $order->id }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $order->name }}</strong><br>
                                                <small class="text-muted">{{ $order->email }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {!! $order->getCelebrationTypeLabel() !!}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="bi bi-calendar-event text-primary"></i>
                                            {{ $order->celebration_date->format('M d, Y') }}
                                        </td>
                                        <td>
                                            <small>
                                                {!! $order->getPaymentTypeLabel() !!}
                                            </small>
                                        </td>
                                        <td>
                                            <strong class="text-success">${{ number_format($order->amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            {!! $order->getStatusBadge() !!}
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $order->created_at->format('M d, Y H:i') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <a href="{{ route('order.show', $order->id) }}" class="btn btn-sm btn-primary" title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('order.edit', $order->id) }}" class="btn btn-sm btn-secondary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('order.destroy', $order->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="Page navigation" class="mt-4">
                        {{ $orders->links() }}
                    </nav>
                @else
                    <div class="alert alert-info text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                        <h5 class="mt-3">No Orders Yet</h5>
                        <p class="mb-0">Start creating celebration orders to manage them here.</p>
                        <a href="{{ route('order.create') }}" class="btn btn-love btn-sm mt-3">
                            <i class="bi bi-plus-circle"></i> Create First Order
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to table rows
    document.querySelectorAll('table tbody tr').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(255, 107, 157, 0.05)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
</script>
@endsection
