<?php
require_once 'php/auth_user.php';
require_once 'php/db.php';
$sid=$_SESSION['student_id'];
$stmt=$conn->prepare("SELECT id_number,first_name,last_name,remaining_session FROM students WHERE id=?");
$stmt->bind_param('i',$sid);$stmt->execute();
$u=$stmt->get_result()->fetch_assoc();$stmt->close();$conn->close();
$full_name=htmlspecialchars($u['first_name'].' '.$u['last_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reservation — SIMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link href="style.css" rel="stylesheet"/>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="user-dashboard.php">
      <img src="assets/ucmainlogo.png" alt="UC Logo" class="brand-logo-img">
      <span class="brand-name">Sit-In Monitoring System</span>
    </a>
    <span class="nav-label ms-3 d-none d-lg-block">Reservation</span>
    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#dashNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse justify-content-end gap-2" id="dashNav">
      <ul class="navbar-nav align-items-center gap-1 me-2">
        <li class="nav-item dropdown"><button class="btn notif-btn dropdown-toggle" data-bs-toggle="dropdown">Notifications</button>
          <ul class="dropdown-menu dropdown-menu-end"><li><h6 class="dropdown-header" style="color:var(--accent);font-weight:600;font-size:.65rem;text-transform:uppercase;">Notifications</h6></li><li><span class="dropdown-item" style="color:var(--ink-4);font-size:.82rem;">No new notifications</span></li></ul>
        </li>
        <li class="nav-item"><a class="nav-link-custom" href="user-dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-editprofile.php">Edit Profile</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-history.php">History</a></li>
        <li class="nav-item"><a class="nav-link-custom active-page" href="user-reservation.php">Reservation</a></li>
      </ul>
      <button class="btn btn-logout" onclick="document.getElementById('logoutModal').style.display='flex'">Logout</button>
    </div>
  </div>
</nav>

<div class="main-wrap">
  <div class="container-fluid px-0">
    <div class="reservation-card">
      <div style="font-family:var(--mono);font-size:.65rem;color:var(--accent);letter-spacing:.1em;text-transform:uppercase;margin-bottom:.5rem;">Lab Reservation</div>
      <h2 class="page-title">Make a Reservation</h2>

      <div class="res-section-label">Student Details</div>
      <div class="row g-3 mb-2">
        <div class="col-12">
          <label class="res-field-label">ID Number</label>
          <input type="text" class="form-control" value="<?=htmlspecialchars($u['id_number'])?>" readonly>
        </div>
        <div class="col-12">
          <label class="res-field-label">Student Name</label>
          <input type="text" class="form-control" value="<?=$full_name?>" readonly>
        </div>
      </div>

      <div class="res-divider"></div>
      <div class="res-section-label">Reservation Info</div>
      <div class="row g-3">
        <div class="col-12">
          <label class="res-field-label">Purpose <span class="text-danger">*</span></label>
          <select class="form-select" id="res_purpose">
            <option value="">-- Select Purpose --</option>
            <option>C Programming</option><option>Java Programming</option><option>C# Programming</option>
            <option>ASP.Net</option><option>PHP</option><option>Other</option>
          </select>
        </div>
        <div class="col-12">
          <label class="res-field-label">Lab <span class="text-danger">*</span></label>
          <select class="form-select" id="res_lab">
            <option value="">-- Select Lab --</option>
            <option>524</option><option>526</option><option>528</option><option>Mac Lab</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="res-field-label">Time In <span class="text-danger">*</span></label>
          <input type="time" class="form-control" id="res_time">
        </div>
        <div class="col-md-6">
          <label class="res-field-label">Date <span class="text-danger">*</span></label>
          <input type="date" class="form-control" id="res_date">
        </div>
        <div class="col-12">
          <label class="res-field-label">Remaining Sessions</label>
          <input type="text" class="form-control" value="<?=intval($u['remaining_session'])?>" readonly>
        </div>
      </div>

      <div class="res-divider"></div>
      <div class="d-flex gap-2 justify-content-end">
        <a href="user-dashboard.php" class="btn-cancel-inline">Cancel</a>
        <button type="button" class="btn-reserve" id="reserveBtn" onclick="doReserve()">Reserve</button>
      </div>
    </div>
  </div>
</div>

<div id="logoutModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:9998;align-items:center;justify-content:center;">
  <div>
    <h5 style="font-family:var(--fd);font-weight:700;color:var(--ink);margin-bottom:.5rem;font-size:1.2rem;">Confirm Logout</h5>
    <p style="color:var(--ink-3);font-size:.85rem;margin-bottom:1.25rem;">Are you sure you want to log out?</p>
    <div style="display:flex;gap:.75rem;justify-content:flex-end;">
      <button onclick="document.getElementById('logoutModal').style.display='none'" class="btn-close-modal">Cancel</button>
      <a href="php/logout.php" style="background:var(--red);color:#fff;border-radius:var(--r-md);padding:.44rem 1.3rem;font-weight:700;font-family:var(--fd);text-decoration:none;font-size:.85rem;">Yes, Logout</a>
    </div>
  </div>
</div>

<div id="simsToast"><span id="simsToastMsg"></span><button id="toastClose" onclick="simsToastHide()">&#x2715;</button></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="sims.js"></script>
<script>
function doReserve(){
  var purpose=document.getElementById('res_purpose').value,lab=document.getElementById('res_lab').value,
      time=document.getElementById('res_time').value,date=document.getElementById('res_date').value,
      btn=document.getElementById('reserveBtn');
  if(!purpose){simsToast('Please select a purpose.',false);return;}
  if(!lab){simsToast('Please select a lab.',false);return;}
  if(!time){simsToast('Please enter a time.',false);return;}
  if(!date){simsToast('Please select a date.',false);return;}
  btn.disabled=true;btn.textContent='Submitting...';
  simsPost('php/save_reservation.php',{purpose:purpose,lab:lab,time_in:time,date:date})
    .then(function(json){
      simsToast(json.message,json.success);
      if(json.success){document.getElementById('res_purpose').value='';document.getElementById('res_lab').value='';document.getElementById('res_time').value='';document.getElementById('res_date').value='';setTimeout(function(){window.location.href='user-dashboard.php';},2000);}
      else{btn.disabled=false;btn.textContent='Reserve';}
    }).catch(function(err){simsToast(err.message,false);btn.disabled=false;btn.textContent='Reserve';});
}
</script>
</body>
</html>
