<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container py-4">
  <div class="row mb-4">
    <div class="col-md-8">
      <h2 class="theme-purple">Welcome, Dr. <?php echo htmlspecialchars($_SESSION['user']['name']); ?></h2>
      <p class="text-muted">Manage your appointments and patient records</p>
    </div>

  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">Today's Appointments</h5>
        </div>
        <div class="card-body">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Patient</th>
                <th>Time</th>
                <th>Type</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if(!empty($appointments)): foreach($appointments as $a): ?>
                <tr>
                  <td><?php echo htmlspecialchars($a['patient_name']); ?></td>
                  <td><?php echo htmlspecialchars($a['appt_date']); ?></td>
                  <td><?php echo htmlspecialchars($a['appointment_type'] ?? 'General'); ?></td>
                  <td>
                    <span class="badge bg-<?php 
                      echo $a['status'] == 'scheduled' ? 'primary' : 
                          ($a['status'] == 'completed' ? 'success' : 
                          ($a['status'] == 'accepted' ? 'info' : 
                          ($a['status'] == 'rejected' ? 'danger' : 'warning'))); 
                    ?>">
                      <?php echo htmlspecialchars(ucfirst($a['status'])); ?>
                    </span>
                  </td>
                  <td>
                    <div class="btn-group">

                      <?php if ($a['status'] == 'requested'): ?>
                      <form method="post" action="<?php echo base_url('appointments/status/'.$a['id']); ?>" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="status" value="accepted">
                        <button class="btn btn-sm btn-outline-success" type="submit">
                          <i class="fas fa-check"></i> Accept
                        </button>
                      </form>
                      <form method="post" action="<?php echo base_url('appointments/status/'.$a['id']); ?>" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="status" value="rejected">
                        <button class="btn btn-sm btn-outline-danger" type="submit">
                          <i class="fas fa-times"></i> Reject
                        </button>
                      </form>
                      <?php endif; ?>
                      <a href="<?php echo base_url('appointments/viewAppointment/' . $a['id']); ?>" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-eye"></i> View
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center">No appointments scheduled for today</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">Quick Actions</h5>
        </div>
        <div class="card-body">
          <div class="list-group">
            <a href="<?php echo base_url('doctor/patients'); ?>" class="list-group-item list-group-item-action">
              <i class="fas fa-users"></i> My Patients
            </a>

            <a href="<?php echo base_url('doctor/profile'); ?>" class="list-group-item list-group-item-action">
              <i class="fas fa-user-md"></i> My Profile
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm mb-4 dashboard-card">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">Statistics</h5>
        </div>
        <div class="card-body">
          <div class="row text-center">
            <div class="col-md-4">
              <h3 class="theme-purple"><?php echo count($appointments ?? []); ?></h3>
              <p class="text-muted">Today's Appointments</p>
            </div>
            <div class="col-md-4">
              <h3 class="theme-purple"><?php echo $total_patients ?? 0; ?></h3>
              <p class="text-muted">Total Patients</p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
