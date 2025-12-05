<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Attendance.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$user = User::findById($_SESSION['user_id']);

// Determine month/year from GET or default to current month
$month = $_GET['month'] ?? date('Y-m');
// Validate and sanitize $month to prevent errors
if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
    $month = date('Y-m'); // Default to current month if invalid
}
list($year, $m) = explode('-', $month);
$rows = Attendance::getMonth($user['id'], intval($year), intval($m));
?><!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard - <?php echo htmlspecialchars($month); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container mt-4">
<header class="navbar navbar-expand-lg navbar-light bg-light mb-4 p-3 rounded shadow-sm">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
    <a href="logout.php" class="btn btn-outline-danger">Logout</a>
  </div>
</header>

<div id="message-container" class="mt-3"></div> <!-- Message container -->

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Attendance Overview</h5>
  </div>
  <div class="card-body">

    <section class="mb-4">
      <form id="monthForm" method="get" action="dashboard.php" class="row g-3 align-items-center">
        <div class="col-auto">
          <label for="monthInput" class="col-form-label">Choose month:</label>
        </div>
        <div class="col-auto">
          <input type="month" name="month" id="monthInput" value="<?php echo htmlspecialchars($month); ?>" class="form-control">
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-primary">Go</button>
        </div>
      </form>
    </section>

    <section>
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <button id="saveAllBtn" class="btn btn-success me-2">Save All</button>
          <button id="refreshBtn" class="btn btn-info">Refresh</button>
        </div>
        <div class="col-auto ms-auto">
          <div class="card card-body p-3 fs-5"> <!-- Increased padding and font size -->
            <strong>Grand Total (Month): ₹<span id="grandTotal">0</span></strong>
          </div>
        </div>
      </div>

      <table class="table table-striped table-bordered table-hover" id="attendanceTable">
        <thead>
          <tr>
            <th>Date</th>
            <th>Status</th>
            <th>Overtime (hrs)</th>
            <th>Total (₹)</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $r): ?>
          <tr data-id="<?php echo $r['id']; ?>">
            <td><?php echo date('d-M-Y', strtotime($r['date'])); ?></td>
            <td>
              <select class="form-select status">
                <option value="P" <?php if($r['status']==='P') echo 'selected'; ?>>P</option>
                <option value="A" <?php if($r['status']==='A') echo 'selected'; ?>>A</option>
              </select>
            </td>
            <td>
              <select class="form-select ot">
                <option value="0" <?php if(intval($r['overtime_hours'])===0) echo 'selected'; ?>>0</option>
                <?php foreach($OVERTIME_OPTIONS as $opt): ?>
                  <option value="<?php echo $opt; ?>" <?php if(intval($r['overtime_hours'])===$opt) echo 'selected'; ?>><?php echo $opt; ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td class="total">₹<?php echo intval($r['total_pay']); ?></td>
            <td>
              <button type="submit" class="btn btn-success btn-sm saveBtn" disabled>Save</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div id="summary" class="card card-body mt-3">
        <p class="mb-0 fs-5">
          <strong class="me-3">Month Summary:</strong>
          <span class="me-4"><span id="presentCount">0</span> days present</span>
          <span class="me-4"><span id="totalOt">0</span> overtime hours</span>
          <span>Total pay: ₹<span id="monthTotal">0</span></span>
        </p>
      </div>
    </section>

  </div>
</div>

</div>

<script>
const DAILY_SALARY = <?php echo json_encode(DAILY_SALARY); ?>;
const OVERTIME_OPTIONS = <?php echo json_encode($OVERTIME_OPTIONS); ?>;
</script>
<script src="../assets/js/attendance.js"></script>
  <script src="../assets/js/message.js"></script> <!-- Include message.js -->
  <script>
    <?php if (isset($_SESSION['welcome_message'])): ?>
      showMessage('<?php echo htmlspecialchars($_SESSION['welcome_message']); ?>', 'success');
      <?php unset($_SESSION['welcome_message']); ?>
    <?php endif; ?>
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
</body>
</html>