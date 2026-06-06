<?php
// index.php — Blessed Frames | Wedding Photo Gallery (entry point)
session_start();
$authenticated = !empty($_SESSION['authenticated']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Blessed Frames — Photo Gallery</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
/* ===================== DESIGN TOKENS ===================== */
:root {
  --gold:       #c9a96e;
  --gold-light: #e8d5b0;
  --gold-dark:  #9e7a45;
  --cream:      #fdf8f2;
  --cream-dark: #f5ede0;
  --text:       #2c2018;
  --text-mid:   #6b5744;
  --text-soft:  #a08060;
  --white:      #ffffff;
  --shadow:     rgba(44,32,24,0.12);
  --radius:     16px;
  --font-head:  'Cormorant Garamond', Georgia, serif;
  --font-body:  'DM Sans', system-ui, sans-serif;
  --transition: 0.3s cubic-bezier(0.4,0,0.2,1);
}
[data-theme="dark"] {
  --cream:      #1a1410;
  --cream-dark: #241e17;
  --text:       #f0e8d8;
  --text-mid:   #c4a882;
  --text-soft:  #8a7060;
  --white:      #2a221a;
  --shadow:     rgba(0,0,0,0.4);
}

/* ===================== BASE ===================== */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  font-family: var(--font-body);
  background: var(--cream);
  color: var(--text);
  min-height: 100vh;
  transition: background var(--transition), color var(--transition);
  overflow-x: hidden;
}
body::before {
  content: '';
  position: fixed; inset: 0;
  background-image:
    radial-gradient(circle at 20% 20%, rgba(201,169,110,0.08) 0%, transparent 50%),
    radial-gradient(circle at 80% 80%, rgba(201,169,110,0.06) 0%, transparent 50%);
  pointer-events: none;
  z-index: 0;
}

/* ===================== TOP BAR ===================== */
.topbar {
  position: fixed; top: 0; left: 0; right: 0; z-index: 100;
  display: flex; align-items: center; justify-content: space-between;
  padding: 14px 28px;
  background: rgba(253,248,242,0.88);
  backdrop-filter: blur(16px);
  border-bottom: 1px solid rgba(201,169,110,0.2);
  transition: background var(--transition);
}
[data-theme="dark"] .topbar { background: rgba(26,20,16,0.88); }
.topbar-brand {
  font-family: var(--font-head);
  font-size: 1.4rem;
  font-style: italic;
  color: var(--gold);
  letter-spacing: 0.02em;
  display: flex; align-items: center; gap: 8px;
}
.topbar-brand span { font-style: normal; font-size: 1.2rem; }
.topbar-actions { display: flex; gap: 8px; align-items: center; }
.icon-btn {
  background: none; border: none;
  width: 38px; height: 38px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; color: var(--text-mid);
  font-size: 1.1rem;
  transition: background var(--transition), color var(--transition);
}
.icon-btn:hover { background: var(--cream-dark); color: var(--gold); }

/* Logout button */
.logout-btn-text {
  background: none;
  border: 1.5px solid rgba(201,169,110,0.4);
  border-radius: 8px;
  padding: 6px 14px;
  font-family: var(--font-body);
  font-size: 0.8rem;
  color: var(--text-mid);
  cursor: pointer;
  display: flex; align-items: center; gap: 5px;
  transition: all var(--transition);
}
.logout-btn-text:hover {
  border-color: var(--gold);
  color: var(--gold);
  background: rgba(201,169,110,0.08);
}

/* Search bar */
.search-wrap {
  display: flex; align-items: center; gap: 8px;
  background: var(--white);
  border: 1.5px solid rgba(201,169,110,0.25);
  border-radius: 99px;
  padding: 7px 16px;
  width: min(340px, 100%);
  margin-bottom: 20px;
  transition: border-color var(--transition), box-shadow var(--transition);
  animation: fadeUp 0.6s ease 0.12s both;
}
.search-wrap:focus-within {
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(201,169,110,0.12);
}
.search-wrap input {
  border: none; background: none; outline: none;
  font-family: var(--font-body); font-size: 0.875rem;
  color: var(--text); flex: 1;
}
.search-wrap input::placeholder { color: var(--text-soft); }

/* ===================== PAGES ===================== */
.page {
  position: relative; z-index: 1;
  min-height: 100vh;
  display: flex; flex-direction: column; align-items: center;
  padding-top: 80px;
}

