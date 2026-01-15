<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة أسطول فريش - FRESH</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --fresh-red: #d90429;
            --dark-crimson: #8d0801;
            --sidebar-bg: #1a1d23;
            --light-gray: #f8f9fa;
            --soft-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --sidebar-width: 260px;
        }

        body { 
            font-family: 'Cairo', sans-serif; 
            background-color: var(--light-gray);
            color: #333;
            overflow-x: hidden;
            margin: 0;
        }

        /* --- Sidebar Desktop --- */
        .sidebar { 
            width: var(--sidebar-width);
            min-height: 100vh; 
            background: var(--sidebar-bg); 
            position: fixed;
            right: 0;
            top: 0;
            z-index: 1050;
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            padding: 25px 20px;
            text-align: center;
            background: #111418;
            font-size: 20px;
        }
        .sidebar-brand b { color: #fff; }
        .sidebar-brand span { color: var(--fresh-red); }

        .sidebar nav a { 
            color: #adb5bd; 
            text-decoration: none; 
            padding: 12px 20px; 
            display: flex;
            align-items: center;
            transition: 0.3s;
            border-right: 4px solid transparent;
            font-size: 0.9rem;
        }

        .sidebar nav a i { width: 30px; font-size: 1.1rem; }

        .sidebar nav a:hover, .sidebar nav a.active { 
            background: rgba(217, 4, 41, 0.1);
            color: #fff; 
            border-right-color: var(--fresh-red);
        }

        /* --- Main Content Layout --- */
        .main-wrapper {
            margin-right: var(--sidebar-width);
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        .main-content { padding: 20px; }

        /* --- Mobile Navigation Bar --- */
        .mobile-top-bar {
            display: none;
            background: var(--sidebar-bg);
            padding: 12px 20px;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--soft-shadow);
        }

        /* --- UI Elements --- */
        .top-navbar {
            background: #fff;
            padding: 12px 25px;
            box-shadow: var(--soft-shadow);
            margin-bottom: 25px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .custom-card {
            background: #fff;
            border-radius: 15px;
            border: none;
            box-shadow: var(--soft-shadow);
            padding: 20px;
            transition: transform 0.3s ease;
        }

        /* --- Table Styling --- */
        .table-responsive { border-radius: 10px; overflow: hidden; }
        .table thead { background-color: var(--dark-crimson); color: #fff; }
        .table-hover tbody tr:hover { background-color: rgba(217, 4, 41, 0.02); transition: 0.2s; }

        /* --- Responsive Queries --- */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(100%); } /* Hide Sidebar */
            .main-wrapper { margin-right: 0; }
            .mobile-top-bar { display: flex; justify-content: space-between; align-items: center; }
            .top-navbar { display: none; } /* Hide breadcrumbs on mobile to save space */
            .main-content { padding: 15px; }
        }

        /* Animation */
        .page-animate { animation: fadeInUp 0.6s ease-out; }
    </style>
</head>
<body>

    <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="mobileMenu" style="width: 260px;">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title"><span>FRESH</span> Fleet</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <nav class="sidebar-nav nav-links mt-3">
                </nav>
        </div>
    </div>

    <div class="mobile-top-bar">
        <span class="fw-bold">FRESH <span class="text-danger">FLEET</span></span>
        <button class="btn btn-outline-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="container-fluid p-0">
        <aside class="sidebar d-none d-lg-block">
            <div class="sidebar-brand">
                <b><span>FRESH</span> Fleet</b>
            </div>
            <nav class="mt-2">
                <?php 
                $current_page = basename($_SERVER['PHP_SELF']); 
                
                // Array of links for easy maintenance
                $nav_items = [
                    'index.php' => ['icon' => 'fa-barcode', 'label' => 'تسجيل حركة'],
                    'attendance_log.php' => ['icon' => 'fa-clipboard-check', 'label' => 'حضور العربيات'],
                    'cars.php' => ['icon' => 'fa-truck', 'label' => 'إدارة السيارات'],
                    'employees.php' => ['icon' => 'fa-users-cog', 'label' => 'السائقين والموظفين'],
                    'reports.php' => ['icon' => 'fa-file-invoice', 'label' => 'تقارير الورديات']
                ];

                foreach ($nav_items as $url => $item):
                    $active_class = ($current_page == $url) ? 'active' : '';
                ?>
                <a href="<?= $url ?>" class="<?= $active_class ?>">
                    <i class="fas <?= $item['icon'] ?>"></i> <span><?= $item['label'] ?></span>
                </a>
                <?php endforeach; ?>

                <div class="mt-4 px-3 border-top border-secondary opacity-25"></div>
                <a href="logout.php" class="text-danger mt-2">
                    <i class="fas fa-sign-out-alt"></i> <span>تسجيل الخروج</span>
                </a>
            </nav>
        </aside>
        
        <div class="main-wrapper">
            <div class="main-content page-animate">
                
                <div class="top-navbar">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-1"></i>الرئيسية</a></li>
                            <li class="breadcrumb-item active">
                                <?php 
                                    foreach ($nav_items as $url => $item) {
                                        if ($current_page == $url) { echo $item['label']; break; }
                                    }
                                    if ($current_page == 'logout.php') echo 'خروج';
                                ?>
                            </li>
                        </ol>
                    </nav>

                    <div class="d-flex align-items-center">
                        <div class="text-end me-3 d-none d-sm-block">
                            <div class="small fw-bold text-dark">مدير النظام</div>
                            <div class="text-muted" style="font-size: 11px;"><?php echo date('Y-m-d'); ?></div>
                        </div>
                        <div class="profile-badge">
                            <i class="fas fa-user-shield text-danger"></i>
                        </div>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sync mobile menu items
        document.addEventListener("DOMContentLoaded", function() {
            const desktopNav = document.querySelector('.sidebar nav').innerHTML;
            document.querySelector('.offcanvas-body .sidebar-nav').innerHTML = desktopNav;
        });
    </script>