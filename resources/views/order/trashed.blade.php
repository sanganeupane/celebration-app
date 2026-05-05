@extends('admin.layout')

@section('title', 'Trashed Orders')
@section('page_title', '🗑️ Trashed Celebration Orders')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Trashed Orders Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="bi bi-trash-fill icon-love-pink"></i> Trashed Orders ({{ $trashedCount }})
                    </h5>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('order.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Active Orders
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
                                    <th>Amount</th>
                                    <th>Deleted At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr class="opacity-75">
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
                                            <strong class="text-success">${{ number_format($order->amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $order->deleted_at->format('M d, Y H:i') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <form action="{{ route('order.restore', $order->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                                                    </button>
                                                </form>
                                                <form action="{{ route('order.force-delete', $order->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('This will permanently delete the order. Are you sure?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Permanently Delete">
                                                        <i class="bi bi-trash"></i> Delete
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
                        <i class="bi bi-trash" style="font-size: 2rem;"></i>
                        <h5 class="mt-3">No Trashed Orders</h5>
                        <p class="mb-0">All your orders are safe and active.</p>
                        <a href="{{ route('order.index') }}" class="btn btn-love btn-sm mt-3">
                            <i class="bi bi-arrow-left"></i> View Active Orders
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
