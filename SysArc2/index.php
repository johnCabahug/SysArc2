<?php // index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SIMS — CCS Sit-In Monitoring System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link href="style.css" rel="stylesheet"/>
</head>
<body class="page-index">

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
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
      </ul>
      <a href="login.php" class="btn-nav-login me-2">Login</a>
      <a href="registration.php" class="btn-nav-register">Register</a>
    </div>
  </div>
</nav>

<div class="hero">
  <div class="hero-left">
    <div class="hero-badge">&#x25CF; CCS Sit-In Monitoring</div>
    <h1 class="hero-title">Sit in Monitoring<br><em>System.</em></h1>
    <p class="hero-sub">A streamlined sit-in monitoring system built for the College of Computer Studies — manage student attendance, sessions, and lab reservations with precision.</p>
    <div class="hero-actions">
      <a href="registration.php" class="btn-hero-primary">Get Started &rarr;</a>
      <a href="login.php" class="btn-hero-outline">Sign In</a>
    </div>
  </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
