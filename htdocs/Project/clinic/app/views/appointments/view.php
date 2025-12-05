<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-header bg-theme-purple">
      <h5 class="mb-0 text-white">Appointment Details</h5>
    </div>
    <div class="card-body">
      <?php if(!empty($appointment)): ?>
        <div class="row mb-3">
          <div class="col-md-6">
            <strong>Patient:</strong> <?php echo htmlspecialchars($patient['full_name'] ?? ''); ?>
          </div>
          <div class="col-md-6">
            <strong>Doctor:</strong> <?php echo htmlspecialchars($doctor['name'] ?? ''); ?>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <strong>Date & Time:</strong> <?php echo htmlspecialchars($appointment['appt_date']); ?>
          </div>
          <div class="col-md-6">
            <strong>Status:</strong> <?php echo htmlspecialchars(ucfirst($appointment['status'])); ?>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <strong>Type:</strong> <?php echo htmlspecialchars(ucfirst($appointment['appointment_type'] ?? 'general')); ?>
          </div>
          <div class="col-md-6">
            <strong>Reason:</strong> <?php echo htmlspecialchars($appointment['reason'] ?? ''); ?>
          </div>
        </div>
        <div class="mb-3">
          <strong>Notes:</strong>
          <div class="border rounded p-2"><?php echo nl2br(htmlspecialchars($appointment['notes'] ?? '')); ?></div>
        </div>
        <a href="<?php echo base_url('appointments/index'); ?>" class="btn btn-secondary">Back to Appointments</a>
      <?php else: ?>
        <div class="alert alert-warning">Appointment not found.</div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>