<?php include '../data/check_auth.php'; ?>
<?php 
include '../data/db.php'; 
include 'layout/header.php'; 

// دالة مخصصة لتحويل الوقت لنظام 12 ساعة بالعربي
function formatDateTimeAr($datetime) {
    if (!$datetime || $datetime == '0000-00-00 00:00:00') return '---';
    
    $datePart = date('Y-m-d', strtotime($datetime));
    $timePart = date('h:i A', strtotime($datetime));
    $timePartAr = str_replace(['AM', 'PM'], ['ص', 'م'], $timePart);
    
    return $datePart . ' ' . $timePartAr;
}

// استقبال قيم الفلترة من الفورم
$search_code = isset($_GET['search_code']) ? $_GET['search_code'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-01'); 
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d');
$shift_filter = isset($_GET['shift_filter']) ? $_GET['shift_filter'] : 'الكل';

// تعديل الاستعلام
$query_string = "SELECT trips.*, cars.code, cars.type, cars.plate_number, employees.full_name AS driver_name 
                 FROM trips 
                 JOIN cars ON trips.car_id = cars.id 
                 LEFT JOIN employees ON trips.employee_id = employees.id 
                 WHERE trips.start_time BETWEEN '$date_from 00:00:00' AND '$date_to 23:59:59'";

if ($search_code != '') {
    $query_string .= " AND cars.code LIKE '%$search_code%'";
}
if ($shift_filter != 'الكل') {
    $query_string .= " AND trips.shift_type = '$shift_filter'";
}

$query_string .= " ORDER BY trips.start_time DESC";
$result = mysqli_query($conn, $query_string);
?>

<style>
    :root {
        --fresh-red: #d90429;
        --dark-crimson: #8d0801;
    }
    .main-card {
        background: #fff;
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    .filter-section {
        background: #fdfdfd;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #f1f1f1;
    }
    .table thead th {
        background-color: var(--dark-crimson);
        color: #fff;
        font-weight: 600;
        padding: 15px;
        border: none;
        white-space: nowrap;
    }
    .table tbody td {
        padding: 12px 15px;
        vertical-align: middle;
        color: #444;
        border-bottom: 1px solid #f8f9fa;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(217, 4, 41, 0.02);
        transition: 0.3s;
    }
    .badge-shift {
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
    }
    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: 0.2s;
    }
    .form-control, .form-select {
        border-radius: 10px;
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
    }
    .form-control:focus {
        border-color: var(--fresh-red);
        box-shadow: 0 0 0 0.2rem rgba(217, 4, 41, 0.1);
    }
</style>

<div class="main-card p-4 animate__animated animate__fadeIn">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-dark m-0"><i class="fas fa-clipboard-list text-danger me-2"></i>سجل حضور السيارات</h4>
            <p class="text-muted small mb-0">مراقبة وتتبع حركات الخروج والعودة</p>
        </div>
        <button type="button" id="bulkDeleteBtn" class="btn btn-danger animate__animated animate__shakeX" style="display: none;" onclick="bulkDelete()">
            <i class="fas fa-trash-alt me-2"></i> حذف السجلات المختارة
        </button>
    </div>

    <div class="filter-section mb-4">
        <form method="GET" action="" class="row g-3 align-items-end">
            <div class="col-6 col-md-2">
                <label class="form-label small fw-bold">بحث بالكود</label>
                <div class="input-group">
                    <input type="text" name="search_code" class="form-control shadow-sm" value="<?php echo $search_code; ?>" placeholder="مثلاً: 101">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-bold">من تاريخ</label>
                <input type="date" name="date_from" class="form-control shadow-sm" value="<?php echo $date_from; ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-bold">إلى تاريخ</label>
                <input type="date" name="date_to" class="form-control shadow-sm" value="<?php echo $date_to; ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-bold">الوردية</label>
                <select name="shift_filter" class="form-select shadow-sm">
                    <option value="الكل" <?php if($shift_filter == 'الكل') echo 'selected'; ?>>الكل</option>
                    <option value="Morning" <?php if($shift_filter == 'Morning') echo 'selected'; ?>>صباحي</option>
                    <option value="Night" <?php if($shift_filter == 'Night') echo 'selected'; ?>>مسائي</option>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <div class="row g-2">
                    <div class="col-8">
                        <button type="submit" class="btn btn-danger w-100 shadow-sm fw-bold">
                            <i class="fas fa-filter me-2"></i> تصفية النتائج
                        </button>
                    </div>
                    <div class="col-4">
                        <button type="button" onclick="window.location.href='attendance_log.php'" class="btn btn-outline-secondary w-100 shadow-sm">
                            مسح
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <form id="bulkDeleteForm" action="../data/delete_trip.php" method="POST">
        <div class="table-responsive shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <table class="table table-hover mb-0">
                <thead>
                    <tr class="text-center">
                        <th style="width: 50px;">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th>كود السيارة</th>
                        <th>السائق</th> 
                        <th>خط السير</th>
                        <th>نوع المركبة</th>
                        <th>الوردية</th>
                        <th>وقت الخروج</th>
                        <th>وقت العودة</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="text-center">
                        <td>
                            <input type="checkbox" name="trip_ids[]" value="<?php echo $row['id']; ?>" class="form-check-input trip-checkbox">
                        </td>
                        <td><span class="badge bg-light text-primary border px-3 py-2 fw-bold">#<?php echo $row['code']; ?></span></td>
                        <td class="text-start">
                            <div class="fw-bold"><?php echo !empty($row['driver_name']) ? $row['driver_name'] : '<span class="text-muted small fst-italic">غير محدد</span>'; ?></div>
                        </td>
                        <td><span class="small"><?php echo $row['route']; ?></span></td>
                        <td><span class="text-secondary small fw-bold"><?php echo $row['type']; ?></span></td>
                        <td>
                            <?php 
                                $shift_class = ($row['shift_type'] == 'Morning') ? 'bg-warning text-dark' : 'bg-dark text-white';
                                $shift_label = ($row['shift_type'] == 'Morning') ? 'صباحي' : 'مسائي';
                            ?>
                            <span class="badge badge-shift <?php echo $shift_class; ?>"><?php echo $shift_label; ?></span>
                        </td>
                        <td class="small fw-bold text-muted"><?php echo formatDateTimeAr($row['start_time']); ?></td>
                        <td class="small fw-bold">
                            <?php 
                                if($row['end_time']) {
                                    echo '<span class="text-success">'.formatDateTimeAr($row['end_time']).'</span>';
                                } else {
                                    echo '<span class="badge bg-soft-danger text-danger border border-danger"><i class="fas fa-truck-moving fa-beat-fade me-1"></i> بالخارج</span>';
                                }
                            ?>
                        </td>
                        <td>
                            <a href="../data/delete_trip.php?id=<?php echo $row['id']; ?>" class="btn-action btn btn-outline-danger shadow-sm" title="حذف السجل" onclick="return confirm('هل أنت متأكد من حذف هذا السجل؟')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3 d-block mx-auto">
                                <span class="text-muted">لا توجد بيانات تطابق عمليات البحث الحالية</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </form>
</div>

<script>
// تحديد/إلغاء تحديد الكل
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.trip-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = this.checked;
        cb.closest('tr').classList.toggle('table-active', this.checked);
    });
    toggleDeleteBtn();
});

// مراقبة صناديق التحديد
document.querySelectorAll('.trip-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        this.closest('tr').classList.toggle('table-active', this.checked);
        toggleDeleteBtn();
    });
});

function toggleDeleteBtn() {
    const checkedCount = document.querySelectorAll('.trip-checkbox:checked').length;
    const delBtn = document.getElementById('bulkDeleteBtn');
    if(checkedCount > 0) {
        delBtn.style.display = 'inline-block';
        delBtn.innerHTML = `<i class="fas fa-trash-alt me-2"></i> حذف (${checkedCount}) سجل`;
    } else {
        delBtn.style.display = 'none';
    }
}

function bulkDelete() {
    if(confirm('تحذير! هل أنت متأكد من حذف جميع السجلات المختارة؟ لا يمكن التراجع عن هذا الإجراء.')) {
        document.getElementById('bulkDeleteForm').submit();
    }
}
</script>

<?php include 'layout/footer.php'; ?>