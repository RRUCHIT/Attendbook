<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container py-4">
  <div class="row mb-4">
    <div class="col-md-8">
      <h2 class="theme-purple">Manage Schedule</h2>
      <p class="text-muted">View and manage your appointment requests</p>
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
          <h5 class="card-title mb-0 text-white">Appointment Requests</h5>
        </div>
        <div class="card-body">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Patient</th>
                <th>Date</th>
                <th>Time</th>
                <th>Type</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if(isset($appointments) && is_array($appointments) && !empty($appointments)): foreach($appointments as $a): ?>
                <tr>
                  <td><?php echo htmlspecialchars($a['patient_name'] ?? 'N/A'); ?></td>
                  <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($a['appt_date']))); ?></td>
                  <td><?php echo htmlspecialchars(date('h:i A', strtotime($a['appt_date']))); ?></td>
                  <td><?php echo htmlspecialchars($a['appointment_type'] ?? 'General'); ?></td>
                  <td>
                    <span class="badge bg-<?php 
                      echo $a['status'] == 'scheduled' ? 'primary' : 
                          ($a['status'] == 'completed' ? 'success' : 
                          ($a['status'] == 'accepted' ? 'success' : 
                          ($a['status'] == 'rejected' ? 'danger' : 'secondary'))); 
                    ?>">
                      <?php echo htmlspecialchars(ucfirst($a['status'] ?? 'Unknown')); ?>
                    </span>
                  </td>
                  <td>
                    <div class="btn-group">
                      <form method="post" action="<?php echo base_url('appointments/status/'.$a['id']); ?>" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="status" value="accepted">
                        <button class="btn btn-sm btn-success" type="submit">
                          <i class="fas fa-check"></i> Accept
                        </button>
                      </form>
                      <form method="post" action="<?php echo base_url('appointments/status/'.$a['id']); ?>" class="d-inline ms-1">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="status" value="rejected">
                        <button class="btn btn-sm btn-danger" type="submit">
                          <i class="fas fa-times"></i> Reject
                        </button>
                      </form>
                      <a href="<?php echo base_url('appointments/view/' . $a['id']); ?>" class="btn btn-sm btn-info ms-1">
                        <i class="fas fa-eye"></i> View
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center">No appointment requests found</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>