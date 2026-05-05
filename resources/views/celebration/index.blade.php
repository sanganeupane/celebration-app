@extends('admin.layout')

@section('title', 'Manage Celebrations')
@section('page_title', '💕 Celebration Management')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-2">Total Celebrations</h5>
                        <h2 class="mb-0">{{ $totalCelebrations }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-2">Active</h5>
                        <h2 class="mb-0">{{ $activeCelebrations }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-warning text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-2">Featured</h5>
                        <h2 class="mb-0">{{ $featuredCelebrations }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center" style="background: linear-gradient(135deg, #ff6b9d, #c44569); color: white;">
                    <div class="card-body">
                        <h5 class="card-title mb-2">📊 Manage</h5>
                        <p class="mb-0">All celebration templates</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Celebrations List Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="bi bi-heart-pulse-fill icon-love-pink"></i> All Celebrations
                    </h5>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('celebration.create') }}" class="btn btn-sm btn-love">
                        <i class="bi bi-plus-circle"></i> Create Celebration
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($celebrations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Icon</th>
                                    <th>Photos</th>
                                    <th>Messages</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($celebrations as $celebration)
                                    <tr>
                                        <td>
                                            <strong>{{ $celebration->title }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {!! $celebration->getCelebrationTypeLabel() !!}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="{{ $celebration->icon }}" style="color: {{ $celebration->primary_color }}; font-size: 1.5rem;"></i>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $celebration->photos_count }} photos</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $celebration->messages_count }} messages</span>
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" {{ $celebration->is_active ? 'checked' : '' }} disabled>
                                                <label class="form-check-label">
                                                    {{ $celebration->is_active ? 'Active' : 'Inactive' }}
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $celebration->created_at->format('M d, Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <a href="{{ route('celebration.show', $celebration->id) }}" class="btn btn-sm btn-primary" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('celebration.edit', $celebration->id) }}" class="btn btn-sm btn-secondary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('celebration.destroy', $celebration->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
                        {{ $celebrations->links() }}
                    </nav>
                @else
                    <div class="alert alert-info text-center py-5">
                        <i class="bi bi-heart" style="font-size: 2rem;"></i>
                        <h5 class="mt-3">No Celebrations Yet</h5>
                        <p class="mb-0">Create your first celebration template to get started!</p>
                        <a href="{{ route('celebration.create') }}" class="btn btn-love btn-sm mt-3">
                            <i class="bi bi-plus-circle"></i> Create Celebration
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.form-check-input:disabled {
    pointer-events: none;
}
</style>
@endsection
