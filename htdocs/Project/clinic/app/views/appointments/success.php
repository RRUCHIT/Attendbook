<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="row mt-5">
    <div class="col-md-8 offset-md-2">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="fas fa-check-circle text-success" style="font-size: 64px;"></i>
          <h2 class="card-title theme-purple mt-3">Appointment Request Submitted!</h2>
          
          <div class="alert alert-success">
            Your appointment request has been submitted successfully. The doctor will review your request.
          </div>
          
          <p>Appointment ID: #<?php echo $appointmentId; ?></p>
          <p>We will contact you via email or phone to confirm your appointment.</p>
          
          <div class="mt-4">
            <a href="<?php echo base_url('home'); ?>" class="btn btn-primary theme-peach">Return to Home</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>