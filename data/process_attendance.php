<?php
include 'db.php';
session_start();
date_default_timezone_set('Africa/Cairo'); // تأكد من ضبط التوقيت لبلدك

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['emp_id'])) {
    $emp_id = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $action = $_POST['action'];
    $today = date('Y-m-d');
    $now = date('Y-m-d H:i:s');

    if ($action == 'check_in') {
        // منع تسجيل حضور جديد إذا كان هناك وردية مفتوحة فعلاً (لحل مشكلة الريفرش)
        $check = mysqli_query($conn, "SELECT id FROM attendance WHERE employee_id = '$emp_id' AND check_out IS NULL");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO attendance (employee_id, date, check_in) VALUES ('$emp_id', '$today', '$now')");
        }
    } 
    elseif ($action == 'check_out') {
        $res = mysqli_query($conn, "SELECT id, check_in FROM attendance WHERE employee_id = '$emp_id' AND check_out IS NULL ORDER BY id DESC LIMIT 1");
        $data = mysqli_fetch_assoc($res);

        if ($data) {
            $id = $data['id'];
            $start_time = new DateTime($data['check_in']);
            $end_time = new DateTime($now);
            $diff = $start_time->diff($end_time);
            $hours = round($diff->h + ($diff->i / 60), 2);

            mysqli_query($conn, "UPDATE attendance SET check_out = '$now', work_hours = '$hours' WHERE id = '$id'");
        }
    }

    // التحويل لقطع الـ POST ومنع التكرار (تأكد من اسم الملف هنا)
    header("Location: ../view/attendance_form.php?id=" . $emp_id);
    exit();
}