<?php
include 'db.php';

// تسجيل خروج (بداية رحلة)
if(isset($_POST['out_trip'])){
    $car_id = $_POST['car_id'];
    $employee_id = $_POST['employee_id'];
    $route = $_POST['route'];
    $shift_type = $_POST['shift_type'];
    $direction = $_POST['direction'];
    $start_time = date('Y-m-d H:i:s');
    $user_id = 1; // مؤقتاً حتى نبرمج نظام تسجيل الدخول

    // --- التعديل المطلوب لزيادة الأمان ومنع السائق المشغول ---
    $check_emp = mysqli_query($conn, "SELECT id FROM trips WHERE employee_id = '$employee_id' AND end_time IS NULL");
    if(mysqli_num_rows($check_emp) > 0) {
        // إذا كان الموظف بره في رحلة، نرجعه للصفحة ونبعت الخطأ
        header("Location: ../views/index.php?error=driver_busy");
        exit();
    }
    // -----------------------------------------------------

    // 1. إنشاء سجل رحلة
    $sql_trip = "INSERT INTO trips (car_id, employee_id, user_id, route, direction, shift_type, start_time) 
                 VALUES ('$car_id', '$employee_id', '$user_id', '$route', '$direction', '$shift_type', '$start_time')";
    
    // 2. تحديث حالة السيارة
    $sql_car = "UPDATE cars SET status='In-Trip' WHERE id='$car_id'";

    if(mysqli_query($conn, $sql_trip) && mysqli_query($conn, $sql_car)){
        header("Location: ../views/index.php?msg=out_success");
        exit();
    }
}

// تسجيل دخول (عودة السيارة)
if(isset($_POST['in_trip'])){
    $trip_id = $_POST['trip_id'];
    $car_id = $_POST['car_id'];
    $trip_status = $_POST['trip_status'];
    $end_time = date('Y-m-d H:i:s');

    // 1. تحديث سجل الرحلة بوقت النهاية والحالة
    $sql_trip = "UPDATE trips SET end_time='$end_time', trip_status='$trip_status' WHERE id='$trip_id'";
    
    // 2. تحديث حالة السيارة لتصبح متاحة
    $sql_car = "UPDATE cars SET status='Available' WHERE id='$car_id'";

    if(mysqli_query($conn, $sql_trip) && mysqli_query($conn, $sql_car)){
        header("Location: ../views/index.php?msg=in_success");
        exit();
    }
}
?>