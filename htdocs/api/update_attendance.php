<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Attendance.php';
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'unauth']); exit; }
$input = $_POST;
$id = isset($input['id']) ? intval($input['id']) : 0;
$status = isset($input['status']) && $input['status']==='P' ? 'P' : 'A';
$ot = isset($input['overtime_hours']) ? intval($input['overtime_hours']) : 0;
if (!$id) { http_response_code(400); echo json_encode(['error'=>'missing id']); exit; }
try {
    $row = Attendance::update($id, $status, $ot);
    echo json_encode(['success'=>true,'row'=>$row]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
}