/* ===================== LOGIN PAGE ===================== */
#login-page { justify-content: center; background: var(--cream); }
.login-card {
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.25);
  border-radius: 24px;
  padding: 52px 48px;
  width: min(480px, 90vw);
  box-shadow: 0 8px 40px var(--shadow);
  text-align: center;
  animation: fadeUp 0.6s ease both;
}
.login-icon { font-size: 3.5rem; margin-bottom: 8px; }
.login-card h1 {
  font-family: var(--font-head);
  font-size: 2.6rem; font-weight: 300;
  color: var(--text); line-height: 1.1;
}
.login-card h1 em { font-style: italic; color: var(--gold); }
.login-card p {
  color: var(--text-soft); font-size: 0.9rem;
  margin: 10px 0 32px; line-height: 1.6;
}
.login-admin-link {
  margin-top: 20px;
  font-size: 0.78rem; color: var(--text-soft);
}
.login-admin-link a {
  color: var(--gold); text-decoration: none;
  border-bottom: 1px dotted rgba(201,169,110,0.4);
  transition: color var(--transition);
}
.login-admin-link a:hover { color: var(--gold-dark); }
.divider {
  display: flex; align-items: center; gap: 12px;
  margin: 28px 0;
  color: var(--text-soft); font-size: 0.75rem; letter-spacing: 0.1em;
  text-transform: uppercase;
}
.divider::before, .divider::after {
  content: ''; flex: 1;
  height: 1px; background: rgba(201,169,110,0.25);
}
.input-wrap { position: relative; margin-bottom: 16px; }
.input-wrap input {
  width: 100%;
  padding: 14px 48px 14px 18px;
  border: 1.5px solid rgba(201,169,110,0.3);
  border-radius: 12px;
  background: var(--cream);
  color: var(--text);
  font-family: var(--font-body); font-size: 1rem;
  outline: none;
  transition: border-color var(--transition), box-shadow var(--transition);
}
.input-wrap input:focus {
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(201,169,110,0.15);
}
.input-wrap input::placeholder { color: var(--text-soft); }
.eye-btn {
  position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
  background: none; border: none; cursor: pointer;
  color: var(--text-soft); font-size: 1rem;
  transition: color var(--transition);
}
.eye-btn:hover { color: var(--gold); }
.btn-primary {
  width: 100%;
  padding: 14px 24px;
  background: linear-gradient(135deg, var(--gold-dark), var(--gold));
  color: var(--white);
  border: none; border-radius: 12px;
  font-family: var(--font-body); font-size: 1rem; font-weight: 500;
  cursor: pointer;
  letter-spacing: 0.04em;
  transition: opacity var(--transition), transform var(--transition), box-shadow var(--transition);
  box-shadow: 0 4px 20px rgba(201,169,110,0.4);
}
.btn-primary:hover { opacity: 0.92; transform: translateY(-1px); box-shadow: 0 6px 28px rgba(201,169,110,0.5); }
.btn-primary:active { transform: translateY(0); }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
.error-msg {
  color: #c0392b;
  background: rgba(192,57,43,0.08);
  border: 1px solid rgba(192,57,43,0.2);
  border-radius: 8px;
  padding: 10px 14px; font-size: 0.875rem;
  margin-top: 12px; display: none;
  animation: shake 0.4s ease;
}
.error-msg.show { display: block; }

/* ===================== GALLERY PAGE ===================== */
#gallery-page { display: none; padding: 90px 20px 40px; }
#gallery-page.active { display: flex; }

.gallery-header {
  text-align: center; margin-bottom: 24px;
  animation: fadeUp 0.5s ease both;
}
.gallery-header h2 {
  font-family: var(--font-head);
  font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 300;
  color: var(--text);
}
.gallery-header h2 em { font-style: italic; color: var(--gold); }
.gallery-header p { color: var(--text-soft); font-size: 0.9rem; margin-top: 6px; }

/* Upload Card */
.upload-card {
  background: var(--white);
  border: 2px dashed rgba(201,169,110,0.4);
  border-radius: 20px;
  padding: 36px;
  width: min(660px, 100%);
  margin-bottom: 28px;
  text-align: center;
  cursor: pointer;
  transition: border-color var(--transition), background var(--transition);
  animation: fadeUp 0.6s ease 0.1s both;
}
.upload-card:hover { border-color: var(--gold); background: rgba(201,169,110,0.04); }
.upload-card.drag-over { border-color: var(--gold); background: rgba(201,169,110,0.08); transform: scale(1.01); }
.upload-icon { font-size: 2.8rem; margin-bottom: 10px; }
.upload-card h3 { font-family: var(--font-head); font-size: 1.4rem; font-weight: 400; color: var(--text); }
.upload-card p { color: var(--text-soft); font-size: 0.85rem; margin: 6px 0 18px; }

/* Compression info badge */
.compress-info {
  display: none;
  margin: 8px 0;
  gap: 6px;
  flex-wrap: wrap;
  justify-content: center;
}
.compress-info.show { display: flex; }
.compress-pill {
  background: rgba(39,174,96,0.1);
  border: 1px solid rgba(39,174,96,0.25);
  color: #27ae60;
  border-radius: 99px;
  padding: 3px 10px;
  font-size: 0.72rem; font-weight: 500;
}
.compress-pill.warn { background: rgba(201,169,110,0.12); border-color: rgba(201,169,110,0.3); color: var(--gold-dark); }

/* Preview grid */
.preview-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
  gap: 8px; margin: 14px 0;
}
.preview-thumb {
  aspect-ratio: 1; border-radius: 8px; overflow: hidden; position: relative;
}
.preview-thumb img { width: 100%; height: 100%; object-fit: cover; }
.preview-thumb .rm {
  position: absolute; top: 3px; right: 3px;
  background: rgba(0,0,0,0.6); color: #fff;
  border: none; border-radius: 50%; width: 18px; height: 18px;
  font-size: 10px; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
}

