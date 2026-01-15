<?php include '../data/check_auth.php'; ?>
<?php 
include '../data/db.php'; 

if(!isset($_GET['car_id'])) die("خطأ في الوصول");

$car_id = $_GET['car_id'];
$car_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE id='$car_id'"));

// جلب ورديات الشهر الحالي
$current_month = date('m');
$current_year = date('Y');
$query = "SELECT trips.*, employees.full_name 
          FROM trips 
          JOIN employees ON trips.employee_id = employees.id 
          WHERE trips.car_id = '$car_id' 
          AND MONTH(trips.start_time) = '$current_month' 
          AND YEAR(trips.start_time) = '$current_year'
          ORDER BY trips.start_time DESC";
$trips = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير ورديات - <?php echo $car_info['plate_number']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <style>
        body { background: white; padding: 30px; }
        .report-header { border-bottom: 2px solid #000; margin-bottom: 20px; padding-bottom: 10px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="text-center no-print mb-4">
        <button onclick="window.print()" class="btn btn-primary">إضغط لطباعة التقرير</button>
        <a href="reports.php" class="btn btn-secondary">العودة للتقارير</a>
    </div>

    <div class="report-header d-flex justify-content-between align-items-center">
        <div>
            <h2>كشف ورديات سيارة</h2>
            <h5>نوع السيارة: <?php echo $car_info['type']; ?></h5>
            <h5>رقم اللوحة: <?php echo $car_info['plate_number']; ?></h5>
        </div>
        <div class="text-end">
            <p>تاريخ التقرير: <?php echo date('Y/m/d'); ?></p>
            <p>الشهر: <?php echo date('F Y'); ?></p>
        </div>
    </div>

    <table class="table table-bordered border-dark text-center">
        <thead class="table-light">
            <tr>
                <th>التاريخ</th>
                <th>السائق</th>
                <th>خط السير</th>
                <th>وقت الخروج</th>
                <th>وقت العودة</th>
                <th>الحالة</th>
            </tr>
        </thead>
<tbody>
    <?php while($t = mysqli_fetch_assoc($trips)): ?>
    <tr>
        <td><?php echo date('Y-m-d', strtotime($t['start_time'])); ?></td>
        <td><?php echo $t['full_name']; ?></td>
        <td><?php echo $t['route']; ?></td>
        
        <td>
            <?php 
                $start_time = date('h:i A', strtotime($t['start_time']));
                echo str_replace(['AM', 'PM'], ['ص', 'م'], $start_time); 
            ?>
        </td>
        
        <td>
            <?php 
                if($t['end_time']) {
                    $end_time = date('h:i A', strtotime($t['end_time']));
                    echo str_replace(['AM', 'PM'], ['ص', 'م'], $end_time);
                } else {
                    echo '---';
                }
            ?>
        </td>

        <td>
            <?php 
                if($t['trip_status'] == 'Completed') echo "وردية كاملة";
                elseif($t['trip_status'] == 'Half-Trip') echo "نصف وردية";
                else echo "لم تعد بعد";
            ?>
        </td>
    </tr>
    <?php endwhile; ?>
</tbody>
    </table>

    <div class="mt-5 d-flex justify-content-between">
        <div class="text-center">توقيع موظف الحركة<br>....................</div>
        <div class="text-center">ختم الإدارة<br>....................</div>
    </div>

</body>
</html>