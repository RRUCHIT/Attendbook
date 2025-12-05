<?php
// models/Attendance.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../utils/computePay.php';

class Attendance {
    // Get attendance rows for a user for the given month (year, month)
    public static function getMonth($user_id, $year, $month) {
        global $pdo;
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = date('Y-m-t', strtotime($start)); // last day
        $stmt = $pdo->prepare('SELECT * FROM attendance WHERE user_id = :uid AND date BETWEEN :start AND :end ORDER BY date ASC');
        $stmt->execute([':uid'=>$user_id, ':start'=>$start, ':end'=>$end]);
        $rows = $stmt->fetchAll();
        // build map by date
        $map = [];
        foreach ($rows as $r) { $map[$r['date']] = $r; }
        // ensure every date exists
        $list = [];
        $period = new DatePeriod(new DateTime($start), new DateInterval('P1D'), new DateTime(date('Y-m-d', strtotime($end . ' +1 day'))));
        foreach ($period as $dt) {
            $d = $dt->format('Y-m-d');
            if (isset($map[$d])) {
                $list[] = $map[$d];
            } else {
                // create default record
                $ins = $pdo->prepare('INSERT INTO attendance (user_id, date, status, overtime_hours, base_pay, overtime_pay, total_pay, updated_at) VALUES (:uid, :date, :status, :ot, :base, :otpay, :total, NOW())');
                $ins->execute([
                    ':uid'=>$user_id,
                    ':date'=>$d,
                    ':status'=>'A',
                    ':ot'=>0,
                    ':base'=>0,
                    ':otpay'=>0,
                    ':total'=>0
                ]);
                $id = $pdo->lastInsertId();
                $list[] = [
                    'id'=>$id,
                    'user_id'=>$user_id,
                    'date'=>$d,
                    'status'=>'A',
                    'overtime_hours'=>0,
                    'base_pay'=>0,
                    'overtime_pay'=>0,
                    'total_pay'=>0,
                    'updated_at'=>date('Y-m-d H:i:s')
                ];
            }
        }
        return $list;
    }

    public static function update($id, $status, $overtime_hours) {
        global $pdo;
        // computePay is already included at the top
        $calc = computePay($status, $overtime_hours);
        $stmt = $pdo->prepare('UPDATE attendance SET status = :status, overtime_hours = :ot, base_pay = :base, overtime_pay = :otpay, total_pay = :total, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            ':status'=>$status,
            ':ot'=>$overtime_hours,
            ':base'=>$calc['base_pay'],
            ':otpay'=>$calc['overtime_pay'],
            ':total'=>$calc['total_pay'],
            ':id'=>$id
        ]);
        // return the new record
        $q = $pdo->prepare('SELECT * FROM attendance WHERE id = :id LIMIT 1');
        $q->execute([':id'=>$id]);
        return $q->fetch();
    }
}
