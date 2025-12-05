<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-header bg-theme-purple">
      <h4 class="mb-0 text-white">Appointment Details</h4>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-6">
          <p><strong>Patient:</strong> <?php echo htmlspecialchars($appointment['patient_name']); ?></p>
          <p><strong>Date & Time:</strong> <?php echo htmlspecialchars($appointment['appt_date']); ?></p>
          <p><strong>Type:</strong> <?php echo htmlspecialchars($appointment['appointment_type'] ?? 'General'); ?></p>
          <p><strong>Notes:</strong></p>
          <div class="form-control" style="min-height: 100px;"><?php echo nl2br(htmlspecialchars($appointment['notes'] ?? 'No notes provided.')); ?></div>
        </div>
        <div class="col-md-6">
          <p><strong>Doctor:</strong> <?php echo htmlspecialchars($appointment['doctor_name']); ?></p>
          <p><strong>Status:</strong> <span class="badge bg-<?php 
            echo $appointment['status'] == 'scheduled' ? 'primary' : 
                ($appointment['status'] == 'completed' ? 'success' : 
                ($appointment['status'] == 'accepted' ? 'info' : 
                ($appointment['status'] == 'rejected' ? 'danger' : 'warning'))); 
          ?>">
            <?php echo htmlspecialchars(ucfirst($appointment['status'])); ?>
          </span></p>
          <p><strong>Reason:</strong> <?php echo htmlspecialchars($appointment['reason'] ?? 'N/A'); ?></p>
        </div>
      </div>
      <div class="mt-4">
        <a href="<?php echo base_url('doctor/dashboard'); ?>" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>