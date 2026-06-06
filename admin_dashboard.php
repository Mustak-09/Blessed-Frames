<?php
// admin_dashboard.php — Blessed Frames | Admin Dashboard
session_start();

if (empty($_SESSION['admin_authenticated'])) {
    header('Location: admin_login.php');
    exit;
}

require_once 'db.php';

// Fetch stats
try {
    $db = getDB();
    $totalPhotos   = $db->query('SELECT COUNT(*) FROM photos')->fetchColumn();
    $totalSize     = $db->query('SELECT COALESCE(SUM(filesize),0) FROM photos')->fetchColumn();
    $latestUpload  = $db->query('SELECT uploaded_at FROM photos ORDER BY id DESC LIMIT 1')->fetchColumn();
    $todayCount    = $db->query("SELECT COUNT(*) FROM photos WHERE DATE(uploaded_at) = CURDATE()")->fetchColumn();
} catch (PDOException $e) {
    $totalPhotos  = 0;
    $totalSize    = 0;
    $latestUpload = null;
    $todayCount   = 0;
}

function humanSize($bytes) {
    if ($bytes < 1024)       return $bytes . ' B';
    if ($bytes < 1048576)    return round($bytes/1024, 1) . ' KB';
    return round($bytes/1048576, 2) . ' MB';
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Dashboard — Blessed Frames</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
<style>
:root {
  --gold: #c9a96e; --gold-dark: #9e7a45; --gold-light: #e8d5b0;
  --cream: #fdf8f2; --cream-dark: #f5ede0;
  --text: #2c2018; --text-mid: #6b5744; --text-soft: #a08060;
  --white: #ffffff; --shadow: rgba(44,32,24,0.12);
  --admin: #6c5ce7; --admin-dark: #5a4dd1; --admin-light: rgba(108,92,231,0.1);
  --danger: #e74c3c; --danger-light: rgba(231,76,60,0.1);
  --success: #27ae60; --success-light: rgba(39,174,96,0.1);
  --font-head: 'Cormorant Garamond', Georgia, serif;
  --font-body: 'DM Sans', system-ui, sans-serif;
  --transition: 0.3s cubic-bezier(0.4,0,0.2,1);
}
[data-theme="dark"] {
  --cream: #1a1410; --cream-dark: #241e17;
  --text: #f0e8d8; --text-mid: #c4a882; --text-soft: #8a7060;
  --white: #2a221a; --shadow: rgba(0,0,0,0.4);
  --admin-light: rgba(108,92,231,0.15);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  font-family: var(--font-body);
  background: var(--cream); color: var(--text);
  min-height: 100vh;
  transition: background var(--transition), color var(--transition);
}
body::before {
  content: ''; position: fixed; inset: 0; pointer-events: none;
  background-image:
    radial-gradient(circle at 10% 10%, rgba(108,92,231,0.05) 0%, transparent 50%),
    radial-gradient(circle at 90% 90%, rgba(201,169,110,0.05) 0%, transparent 50%);
}

/* ===== TOP BAR ===== */
.topbar {
  position: fixed; top: 0; left: 0; right: 0; z-index: 100;
  display: flex; align-items: center; justify-content: space-between;
  padding: 14px 28px;
  background: rgba(253,248,242,0.88); backdrop-filter: blur(16px);
  border-bottom: 1px solid rgba(108,92,231,0.15);
  transition: background var(--transition);
}
[data-theme="dark"] .topbar { background: rgba(26,20,16,0.88); }
.topbar-brand {
  font-family: var(--font-head); font-size: 1.3rem;
  font-style: italic; color: var(--gold);
  display: flex; align-items: center; gap: 8px;
}
.topbar-brand .admin-tag {
  font-family: var(--font-body); font-size: 0.7rem; font-style: normal;
  font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase;
  background: var(--admin-light); color: var(--admin);
  border: 1px solid rgba(108,92,231,0.2);
  padding: 2px 8px; border-radius: 99px;
}
.topbar-actions { display: flex; gap: 8px; align-items: center; }
.btn-sm {
  padding: 7px 14px; border-radius: 8px; font-size: 0.8rem;
  font-family: var(--font-body); cursor: pointer;
  display: flex; align-items: center; gap: 5px;
  transition: all var(--transition); border: 1.5px solid transparent;
}
.btn-sm.outline {
  border-color: rgba(201,169,110,0.4); background: none; color: var(--text-mid);
}
.btn-sm.outline:hover { border-color: var(--gold); color: var(--gold); background: rgba(201,169,110,0.06); }
.btn-sm.danger { background: var(--danger); color: #fff; border-color: var(--danger); }
.btn-sm.danger:hover { background: #c0392b; }
.icon-btn {
  background: none; border: none; width: 36px; height: 36px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; color: var(--text-mid); font-size: 1rem;
  transition: background var(--transition), color var(--transition);
}
.icon-btn:hover { background: var(--cream-dark); color: var(--gold); }

/* ===== MAIN ===== */
main {
  max-width: 1280px; margin: 0 auto;
  padding: 96px 24px 60px;
  position: relative; z-index: 1;
}
.page-header {
  margin-bottom: 32px;
  animation: fadeUp 0.5s ease both;
}
.page-header h1 {
  font-family: var(--font-head); font-size: clamp(1.8rem, 4vw, 2.8rem);
  font-weight: 300;
}
.page-header h1 em { font-style: italic; color: var(--gold); }
.page-header p { color: var(--text-soft); margin-top: 4px; font-size: 0.9rem; }

/* ===== STATS GRID ===== */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 16px; margin-bottom: 32px;
  animation: fadeUp 0.5s ease 0.05s both;
}
.stat-card {
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.15);
  border-radius: 16px; padding: 20px 22px;
  box-shadow: 0 2px 12px var(--shadow);
  transition: transform var(--transition), box-shadow var(--transition);
}
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 24px var(--shadow); }
.stat-card .stat-icon { font-size: 1.8rem; margin-bottom: 8px; }
.stat-card .stat-val {
  font-family: var(--font-head); font-size: 2.2rem;
  font-weight: 400; color: var(--gold); line-height: 1;
}
.stat-card .stat-label { font-size: 0.78rem; color: var(--text-soft); margin-top: 4px; }
.stat-card.admin-accent { border-color: rgba(108,92,231,0.2); }
.stat-card.admin-accent .stat-val { color: var(--admin); }