/* Progress bar */
.progress-wrap {
  background: var(--cream-dark); border-radius: 99px;
  height: 6px; overflow: hidden; margin: 10px 0; display: none;
}
.progress-wrap.show { display: block; }
.progress-bar {
  height: 100%;
  background: linear-gradient(90deg, var(--gold-dark), var(--gold));
  border-radius: 99px; width: 0%;
  transition: width 0.3s ease;
}
.upload-status { font-size: 0.8rem; color: var(--text-soft); margin-top: 4px; }

/* Stats bar */
.stats-bar {
  display: flex; gap: 12px; align-items: center; justify-content: center;
  margin-bottom: 16px; flex-wrap: wrap;
  animation: fadeUp 0.6s ease 0.15s both;
}
.stat-pill {
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.2);
  border-radius: 99px;
  padding: 6px 16px; font-size: 0.8rem; color: var(--text-mid);
  display: flex; align-items: center; gap: 6px;
}
.stat-pill strong { color: var(--gold); font-weight: 600; }

/* Photo Grid */
.photo-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 16px;
  width: min(1200px, 100%);
  animation: fadeUp 0.6s ease 0.2s both;
}
.photo-item {
  position: relative; border-radius: 14px; overflow: hidden;
  background: var(--cream-dark);
  box-shadow: 0 2px 12px var(--shadow);
  aspect-ratio: 1; cursor: pointer;
  transition: transform var(--transition), box-shadow var(--transition);
  animation: photoIn 0.5s ease both;
}
.photo-item:hover { transform: translateY(-4px) scale(1.01); box-shadow: 0 12px 32px var(--shadow); }
.photo-item img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.4s ease; }
.photo-item:hover img { transform: scale(1.05); }
.photo-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(44,32,24,0.75) 0%, transparent 60%);
  opacity: 0; transition: opacity var(--transition);
  display: flex; flex-direction: column; justify-content: flex-end;
  padding: 14px;
}
.photo-item:hover .photo-overlay { opacity: 1; }
.photo-date { color: rgba(255,255,255,0.8); font-size: 0.72rem; margin-bottom: 6px; }
.photo-actions { display: flex; gap: 8px; }
.photo-btn {
  padding: 5px 12px;
  border: 1px solid rgba(255,255,255,0.5);
  border-radius: 6px;
  background: rgba(255,255,255,0.15);
  color: #fff; font-size: 0.75rem; cursor: pointer;
  backdrop-filter: blur(4px);
  transition: background var(--transition);
  text-decoration: none;
  display: inline-flex; align-items: center; gap: 4px;
}
.photo-btn:hover { background: rgba(255,255,255,0.3); }
.new-badge {
  position: absolute; top: 10px; right: 10px;
  background: var(--gold); color: #fff;
  font-size: 0.6rem; font-weight: 600;
  letter-spacing: 0.08em; text-transform: uppercase;
  padding: 3px 8px; border-radius: 99px;
}

/* Empty state */
.empty-state {
  text-align: center; padding: 60px 20px;
  color: var(--text-soft); grid-column: 1/-1;
}
.empty-state p { font-size: 0.9rem; margin-top: 8px; }

/* Live badge */
.live-dot {
  width: 8px; height: 8px;
  background: #27ae60; border-radius: 50%;
  animation: pulse 2s ease infinite;
}
@keyframes pulse {
  0%,100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.5; transform: scale(1.3); }
}

/* Pagination */
.pagination {
  display: flex; gap: 8px; align-items: center;
  justify-content: center; margin-top: 28px;
  flex-wrap: wrap;
  animation: fadeUp 0.4s ease both;
}
.page-btn {
  min-width: 36px; height: 36px; padding: 0 12px;
  border: 1.5px solid rgba(201,169,110,0.3);
  border-radius: 8px; background: var(--white);
  color: var(--text-mid); font-size: 0.875rem; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: all var(--transition);
}
.page-btn:hover, .page-btn.active {
  background: var(--gold); color: #fff; border-color: var(--gold);
}
.page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

/* ===================== LIGHTBOX ===================== */
.lightbox {
  position: fixed; inset: 0; z-index: 200;
  background: rgba(0,0,0,0.92);
  display: none; align-items: center; justify-content: center;
  padding: 20px;
  animation: fadeIn 0.2s ease;
}
.lightbox.active { display: flex; }
.lightbox img {
  max-width: 90vw; max-height: 90vh;
  border-radius: 10px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.6);
  object-fit: contain;
  animation: zoomIn 0.25s ease;
}
.lightbox-close {
  position: absolute; top: 20px; right: 24px;
  background: rgba(255,255,255,0.15); border: none;
  color: #fff; width: 40px; height: 40px;
  border-radius: 50%; cursor: pointer; font-size: 1.2rem;
  display: flex; align-items: center; justify-content: center;
  backdrop-filter: blur(6px);
  transition: background var(--transition);
}
.lightbox-close:hover { background: rgba(255,255,255,0.3); }
.lightbox-download {
  position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%);
}

