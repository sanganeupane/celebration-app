@extends('admin.layout')

@section('title', 'Create Celebration')
@section('page_title', '✨ Create New Celebration')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <!-- Header Card -->
        <div class="card mb-4 hero-card">
            <div class="card-body text-center py-4">
                <h2 class="mb-3 hero-title">
                    Create a New Celebration Template 💕
                </h2>
                <p class="text-muted mb-0">Build a beautiful celebration with dynamic defaults ✨</p>
            </div>
        </div>

        <!-- Progress Indicator -->
        <div class="card mb-4">
            <div class="card-body py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="progress flex-grow-1 me-3" style="height: 8px;">
                        <div id="progress-bar" class="progress-bar bg-pink" role="progressbar" style="width: 25%"></div>
                    </div>
                    <span class="badge bg-pink text-white">
                        <span id="current-step">1</span> of <span id="total-steps">4</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Create Form Card -->
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('celebration.store') }}" id="celebrationForm">
                    @csrf
                    <input type="hidden" name="save_as_draft" id="save_as_draft" value="0">

                    <!-- Step 1: Basic Information -->
                    <div class="form-step" id="step-1" style="display: block;">
                        <div class="mb-4">
                            <h5 class="mb-4 text-pink"><i class="bi bi-info-circle-fill"></i> Step 1: Basic Information</h5>
                            <p class="text-muted mb-4">Let's start with the essentials of your celebration</p>
                            
                            <div class="mb-3">
                                <label for="celebration_type" class="form-label fw-semibold">
                                    <i class="bi bi-gift-fill icon-love-purple"></i> What are we celebrating?
                                </label>
                                <select
                                    id="celebration_type"
                                    name="celebration_type"
                                    class="form-control form-control-lg form-control-love @error('celebration_type') is-invalid @enderror"
                                    required
                                    onchange="loadDefaults(this.value)"
                                >
                                    <option value="">Select celebration type...</option>
                                    @foreach($celebrationTypes as $type => $label)
                                        <option value="{{ $type }}" {{ old('celebration_type') == $type ? 'selected' : '' }}>
                                            {!! $label !!}
                                        </option>
                                    @endforeach
                                </select>
                                @error('celebration_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">
                                    <i class="bi bi-pencil-square"></i> Celebration Title
                                </label>
                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    class="form-control form-control-lg form-control-love @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}"
                                    placeholder="Enter celebration title"
                                    required
                                >
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="subtitle" class="form-label fw-semibold">
                                    <i class="bi bi-type"></i> Subtitle (Optional)
                                </label>
                                <input
                                    type="text"
                                    id="subtitle"
                                    name="subtitle"
                                    class="form-control form-control-lg form-control-love @error('subtitle') is-invalid @enderror"
                                    value="{{ old('subtitle') }}"
                                    placeholder="A special message or tagline"
                                >
                                @error('subtitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            
                    <!-- Step 5: Love Zone -->
                    <!-- <div class="form-step" id="step-5" style="display: none;"> -->
                        <div class="mb-4">
                            <h5 class="mb-4 text-pink"><i class="bi bi-heart-pulse-fill"></i> Step 2: Love Zone</h5>
                            <p class="text-muted mb-4">Share your deepest feelings (optional)</p>
                            
                            <div class="mb-3">
                                <label for="love_zone_title" class="form-label fw-semibold">
                                    <i class="bi bi-heart-fill"></i> Love Zone Title
                                </label>
                                <input
                                    type="text"
                                    id="love_zone_title"
                                    name="love_zone_title"
                                    class="form-control form-control-lg form-control-love @error('love_zone_title') is-invalid @enderror"
                                    value="{{ old('love_zone_title') }}"
                                    placeholder="e.g. You + Me = Forever 💕"
                                >
                                @error('love_zone_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="love_zone_message" class="form-label fw-semibold">
                                    <i class="bi bi-chat-heart-fill"></i> Love Zone Message
                                </label>
                                <textarea
                                    id="love_zone_message"
                                    name="love_zone_message"
                                    class="form-control form-control-lg form-control-love @error('love_zone_message') is-invalid @enderror"
                                    rows="4"
                                    placeholder="Share your love story..."
                                >{{ old('love_zone_message') }}</textarea>
                                @error('love_zone_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="love_zone_quote" class="form-label fw-semibold">
                                    <i class="bi bi-quote"></i> Love Zone Quote
                                </label>
                                <textarea
                                    id="love_zone_quote"
                                    name="love_zone_quote"
                                    class="form-control form-control-lg form-control-love @error('love_zone_quote') is-invalid @enderror"
                                    rows="2"
                                    placeholder="A special quote about your love..."
                                >{{ old('love_zone_quote') }}</textarea>
                                @error('love_zone_quote')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    <!-- </div> -->
                            
                        </div>
                    </div>

                    <!-- Step 2: Main Messages -->
                    <!-- <div class="form-step" id="step-2" style="display: none;">
                        <div class="mb-4">
                            <h5 class="mb-4 text-pink"><i class="bi bi-chat-heart-fill"></i> Step 2: Main Messages</h5>
                            <p class="text-muted mb-4">Craft the emotional heart of your celebration</p>
                            
                            <div class="mb-4">
                                <label for="love_message" class="form-label fw-semibold">
                                    <i class="bi bi-heart-fill icon-love-pink"></i> Love Message
                                </label>
                                <textarea
                                    id="love_message"
                                    name="love_message"
                                    class="form-control form-control-lg form-control-love @error('love_message') is-invalid @enderror"
                                    rows="4"
                                    placeholder="Enter the main love message..."
                                    required
                                >{{ old('love_message') }}</textarea>
                                <small class="text-muted d-block mt-2">This is the main message they'll see</small>
                                @error('love_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="yes_message" class="form-label fw-semibold">
                                        <i class="bi bi-check-circle-fill"></i> Yes Message
                                    </label>
                                    <textarea
                                        id="yes_message"
                                        name="yes_message"
                                        class="form-control form-control-love @error('yes_message') is-invalid @enderror"
                                        rows="3"
                                        placeholder="Message when yes is selected..."
                                        required
                                    >{{ old('yes_message') }}</textarea>
                                    @error('yes_message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="no_message" class="form-label fw-semibold">
                                        <i class="bi bi-x-circle-fill"></i> No Message
                                    </label>
                                    <textarea
                                        id="no_message"
                                        name="no_message"
                                        class="form-control form-control-love @error('no_message') is-invalid @enderror"
                                        rows="3"
                                        placeholder="Message when no is selected..."
                                        required
                                    >{{ old('no_message') }}</textarea>
                                    @error('no_message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <!-- Step 3: Design & Customization -->
                    <div class="form-step" id="step-3" style="display: none;">
                        <div class="mb-4">
                            <h5 class="mb-4 text-pink"><i class="bi bi-palette-fill"></i> Step 3: Design & Colors</h5>
                            <p class="text-muted mb-4">Make it visually stunning</p>
                            
                            <div class="mb-4">
                                <label for="icon" class="form-label fw-semibold">
                                    <i class="bi bi-star-fill"></i> Icon
                                </label>
                                <select
                                    id="icon"
                                    name="icon"
                                    class="form-control form-control-lg form-control-love @error('icon') is-invalid @enderror"
                                    required
                                >
                                    @foreach($icons as $icon)
                                        <option value="{{ $icon }}" {{ old('icon') == $icon ? 'selected' : '' }}>
                                            <i class="{{ $icon }}"></i> {{ str_replace('bi bi-', '', $icon) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('icon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="primary_color" class="form-label fw-semibold">
                                        <i class="bi bi-palette-fill"></i> Primary Color
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="color"
                                            id="primary_color"
                                            name="primary_color"
                                            class="form-control form-control-lg form-control-color @error('primary_color') is-invalid @enderror"
                                            value="{{ old('primary_color', '#ff6b9d') }}"
                                            required
                                        >
                                        <input
                                            type="text"
                                            class="form-control form-control-lg form-control-love"
                                            id="primary_color_text"
                                            placeholder="#ff6b9d"
                                            readonly
                                        >
                                    </div>
                                    @error('primary_color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="secondary_color" class="form-label fw-semibold">
                                        <i class="bi bi-palette-fill"></i> Secondary Color
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="color"
                                            id="secondary_color"
                                            name="secondary_color"
                                            class="form-control form-control-lg form-control-color @error('secondary_color') is-invalid @enderror"
                                            value="{{ old('secondary_color', '#c44569') }}"
                                            required
                                        >
                                        <input
                                            type="text"
                                            class="form-control form-control-lg form-control-love"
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

                            <div class="alert alert-info mt-4">
                                <i class="bi bi-info-circle"></i> <strong>Tip:</strong> These colors will be used throughout your celebration page
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Personal Information -->
                    <div class="form-step" id="step-4" style="display: none;">
                        <div class="mb-4">
                            <h5 class="mb-4 text-pink"><i class="bi bi-person-heart"></i> Step 4: Personal Details</h5>
                            <p class="text-muted mb-4">Add a personal touch (all optional)</p>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="recipient_name" class="form-label fw-semibold">
                                        <i class="bi bi-person-fill"></i> Recipient Name
                                    </label>
                                    <input
                                        type="text"
                                        id="recipient_name"
                                        name="recipient_name"
                                        class="form-control form-control-lg form-control-love @error('recipient_name') is-invalid @enderror"
                                        value="{{ old('recipient_name') }}"
                                        placeholder="Who is this celebration for?"
                                    >
                                    @error('recipient_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="sender_name" class="form-label fw-semibold">
                                        <i class="bi bi-person-heart"></i> Sender Name
                                    </label>
                                    <input
                                        type="text"
                                        id="sender_name"
                                        name="sender_name"
                                        class="form-control form-control-lg form-control-love @error('sender_name') is-invalid @enderror"
                                        value="{{ old('sender_name') }}"
                                        placeholder="Who is sending this celebration?"
                                    >
                                    @error('sender_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="special_date" class="form-label fw-semibold">
                                        <i class="bi bi-calendar-event-fill"></i> Special Date
                                    </label>
                                    <input
                                        type="date"
                                        id="special_date"
                                        name="special_date"
                                        class="form-control form-control-lg form-control-love @error('special_date') is-invalid @enderror"
                                        value="{{ old('special_date') }}"
                                    >
                                    @error('special_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- <div class="col-md-6 mb-3">
                                    <label for="personal_message" class="form-label fw-semibold">
                                        <i class="bi bi-chat-heart-fill"></i> Personal Message
                                    </label>
                                    <textarea
                                        id="personal_message"
                                        name="personal_message"
                                        class="form-control form-control-love @error('personal_message') is-invalid @enderror"
                                        rows="2"
                                        placeholder="Add a personal touch..."
                                    >{{ old('personal_message') }}</textarea>
                                    @error('personal_message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div> -->
                            </div>
                        </div>
                    </div>


                    <!-- Step 6: Music -->
                    <div class="form-step" id="step-6" style="display: none;">
                        <div class="mb-4">
                            <h5 class="mb-4 text-pink"><i class="bi bi-music-note-beamed"></i> Step 5: Music Playlist</h5>
                            <p class="text-muted mb-4">Add songs that remind you of them (optional)</p>
                            
                            <div class="mb-3">
                                <label for="music_title" class="form-label fw-semibold">
                                    <i class="bi bi-play-circle-fill"></i> Music Section Title
                                </label>
                                <input
                                    type="text"
                                    id="music_title"
                                    name="music_title"
                                    class="form-control form-control-lg form-control-love @error('music_title') is-invalid @enderror"
                                    value="{{ old('music_title') }}"
                                    placeholder="e.g. Songs that remind me of you 🎶"
                                >
                                @error('music_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="music_list" class="form-label fw-semibold">
                                    <i class="bi bi-music-note"></i> Music List
                                </label>
                                <textarea
                                    id="music_list"
                                    name="music_list"
                                    class="form-control form-control-lg form-control-love @error('music_list') is-invalid @enderror"
                                    rows="6"
                                    placeholder="Song Title – Artist&#10;Song Title 2 – Artist 2&#10;Song Title 3 – Artist 3&#10;(one song per line)"
                                >{{ old('music_list') }}</textarea>
                                <small class="text-muted d-block mt-2">Format: Song Name – Artist (one song per line)</small>
                                @error('music_list')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="gallery_title" class="form-label fw-semibold">
                                    <i class="bi bi-frame"></i> Gallery Title
                                </label>
                                <input
                                    type="text"
                                    id="gallery_title"
                                    name="gallery_title"
                                    class="form-control form-control-lg form-control-love @error('gallery_title') is-invalid @enderror"
                                    value="{{ old('gallery_title') }}"
                                    placeholder="e.g. Our Precious Moments 📸"
                                >
                                @error('gallery_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Step 7: Gallery & Notes -->
                    <div class="form-step" id="step-7" style="display: none;">
                        <div class="mb-4">
                            <h5 class="mb-4 text-pink"><i class="bi bi-chat-dots-fill"></i> Step 6: Main Message & Notes</h5>
                            <p class="text-muted mb-4">Complete the storytelling (optional)</p>
                            
                            

                            <!-- <div class="mb-4">
                                <label for="main_message" class="form-label fw-semibold">
                                    <i class="bi bi-chat-left-heart-fill"></i> Main Message
                                </label>
                                <textarea
                                    id="main_message"
                                    name="main_message"
                                    class="form-control form-control-lg form-control-love @error('main_message') is-invalid @enderror"
                                    rows="4"
                                    placeholder="Your heartfelt message..."
                                >{{ old('main_message') }}</textarea>
                                @error('main_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> -->

                            <div class="row">
                                <!-- <div class="col-md-6 mb-3">
                                    <label for="love_statement" class="form-label fw-semibold">
                                        <i class="bi bi-heart-fill"></i> Love Statement
                                    </label>
                                    <input
                                        type="text"
                                        id="love_statement"
                                        name="love_statement"
                                        class="form-control form-control-lg form-control-love @error('love_statement') is-invalid @enderror"
                                        value="{{ old('love_statement') }}"
                                        placeholder="e.g. I love you ❤️"
                                    >
                                    @error('love_statement')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div> -->

                                <!-- <div class="col-md-6 mb-3">
                                    <label for="button_text" class="form-label fw-semibold">
                                        <i class="bi bi-hand-thumbs-up-fill"></i> Button Text
                                    </label>
                                    <input
                                        type="text"
                                        id="button_text"
                                        name="button_text"
                                        class="form-control form-control-lg form-control-love @error('button_text') is-invalid @enderror"
                                        value="{{ old('button_text') }}"
                                        placeholder="e.g. I love you too"
                                    >
                                    @error('button_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div> -->
                            </div>

                            <div class="mb-3">
                                <label for="closing_message" class="form-label fw-semibold">
                                    <i class="bi bi-chat-left-text-fill"></i> Note/Message
                                </label>
                                <textarea
                                    id="closing_message"
                                    name="closing_message"
                                    class="form-control form-control-lg form-control-love @error('closing_message') is-invalid @enderror"
                                    rows="2"
                                    placeholder="A closing thought..."
                                >{{ old('closing_message') }}</textarea>
                                @error('closing_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="footer_message" class="form-label fw-semibold">
                                    <i class="bi bi-star-fill"></i> Footer Message
                                </label>
                                <input
                                    type="text"
                                    id="footer_message"
                                    name="footer_message"
                                    class="form-control form-control-lg form-control-love @error('footer_message') is-invalid @enderror"
                                    value="{{ old('footer_message') }}"
                                    placeholder="e.g. Made with all my love ❤️"
                                >
                                @error('footer_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Step 8: Security & Status -->
                    <div class="form-step" id="step-8" style="display: none;">
                        <div class="mb-4">
                            <h5 class="mb-4 text-pink"><i class="bi bi-shield-lock-fill"></i> Step 7: Security & Status</h5>
                            <p class="text-muted mb-4">Final settings for your celebration</p>
                            
                            <!-- Password Protection -->
                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h6 class="card-title mb-3"><i class="bi bi-lock"></i> Password Protection</h6>
                                    
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input 
                                                class="form-check-input" 
                                                type="checkbox" 
                                                id="is_password_protected" 
                                                name="is_password_protected"
                                                value="1"
                                                {{ old('is_password_protected') ? 'checked' : '' }}
                                                onchange="togglePasswordFields()"
                                            >
                                            <label class="form-check-label" for="is_password_protected">
                                                Password Protect This Celebration
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-2">Keep it exclusive by requiring a password to view</small>
                                    </div>

                                    <div id="password_fields" style="display: {{ old('is_password_protected') ? 'block' : 'none' }};">
                                        <div class="mb-3">
                                            <label for="password" class="form-label fw-semibold">
                                                <i class="bi bi-key-fill"></i> Password
                                            </label>
                                            <input
                                                type="text"
                                                id="password"
                                                name="password"
                                                class="form-control form-control-lg form-control-love @error('password') is-invalid @enderror"
                                                value="{{ old('password') }}"
                                                placeholder="Enter password (e.g. always)"
                                            >
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                <label for="lock_message" class="form-label fw-semibold">
                                    <i class="bi bi-lock"></i> Lock Message
                                </label>
                                <input
                                    type="text"
                                    id="lock_message"
                                    name="lock_message"
                                    class="form-control form-control-lg form-control-love @error('lock_message') is-invalid @enderror"
                                    value="{{ old('lock_message') }}"
                                    placeholder="Enter lock message (e.g. Hey pretty, what's the magic word? ❤️)"
                                    required
                                >
                                @error('lock_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h6 class="card-title mb-3"><i class="bi bi-toggle2-on"></i> Status</h6>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input 
                                            class="form-check-input" 
                                            type="checkbox" 
                                            id="is_active" 
                                            name="is_active"
                                            value="1"
                                            {{ old('is_active', true) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="is_active">
                                            <strong>Active</strong> - Celebration is available for use
                                        </label>
                                    </div>

                                    <!-- <div class="form-check form-switch">
                                        <input 
                                            class="form-check-input" 
                                            type="checkbox" 
                                            id="is_featured" 
                                            name="is_featured"
                                            value="1"
                                            {{ old('is_featured') ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="is_featured">
                                            <strong>Featured</strong> - Show on homepage
                                        </label>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="d-flex gap-2 mt-5 flex-wrap">
                        <button type="button" id="prev-btn" class="btn btn-outline-secondary btn-lg" onclick="changeStep(-1)" style="display: none;">
                            <i class="bi bi-arrow-left"></i> Previous
                        </button>
                        <button type="button" id="draft-btn" class="btn btn-secondary btn-lg" onclick="saveAsDraft()">
                            <i class="bi bi-save2"></i> Save as Draft
                        </button>
                        <button type="button" id="next-btn" class="btn btn-love btn-lg flex-fill" onclick="changeStep(1)">
                            <i class="bi bi-arrow-right"></i> Next
                        </button>
                        <button type="submit" id="submit-btn" class="btn btn-success btn-lg" style="display: none;">
                            <i class="bi bi-check-circle-fill"></i> Create Celebration
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Step Navigation
const stepGroups = [
    ['step-1', 'step-2'],
    ['step-3', 'step-4'],
    ['step-5', 'step-6'],
    ['step-7', 'step-8'],
];
let currentStepIndex = 0;

function changeStep(direction) {
    const nextIndex = currentStepIndex + direction;

    if (nextIndex < 0 || nextIndex >= stepGroups.length) return;

    // Hide current step group
    stepGroups[currentStepIndex].forEach(stepId => {
        const element = document.getElementById(stepId);
        if (element) element.style.display = 'none';
    });

    currentStepIndex = nextIndex;

    // Show next step group
    stepGroups[currentStepIndex].forEach(stepId => {
        const element = document.getElementById(stepId);
        if (element) element.style.display = 'block';
    });

    // Update progress
    updateProgress();

    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function updateProgress() {
    const progressPercent = ((currentStepIndex + 1) / stepGroups.length) * 100;
    document.getElementById('progress-bar').style.width = progressPercent + '%';
    document.getElementById('current-step').textContent = currentStepIndex + 1;

    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');

    if (currentStepIndex === 0) {
        prevBtn.style.display = 'none';
    } else {
        prevBtn.style.display = 'block';
    }

    if (currentStepIndex === stepGroups.length - 1) {
        nextBtn.style.display = 'none';
        submitBtn.style.display = 'block';
    } else {
        nextBtn.style.display = 'block';
        submitBtn.style.display = 'none';
    }
}

function saveAsDraft() {
    document.getElementById('save_as_draft').value = '1';
    document.getElementById('celebrationForm').submit();
}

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

// Load defaults when celebration type changes
function loadDefaults(type) {
    if (!type) return;

    fetch(`/celebration/defaults/${type}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('title').value = data.title;
            document.getElementById('love_message').value = data.love_message;
            document.getElementById('yes_message').value = data.yes_message;
            document.getElementById('no_message').value = data.no_message;
            document.getElementById('icon').value = data.icon;
            document.getElementById('primary_color').value = data.primary_color;
            document.getElementById('secondary_color').value = data.secondary_color;
            document.getElementById('primary_color_text').value = data.primary_color;
            document.getElementById('secondary_color_text').value = data.secondary_color;
            
            LoveTheme.showNotification('Defaults loaded! ✨ Feel free to customize.', 'success');
        })
        .catch(error => console.error('Error:', error));
}

// Toggle password protection fields
function togglePasswordFields() {
    const isProtected = document.getElementById('is_password_protected').checked;
    const passwordFields = document.getElementById('password_fields');
    passwordFields.style.display = isProtected ? 'block' : 'none';
}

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

// Initialize progress on page load
document.addEventListener('DOMContentLoaded', function() {
    updateProgress();
});
</script>
@endsection
