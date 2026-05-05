<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>✨ {{ $celebration->title ?? 'Celebration' }} · {{ ucfirst($celebration->celebration_type ?? 'Special') }} ✨</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts: Poppins + Playfair Display -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Font Awesome 6 (free) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff0f5;
    }
    h1, h2, h3, h4, .romantic-serif {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
    }
    :root {
      --pink-base: #FFC0CB;
      --pink-dark: #e84393;
      --pink-soft: #ffe4e9;
      --deep-red: #c0392b;
      --blush-white: #fff9fb;
    }
    .bg-pink-light { background-color: #ffe4ec !important; }
    .bg-pink-soft { background-color: var(--pink-soft) !important; }
    .text-pink { color: #e84393 !important; }
    .text-pink-dark { color: #d63384 !important; }
    .btn-pink {
      background-color: #FFC0CB;
      border: none;
      color: #a11e4b;
      font-weight: 600;
      border-radius: 40px !important;
      padding: 12px 28px;
      transition: all 0.2s ease;
      box-shadow: 0 8px 14px rgba(255, 105, 180, 0.15);
    }
    .btn-pink:hover {
      background-color: #ffb3c1;
      color: #7a0c3a;
      transform: scale(1.02);
      box-shadow: 0 10px 18px rgba(255, 20, 147, 0.2);
    }
    .btn-outline-pink {
      border: 2px solid #FFC0CB;
      color: #c71585;
      font-weight: 500;
      border-radius: 30px;
    }
    .btn-outline-pink:hover {
      background-color: #FFC0CB;
      color: #5e0e3c;
    }
    .card, .alert, .nav-pills .nav-link, .form-control, .btn {
      border-radius: 12px !important;
    }
    .card {
      border: none;
      background: rgba(255,255,255,0.85);
      backdrop-filter: blur(4px);
    }
    .shadow-romantic {
      box-shadow: 0 20px 40px -8px rgba(233, 67, 147, 0.15);
    }
    .nav-pills .nav-link {
      color: #a52a5e;
      font-weight: 500;
      padding: 12px 22px;
      margin: 0 6px;
      background: white;
      border: 1px solid #ffe4ec;
      transition: all 0.2s;
    }
    .nav-pills .nav-link:hover {
      background-color: #ffe4ec;
      border-color: #ffb6c1;
      transform: translateY(-2px);
    }
    .nav-pills .nav-link.active {
      background: #FFC0CB !important;
      color: #7a0c3a !important;
      font-weight: 600;
      border-color: #ff99aa;
      box-shadow: 0 8px 14px #ffb6c180;
    }
    .gallery-img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 16px 16px 8px 8px;
      background: #fce4ec;
    }
    .label-pink {
      background: #FFC0CB;
      color: #6e1b46;
      font-weight: 500;
      border-radius: 30px !important;
      padding: 8px 6px;
    }
    .heart-float {
      position: absolute;
      color: #e84393;
      opacity: 0.5;
      font-size: 1.2rem;
      animation: floatHeart 8s infinite ease-in-out;
      pointer-events: none;
      z-index: 0;
    }
    @keyframes floatHeart {
      0% { transform: translateY(0) rotate(0deg); opacity: 0.2; }
      50% { transform: translateY(-30px) rotate(10deg); opacity: 0.6; }
      100% { transform: translateY(0) rotate(0deg); opacity: 0.2; }
    }
    .music-panel {
      position: relative;
      overflow: hidden;
    }
    .alert-pink {
      background: #FFC0CB;
      color: #5b1e3c;
      font-weight: 500;
      border-left: 6px solid #d63384;
    }
    .bg-blush {
      background-color: #fff0f5;
    }
    .lock-screen {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #ffe4ec;
    }
    
    .fs-7 { font-size: 0.95rem; }
    .music-item {
      background: white;
      border-radius: 30px;
      padding: 12px 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.02);
      border: 1px solid #ffe4ec;
    }
    .btn-white {
      background: white;
      transition: 0.2s;
    }
    .btn-white:hover {
      background: #ffe4ec;
      border-color: #ffb6c1 !important;
    }
    .gallery-img {
      transition: transform 0.3s;
    }
    .gallery-img:hover {
      transform: scale(1.02);
    }
    .card {
      transition: all 0.2s;
    }
    #magicWordInput:focus {
      border-color: #FFC0CB;
      box-shadow: 0 0 0 0.2rem rgba(255,192,203,0.4);
    }
    .music-item i.fa-heart {
      animation: pulseHeart 2s infinite;
    }
    @keyframes pulseHeart {
      0%,100% { opacity:0.8; transform:scale(1);}
      50% { opacity:1; transform:scale(1.2);}
    }
    .form-control:focus, .form-select:focus, textarea:focus {
      border-color: #FFC0CB !important;
      box-shadow: 0 0 0 0.2rem rgba(255,192,203,0.25) !important;
    }
    .edit-mode .form-control, .edit-mode textarea, .edit-mode .form-select {
      background-color: rgba(255, 255, 255, 0.95);
    }
    .error-message {
      color: #dc3545;
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }
    .edit-btn-group {
      margin-bottom: 2rem;
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }
  </style>
