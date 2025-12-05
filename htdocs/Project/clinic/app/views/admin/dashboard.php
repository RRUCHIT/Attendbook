<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container py-4">
<div class="row mb-4">
    <div class="col-md-12">
      <h2 class="theme-purple">Admin Dashboard</h2>
      <p class="text-muted">Manage users, appointments, and clinic settings</p>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h5 class="text-muted mb-1">Total Doctors</h5>
          <h2 class="theme-purple mb-0"><?php echo isset($doctors) ? count($doctors) : 0; ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h5 class="text-muted mb-1">Total Patients</h5>
          <h2 class="theme-purple mb-0"><?php echo isset($patients) ? count($patients) : 0; ?></h2>
        </div>
      </div>
    </div>
    
  <div class="row">
    <div class="col-md-6">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-theme-purple">
          <h5 class="card-title mb-0 text-white">Manage Users</h5>
        </div>
        <div class="card-body">
          <ul class="nav nav-tabs mb-3" id="userTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="doctors-tab" data-bs-toggle="tab" data-bs-target="#doctors" type="button" role="tab" aria-controls="doctors" aria-selected="true">Doctors</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="patients-tab" data-bs-toggle="tab" data-bs-target="#patients" type="button" role="tab" aria-controls="patients" aria-selected="false">Patients</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="add-user-tab" data-bs-toggle="tab" data-bs-target="#add-user" type="button" role="tab" aria-controls="add-user" aria-selected="false">Add User</button>
            </li>
          </ul>
          
          <div class="tab-content" id="userTabsContent">
            <div class="tab-pane fade show active" id="doctors" role="tabpanel" aria-labelledby="doctors-tab">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(isset($doctors) && is_array($doctors)): ?>
                    <?php foreach($doctors as $d): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($d['name']); ?></td>
                        <td><?php echo htmlspecialchars($d['email']); ?></td>
                        <td>
                          <div class="btn-group">
                            <a href="<?php echo base_url('admin/editUser/'.$d['id']); ?>" class="btn btn-sm btn-outline-primary">
                              <i class="fas fa-edit"></i> View
                            </a>
                            <form method="post" action="<?php echo base_url('admin/deleteUser/'.$d['id']); ?>" style="display:inline">
                              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                              <button class="btn btn-sm btn-outline-danger" type="submit">
                                <i class="fas fa-trash"></i> Delete
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="3" class="text-center">No doctors found</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <div class="tab-pane fade" id="patients" role="tabpanel" aria-labelledby="patients-tab">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(isset($patients) && is_array($patients)): ?>
                    <?php foreach($patients as $p): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($p['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($p['user_email']); ?></td>
                        <td>
                          <div class="btn-group">
                            <a href="<?php echo base_url('admin/editUser/'.$p['id']); ?>" class="btn btn-sm btn-outline-primary">
                              <i class="fas fa-edit"></i> View
                            </a>
                            <form method="post" action="<?php echo base_url('admin/deleteUser/'.$p['id']); ?>" style="display:inline">
                              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                              <button class="btn btn-sm btn-outline-danger" type="submit">
                                <i class="fas fa-trash"></i> Delete
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="3" class="text-center">No patients found</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
            
            <div class="tab-pane fade" id="add-user" role="tabpanel" aria-labelledby="add-user-tab">
              <form method="post" action="<?php echo base_url('admin/users'); ?>" class="p-2">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <div class="mb-3">
                  <label for="name" class="form-label">Name</label>
                  <input id="name" name="name" class="form-control" placeholder="Full Name" required>
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input id="email" name="email" type="email" class="form-control" placeholder="Email Address" required>
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input id="password" name="password" type="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="mb-3">
                  <label for="role" class="form-label">User Role</label>
                  <select id="role" name="role" class="form-select">
                    <option value="doctor">Doctor</option>
                    <option value="patient">Patient</option>
                    <option value="admin">Admin</option>
                  </select>
                </div>
                <button class="btn btn-primary theme-peach w-100" type="submit">Create User</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

  <div class="col-md-6">
    <div class="card p-3 mb-3">
      <h5 class="theme-purple">Appointments</h5>
      <table class="table">
        <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
                  <?php if(isset($appointments) && is_array($appointments)): ?>
                    <?php foreach($appointments as $appointment): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                        <td>
                          <div class="btn-group">
                            <a href="<?php echo base_url('appointments/edit/'.$appointment['id']); ?>" class="btn btn-sm btn-outline-primary">
                              <i class="fas fa-edit"></i> View
                            </a>
                            <form method="post" action="<?php echo base_url('appointments/delete/'.$appointment['id']); ?>" style="display:inline">
                              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                              <button class="btn btn-sm btn-outline-danger" type="submit">
                                <i class="fas fa-trash"></i> Delete
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="5" class="text-center">No appointments found</td></tr>
                  <?php endif; ?>
                </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
