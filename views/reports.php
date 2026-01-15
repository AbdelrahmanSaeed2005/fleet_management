<?php include '../data/check_auth.php'; ?>
<?php 
include '../data/db.php'; 
include 'layout/header.php'; 
?>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    :root {
        --crimson-red: #990000;
        --dark-red: #660000;
        --light-bg: #f8f9fa;
        --card-radius: 15px;
        --soft-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    body {
        font-family: 'Cairo', sans-serif;
        background-color: var(--light-bg);
    }

    /* تأثيرات العناوين */
    .report-title {
        color: var(--dark-red);
        font-weight: 700;
        position: relative;
        display: inline-block;
        padding-bottom: 10px;
    }

    /* تنسيق الكروت */
    .main-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: var(--soft-shadow);
        background: white;
        overflow: hidden;
    }

    /* تنسيق الجدول */
    .table {
        margin-bottom: 0;
    }

    .table thead {
        background: linear-gradient(45deg, var(--dark-red), var(--crimson-red)) !important;
        color: white;
    }

    .table thead th {
        border: none;
        padding: 15px;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .table-hover tbody tr {
        transition: background-color 0.3s ease;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(153, 0, 0, 0.02) !important;
    }

    /* تنسيق الأزرار (أيقونات فقط في الشاشات الصغيرة) */
    .btn-report {
        background-color: transparent;
        color: var(--crimson-red);
        border: 1px solid var(--crimson-red);
        border-radius: 8px;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-report:hover {
        background-color: var(--crimson-red);
        color: white;
    }

    /* إخفاء النص في الجوال */
    @media (max-width: 768px) {
        .btn-report span {
            display: none;
        }
        .btn-report {
            padding: 8px 12px;
        }
    }

    /* أنميشن الـ Badge */
    .stat-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
</style>

<div class="container-fluid py-4 animate__animated animate__fadeInUp">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6 col-12">
            <h3 class="report-title m-0">
                <i class="fas fa-file-invoice-dollar me-2"></i>تقارير ورديات السيارات
            </h3>
        </div>
        <div class="col-md-6 col-12 text-md-end mt-3 mt-md-0">
            <span class="text-muted small fw-bold">تاريخ التقرير: <?php echo date('Y-m-d'); ?></span>
        </div>
    </div>

    <div class="card main-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>السيارة</th>
                            <th>رقم اللوحة</th>
                            <th>إجمالي الرحلات</th>
                            <th>ورديات كاملة</th>
                            <th>نصف وردية</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT cars.id, cars.type, cars.plate_number, 
                                  COUNT(trips.id) as total_trips,
                                  SUM(CASE WHEN trips.trip_status = 'Completed' THEN 1 ELSE 0 END) as full_shifts,
                                  SUM(CASE WHEN trips.trip_status = 'Half-Trip' THEN 1 ELSE 0 END) as half_shifts
                                  FROM cars 
                                  LEFT JOIN trips ON cars.id = trips.car_id 
                                  GROUP BY cars.id";
                        
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                        <td>
                                            <div class='fw-bold text-dark'>{$row['type']}</div>
                                        </td>
                                        <td>
                                            <span class='badge bg-light text-dark border'>{$row['plate_number']}</span>
                                        </td>
                                        <td>
                                            <span class='stat-badge bg-secondary bg-opacity-10 text-secondary'>{$row['total_trips']}</span>
                                        </td>
                                        <td>
                                            <span class='stat-badge bg-success bg-opacity-10 text-success'>{$row['full_shifts']}</span>
                                        </td>
                                        <td>
                                            <span class='stat-badge bg-warning bg-opacity-10 text-warning'>{$row['half_shifts']}</span>
                                        </td>
                                        <td>
                                            <a href='print_car_report.php?car_id={$row['id']}' target='_blank' class='btn btn-sm btn-report shadow-sm' title='طباعة كشف الشهر'>
                                                <i class='fas fa-file-pdf'></i> <span>طباعة كشف الشهر</span>
                                            </a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='py-5 text-muted'>لا توجد بيانات متاحة للتقارير حالياً</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // تأثير ظهور تدريجي لصفوف الجدول
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach((row, index) => {
            row.style.animation = `fadeInUp ${0.3 + (index * 0.1)}s ease forwards`;
        });
    });
</script>

<?php include 'layout/footer.php'; ?>