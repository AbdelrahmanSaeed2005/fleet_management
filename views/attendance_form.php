<?php 
include '../data/check_auth.php'; 
include '../data/db.php'; 

// --- 1. كود المعالجة (منطق PHP كما هو بدون تعديل) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['emp_id'])) {
    $emp_id_post = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $action = $_POST['action'];
    $today_dt = date('Y-m-d');
    $now_dt = date('Y-m-d H:i:s');

    if ($action == 'check_in') {
        $check = mysqli_query($conn, "SELECT id FROM attendance WHERE employee_id = '$emp_id_post' AND check_out IS NULL");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO attendance (employee_id, date, check_in) VALUES ('$emp_id_post', '$today_dt', '$now_dt')");
        }
    } 
    elseif ($action == 'check_out') {
        $res = mysqli_query($conn, "SELECT id, check_in FROM attendance WHERE employee_id = '$emp_id_post' AND check_out IS NULL ORDER BY id DESC LIMIT 1");
        $data = mysqli_fetch_assoc($res);
        if ($data) {
            $id = $data['id'];
            $start = new DateTime($data['check_in']);
            $end = new DateTime($now_dt);
            $diff = $start->diff($end);
            $hours = round($diff->h + ($diff->i / 60), 2);
            mysqli_query($conn, "UPDATE attendance SET check_out = '$now_dt', work_hours = '$hours' WHERE id = '$id'");
        }
    }
    header("Location: attendance_form.php?id=" . $emp_id_post);
    exit();
}

include 'layout/header.php'; 

// --- 2. جلب البيانات للعرض (منطق PHP كما هو) ---
if(!isset($_GET['id'])) { 
    echo "<div class='alert alert-danger text-center mt-5 p-4 rounded-3 shadow'>خطأ: لم يتم تحديد موظف.</div>";
    exit();
}

$emp_id = mysqli_real_escape_string($conn, $_GET['id']);
$emp_res = mysqli_query($conn, "SELECT full_name FROM employees WHERE id = '$emp_id'");
$emp_data = mysqli_fetch_assoc($emp_res);
$today = date('Y-m-d');

function formatTimeAr($time) {
    if (!$time || $time == '0000-00-00 00:00:00' || $time == '') return '---';
    return str_replace(['AM', 'PM'], ['ص', 'م'], date('h:i A', strtotime($time)));
}

$att_res = mysqli_query($conn, "SELECT * FROM attendance WHERE employee_id = '$emp_id' AND check_out IS NULL ORDER BY id DESC LIMIT 1");
$active_session = mysqli_fetch_assoc($att_res);
$history_res = mysqli_query($conn, "SELECT * FROM attendance WHERE employee_id = '$emp_id' ORDER BY date DESC, id DESC LIMIT 10");
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

