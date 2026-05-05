<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit {{ $celebration->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Quicksand:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, {{ $celebration->primary_color }}, {{ $celebration->secondary_color }});
            font-family: 'Quicksand', sans-serif;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            margin: 20px auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .form-label {
            font-weight: 600;
            color: #333;
        }
        .btn-custom {
            background: linear-gradient(135deg, {{ $celebration->primary_color }}, {{ $celebration->secondary_color }});
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .photo-preview {
            display: inline-block;
            margin: 10px;
            position: relative;
        }
        .photo-preview img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }
        .delete-photo {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4757;
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 style="font-family: 'Dancing Script', cursive; color: {{ $celebration->primary_color }};">
                <i class="{{ $celebration->icon }}"></i> Edit Your Celebration
            </h1>
            <a href="{{ route('public.show', $celebration->slug) }}" class="btn btn-secondary">
                <i class="bi bi-eye"></i> View Celebration
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('public.update', $celebration->slug) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle-fill" style="color: {{ $celebration->primary_color }}"></i> Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $celebration->title) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Celebration Type</label>
                            <select name="celebration_type" class="form-control" required>
                                @foreach($celebrationTypes as $type => $label)
                                    <option value="{{ $type }}" {{ old('celebration_type', $celebration->celebration_type) == $type ? 'selected' : '' }}>
                                        {!! $label !!}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-chat-heart-fill" style="color: {{ $celebration->primary_color }}"></i> Messages</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Love Message</label>
                        <textarea name="love_message" class="form-control" rows="3" required>{{ old('love_message', $celebration->love_message) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Yes Message</label>
                            <textarea name="yes_message" class="form-control" rows="2" required>{{ old('yes_message', $celebration->yes_message) }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Message</label>
                            <textarea name="no_message" class="form-control" rows="2" required>{{ old('no_message', $celebration->no_message) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person-heart" style="color: {{ $celebration->primary_color }}"></i> Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Recipient Name</label>
                            <input type="text" name="recipient_name" class="form-control" value="{{ old('recipient_name', $celebration->recipient_name) }}" placeholder="Who is this celebration for?">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Your Name (Sender)</label>
                            <input type="text" name="sender_name" class="form-control" value="{{ old('sender_name', $celebration->sender_name) }}" placeholder="Your name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Special Date</label>
                            <input type="date" name="special_date" class="form-control" value="{{ old('special_date', $celebration->special_date ? $celebration->special_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Personal Message</label>
                            <textarea name="personal_message" class="form-control" rows="2" placeholder="Add a personal touch...">{{ old('personal_message', $celebration->personal_message) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Design -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-palette-fill" style="color: {{ $celebration->primary_color }}"></i> Design & Colors</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Icon</label>
                            <select name="icon" class="form-control" required>
                                @foreach($icons as $icon)
                                    <option value="{{ $icon }}" {{ old('icon', $celebration->icon) == $icon ? 'selected' : '' }}>
                                        <i class="{{ $icon }}"></i> {{ $icon }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Primary Color</label>
                            <input type="color" name="primary_color" class="form-control" value="{{ old('primary_color', $celebration->primary_color) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Secondary Color</label>
                            <input type="color" name="secondary_color" class="form-control" value="{{ old('secondary_color', $celebration->secondary_color) }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person-heart" style="color: {{ $celebration->primary_color }}"></i> Personal Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Recipient Name</label>
                            <input type="text" name="recipient_name" class="form-control" value="{{ old('recipient_name', $celebration->recipient_name) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="sender_name" class="form-control" value="{{ old('sender_name', $celebration->sender_name) }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Special Date</label>
                            <input type="date" name="special_date" class="form-control" value="{{ old('special_date', $celebration->special_date ? $celebration->special_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Personal Message</label>
                            <textarea name="personal_message" class="form-control" rows="2">{{ old('personal_message', $celebration->personal_message) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Photos -->
            @if($celebration->photos->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-images" style="color: {{ $celebration->primary_color }}"></i> Current Photos</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            @foreach($celebration->photos as $photo)
                                <div class="photo-preview">
                                    <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="{{ $photo->caption }}">
                                    <button type="button" class="delete-photo" onclick="deletePhoto({{ $photo->id }}, '{{ $photo->caption }}')">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Add New Photos -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-plus-circle-fill" style="color: {{ $celebration->primary_color }}"></i> Add More Photos</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Upload New Photos (optional)</label>
                        <input type="file" name="photos[]" class="form-control" multiple accept="image/*">
                        <small class="text-muted">You can select multiple photos</small>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex gap-3 justify-content-between">
                <div>
                    <button type="submit" class="btn btn-custom">
                        <i class="bi bi-check-circle"></i> Update Celebration
                    </button>
                    <a href="{{ route('public.show', $celebration->slug) }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
                <div>
                    <button type="button" class="btn btn-warning" onclick="duplicateCelebration()">
                        <i class="bi bi-copy"></i> Duplicate
                    </button>
                    <button type="button" class="btn btn-danger" onclick="deleteCelebration()">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function deletePhoto(photoId, caption) {
            if (confirm('Are you sure you want to delete the photo: "' + caption + '"?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("public.photo.delete", [$celebration->slug, ":photoId"]) }}'.replace(':photoId', photoId);

                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);

                const csrfField = document.createElement('input');
                csrfField.type = 'hidden';
                csrfField.name = '_token';
                csrfField.value = '{{ csrf_token() }}';
                form.appendChild(csrfField);

                document.body.appendChild(form);
                form.submit();
            }
        }

        function duplicateCelebration() {
            if (confirm('Create a copy of this celebration?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("public.duplicate", $celebration->slug) }}';

                const csrfField = document.createElement('input');
                csrfField.type = 'hidden';
                csrfField.name = '_token';
                csrfField.value = '{{ csrf_token() }}';
                form.appendChild(csrfField);

                document.body.appendChild(form);
                form.submit();
            }
        }

        function deleteCelebration() {
            if (confirm('Are you sure you want to permanently delete this celebration? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("public.destroy", $celebration->slug) }}';

                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);

                const csrfField = document.createElement('input');
                csrfField.type = 'hidden';
                csrfField.name = '_token';
                csrfField.value = '{{ csrf_token() }}';
                form.appendChild(csrfField);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>