<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Attendance.php';
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'unauth']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'method']); exit; }
$itemsJson = $_POST['items'] ?? '[]';
$items = json_decode($itemsJson, true);
if (!is_array($items)) { http_response_code(400); echo json_encode(['error'=>'invalid payload']); exit; }
$updatedRows = [];
try {
    foreach ($items as $it) {
        $id = intval($it['id'] ?? 0);
        $status = (isset($it['status']) && $it['status']==='P') ? 'P' : 'A';
        $ot = intval($it['overtime_hours'] ?? 0);
        if ($id) {
            $row = Attendance::update($id, $status, $ot);
            $updatedRows[] = $row;
        }
    }
    echo json_encode(['success'=>true, 'rows'=>$updatedRows]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
}
