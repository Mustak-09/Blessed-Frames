<?php
// admin_login.php — Blessed Frames | Admin Authentication
session_start();

// Already logged in as admin? Redirect to dashboard.
if (!empty($_SESSION['admin_authenticated'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password'] ?? '');
    if ($password === 'admin09') {
        session_regenerate_id(true);
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['admin_auth_time']     = time();
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $error = 'Incorrect admin password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Login — Blessed Frames</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
<style>
:root {
  --gold: #c9a96e; --gold-dark: #9e7a45; --gold-light: #e8d5b0;
  --cream: #fdf8f2; --cream-dark: #f5ede0;
  --text: #2c2018; --text-mid: #6b5744; --text-soft: #a08060;
  --white: #ffffff; --shadow: rgba(44,32,24,0.12);
  --font-head: 'Cormorant Garamond', Georgia, serif;
  --font-body: 'DM Sans', system-ui, sans-serif;
  --transition: 0.3s cubic-bezier(0.4,0,0.2,1);
  --admin-accent: #6c5ce7;
  --admin-accent-dark: #5a4dd1;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: var(--font-body);
  background: var(--cream);
  color: var(--text);
  min-height: 100vh;
  display: flex; align-items: center; justify-content: center;
}
body::before {
  content: '';
  position: fixed; inset: 0;
  background-image:
    radial-gradient(circle at 20% 20%, rgba(108,92,231,0.06) 0%, transparent 50%),
    radial-gradient(circle at 80% 80%, rgba(201,169,110,0.06) 0%, transparent 50%);
  pointer-events: none;
}
.card {
  background: var(--white);
  border: 1px solid rgba(108,92,231,0.2);
  border-radius: 24px;
  padding: 52px 48px;
  width: min(460px, 90vw);
  box-shadow: 0 8px 40px var(--shadow);
  text-align: center;
  animation: fadeUp 0.5s ease both;
  position: relative; z-index: 1;
}
.admin-badge {
  display: inline-flex; align-items: center; gap: 6px;
  background: rgba(108,92,231,0.1);
  border: 1px solid rgba(108,92,231,0.2);
  color: var(--admin-accent);
  font-size: 0.72rem; font-weight: 600;
  letter-spacing: 0.1em; text-transform: uppercase;
  padding: 4px 12px; border-radius: 99px;
  margin-bottom: 16px;
}
.card h1 {
  font-family: var(--font-head);
  font-size: 2.4rem; font-weight: 300; color: var(--text); line-height: 1.1;
}
.card h1 em { font-style: italic; color: var(--gold); }
.card p { color: var(--text-soft); font-size: 0.87rem; margin: 10px 0 28px; line-height: 1.6; }
.divider {
  display: flex; align-items: center; gap: 12px;
  margin: 20px 0; color: var(--text-soft);
  font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase;
}
.divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: rgba(108,92,231,0.15); }
.input-wrap { position: relative; margin-bottom: 16px; }
.input-wrap input {
  width: 100%; padding: 14px 18px;
  border: 1.5px solid rgba(108,92,231,0.2); border-radius: 12px;
  background: var(--cream); color: var(--text);
  font-family: var(--font-body); font-size: 1rem; outline: none;
  transition: border-color var(--transition), box-shadow var(--transition);
}
.input-wrap input:focus {
  border-color: var(--admin-accent);
  box-shadow: 0 0 0 3px rgba(108,92,231,0.12);
}
.input-wrap input::placeholder { color: var(--text-soft); }
.btn {
  width: 100%; padding: 14px 24px;
  background: linear-gradient(135deg, var(--admin-accent-dark), var(--admin-accent));
  color: #fff; border: none; border-radius: 12px;
  font-family: var(--font-body); font-size: 1rem; font-weight: 500;
  cursor: pointer; letter-spacing: 0.04em;
  transition: opacity var(--transition), transform var(--transition), box-shadow var(--transition);
  box-shadow: 0 4px 20px rgba(108,92,231,0.35);
}
.btn:hover { opacity: 0.92; transform: translateY(-1px); box-shadow: 0 6px 28px rgba(108,92,231,0.45); }
.btn:active { transform: translateY(0); }
.error {
  color: #c0392b; background: rgba(192,57,43,0.08);
  border: 1px solid rgba(192,57,43,0.2); border-radius: 8px;
  padding: 10px 14px; font-size: 0.875rem; margin-top: 12px;
  animation: shake 0.4s ease;
}
.back-link {
  display: block; margin-top: 20px;
  color: var(--text-soft); font-size: 0.78rem; text-decoration: none;
}
.back-link:hover { color: var(--gold); }
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(24px); }
  to   { opacity: 1; transform: translateY(0); }
}
@keyframes shake {
  0%,100% { transform: translateX(0); }
  20%,60% { transform: translateX(-6px); }
  40%,80% { transform: translateX(6px); }
}
</style>
</head>
<body>
<div class="card">
  <div class="admin-badge">🛡️ Admin Access</div>
  <h1>Blessed<br><em>Frames</em></h1>
  <p>Admin panel login. This area is restricted to authorized personnel only.</p>
  <div class="divider">admin password</div>
  <form method="POST" action="admin_login.php">
    <div class="input-wrap">
      <input type="password" name="password" placeholder="Admin password…" autocomplete="current-password" required autofocus />
    </div>
    <button class="btn" type="submit">Access Admin Panel →</button>
    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
  </form>
  <a class="back-link" href="index.php">← Back to Gallery</a>
</div>
</body>
</html>
