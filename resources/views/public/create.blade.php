<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create {{ $typeLabel }} - Celebration App</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Pacifico&family=Quicksand:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, {{ $defaults['primary_color'] }} 0%, {{ $defaults['secondary_color'] }} 100%);
            font-family: 'Quicksand', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container-custom {
            max-width: 600px;
            width: 100%;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .card-header {
            background: linear-gradient(135deg, {{ $defaults['primary_color'] }} 0%, {{ $defaults['secondary_color'] }} 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            border: none;
        }
        .card-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .card-header p {
            margin: 10px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .card-body {
            padding: 40px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            display: block;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }
        .form-control:focus {
            border-color: {{ $defaults['primary_color'] }};
            box-shadow: 0 0 0 3px rgba({{ substr($defaults['primary_color'], 1, 2) }}, {{ substr($defaults['primary_color'], 3, 2) }}, {{ substr($defaults['primary_color'], 5, 2) }}, 0.1);
            outline: none;
        }
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
            font-family: 'Quicksand', sans-serif;
        }
        .btn-primary {
            background: linear-gradient(135deg, {{ $defaults['primary_color'] }} 0%, {{ $defaults['secondary_color'] }} 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            color: white;
            text-decoration: none;
        }
        .btn-secondary {
            background: #f0f0f0;
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #333;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        .btn-secondary:hover {
            background: #e0e0e0;
            color: #333;
            text-decoration: none;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn-group .btn-primary,
        .btn-group .btn-secondary {
            margin-top: 0;
            flex: 1;
        }
        .form-text {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }
        .icon-display {
            font-size: 48px;
            margin-bottom: 10px;
            opacity: 0.8;
        }
        h3 {
            color: #333;
            margin-top: 20px;
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: 700;
        }
        .info-box {
            background: rgba({{ substr($defaults['primary_color'], 1, 2) }}, {{ substr($defaults['primary_color'], 3, 2) }}, {{ substr($defaults['primary_color'], 5, 2) }}, 0.05);
            border-left: 4px solid {{ $defaults['primary_color'] }};
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <div class="card">
            <div class="card-header">
                <div class="icon-display">
                    @if($celebrationType === 'birthday')
                        🎂
                    @elseif($celebrationType === 'anniversary')
                        💑
                    @elseif($celebrationType === 'valentine')
                        💕
                    @elseif($celebrationType === 'wedding')
                        💍
                    @elseif($celebrationType === 'engagement')
                        💎
                    @elseif($celebrationType === 'graduation')
                        🎓
                    @elseif($celebrationType === 'promotion')
                        🚀
                    @elseif($celebrationType === 'baby_shower')
                        👶
                    @elseif($celebrationType === 'retirement')
                        🏖️
                    @elseif($celebrationType === 'mother_day')
                        👩
                    @elseif($celebrationType === 'father_day')
                        👨
                    @elseif($celebrationType === 'christmas')
                        🎄
                    @elseif($celebrationType === 'new_year')
                        🎆
                    @else
                        ✨
                    @endif
                </div>
                <h2>{{ $typeLabel }}</h2>
                <p>Create a beautiful celebration page</p>
            </div>
            <div class="card-body">
                <div class="info-box">
                    <i class="bi bi-info-circle"></i>
                    <strong>Pro Tip:</strong> Create your celebration page in minutes with our dynamic form. Add photos and messages to personalize it!
                </div>

                <form action="{{ route('celebrate.store', $celebrationType) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="celebration_type" value="{{ $celebrationType }}">

                    <div class="form-group">
                        <label for="title">
                            <i class="bi bi-pencil-square"></i> Celebration Title
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="form-control"
                            value="{{ $defaults['title'] }}"
                            placeholder="Enter celebration title"
                            required
                        >
                        <small class="form-text">Give your celebration a memorable name</small>
                    </div>

                    <h3>Personal Information (Optional)</h3>

                    <div class="form-group">
                        <label for="recipient_name">
                            <i class="bi bi-person-fill"></i> Recipient Name
                        </label>
                        <input
                            type="text"
                            id="recipient_name"
                            name="recipient_name"
                            class="form-control"
                            placeholder="Who is this celebration for?"
                        >
                        <small class="form-text">The person you're celebrating</small>
                    </div>

                    <div class="form-group">
                        <label for="sender_name">
                            <i class="bi bi-person-heart"></i> Your Name (Sender)
                        </label>
                        <input
                            type="text"
                            id="sender_name"
                            name="sender_name"
                            class="form-control"
                            placeholder="Your name"
                        >
                        <small class="form-text">Who is sending this celebration?</small>
                    </div>

                    <div class="form-group">
                        <label for="special_date">
                            <i class="bi bi-calendar-event-fill"></i> Special Date
                        </label>
                        <input
                            type="date"
                            id="special_date"
                            name="special_date"
                            class="form-control"
                        >
                        <small class="form-text">Any special date related to this celebration</small>
                    </div>

                    <div class="form-group">
                        <label for="personal_message">
                            <i class="bi bi-chat-heart-fill"></i> Personal Message
                        </label>
                        <textarea
                            id="personal_message"
                            name="personal_message"
                            class="form-control"
                            rows="3"
                            placeholder="Add a personal touch to your celebration..."
                        ></textarea>
                        <small class="form-text">A special message that will be displayed prominently</small>
                    </div>

                    <h3>Photo Gallery (Optional)</h3>

                    <div class="form-group">
                        <label for="photos">
                            <i class="bi bi-images"></i> Upload Photos
                        </label>
                        <input
                            type="file"
                            id="photos"
                            name="photos[]"
                            class="form-control"
                            multiple
                            accept="image/*"
                        >
                        <small class="form-text">Select multiple photos to create a beautiful gallery (max 10 photos)</small>
                    </div>

                    <div class="form-group">
                        <label for="love_message">
                            <i class="bi bi-heart-fill"></i> Main Message
                        </label>
                        <textarea
                            id="love_message"
                            name="love_message"
                            class="form-control"
                            required
                        >{{ $defaults['love_message'] }}</textarea>
                        <small class="form-text">The message displayed on your celebration page</small>
                    </div>

                    <div class="form-group">
                        <label for="yes_message">
                            <i class="bi bi-check-circle-fill" style="color: #4CAF50;"></i> Yes Response
                        </label>
                        <textarea
                            id="yes_message"
                            name="yes_message"
                            class="form-control"
                            required
                        >{{ $defaults['yes_message'] }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="no_message">
                            <i class="bi bi-x-circle-fill" style="color: #f44336;"></i> No Response
                        </label>
                        <textarea
                            id="no_message"
                            name="no_message"
                            class="form-control"
                            required
                        >{{ $defaults['no_message'] }}</textarea>
                    </div>

                    <h3>Design Elements</h3>

                    <div class="form-group">
                        <label for="icon">
                            <i class="bi bi-star-fill"></i> Icon
                        </label>
                        <select id="icon" name="icon" class="form-control" required>
                            @foreach(\App\Models\Celebration::getAvailableIcons() as $icon)
                                <option value="{{ $icon }}" {{ $defaults['icon'] === $icon ? 'selected' : '' }}>
                                    {{ $icon }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="primary_color">
                            <i class="bi bi-palette-fill"></i> Primary Color
                        </label>
                        <input
                            type="color"
                            id="primary_color"
                            name="primary_color"
                            class="form-control"
                            style="height: 50px;"
                            value="{{ $defaults['primary_color'] }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="secondary_color">
                            <i class="bi bi-palette-fill"></i> Secondary Color
                        </label>
                        <input
                            type="color"
                            id="secondary_color"
                            name="secondary_color"
                            class="form-control"
                            style="height: 50px;"
                            value="{{ $defaults['secondary_color'] }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span>Make this celebration active (visible to viewers)</span>
                        </label>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-heart-fill"></i> Create Celebration
                        </button>
                    </div>
                    <a href="/" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Go Back
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
