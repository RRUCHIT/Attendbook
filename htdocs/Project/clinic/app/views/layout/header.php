<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Clinic Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo base_url('public/assests/css/style.css'); ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light header-bg">
  <div class="container">
    <a class="navbar-brand text-white fw-bold">MyClinic</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link text-white" href="<?php echo base_url('home'); ?>"><i class="fas fa-home"></i> Home</a></li>
        <?php if(is_logged_in()): $u = auth_user(); ?>
          <?php if($u['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link text-white" href="<?php echo base_url('admin/dashboard'); ?>">Dashboard</a></li>
          <?php elseif($u['role'] === 'doctor'): ?>
            <li class="nav-item"><a class="nav-link text-white" href="<?php echo base_url('doctor/dashboard'); ?>">Dashboard</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link text-white" href="<?php echo base_url('patient/dashboard'); ?>">Dashboard</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link text-white" href="<?php echo base_url('appointments/index'); ?>">Appointments</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="<?php echo base_url('auth/logout'); ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link text-white" href="<?php echo base_url('appointments/create'); ?>">Book Appointment</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="<?php echo base_url('auth/login'); ?>">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container my-5">
