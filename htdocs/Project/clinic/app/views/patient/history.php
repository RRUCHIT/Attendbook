<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container py-4">
  <div class="row mb-4">
    <div class="col-md-8">
      <h2 class="theme-purple">Medical History</h2>
      <p class="text-muted">View your past appointments and medical records</p>
    </div>
    <div class="col-md-4 text-end">
      <a href="<?php echo base_url('appointments/create'); ?>" class="btn btn-primary theme-peach me-2">
        <i class="fas fa-plus-circle"></i> Book New Appointment
      </a>
      <a href="<?php echo base_url('patient/dashboard'); ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
      </a>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">Past Appointments</h5>
        </div>
        <div class="card-body">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Doctor</th>
                <th>Date & Time</th>
                <th>Type</th>
                <th>Status</th>
                <th>Notes</th>
              </tr>
            </thead>
            <tbody>
              <?php if(!empty($appointments)): foreach($appointments as $a): ?>
                <tr>
                  <td><?php echo htmlspecialchars($a['doctor_name']); ?></td>
                  <td><?php echo htmlspecialchars($a['appt_date']); ?></td>
                  <td><?php echo htmlspecialchars($a['appointment_type'] ?? 'General'); ?></td>
                  <td>
                    <span class="badge bg-<?php 
                      echo $a['status'] == 'scheduled' ? 'primary' : 
                          ($a['status'] == 'completed' ? 'success' : 'danger'); 
                    ?>">
                      <?php echo htmlspecialchars(ucfirst($a['status'])); ?>
                    </span>
                  </td>
                  <td>
                    <?php echo !empty($a['notes']) ? htmlspecialchars(substr($a['notes'], 0, 50)) . (strlen($a['notes']) > 50 ? '...' : '') : 'No notes'; ?>
                  </td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center">No past appointments found</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">Health Records</h5>
        </div>
        <div class="card-body">
          <p class="text-center">Your health records will appear here once your doctor uploads them.</p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>