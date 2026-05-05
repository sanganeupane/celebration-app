@extends('admin.layout')

@section('title', $celebration->title)
@section('page_title', '💕 ' . $celebration->title)



@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Header with Icon and Title -->
        <div class="card mb-4 hero-card" style="background: linear-gradient(135deg, {{ $celebration->primary_color }}, {{ $celebration->secondary_color }}); color: white;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <i class="{{ $celebration->icon }}" style="font-size: 2.5rem; margin-right: 15px;"></i>
                        <h2 class="mb-2" style="display: inline-block;">{{ $celebration->title }}</h2>
                        <p class="text-white mb-0">
                            <span class="badge bg-white text-dark">{{ $celebration->getCelebrationTypeLabel() }}</span>
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" {{ $celebration->is_active ? 'checked' : '' }} disabled style="font-size: 1.25rem; width: 3em; height: 1.5em;">
                            <label class="form-check-label text-white" style="margin-left: 15px;">
                                {{ $celebration->is_active ? 'Active' : 'Inactive' }}
                            </label>
                        </div>
                        @if($celebration->is_featured)
                            <p class="badge bg-warning mt-2">⭐ Featured</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mb-4 d-flex flex-wrap gap-3">
            <a href="{{ route('celebration.edit', $celebration->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @if($celebration->is_active)
                <a href="{{ route('public.show', $celebration->slug) }}" class="btn btn-success" target="_blank">
                    <i class="bi bi-eye"></i> View Public Page
                </a>
            @endif
            <a href="{{ route('celebration.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            <form action="{{ route('celebration.destroy', $celebration->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>
        </div>

        <div class="row">
            <!-- Left Column - Messages -->
            <div class="col-md-7">
                <!-- Main Messages -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-chat-heart-fill icon-love-pink"></i> Message Templates
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">💕 Love Message</label>
                            <p class="alert alert-light">{{ $celebration->love_message }}</p>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">✓ Yes Message</label>
                                <p class="alert alert-light">{{ $celebration->yes_message }}</p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">✗ No Message</label>
                                <p class="alert alert-light">{{ $celebration->no_message }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Design Info -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-palette-fill icon-love-purple"></i> Design Settings
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <label class="form-label fw-bold">Icon</label>
                                <div style="font-size: 2rem; color: {{ $celebration->primary_color }};">
                                    <i class="{{ $celebration->icon }}"></i>
                                </div>
                                <small class="text-muted">{{ $celebration->icon }}</small>
                            </div>

                            <div class="col-md-4 text-center">
                                <label class="form-label fw-bold">Primary Color</label>
                                <div style="width: 80px; height: 80px; background-color: {{ $celebration->primary_color }}; border-radius: 8px; margin: 10px auto; border: 2px solid #ddd;"></div>
                                <small class="text-muted">{{ $celebration->primary_color }}</small>
                            </div>

                            <div class="col-md-4 text-center">
                                <label class="form-label fw-bold">Secondary Color</label>
                                <div style="width: 80px; height: 80px; background-color: {{ $celebration->secondary_color }}; border-radius: 8px; margin: 10px auto; border: 2px solid #ddd;"></div>
                                <small class="text-muted">{{ $celebration->secondary_color }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom Message Variations -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-chat-dots-fill icon-love-blue"></i> Message Variations ({{ $celebration->messages->count() }})
                        </h5>
                        <button class="btn btn-sm btn-love" data-bs-toggle="collapse" data-bs-target="#addMessageForm">
                            <i class="bi bi-plus-circle"></i> Add Message
                        </button>
                    </div>
                    <div class="card-body">
                        @if($celebration->messages->count() > 0)
                            <div class="list-group">
                                @foreach($celebration->messages as $message)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-2">
                                                    {{ $message->emoji ?? '📝' }}
                                                    <span class="badge bg-secondary">{{ ucfirst($message->message_type) }}</span>
                                                </h6>
                                                <p class="mb-0">{{ $message->message_text }}</p>
                                            </div>
                                            <form action="{{ route('celebration.message.delete', $message->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this message?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted mb-0">No custom message variations yet.</p>
                        @endif

                        <!-- Add Message Form -->
                        <div class="collapse mt-3" id="addMessageForm">
                            <form action="{{ route('celebration.message.add', $celebration->id) }}" method="POST" class="border-top pt-3">
                                @csrf
                                <div class="mb-3">
                                    <label for="message_type" class="form-label">Message Type</label>
                                    <select name="message_type" class="form-control form-control-love" required>
                                        <option value="title">Title</option>
                                        <option value="body">Body</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="emoji" class="form-label">Emoji (Optional)</label>
                                    <input type="text" name="emoji" class="form-control form-control-love" placeholder="e.g., 💝, ✨, 🎉" maxlength="10">
                                </div>

                                <div class="mb-3">
                                    <label for="message_text" class="form-label">Message Text</label>
                                    <textarea name="message_text" class="form-control form-control-love" rows="3" required></textarea>
                                </div>

                                <button type="submit" class="btn btn-sm btn-love">
                                    <i class="bi bi-check-circle"></i> Add Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Photos Carousel -->
            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-images icon-love-blue"></i> Photo Gallery ({{ $celebration->photos->count() }})
                        </h5>
                        <button class="btn btn-sm btn-love" data-bs-toggle="collapse" data-bs-target="#addPhotoForm">
                            <i class="bi bi-plus-circle"></i> Add Photo
                        </button>
                    </div>
                    <div class="card-body">
                        @if($celebration->photos->count() > 0)
                            <div class="row g-3">
                                @foreach($celebration->photos as $photo)
                                    <div class="col-md-6">
                                        <div class="card h-100">
                                            <img src="{{ $photo->getPhotoUrl() }}" class="card-img-top" alt="Photo" style="height: 200px; object-fit: cover;">
                                            <div class="card-body">
                                                @if($photo->caption)
                                                    <p class="card-text small">{{ $photo->caption }}</p>
                                                @else
                                                    <p class="card-text text-muted small">No caption</p>
                                                @endif
                                                <form action="{{ route('celebration.photo.delete', $photo->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this photo?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">No photos added yet. Add some beautiful photos! 📸</p>
                            </div>
                        @endif

                        <!-- Add Photo Form -->
                        <div class="collapse mt-3" id="addPhotoForm">
                            <form action="{{ route('celebration.photo.add', $celebration->id) }}" method="POST" enctype="multipart/form-data" class="border-top pt-3">
                                @csrf
                                <div class="mb-3">
                                    <label for="photo_type" class="form-label">Photo Source</label>
                                    <select name="photo_type" id="photo_type" class="form-control form-control-love" onchange="togglePhotoInput()">
                                        <option value="upload">Upload File</option>
                                        <option value="url">Image URL</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="upload_input">
                                    <label for="photo_file" class="form-label">Upload Photo</label>
                                    <input type="file" name="photo_file" id="photo_file" class="form-control form-control-love" accept="image/*">
                                </div>

                                <div class="mb-3" id="url_input" style="display: none;">
                                    <label for="photo_url" class="form-label">Image URL</label>
                                    <input type="url" name="photo_url" id="photo_url" class="form-control form-control-love" placeholder="https://example.com/image.jpg">
                                </div>

                                <div class="mb-3">
                                    <label for="caption" class="form-label">Caption (Optional)</label>
                                    <input type="text" name="caption" class="form-control form-control-love" placeholder="Add a caption...">
                                </div>

                                <button type="submit" class="btn btn-sm btn-love">
                                    <i class="bi bi-check-circle"></i> Add Photo
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle icon-love-pink"></i> Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Created:</strong> {{ $celebration->created_at->format('M d, Y H:i') }}</p>
                        <p class="mb-2"><strong>Updated:</strong> {{ $celebration->updated_at->format('M d, Y H:i') }}</p>
                        <p class="mb-2"><strong>Slug:</strong> <code>{{ $celebration->slug }}</code></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePhotoInput() {
        const photoType = document.getElementById('photo_type').value;
        document.getElementById('upload_input').style.display = photoType === 'upload' ? 'block' : 'none';
        document.getElementById('url_input').style.display = photoType === 'url' ? 'block' : 'none';
    }
</script>
@endsection
