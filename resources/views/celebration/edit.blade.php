@extends('admin.layout')

@section('title', 'Edit ' . $celebration->title)
@section('page_title', '✏️ Edit Celebration - ' . $celebration->title)

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <!-- Header Card -->
        <div class="card mb-4 hero-card">
            <div class="card-body text-center py-4">
                <h2 class="mb-3 hero-title">
                    Edit Celebration Template 💕
                </h2>
                <p class="text-muted mb-0">Update and refine your celebration settings ✨</p>
            </div>
        </div>

        <!-- Edit Form Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-heart-plus-fill icon-love-pink"></i> Celebration Configuration
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('celebration.update', $celebration->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- Basic Information Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-info-circle-fill icon-love-pink"></i> Basic Information</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="celebration_type" class="form-label">
                                    <i class="bi bi-gift-fill icon-love-purple"></i> Celebration Type
                                </label>
                                <select
                                    id="celebration_type"
                                    name="celebration_type"
                                    class="form-control form-control-love @error('celebration_type') is-invalid @enderror"
                                    required
                                    onchange="loadDefaults(this.value)"
                                    readonly
                                >
                                    @foreach($celebrationTypes as $type => $label)
                                        <option value="{{ $type }}" {{ $celebration->celebration_type == $type ? 'selected' : '' }}>
                                            {!! $label !!}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Celebration type cannot be changed after creation</small>
                                @error('celebration_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">
                                    <i class="bi bi-pencil-square icon-love-blue"></i> Title
                                </label>
                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    class="form-control form-control-love @error('title') is-invalid @enderror"
                                    value="{{ old('title', $celebration->title) }}"
                                    placeholder="Enter celebration title"
                                    required
                                >
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Messages Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-chat-heart-fill icon-love-purple"></i> Messages</h6>
                        
                        <div class="mb-3">
                            <label for="love_message" class="form-label">
                                <i class="bi bi-heart-fill icon-love-pink"></i> Love Message
                            </label>
                            <textarea
                                id="love_message"
                                name="love_message"
                                class="form-control form-control-love @error('love_message') is-invalid @enderror"
                                rows="3"
                                placeholder="Enter the main love message..."
                                required
                            >{{ old('love_message', $celebration->love_message) }}</textarea>
                            @error('love_message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="yes_message" class="form-label">
                                    <i class="bi bi-check-circle-fill icon-love-blue"></i> Yes Message
                                </label>
                                <textarea
                                    id="yes_message"
                                    name="yes_message"
                                    class="form-control form-control-love @error('yes_message') is-invalid @enderror"
                                    rows="2"
                                    placeholder="Message when yes is selected..."
                                    required
                                >{{ old('yes_message', $celebration->yes_message) }}</textarea>
                                @error('yes_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="no_message" class="form-label">
                                    <i class="bi bi-x-circle-fill icon-love-pink"></i> No Message
                                </label>
                                <textarea
                                    id="no_message"
                                    name="no_message"
                                    class="form-control form-control-love @error('no_message') is-invalid @enderror"
                                    rows="2"
                                    placeholder="Message when no is selected..."
                                    required
                                >{{ old('no_message', $celebration->no_message) }}</textarea>
                                @error('no_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Design Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-palette-fill icon-love-blue"></i> Design & Customization</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="icon" class="form-label">
                                    <i class="bi bi-star-fill icon-love-pink"></i> Icon
                                </label>
                                <select
                                    id="icon"
                                    name="icon"
                                    class="form-control form-control-love @error('icon') is-invalid @enderror"
                                    required
                                >
                                    @foreach($icons as $icon)
                                        <option value="{{ $icon }}" {{ $celebration->icon == $icon ? 'selected' : '' }}>
                                            <i class="{{ $icon }}"></i> {{ $icon }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('icon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="primary_color" class="form-label">
                                    <i class="bi bi-palette-fill icon-love-purple"></i> Primary Color
                                </label>
                                <div class="input-group">
                                    <input
                                        type="color"
                                        id="primary_color"
                                        name="primary_color"
                                        class="form-control form-control-color @error('primary_color') is-invalid @enderror"
                                        value="{{ old('primary_color', $celebration->primary_color) }}"
                                        required
                                    >
                                    <input
                                        type="text"
                                        class="form-control form-control-love"
                                        id="primary_color_text"
                                        placeholder="#ff6b9d"
                                        readonly
                                    >
                                </div>
                                @error('primary_color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="secondary_color" class="form-label">
                                <i class="bi bi-palette-fill icon-love-blue"></i> Secondary Color
                            </label>
                            <div class="input-group">
                                <input
                                    type="color"
                                    id="secondary_color"
                                    name="secondary_color"
                                    class="form-control form-control-color @error('secondary_color') is-invalid @enderror"
                                    value="{{ old('secondary_color', $celebration->secondary_color) }}"
                                    required
                                >
                                <input
                                    type="text"
                                    class="form-control form-control-love"
                                    id="secondary_color_text"
                                    placeholder="#c44569"
                                    readonly
                                >
                            </div>
                            @error('secondary_color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Personal Information Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-person-heart icon-love-purple"></i> Personal Information</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="recipient_name" class="form-label">
                                    <i class="bi bi-person-fill icon-love-blue"></i> Recipient Name
                                </label>
                                <input
                                    type="text"
                                    id="recipient_name"
                                    name="recipient_name"
                                    class="form-control form-control-love @error('recipient_name') is-invalid @enderror"
                                    value="{{ old('recipient_name', $celebration->recipient_name) }}"
                                    placeholder="Who is this celebration for?"
                                >
                                @error('recipient_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="sender_name" class="form-label">
                                    <i class="bi bi-person-heart icon-love-pink"></i> Sender Name
                                </label>
                                <input
                                    type="text"
                                    id="sender_name"
                                    name="sender_name"
                                    class="form-control form-control-love @error('sender_name') is-invalid @enderror"
                                    value="{{ old('sender_name', $celebration->sender_name) }}"
                                    placeholder="Who is sending this celebration?"
                                >
                                @error('sender_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="special_date" class="form-label">
                                    <i class="bi bi-calendar-event-fill icon-love-purple"></i> Special Date
                                </label>
                                <input
                                    type="date"
                                    id="special_date"
                                    name="special_date"
                                    class="form-control form-control-love @error('special_date') is-invalid @enderror"
                                    value="{{ old('special_date', $celebration->special_date ? $celebration->special_date->format('Y-m-d') : '') }}"
                                >
                                @error('special_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="personal_message" class="form-label">
                                    <i class="bi bi-chat-heart-fill icon-love-blue"></i> Personal Message
                                </label>
                                <textarea
                                    id="personal_message"
                                    name="personal_message"
                                    class="form-control form-control-love @error('personal_message') is-invalid @enderror"
                                    rows="2"
                                    placeholder="Add a personal touch to your celebration..."
                                >{{ old('personal_message', $celebration->personal_message) }}</textarea>
                                @error('personal_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-toggle2-on icon-love-pink"></i> Status</h6>
                        
                        <div class="form-check form-switch">
                            <input 
                                class="form-check-input" 
                                type="checkbox" 
                                id="is_active" 
                                name="is_active"
                                value="1"
                                {{ $celebration->is_active ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="is_active">
                                Active (Celebration is available for use)
                            </label>
                        </div>

                        <div class="form-check form-switch mt-2">
                            <input 
                                class="form-check-input" 
                                type="checkbox" 
                                id="is_featured" 
                                name="is_featured"
                                value="1"
                                {{ $celebration->is_featured ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="is_featured">
                                Featured (Show on homepage)
                            </label>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex gap-3 mt-5">
                        <button type="submit" class="btn btn-love btn-lg flex-fill">
                            <i class="bi bi-check-circle"></i> Update Celebration
                        </button>
                        <a href="{{ route('celebration.show', $celebration->id) }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Color picker sync
document.getElementById('primary_color').addEventListener('change', function() {
    document.getElementById('primary_color_text').value = this.value;
});

document.getElementById('secondary_color').addEventListener('change', function() {
    document.getElementById('secondary_color_text').value = this.value;
});

// Initialize color text
document.getElementById('primary_color_text').value = document.getElementById('primary_color').value;
document.getElementById('secondary_color_text').value = document.getElementById('secondary_color').value;

// Focus effects
document.querySelectorAll('.form-control-love').forEach(input => {
    input.addEventListener('focus', function() {
        this.style.boxShadow = '0 0 0 3px rgba(255, 107, 157, 0.1)';
        this.style.borderColor = 'var(--love-pink)';
    });

    input.addEventListener('blur', function() {
        this.style.boxShadow = '';
        this.style.borderColor = '';
    });
});
</script>
@endsection