/* ===== CONTROLS ===== */
.controls {
  display: flex; gap: 12px; align-items: center;
  margin-bottom: 20px; flex-wrap: wrap;
  animation: fadeUp 0.5s ease 0.1s both;
}
.search-wrap {
  flex: 1; min-width: 200px;
  display: flex; align-items: center; gap: 8px;
  background: var(--white);
  border: 1.5px solid rgba(201,169,110,0.25); border-radius: 99px;
  padding: 8px 18px;
  transition: border-color var(--transition), box-shadow var(--transition);
}
.search-wrap:focus-within {
  border-color: var(--admin);
  box-shadow: 0 0 0 3px rgba(108,92,231,0.1);
}
.search-wrap input {
  border: none; background: none; outline: none;
  font-family: var(--font-body); font-size: 0.875rem; color: var(--text); flex: 1;
}
.search-wrap input::placeholder { color: var(--text-soft); }
.count-badge {
  background: var(--admin-light); color: var(--admin);
  border: 1px solid rgba(108,92,231,0.2);
  border-radius: 99px; padding: 4px 14px; font-size: 0.78rem; font-weight: 500;
  white-space: nowrap;
}

/* ===== PHOTO TABLE ===== */
.table-wrap {
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.15);
  border-radius: 18px; overflow: hidden;
  box-shadow: 0 2px 16px var(--shadow);
  animation: fadeUp 0.5s ease 0.15s both;
  overflow-x: auto;
}
table { width: 100%; border-collapse: collapse; min-width: 640px; }
thead th {
  background: var(--cream-dark); padding: 13px 16px;
  font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase;
  color: var(--text-soft); text-align: left;
  border-bottom: 1px solid rgba(201,169,110,0.15);
}
tbody tr {
  border-bottom: 1px solid rgba(201,169,110,0.08);
  transition: background var(--transition);
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: rgba(201,169,110,0.04); }
td { padding: 12px 16px; font-size: 0.875rem; vertical-align: middle; }
.thumb-cell img {
  width: 56px; height: 56px; object-fit: cover;
  border-radius: 8px;
  border: 2px solid rgba(201,169,110,0.2);
  cursor: pointer;
  transition: transform var(--transition), box-shadow var(--transition);
}
.thumb-cell img:hover { transform: scale(1.06); box-shadow: 0 4px 16px var(--shadow); }
.filename { color: var(--text-mid); font-size: 0.78rem; word-break: break-all; max-width: 220px; }
.filesize-badge {
  background: var(--cream-dark); border-radius: 6px;
  padding: 3px 8px; font-size: 0.72rem; color: var(--text-soft); display: inline-block;
}
.date-cell { color: var(--text-soft); font-size: 0.78rem; white-space: nowrap; }
.del-btn {
  background: var(--danger-light); border: 1px solid rgba(231,76,60,0.2);
  color: var(--danger); border-radius: 8px;
  padding: 6px 12px; font-size: 0.78rem; cursor: pointer;
  display: flex; align-items: center; gap: 5px; white-space: nowrap;
  transition: all var(--transition);
}
.del-btn:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

