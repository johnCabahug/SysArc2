<?php
require_once 'php/auth_admin.php';
$flash      = $_SESSION['flash']      ?? '';
$flash_type = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash'], $_SESSION['flash_type']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard — SIMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link href="style.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="admin-dashboard.php">
      <img src="assets/ucmainlogo.png" alt="UC Logo" class="brand-logo-img">
      <img src="assets/uccccslogo.png" alt="CCS Logo" class="brand-ccs-img">
      <span class="brand-name">CCS Sit-In Monitoring System</span>
    </a>
    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end gap-1" id="adminNav">
      <ul class="navbar-nav align-items-center gap-0 me-2">
        <li class="nav-item"><a class="admin-nav-link" href="admin-dashboard.php">Home</a></li>
        <li class="nav-item"><a class="admin-nav-link" href="#" data-bs-toggle="modal" data-bs-target="#searchModal">Search</a></li>
        <li class="nav-item"><a class="admin-nav-link" href="admin-students.php">Students</a></li>
        <li class="nav-item"><a class="admin-nav-link" href="#" data-bs-toggle="modal" data-bs-target="#sitinModal">Sit-in</a></li>
        <li class="nav-item"><a class="admin-nav-link" href="admin-sitinrecords.php">Records</a></li>
        <li class="nav-item"><a class="admin-nav-link" href="#">Reports</a></li>
        <li class="nav-item"><a class="admin-nav-link" href="#">Feedback</a></li>
        <li class="nav-item"><a class="admin-nav-link" href="#">Reservation</a></li>
      </ul>
      <button class="btn-logout-admin" onclick="document.getElementById('logoutModal').style.display='flex'">Log out</button>
    </div>
  </div>
</nav>

<div class="main-wrap">
  <div class="container-fluid px-0">

    <!-- Top stat bar -->
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="dash-card" style="padding:1.1rem 1.4rem;display:flex;align-items:center;gap:1rem;">
          <div style="width:40px;height:40px;border-radius:10px;background:var(--accent-soft);border:1px solid var(--accent-mid);display:flex;align-items:center;justify-content:center;font-size:1.1rem;">🎓</div>
          <div>
            <div style="font-family:var(--mono);font-size:1.4rem;color:var(--accent);font-weight:500;line-height:1;" id="statStudents">—</div>
            <div style="font-size:.65rem;color:var(--ink-5);text-transform:uppercase;letter-spacing:.08em;margin-top:.15rem;font-family:var(--fb);">Registered Students</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dash-card" style="padding:1.1rem 1.4rem;display:flex;align-items:center;gap:1rem;">
          <div style="width:40px;height:40px;border-radius:10px;background:var(--green-soft);border:1px solid rgba(63,185,80,.25);display:flex;align-items:center;justify-content:center;font-size:1.1rem;">⚡</div>
          <div>
            <div style="font-family:var(--mono);font-size:1.4rem;color:var(--green);font-weight:500;line-height:1;" id="statActive">—</div>
            <div style="font-size:.65rem;color:var(--ink-5);text-transform:uppercase;letter-spacing:.08em;margin-top:.15rem;font-family:var(--fb);">Active Now</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dash-card" style="padding:1.1rem 1.4rem;display:flex;align-items:center;gap:1rem;">
          <div style="width:40px;height:40px;border-radius:10px;background:var(--blue-soft);border:1px solid rgba(88,166,255,.25);display:flex;align-items:center;justify-content:center;font-size:1.1rem;">📋</div>
          <div>
            <div style="font-family:var(--mono);font-size:1.4rem;color:var(--blue);font-weight:500;line-height:1;" id="statTotal">—</div>
            <div style="font-size:.65rem;color:var(--ink-5);text-transform:uppercase;letter-spacing:.08em;margin-top:.15rem;font-family:var(--fb);">Total Sit-ins</div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <!-- Statistics chart -->
      <div class="col-lg-6">
        <div class="dash-card">
          <div class="card-title-bar">Sit-in Breakdown by Purpose</div>
          <canvas id="sitinChart" height="240"></canvas>
        </div>
      </div>

      <!-- Announcements -->
      <div class="col-lg-6">
        <div class="dash-card">
          <div class="card-title-bar">Announcements</div>
          <div class="mb-3">
            <label class="form-label">New Announcement</label>
            <textarea class="form-control" id="annInput" rows="3" placeholder="Write announcement..." style="resize:none;"></textarea>
            <button class="btn-submit-ann mt-2" id="postAnnBtn">Post Announcement</button>
          </div>
          <div class="card-title-bar" style="margin-top:1rem;">Posted</div>
          <div id="annList"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SEARCH MODAL -->
