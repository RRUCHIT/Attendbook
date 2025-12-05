<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h3 class="theme-purple">Login</h3>
      <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      <?php if(!empty($_SESSION['message'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['message']); ?></div>
        <?php unset($_SESSION['message']); ?>
      <?php endif; ?>
      <form method="post" action="<?php echo base_url('auth/login'); ?>">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input name="password" type="password" class="form-control" required>
        </div>
        <button class="btn btn-primary theme-peach" type="submit">Login</button>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
<script>
  // Add link to registration page
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const registerLink = document.createElement('p');
    registerLink.innerHTML = 'Don\'t have an account? <a href="<?php echo base_url("auth/register"); ?>">Register here</a>';
    registerLink.className = 'mt-3 text-center';
    form.parentNode.insertBefore(registerLink, form.nextSibling);
    
    // Remove home button if it exists
    const homeButton = document.querySelector('a[href="<?php echo base_url(); ?>"]');
    if (homeButton) {
      homeButton.remove();
    }
  });
</script>
