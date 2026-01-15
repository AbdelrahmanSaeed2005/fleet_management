<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام فريش</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --crimson-red: #990000;
            --dark-red: #660000;
            --light-gray: #f8f9fa;
            --soft-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--light-gray);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        /* التصميم العصري للكارت */
        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 15px;
            box-shadow: var(--soft-shadow);
            background: #ffffff;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        /* الشعار والهوية */
        .brand-logo {
            color: var(--crimson-red);
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .brand-logo span {
            color: #333;
            font-weight: 400;
        }

        /* الحقول والأزرار */
        .form-label {
            font-weight: 600;
            color: #444;
            font-size: 0.9rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #eee;
            background-color: #fdfdfd;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(153, 0, 0, 0.1);
            border-color: var(--crimson-red);
            background-color: #fff;
        }

        .btn-fresh {
            background-color: var(--crimson-red);
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(153, 0, 0, 0.2);
        }

        .btn-fresh:hover {
            background-color: var(--dark-red);
            color: white;
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(102, 0, 0, 0.3);
        }

        /* أنميشن خلفية الصفحة */
        .bg-decoration {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(153,0,0,0.05) 0%, rgba(248,249,250,0) 70%);
            border-radius: 50%;
            z-index: -1;
        }
    </style>
</head>
<body>

    <div class="bg-decoration animate__animated animate__pulse animate__infinite" style="top: -10%; right: -5%;"></div>
    <div class="bg-decoration animate__animated animate__pulse animate__infinite animate__slow" style="bottom: -10%; left: -5%;"></div>

    <div class="container d-flex justify-content-center">
        <div class="card login-card animate__animated animate__fadeInUp">
            <div class="card-body p-4 p-md-5">
                
                <div class="text-center mb-5">
                    <div class="brand-logo animate__animated animate__bounceIn">
                        FRESH <span>Fleet</span>
                    </div>
                    <div class="mt-2 text-muted fw-semibold">نظام إدارة أسطول السيارات</div>
                </div>

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger border-0 shadow-sm py-2 small text-center animate__animated animate__shakeX">
                        <i class="fas fa-exclamation-circle me-1"></i> بيانات الدخول غير صحيحة!
                    </div>
                <?php endif; ?>

                <form action="../data/auth.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-user me-1 text-muted"></i> اسم المستخدم</label>
                        <input type="text" name="username" class="form-control" placeholder="أدخل اسم المستخدم" required autofocus>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-lock me-1 text-muted"></i> كلمة المرور</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-fresh w-100 mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i> دخول النظام
                    </button>
                    
                    <div class="text-center">
                        <small class="text-muted">© <?php echo date('Y'); ?> جميع الحقوق محفوظة لشركة فريش</small>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>