/* ===== EMPTY STATE ===== */
.empty-row td {
  text-align: center; padding: 60px 20px;
  color: var(--text-soft); font-size: 0.9rem;
}

/* ===== PAGINATION ===== */
.pagination {
  display: flex; gap: 8px; align-items: center;
  justify-content: center; margin-top: 24px; flex-wrap: wrap;
}
.page-btn {
  min-width: 36px; height: 36px; padding: 0 10px;
  border: 1.5px solid rgba(108,92,231,0.2); border-radius: 8px;
  background: var(--white); color: var(--text-mid);
  font-size: 0.875rem; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: all var(--transition);
}
.page-btn:hover, .page-btn.active { background: var(--admin); color: #fff; border-color: var(--admin); }
.page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

/* ===== CONFIRM MODAL ===== */
.modal-overlay {
  position: fixed; inset: 0; z-index: 200;
  background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);
  display: none; align-items: center; justify-content: center;
}
.modal-overlay.active { display: flex; }
.modal-card {
  background: var(--white); border-radius: 20px;
  padding: 36px 32px; width: min(420px, 90vw);
  text-align: center; box-shadow: 0 20px 60px var(--shadow);
  animation: zoomIn 0.25s ease;
}
.modal-card .modal-icon { font-size: 3rem; margin-bottom: 12px; }
.modal-card h3 { font-family: var(--font-head); font-size: 1.6rem; font-weight: 400; margin-bottom: 8px; }
.modal-card p { color: var(--text-soft); font-size: 0.875rem; line-height: 1.6; margin-bottom: 24px; }
.modal-actions { display: flex; gap: 12px; justify-content: center; }
.modal-thumb {
  width: 80px; height: 80px; object-fit: cover;
  border-radius: 10px; margin: 0 auto 16px;
  border: 2px solid rgba(201,169,110,0.2);
  display: block;
}

/* ===== LIGHTBOX ===== */
.lightbox {
  position: fixed; inset: 0; z-index: 300;
  background: rgba(0,0,0,0.92);
  display: none; align-items: center; justify-content: center;
  padding: 20px;
}
.lightbox.active { display: flex; }
.lightbox img { max-width: 90vw; max-height: 90vh; border-radius: 10px; object-fit: contain; animation: zoomIn 0.25s ease; }
.lightbox-close {
  position: absolute; top: 20px; right: 24px;
  background: rgba(255,255,255,0.15); border: none; color: #fff;
  width: 40px; height: 40px; border-radius: 50%; cursor: pointer;
  font-size: 1.2rem; display: flex; align-items: center; justify-content: center;
  backdrop-filter: blur(6px); transition: background var(--transition);
}
.lightbox-close:hover { background: rgba(255,255,255,0.3); }

