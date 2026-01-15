<?php
include 'db.php';

if (isset($_POST['submit'])) {
    // استقبال البيانات من الفورم وتأمينها
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $color = mysqli_real_escape_string($conn, $_POST['color']); // أضف هذا السطر مع بقية المتغيرات
    $plate_number = mysqli_real_escape_string($conn, $_POST['plate_number']);

    // 1. التحقق من عدم تكرار الكود أو رقم اللوحة
    $check_query = "SELECT * FROM cars WHERE code = '$code' OR plate_number = '$plate_number' LIMIT 1";
    $result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($result) > 0) {
        $existing_car = mysqli_fetch_assoc($result);
        if ($existing_car['code'] == $code) {
            $error = "كود السيارة موجود بالفعل!";
        } else {
            $error = "رقم اللوحة موجود بالفعل!";
        }
        header("Location: ../views/cars.php?status=error&msg=" . urlencode($error));
        exit();
    }

    // 2. جملة الـ INSERT المحدثة لتشمل عمود اللون
    $sql = "INSERT INTO cars (code, type, color, plate_number, status) 
            VALUES ('$code', '$type', '$color', '$plate_number', 'Available')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../views/cars.php?status=success");
    } else {
        header("Location: ../views/cars.php?status=error&msg=" . urlencode("حدث خطأ أثناء الحفظ"));
    }
}
?>