<?php
require_once 'php/auth_user.php';
require_once 'php/db.php';

$sid  = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT id_number,first_name,last_name,middle_name,year_level,course,address,email,profile_pic,remaining_session FROM students WHERE id=?");
$stmt->bind_param('i',$sid); $stmt->execute();
$u = $stmt->get_result()->fetch_assoc(); $stmt->close();

$full_name = htmlspecialchars($u['first_name'].' '.$u['last_name']);
$initial   = strtoupper(substr($u['first_name'],0,1));
$pic       = $u['profile_pic'] ? 'uploads/'.htmlspecialchars($u['profile_pic']) : '';

$ann_res = $conn->query("SELECT message, created_at FROM announcements ORDER BY created_at DESC");
$anns = [];
while ($a = $ann_res->fetch_assoc()) $anns[] = $a;

$total_sitin = $conn->query("SELECT COUNT(*) AS c FROM sitin_records WHERE student_id=$sid")->fetch_assoc()['c'];
$currently   = $conn->query("SELECT COUNT(*) AS c FROM sitin_records WHERE student_id=$sid AND status='active'")->fetch_assoc()['c'];
$bk_res = $conn->query("SELECT purpose, COUNT(*) AS cnt FROM sitin_records WHERE student_id=$sid GROUP BY purpose");
$breakdown = [];
while ($r = $bk_res->fetch_assoc()) $breakdown[] = $r;
$conn->close();

