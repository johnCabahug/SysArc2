<?php
require_once 'php/auth_user.php';
require_once 'php/db.php';
$sid=$_SESSION['student_id'];
$stmt=$conn->prepare("SELECT id_number,first_name,last_name,middle_name,year_level,course,address,email,profile_pic FROM students WHERE id=?");
$stmt->bind_param('i',$sid);$stmt->execute();
$u=$stmt->get_result()->fetch_assoc();$stmt->close();$conn->close();
$full_name=htmlspecialchars($u['first_name'].' '.$u['last_name']);
$initial=strtoupper(substr($u['first_name'],0,1));
$pic=$u['profile_pic']?'uploads/'.htmlspecialchars($u['profile_pic']):'';
$courses=['BSA','BSBA','BSIT','BSCS','BSCpE','BS Crim','BSCE','BSEE','BSME','BSIE','BSC','BSHRM','BSTM','BSEEd','BSSecEd','BSCA','BSIP','BSREM','BSOA'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Profile — SIMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link href="style.css" rel="stylesheet"/>
  <style>.avatar-img,.avatar-preview{width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid var(--accent-mid);}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="user-dashboard.php">
      <img src="assets/ucmainlogo.png" alt="UC Logo" class="brand-logo-img">
      <span class="brand-name">Sit-In Monitoring System</span>
    </a>
    <span class="nav-label ms-3 d-none d-lg-block">Edit Profile</span>
    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#editNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse justify-content-end gap-2" id="editNav">
      <ul class="navbar-nav align-items-center gap-1 me-2">
        <li class="nav-item dropdown"><button class="btn notif-btn dropdown-toggle" data-bs-toggle="dropdown">Notifications</button>
          <ul class="dropdown-menu dropdown-menu-end"><li><h6 class="dropdown-header" style="color:var(--accent);font-weight:600;font-size:.65rem;text-transform:uppercase;">Notifications</h6></li><li><span class="dropdown-item" style="color:var(--ink-4);font-size:.82rem;">No new notifications</span></li></ul>
        </li>
        <li class="nav-item"><a class="nav-link-custom" href="user-dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link-custom active-page" href="user-editprofile.php">Edit Profile</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-history.php">History</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="user-reservation.php">Reservation</a></li>
      </ul>
      <button class="btn btn-logout" onclick="document.getElementById('logoutModal').style.display='flex'">Logout</button>
    </div>
  </div>
</nav>

<div class="edit-page-wrap">
  <div class="container" style="max-width:520px">
    <div class="page-header">
      <div id="headerAvatarWrap">
        <?php if($pic): ?><img src="<?=$pic?>" class="avatar-img" alt="Profile">
        <?php else: ?><div class="page-header-avatar"><?=$initial?></div><?php endif; ?>
      </div>
      <div><h1>Edit Profile</h1><p style="color:var(--ink-4);font-size:.82rem;">Click <strong style="color:var(--ink-2);">Edit</strong> to make changes to your information.</p></div>
    </div>
    <div class="edit-form-card">
      <div class="section-label">Profile Photo</div>
      <div class="photo-change-wrap">
        <div id="photoCircleWrap">
          <?php if($pic): ?><img src="<?=$pic?>" class="avatar-preview" alt="Profile">
          <?php else: ?><div class="photo-circle"><?=$initial?></div><?php endif; ?>
        </div>
        <div class="photo-instructions"><strong><?=$full_name?></strong>JPG, PNG accepted. Max 2MB.</div>
        <input type="file" id="picInput" accept="image/*" style="display:none">
        <button type="button" class="btn-change-photo" id="changePicBtn" disabled onclick="document.getElementById('picInput').click()">Change Photo</button>
      </div>
      <form id="profileForm" enctype="multipart/form-data">
        <div class="section-label">Personal Information</div>
        <div class="mb-3"><label class="form-label">ID Number</label><input type="text" class="form-control" name="id_number" value="<?=htmlspecialchars($u['id_number'])?>" readonly/></div>
        <div class="mb-3"><label class="form-label">Last Name</label><input type="text" class="form-control" name="last_name" value="<?=htmlspecialchars($u['last_name'])?>" readonly/></div>
        <div class="mb-3"><label class="form-label">First Name</label><input type="text" class="form-control" name="first_name" value="<?=htmlspecialchars($u['first_name'])?>" readonly/></div>
        <div class="mb-3"><label class="form-label">Middle Name <span style="font-size:.72rem;font-weight:400;color:var(--ink-5);text-transform:none;letter-spacing:0;">(Optional)</span></label><input type="text" class="form-control" name="middle_name" value="<?=htmlspecialchars($u['middle_name'])?>" readonly/></div>
        <div class="row g-3 mb-3">
          <div class="col-6"><label class="form-label">Year Level</label>
            <select class="form-select" name="year_level" disabled>
              <?php foreach([1,2,3,4] as $y): ?><option value="<?=$y?>" <?=$u['year_level']==$y?'selected':''?>><?=$y?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="col-6"><label class="form-label">Course</label>
            <select class="form-select" name="course" disabled>
              <?php foreach($courses as $c): ?><option <?=$u['course']===$c?'selected':''?>><?=$c?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mb-3"><label class="form-label">Address</label><input type="text" class="form-control" name="address" value="<?=htmlspecialchars($u['address'])?>" readonly/></div>
        <div class="section-label">Account Credentials</div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?=htmlspecialchars($u['email'])?>" readonly/></div>
        <div class="mb-3"><label class="form-label">New Password <small style="color:var(--ink-5);font-weight:400;text-transform:none;letter-spacing:0;">(leave blank to keep current)</small></label><input type="password" class="form-control" name="password" readonly placeholder="••••••••"/></div>
        <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" class="form-control" name="confirm_password" readonly placeholder="••••••••"/></div>
        <div class="d-flex gap-3 mt-4 justify-content-end">
          <button type="button" class="btn-edit-toggle" id="editBtn">Edit</button>
          <a href="user-dashboard.php" class="btn-cancel-inline" id="cancelBtn" style="display:none">Cancel</a>
          <button type="submit" class="btn btn-save" id="saveBtn" style="display:none">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div id="simsToast"><span id="simsToastMsg"></span><button id="toastClose" onclick="simsToastHide()">&#x2715;</button></div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="sims.js"></script>
<script>
var allInputs=document.querySelectorAll('#profileForm input,#profileForm select');
var editBtn=document.getElementById('editBtn'),cancelBtn=document.getElementById('cancelBtn'),saveBtn=document.getElementById('saveBtn'),changePicBtn=document.getElementById('changePicBtn'),picInput=document.getElementById('picInput');
function setEditing(on){allInputs.forEach(function(el){if(el.tagName==='SELECT')el.disabled=!on;else el.readOnly=!on;});changePicBtn.disabled=!on;editBtn.style.display=on?'none':'';cancelBtn.style.display=on?'':'none';saveBtn.style.display=on?'':'none';}
editBtn.addEventListener('click',function(){setEditing(true);});
cancelBtn.addEventListener('click',function(){setEditing(false);});
picInput.addEventListener('change',function(){
  if(!this.files[0])return;
  var r=new FileReader();
  r.onload=function(e){document.getElementById('photoCircleWrap').innerHTML='<img src="'+e.target.result+'" class="avatar-preview" alt="Profile">';document.getElementById('headerAvatarWrap').innerHTML='<img src="'+e.target.result+'" class="avatar-img" alt="Profile">';};
  r.readAsDataURL(this.files[0]);
});
document.getElementById('profileForm').addEventListener('submit',function(e){
  e.preventDefault();saveBtn.disabled=true;saveBtn.textContent='Saving...';
  var fd=new FormData(this);if(picInput.files[0])fd.set('profile_pic',picInput.files[0]);
  simsPost('php/update_profile.php',fd).then(function(json){simsToast(json.message,json.success);if(json.success)setTimeout(function(){window.location.href='user-dashboard.php';},1500);else{saveBtn.disabled=false;saveBtn.textContent='Save Changes';}}).catch(function(err){simsToast(err.message,false);saveBtn.disabled=false;saveBtn.textContent='Save Changes';});
});
</script>
</body>
</html>
