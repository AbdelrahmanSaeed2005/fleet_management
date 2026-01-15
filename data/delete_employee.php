// fleet_management/data/delete_employee.php
<?php
include 'db.php';
include 'check_auth.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // منع حذف الموظف إذا كان مسجلاً في رحلة نشطة حالياً
    $check_trip = mysqli_query($conn, "SELECT id FROM trips WHERE employee_id = '$id' AND end_time IS NULL");
    if (mysqli_num_rows($check_trip) > 0) {
        header("Location: ../views/employees.php?status=error&msg=" . urlencode("لا يمكن حذف موظف وهو في رحلة حالياً!"));
        exit();
    }

    $sql = "DELETE FROM employees WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../views/employees.php?status=success");
    } else {
        header("Location: ../views/employees.php?status=error&msg=" . urlencode("فشلت عملية الحذف بسبب ارتباط الموظف بسجلات أخرى."));
    }
} else {
    header("Location: ../views/employees.php");
}
?>