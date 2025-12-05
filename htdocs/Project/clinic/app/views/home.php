<?php require __DIR__ . '/layout/header.php'; ?>
<div class="container">
  <div class="row align-items-center mt-4">
    <div class="col-md-6">
      <?php if (is_logged_in()): ?>
        <?php $user = auth_user(); ?>
        <h1 class="display-5 theme-purple">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
        <p class="lead text-muted">Ready to manage your appointments and healthcare needs.</p>
      <?php else: ?>
        <h1 class="display-5 theme-purple">Welcome to MyClinic</h1>
        <p class="lead text-muted">Professional care, modern clinic management. Book appointments, manage patients and records with simplicity.</p>
      <?php endif; ?>
      <?php if (is_logged_in()): ?>
        <?php $user = auth_user(); ?>
        <a href="<?php echo base_url('appointments/create'); ?>" class="btn btn-lg btn-primary theme-peach me-2">Book Appointment</a>
        <?php if ($user['role'] === 'admin'): ?>
           <a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-lg btn-outline-primary">My Dashboard</a>
         <?php elseif ($user['role'] === 'doctor'): ?>
           <a href="<?php echo base_url('doctor/dashboard'); ?>" class="btn btn-lg btn-outline-primary">My Dashboard</a>
         <?php elseif ($user['role'] === 'patient'): ?>
           <a href="<?php echo base_url('patient/dashboard'); ?>" class="btn btn-lg btn-outline-primary">My Dashboard</a>
         <?php endif; ?>
       <?php else: ?>
        <a href="<?php echo base_url('appointments/create'); ?>" class="btn btn-lg btn-primary theme-peach me-2">Book Appointment</a>
        <a href="<?php echo base_url('auth/login'); ?>" class="btn btn-lg btn-outline-primary">Login / Register</a>
      <?php endif; ?>
    </div>
    <div class="col-md-6 text-center">
      <div class="hero-card p-4">
        <h4 class="theme-purple">Our Services</h4>
        <ul class="list-unstyled text-muted">
          <li>General Consultation</li>
          <li>Specialist Appointments</li>
          <li>Medical Records</li>
          <li>Prescription Management</li>
          <li>Preventive Health Check-ups</li>
        </ul>
      </div>
    </div>
  </div>
  
  <hr class="my-5">
  
  <h3 class="theme-purple text-center mb-4">Why Choose Us</h3>
  <div class="row">
    <div class="col-md-4">
      <div class="card feature-card mb-4">
        <div class="card-body">
          <h5 class="card-title theme-purple">Easy Scheduling</h5>
          <p class="card-text text-muted">Create and manage appointments quickly with our intuitive booking system.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card feature-card mb-4">
        <div class="card-body">
          <h5 class="card-title theme-purple">Patient Records</h5>
          <p class="card-text text-muted">Store and view patient histories securely in our digital system.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card feature-card mb-4">
        <div class="card-body">
          <h5 class="card-title theme-purple">Doctor Notes</h5>
          <p class="card-text text-muted">Doctors can add notes and prescriptions for comprehensive care.</p>
        </div>
      </div>
    </div>
  </div>
  
  <div class="row mt-4 mb-5">
    <div class="col-md-8 offset-md-2">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h3 class="card-title theme-purple">About Our Clinic</h3>
          <p class="card-text">Our clinic is dedicated to providing exceptional healthcare services to our community. With a team of experienced doctors and modern facilities, we ensure that you receive the best medical care possible.</p>
          <p class="card-text">We believe in a patient-centered approach, focusing on your individual needs and concerns. Our goal is to help you achieve optimal health and well-being.</p>
          <?php if (is_logged_in()): ?>
            <a href="<?php echo base_url('appointments/create'); ?>" class="btn btn-primary theme-peach mt-3">Book Appointment</a>
          <?php else: ?>
            <a href="<?php echo base_url('auth/login'); ?>" class="btn btn-primary theme-peach mt-3">Get Started</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
