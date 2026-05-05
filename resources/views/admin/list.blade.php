@extends('admin.layout')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Manage Love Admins')
@section('page_title', '💕 Manage Love Admins')

@section('content')

<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="page-title mb-1">Admin Users</h3>
        <p class="text-muted mb-0">Manage all your love-themed admin accounts 💕</p>
    </div>
    <a href="{{ route('admin.create') }}" class="btn btn-love btn-lg">
        <i class="bi bi-plus-circle-fill"></i> Add New Love Admin
    </a>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">
                <i class="bi bi-people-fill icon-love-pink"></i> Total Admins
            </div>
            <div class="stat-value">{{ $admins->total() }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">
                <i class="bi bi-heart-fill icon-love-rose"></i> Active
            </div>
            <div class="stat-value">{{ $admins->where('status', 1)->count() }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">
                <i class="bi bi-heartbreak-fill icon-love-purple"></i> Inactive
            </div>
            <div class="stat-value">{{ $admins->where('status', 0)->count() }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">
                <i class="bi bi-calendar-heart-fill icon-love-teal"></i> This Page
            </div>
            <div class="stat-value">{{ $admins->count() }}</div>
        </div>
    </div>
</div>

<!-- Admins Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-people-fill icon-love-pink"></i>
            All Love Admins ({{ $admins->count() }} of {{ $admins->total() }})
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr class="table-header-gradient">
                    <th class="table-col-header table-col-avatar">
                        <i class="bi bi-person-circle icon-love-pink"></i> Avatar
                    </th>
                    <th class="table-col-header table-col-name">
                        <i class="bi bi-person-heart icon-love-rose"></i> Name
                    </th>
                    <th class="table-col-header table-col-email">
                        <i class="bi bi-envelope-heart-fill icon-love-purple"></i> Email
                    </th>
                    <th class="table-col-header table-col-phone">
                        <i class="bi bi-telephone-fill icon-love-blue"></i> Phone
                    </th>
                    <th class="table-col-header table-col-status">
                        <i class="bi bi-heart-fill icon-love-teal"></i> Status
                    </th>
                    <th class="table-col-header table-col-actions">
                        <i class="bi bi-gear-fill icon-love-pink"></i> Love Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admins as $admin)
                    <tr class="table-row-hover">
                        <td>
                            @if ($admin->image && Storage::disk('public')->exists($admin->image))
                                <img src="{{ asset('storage/' . $admin->image) }}" alt="{{ $admin->name }}" class="user-avatar-table">
                            @else
                                <div class="user-avatar-table-placeholder">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong class="text-love-pink">{{ $admin->name }}</strong>
                            <br>
                            <small class="text-muted">
                                <i class="bi bi-calendar3"></i> {{ $admin->created_at->format('M d, Y') }}
                            </small>
                        </td>
                        <td>
                            <span class="text-love-purple">{{ $admin->email }}</span>
                        </td>
                        <td>
                            <span class="text-love-blue">{{ $admin->phone ?? '-' }}</span>
                        </td>
                        <td>
                            @if ($admin->status)
                                <span class="badge bg-success">
                                    <i class="bi bi-heart-fill"></i> Active
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-heartbreak-fill"></i> Inactive
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('admin.edit', $admin->id) }}" class="btn btn-love btn-sm" title="Edit this love admin" data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>

                                @if ($admin->id !== Auth::guard('admin')->id())
                                    <form method="POST" action="{{ route('admin.destroy', $admin->id) }}" class="form-inline-display" onsubmit="return confirm('Are you sure you want to delete this love admin? 💔');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete this admin" data-bs-toggle="tooltip">
                                            <i class="bi bi-trash-fill"></i> Delete
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled title="Cannot delete yourself 💕" data-bs-toggle="tooltip">
                                        <i class="bi bi-shield-fill"></i> Protected
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="empty-state-icon">💔</div>
                            <h5>No Love Admins Found</h5>
                            <p class="mb-3">Start spreading love by adding your first admin! 💕</p>
                            <a href="{{ route('admin.create') }}" class="btn btn-love">
                                <i class="bi bi-plus-circle-fill"></i> Add First Love Admin
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($admins->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $admins->links() }}
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Add click effects to action buttons
    document.querySelectorAll('.btn-love').forEach(btn => {
        btn.addEventListener('click', function() {
            LoveTheme.addPulse(this);
        });
    });
});
</script>
@endsection