<div class="modal fade" id="searchModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Search Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body px-4 py-3">
        <input type="text" class="form-control" id="searchInput" placeholder="Search by ID or name...">
        <div id="searchResults" class="mt-3"></div>
      </div>
      <div class="modal-footer border-0 pt-0 px-4 pb-4" style="border-top:none!important">
        <button class="btn-search-modal ms-auto" id="doSearchBtn">Search</button>
      </div>
    </div>
  </div>
</div>

<!-- SIT-IN MODAL -->
<div class="modal fade" id="sitinModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Sit-In Form</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body px-4 py-3">
        <div class="row g-3">
          <div class="col-12"><div class="sitin-label">ID Number</div><input type="text" class="form-control" id="si_id" placeholder="Enter student ID"></div>
          <div class="col-12"><div class="sitin-label">Student Name</div><input type="text" class="form-control" id="si_name" readonly placeholder="Auto-filled"></div>
          <div class="col-12"><div class="sitin-label">Purpose</div>
            <select class="form-select" id="si_purpose"><option value="">-- Select Purpose --</option>
              <option>C Programming</option><option>Java Programming</option><option>C# Programming</option><option>ASP.Net</option><option>PHP</option><option>Other</option>
            </select>
          </div>
          <div class="col-12"><div class="sitin-label">Lab</div>
            <select class="form-select" id="si_lab"><option value="">-- Select Lab --</option>
              <option>524</option><option>526</option><option>528</option><option>Mac Lab</option>
            </select>
          </div>
          <div class="col-12"><div class="sitin-label">Remaining Sessions</div><input type="text" class="form-control" id="si_sessions" readonly></div>
        </div>
      </div>
      <div class="modal-footer border-0 px-4 pb-4 gap-2" style="border-top:none!important">
        <button class="btn-close-modal" data-bs-dismiss="modal">Close</button>
        <button class="btn-sitin" id="doSitinBtn">Sit In</button>
      </div>
    </div>
  </div>
</div>

<!-- LOGOUT MODAL -->
<div id="logoutModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:9998;align-items:center;justify-content:center;">
  <div>
    <h5 style="font-family:var(--fd);font-weight:700;color:var(--ink);margin-bottom:.5rem;font-size:1.2rem;letter-spacing:-.01em;">Confirm Logout</h5>
    <p style="color:var(--ink-3);font-size:.85rem;margin-bottom:1.25rem;">Are you sure you want to log out of SIMS?</p>
    <div style="display:flex;gap:.75rem;justify-content:flex-end;">
      <button onclick="document.getElementById('logoutModal').style.display='none'" class="btn-close-modal">Cancel</button>
      <a href="php/logout.php" style="background:var(--red);color:#fff;border-radius:var(--r-md);padding:.44rem 1.3rem;font-weight:700;font-family:var(--fd);text-decoration:none;font-size:.85rem;letter-spacing:.01em;">Yes, Logout</a>
    </div>
  </div>
</div>

<div id="simsToast">
  <span id="simsToastMsg"></span>
  <button id="toastClose" onclick="simsToastHide()">&#x2715;</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="sims.js"></script>
<script>
var chartInst = null;
<?php if ($flash): ?>
window.onload = function() { simsToast(<?= json_encode($flash) ?>, <?= $flash_type === 'success' ? 'true' : 'false' ?>); };
<?php endif; ?>

function api(params) {
  var fd = new FormData();
  Object.keys(params).forEach(function(k){ fd.append(k, params[k]); });
  return fetch('php/admin_actions.php', { method:'POST', body:fd })
    .then(function(r){ return r.text(); })
    .then(function(t){ try{return JSON.parse(t);}catch(e){throw new Error(t.substring(0,200));} });
}

