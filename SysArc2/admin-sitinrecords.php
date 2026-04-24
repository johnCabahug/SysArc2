<?php require_once 'php/auth_admin.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sit-in Records — SIMS Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet"/>
  <link href="style.css" rel="stylesheet"/>
  <style>
    .dataTables_wrapper .dataTables_filter label,
    .dataTables_wrapper .dataTables_length label { color: var(--ink-4) !important; }
    table.dataTable { border-collapse: collapse !important; }
  </style>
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
    <div class="dash-card">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
        <h2 class="page-title" style="margin-bottom:0;">Sit-in Records</h2>
      </div>
      <table id="recordsTable" class="table table-hover w-100">
        <thead><tr><th>ID Number</th><th>Name</th><th>Purpose</th><th>Lab</th><th>Login</th><th>Logout</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody id="recordsTbody"></tbody>
      </table>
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
          <div class="col-12"><div class="sitin-label">Student Name</div><input type="text" class="form-control" id="si_name" readonly></div>
          <div class="col-12"><div class="sitin-label">Purpose</div>
            <select class="form-select" id="si_purpose"><option value="">-- Select --</option>
              <option>C Programming</option><option>Java Programming</option><option>C# Programming</option><option>ASP.Net</option><option>PHP</option><option>Other</option>
            </select>
          </div>
          <div class="col-12"><div class="sitin-label">Lab</div>
            <select class="form-select" id="si_lab"><option value="">-- Select --</option>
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
    <h5 style="font-family:var(--fd);font-weight:700;color:var(--ink);margin-bottom:.5rem;font-size:1.2rem;">Confirm Logout</h5>
    <p style="color:var(--ink-3);font-size:.85rem;margin-bottom:1.25rem;">Are you sure you want to log out of SIMS?</p>
    <div style="display:flex;gap:.75rem;justify-content:flex-end;">
      <button onclick="document.getElementById('logoutModal').style.display='none'" class="btn-close-modal">Cancel</button>
      <a href="php/logout.php" style="background:var(--red);color:#fff;border-radius:var(--r-md);padding:.44rem 1.3rem;font-weight:700;font-family:var(--fd);text-decoration:none;font-size:.85rem;">Yes, Logout</a>
    </div>
  </div>
</div>

<div id="simsToast"><span id="simsToastMsg"></span><button id="toastClose" onclick="simsToastHide()">&#x2715;</button></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="sims.js"></script>
<script>
var table;
function api(params) {
  var fd = new FormData();
  Object.keys(params).forEach(function(k){ fd.append(k, params[k]); });
  return fetch('php/admin_actions.php', { method:'POST', body:fd })
    .then(function(r){ return r.text(); })
    .then(function(t){ try{return JSON.parse(t);}catch(e){throw new Error(t.substring(0,200));} });
}

function loadRecords() {
  api({ action:'get_sitin_records' }).then(function(j){
    var tbody = document.getElementById('recordsTbody');
    tbody.innerHTML = '';
    (j.data||[]).forEach(function(r){
      var lf = r.login_time  ? r.login_time.substring(0,5)  : '—';
      var of = r.logout_time ? r.logout_time.substring(0,5) : '—';
      var badge  = r.status==='active' ? '<span class="badge-active">Active</span>' : '<span class="badge-done">Done</span>';
      var action = r.status==='active' ? '<button class="btn-timeout" onclick="doTimeout('+r.id+')">Time Out</button>' : '—';
      tbody.innerHTML += '<tr><td style="font-family:var(--mono);font-size:.78rem;color:var(--accent)">'+r.id_number+'</td><td style="font-weight:500">'+r.name+'</td><td><span class="badge-purpose">'+r.purpose+'</span></td><td style="color:var(--ink-3)">'+r.lab+'</td><td style="font-family:var(--mono);font-size:.78rem">'+lf+'</td><td style="font-family:var(--mono);font-size:.78rem">'+of+'</td><td style="font-family:var(--mono);font-size:.78rem;color:var(--ink-3)">'+r.date+'</td><td>'+badge+'</td><td>'+action+'</td></tr>';
    });
    if (table) table.destroy();
    table = $('#recordsTable').DataTable({ columnDefs:[{orderable:false,targets:8}], order:[[6,'desc']] });
  }).catch(function(e){ simsToast(e.message, false); });
}

function doTimeout(id) {
  api({ action:'timeout', sitin_id:id }).then(function(j){
    simsToast(j.message, j.success);
    if (j.success) loadRecords();
  }).catch(function(e){ simsToast(e.message, false); });
}

document.getElementById('doSearchBtn').addEventListener('click', function() {
  var q = document.getElementById('searchInput').value.trim(); if (!q) return;
  api({ action:'search_student', query:q }).then(function(j){
    var box = document.getElementById('searchResults'); box.innerHTML = '';
    if (!j.data||!j.data.length) { box.innerHTML='<p style="color:var(--ink-4);font-size:.82rem;">No students found.</p>'; return; }
    j.data.forEach(function(s){ box.innerHTML += '<div class="search-result-item"><span style="font-family:var(--mono);color:var(--accent);font-size:.8rem">'+s.id_number+'</span> — '+s.name+'</div>'; });
  });
});

var sitinTimer;
document.getElementById('si_id').addEventListener('input', function() {
  var q = this.value.trim(); clearTimeout(sitinTimer); if (!q) return;
  sitinTimer = setTimeout(function(){
    api({ action:'search_student', query:q }).then(function(j){
      if (j.data&&j.data.length) { document.getElementById('si_name').value=j.data[0].name; document.getElementById('si_sessions').value=j.data[0].remaining_session; }
    });
  }, 400);
});

document.getElementById('doSitinBtn').addEventListener('click', function() {
  var id=document.getElementById('si_id').value.trim(), purpose=document.getElementById('si_purpose').value, lab=document.getElementById('si_lab').value;
  if (!id||!purpose||!lab) { simsToast('Please fill in all fields.', false); return; }
  api({ action:'sitin', id_number:id, purpose:purpose, lab:lab }).then(function(j){
    simsToast(j.message, j.success);
    if (j.success) { bootstrap.Modal.getInstance(document.getElementById('sitinModal')).hide(); loadRecords(); }
  }).catch(function(e){ simsToast(e.message, false); });
});

loadRecords();
</script>
</body>
</html>