/* ===== TOAST ===== */
.toast-container {
  position: fixed; bottom: 28px; right: 24px; z-index: 400;
  display: flex; flex-direction: column; gap: 10px;
}
.toast {
  background: var(--white); border-radius: 12px;
  padding: 12px 18px; box-shadow: 0 6px 28px var(--shadow);
  display: flex; align-items: center; gap: 10px;
  font-size: 0.875rem; color: var(--text);
  min-width: 240px; max-width: 340px;
  border-left: 3px solid var(--gold);
  animation: slideInRight 0.35s ease;
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.toast.success { border-color: var(--success); }
.toast.error   { border-color: var(--danger); }
.toast.hiding  { opacity: 0; transform: translateX(20px); }

/* ===== ANIMATIONS ===== */
@keyframes fadeUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
@keyframes zoomIn { from { opacity:0; transform:scale(0.92); } to { opacity:1; transform:scale(1); } }
@keyframes slideInRight { from { opacity:0; transform:translateX(30px); } to { opacity:1; transform:translateX(0); } }

/* ===== RESPONSIVE ===== */
@media (max-width: 600px) {
  .topbar { padding: 12px 14px; }
  main { padding: 80px 14px 40px; }
  .stats-grid { grid-template-columns: 1fr 1fr; }
}
</style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<nav class="topbar">
  <div class="topbar-brand">
    <span>🤍</span> Blessed Frames
    <span class="admin-tag">🛡️ Admin</span>
  </div>
  <div class="topbar-actions">
    <button class="icon-btn" id="theme-btn" title="Toggle theme">🌙</button>
    <a href="index.php" class="btn-sm outline">← Gallery</a>
    <a href="admin_logout.php" class="btn-sm danger">🕊️ Logout</a>
  </div>
</nav>

<!-- ===== MAIN ===== -->
<main>
  <div class="page-header">
    <h1>Admin <em>Dashboard</em></h1>
    <p>Manage all uploaded photos for Blessed Frames gallery.</p>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">🖼️</div>
      <div class="stat-val"><?= number_format($totalPhotos) ?></div>
      <div class="stat-label">Total Photos</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📅</div>
      <div class="stat-val"><?= number_format($todayCount) ?></div>
      <div class="stat-label">Uploaded Today</div>
    </div>
    <div class="stat-card admin-accent">
      <div class="stat-icon">💾</div>
      <div class="stat-val"><?= humanSize($totalSize) ?></div>
      <div class="stat-label">Total Storage Used</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">🕐</div>
      <div class="stat-val" style="font-size:1.1rem; margin-top:6px;"><?= $latestUpload ? date('M d, g:i a', strtotime($latestUpload)) : '—' ?></div>
      <div class="stat-label">Last Upload</div>
    </div>
  </div>

  <!-- Controls -->
  <div class="controls">
    <div class="search-wrap">
      <span>🔍</span>
      <input type="text" id="search-input" placeholder="Search by filename or date…" />
    </div>
    <div class="count-badge" id="count-badge">Loading…</div>
  </div>

  <!-- Photo Table -->
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:76px">Photo</th>
          <th>Filename</th>
          <th>Size</th>
          <th>Uploaded At</th>
          <th style="width:100px">Action</th>
        </tr>
      </thead>
      <tbody id="photo-tbody">
        <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-soft);">Loading photos…</td></tr>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="pagination" id="pagination"></div>
</main>

