<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container">
  <div class="row mt-5">
    <div class="col-md-8 offset-md-2">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="card-title theme-purple">Book an Appointment</h2>
          <p class="text-muted mb-4">Fill out the form below to schedule your appointment with one of our doctors.</p>
          
          <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
          <?php endif; ?>
          
          <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
          <?php endif; ?>
          
          <form action="<?php echo base_url('appointments/create'); ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            
            <!-- Patient Information Fields -->
            <div class="mb-3">
              <label for="patient_name" class="form-label">Your Full Name</label>
              <input type="text" name="patient_name" id="patient_name" class="form-control" required>
            </div>
            
            <div class="mb-3">
              <label for="patient_email" class="form-label">Your Email</label>
              <input type="email" name="patient_email" id="patient_email" class="form-control" required>
            </div>
            
            <div class="mb-3">
              <label for="patient_phone" class="form-label">Your Phone Number</label>
              <input type="tel" name="patient_phone" id="patient_phone" class="form-control" required>
            </div>
            
            <div class="mb-3">
              <label for="doctor_id" class="form-label">Doctor</label>
              <select name="doctor_id" id="doctor_id" class="form-select" required>
                <option value="">Select Doctor</option>
                <?php foreach ($doctors as $doctor): ?>
                  <option value="<?php echo $doctor['id']; ?>"><?php echo $doctor['name']; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="mb-3">
              <label for="appointment_type" class="form-label">Appointment Type</label>
              <select name="appointment_type" id="appointment_type" class="form-select" required>
                <option value="general">General Consultation</option>
                <option value="followup">Follow-up Visit</option>
                <option value="specialist">Specialist Consultation</option>
                <option value="emergency">Emergency</option>
              </select>
            </div>
            
            <div class="mb-3">
              <label for="appt_date" class="form-label">Date & Time</label>
              <input type="datetime-local" name="appt_date" id="appt_date" class="form-control" required>
            </div>
            
            <div class="mb-3">
              <label for="reason" class="form-label">Reason for Visit</label>
              <input type="text" name="reason" id="reason" class="form-control" placeholder="Brief description of your symptoms or reason for visit" required>
            </div>
            
            <div class="mb-3">
              <label for="notes" class="form-label">Additional Notes</label>
              <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Any additional information that might be helpful for the doctor"></textarea>
            </div>
            
            <input type="hidden" name="status" value="scheduled">
            
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary theme-peach">Book Appointment</button>
              <a href="<?php echo base_url('home'); ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
