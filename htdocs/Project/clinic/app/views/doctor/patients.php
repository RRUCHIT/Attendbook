<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="container py-4">
    <h2 class="theme-purple">My Patients</h2>
    <div class="card p-3">
        <?php if (empty($data['patients'])): ?>
            <p>No patients found.</p>
        <?php else: ?>
            <table class="table table-hover">
                <thead>
                     <tr>
                         <th>Patient Name</th> <!-- No change: target headers 'Date of Birth', 'Address', 'Medical History' were already removed -->
                         <th>Email</th>
                         <th>Phone</th>
                         <th>Gender</th>
                     </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['patients'] as $patient): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($patient['user_email']); ?></td>
                            <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                            <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>