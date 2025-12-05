<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container py-4">
  <div class="row mb-4">
    <div class="col-md-8">
      <h2 class="theme-purple">Welcome, <?php echo htmlspecialchars(is_logged_in() ? $_SESSION['user']['name'] : 'Guest'); ?></h2>
      <p class="text-muted">Manage your appointments and health information</p>
    </div>
    <div class="col-md-4 text-end">
      <a href="<?php echo base_url('appointments/create'); ?>" class="btn btn-primary theme-peach">
        <i class="fas fa-plus-circle"></i> Book New Appointment
      </a>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">My Appointments</h5>
        </div>
        <div class="card-body">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Doctor</th>
                <th>Date & Time</th>
                <th>Type</th>
                <th>Status</th>
                <th>Actions</th>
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
                          ($a['status'] == 'completed' ? 'success' : 
                          ($a['status'] == 'accepted' ? 'info' : 
                          ($a['status'] == 'rejected' ? 'danger' : 'warning'))); 
                    ?>">
                      <?php echo htmlspecialchars(ucfirst($a['status'])); ?>
                    </span>
                  </td>
                  <td>
                    <a href="<?php echo base_url('appointments/viewAppointment/' . $a['id']); ?>" class="btn btn-sm btn-outline-primary">
                      <i class="fas fa-eye"></i> View
                    </a>
                  </td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center">No appointments found</td></tr>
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
          <h5 class="card-title mb-0 text-white">Quick Links</h5>
        </div>
        <div class="card-body">
          <div class="list-group">
            <a href="<?php echo base_url('appointments'); ?>" class="list-group-item list-group-item-action">
              <i class="fas fa-notes-medical"></i> View Appointments
            </a>
            <a href="<?php echo base_url('patient/history'); ?>" class="list-group-item list-group-item-action">
              <i class="fas fa-history"></i> History
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">Clinic Information</h5>
        </div>
        <div class="card-body">
          <p><strong>Opening Hours:</strong> Monday-Friday: 9:00 AM - 6:00 PM</p>
          <p><strong>Contact:</strong> (123) 456-7890</p>
          <p><strong>Email:</strong> info@myclinic.com</p>
          <p><strong>Address:</strong> 123 Medical Center, Healthcare City</p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
