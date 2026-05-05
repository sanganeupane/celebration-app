@extends('admin.layout')

@section('title', 'Order Details - ' . $order->name)
@section('page_title', '💕 Celebration Order Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Header with Status -->
        <div class="card mb-4 hero-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2">{{ $order->name }}'s Celebration Order</h2>
                        <p class="text-muted mb-0">
                            <i class="bi bi-hash"></i> Order #{{ $order->id }} 
                            <i class="bi bi-dot"></i>
                            Created {{ $order->created_at->format('M d, Y H:i') }}
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        {!! $order->getStatusBadge() !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mb-4 d-flex flex-wrap gap-3">
            <a href="{{ route('order.edit', $order->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Edit Order
            </a>
            <a href="{{ route('order.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            <form action="{{ route('order.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this order?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Delete Order
                </button>
            </form>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-md-7">
                <!-- Contact Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-person-fill icon-love-pink"></i> Contact Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Full Name</label>
                                <p class="fs-5 mb-0"><strong>{{ $order->name }}</strong></p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Email Address</label>
                                <p class="fs-5 mb-0">
                                    <span href="mailto:{{ $order->email }}">{{ $order->email }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Phone Number</label>
                                <p class="fs-5 mb-0">
                                    {{ $order->phone ? $order->phone : '<span class="text-muted">Not provided</span>' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Celebration Details -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-party-popper icon-love-purple"></i> Celebration Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Celebration Type</label>
                                <p class="fs-5 mb-0">
                                    <span class="badge bg-light text-dark">
                                        {!! $order->getCelebrationTypeLabel() !!}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Celebration Date</label>
                                <p class="fs-5 mb-0">
                                    <i class="bi bi-calendar-event text-primary"></i>
                                    {{ $order->celebration_date->format('F d, Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label text-muted">Description</label>
                                <p class="mb-0">
                                    {{ $order->celebration_description ? $order->celebration_description : '<span class="text-muted">No description provided</span>' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-credit-card-fill icon-love-blue"></i> Payment Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Payment Method</label>
                                <p class="fs-5 mb-0">
                                    {!! $order->getPaymentTypeLabel() !!}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Amount</label>
                                <p class="fs-5 mb-0">
                                    <strong class="text-success">${{ number_format($order->amount, 2) }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Update -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-toggle2-on icon-love-pink"></i> Update Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('order.update.status', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <select name="status" class="form-control form-control-love" required>
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                    <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>✓ Confirmed</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>✓✓ Completed</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>✗ Cancelled</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-sm btn-love">
                                <i class="bi bi-check-circle"></i> Update Status
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column - Images -->
            <div class="col-md-5">
                <!-- QR Code Image -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-qr-code icon-love-blue"></i> QR Code
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        @if($order->qr_image)
                            <img src="{{ asset('storage/' . $order->qr_image) }}" alt="QR Code" class="img-fluid rounded" style="max-width: 300px; max-height: 300px;">
                            <p class="mt-3 text-muted">
                                <small>Uploaded {{ $order->updated_at->format('M d, Y H:i') }}</small>
                            </p>
                            <a href="{{ asset('storage/' . $order->qr_image) }}" class="btn btn-sm btn-outline-primary" download>
                                <i class="bi bi-download"></i> Download
                            </a>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> No QR code uploaded
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payment Method Screenshot -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-camera-fill icon-love-purple"></i> Payment Method Screenshot
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        @if($order->payment_screenshot)
                            <img src="{{ asset('storage/' . $order->payment_screenshot) }}" alt="Payment Method" class="img-fluid rounded" style="max-width: 300px; max-height: 400px;">
                            <p class="mt-3 text-muted">
                                <small>Uploaded {{ $order->updated_at->format('M d, Y H:i') }}</small>
                            </p>
                            <a href="{{ asset('storage/' . $order->payment_screenshot) }}" class="btn btn-sm btn-outline-primary" download>
                                <i class="bi bi-download"></i> Download
                            </a>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> No screenshot uploaded
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history icon-love-pink"></i> Timeline
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <strong>Order Created</strong><br>
                                    <small class="text-muted">{{ $order->created_at->format('M d, Y H:i A') }}</small>
                                </div>
                            </div>
                            @if($order->updated_at != $order->created_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <strong>Last Updated</strong><br>
                                    <small class="text-muted">{{ $order->updated_at->format('M d, Y H:i A') }}</small>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-item {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.timeline-marker {
    width: 15px;
    height: 15px;
    border-radius: 50%;
    margin-top: 3px;
}

.timeline-content {
    flex: 1;
}
</style>

@endsection