</head>
<body>

<!-- ========== LOCK SCREEN (GATEKEEPER) ========== -->
<!-- ========== LOCK SCREEN (GATEKEEPER) ========== -->
@if(!$isUnlocked && $celebration->is_password_protected)
<section id="lockScreen" class="lock-screen">
  <div class="container px-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-lg p-5 border-0" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(8px);">
          <div class="text-center mb-4">
            <i class="fas fa-heart fa-3x" style="color: #e84393;"></i>
            <h2 class="mt-3 romantic-serif" style="color: #b0306e;">
              {{ $celebration->lock_message ?? "Hey pretty, what's the magic word? ❤️" }}
            </h2>
          </div>
          <div class="mb-4">
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0" style="border-radius: 40px 0 0 40px;"><i class="fas fa-lock text-pink"></i></span>
              <input type="password" id="magicWordInput" class="form-control border-start-0 ps-0" placeholder="type the secret word..." style="border-radius: 0 40px 40px 0; padding: 14px 18px;">
            </div>
          </div>
          <div id="passwordError" class="alert alert-danger py-2 text-center" style="display: none; border-radius: 30px;"></div>
          <button id="enterBtn" class="btn btn-pink w-100 py-3 fs-5"><i class="fas fa-arrow-right-to-bracket me-2"></i>Enter</button>
          <p class="text-muted small text-center mt-4 mb-0"><i class="far fa-heart"></i> just for you · always <i class="far fa-heart"></i></p>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

