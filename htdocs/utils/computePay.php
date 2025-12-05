<?php
// utils/computePay.php
require_once __DIR__ . '/../config/constants.php';

function computePay($status, $overtimeHours) {
    $base = ($status === 'P') ? DAILY_SALARY : 0;
    // validate overtime
    global $OVERTIME_OPTIONS;
    $ot = in_array((int)$overtimeHours, $OVERTIME_OPTIONS) ? (int)$overtimeHours : 0;
    $overtimePay = ($status === 'P') ? intval(($ot / 2) * 100) : 0;
    $total = $base + $overtimePay;
    return ['base_pay'=>$base, 'overtime_pay'=>$overtimePay, 'total_pay'=>$total];
}
