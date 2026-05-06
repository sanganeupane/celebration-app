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
    html, body {
      min-height: 100%;
      height: 100%;
      overflow-x: hidden;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, {{ $celebration->primary_color ?? '#fff0f5' }} 0%, {{ $celebration->secondary_color ?? '#ffe4ec' }} 38%, #ffd7e8 100%);
    }
    body {
      position: relative;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }
    h1, h2, h3, h4, .romantic-serif {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
    }
    :root {
      --primary-color: {{ $celebration->primary_color ?? '#FFC0CB' }};
      --secondary-color: {{ $celebration->secondary_color ?? '#e84393' }};
      --pink-base: var(--primary-color);
      --pink-dark: var(--secondary-color);
      --pink-soft: #ffe4e9;
      --deep-red: #c0392b;
      --blush-white: #fff9fb;
    }
    .page-background {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      background: radial-gradient(circle at top left, rgba(255,240,245,0.9), transparent 30%),
                  radial-gradient(circle at top right, rgba(255,205,215,0.7), transparent 28%),
                  radial-gradient(circle at bottom left, rgba(255,240,255,0.6), transparent 25%);
    }
    #dashboardSection,
    #lockScreen {
      position: relative;
      z-index: 1;
    }
    .page-background::after {
      content: '';
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255,255,255,0.35) 1px, transparent 1px);
      background-size: 40px 40px;
      opacity: 0.28;
    }
    .falling-container {
      position: absolute;
      inset: 0;
      overflow: hidden;
      z-index: 0;
    }
    .falling-item {
      position: absolute;
      top: -80px;
      pointer-events: none;
      opacity: 0.85;
      animation-name: fall;
      animation-iteration-count: infinite;
      animation-timing-function: linear;
    }
    .falling-item span {
      display: inline-block;
      transform: rotate(10deg);
    }
    @keyframes fall {
      0% { transform: translateY(-120px) rotate(0deg); opacity: 0; }
      10% { opacity: 1; }
      100% { transform: translateY(110vh) rotate(360deg); opacity: 0.35; }
    }
    .bg-pink-light { background-color: rgba(255, 255, 255, 0.85) !important; }
    .bg-pink-soft { background-color: var(--pink-soft) !important; }
    .text-pink { color: var(--primary-color) !important; }
    .text-pink-dark { color: var(--secondary-color) !important; }
    .btn-pink {
      background-color: var(--primary-color);
      border: none;
      color: #fff;
      font-weight: 600;
      border-radius: 40px !important;
      padding: 12px 28px;
      transition: all 0.2s ease;
      box-shadow: 0 8px 14px rgba(255, 105, 180, 0.15);
    }
    .btn-pink:hover {
      background-color: var(--secondary-color);
      color: #fff;
      transform: scale(1.02);
      box-shadow: 0 10px 18px rgba(255, 20, 147, 0.2);
    }
    .btn-outline-pink {
      border: 2px solid var(--primary-color);
      color: var(--secondary-color);
      font-weight: 500;
      border-radius: 30px;
    }
    .btn-outline-pink:hover {
      background-color: var(--primary-color);
      color: #fff;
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
      background-color: rgba(255, 228, 236, 0.9);
      border-color: rgba(255, 182, 193, 0.9);
      transform: translateY(-2px);
    }
    .nav-pills .nav-link.active {
      background: var(--primary-color) !important;
      color: #ffffff !important;
      font-weight: 600;
      border-color: rgba(255, 255, 255, 0.7);
      box-shadow: 0 8px 14px rgba(0, 0, 0, 0.08);
    }
    .gallery-card {
      overflow: hidden;
      border-radius: 28px;
      transition: transform 0.35s ease, box-shadow 0.35s ease;
      background: rgba(255, 255, 255, 0.92);
      border: 1px solid rgba(255, 255, 255, 0.6);
    }
    .gallery-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 28px 70px rgba(143, 49, 102, 0.14);
    }
    .gallery-img {
      width: 100%;
      height: 240px;
      object-fit: cover;
      border-radius: 24px;
      background: rgba(255, 224, 236, 0.8);
      cursor: pointer;
      transition: transform 0.3s ease, filter 0.3s ease;
    }
    .gallery-img:hover {
      transform: scale(1.03);
      filter: saturate(1.08) brightness(1.01);
    }
    .image-viewer {
      position: fixed;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(10px);
      background: rgba(18, 18, 34, 0.72);
      z-index: 1050;
      padding: 1.5rem;
    }
    .image-viewer.active {
      display: flex;
    }
    .image-viewer-content {
      position: relative;
      width: min(980px, 100%);
      max-height: 90vh;
      background: rgba(255, 255, 255, 0.98);
      border-radius: 32px;
      box-shadow: 0 32px 100px rgba(15, 15, 50, 0.24);
      overflow: hidden;
      display: grid;
      grid-template-columns: minmax(0, 1fr);
    }
    .image-viewer-close {
      position: absolute;
      top: 18px;
      right: 18px;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.94);
      color: var(--secondary-color);
      border: 1px solid rgba(0, 0, 0, 0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 1.1rem;
      transition: transform 0.2s ease, background 0.2s ease;
      z-index: 2;
    }
    .image-viewer-close:hover {
      transform: scale(1.08);
      background: white;
    }
    .image-viewer-img {
      width: 100%;
      max-height: calc(90vh - 130px);
      object-fit: contain;
      display: block;
      background: #f8f4f7;
    }
    .image-viewer-caption {
      padding: 1.5rem 2rem 2rem;
      color: #2f2b34;
    }
    .image-viewer-caption h5 {
      margin-bottom: 0.75rem;
      color: var(--secondary-color);
      font-size: 1.15rem;
      letter-spacing: 0.02em;
    }
    .image-viewer-caption p {
      margin: 0;
      color: #53434f;
      line-height: 1.8;
    }
    .bg-pink-light { background-color: rgba(255, 255, 255, 0.85) !important; }
    .heart-float {
      position: absolute;
      color: var(--secondary-color);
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
      background: rgba(255, 192, 203, 0.95);
      color: #5b1e3c;
      font-weight: 500;
      border-left: 6px solid var(--secondary-color);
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
    .stationery-card {
      position: relative;
      background: linear-gradient(180deg, #fff8f2 0%, #fff1e5 100%);
      border: 1px solid rgba(255, 189, 202, 0.45);
      border-radius: 32px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(171, 74, 120, 0.12);
      padding: 1.75rem;
    }
    .stationery-card::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at top left, rgba(255,255,255,0.7), transparent 18%),
                  radial-gradient(circle at bottom right, rgba(255,221,235,0.52), transparent 22%);
      pointer-events: none;
    }
    .stationery-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }
    .stationery-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.65rem 1rem;
      border-radius: 999px;
      background: rgba(255, 222, 232, 0.95);
      border: 1px solid rgba(255, 183, 205, 0.6);
      color: #a23c6b;
      font-size: 0.95rem;
      font-weight: 600;
      letter-spacing: 0.02em;
    }
    .stationery-title {
      margin: 0;
      font-size: 1.85rem;
      line-height: 1.1;
      color: #7a1f55;
    }
    .stationery-subtitle {
      margin: 0;
      color: #8f3c6b;
      font-size: 1rem;
      opacity: 0.92;
    }
    .envelope-scene {
      display: grid;
      gap: 1.5rem;
      grid-template-columns: minmax(0, 1fr);
      align-items: center;
      justify-items: center;
      text-align: center;
    }
    .envelope-shell {
      position: relative;
      width: 100%;
      max-width: 560px;
      margin: 0 auto;
      min-height: 280px;
      border-radius: 28px;
      background: linear-gradient(140deg, #f9dce8 8%, #e7d7f6 42%, #daf5e8 100%);
      border: 1px solid rgba(255, 214, 141, 0.38);
      box-shadow: 0 34px 90px rgba(183, 88, 141, 0.14), inset 0 0 0 1px rgba(255, 244, 226, 0.15);
      overflow: hidden;
      transition: transform 0.45s ease, box-shadow 0.45s ease;
      perspective: 1300px;
      transform-style: preserve-3d;
      animation: envelope-bob 5s ease-in-out infinite;
    }
    .envelope-shell:hover {
      box-shadow: 0 40px 110px rgba(183, 88, 141, 0.2), inset 0 0 0 1px rgba(255, 243, 219, 0.22);
    }
    .envelope-shell.open {
      transform: translateY(-10px);
      animation-play-state: paused;
    }
    .envelope-shell::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at top center, rgba(255,255,255,0.66), transparent 16%),
                  repeating-linear-gradient(0deg, transparent, transparent 4px, rgba(255,255,255,0.14) 4px, rgba(255,255,255,0.14) 6px),
                  linear-gradient(135deg, rgba(255, 240, 210, 0.16), transparent 35%);
      pointer-events: none;
    }
    .envelope-shell .envelope-flap {
      position: absolute;
      top: -44%;
      left: 0;
      width: 100%;
      height: 120%;
      background: linear-gradient(180deg, #f4e7f1 0%, #e8f0f6 36%, #f4dde5 100%);
      border-radius: 0 0 48% 48% / 0 0 120% 120%;
      border-bottom: 1px solid rgba(255, 223, 155, 0.6);
      transform-origin: center top;
      transition: transform 1.4s cubic-bezier(.22,.9,.3,1), box-shadow 1.4s ease;
      box-shadow: inset 0 2px 18px rgba(255,255,255,0.88);
      backface-visibility: hidden;
      transform-style: preserve-3d;
      z-index: 5;
    }
    .envelope-shell.open .envelope-flap {
      transform: translateY(78%) rotateX(66deg);
      box-shadow: inset 0 2px 14px rgba(0,0,0,0.08);
    }
    .envelope-shell .envelope-paper {
      position: absolute;
      top: 18%;
      left: 50%;
      width: 84%;
      max-width: 470px;
      transform: translate(-50%, 100%) rotate(-0.5deg);
      transition: transform 1.4s cubic-bezier(.22,.9,.3,1), opacity 1s ease;
      opacity: 0;
      z-index: 4;
      pointer-events: none;
    }
    .envelope-shell.open .envelope-paper {
      transform: translate(-50%, 10%) rotate(-0.5deg);
      opacity: 1;
    }
    .envelope-shell .paper-sheet {
      position: relative;
      background: linear-gradient(180deg, #fffdfc 0%, #fdf7f5 100%);
      border-radius: 30px;
      padding: 1.5rem 1.5rem 1.7rem;
      border: 1px solid rgba(255,235,199,0.82);
      box-shadow: 0 24px 60px rgba(153, 67, 108, 0.12), inset 0 0 0 1px rgba(255, 222, 171, 0.18);
      overflow: hidden;
    }
    .envelope-shell .paper-sheet::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.7), transparent 15%),
                  linear-gradient(135deg, rgba(255, 255, 255, 0.12), transparent 40%);
      pointer-events: none;
      opacity: 0.9;
    }
    .envelope-shell .paper-border {
      position: absolute;
      inset: 1.1rem;
      border-radius: 26px;
      border: 1px solid rgba(255, 190, 217, 0.7);
      box-shadow: inset 0 0 0 1px rgba(255,255,255,0.55);
      pointer-events: none;
    }
    .envelope-shell .paper-copy {
      position: relative;
      color: #543048;
      z-index: 1;
      line-height: 1.7;
      font-size: 0.95rem;
    }
    .envelope-shell .paper-heading {
      margin: 0 0 0.75rem;
      font-family: 'Playfair Display', serif;
      font-size: 1.2rem;
      color: #8f376f;
      letter-spacing: 0.02em;
    }
    .envelope-shell .paper-copy p {
      margin: 0;
      color: #5c3246;
      opacity: 0.92;
    }
    .envelope-shell .stamp {
      position: absolute;
      top: 20px;
      right: 20px;
      width: 84px;
      height: 84px;
      border-radius: 24px;
      background: radial-gradient(circle at 30% 30%, #ffe3ef 0%, #ff8bbb 55%, #d14281 100%);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      font-weight: 700;
      box-shadow: 0 14px 28px rgba(215, 82, 129, 0.24);
      border: 1px solid rgba(255,255,255,0.7);
    }
    .envelope-shell .address-block {
      display: grid;
      gap: 0.75rem;
      margin-top: 1rem;
      color: #65304d;
      z-index: 2;
    }
    .envelope-shell .address-block strong {
      display: block;
      color: #4a203c;
      font-size: 1.05rem;
      letter-spacing: -0.01em;
    }
    .envelope-shell .address-block .address-title {
      text-transform: uppercase;
      letter-spacing: 0.18em;
      font-size: 0.78rem;
      color: #8a4c73;
      opacity: 0.85;
      margin-bottom: 0.25rem;
    }
    .envelope-shell .seal {
      position: absolute;
      bottom: 20px;
      right: 22px;
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: radial-gradient(circle, #ffe0f0 0%, #e74d95 100%);
      box-shadow: 0 14px 30px rgba(212, 64, 112, 0.18);
      border: 1px solid rgba(255,255,255,0.65);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1.35rem;
      z-index: 2;
    }
    .envelope-open {
      position: relative;
      width: 100%;
      max-width: 560px;
      margin: 0 auto;
      padding: 1.8rem;
      border-radius: 32px;
      background: linear-gradient(180deg, #fff8f1 0%, #fef0e8 100%);
      border: 1px solid rgba(255,176,191,0.35);
      box-shadow: 0 24px 62px rgba(171, 71, 111, 0.12);
      overflow: hidden;
      transition: opacity 0.4s ease, transform 0.4s ease;
      opacity: 0;
      transform: translateY(30px);
      pointer-events: none;
    }
    .envelope-open.visible {
      opacity: 1;
      transform: translateY(0);
      pointer-events: auto;
    }
    .open-envelope-btn {
      margin: 0 auto;
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      min-width: 210px;
      border-radius: 999px;
      padding: 0.95rem 1.6rem;
      border: 1px solid rgba(255, 164, 185, 0.65);
      background: #fff;
      color: #b52b63;
      box-shadow: 0 12px 30px rgba(231, 109, 160, 0.12);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .open-envelope-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 16px 36px rgba(231, 109, 160, 0.17);
    }
    .open-envelope-btn[aria-pressed="true"] {
      background: linear-gradient(135deg, #ffe3ef, #fff3f3);
      border-color: rgba(235, 169, 195, 0.85);
      color: #8f325f;
    }
    .stationery-note {
      display: grid;
      gap: 1.25rem;
    }
    .stationery-note .detail-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 1rem;
    }
    .stationery-note .detail-card {
      border-radius: 24px;
      padding: 1rem 1.2rem;
      background: rgba(255,255,255,0.92);
      border: 1px solid rgba(255, 204, 217, 0.65);
      box-shadow: inset 0 1px 1px rgba(255,255,255,0.8);
    }
    .stationery-note .detail-card strong {
      display: block;
      font-size: 0.88rem;
      color: #9d3c6b;
      letter-spacing: 0.04em;
      margin-bottom: 0.4rem;
      text-transform: uppercase;
    }
    .stationery-note .detail-card span {
      display: block;
      color: #5a2f45;
      font-size: 0.98rem;
      line-height: 1.5;
    }
    .stationery-note .message-copy {
      color: #4d2d3f;
      line-height: 1.85;
      font-size: 1rem;
    }
    .stationery-note .message-copy p {
      margin: 0.9rem 0;
    }
    .stationery-note .note-accent {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      flex-wrap: wrap;
      margin-top: 1rem;
      color: #b94478;
      font-size: 0.98rem;
      font-weight: 600;
    }
    .stationery-note .note-accent i {
      font-size: 1.05rem;
    }
    .stationery-note .paper-texture {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, rgba(255,255,255,0.55) 1px, transparent 1px);
      background-size: 16px 16px;
      opacity: 0.18;
      pointer-events: none;
    }
    .stationery-help {
      color: #8d4966;
      font-size: 0.95rem;
      margin-top: 1rem;
      text-align: center;
    }
    @media (max-width: 768px) {
      .stationery-note .detail-grid {
        grid-template-columns: 1fr;
      }
      .envelope-shell {
        min-height: 240px;
      }
      .stationery-header {
        text-align: center;
        justify-content: center;
      }
    }
    @keyframes envelope-bob {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-4px); }
    }
    .envelope-shell .address-block .address-title {
      text-transform: uppercase;
      letter-spacing: 0.18em;
      font-size: 0.78rem;
      color: #8a4c73;
      opacity: 0.85;
      margin-bottom: 0.25rem;
    }
    .envelope-shell .seal {
      position: absolute;
      bottom: 16px;
      right: 18px;
      width: 68px;
      height: 68px;
      border-radius: 50%;
      background: radial-gradient(circle, #ff8db5 0%, #d8427b 100%);
      box-shadow: 0 12px 24px rgba(216, 66, 123, 0.2);
      border: 1px solid rgba(255,255,255,0.55);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1.3rem;
    }
    .envelope-shell .envelope-label {
      position: absolute;
      top: 18px;
      left: 18px;
      padding: 0.6rem 1rem;
      background: rgba(255,255,255,0.9);
      border-radius: 999px;
      color: #9c3e71;
      font-size: 0.9rem;
      font-weight: 700;
      letter-spacing: 0.04em;
      box-shadow: 0 10px 24px rgba(211, 103, 148, 0.12);
    }
    .envelope-open {
      position: relative;
      width: 100%;
      max-width: 560px;
      margin: 0 auto;
      padding: 1.8rem;
      border-radius: 32px;
      background: linear-gradient(180deg, #fff8f1 0%, #fef0e8 100%);
      border: 1px solid rgba(255,176,191,0.35);
      box-shadow: 0 22px 60px rgba(171, 71, 111, 0.12);
      overflow: hidden;
      transition: opacity 0.4s ease, transform 0.4s ease;
      opacity: 0;
      transform: translateY(30px);
      pointer-events: none;
    }
    .envelope-open.visible {
      opacity: 1;
      transform: translateY(0);
      pointer-events: auto;
    }
    .open-envelope-btn {
      margin: 0 auto;
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      min-width: 210px;
      border-radius: 999px;
      padding: 0.95rem 1.6rem;
      border: 1px solid rgba(255, 164, 185, 0.65);
      background: #fff;
      color: #b52b63;
      box-shadow: 0 12px 30px rgba(231, 109, 160, 0.12);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .open-envelope-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 16px 36px rgba(231, 109, 160, 0.17);
    }
    .stationery-note {
      display: grid;
      gap: 1.25rem;
    }
    .stationery-note .detail-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 1rem;
    }
    .stationery-note .detail-card {
      border-radius: 24px;
      padding: 1rem 1.2rem;
      background: rgba(255,255,255,0.85);
      border: 1px solid rgba(255, 204, 217, 0.65);
      box-shadow: inset 0 1px 1px rgba(255,255,255,0.8);
    }
    .stationery-note .detail-card strong {
      display: block;
      font-size: 0.88rem;
      color: #9d3c6b;
      letter-spacing: 0.04em;
      margin-bottom: 0.4rem;
      text-transform: uppercase;
    }
    .stationery-note .detail-card span {
      display: block;
      color: #5a2f45;
      font-size: 0.98rem;
      line-height: 1.5;
    }
    .stationery-note .message-copy {
      color: #4d2d3f;
      line-height: 1.85;
      font-size: 1rem;
    }
    .stationery-note .message-copy p {
      margin: 0.9rem 0;
    }
    .stationery-note .note-accent {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      flex-wrap: wrap;
      margin-top: 1rem;
      color: #b94478;
      font-size: 0.98rem;
      font-weight: 600;
    }
    .stationery-note .note-accent i {
      font-size: 1.05rem;
    }
    .stationery-note .paper-texture {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, rgba(255,255,255,0.55) 1px, transparent 1px);
      background-size: 16px 16px;
      opacity: 0.18;
      pointer-events: none;
    }
    .stationery-help {
      color: #8d4966;
      font-size: 0.95rem;
      margin-top: 1rem;
      text-align: center;
    }
    @media (max-width: 768px) {
      .stationery-note .detail-grid {
        grid-template-columns: 1fr;
      }
      .envelope-shell {
        min-height: 220px;
      }
      .stationery-header {
        text-align: center;
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <div class="page-background">
    <div class="falling-container" id="fallingContainer"></div>
  </div>

<!-- ========== LOCK SCREEN (GATEKEEPER) ========== -->
<!-- ========== LOCK SCREEN (GATEKEEPER) ========== -->
@if(!$isUnlocked && $celebration->is_password_protected)
<section id="lockScreen" class="lock-screen">
  <div class="container px-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-lg p-5 border-0" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(8px);">
          <div class="text-center mb-4">
            <i class="fas fa-heart fa-3x" style="color: var(--secondary-color);"></i>
            <h2 class="mt-3 romantic-serif" style="color: var(--secondary-color);">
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
      
      <div class="mx-auto my-3" style="width: 80px; height: 3px; background: var(--primary-color); border-radius: 10px;"></div>
    </div>

    <!-- Bootstrap Tabs (Nav-Pills) -->
    <ul class="nav nav-pills justify-content-center flex-wrap mb-5 pb-2" id="loveTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="lovezone-tab" data-bs-toggle="pill" data-bs-target="#lovezone" type="button" role="tab">
          <i class="fas fa-heart me-1"></i>Love Zone 
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="music-tab" data-bs-toggle="pill" data-bs-target="#music" type="button" role="tab">
          <i class="fas fa-music me-1"></i>Music 
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="gallery-tab" data-bs-toggle="pill" data-bs-target="#gallery" type="button" role="tab">
          <i class="fas fa-camera-retro me-1"></i>Gallery 
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="notes-tab" data-bs-toggle="pill" data-bs-target="#notes" type="button" role="tab">
          <i class="fas fa-pen-fancy me-1"></i>Notes 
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
                <div class="col-6"><i class="fas fa-heart fa-2x" style="color:var(--secondary-color);"></i></div>
                <div class="col-6"><i class="fas fa-heart fa-2x" style="color:var(--secondary-color);"></i></div>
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
              <div class="card h-100 border-0 shadow-sm gallery-card">
                <img src="{{ asset('storage/' . $photo->photo_path) }}" class="gallery-img card-img-top" alt="{{ $photo->caption ?? 'Special moment' }}" data-large="{{ asset('storage/' . $photo->photo_path) }}" data-caption="{{ $photo->caption ?? 'Special moment' }}">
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
        <div class="card-body bg-light rounded-4 shadow-sm p-4 p-md-5 stationery-card">
          <div class="stationery-header">
          </div>

          <div class="envelope-scene">
            <div class="envelope-shell" id="stationeryEnvelope">
              <div class="envelope-flap"></div>
              <div class="envelope-paper" id="stationeryPaper">
                <div class="paper-sheet">
                  <div class="paper-border"></div>
                  <div class="paper-copy">
                    <p class="paper-heading">A special note for you</p>
                    <!-- <p>{{ $celebration->main_message ?? 'Hi my love, if you ever read this, always remember that you are the most beautiful part of my life.' }}</p> -->
                  </div>
                </div>
              </div>
              <!-- <div class="envelope-label">Private delivery</div> -->
              <div class="stamp"><i class="fas fa-heart"></i></div>
              <div class="envelope-body">
                <div class="seal">💌</div>
              </div>
              <div class="paper-texture"></div>
            </div>

            <button id="openEnvelopeBtn" class="btn btn-outline-pink open-envelope-btn" type="button" aria-pressed="false">
              <i class="fas fa-envelope-open"></i> Open the letter
            </button>

            <div class="envelope-open" id="stationeryNote">
              <div class="stationery-note">
                <div class="detail-grid">
                  <div class="detail-card">
                    <strong>Special Date</strong>
                    <span>{{ optional($celebration->created_at)->format('F j, Y') ?: now()->format('F j, Y') }}</span>
                  </div>
                  <div class="detail-card">
                    <strong>From</strong>
                    <span>{{ $celebration->sender_name ?? 'A secret admirer' }}</span>
                  </div>
                  <div class="detail-card">
                    <strong>For</strong>
                    <span>{{ $celebration->recipient_name ?? 'You' }}</span>
                  </div>
                  <div class="detail-card">
                    <strong>Style</strong>
                    <span>{{ ucfirst($celebration->celebration_type ?? 'Romantic stationery') }}</span>
                  </div>
                </div>

                <div class="message-copy">
                  <p>{{ $celebration->main_message ?? 'Hi my love, if you ever read this, always remember that you are the most beautiful part of my life.' }}</p>
                  <p>{{ $celebration->closing_message ?? "You're my today and all of my tomorrows." }}</p>
                </div>              
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> <!-- end tab-content -->
  </div> <!-- end container -->
  
</section>

<div class="image-viewer" id="imageViewer" role="dialog" aria-modal="true" aria-labelledby="imageViewerTitle">
  <div class="image-viewer-content">
    <button class="image-viewer-close" id="imageViewerClose" aria-label="Close image viewer">×</button>
    <img src="" alt="" class="image-viewer-img" id="imageViewerImg">
    <div class="image-viewer-caption">
      <h5 id="imageViewerTitle">Photo preview</h5>
      <p id="imageViewerDescription">Tap close or outside the image to return.</p>
    </div>
  </div>
</div>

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
    // const loveBtn = document.getElementById('loveYouTooBtn');
    // if (loveBtn) {
    //   loveBtn.addEventListener('click', function() {
    //     const notesPanel = document.getElementById('notes');
    //     const existingToast = document.querySelector('.love-toast-msg');
    //     if (existingToast) existingToast.remove();
        
    //     const toastDiv = document.createElement('div');
    //     toastDiv.className = 'alert alert-success mt-3 love-toast-msg border-0 text-center fw-semibold';
    //     toastDiv.style.background = '#fce4ec';
    //     toastDiv.style.color = '#b0306e';
    //     toastDiv.style.borderRadius = '40px';
    //     // toastDiv.innerHTML = '<i class="fas fa-heart-circle-check me-2"></i> I love you too, more than all the stars! 💫';
        
    //     const container = notesPanel.querySelector('.card-body');
    //     container.appendChild(toastDiv);
        
    //     setTimeout(() => { toastDiv.remove(); }, 3000);
    //   });
    // }

    const openEnvelopeBtn = document.getElementById('openEnvelopeBtn');
    const stationeryEnvelope = document.getElementById('stationeryEnvelope');
    const stationeryPaper = document.getElementById('stationeryPaper');
    const stationeryNote = document.getElementById('stationeryNote');
    let isEnvelopeOpen = false;
    if (openEnvelopeBtn && stationeryEnvelope && stationeryPaper && stationeryNote) {
      const setButton = (open) => {
        openEnvelopeBtn.innerHTML = open
          ? '<i class="fas fa-envelope"></i> Close letter'
          : '<i class="fas fa-envelope-open"></i> Open the letter';
        openEnvelopeBtn.setAttribute('aria-pressed', String(open));
      };

      openEnvelopeBtn.addEventListener('click', () => {
        if (!isEnvelopeOpen) {
          stationeryEnvelope.classList.add('open');
          stationeryNote.classList.add('visible');
          setButton(true);
          isEnvelopeOpen = true;
        } else {
          stationeryEnvelope.classList.remove('open');
          stationeryNote.classList.remove('visible');
          setButton(false);
          isEnvelopeOpen = false;
        }
      }); 
    }

    const viewer = document.getElementById('imageViewer');
    const viewerImg = document.getElementById('imageViewerImg');
    const viewerTitle = document.getElementById('imageViewerTitle');
    const viewerDescription = document.getElementById('imageViewerDescription');
    const viewerClose = document.getElementById('imageViewerClose');
    const galleryImages = document.querySelectorAll('.gallery-img');

    if (galleryImages.length && viewer) {
      galleryImages.forEach(img => {
        img.addEventListener('click', () => {
          const largeSrc = img.dataset.large || img.src;
          const caption = img.dataset.caption || img.alt || 'Special moment';

          viewerImg.src = largeSrc;
          viewerImg.alt = caption;
          viewerTitle.textContent = caption;
          viewerDescription.textContent = 'Tap outside or click the close button to return.';
          viewer.classList.add('active');
          document.body.style.overflow = 'hidden';
        });
      });

      const closeViewer = () => {
        viewer.classList.remove('active');
        viewerImg.src = '';
        document.body.style.overflow = '';
      };

      viewerClose.addEventListener('click', closeViewer);
      viewer.addEventListener('click', (event) => {
        if (event.target === viewer) {
          closeViewer();
        }
      });
      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && viewer.classList.contains('active')) {
          closeViewer();
        }
      });
    }

    const fallingContainer = document.getElementById('fallingContainer');
    if (fallingContainer) {
      const celebrationType = "{{ strtolower($celebration->celebration_type ?? 'celebration') }}";
      const fallThemes = {
        birthday: ['🎈', '🎉', '🎂', '✨', '🎁'],
        anniversary: ['💖', '🌹', '💍', '✨', '🌸'],
        wedding: ['🌸', '💐', '💍', '💕', '✨'],
        valentine: ['❤️', '💘', '🌹', '💋', '✨'],
        graduation: ['🎓', '🎉', '✨', '⭐', '📜'],
        flower: ['🌸', '🌺', '🌼', '🌷', '✨'],
        flowers: ['🌸', '🌺', '🌼', '🌷', '✨'],
        special: ['🌟', '✨', '🌸', '💫', '🎊'],
        celebration: ['🌟', '💖', '🌸', '✨', '🎊']
      };

      const icons = fallThemes[celebrationType] || fallThemes.celebration;
      const itemCount = 20;

      for (let i = 0; i < itemCount; i++) {
        const item = document.createElement('div');
        item.className = 'falling-item';
        const icon = icons[Math.floor(Math.random() * icons.length)];
        item.innerHTML = `<span>${icon}</span>`;
        const left = Math.random() * 100;
        const size = 18 + Math.random() * 18;
        const duration = 8 + Math.random() * 8;
        const delay = Math.random() * -8;
        const sway = Math.random() * 60 - 30;

        item.style.left = `${left}%`;
        item.style.fontSize = `${size}px`;
        item.style.animationDuration = `${duration}s`;
        item.style.animationDelay = `${delay}s`;
        item.style.transform = `translateX(${sway}px)`;
        item.style.opacity = 0.9;
        fallingContainer.appendChild(item);
      }
    }

    console.log('💖 Celebration site — made with love.');
  })();
</script>
</body>
</html>