$flash      = $_SESSION['flash']      ?? '';
$flash_type = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash'], $_SESSION['flash_type']);
$pct = ($total_sitin + $u['remaining_session']) > 0 ? round($total_sitin / ($total_sitin + $u['remaining_session']) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard — SIMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link href="style.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>.avatar-img{width:68px;height:68px;border-radius:50%;object-fit:cover;border:2px solid var(--accent-mid);}</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="user-dashboard.php">
      <img src="assets/ucmainlogo.png" alt="UC Logo" class="brand-logo-img">
      <span class="brand-name">Sit-In Monitoring System</span>
    </a>
    <span class="nav-label ms-3 d-none d-lg-block">Dashboard</span>
    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#dashNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end gap-2" id="dashNav">
      <ul class="navbar-nav align-items-center gap-1 me-2">
        <li class="nav-item dropdown">
          <button class="btn notif-btn dropdown-toggle" data-bs-toggle="dropdown">Notifications</button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><h6 class="dropdown-header" style="color:var(--accent);font-weight:600;font-size:.65rem;letter-spacing:.08em;text-transform:uppercase;">Notifications</h6></li>
            <li><span class="dropdown-item" style="color:var(--ink-4);font-size:.82rem;">No new notifications</span></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link-custom active-page" href="user-dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-editprofile.php">Edit Profile</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-history.php">History</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-reservation.php">Reservation</a></li>
      </ul>
      <button class="btn btn-logout" onclick="document.getElementById('logoutModal').style.display='flex'">Logout</button>
    </div>
  </div>
</nav>

<div class="main-wrap">
  <div class="container-fluid px-0">
    <div class="row g-3">

      <!-- Student Info -->
      <div class="col-lg-3 col-md-5">
        <div class="dash-card">
          <div class="card-title-bar">Student Profile</div>
          <div class="text-center mb-2">
            <?php if($pic): ?><img src="<?=$pic?>" class="avatar-img mb-2" alt="Profile">
            <?php else: ?><div class="student-avatar"><?=$initial?></div><?php endif; ?>
            <div class="student-name"><?=$full_name?></div>
            <div style="font-family:var(--mono);font-size:.7rem;color:var(--ink-4);margin-top:.25rem;"><?=htmlspecialchars($u['id_number'])?></div>
          </div>
          <div class="student-info-divider"></div>
          <div class="student-detail-item"><span class="student-detail-label">Course</span><span class="student-detail-val"><?=htmlspecialchars($u['course'])?></span></div>
          <div class="student-detail-item"><span class="student-detail-label">Year</span><span class="student-detail-val"><?=htmlspecialchars($u['year_level'])?></span></div>
          <div class="student-detail-item"><span class="student-detail-label">Email</span><span class="student-detail-val" style="font-size:.72rem;"><?=htmlspecialchars($u['email'])?></span></div>
          <div class="student-detail-item"><span class="student-detail-label">Address</span><span class="student-detail-val" style="font-size:.75rem;"><?=htmlspecialchars($u['address'])?></span></div>
          <div class="student-detail-item">
            <span class="student-detail-label">Sessions Left</span>
            <span style="font-family:var(--mono);color:var(--accent);font-size:.95rem;font-weight:500;"><?=intval($u['remaining_session'])?></span>
          </div>
        </div>
      </div>

      <!-- Announcements -->
      <div class="col-lg-5 col-md-7">
        <div class="dash-card">
          <div class="card-title-bar">Announcements</div>
          <?php if(empty($anns)): ?>
            <p style="color:var(--ink-5);font-size:.82rem;margin-top:.5rem;">No announcements yet.</p>
          <?php else: foreach($anns as $a): ?>
            <div class="ann-entry">
              <div class="ann-meta">Admin · <?=date('M d, Y',strtotime($a['created_at']))?></div>
              <div class="ann-text"><?=htmlspecialchars($a['message'])?></div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>

      <!-- Rules -->
      <div class="col-lg-4">
        <div class="dash-card">
          <div class="card-title-bar">Rules &amp; Regulations</div>
          <ol style="font-size:.82rem;color:var(--ink-3);line-height:2.2;padding-left:1.1rem;margin:0;">
            <li>Log in and out properly every session.</li>
            <li>Maximum of 30 sit-in sessions per semester.</li>
            <li>No food or drinks inside the laboratory.</li>
            <li>Keep the laboratory clean at all times.</li>
            <li>Use computers for academic purposes only.</li>
            <li>Report damaged equipment immediately.</li>
            <li>Loud music and noise are prohibited.</li>
            <li>Mobile phones must be on silent mode.</li>
          </ol>
        </div>
      </div>

      <!-- Stats -->
      <div class="col-lg-6">
        <div class="dash-card">
          <div class="card-title-bar">My Sit-In Statistics</div>
          <div class="row g-2 mb-4">
            <div class="col-4">
              <div style="background:var(--bg-3);border:1px solid var(--border);border-radius:var(--r-md);padding:.9rem;text-align:center;">
                <div style="font-family:var(--mono);font-size:1.4rem;color:var(--accent);font-weight:500;"><?=intval($total_sitin)?></div>
                <div style="font-size:.62rem;color:var(--ink-5);text-transform:uppercase;letter-spacing:.08em;margin-top:.15rem;font-family:var(--fb);font-weight:600;">Used</div>
              </div>
            </div>
            <div class="col-4">
              <div style="background:var(--bg-3);border:1px solid var(--border);border-radius:var(--r-md);padding:.9rem;text-align:center;">
                <div style="font-family:var(--mono);font-size:1.4rem;color:var(--green);font-weight:500;"><?=intval($currently)?></div>
                <div style="font-size:.62rem;color:var(--ink-5);text-transform:uppercase;letter-spacing:.08em;margin-top:.15rem;font-family:var(--fb);font-weight:600;">Active</div>
              </div>
            </div>
            <div class="col-4">
              <div style="background:var(--bg-3);border:1px solid var(--border);border-radius:var(--r-md);padding:.9rem;text-align:center;">
                <div style="font-family:var(--mono);font-size:1.4rem;color:var(--ink-2);font-weight:500;"><?=intval($u['remaining_session'])?></div>
                <div style="font-size:.62rem;color:var(--ink-5);text-transform:uppercase;letter-spacing:.08em;margin-top:.15rem;font-family:var(--fb);font-weight:600;">Remaining</div>
              </div>
            </div>
          </div>
          <?php if (!empty($breakdown)): ?>
            <canvas id="myChart" height="180"></canvas>
          <?php else: ?>
            <div style="text-align:center;padding:2rem;color:var(--ink-5);font-size:.82rem;background:var(--bg-3);border-radius:var(--r-md);border:1px solid var(--border);">No sit-in records yet.</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Session Usage -->
      <div class="col-lg-6">
        <div class="dash-card">
          <div class="card-title-bar">Session Usage</div>
          <div style="margin-bottom:1.25rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem;">
              <span style="font-size:.8rem;color:var(--ink-3);font-family:var(--fb);">Sessions used this semester</span>
              <span style="font-family:var(--mono);font-size:.8rem;color:var(--accent);"><?=intval($total_sitin)?> / <?=intval($total_sitin + $u['remaining_session'])?></span>
            </div>
            <div style="height:6px;background:var(--surface);border-radius:3px;overflow:hidden;border:1px solid var(--border);">
              <div style="height:100%;width:<?=$pct?>%;background:var(--accent);border-radius:3px;transition:width .4s;"></div>
            </div>
            <div style="font-size:.7rem;color:var(--ink-5);margin-top:.4rem;font-family:var(--mono);"><?=$pct?>% utilized</div>
          </div>
          <canvas id="sessionChart" height="200"></canvas>
        </div>
      </div>

    </div>
  </div>
</div>

<div id="simsToast"><span id="simsToastMsg"></span><button id="toastClose" onclick="simsToastHide()">&#x2715;</button></div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="sims.js"></script>
<script>
<?php if($flash): ?>
window.onload = function() { simsToast(<?=json_encode($flash)?>, <?=$flash_type==='success'?'true':'false'?>); };
<?php endif; ?>

Chart.defaults.color = '#8B949E';
Chart.defaults.font.family = "'IBM Plex Sans', sans-serif";

<?php if (!empty($breakdown)): ?>
new Chart(document.getElementById('myChart').getContext('2d'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($breakdown, 'purpose')) ?>,
    datasets: [{ data: <?= json_encode(array_column($breakdown, 'cnt')) ?>, backgroundColor: 'rgba(240,165,0,.2)', borderColor: '#F0A500', borderWidth: 1.5, borderRadius: 4 }]
  },
  options: { responsive:true, plugins:{ legend:{ display:false } }, scales:{ x:{ grid:{ color:'rgba(48,54,61,.6)' }, ticks:{ font:{size:10}, color:'#6E7681' } }, y:{ grid:{ color:'rgba(48,54,61,.6)' }, ticks:{ font:{size:10}, color:'#6E7681', stepSize:1 } } } }
});
<?php endif; ?>

new Chart(document.getElementById('sessionChart').getContext('2d'), {
  type: 'doughnut',
  data: {
    labels: ['Sessions Used', 'Remaining'],
    datasets: [{ data: [<?=intval($total_sitin)?>, <?=intval($u['remaining_session'])?>], backgroundColor: ['#F0A500', 'rgba(240,165,0,.1)'], borderWidth: 1.5, borderColor: ['#F0A500', '#30363D'] }]
  },
  options: { responsive:true, cutout:'68%', plugins:{ legend:{ position:'bottom', labels:{ font:{size:11}, padding:16, color:'#8B949E' } } } }
});
</script>
</body>
</html>
