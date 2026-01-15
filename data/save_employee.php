<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "INSERT INTO employees (full_name, phone, address) VALUES ('$full_name', '$phone', '$address')";

    if (mysqli_query($conn, $sql)) {
        // العودة لصفحة الموظفين مع رسالة نجاح
        header("Location: ../views/employees.php?status=success");
    } else {
        echo "خطأ في الحفظ: " . mysqli_error($conn);
    }
}
?>