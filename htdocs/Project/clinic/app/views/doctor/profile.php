<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container py-4">
    <h2 class="theme-purple">My Profile</h2>
    <div class="card p-3">
        <?php if (!empty($data['doctor'])): ?>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($data['doctor']['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($data['doctor']['email']); ?></p>
            <p><strong>Specialization:</strong> <?php echo htmlspecialchars($data['doctor']['specialization'] ?? 'N/A'); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($data['doctor']['phone'] ?? 'N/A'); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($data['doctor']['address'] ?? 'N/A'); ?></p>
        <?php else: ?>
            <p>Doctor profile not found.</p>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>