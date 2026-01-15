<?php include '../data/check_auth.php'; ?>
<?php 
include '../data/db.php'; 
include 'layout/header.php'; 

// منطق البحث
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    :root {
        --crimson-red: #8d0801;
        --dark-red: #660708;
        --light-bg: #f8f9fa;
    }
    body { background-color: var(--light-bg); font-family: 'Cairo', sans-serif; }
    .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; }
    .btn-primary { background-color: var(--crimson-red); border-color: var(--crimson-red); border-radius: 10px; }
    .btn-primary:hover { background-color: var(--dark-red); border-color: var(--dark-red); }
    .table thead { background-color: var(--crimson-red) !important; color: white; }
    .table-responsive { border-radius: 15px; overflow: hidden; }
    .form-control { border-radius: 10px; border: 1px solid #ddd; padding: 10px; }
    .badge { padding: 8px 12px; border-radius: 8px; }
    .animate-up { animation: fadeInUp; animation-duration: 0.8s; }
</style>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <div id="successToast" class="toast align-items-center text-white bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-check-circle me-2"></i> تمت العملية بنجاح!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
    <div id="errorToast" class="toast align-items-center text-white bg-danger border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-exclamation-triangle me-2"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="container-fluid py-4 animate-up">
    <div class="row align-items-center mb-4 g-3">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold mb-0" style="color: var(--crimson-red);">
                <i class="fas fa-car-side me-2"></i> إدارة أسطول السيارات
            </h3>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addCarModal">
                <i class="fas fa-plus-circle me-1"></i> إضافة سيارة جديدة
            </button>
        </div>
    </div>

    <div class="row mb-4 animate-up" style="animation-delay: 0.2s;">
        <div class="col-lg-5 col-md-8">
            <form method="GET" action="cars.php" class="card p-2 border-0 shadow-sm">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-0 bg-transparent" placeholder="رقم اللوحة، النوع، أو الكود..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-dark px-4 ms-1 rounded-3" type="submit"><i class="fas fa-search"></i></button>
                    <?php if(!empty($search)): ?>
                        <a href="cars.php" class="btn btn-outline-secondary border-0 ms-1 rounded-3"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm animate-up" style="animation-delay: 0.4s;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th class="py-3">الكود</th>
                            <th class="py-3">النوع</th>
                            <th class="py-3">اللون</th>
                            <th class="py-3">رقم اللوحة</th>
                            <th class="py-3">الباركود</th>
                            <th class="py-3">الحالة</th>
                            <th class="py-3">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM cars";
                        if (!empty($search)) {
                            $query .= " WHERE code LIKE '%$search%' 
                                       OR type LIKE '%$search%' 
                                       OR plate_number LIKE '%$search%'";
                        }
                        $query .= " ORDER BY id DESC";
                        
                        $result = mysqli_query($conn, $query);
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)) {
                                $barcodeUrl = "https://bwipjs-api.metafloor.com/?bcid=code128&text=" . $row['code'] . "&scale=2&rotate=N&includetext";
                                ?>
                                <tr>
                                    <td class="fw-bold text-dark fs-5"><?php echo $row['code']; ?></td>
                                    <td><span class="fw-bold"><?php echo $row['type']; ?></span></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo ($row['color'] ?? 'غير محدد'); ?></span></td>
                                    <td><span class="badge bg-dark"><?php echo $row['plate_number']; ?></span></td>
                                    <td><img src="<?php echo $barcodeUrl; ?>" class="img-fluid rounded" style="max-height:35px; min-width: 100px;"></td>
                                    <td>
                                        <?php 
                                        if($row['status'] == 'Available') echo "<span class='badge bg-success'><i class='fas fa-check me-1'></i> متاحة</span>";
                                        elseif($row['status'] == 'In-Trip') echo "<span class='badge bg-warning text-dark'><i class='fas fa-route me-1'></i> في رحلة</span>";
                                        else echo "<span class='badge bg-danger'><i class='fas fa-tools me-1'></i> عطل</span>";
                                        ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="print_barcode.php?code=<?php echo $row['code']; ?>&type=<?php echo urlencode($row['type']); ?>" target="_blank" class="btn btn-sm btn-outline-dark border-0 rounded-circle me-1" title="طباعة">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <a href="../data/delete_car.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick="return confirm('هل أنت متأكد من حذف هذه السيارة نهائياً؟')" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center py-5 text-muted'><i class='fas fa-search me-2 fa-2x d-block mb-3 opacity-25'></i> لا توجد نتائج مطابقة</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade animate__animated animate__zoomIn" id="addCarModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <form action="../data/save_car.php" method="POST">
                <div class="modal-header border-0 bg-light" style="border-radius: 15px 15px 0 0;">
                    <h5 class="modal-title fw-bold" style="color: var(--crimson-red);">بيانات السيارة الجديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">كود السيارة</label>
                            <input type="text" name="code" class="form-control shadow-sm" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">رقم اللوحة</label>
                            <input type="text" name="plate_number" class="form-control shadow-sm" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label small fw-bold">نوع السيارة</label>
                            <input type="text" name="type" class="form-control shadow-sm" placeholder="مثلاً: تويوتا هاي لوكس" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label small fw-bold">اللون</label>
                            <input type="text" name="color" class="form-control shadow-sm">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" name="submit" class="btn btn-primary px-4 shadow">حفظ السيارة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var toastElList = [].slice.call(document.querySelectorAll('.toast'))
    var toastList = toastElList.map(function (toastEl) {
        let delayTime = toastEl.id === 'errorToast' ? 8000 : 3000;
        var t = new bootstrap.Toast(toastEl, { delay: delayTime });
        t.show();
        return t;
    });
});
</script>