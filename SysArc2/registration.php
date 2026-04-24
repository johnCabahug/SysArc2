<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register — SIMS</title>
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

<div class="page-wrap">
  <div class="form-card">
    <div class="form-card-header">
      <div style="font-family:var(--mono);font-size:.62rem;color:var(--accent);letter-spacing:.1em;text-transform:uppercase;margin-bottom:.4rem;">Student Registration</div>
      <h2>Create Account</h2>
    </div>

    <div class="section-label">Personal Information</div>
    <div class="mb-3">
      <label class="form-label">ID Number <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="f_id_number" placeholder="e.g. 2024-00001"/>
    </div>
    <div class="mb-3">
      <label class="form-label">Last Name <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="f_last_name"/>
    </div>
    <div class="mb-3">
      <label class="form-label">First Name <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="f_first_name"/>
    </div>
    <div class="mb-3">
      <label class="form-label">Middle Name <span class="opt-label">(Optional)</span></label>
      <input type="text" class="form-control" id="f_middle_name"/>
    </div>
    <div class="row g-3 mb-3">
      <div class="col-6">
        <label class="form-label">Year Level <span class="text-danger">*</span></label>
        <select class="form-select" id="f_year_level">
          <option value="">-- Year --</option>
          <option value="1">1st Year</option><option value="2">2nd Year</option>
          <option value="3">3rd Year</option><option value="4">4th Year</option>
        </select>
      </div>
      <div class="col-6">
        <label class="form-label">Course <span class="text-danger">*</span></label>
        <select class="form-select" id="f_course">
          <option value="">-- Course --</option>
          <option>BSA</option><option>BSBA</option><option>BSIT</option><option>BSCS</option>
          <option>BSCpE</option><option>BS Crim</option><option>BSCE</option><option>BSEE</option>
          <option>BSME</option><option>BSIE</option><option>BSC</option><option>BSHRM</option>
          <option>BSTM</option><option>BSEEd</option><option>BSSecEd</option><option>BSCA</option>
          <option>BSIP</option><option>BSREM</option><option>BSOA</option>
        </select>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Address <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="f_address"/>
    </div>

    <div class="section-label">Account Credentials</div>
    <div class="mb-3">
      <label class="form-label">Email Address <span class="text-danger">*</span></label>
      <input type="email" class="form-control" id="f_email" placeholder="you@email.com"/>
    </div>
    <div class="mb-3">
      <label class="form-label">Password <span class="text-danger">*</span></label>
      <input type="password" class="form-control" id="f_password" placeholder="Min. 6 characters"/>
    </div>
    <div class="mb-3">
      <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
      <input type="password" class="form-control" id="f_confirm_password"/>
    </div>

    <button type="button" class="btn btn-signup" id="submitBtn" onclick="doRegister()">Create Account</button>
    <a href="index.php" class="btn-cancel">Cancel</a>
    <div class="login-link">Already have an account? <a href="login.php">Sign in here</a></div>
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

function fieldError(id, msg) {
  var el = document.getElementById(id);
  el.classList.add('field-error');
  el.focus();
  showToast(msg, false);
  el.addEventListener('input', function(){ el.classList.remove('field-error'); }, { once: true });
  el.addEventListener('change', function(){ el.classList.remove('field-error'); }, { once: true });
}

function doRegister() {
  var id_number        = document.getElementById('f_id_number').value.trim();
  var last_name        = document.getElementById('f_last_name').value.trim();
  var first_name       = document.getElementById('f_first_name').value.trim();
  var middle_name      = document.getElementById('f_middle_name').value.trim();
  var year_level       = document.getElementById('f_year_level').value;
  var course           = document.getElementById('f_course').value;
  var address          = document.getElementById('f_address').value.trim();
  var email            = document.getElementById('f_email').value.trim();
  var password         = document.getElementById('f_password').value;
  var confirm_password = document.getElementById('f_confirm_password').value;
  var btn              = document.getElementById('submitBtn');

  if (!id_number)              { fieldError('f_id_number',       'ID Number is required.');                   return; }
  if (!last_name)              { fieldError('f_last_name',        'Last Name is required.');                   return; }
  if (!first_name)             { fieldError('f_first_name',       'First Name is required.');                  return; }
  if (!year_level)             { fieldError('f_year_level',       'Please select your Year Level.');           return; }
  if (!course)                 { fieldError('f_course',           'Please select your Course.');               return; }
  if (!address)                { fieldError('f_address',          'Address is required.');                     return; }
  if (!email)                  { fieldError('f_email',            'Email Address is required.');               return; }
  if (!/\S+@\S+\.\S+/.test(email)) { fieldError('f_email',       'Please enter a valid email address.');      return; }
  if (!password)               { fieldError('f_password',         'Password is required.');                    return; }
  if (password.length < 6)     { fieldError('f_password',         'Password must be at least 6 characters.'); return; }
  if (!confirm_password)       { fieldError('f_confirm_password', 'Please confirm your password.');            return; }
  if (password !== confirm_password) { fieldError('f_confirm_password', 'Passwords do not match.');           return; }

  btn.disabled = true; btn.textContent = 'Creating account...';
  var fd = new FormData();
  fd.append('id_number', id_number); fd.append('last_name', last_name);
  fd.append('first_name', first_name); fd.append('middle_name', middle_name);
  fd.append('year_level', year_level); fd.append('course', course);
  fd.append('address', address); fd.append('email', email);
  fd.append('password', password); fd.append('confirm_password', confirm_password);

  fetch('php/register.php', { method: 'POST', body: fd })
    .then(function(res) { return res.text(); })
    .then(function(text) {
      var json;
      try { json = JSON.parse(text); }
      catch(e) { showToast('Server error: ' + text.substring(0, 120), false); btn.disabled = false; btn.textContent = 'Create Account'; return; }
      showToast(json.message, json.success);
      if (json.success) {
        setTimeout(function() { window.location.href = 'login.php'; }, 2000);
      } else { btn.disabled = false; btn.textContent = 'Create Account'; }
    })
    .catch(function(err) { showToast('Network error: ' + err.message, false); btn.disabled = false; btn.textContent = 'Create Account'; });
}
</script>
</body>
</html>
