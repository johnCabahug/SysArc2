<?php require_once 'php/auth_admin.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Students — SIMS Admin</title>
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
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;flex-wrap:wrap;gap:.75rem;">
        <h2 class="page-title" style="margin-bottom:0;">Students</h2>
        <div class="d-flex gap-2">
          <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addStudentModal">+ Add Student</button>
          <button class="btn-reset-session" id="resetAllBtn">Reset Sessions</button>
        </div>
      </div>
      <table id="studentsTable" class="table table-hover w-100">
        <thead><tr><th>ID Number</th><th>Name</th><th>Year</th><th>Course</th><th>Sessions</th><th>Actions</th></tr></thead>
        <tbody id="studentsTbody"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- ADD STUDENT MODAL -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body px-4 py-3">
        <div class="row g-3">
          <div class="col-12"><label class="form-label">ID Number *</label><input type="text" class="form-control" id="add_idnum"></div>
          <div class="col-6"><label class="form-label">First Name *</label><input type="text" class="form-control" id="add_fname"></div>
          <div class="col-6"><label class="form-label">Last Name *</label><input type="text" class="form-control" id="add_lname"></div>
          <div class="col-12"><label class="form-label">Middle Name</label><input type="text" class="form-control" id="add_mname"></div>
          <div class="col-6"><label class="form-label">Year Level *</label>
            <select class="form-select" id="add_year"><option value="">--</option><option>1</option><option>2</option><option>3</option><option>4</option></select>
          </div>
          <div class="col-6"><label class="form-label">Course *</label>
            <select class="form-select" id="add_course"><option value="">--</option>
              <option>BSA</option><option>BSBA</option><option>BSIT</option><option>BSCS</option><option>BSCpE</option>
              <option>BS Crim</option><option>BSCE</option><option>BSEE</option><option>BSME</option><option>BSIE</option>
            </select>
          </div>
          <div class="col-12"><label class="form-label">Address</label><input type="text" class="form-control" id="add_address"></div>
          <div class="col-12"><label class="form-label">Email *</label><input type="email" class="form-control" id="add_email"></div>
          <div class="col-12"><label class="form-label">Password <small style="color:var(--ink-5);font-weight:400;text-transform:none;letter-spacing:0;">(default: password123)</small></label><input type="text" class="form-control" id="add_pw" placeholder="password123"></div>
        </div>
      </div>
      <div class="modal-footer border-0 px-4 pb-4 gap-2" style="border-top:none!important">
        <button class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
        <button class="btn-modal-save" id="saveAddBtn">Save</button>
      </div>
    </div>
  </div>
</div>

<!-- EDIT STUDENT MODAL -->
<div class="modal fade" id="editStudentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Edit Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body px-4 py-3">
        <input type="hidden" id="edit_id">
        <div class="row g-3">
          <div class="col-12"><label class="form-label">ID Number</label><input type="text" class="form-control" id="edit_idnum"></div>
          <div class="col-6"><label class="form-label">First Name</label><input type="text" class="form-control" id="edit_fname"></div>
          <div class="col-6"><label class="form-label">Last Name</label><input type="text" class="form-control" id="edit_lname"></div>
          <div class="col-12"><label class="form-label">Middle Name</label><input type="text" class="form-control" id="edit_mname"></div>
          <div class="col-6"><label class="form-label">Year Level</label>
            <select class="form-select" id="edit_year"><option>1</option><option>2</option><option>3</option><option>4</option></select>
          </div>
          <div class="col-6"><label class="form-label">Course</label>
            <select class="form-select" id="edit_course">
              <option>BSA</option><option>BSBA</option><option>BSIT</option><option>BSCS</option><option>BSCpE</option>
              <option>BS Crim</option><option>BSCE</option><option>BSEE</option><option>BSME</option><option>BSIE</option>
            </select>
          </div>
          <div class="col-12"><label class="form-label">Address</label><input type="text" class="form-control" id="edit_address"></div>
          <div class="col-12"><label class="form-label">Email</label><input type="email" class="form-control" id="edit_email"></div>
          <div class="col-12"><label class="form-label">Remaining Sessions</label><input type="number" class="form-control" id="edit_sessions"></div>
        </div>
      </div>
      <div class="modal-footer border-0 px-4 pb-4 gap-2" style="border-top:none!important">
        <button class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
        <button class="btn-modal-save" id="saveEditBtn">Save Changes</button>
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

function loadStudents() {
  api({ action:'get_students' }).then(function(j) {
    var tbody = document.getElementById('studentsTbody');
    tbody.innerHTML = '';
    (j.data||[]).forEach(function(s){
      tbody.innerHTML += '<tr><td style="font-family:var(--mono);font-size:.78rem;color:var(--accent)">'+s.id_number+'</td><td style="font-weight:500;">'+s.name+'</td><td>'+s.year_level+'</td><td><span class="badge-purpose">'+s.course+'</span></td><td style="font-family:var(--mono);color:var(--accent)">'+s.remaining_session+'</td><td style="white-space:nowrap;"><button class="btn-edit me-1" onclick="openEdit('+s.id+')">Edit</button><button class="btn-delete" onclick="deleteStudent('+s.id+')">Delete</button></td></tr>';
    });
    if (table) table.destroy();
    table = $('#studentsTable').DataTable({ columnDefs:[{orderable:false,targets:5}] });
  }).catch(function(e){ simsToast(e.message, false); });
}

