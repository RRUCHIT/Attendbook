<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/AuthController.php';
if (session_status() === PHP_SESSION_NONE) session_start();
handleRegister();
$errors = $_SESSION['register_errors'] ?? [];
unset($_SESSION['register_errors']);
?><!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div id="message-container" class="mt-3"></div> <!-- Message container -->
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card shadow-sm">
<div class="card-header">
<h2 class="text-center mb-0">Register</h2>
</div>
<div class="card-body">
<?php if($errors): ?>
  <div class="alert alert-danger"><ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
<?php endif; ?>
<form method="post" action="register.php">
  <div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input name="name" class="form-control" id="name" required>
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input name="email" type="email" class="form-control" id="email" required>
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input name="password" type="password" class="form-control" id="password" required>
  </div>
  <div class="mb-3">
    <label for="confirm_password" class="form-label">Confirm Password</label>
    <input name="confirm_password" type="password" class="form-control" id="confirm_password" required>
  </div>
  <button type="submit" class="btn btn-primary w-100">Register</button>
</form>
<p class="mt-4 text-center">Already have an account? <a href="index.php">Login</a></p>
</div>
</div>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script src="../assets/js/message.js"></script> <!-- Include message.js -->
<script>
  <?php if (!empty($errors)): ?>
    <?php foreach($errors as $error): ?>
      showMessage('<?php echo htmlspecialchars($error); ?>', 'error');
    <?php endforeach; ?>
  <?php endif; ?>
</script>
<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
</body>
</html>