function loadStats() {
  api({ action:'get_stats' }).then(function(j) {
    if (!j.success) return;
    document.getElementById('statStudents').textContent = j.total_students;
    document.getElementById('statActive').textContent   = j.currently_sitin;
    document.getElementById('statTotal').textContent    = j.total_sitin;
    var labels = j.breakdown.map(function(b){return b.purpose;});
    var data   = j.breakdown.map(function(b){return b.cnt;});
    var colors = ['#F0A500','#3FB950','#58A6FF','#F85149','#BC8CFF','#79C0FF','#56D364','#FFA657'];
    if (chartInst) chartInst.destroy();
    Chart.defaults.color = '#8B949E';
    Chart.defaults.font.family = "'IBM Plex Sans', sans-serif";
    chartInst = new Chart(document.getElementById('sitinChart').getContext('2d'), {
      type:'doughnut',
      data:{ labels:labels, datasets:[{ data:data, backgroundColor:colors.slice(0,data.length), borderWidth:2, borderColor:'#161B22', hoverBorderColor:'#21262D' }] },
      options:{ responsive:true, cutout:'60%', plugins:{ legend:{ position:'bottom', labels:{ font:{family:'IBM Plex Sans',size:11}, padding:16, color:'#8B949E' } } } }
    });
  });
}

function loadAnnouncements() {
  fetch('php/get_announcements.php').then(function(r){return r.json();}).then(function(j){
    var list = document.getElementById('annList');
    list.innerHTML = '';
    (j.data||[]).forEach(function(a){
      var d = new Date(a.created_at);
      var ds = d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
      list.innerHTML += '<div class="ann-entry"><div class="ann-meta">Admin · '+ds+'</div><div class="ann-text">'+a.message+'</div></div>';
    });
  });
}

document.getElementById('postAnnBtn').addEventListener('click', function() {
  var msg = document.getElementById('annInput').value.trim();
  if (!msg) { simsToast('Please write an announcement.', false); return; }
  api({ action:'post_announcement', message:msg }).then(function(j){
    simsToast(j.message, j.success);
    if (j.success) { document.getElementById('annInput').value=''; loadAnnouncements(); }
  }).catch(function(e){ simsToast(e.message, false); });
});

document.getElementById('doSearchBtn').addEventListener('click', function() {
  var q = document.getElementById('searchInput').value.trim();
  if (!q) { simsToast('Please enter a search term.', false); return; }
  api({ action:'search_student', query:q }).then(function(j){
    var box = document.getElementById('searchResults');
    box.innerHTML = '';
    if (!j.data||!j.data.length) { box.innerHTML='<p style="color:var(--ink-4);font-size:.82rem;">No students found.</p>'; return; }
    j.data.forEach(function(s){
      box.innerHTML += '<div class="search-result-item"><strong style="font-family:var(--mono);font-size:.8rem;color:var(--accent)">'+s.id_number+'</strong> — '+s.name+'<span style="color:var(--ink-4);margin-left:.5rem;font-size:.78rem;">'+s.course+' Yr'+s.year_level+'</span><span class="badge-purpose ms-2">'+s.remaining_session+' sessions</span></div>';
    });
  });
});
document.getElementById('searchInput').addEventListener('keydown', function(e){ if(e.key==='Enter') document.getElementById('doSearchBtn').click(); });

var sitinTimer;
document.getElementById('si_id').addEventListener('input', function() {
  var q = this.value.trim(); clearTimeout(sitinTimer); if (!q) return;
  sitinTimer = setTimeout(function(){
    api({ action:'search_student', query:q }).then(function(j){
      if (j.data&&j.data.length) {
        document.getElementById('si_name').value     = j.data[0].name;
        document.getElementById('si_sessions').value = j.data[0].remaining_session;
      }
    });
  }, 400);
});

document.getElementById('doSitinBtn').addEventListener('click', function() {
  var id=document.getElementById('si_id').value.trim(), purpose=document.getElementById('si_purpose').value, lab=document.getElementById('si_lab').value;
  if (!id||!purpose||!lab) { simsToast('Please fill in all fields.', false); return; }
  api({ action:'sitin', id_number:id, purpose:purpose, lab:lab }).then(function(j){
    simsToast(j.message, j.success);
    if (j.success) { bootstrap.Modal.getInstance(document.getElementById('sitinModal')).hide(); loadStats(); }
  }).catch(function(e){ simsToast(e.message, false); });
});

loadStats();
loadAnnouncements();
</script>
</body>
</html>