document.getElementById('saveAddBtn').addEventListener('click', function() {
  api({ action:'add_student', id_number:document.getElementById('add_idnum').value, first_name:document.getElementById('add_fname').value, last_name:document.getElementById('add_lname').value, middle_name:document.getElementById('add_mname').value, year_level:document.getElementById('add_year').value, course:document.getElementById('add_course').value, address:document.getElementById('add_address').value, email:document.getElementById('add_email').value, password:document.getElementById('add_pw').value||'password123' }).then(function(j){
    simsToast(j.message, j.success);
    if (j.success) { bootstrap.Modal.getInstance(document.getElementById('addStudentModal')).hide(); loadStudents(); }
  }).catch(function(e){ simsToast(e.message, false); });
});

function openEdit(id) {
  api({ action:'get_student', id:id }).then(function(j){
    if (!j.success) return;
    var s = j.data;
    document.getElementById('edit_id').value=s.id; document.getElementById('edit_idnum').value=s.id_number;
    document.getElementById('edit_fname').value=s.first_name; document.getElementById('edit_lname').value=s.last_name;
    document.getElementById('edit_mname').value=s.middle_name; document.getElementById('edit_year').value=s.year_level;
    document.getElementById('edit_course').value=s.course; document.getElementById('edit_address').value=s.address;
    document.getElementById('edit_email').value=s.email; document.getElementById('edit_sessions').value=s.remaining_session;
    new bootstrap.Modal(document.getElementById('editStudentModal')).show();
  });
}

document.getElementById('saveEditBtn').addEventListener('click', function() {
  api({ action:'edit_student', id:document.getElementById('edit_id').value, id_number:document.getElementById('edit_idnum').value, first_name:document.getElementById('edit_fname').value, last_name:document.getElementById('edit_lname').value, middle_name:document.getElementById('edit_mname').value, year_level:document.getElementById('edit_year').value, course:document.getElementById('edit_course').value, address:document.getElementById('edit_address').value, email:document.getElementById('edit_email').value, remaining_session:document.getElementById('edit_sessions').value }).then(function(j){
    simsToast(j.message, j.success);
    if (j.success) { bootstrap.Modal.getInstance(document.getElementById('editStudentModal')).hide(); loadStudents(); }
  }).catch(function(e){ simsToast(e.message, false); });
});

function deleteStudent(id) {
  if (!confirm('Delete this student? This cannot be undone.')) return;
  api({ action:'delete_student', id:id }).then(function(j){ simsToast(j.message, j.success); if (j.success) loadStudents(); }).catch(function(e){ simsToast(e.message, false); });
}

document.getElementById('resetAllBtn').addEventListener('click', function() {
  if (!confirm('Reset ALL student sessions to 30?')) return;
  api({ action:'reset_sessions' }).then(function(j){ simsToast(j.message, j.success); if (j.success) loadStudents(); }).catch(function(e){ simsToast(e.message, false); });
});

document.getElementById('doSearchBtn').addEventListener('click', function() {
  var q = document.getElementById('searchInput').value.trim(); if (!q) return;
  api({ action:'search_student', query:q }).then(function(j){
    var box = document.getElementById('searchResults'); box.innerHTML = '';
    if (!j.data||!j.data.length) { box.innerHTML='<p style="color:var(--ink-4);font-size:.82rem;">No students found.</p>'; return; }
    j.data.forEach(function(s){ box.innerHTML += '<div class="search-result-item"><span style="font-family:var(--mono);font-size:.8rem;color:var(--accent)">'+s.id_number+'</span> — '+s.name+' <span style="color:var(--ink-4);font-size:.78rem;margin-left:.4rem;">'+s.course+' Yr'+s.year_level+'</span></div>'; });
  });
});

var sitinTimer;
document.getElementById('si_id').addEventListener('input', function() {
  var q = this.value.trim(); clearTimeout(sitinTimer); if (!q) return;
  sitinTimer = setTimeout(function(){ api({ action:'search_student', query:q }).then(function(j){ if (j.data&&j.data.length) { document.getElementById('si_name').value=j.data[0].name; document.getElementById('si_sessions').value=j.data[0].remaining_session; } }); }, 400);
});

document.getElementById('doSitinBtn').addEventListener('click', function() {
  var id=document.getElementById('si_id').value.trim(), purpose=document.getElementById('si_purpose').value, lab=document.getElementById('si_lab').value;
  if (!id||!purpose||!lab) { simsToast('Please fill in all fields.', false); return; }
  api({ action:'sitin', id_number:id, purpose:purpose, lab:lab }).then(function(j){ simsToast(j.message, j.success); if (j.success) { bootstrap.Modal.getInstance(document.getElementById('sitinModal')).hide(); loadStudents(); } }).catch(function(e){ simsToast(e.message, false); });
});

loadStudents();
</script>
</body>
</html>
