<?php include '../data/check_auth.php'; ?>
<?php 
include '../data/db.php'; 
include 'layout/header.php'; 

// جلب إحصائيات سريعة
$total_cars = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM cars"))['count'];
$out_cars = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM cars WHERE status='In-Trip'"))['count'];
$available_cars = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM cars WHERE status='Available'"))['count'];
?>

<script src="https://unpkg.com/html5-qrcode"></script>

<style>
    /* تحسينات إضافية خاصة بصفحة تسجيل الحركة */
    .stat-card {
        border-radius: 15px;
        transition: transform 0.3s ease;
        border: none;
    }
    .stat-card:hover { transform: translateY(-5px); }
    .scan-section { border-radius: 15px; overflow: hidden; }
    .table-responsive { border-radius: 12px; }
    #reader { border: 2px dashed #ccc !important; border-radius: 15px !important; }
    .fresh-gradient-red { background: linear-gradient(45deg, #d90429, #8d0801); }
    .fresh-gradient-blue { background: linear-gradient(45deg, #2b2d42, #515474); }
    .fresh-gradient-green { background: linear-gradient(45deg, #2d6a4f, #52b788); }
</style>

<div class="position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1080">
    <div id="tripToast" class="toast align-items-center text-white bg-danger border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="10000">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <span id="toastMessage">هذا الموظف في رحلة حالياً ولا يمكنه الخروج برحلة أخرى!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<div class="row g-3 mb-4 animate__animated animate__fadeIn">
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card stat-card fresh-gradient-blue text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="mb-0 opacity-75">إجمالي السيارات</p><h3 class="fw-bold mb-0"><?php echo $total_cars; ?></h3></div>
                <i class="fas fa-truck-moving fa-2x opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card stat-card fresh-gradient-red text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="mb-0 opacity-75">بالخارج (في رحلة)</p><h3 class="fw-bold mb-0"><?php echo $out_cars; ?></h3></div>
                <i class="fas fa-route fa-2x opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-4">
        <div class="card stat-card fresh-gradient-green text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="mb-0 opacity-75">متاحة داخل المخزن</p><h3 class="fw-bold mb-0"><?php echo $available_cars; ?></h3></div>
                <i class="fas fa-check-circle fa-2x opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-5 animate__animated animate__fadeInLeft">
        <div class="card shadow-sm border-0 scan-section">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0"><i class="fas fa-barcode me-2"></i>تسجيل حركة سيارة</h6>
                <div>
                    <button id="startBtn" class="btn btn-success btn-sm rounded-pill px-3" onclick="startCamera()">تشغيل الكاميرا</button>
                    <button id="stopBtn" class="btn btn-outline-light btn-sm rounded-pill px-3" style="display:none;" onclick="stopCamera()">إغلاق</button>
                </div>
            </div>
            <div class="card-body p-4">
                <div id="reader" class="mb-3 shadow-inner display-none" style="width: 100%; display:none;"></div>

                <form method="POST" action="index.php" id="scanForm" class="mb-3">
                    <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden border">
                        <span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="car_code" name="car_code" class="form-control border-0" placeholder="امسح أو اكتب الكود..." value="<?php echo isset($_POST['car_code']) ? $_POST['car_code'] : ''; ?>" required>
                        <input type="hidden" name="check_car" value="1">
                        <button class="btn btn-danger px-4" type="submit">فحص</button>
                    </div>
                </form>

                <?php 
                if(isset($_POST['check_car']) && !empty($_POST['car_code'])){
                    $code = mysqli_real_escape_string($conn, $_POST['car_code']);
                    $res = mysqli_query($conn, "SELECT * FROM cars WHERE code='$code'");
                    $car = mysqli_fetch_assoc($res);

                    if($car){
                        echo "<div class='alert alert-light border-start border-4 border-info d-flex align-items-center shadow-sm mb-3 animate__animated animate__pulse'>
                                <i class='fas fa-info-circle text-info fs-4 me-3'></i> 
                                <div>
                                    <span class='d-block small text-muted'>تفاصيل المركبة:</span>
                                    <b>{$car['type']}</b> | <span class='badge bg-dark'>{$car['plate_number']}</span>
                                </div>
                              </div>";
                        
                        if($car['status'] == 'Available'){
                            ?>
                            <form action="../data/process_trip.php" method="POST" class="animate__animated animate__fadeInUp p-3 rounded-4 bg-light border">
                                <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small"><i class="fas fa-user-tie me-1 text-danger"></i>السائق المسؤول:</label>
                                    <select name="employee_id" class="form-select shadow-sm" required>
                                        <option value="">-- اختر السائق --</option>
                                        <?php 
                                        $emps = mysqli_query($conn, "SELECT id, full_name FROM employees 
                                                                    WHERE status='Active' 
                                                                    AND id NOT IN (SELECT employee_id FROM trips WHERE end_time IS NULL)");
                                        if(mysqli_num_rows($emps) == 0) echo "<option disabled>لا يوجد سائقين متاحين حالياً</option>";
                                        while($e = mysqli_fetch_assoc($emps)) echo "<option value='{$e['id']}'>{$e['full_name']}</option>";
                                        ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small"><i class="fas fa-map-marker-alt me-1 text-danger"></i>الوجهة:</label>
                                    <input type="text" name="route" class="form-control shadow-sm" placeholder="مثال: مخزن أكتوبر" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-bold small">الوردية:</label>
                                        <select name="shift_type" class="form-select shadow-sm">
                                            <option value="Morning">صباحي</option>
                                            <option value="Night">مسائي</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold small">الحمولة:</label>
                                        <input type="text" name="direction" class="form-control shadow-sm" placeholder="اختياري">
                                    </div>
                                </div>
                                <button type="submit" name="out_trip" class="btn btn-danger w-100 py-2 fw-bold shadow">بدء الرحلة الآن <i class="fas fa-paper-plane ms-1"></i></button>
                            </form>
                            <?php
                        } else {
                            $trip_res = mysqli_query($conn, "SELECT id FROM trips WHERE car_id='{$car['id']}' AND end_time IS NULL LIMIT 1");
                            $trip = mysqli_fetch_assoc($trip_res);
                            ?>
                            <div class="alert alert-warning text-center fw-bold animate__animated animate__shakeX">السيارة خارج المقر حالياً</div>
                            <form action="../data/process_trip.php" method="POST" class="p-3 rounded-4 bg-light border">
                                <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">حالة إنهاء الرحلة:</label>
                                    <select name="trip_status" class="form-select shadow-sm">
                                        <option value="Completed">وردية كاملة</option>
                                        <option value="Half-Trip">نصف وردية</option>
                                    </select>
                                </div>
                                <button type="submit" name="in_trip" class="btn btn-success w-100 py-2 fw-bold shadow">تسجيل عودة السيارة <i class="fas fa-home ms-1"></i></button>
                            </form>
                            <?php
                        }
                    } else {
                        echo "<div class='alert alert-danger animate__animated animate__headShake text-center py-2'><i class='fas fa-times-circle me-2'></i>كود السيارة غير صحيح</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7 animate__animated animate__fadeInRight">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-broadcast-tower text-danger me-2"></i>المراقبة الحية للرحلات</h6>
                <span class="badge fresh-gradient-red px-3 py-2 rounded-pill"><?php echo $out_cars; ?> سيارات بالخارج</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="py-3">السيارة</th>
                                <th>السائق</th>
                                <th>وقت الخروج</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php 
                            $live = mysqli_query($conn, "SELECT trips.*, cars.type, cars.plate_number, cars.code, employees.full_name 
                                                       FROM trips 
                                                       JOIN cars ON trips.car_id = cars.id 
                                                       JOIN employees ON trips.employee_id = employees.id 
                                                       WHERE trips.end_time IS NULL ORDER BY trips.start_time DESC");
                            
                            while($l = mysqli_fetch_assoc($live)){
                                echo "<tr>
                                        <td class='text-start ps-3'>
                                            <div class='fw-bold text-dark'>{$l['type']}</div>
                                            <div class='text-muted' style='font-size:10px'>#{$l['code']} | {$l['plate_number']}</div>
                                        </td> 
                                        <td class='fw-semibold'>{$l['full_name']}</td>
                                        <td><i class='far fa-clock text-danger me-1'></i>".date('h:i A', strtotime($l['start_time']))."</td>
                                        <td><span class='badge bg-warning text-dark px-2 rounded-pill'><i class='fas fa-spinner fa-spin me-1'></i>في رحلة</span></td>
                                      </tr>";
                            }
                            if(mysqli_num_rows($live) == 0) echo "<tr><td colspan='4' class='text-center py-5 text-muted'>لا توجد رحلات نشطة حالياً</td></tr>";
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('error') && urlParams.get('error') === 'driver_busy') {
            const toastElement = document.getElementById('tripToast');
            const toast = new bootstrap.Toast(toastElement);
            toast.show();
        }
    };

    let html5QrcodeScanner;

    function startCamera() {
        document.getElementById('reader').style.display = 'block';
        document.getElementById('startBtn').style.display = 'none';
        document.getElementById('stopBtn').style.display = 'inline-block';

        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { fps: 15, qrbox: {width: 250, height: 150} }
        );
        html5QrcodeScanner.render(onScanSuccess);
    }

    function stopCamera() {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear().then(() => {
                document.getElementById('reader').style.display = 'none';
                document.getElementById('startBtn').style.display = 'inline-block';
                document.getElementById('stopBtn').style.display = 'none';
            });
        }
    }

    function onScanSuccess(decodedText, decodedResult) {
        document.getElementById('car_code').value = decodedText;
        html5QrcodeScanner.clear().then(() => {
            document.getElementById('scanForm').submit();
        });
    }
</script>

<?php include 'layout/footer.php'; ?>