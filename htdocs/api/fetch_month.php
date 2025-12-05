<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Attendance.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'unauth']); exit; }
$user_id = $_SESSION['user_id'];
$month = $_GET['month'] ?? date('Y-m');
list($year, $m) = explode('-', $month);
$data = Attendance::getMonth($user_id, intval($year), intval($m));
header('Content-Type: application/json');
echo json_encode($data);
