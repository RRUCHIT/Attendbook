<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="container py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-theme-purple">
                    <h5 class="card-title mb-0 text-white">Edit User</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($user)): ?>
                        <form method="post" action="<?php echo base_url('admin/updateUser/' . $user['id']); ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="doctor" <?php echo ($user['role'] == 'doctor') ? 'selected' : ''; ?>>Doctor</option>
                                    <option value="patient" <?php echo ($user['role'] == 'patient') ? 'selected' : ''; ?>>Patient</option>                                    <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                            <a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-secondary">Cancel</a>
                        </form>
                    <?php else: ?>
                        <p>User not found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>