<style>
    :root {
        --crimson-red: #990000;
        --dark-red: #660000;
        --light-gray: #f8f9fa;
    }

    body {
        font-family: 'Cairo', sans-serif;
        background-color: var(--light-gray);
    }

    .smart-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
    }

    .header-gradient {
        background: linear-gradient(45deg, var(--dark-red), var(--crimson-red));
        color: white;
        padding: 25px;
    }

    #clock {
        font-size: 3.5rem;
        letter-spacing: 2px;
        color: var(--dark-red);
        text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
    }

    .btn-action {
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        font-weight: bold;
        text-transform: uppercase;
    }

    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
    }

    .table thead th {
        background-color: var(--dark-red) !important;
        color: white;
        border: none;
        font-weight: 600;
        padding: 15px;
    }

    .table-responsive {
        border-radius: 0 0 15px 15px;
    }

    .status-badge {
        font-size: 0.85rem;
        padding: 8px 15px;
        border-radius: 30px;
    }

    .animate-pulse-red {
        animation: pulse-red 2s infinite;
    }

    @keyframes pulse-red {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(153, 0, 0, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(153, 0, 0, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(153, 0, 0, 0); }
    }
</style>

<div class="container py-5 animate__animated animate__fadeInUp">
    <div class="card smart-card mx-auto border-0 mb-5" style="max-width: 550px;">
        <div class="header-gradient text-center shadow-sm">
            <h5 class="mb-1 opacity-75">شاشة الحضور الذكية</h5>
            <h3 class="fw-bold mb-0 text-warning"><?php echo $emp_data['full_name']; ?></h3>
        </div>
        
        <div class="card-body text-center p-5">
            <div class="clock-container mb-4">
                <h2 class="fw-bold mb-0" id="clock"><?php echo date('h:i:s A'); ?></h2>
                <div class="d-flex justify-content-center align-items-center mt-2">
                    <i class="fas fa-calendar-alt me-2 text-muted"></i>
                    <span class="text-muted fw-semibold"><?php echo $today; ?></span>
                </div>
            </div>

            <form action="" method="POST" id="attendanceForm">
                <input type="hidden" name="emp_id" value="<?php echo $emp_id; ?>">
                
                <?php if (!$active_session): ?>
                    <div class="alert alert-light border-0 py-3 mb-4 rounded-3 bg-opacity-50 shadow-sm animate__animated animate__fadeIn">
                        <i class="fas fa-info-circle text-primary me-2"></i>جاهز لبدء وردية جديدة
                    </div>
                    <button type="submit" name="action" value="check_in" class="btn btn-success btn-lg w-100 py-3 shadow btn-action">
                        <i class="fas fa-fingerprint me-2"></i> تسجيل حضور (Check In)
                    </button>
                <?php else: ?>
                    <div class="alert bg-light border-start border-warning border-4 mb-4 shadow-sm animate__animated animate__pulse animate__infinite">
                        <span class="d-block text-muted small">الوردية الحالية بدأت في</span>
                        <strong class="text-dark fs-4"><?php echo formatTimeAr($active_session['check_in']); ?></strong>
                    </div>
                    <button type="submit" name="action" value="check_out" class="btn btn-danger btn-lg w-100 py-3 shadow btn-action animate-pulse-red">
                        <i class="fas fa-sign-out-alt me-2"></i> تسجيل انصراف (Check Out)
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card smart-card border-0 animate__animated animate__fadeInUp animate__delay-1s">
        <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark"><i class="fas fa-history me-2 text-danger"></i>سجل الورديات الأخير</span>
            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">آخر 10 حركات</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 text-center align-middle">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>وقت البدء</th>
                            <th>وقت الانتهاء</th>
                            <th>مدة العمل</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($history_res) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($history_res)): ?>
                                <tr <?php echo (!$row['check_out']) ? 'class="table-warning fw-bold"' : ''; ?>>
                                    <td class="text-muted fw-semibold"><?php echo $row['date']; ?></td>
                                    <td><span class="text-success fw-bold"><i class="fas fa-arrow-right small me-1"></i><?php echo formatTimeAr($row['check_in']); ?></span></td>
                                    <td><span class="text-danger fw-bold"><i class="fas fa-arrow-left small me-1"></i><?php echo formatTimeAr($row['check_out']); ?></span></td>
                                    <td>
                                        <?php if($row['check_out']): ?>
                                            <span class="status-badge bg-primary bg-opacity-10 text-primary fw-bold">
                                                <i class="fas fa-clock me-1"></i><?php echo $row['work_hours']; ?> ساعة
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge bg-warning bg-opacity-25 text-dark fw-bold d-inline-block animate__animated animate__flash animate__infinite">
                                                <i class="fas fa-briefcase me-1"></i>قيد العمل الآن
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="py-5 text-muted">
                                    <i class="fas fa-folder-open d-block fs-1 opacity-25 mb-3"></i>
                                    لا يوجد سجلات سابقة لهذا الموظف
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4">
        <a href="employees.php" class="btn btn-link text-secondary text-decoration-none hover-link">
            <i class="fas fa-chevron-right me-1"></i> العودة لقائمة الموظفين
        </a>
    </div>
</div>

<script>
    // تحديث الساعة حياً (نفس الوظيفة البرمجية السابقة)
    setInterval(() => {
        const now = new Date();
        document.getElementById('clock').innerText = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }, 1000);
</script>

<?php include 'layout/footer.php'; ?>