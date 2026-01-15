<?php
// fleet_management/data/delete_car.php
include 'db.php';
include 'check_auth.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // تحقق أولاً إذا كانت السيارة في رحلة حالياً لمنع حذفها
    $check_trip = mysqli_query($conn, "SELECT status FROM cars WHERE id = '$id'");
    $car = mysqli_fetch_assoc($check_trip);

    if ($car['status'] == 'In-Trip') {
        header("Location: ../views/cars.php?status=error&msg=" . urlencode("لا يمكن حذف سيارة وهي في رحلة حالياً!"));
        exit();
    }

    $sql = "DELETE FROM cars WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../views/cars.php?status=success");
    } else {
        header("Location: ../views/cars.php?status=error&msg=" . urlencode("فشلت عملية الحذف: " . mysqli_error($conn)));
    }
} else {
    header("Location: ../views/cars.php");
}
?>