<?php
require_once 'php/auth_user.php';
require_once 'php/db.php';
$sid=$_SESSION['student_id'];
$stmt=$conn->prepare("SELECT sr.id,s.id_number,CONCAT(s.first_name,' ',s.last_name) AS name,sr.purpose,sr.lab,sr.login_time,sr.logout_time,sr.date FROM sitin_records sr JOIN students s ON s.id=sr.student_id WHERE sr.student_id=? ORDER BY sr.date DESC,sr.login_time DESC");
$stmt->bind_param('i',$sid);$stmt->execute();
$records=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>History — SIMS</title>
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
    <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="user-dashboard.php">
      <img src="assets/ucmainlogo.png" alt="UC Logo" class="brand-logo-img">
      <span class="brand-name">Sit-In Monitoring System</span>
    </a>
    <span class="nav-label ms-3 d-none d-lg-block">History</span>
    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#dashNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse justify-content-end gap-2" id="dashNav">
      <ul class="navbar-nav align-items-center gap-1 me-2">
        <li class="nav-item dropdown"><button class="btn notif-btn dropdown-toggle" data-bs-toggle="dropdown">Notifications</button>
          <ul class="dropdown-menu dropdown-menu-end"><li><h6 class="dropdown-header" style="color:var(--accent);font-weight:600;font-size:.65rem;text-transform:uppercase;">Notifications</h6></li><li><span class="dropdown-item" style="color:var(--ink-4);font-size:.82rem;">No new notifications</span></li></ul>
        </li>
        <li class="nav-item"><a class="nav-link-custom" href="user-dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-editprofile.php">Edit Profile</a></li>
        <li class="nav-item"><a class="nav-link-custom active-page" href="user-history.php">History</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-reservation.php">Reservation</a></li>
      </ul>
      <button class="btn btn-logout" onclick="document.getElementById('logoutModal').style.display='flex'">Logout</button>
    </div>
  </div>
</nav>
<div class="main-wrap">
  <div class="container-fluid px-0">
    <div class="dash-card">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
        <h2 class="page-title" style="margin-bottom:0;">Sit-in History</h2>
        <span style="font-family:var(--mono);font-size:.72rem;color:var(--ink-5);"><?=count($records)?> records</span>
      </div>
      <table id="historyTable" class="table table-hover w-100">
        <thead><tr><th>ID Number</th><th>Name</th><th>Purpose</th><th>Lab</th><th>Login</th><th>Logout</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach($records as $r): ?>
          <tr>
            <td style="font-family:var(--mono);font-size:.78rem;color:var(--accent)"><?=htmlspecialchars($r['id_number'])?></td>
            <td style="font-weight:500"><?=htmlspecialchars($r['name'])?></td>
            <td><span class="badge-purpose"><?=htmlspecialchars($r['purpose'])?></span></td>
            <td style="color:var(--ink-3)"><?=htmlspecialchars($r['lab'])?></td>
            <td style="font-family:var(--mono);font-size:.78rem"><?=$r['login_time']?date('h:i a',strtotime($r['login_time'])):'—'?></td>
            <td style="font-family:var(--mono);font-size:.78rem"><?=$r['logout_time']?date('h:i a',strtotime($r['logout_time'])):'—'?></td>
            <td style="font-family:var(--mono);font-size:.78rem;color:var(--ink-3)"><?=htmlspecialchars($r['date'])?></td>
            <td><button class="btn-feedback" onclick="openFeedback(<?=$r['id']?>)">Feedback</button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Submit Feedback</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body px-4 py-3">
        <input type="hidden" id="feedbackSitinId">
        <label class="form-label">Rate your experience</label>
        <div class="d-flex gap-1 mb-3">
          <button class="star-btn" data-v="1">&#9733;</button><button class="star-btn" data-v="2">&#9733;</button>
          <button class="star-btn" data-v="3">&#9733;</button><button class="star-btn" data-v="4">&#9733;</button>
          <button class="star-btn" data-v="5">&#9733;</button>
        </div>
        <label class="form-label">Comments</label>
        <textarea class="form-control" id="feedbackComment" rows="4" placeholder="Write your feedback here..." style="resize:none;"></textarea>
      </div>
      <div class="modal-footer border-0 px-4 pb-4 gap-2" style="border-top:none!important">
        <button class="btn-cancel-fb" data-bs-dismiss="modal">Cancel</button>
        <button class="btn-submit-fb" onclick="submitFeedback()">Submit</button>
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="sims.js"></script>
<script>
$(function(){ $('#historyTable').DataTable({columnDefs:[{orderable:false,targets:7}],order:[[6,'desc']}); });
var rating=0,stars=document.querySelectorAll('.star-btn');
stars.forEach(function(s){
  s.addEventListener('mouseover',function(){hl(+s.dataset.v);});
  s.addEventListener('mouseout',function(){hl(rating);});
  s.addEventListener('click',function(){rating=+s.dataset.v;hl(rating);});
});
function hl(v){stars.forEach(function(s){s.classList.toggle('on',+s.dataset.v<=v);});}
function openFeedback(id){rating=0;hl(0);document.getElementById('feedbackComment').value='';document.getElementById('feedbackSitinId').value=id;new bootstrap.Modal(document.getElementById('feedbackModal')).show();}
function submitFeedback(){
  if(!rating){simsToast('Please select a star rating.',false);return;}
  simsPost('php/save_feedback.php',{sitin_id:document.getElementById('feedbackSitinId').value,rating:rating,comments:document.getElementById('feedbackComment').value})
    .then(function(json){bootstrap.Modal.getInstance(document.getElementById('feedbackModal')).hide();simsToast(json.message,json.success);})
    .catch(function(err){simsToast(err.message,false);});
}
</script>
</body>
</html>