<!-- ========== DASHBOARD (MAIN CONTENT) ========== -->
<section id="dashboardSection" class="py-4 py-md-5" @if(!$isUnlocked && $celebration->is_password_protected) style="display: none;" @endif>
  <div class="container p-3 p-md-5 bg-white shadow-romantic" style="border-radius: 36px; background: rgba(255,255,255,0.9); backdrop-filter: blur(2px);">
    
    <!-- Header -->
    <div class="text-center mb-4">
        <h1 class="display-4 romantic-serif" style="color: #b42b6e;">{{ $celebration->title ?? 'My Celebration' }} ❤️</h1>
        <h3 class="fw-light text-pink-dark">{{ $celebration->subtitle ?? 'A special place just for you' }}</h3>
      
      <div class="mx-auto my-3" style="width: 80px; height: 3px; background: #FFC0CB; border-radius: 10px;"></div>
    </div>

    <!-- Bootstrap Tabs (Nav-Pills) -->
    <ul class="nav nav-pills justify-content-center flex-wrap mb-5 pb-2" id="loveTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="lovezone-tab" data-bs-toggle="pill" data-bs-target="#lovezone" type="button" role="tab">
          <i class="fas fa-heart me-1"></i>Love Zone 💖
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="music-tab" data-bs-toggle="pill" data-bs-target="#music" type="button" role="tab">
          <i class="fas fa-music me-1"></i>Music 🎵
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="gallery-tab" data-bs-toggle="pill" data-bs-target="#gallery" type="button" role="tab">
          <i class="fas fa-camera-retro me-1"></i>Gallery 🖼️
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="notes-tab" data-bs-toggle="pill" data-bs-target="#notes" type="button" role="tab">
          <i class="fas fa-pen-fancy me-1"></i>Notes 📝
        </button>
      </li>
    </ul>

    <!-- Tab Panels -->
    <div class="tab-content">
      
      <!-- Love Zone Panel -->
      <div class="tab-pane fade" id="lovezone" role="tabpanel">
        <div class="card p-4 p-xl-5 border-0 shadow-sm" style="background: #fff5f8;">
            <div class="text-center">
              <i class="fas fa-infinity fa-4x text-pink mb-3"></i>
              <h2 class="romantic-serif">{{ $celebration->love_zone_title ?? 'You + Me = Forever' }} 💕</h2>
              <p class="lead mt-3" style="color: #a52a5e;">
                {{ $celebration->love_zone_message ?? 'Every day with you is my favorite love story.' }}
              </p>
              <div class="row mt-4">
                <div class="col-6"><i class="fas fa-heart fa-2x" style="color:#e84393;"></i></div>
                <div class="col-6"><i class="fas fa-heart fa-2x" style="color:#e84393;"></i></div>
              </div>
              <p class="mt-4 fst-italic">{{ $celebration->love_zone_quote ?? '"You\'re the reason I believe in love."' }}</p>
            </div>
        </div>
      </div>

      <!-- Music Panel -->
      <div class="tab-pane fade show active music-panel" id="music" role="tabpanel">
          <div class="heart-float" style="top:5%; left:3%;"><i class="fas fa-heart"></i></div>
          <div class="heart-float" style="top:20%; right:5%; animation-duration:12s;"><i class="fas fa-heart"></i></div>
          <div class="heart-float" style="bottom:10%; left:15%; animation-delay:2s;"><i class="fas fa-heart"></i></div>
          <div class="heart-float" style="bottom:30%; right:15%; animation-duration:14s;"><i class="fas fa-heart"></i></div>
        
        <div class="card p-4 p-lg-5 border-0" style="background: #fffafc;">
          <div class="d-flex align-items-center mb-4">
            <i class="fas fa-play-circle text-pink fs-1 me-3"></i>
            <h3 class="mb-0 romantic-serif">{{ $celebration->music_title ?? 'Songs that remind me of you 🎶' }}</h3>
          </div>

            <div class="list-group list-group-flush bg-transparent">
              @forelse(explode("\n", $celebration->music_list ?? '') as $song)
                @if(trim($song))
                  <div class="list-group-item bg-transparent border-0 ps-0 music-item d-flex align-items-center">
                    <i class="fas fa-music text-pink me-3"></i> 
                    <span>{{ trim($song) }}</span>
                    <i class="fas fa-heart text-danger ms-auto fs-6"></i>
                  </div>
                @endif
              @empty
                <p class="text-muted">No songs added yet.</p>
              @endforelse
            </div>

          <div class="mt-4 text-center">
            <span class="badge bg-pink-soft text-pink-dark px-4 py-2 fs-6">
              <i class="far fa-heart me-1"></i> our forever playlist
            </span>
          </div>
        </div>
      </div>

      <!-- Gallery Panel -->
      <div class="tab-pane fade" id="gallery" role="tabpanel">
        <h3 class="romantic-serif mb-4 text-center">{{ $celebration->gallery_title ?? 'Our Precious Moments 📸' }}</h3>
        
        <div class="row row-cols-1 row-cols-md-3 g-4">
          @forelse($celebration->photos ?? [] as $photo)
            <div class="col">
              <div class="card h-100 border-0 shadow-sm">
                <img src="{{ asset('storage/' . $photo->photo_path) }}" class="gallery-img card-img-top" alt="moment">
                <div class="label-pink text-center fw-semibold p-2">
                  {{ $photo->caption ?? 'Special moment' }}
                </div>
              </div>
            </div>
          @empty
            <div class="col-12 text-center text-muted">
              <p>No photos added yet.</p>
            </div>
          @endforelse
        </div>
      </div>

      <!-- Notes Panel -->
      <div class="tab-pane fade" id="notes" role="tabpanel">
        <div class="card-body bg-light rounded-4 shadow-sm p-4 p-md-5" style="background: #fff9fb !important;">
          
            <!-- Alert Card (I love you) -->
            <div class="alert alert-pink border-0 d-flex flex-wrap align-items-center justify-content-between p-4 mb-4">
              <span class="fs-3 fw-bold romantic-serif"><i class="fas fa-heart me-2"></i>{{ $celebration->love_statement ?? 'I love you ❤️' }}</span>
              <button id="loveYouTooBtn" class="btn btn-white text-pink rounded-pill px-4 py-2 fw-semibold" style="background: white; border:1px solid #FFC0CB;">
                <i class="far fa-heart me-1"></i>{{ $celebration->button_text ?? 'I love you too' }}
              </button>
            </div>
            
            <!-- Body text -->
            <div class="p-3">
              <p class="fs-5 lh-base" style="color: #3d2b34;">
                {{ $celebration->main_message ?? 'Hi my love, if you ever read this, always remember that you are the most beautiful part of my life.' }}
              </p>
              <p class="mt-3">{{ $celebration->closing_message ?? "You're my today and all of my tomorrows." }}</p>
            </div>
          
          <!-- Footer centered -->
          <div class="text-center mt-5">
            <hr style="color:#FFC0CB; opacity:0.5;">
            <p class="fw-light fs-5">
              <i class="fas fa-heart text-pink me-2"></i>
              {{ $celebration->footer_message ?? 'Made with all my love ❤️' }}
              <i class="fas fa-heart text-pink ms-2"></i>
            </p>
          </div>
        </div>
      </div>
    </div> <!-- end tab-content -->
  </div> <!-- end container -->
  
