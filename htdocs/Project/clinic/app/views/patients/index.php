<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="theme-purple">Patients</h2>
  <a href="<?php echo base_url('patients/create'); ?>" class="btn btn-primary theme-peach">Add Patient</a>
</div>
<div class="card p-3">
  <table class="table">
    <thead><tr><th>Name</th><th>Phone</th><th>DOB</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($patients as $p): ?>
        <tr>
          <td><?php echo htmlspecialchars($p['full_name']); ?></td>
          <td><?php echo htmlspecialchars($p['phone']); ?></td>
          <td><?php echo htmlspecialchars($p['dob']); ?></td>
          <td>
            <form method="post" action="<?php echo base_url('patients/delete/'.$p['id']); ?>" style="display:inline">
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
