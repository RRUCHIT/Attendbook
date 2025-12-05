<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="theme-purple">Appointments</h2>
  <a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-secondary">Back to Dashboard</a>
</div>
<div class="card p-3">
  <table class="table">
    <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($appointments as $a): ?>
        <tr>
          <td><?php echo htmlspecialchars($a['patient_name'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($a['doctor_name'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($a['appt_date']); ?></td>
          <td><?php echo htmlspecialchars($a['status']); ?></td>
          <td>
            <form method="post" action="<?php echo base_url('appointments/delete/'.$a['id']); ?>" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
              <button class="btn btn-sm btn-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
