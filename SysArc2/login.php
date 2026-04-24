<?php
session_start();
$flash      = $_SESSION['flash']      ?? '';
$flash_type = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash'], $_SESSION['flash_type']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign In — SIMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link href="style.css" rel="stylesheet"/>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="index.php">
      <img src="assets/ucmainlogo.png" alt="UC Logo" class="brand-logo-img">
      <span class="brand-name">Sit-In Monitoring System</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end gap-2" id="mainNav">
      <ul class="navbar-nav align-items-center me-2">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      </ul>
      <a href="login.php" class="btn-nav-login me-2">Login</a>
      <a href="registration.php" class="btn-nav-register">Register</a>
    </div>
  </div>
</nav>

<div class="login-page-wrap">
  <div class="login-card">
    <div class="login-card-header">
      <div style="font-family:var(--mono);font-size:.65rem;color:var(--accent);letter-spacing:.1em;text-transform:uppercase;margin-bottom:.5rem;">SIMS Portal</div>
      <h2>Welcome back</h2>
      <p style="color:var(--ink-4);font-size:.82rem;margin-top:.3rem;">Sign in to your student account</p>
    </div>
    <div class="mb-3">
      <label class="form-label">Email Address</label>
      <input type="email" class="form-control" id="loginEmail" placeholder="you@uc.edu.ph"/>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" id="loginPassword" placeholder="••••••••"/>
    </div>
    <button type="button" class="btn btn-login" id="loginBtn" onclick="doLogin()">Sign In</button>
    <div class="divider"></div>
    <div class="register-prompt">
      No account yet? <a href="registration.php">Register here</a>
    </div>
  </div>
</div>

<div id="toast-box">
  <span id="toast-msg"></span>
  <button id="toast-close" onclick="hideToast()">&#x2715;</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
var toastTimer = null;
function showToast(msg, ok) {
  var box = document.getElementById('toast-box');
  box.style.background = ok ? '#3FB950' : '#F85149';
  box.style.borderColor = ok ? '#3FB950' : '#F85149';
  document.getElementById('toast-msg').textContent = msg;
  box.classList.add('show');
  if (toastTimer) clearTimeout(toastTimer);
  toastTimer = setTimeout(hideToast, 4000);
}
function hideToast() { document.getElementById('toast-box').classList.remove('show'); }

<?php if ($flash): ?>
window.onload = function() {
  showToast(<?= json_encode($flash) ?>, <?= $flash_type === 'success' ? 'true' : 'false' ?>);
};
<?php endif; ?>

function doLogin() {
  var email = document.getElementById('loginEmail').value.trim();
  var password = document.getElementById('loginPassword').value;
  var btn = document.getElementById('loginBtn');
  if (!email) { showToast('Please enter your email address.', false); return; }
  if (!password) { showToast('Please enter your password.', false); return; }
  btn.disabled = true; btn.textContent = 'Signing in...';
  var fd = new FormData();
  fd.append('email', email); fd.append('password', password);
  fetch('php/login.php', { method: 'POST', body: fd })
    .then(function(res) { return res.text(); })
    .then(function(text) {
      var json;
      try { json = JSON.parse(text); }
      catch(e) { showToast('Server error: ' + text.substring(0, 120), false); btn.disabled = false; btn.textContent = 'Sign In'; return; }
      if (json.success) {
        showToast('Login successful! Redirecting...', true);
        setTimeout(function() { window.location.href = json.role === 'admin' ? 'admin-dashboard.php' : 'user-dashboard.php'; }, 1200);
      } else {
        showToast(json.message, false); btn.disabled = false; btn.textContent = 'Sign In';
      }
    })
    .catch(function(err) { showToast('Network error: ' + err.message, false); btn.disabled = false; btn.textContent = 'Sign In'; });
}
document.getElementById('loginPassword').addEventListener('keydown', function(e) { if (e.key === 'Enter') doLogin(); });
</script>
</body>
</html>
