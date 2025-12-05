<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container py-4">
  <div class="row mb-4">
    <div class="col-md-8">
      <h2 class="theme-purple">Add Medical Note</h2>
      <p class="text-muted">Add notes and prescriptions for patient appointment</p>
    </div>
    <div class="col-md-4 text-end">
      <a href="<?php echo base_url('doctor/dashboard'); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
      </a>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">Appointment Details</h5>
        </div>
        <div class="card-body">
          <?php if(isset($appointment) && $appointment): ?>
            <div class="row mb-4">
              <div class="col-md-6">
                <p><strong>Patient:</strong> <?php echo htmlspecialchars($appointment['patient_name'] ?? 'N/A'); ?></p>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($appointment['appt_date'] ?? 'N/A'); ?></p>
                <p><strong>Type:</strong> <?php echo htmlspecialchars($appointment['appointment_type'] ?? 'General'); ?></p>
              </div>
              <div class="col-md-6">
                <p><strong>Status:</strong> <?php echo htmlspecialchars(ucfirst($appointment['status'] ?? 'Unknown')); ?></p>
                <p><strong>Reason:</strong> <?php echo htmlspecialchars($appointment['reason'] ?? 'N/A'); ?></p>
              </div>
            </div>

            <form method="post" action="<?php echo base_url('doctor/note/'.$appointment['id']); ?>">
              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
              
              <div class="mb-3">
                <label for="note" class="form-label">Medical Notes</label>
                <textarea id="note" name="note" class="form-control" rows="5" placeholder="Enter medical notes here..."><?php echo htmlspecialchars($appointment['note'] ?? ''); ?></textarea>
              </div>
              
              <div class="mb-3">
                <label for="prescription" class="form-label">Prescription</label>
                <textarea id="prescription" name="prescription" class="form-control" rows="5" placeholder="Enter prescription details here..."><?php echo htmlspecialchars($appointment['prescription'] ?? ''); ?></textarea>
              </div>
              
              <div class="d-grid">
                <button type="submit" class="btn btn-primary theme-peach">Save Medical Note</button>
              </div>
            </form>
          <?php else: ?>
            <div class="alert alert-warning">
              Appointment not found or invalid appointment ID.
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>