<!-- ===== CONFIRM DELETE MODAL ===== -->
<div class="modal-overlay" id="confirm-modal">
  <div class="modal-card">
    <div class="modal-icon">🗑️</div>
    <img id="modal-thumb" class="modal-thumb" src="" alt="" />
    <h3>Delete Photo?</h3>
    <p>This will permanently remove the photo from the gallery and server storage. This action cannot be undone.</p>
    <div class="modal-actions">
      <button class="btn-sm outline" id="cancel-del" style="padding:10px 22px;">Cancel</button>
      <button class="btn-sm danger" id="confirm-del" style="padding:10px 22px;">🗑️ Delete</button>
    </div>
  </div>
</div>

<!-- ===== LIGHTBOX ===== -->
<div class="lightbox" id="lightbox">
  <button class="lightbox-close" id="lb-close">✕</button>
  <img id="lb-img" src="" alt="" />
</div>

<!-- ===== TOAST CONTAINER ===== -->
<div class="toast-container" id="toasts"></div>

<script>
const $ = id => document.getElementById(id);

/* ===== THEME ===== */
const darkMode = { val: localStorage.getItem('admin-theme') === 'dark' };
function applyTheme(d) {
  document.documentElement.dataset.theme = d ? 'dark' : 'light';
  $('theme-btn').textContent = d ? '☀️' : '🌙';
}
applyTheme(darkMode.val);
$('theme-btn').addEventListener('click', () => {
  darkMode.val = !darkMode.val;
  localStorage.setItem('admin-theme', darkMode.val ? 'dark' : 'light');
  applyTheme(darkMode.val);
});

/* ===== TOAST ===== */
function toast(msg, type = 'success') {
  const icons = { success: '✅', error: '❌', info: 'ℹ️' };
  const el = document.createElement('div');
  el.className = `toast ${type}`;
  el.innerHTML = `<span>${icons[type]||'ℹ️'}</span><span>${msg}</span>`;
  $('toasts').appendChild(el);
  setTimeout(() => { el.classList.add('hiding'); setTimeout(() => el.remove(), 350); }, 3500);
}

/* ===== LIGHTBOX ===== */
$('lb-close').addEventListener('click', () => { $('lightbox').classList.remove('active'); document.body.style.overflow = ''; });
$('lightbox').addEventListener('click', e => { if (e.target === $('lightbox')) { $('lightbox').classList.remove('active'); document.body.style.overflow = ''; } });

/* ===== STATE ===== */
const state = {
  photos: [],
  filtered: [],
  page: 1,
  pageSize: 20,
  deleteTarget: null,
};

/* ===== LOAD PHOTOS ===== */
async function loadPhotos() {
  try {
    const res  = await fetch('fetch_images.php');
    const data = await res.json();
    if (!data.success) { toast('Failed to load photos.', 'error'); return; }
    state.photos = data.photos || [];
    applyFilter();
  } catch {
    toast('Network error loading photos.', 'error');
  }
}

function applyFilter() {
  const q = ($('search-input').value || '').toLowerCase().trim();
  state.filtered = q
    ? state.photos.filter(p =>
        (p.filename||'').toLowerCase().includes(q) ||
        (p.uploaded_at||'').toLowerCase().includes(q))
    : [...state.photos];
  state.page = 1;
  renderTable();
}

$('search-input').addEventListener('input', applyFilter);

function humanSize(b) {
  b = +b;
  if (b < 1024) return b + ' B';
  if (b < 1048576) return (b/1024).toFixed(1) + ' KB';
  return (b/1048576).toFixed(2) + ' MB';
}