</section>

<!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  (function(){
    "use strict";

    // ---------- PASSWORD GATEKEEPER ----------
    @if($celebration->is_password_protected && !$isUnlocked)
      const lockScreen = document.getElementById('lockScreen');
      const dashboard = document.getElementById('dashboardSection');
      const magicInput = document.getElementById('magicWordInput');
      const enterBtn = document.getElementById('enterBtn');
      const errorDiv = document.getElementById('passwordError');

      const SECRET = "{{ $celebration->password ?? 'always' }}";

      function showError(message) {
        errorDiv.style.display = 'block';
        errorDiv.textContent = message || '❌ Not quite, try again.';
        setTimeout(() => { errorDiv.style.display = 'none'; }, 2500);
      }

      function unlockSite() {
        const entered = magicInput.value.trim().toLowerCase();
        if (entered === SECRET.toLowerCase()) {
          lockScreen.style.display = 'none';
          dashboard.style.display = 'block';
          window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
          showError('💔 Wrong magic word, sweetheart. Hint: it\'s forever.');
        }
      }

      enterBtn.addEventListener('click', unlockSite);
      magicInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
          e.preventDefault();
          unlockSite();
        }
      });

      dashboard.style.display = 'none';
    @endif

    // ---------- "I love you too" button interaction ----------
    const loveBtn = document.getElementById('loveYouTooBtn');
    if (loveBtn) {
      loveBtn.addEventListener('click', function() {
        const notesPanel = document.getElementById('notes');
        const existingToast = document.querySelector('.love-toast-msg');
        if (existingToast) existingToast.remove();
        
        const toastDiv = document.createElement('div');
        toastDiv.className = 'alert alert-success mt-3 love-toast-msg border-0 text-center fw-semibold';
        toastDiv.style.background = '#fce4ec';
        toastDiv.style.color = '#b0306e';
        toastDiv.style.borderRadius = '40px';
        toastDiv.innerHTML = '<i class="fas fa-heart-circle-check me-2"></i> I love you too, more than all the stars! 💫';
        
        const container = notesPanel.querySelector('.card-body');
        container.appendChild(toastDiv);
        
        setTimeout(() => { toastDiv.remove(); }, 3000);
      });
    }

    console.log('💖 Celebration site — made with love.');
  })();
</script>
</body>
</html>
