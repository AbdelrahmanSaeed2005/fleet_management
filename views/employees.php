<?php include '../data/check_auth.php'; ?>
<?php 
include '../data/db.php'; 
include 'layout/header.php'; 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --crimson-red: #8d0801; /* لون أحمر داكن */
        --light-gray: #f8f9fa;
        --soft-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    body {
        font-family: 'Cairo', sans-serif;
        background-color: var(--light-gray);
    }

    .main-card {
        border: none;
        border-radius: 15px;
        box-shadow: var(--soft-shadow);
        background: #ffffff;
    }

    /* تنسيق رأس الجدول باللون الأحمر الداكن */
    .table thead th {
        background-color: var(--crimson-red) !important;
        color: white;
        font-weight: 600;
        border: none;
        padding: 15px;
    }

    .table-hover tbody tr {
        transition: all 0.3s ease;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(141, 8, 1, 0.03) !important;
        transform: scale(1.002);
    }

    /* تنسيق الأزرار كأيقونات دائرية */
    .btn-icon {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 2px;
        transition: 0.3s;
    }

    .btn-add {
        background-color: var(--crimson-red);
        color: white;
        border-radius: 10px;
        padding: 10px 20px;
        border: none;
        box-shadow: 0 4px 10px rgba(141, 8, 1, 0.2);
    }

    .btn-add:hover {
        background-color: #660708;
        color: white;
        transform: translateY(-2px);
    }

    .badge-active {
        background-color: rgba(25, 135, 84, 0.1);
        color: #198754;
        border: 1px solid #198754;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
    }
</style>

<div class="container-fluid py-4 animate__animated animate__fadeInUp">
    
    <div class="row align-items-center mb-4 g-3">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark m-0">
                <i class="fas fa-user-tie me-2 text-danger"></i>إدارة الموظفين (السائقين)
            </h3>
        </div>
        <div class="col-12 col-md-6 text-md-end text-start">
            <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="fas fa-plus-circle me-1"></i> إضافة موظف جديد
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i> تمت العملية بنجاح!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card main-card overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم الكامل</th>
                            <th>رقم الهاتف</th>
                            <th>العنوان</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM employees ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                        <td class='fw-bold text-muted'>{$row['id']}</td>
                                        <td class='fw-bold'>{$row['full_name']}</td>
                                        <td><span class='badge bg-light text-dark border'>{$row['phone']}</span></td>
                                        <td class='text-muted small'>{$row['address']}</td>
                                        <td><span class='badge badge-active fw-normal p-2'><i class='fas fa-circle me-1' style='font-size: 8px;'></i> نشط</span></td>
                                        <td>
                                            <a href='attendance_form.php?id={$row['id']}' class='btn btn-icon btn-primary' title='حضور'>
                                                <i class='fas fa-clock'></i>
                                            </a>
                                            <a href='../data/delete_employee.php?id={$row['id']}' class='btn btn-icon btn-danger' onclick='return confirm(\"هل أنت متأكد من حذف هذا الموظف نهائياً؟\")' title='حذف'>
                                                <i class='fas fa-trash-alt'></i>
                                            </a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-5 text-muted'>لا يوجد موظفين مسجلين حالياً</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addEmployeeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <form action="../data/save_employee.php" method="POST">
                <div class="modal-header border-0 bg-light rounded-top">
                    <h5 class="modal-title fw-bold">إضافة موظف جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">الاسم الكامل</label>
                        <input type="text" name="full_name" class="form-control p-2 border-0 bg-light rounded-3" placeholder="أدخل الاسم الرباعي" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">رقم الهاتف</label>
                        <input type="text" name="phone" class="form-control p-2 border-0 bg-light rounded-3" placeholder="012XXXXXXXX" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">العنوان</label>
                        <textarea name="address" class="form-control p-2 border-0 bg-light rounded-3" rows="3" placeholder="أدخل العنوان بالتفصيل"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" name="submit" class="btn btn-add px-4">حفظ البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>