/* ===================== QR MODAL ===================== */
.modal-overlay {
  position: fixed; inset: 0; z-index: 150;
  background: rgba(0,0,0,0.6);
  display: none; align-items: center; justify-content: center;
  backdrop-filter: blur(4px);
}
.modal-overlay.active { display: flex; }
.modal-card {
  background: var(--white);
  border-radius: 24px; padding: 40px 36px;
  width: min(400px, 90vw); text-align: center;
  box-shadow: 0 20px 60px var(--shadow);
  animation: zoomIn 0.25s ease;
}
.modal-card h3 { font-family: var(--font-head); font-size: 1.8rem; font-weight: 400; margin-bottom: 6px; }
.modal-card h3 em { font-style: italic; color: var(--gold); }
.modal-card p { color: var(--text-soft); font-size: 0.85rem; margin-bottom: 24px; line-height: 1.6; }
#qrcode { display: flex; justify-content: center; margin-bottom: 20px; }
#qrcode canvas, #qrcode img { border-radius: 10px; border: 4px solid var(--cream-dark); }
.qr-url {
  font-size: 0.75rem; color: var(--text-soft);
  word-break: break-all; margin-bottom: 20px;
  padding: 8px 12px;
  background: var(--cream-dark); border-radius: 8px;
}
.btn-outline {
  padding: 10px 24px;
  border: 1.5px solid var(--gold); border-radius: 10px;
  background: none; color: var(--gold); font-size: 0.9rem;
  cursor: pointer;
  transition: background var(--transition), color var(--transition);
}
.btn-outline:hover { background: var(--gold); color: #fff; }

/* ===================== TOAST ===================== */
.toast-container {
  position: fixed; bottom: 28px; right: 24px; z-index: 300;
  display: flex; flex-direction: column; gap: 10px;
}
.toast {
  background: var(--white); border-radius: 12px;
  padding: 12px 18px; box-shadow: 0 6px 28px var(--shadow);
  display: flex; align-items: center; gap: 10px;
  font-size: 0.875rem; color: var(--text);
  min-width: 240px; max-width: 360px;
  border-left: 3px solid var(--gold);
  animation: slideInRight 0.35s ease;
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.toast.success { border-color: #27ae60; }
.toast.error   { border-color: #e74c3c; }
.toast.hiding  { opacity: 0; transform: translateX(20px); }
.toast-icon { font-size: 1.1rem; flex-shrink: 0; }

/* ===================== SPINNER ===================== */
.spinner {
  width: 40px; height: 40px;
  border: 3px solid rgba(201,169,110,0.2);
  border-top-color: var(--gold);
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  margin: 40px auto;
}

/* ===================== ANIMATIONS ===================== */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(24px); }
  to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeIn {
  from { opacity: 0; } to { opacity: 1; }
}
@keyframes zoomIn {
  from { opacity: 0; transform: scale(0.92); }
  to   { opacity: 1; transform: scale(1); }
}
@keyframes shake {
  0%,100% { transform: translateX(0); }
  20%,60% { transform: translateX(-6px); }
  40%,80% { transform: translateX(6px); }
}
@keyframes photoIn {
  from { opacity: 0; transform: scale(0.94) translateY(10px); }
  to   { opacity: 1; transform: scale(1) translateY(0); }
}
@keyframes slideInRight {
  from { opacity: 0; transform: translateX(30px); }
  to   { opacity: 1; transform: translateX(0); }
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ===================== RESPONSIVE ===================== */
@media (max-width: 600px) {
  .login-card { padding: 36px 24px; }
  .topbar { padding: 12px 16px; }
  .topbar-brand { font-size: 1.15rem; }
  .logout-btn-text span:last-child { display: none; }
  .photo-grid { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
  .upload-card { padding: 24px 18px; }
  .modal-card { padding: 30px 22px; }
  #gallery-page { padding: 80px 14px 40px; }
}
</style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<nav class="topbar" id="topbar" style="display:none">
  <div class="topbar-brand"><span>🤍</span> Blessed Frames</div>
  <div class="topbar-actions">
    <button class="icon-btn" id="qr-btn" title="Share QR Code">📱</button>
    <button class="icon-btn" id="theme-btn" title="Toggle theme">🌙</button>
    <button class="logout-btn-text" id="logout-btn" title="Logout">
      <span>🚪</span><span>Logout</span>
    </button>
  </div>
</nav>

<!-- ===== LOGIN PAGE ===== -->
<div class="page" id="login-page">
  <div class="login-card">
    <div class="login-icon">🤍</div>
    <h1>Blessed<br><em>Frames</em></h1>
    <p>Our special moments, shared with love.<br>Enter the password to view &amp; add to our gallery.</p>
    <div class="divider">enter password</div>
    <div class="input-wrap">
      <input type="password" id="pwd-input" placeholder="Gallery password…" autocomplete="current-password" />
      <button class="eye-btn" id="eye-btn" type="button">👁</button>
    </div>
    <button class="btn-primary" id="login-btn">Enter Gallery →</button>
    <div class="error-msg" id="login-error"></div>
    <div class="login-admin-link">Admin? <a href="admin_login.php">Go to Admin Panel →</a></div>
  </div>
</div>

<!-- ===== GALLERY PAGE ===== -->
<div class="page" id="gallery-page">
  <div style="width:min(1200px,100%); display:contents">

    <!-- Header -->
    <div class="gallery-header">
      <h2>Forever & <em>Always</em></h2>
      <p id="gallery-subtitle">Capturing every magical moment</p>
    </div>

    <!-- Stats bar -->
    <div class="stats-bar">
      <div class="stat-pill"><strong id="photo-count">0</strong> photos</div>
      <div class="stat-pill"><div class="live-dot"></div> Live updates on</div>
      <div class="stat-pill">🔒 Password protected</div>
    </div>

    <!-- Search -->
    <div class="search-wrap">
      <span>🔍</span>
      <input type="text" id="search-input" placeholder="Search by date… e.g. May 09" />
    </div>

    <!-- Upload card -->
    <div class="upload-card" id="upload-zone">
      <div class="upload-icon">📷</div>
      <h3>Share Your Memories</h3>
      <p>Drag &amp; drop photos here, or click to browse<br>Auto-compressed · Supports JPG, PNG, WEBP · Max 10 MB each</p>
      <input type="file" id="file-input" accept="image/*" multiple style="display:none" />
      <div class="preview-grid" id="preview-grid"></div>
      <div class="compress-info" id="compress-info"></div>
      <div class="progress-wrap" id="progress-wrap">
        <div class="progress-bar" id="progress-bar"></div>
      </div>
      <div class="upload-status" id="upload-status"></div>
      <button class="btn-primary" id="upload-btn" style="max-width:220px; margin-top:10px; display:none">📤 Upload Photos</button>
    </div>

    <!-- Photo grid -->
    <div class="photo-grid" id="photo-grid">
      <div style="grid-column:1/-1; text-align:center; padding:40px 0;">
        <div class="spinner"></div>
      </div>
    </div>

    <!-- Pagination -->
    <div class="pagination" id="pagination" style="display:none"></div>

  </div>
</div>

<!-- ===== LIGHTBOX ===== -->
<div class="lightbox" id="lightbox">
  <button class="lightbox-close" id="lb-close">✕</button>
  <img id="lb-img" src="" alt="Photo" />
  <a class="photo-btn lightbox-download" id="lb-download" download>⬇ Download</a>
</div>

<!-- ===== QR MODAL ===== -->
<div class="modal-overlay" id="qr-modal">
  <div class="modal-card">
    <h3>Share <em>Blessed Frames</em></h3>
    <p>Scan this QR code to open the Blessed Frames gallery on any device. Guests will need the password to enter.</p>
    <div id="qrcode"></div>
    <div class="qr-url" id="qr-url-display"></div>
    <button class="btn-outline" id="qr-close">Close</button>
  </div>
</div>

<!-- ===== TOAST CONTAINER ===== -->
<div class="toast-container" id="toasts"></div>

<!-- ===== SCRIPT ===== -->
<script>
/* ===================== STATE ===================== */
const state = {
  authenticated: <?= $authenticated ? 'true' : 'false' ?>,
  allPhotos: [],       // all loaded photos for filtering
  displayedPhotos: [], // currently shown (filtered)
  maxId: 0,
  pollInterval: null,
  pendingFiles: [],
  compressedFiles: [],
  darkMode: localStorage.getItem('theme') === 'dark',
  qrGenerated: false,
  currentPage: 1,
  pageSize: 30,
};

/* ===================== DOM REFS ===================== */
const $ = id => document.getElementById(id);
const loginPage   = $('login-page');
const galleryPage = $('gallery-page');
const topbar      = $('topbar');
const photoGrid   = $('photo-grid');
const photoCount  = $('photo-count');

/* ===================== THEME ===================== */
function applyTheme(dark) {
  document.documentElement.dataset.theme = dark ? 'dark' : 'light';
  $('theme-btn').textContent = dark ? '☀️' : '🌙';
}
applyTheme(state.darkMode);
$('theme-btn').addEventListener('click', () => {
  state.darkMode = !state.darkMode;
  localStorage.setItem('theme', state.darkMode ? 'dark' : 'light');
  applyTheme(state.darkMode);
});

/* ===================== TOAST ===================== */
function toast(msg, type = 'success') {
  const icons = { success: '✅', error: '❌', info: 'ℹ️' };
  const el = document.createElement('div');
  el.className = `toast ${type}`;
  el.innerHTML = `<span class="toast-icon">${icons[type]||'ℹ️'}</span><span>${msg}</span>`;
  $('toasts').appendChild(el);
  setTimeout(() => {
    el.classList.add('hiding');
    setTimeout(() => el.remove(), 350);
  }, 3500);
}

/* ===================== AUTH ===================== */
function showGallery() {
  loginPage.style.display = 'none';
  galleryPage.classList.add('active');
  topbar.style.display = 'flex';
  loadPhotos();
  startPolling();
  generateQR();
}
function showLogin() {
  loginPage.style.display = 'flex';
  galleryPage.classList.remove('active');
  topbar.style.display = 'none';
  stopPolling();
}
if (state.authenticated) showGallery();

/* Login form */
const pwdInput = $('pwd-input');
const loginBtn = $('login-btn');
const loginErr = $('login-error');
const eyeBtn   = $('eye-btn');

eyeBtn.addEventListener('click', () => {
  const isText = pwdInput.type === 'text';
  pwdInput.type = isText ? 'password' : 'text';
  eyeBtn.textContent = isText ? '👁' : '🙈';
});

async function doLogin() {
  const pwd = pwdInput.value.trim();
  if (!pwd) { showError('Please enter the password.'); return; }
  loginBtn.disabled = true;
  loginBtn.textContent = 'Checking…';
  try {
    const res  = await fetch('login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ password: pwd }),
    });
    const data = await res.json();
    if (data.success) {
      state.authenticated = true;
      showGallery();
    } else {
      showError(data.error || 'Incorrect password.');
      pwdInput.value = '';
    }
  } catch {
    showError('Network error. Please try again.');
  } finally {
    loginBtn.disabled = false;
    loginBtn.textContent = 'Enter Gallery →';
  }
}
function showError(msg) {
  loginErr.textContent = msg;
  loginErr.classList.add('show');
  setTimeout(() => loginErr.classList.remove('show'), 4000);
}
loginBtn.addEventListener('click', doLogin);
pwdInput.addEventListener('keydown', e => { if (e.key === 'Enter') doLogin(); });

/* Logout */
$('logout-btn').addEventListener('click', async () => {
  await fetch('logout.php');
  state.authenticated = false;
  showLogin();
  toast('You have been logged out.', 'info');
});

/* ===================== IMAGE COMPRESSION ===================== */
const MAX_WIDTH  = 1920;
const JPEG_QUALITY = 0.72;

function compressImage(file) {
  return new Promise((resolve) => {
    // Only compress JPEG / PNG / WEBP
    if (!['image/jpeg','image/png','image/webp'].includes(file.type)) {
      resolve(file);
      return;
    }
    const reader = new FileReader();
    reader.onload = e => {
      const img = new Image();
      img.onload = () => {
        let { width, height } = img;
        if (width > MAX_WIDTH) {
          height = Math.round(height * MAX_WIDTH / width);
          width = MAX_WIDTH;
        }
        const canvas = document.createElement('canvas');
        canvas.width  = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, width, height);

        const outputType = file.type === 'image/png' ? 'image/jpeg' : file.type;
        canvas.toBlob(blob => {
          if (!blob || blob.size >= file.size) {
            resolve(file); // compression didn't help, keep original
            return;
          }
          const ext = outputType === 'image/webp' ? 'webp' : 'jpg';
          const compressedName = file.name.replace(/\.[^.]+$/, `.${ext}`);
          const compressedFile = new File([blob], compressedName, { type: outputType });
          compressedFile._originalSize = file.size;
          resolve(compressedFile);
        }, outputType, JPEG_QUALITY);
      };
      img.src = e.target.result;
    };
    reader.readAsDataURL(file);
  });
}

function formatBytes(b) {
  if (b < 1024) return b + ' B';
  if (b < 1024*1024) return (b/1024).toFixed(1) + ' KB';
  return (b/(1024*1024)).toFixed(2) + ' MB';
}

/* ===================== UPLOAD ===================== */
const uploadZone   = $('upload-zone');
const fileInput    = $('file-input');
const previewGrid  = $('preview-grid');
const uploadBtn    = $('upload-btn');
const progressWrap = $('progress-wrap');
const progressBar  = $('progress-bar');
const uploadStatus = $('upload-status');
const compressInfo = $('compress-info');

uploadZone.addEventListener('click', e => {
  if (e.target === uploadBtn || uploadBtn.contains(e.target)) return;
  if (e.target.classList.contains('rm')) return;
  fileInput.click();
});
['dragover','dragenter'].forEach(ev =>
  uploadZone.addEventListener(ev, e => { e.preventDefault(); uploadZone.classList.add('drag-over'); })
);
['dragleave','drop'].forEach(ev =>
  uploadZone.addEventListener(ev, e => { e.preventDefault(); uploadZone.classList.remove('drag-over'); })
);
uploadZone.addEventListener('drop', e => addFiles(e.dataTransfer.files));
fileInput.addEventListener('change', e => addFiles(e.target.files));

async function addFiles(files) {
  const arr = [...files];
  for (const file of arr) {
    if (!file.type.startsWith('image/')) {
      toast(`"${file.name}" is not an image.`, 'error'); continue;
    }
    if (file.size > 10 * 1024 * 1024) {
      toast(`"${file.name}" exceeds 10 MB.`, 'error'); continue;
    }
    // Show placeholder thumb while compressing
    const idx = state.pendingFiles.length;
    state.pendingFiles.push(null); // placeholder
    state.compressedFiles.push(null);

    const thumb = document.createElement('div');
    thumb.className = 'preview-thumb';
    thumb.dataset.idx = idx;
    thumb.innerHTML = `<div style="width:100%;height:100%;background:var(--cream-dark);display:flex;align-items:center;justify-content:center;font-size:1.4rem;">⏳</div>
      <button class="rm" title="Remove">✕</button>`;
    thumb.querySelector('.rm').addEventListener('click', ev => {
      ev.stopPropagation();
      const i = +thumb.dataset.idx;
      state.pendingFiles.splice(i, 1);
      state.compressedFiles.splice(i, 1);
      thumb.remove();
      updatePreviewIndices();
      if (!state.pendingFiles.length) { uploadBtn.style.display = 'none'; compressInfo.classList.remove('show'); }
      else updateCompressInfo();
    });
    previewGrid.appendChild(thumb);

    // Compress
    const compressed = await compressImage(file);
    state.pendingFiles[idx]     = compressed;
    state.compressedFiles[idx]  = compressed;

    // Show preview image
    const reader = new FileReader();
    reader.onload = ev => {
      thumb.querySelector('div').remove();
      const img = document.createElement('img');
      img.src = ev.target.result; img.alt = '';
      thumb.insertBefore(img, thumb.querySelector('.rm'));
    };
    reader.readAsDataURL(compressed);
  }
  if (state.pendingFiles.filter(Boolean).length) {
    uploadBtn.style.display = 'inline-flex';
    updateCompressInfo();
  }
  fileInput.value = '';
}

function updateCompressInfo() {
  const origTotal = state.pendingFiles.reduce((s, f) => s + (f?._originalSize || f?.size || 0), 0);
  const compTotal = state.pendingFiles.reduce((s, f) => s + (f?.size || 0), 0);
  if (!compTotal) return;
  compressInfo.innerHTML = '';
  compressInfo.classList.add('show');
  const savings = origTotal - compTotal;
  const pct = origTotal ? Math.round(savings / origTotal * 100) : 0;
  if (pct > 0) {
    compressInfo.innerHTML = `
      <span class="compress-pill">Original: ${formatBytes(origTotal)}</span>
      <span class="compress-pill">Compressed: ${formatBytes(compTotal)}</span>
      <span class="compress-pill">Saved ${pct}% 🎉</span>`;
  } else {
    compressInfo.innerHTML = `<span class="compress-pill warn">Already optimized — ${formatBytes(compTotal)}</span>`;
  }
}

function updatePreviewIndices() {
  [...previewGrid.querySelectorAll('.preview-thumb')].forEach((el, i) => { el.dataset.idx = i; });
  updateCompressInfo();
}

uploadBtn.addEventListener('click', async e => {
  e.stopPropagation();
  const files = state.pendingFiles.filter(Boolean);
  if (!files.length) return;
  uploadBtn.disabled = true;
  progressWrap.classList.add('show');
  let uploaded = 0, failed = 0;
  const total = files.length;

  for (let i = 0; i < total; i++) {
    const file = files[i];
    uploadStatus.textContent = `Uploading ${i + 1} of ${total}…`;
    progressBar.style.width = Math.round((i / total) * 100) + '%';
    const fd = new FormData();
    fd.append('photo', file);
    try {
      const res  = await fetch('upload.php', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.success) { uploaded++; addPhotoToGrid(data, true); }
      else { failed++; toast(`"${file.name}": ${data.error}`, 'error'); }
    } catch {
      failed++;
      toast(`Failed to upload "${file.name}".`, 'error');
    }
  }

  progressBar.style.width = '100%';
  uploadStatus.textContent = `Done! ${uploaded} uploaded${failed ? `, ${failed} failed` : ''}.`;
  if (uploaded) toast(`${uploaded} photo${uploaded > 1 ? 's' : ''} uploaded! 🎉`, 'success');
  setTimeout(() => {
    progressWrap.classList.remove('show');
    progressBar.style.width = '0%';
    uploadStatus.textContent = '';
    previewGrid.innerHTML = '';
    uploadBtn.style.display = 'none';
    uploadBtn.disabled = false;
    compressInfo.classList.remove('show');
    state.pendingFiles = [];
    state.compressedFiles = [];
  }, 2000);
});

/* ===================== GALLERY / PAGINATION ===================== */
async function loadPhotos() {
  try {
    const res  = await fetch('fetch_images.php');
    const data = await res.json();
    if (!data.success) return;
    state.allPhotos = data.photos || [];
    state.maxId = data.max_id || 0;
    state.currentPage = 1;
    renderPage();
  } catch {
    photoGrid.innerHTML = `<div class="empty-state"><p>Could not load photos. Check your server.</p></div>`;
  }
}

function filterPhotos() {
  const q = ($('search-input').value || '').toLowerCase().trim();
  if (!q) return state.allPhotos;
  return state.allPhotos.filter(p => {
    const d = new Date(p.uploaded_at || 0).toLocaleDateString(undefined, { month: 'long', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    return d.toLowerCase().includes(q) || (p.filename||'').toLowerCase().includes(q);
  });
}

function renderPage() {
  const filtered = filterPhotos();
  state.displayedPhotos = filtered;
  const total   = filtered.length;
  const pages   = Math.ceil(total / state.pageSize) || 1;
  const start   = (state.currentPage - 1) * state.pageSize;
  const end     = Math.min(start + state.pageSize, total);
  const slice   = filtered.slice(start, end);

  photoGrid.innerHTML = '';
  if (!slice.length) {
    photoGrid.innerHTML = `<div class="empty-state"><p>${state.allPhotos.length ? 'No photos match your search.' : 'No photos yet — be the first to share a memory! 📸'}</p></div>`;
  } else {
    slice.forEach(p => addPhotoToGrid(p, false));
  }
  updateCount(total);
  renderPagination(pages);
}

function renderPagination(pages) {
  const pg = $('pagination');
  if (pages <= 1) { pg.style.display = 'none'; return; }
  pg.style.display = 'flex';
  pg.innerHTML = '';

  const prev = document.createElement('button');
  prev.className = 'page-btn'; prev.textContent = '‹';
  prev.disabled = state.currentPage === 1;
  prev.addEventListener('click', () => { state.currentPage--; renderPage(); window.scrollTo({top: 200, behavior:'smooth'}); });
  pg.appendChild(prev);

  for (let i = 1; i <= pages; i++) {
    if (pages > 7 && Math.abs(i - state.currentPage) > 2 && i !== 1 && i !== pages) {
      if (i === 2 || i === pages - 1) { const dots = document.createElement('span'); dots.textContent = '…'; dots.style.padding='0 4px'; pg.appendChild(dots); }
      continue;
    }
    const btn = document.createElement('button');
    btn.className = 'page-btn' + (i === state.currentPage ? ' active' : '');
    btn.textContent = i;
    btn.addEventListener('click', () => { state.currentPage = i; renderPage(); window.scrollTo({top: 200, behavior:'smooth'}); });
    pg.appendChild(btn);
  }

  const next = document.createElement('button');
  next.className = 'page-btn'; next.textContent = '›';
  next.disabled = state.currentPage === pages;
  next.addEventListener('click', () => { state.currentPage++; renderPage(); window.scrollTo({top: 200, behavior:'smooth'}); });
  pg.appendChild(next);
}

$('search-input').addEventListener('input', () => {
  state.currentPage = 1;
  renderPage();
});

function addPhotoToGrid(photo, isNew) {
  // If new photo arrives from polling, prepend to allPhotos
  if (isNew && photo.id) {
    const exists = state.allPhotos.find(p => p.id === photo.id);
    if (!exists) {
      state.allPhotos.unshift(photo);
      state.maxId = Math.max(state.maxId, photo.id);
    }
    // Add card directly to top of current view for instant feedback
    injectPhotoCard(photo, true);
    updateCount(state.allPhotos.length);
    return;
  }
  injectPhotoCard(photo, false);
}

function injectPhotoCard(photo, isNew) {
  const date = new Date(photo.uploaded_at || Date.now()).toLocaleDateString(undefined, { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
  const item = document.createElement('div');
  item.className = 'photo-item';
  item.dataset.id = photo.id;
  item.innerHTML = `
    ${isNew ? '<div class="new-badge">New</div>' : ''}
    <img src="${photo.url}" alt="Wedding photo" loading="lazy" />
    <div class="photo-overlay">
      <div class="photo-date">${date}</div>
      <div class="photo-actions">
        <button class="photo-btn lb-open" data-src="${photo.url}">🔍 View</button>
        <a class="photo-btn" href="${photo.url}" download>⬇ Save</a>
      </div>
    </div>`;
  item.querySelector('.lb-open').addEventListener('click', e => { e.stopPropagation(); openLightbox(photo.url); });
  item.addEventListener('click', () => openLightbox(photo.url));
  if (isNew) {
    // Remove empty state if present
    const empty = photoGrid.querySelector('.empty-state');
    if (empty) photoGrid.innerHTML = '';
    photoGrid.insertBefore(item, photoGrid.firstChild);
    setTimeout(() => item.querySelector('.new-badge')?.remove(), 4000);
  } else {
    photoGrid.appendChild(item);
  }
}

function updateCount(n) {
  photoCount.textContent = n;
  $('gallery-subtitle').textContent =
    n === 0 ? 'Capturing every magical moment' :
    n === 1 ? 'One beautiful memory shared' :
    `${n} beautiful memories shared`;
}

/* ===================== LIVE POLLING ===================== */
function startPolling() {
  stopPolling();
  state.pollInterval = setInterval(async () => {
    try {
      const res  = await fetch(`fetch_images.php?since=${state.maxId}`);
      const data = await res.json();
      if (data.success && data.photos.length) {
        data.photos.forEach(p => addPhotoToGrid(p, true));
        toast(`${data.photos.length} new photo${data.photos.length > 1 ? 's' : ''} added! 📸`, 'info');
      }
    } catch {}
  }, 5000);
}
function stopPolling() {
  clearInterval(state.pollInterval);
  state.pollInterval = null;
}

/* ===================== LIGHTBOX ===================== */
function openLightbox(src) {
  $('lb-img').src = src;
  $('lb-download').href = src;
  $('lightbox').classList.add('active');
  document.body.style.overflow = 'hidden';
}
$('lb-close').addEventListener('click', closeLightbox);
$('lightbox').addEventListener('click', e => { if (e.target === $('lightbox')) closeLightbox(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
function closeLightbox() {
  $('lightbox').classList.remove('active');
  document.body.style.overflow = '';
}

/* ===================== QR CODE ===================== */
function generateQR() {
  if (state.qrGenerated) return;
  const url = window.location.href.split('?')[0].split('#')[0];
  $('qr-url-display').textContent = url;
  try {
    new QRCode($('qrcode'), {
      text: url, width: 200, height: 200,
      colorDark: '#2c2018', colorLight: '#fdf8f2',
      correctLevel: QRCode.CorrectLevel.H,
    });
    state.qrGenerated = true;
  } catch {}
}
$('qr-btn').addEventListener('click', () => { $('qr-modal').classList.add('active'); generateQR(); });
$('qr-close').addEventListener('click', () => $('qr-modal').classList.remove('active'));
$('qr-modal').addEventListener('click', e => { if (e.target === $('qr-modal')) $('qr-modal').classList.remove('active'); });
</script>
</body>
</html>