function renderTable() {
  const total  = state.filtered.length;
  const pages  = Math.ceil(total / state.pageSize) || 1;
  const start  = (state.page - 1) * state.pageSize;
  const slice  = state.filtered.slice(start, start + state.pageSize);

  $('count-badge').textContent = `${total} photo${total !== 1 ? 's' : ''}`;

  const tbody = $('photo-tbody');
  if (!slice.length) {
    tbody.innerHTML = `<tr class="empty-row"><td colspan="5">No photos found.</td></tr>`;
  } else {
    tbody.innerHTML = slice.map(p => {
      const date = new Date(p.uploaded_at || 0).toLocaleDateString(undefined, { year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' });
      return `<tr data-id="${p.id}">
        <td class="thumb-cell">
          <img src="${escHtml(p.url)}" alt="" data-src="${escHtml(p.url)}" class="lb-trigger" />
        </td>
        <td><div class="filename">${escHtml(p.filename)}</div></td>
        <td><span class="filesize-badge">${humanSize(p.filesize||0)}</span></td>
        <td class="date-cell">${date}</td>
        <td>
          <button class="del-btn" data-id="${p.id}" data-url="${escHtml(p.url)}" data-name="${escHtml(p.filename)}">
            🗑️ Delete
          </button>
        </td>
      </tr>`;
    }).join('');

    // Thumbnail click → lightbox
    tbody.querySelectorAll('.lb-trigger').forEach(img => {
      img.addEventListener('click', () => {
        $('lb-img').src = img.dataset.src;
        $('lightbox').classList.add('active');
        document.body.style.overflow = 'hidden';
      });
    });

    // Delete button click
    tbody.querySelectorAll('.del-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        state.deleteTarget = { id: btn.dataset.id, url: btn.dataset.url, name: btn.dataset.name };
        $('modal-thumb').src = btn.dataset.url;
        $('confirm-modal').classList.add('active');
      });
    });
  }

  renderPagination(pages);
}

function escHtml(str) {
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function renderPagination(pages) {
  const pg = $('pagination');
  if (pages <= 1) { pg.innerHTML = ''; return; }
  let html = '';
  const makePg = (i, label, cls = '') =>
    `<button class="page-btn ${cls}" data-p="${i}">${label}</button>`;
  html += makePg(state.page - 1, '‹', state.page === 1 ? 'disabled' : '');
  for (let i = 1; i <= pages; i++) {
    if (pages > 7 && Math.abs(i - state.page) > 2 && i !== 1 && i !== pages) {
      if (i === 2 || i === pages - 1) html += `<span style="padding:0 4px">…</span>`;
      continue;
    }
    html += makePg(i, i, i === state.page ? 'active' : '');
  }
  html += makePg(state.page + 1, '›', state.page === pages ? 'disabled' : '');
  pg.innerHTML = html;
  pg.querySelectorAll('.page-btn:not(.disabled)').forEach(btn => {
    btn.addEventListener('click', () => {
      const p = +btn.dataset.p;
      if (p < 1 || p > pages || btn.classList.contains('disabled')) return;
      state.page = p;
      renderTable();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });
}

/* ===== DELETE ===== */
$('cancel-del').addEventListener('click', () => { $('confirm-modal').classList.remove('active'); state.deleteTarget = null; });
$('confirm-modal').addEventListener('click', e => { if (e.target === $('confirm-modal')) { $('confirm-modal').classList.remove('active'); state.deleteTarget = null; } });

$('confirm-del').addEventListener('click', async () => {
  if (!state.deleteTarget) return;
  $('confirm-del').disabled = true;
  $('confirm-del').textContent = 'Deleting…';
  try {
    const res  = await fetch('delete_photo.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: state.deleteTarget.id }),
    });
    const data = await res.json();
    if (data.success) {
      state.photos = state.photos.filter(p => String(p.id) !== String(state.deleteTarget.id));
      applyFilter();
      toast('Photo deleted successfully! 🗑️', 'success');
    } else {
      toast(data.error || 'Delete failed.', 'error');
    }
  } catch {
    toast('Network error. Please try again.', 'error');
  } finally {
    $('confirm-del').disabled = false;
    $('confirm-del').textContent = '🗑️ Delete';
    $('confirm-modal').classList.remove('active');
    state.deleteTarget = null;
  }
});

/* ===== INIT ===== */
loadPhotos();
</script>
</body>
</html>
