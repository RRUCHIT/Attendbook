<?php require __DIR__ . '/../layout/header.php'; ?>
<h2 class="theme-purple">Add Patient</h2>
<div class="card p-3">
  <form method="post" action="<?php echo base_url('patients/create'); ?>">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
    <div class="mb-2"><label class="form-label">Full Name</label><input name="full_name" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">DOB</label><input name="dob" type="date" class="form-control"></div>
    <div class="mb-2"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
    <div class="mb-2"><label class="form-label">Gender</label>
      <select name="gender" class="form-select">
        <option value="male">Male</option><option value="female">Female</option><option value="other">Other</option>
      </select>
    </div>
    <div class="mb-2"><label class="form-label">Address</label><textarea name="address" class="form-control"></textarea></div>
    <div class="mb-2"><label class="form-label">Medical History</label><textarea name="medical_history" class="form-control"></textarea></div>
    <button class="btn btn-primary theme-peach" type="submit">Save Patient</button>
  </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
