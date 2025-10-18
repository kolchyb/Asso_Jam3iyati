<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @font-face {
            font-family: 'Tajawal';
            src: url('font/Tajawal-Regular.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }   
        body {
            font-family: 'Tajawal', sans-serif !important;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
         /* إخفاء شريط التمرير مع الحفاظ على وظيفة التمرير */
         ::-webkit-scrollbar {
            width: 0;
            background: transparent;
        }

        /* لمتصفح Firefox */
        * {
            scrollbar-width: none;
        }

        /* لمتصفح IE */
        * {
            -ms-overflow-style: none;
        }

        .navbar {
            background-color: #2c3e50;
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white !important;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            margin: 0 0.5rem;
            transition: color 0.3s;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: white !important;
        }

        .nav-link i {
            margin-left: 0.5rem;
            font-size: 1.1rem;
        }

        .dashboard-content {
            padding: 2rem 0;
            flex: 1;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background-color: #1a5f7a;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }

        .stats-card {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .stats-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .stats-number {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-title {
            color: #6c757d;
            font-size: 1rem;
        }

        .user-info {
            display: flex;
            align-items: center;
        }
        .user-info {
            display: flex;
            align-items: center;
            background-color: rgba(255,255,255,0.1);
            border-radius: 50px;
            padding: 0.25rem 0.8rem;
            margin-right: 1rem;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            margin-right: 0.5rem;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .user-name {
            color: white;
            margin-left: 0.5rem;
            font-size: 0.9rem;
        }

        .logout-btn {
            color: rgba(255,255,255,0.8) !important;
            transition: color 0.3s;
        }

        .logout-btn:hover {
            color: white !important;
        }

        .bg-primary {
            background-color: #1a5f7a !important;
        }

        .bg-success {
            background-color: #28a745 !important;
        }

        .bg-warning {
            background-color: #ffc107 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }

        .bg-info {
            background-color: #17a2b8 !important;
        }

        .text-primary {
            color: #1a5f7a !important;
        }

        .btn-primary {
            background-color: #1a5f7a;
            border-color: #1a5f7a;
        }

        .btn-primary:hover {
            background-color: #164d63;
            border-color: #164d63;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 1rem 0;
            width: 100%;
            margin-top: auto;
        }
         /* تأثير الضبابية للمحتوى عند فتح النوافذ المنبثقة */
         .blur-effect {
            filter: blur(5px);
            transition: filter 0.3s ease;
            pointer-events: none;
        }

        /* تنسيق النوافذ المنبثقة */
        .modal {
            backdrop-filter: blur(10px);
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            border: none;
            border-radius: 15px;
        }

        .modal-header {
            border-radius: 15px 15px 0 0;
        }

        .modal-footer {
            border-radius: 0 0 15px 15px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#" id="systemTitle">نظام إدارة جمعيتي</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-home"></i>
                            الصفحة الرئيسية
                        </a>
                    </li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="associationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-building"></i>
                            المكتب
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="associationDropdown">
                            <li>
                                <a class="dropdown-item" href="association_info.php">
                                    <i class="fas fa-info-circle me-2"></i>
                                    معلومات حول الجمعية
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="election_periods.php">
                                    <i class="fas fa-history me-2"></i>
                                    الفترات الانتدابية
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="office.php">
                                    <i class="fas fa-user-tie me-2"></i>
                                    لائحة الأعضاء
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="members.php">
                            <i class="fas fa-users"></i>
                            المنخرطين
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-file-alt"></i>
                            التقارير
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                            <li>
                                <a class="dropdown-item" href="financial_report.php" data-bs-toggle="modal" data-bs-target="#financialReportModal">
                                    <i class="fas fa-chart-line me-2"></i>
                                    التقرير المالي
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#literaryReportModal">
                                    <i class="fas fa-book me-2"></i>
                                    التقرير الأدبي
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="meetingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-handshake"></i>
                            الاجتماعات
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="meetingsDropdown">
                            <li>
                                <a class="dropdown-item" href="meetings.php">
                                    <i class="fas fa-list me-2"></i>
                                    لائحة الاجتماعات
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="meetings_details.php">
                                    <i class="fas fa-info-circle me-2"></i>
                                    تفاصيل الاجتماعات
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="activitiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-calendar-alt"></i>
                            الأنشطة
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="activitiesDropdown">
                            <li>
                                <a class="dropdown-item" href="activities_list.php">
                                    <i class="fas fa-list me-2"></i>
                                    لائحة الانشطة
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="activities_details.php">
                                    <i class="fas fa-info-circle me-2"></i>
                                    تفاصيل الأنشطة
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="activities_expenses.php">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    مصاريف الأنشطة
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="activities_income.php">
                                    <i class="fas fa-hand-holding-usd me-2"></i>
                                    مداخيل الأنشطة
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="treasuryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-vault"></i>
                            الخزينة
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="treasuryDropdown">
                            <li>
                                <a class="dropdown-item" href="expenses.php">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    المصاريف
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="income.php">
                                    <i class="fas fa-hand-holding-usd me-2"></i>
                                    المداخيل
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="treasury_balance.php">
                                    <i class="fas fa-balance-scale me-2"></i>
                                    الرصيد العام
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="otherDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-h"></i>
                            أخرى
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="otherDropdown">
                            <li>
                                <a class="dropdown-item" href="association_properties.php">
                                    <i class="fas fa-box me-2"></i>
                                    ممتلكات الجمعية
                                </a>
                            </li>
                            
                            <li>
                                <a class="dropdown-item" href="membership_form.php">
                                    <i class="fas fa-file-alt me-2"></i>
                                    استمارة الانخراط
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="correspondence.php">
                                    <i class="fas fa-envelope me-2"></i>
                                    المراسلات
                                </a>
                            </li>
                        </ul>
                    </li><li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-cog"></i>
                            الإعدادات
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
                                    <i class="fas fa-user me-2"></i>
                                    الملف الشخصي
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                    <i class="fas fa-key me-2"></i>
                                    تغيير كلمة المرور
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="manage_members.php">
                                    <i class="fas fa-users-cog me-2"></i>
                                    إدارة المنخرطين
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#backupModal">
                                    <i class="fas fa-database me-2"></i>
                                    النسخ الاحتياطي
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#deleteDataModal">
                                    <i class="fas fa-trash-alt me-2"></i>
                                    حذف البيانات
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex">
                    <div class="user-info me-3">
                        <span class="user-name" style="font-size: 1.2rem; font-weight: 600;">مرحباً، <?php echo $_SESSION['username']; ?></span>
                        <?php
                        // دالة لجلب شعار الجمعية
                        function getAssociationLogo($pdo, $associationId) {
                            try {
                                $sql = "SELECT logo FROM basicInformation WHERE association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['association_id' => $associationId]);
                                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                
                                // التحقق من وجود شعار
                                if ($result && !empty($result['logo'])) {
                                    return $result['logo'];
                                }
                                
                                // إرجاع الشعار الافتراضي إذا لم يتم العثور على شعار مخصص
                                return 'images/logo/default.png';
                            } catch (Exception $e) {
                                // تسجيل الخطأ وإرجاع الشعار الافتراضي
                                error_log("خطأ في جلب شعار الجمعية: " . $e->getMessage());
                                return 'images/logo/default.png';
                            }
                        }
                        
                        // جلب شعار الجمعية
                        require_once 'config.php';
                        $logoPath = getAssociationLogo($pdo, $_SESSION['association_id']);
                        ?>
                        <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="شعار الجمعية" class="user-avatar" title="شعار الجمعية">
                    </div>
                    <a href="logout.php" class="nav-link logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        تسجيل الخروج
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <div class="container">
            <h2 class="mb-4">لوحة التحكم</h2>
            
            <!-- Statistics Row -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-number"><?php 
                            // استرجاع العدد الكلي للمنخرطين
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                $sql = "SELECT COUNT(*) as total FROM members WHERE association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['association_id' => $associationId]);
                                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                echo $result['total'] ?: 0;
                            } catch (PDOException $e) {
                                echo "0";
                            }
                        ?></div>
                        <div class="stats-title">إجمالي المنخرطين</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon text-success">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <div class="stats-number"><?php 
                            // استرجاع إجمالي المداخيل
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                $sql = "SELECT SUM(amount) as total FROM incomes WHERE association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['association_id' => $associationId]);
                                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                echo number_format($result['total'] ?: 0, 2) . ' درهم';
                            } catch (PDOException $e) {
                                echo "0.00 درهم";
                            }
                        ?></div>
                        <div class="stats-title">إجمالي المداخيل</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon text-danger">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stats-number"><?php 
                            // استرجاع إجمالي المصاريف
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                $sql = "SELECT SUM(amount) as total FROM expenses WHERE association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['association_id' => $associationId]);
                                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                echo number_format($result['total'] ?: 0, 2) . ' درهم';
                            } catch (PDOException $e) {
                                echo "0.00 درهم";
                            }
                        ?></div>
                        <div class="stats-title">إجمالي المصاريف</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon text-warning">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stats-number"><?php 
                            // استرجاع عدد الأنشطة القادمة
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                $sql = "SELECT COUNT(*) as total FROM activities_list 
                                        WHERE association_id = :association_id 
                                        AND activity_date >= CURDATE()";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['association_id' => $associationId]);
                                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                echo $result['total'] ?: 0;
                            } catch (PDOException $e) {
                                echo "0";
                            }
                        ?></div>
                        <div class="stats-title">مجموع الأنشطة </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-line me-2"></i>
                            ملخص النشاط
                        </div>
                        <div class="card-body">
                            <p>مرحباً بك في لوحة تحكم نظام إدارة جمعيتك. هنا يمكنك متابعة النشاطات والإحصائيات الخاصة بجمعيتك.</p>
                            <p>استخدم القائمة العلوية للوصول إلى مختلف أقسام النظام.</p>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-tasks me-2"></i>
                            آخر الأنشطة
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <?php
                                // Include database connection
                                require_once 'config/db_connect.php';
                                
                                // Query to get the latest 4 activities ordered by date (newest first)
                                $stmt = $pdo->prepare("SELECT activity_name, activity_subject, activity_date 
                                                      FROM activities_list 
                                                      ORDER BY activity_date DESC 
                                                      LIMIT 4");
                                $stmt->execute();
                                $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                if (count($activities) > 0) {
                                    foreach ($activities as $activity) {
                                        // Format the date in Arabic
                                        $date = new DateTime($activity['activity_date']);
                                        $now = new DateTime();
                                        $interval = $now->diff($date);
                                        
                                        if ($interval->days == 0) {
                                            $dateDisplay = 'اليوم';
                                            $badgeClass = 'bg-primary';
                                        } elseif ($interval->days == 1 && $date > $now) {
                                            $dateDisplay = 'غداً';
                                            $badgeClass = 'bg-primary';
                                        } elseif ($interval->days <= 3 && $date < $now) {
                                            $dateDisplay = 'منذ ' . $interval->days . ' أيام';
                                            $badgeClass = 'bg-success';
                                        } else {
                                            $dateDisplay = date_format($date, 'Y-m-d');
                                            $badgeClass = 'bg-secondary';
                                        }
                                        
                                        echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
                                        echo '<div>';
                                        echo '<div><strong>' . htmlspecialchars($activity['activity_name']) . '</strong></div>';
                                        echo '<div class="text-muted small">' . htmlspecialchars($activity['activity_subject']) . '</div>';
                                        echo '</div>';
                                        echo '<span class="badge ' . $badgeClass . ' rounded-pill">' . $dateDisplay . '</span>';
                                        echo '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item">لا توجد أنشطة حديثة</li>';
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            <i class="fas fa-handshake me-2"></i>
                            آخر الاجتماعات
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <?php
                                // Query to get the latest 4 meetings ordered by date (newest first)
                                $stmt = $pdo->prepare("SELECT title, attendees_count, meeting_date 
                                                      FROM meetings 
                                                      ORDER BY meeting_date DESC 
                                                      LIMIT 4");
                                $stmt->execute();
                                $meetings = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                if (count($meetings) > 0) {
                                    foreach ($meetings as $meeting) {
                                        // Format the date in Arabic
                                        $date = new DateTime($meeting['meeting_date']);
                                        $now = new DateTime();
                                        $interval = $now->diff($date);
                                        
                                        if ($interval->days == 0) {
                                            $dateDisplay = 'اليوم';
                                            $badgeClass = 'bg-primary';
                                        } elseif ($interval->days == 1 && $date > $now) {
                                            $dateDisplay = 'غداً';
                                            $badgeClass = 'bg-primary';
                                        } elseif ($interval->days <= 3 && $date < $now) {
                                            $dateDisplay = 'منذ ' . $interval->days . ' أيام';
                                            $badgeClass = 'bg-success';
                                        } else {
                                            $dateDisplay = date_format($date, 'Y-m-d');
                                            $badgeClass = 'bg-secondary';
                                        }
                                        
                                        echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
                                        echo '<div>';
                                        echo '<div><strong>' . htmlspecialchars($meeting['title']) . '</strong></div>';
                                        echo '<div class="text-muted small"><i class="fas fa-users me-1"></i> ' . htmlspecialchars($meeting['attendees_count']) . ' حاضر</div>';
                                        echo '</div>';
                                        echo '<span class="badge ' . $badgeClass . ' rounded-pill">' . $dateDisplay . '</span>';
                                        echo '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item">لا توجد اجتماعات حديثة</li>';
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-bell me-2"></i>
                            الإشعارات
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item text-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    موعد تجديد 10 اشتراكات قد انتهى
                                </li>
                                <li class="list-group-item text-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    موعد اجتماع مجلس الإدارة اليوم
                                </li>
                                <li class="list-group-item text-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    تم إضافة عضو جديد للجمعية
                                </li>
                                <li class="list-group-item text-success">
                                    <i class="fas fa-check-circle me-2"></i>
                                    تم تحصيل 85% من الاشتراكات المستحقة
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-bullhorn me-2"></i>
                            إعلانات
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info mb-3">
                                <h5 class="alert-heading">تحديث النظام</h5>
                                <p class="mb-0">تم إطلاق تحديث جديد للنظام يتضمن مميزات جديدة. اضغط هنا للاطلاع على التفاصيل.</p>
                            </div>
                            <div class="alert alert-success mb-0">
                                <h5 class="alert-heading">تهانينا!</h5>
                                <p class="mb-0">لقد أكملت جمعيتك عاماً كاملاً في استخدام النظام. شكراً لثقتكم.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="profileModalLabel">معلومات الجمعية</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="profileForm">
                        <div class="mb-3">
                            <label for="associationId" class="form-label">رقم الجمعية</label>
                            <input type="text" class="form-control" id="associationId" value="<?php echo $_SESSION['association_id']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">اسم الجمعية </label>
                            <input type="text" class="form-control" id="username" value="<?php echo $_SESSION['username']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div id="profileUpdateMessage" class="alert alert-success d-none" role="alert">
                            تم تحديث معلومات الجمعية بنجاح
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateProfile">تحديث المعلومات</button>
                </div>
            </div>
        </div>
    </div>
<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordModalLabel">تغيير كلمة المرور</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="changePasswordForm">
                    <div class="mb-3">
                            <label for="currentPassword" class="form-label">كلمة المرور الحالية</label>
                            <input type="password" class="form-control" id="currentPassword" required>
                            <div id="currentPasswordError" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">كلمة المرور الجديدة</label>
                            <input type="password" class="form-control" id="newPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">تأكيد كلمة المرور الجديدة</label>
                            <input type="password" class="form-control" id="confirmPassword" required>
                            <div id="confirmPasswordError" class="invalid-feedback"></div>
                        </div>
                        <div id="passwordSuccessMessage" class="alert alert-success d-none" role="alert">
                            تم تغيير كلمة المرور بنجاح
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updatePassword">تحديث كلمة المرور</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Backup Modal -->
    <div class="modal fade" id="backupModal" tabindex="-1" aria-labelledby="backupModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="backupModalLabel">النسخ الاحتياطي</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-database fa-3x text-primary mb-3"></i>
                        <h5>إنشاء نسخة احتياطية من قاعدة البيانات</h5>
                        <p class="text-muted">يمكنك إنشاء نسخة احتياطية كاملة من قاعدة البيانات الخاصة بالنظام</p>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" id="createBackup">
                            <i class="fas fa-download me-2"></i>
                            إنشاء نسخة احتياطية
                        </button>
                    </div>
                    <hr>
                    <div class="text-center mb-4 mt-4">
                        <i class="fas fa-upload fa-3x text-warning mb-3"></i>
                        <h5>استعادة نسخة احتياطية</h5>
                        <p class="text-muted">يمكنك استعادة نسخة احتياطية سابقة من قاعدة البيانات</p>
                    </div>
                    <div class="mb-3">
                        <label for="backupFile" class="form-label">اختر ملف النسخة الاحتياطية</label>
                        <input class="form-control" type="file" id="backupFile">
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning" id="restoreBackup">
                            <i class="fas fa-upload me-2"></i>
                            استعادة النسخة الاحتياطية
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Data Modal -->
    <div class="modal fade" id="deleteDataModal" tabindex="-1" aria-labelledby="deleteDataModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteDataModalLabel">حذف جميع البيانات</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                        <h5>تحذير: هذه العملية لا يمكن التراجع عنها</h5>
                        <p class="text-danger fw-bold">سيتم حذف جميع بيانات الجمعية من قاعدة البيانات بصفة نهائية</p>
                        <p class="text-muted">يُنصح بإنشاء نسخة احتياطية قبل القيام بعملية الحذف</p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        لتأكيد الحذف، اكتب "حذف" في الحقل أدناه
                    </div>
                    
                    <div class="mb-3">
                        <label for="deleteConfirmation" class="form-label">كلمة التأكيد</label>
                        <input type="text" class="form-control" id="deleteConfirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDataDelete" disabled>
                        <i class="fas fa-trash-alt me-2"></i>
                        حذف جميع البيانات
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> نظام إدارة جمعيتي. جميع الحقوق محفوظة</p>
        </div>
    </footer>

    <!-- About System Modal -->
    <div class="modal fade" id="aboutSystemModal" tabindex="-1" aria-labelledby="aboutSystemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="aboutSystemModalLabel">
                        <i class="fas fa-info-circle me-2"></i>
                        نبذة عن النظام
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>
                        <h4 class="fw-bold">نظام إدارة الجمعيات</h4>
                    </div>
                    <div class="p-3 border rounded bg-light mb-3">
                        <p class="lead text-center">
                            نظام الجمعيات الخاص بي هو أول نظام لإدارة المجتمعات في المغرب ، وهو نظام معلومات لإدارة وإدارة الجمعيات ، لأنها بيئة متكاملة ومتقدمة قوية ، تجمع بين سهولة الاستخدام وسهولة الأداء. بعد استخدامها من قبل مجموعة من الجمعيات ، أكدوا على تطوير هذا النظام بأسلوب احترافي وجودة عالية بالإضافة إلى كونه متوافقًا تمامًا مع اللغة العربية ، ويحتوي هذا النظام على مجموعة من المكونات الوظيفية لتلبية احتياجات الجمعيات ، لأنه يحتوي على العديد من العناصر الأساسية بالإضافة إلى الوحدات الاختيارية.
                        </p>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h5>إدارة الأعضاء</h5>
                                <p class="small">إدارة كاملة للمنخرطين ومتابعة انخراطاتهم</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-wallet fa-2x text-primary mb-2"></i>
                                <h5>الإدارة المالية</h5>
                                <p class="small">متابعة المصاريف والمداخيل وإدارة الخزينة</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                                <h5>إدارة الأنشطة</h5>
                                <p class="small">تخطيط وتنفيذ ومتابعة أنشطة الجمعية</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Calculator Modal -->
<div class="modal fade" id="calculatorModal" tabindex="-1" aria-labelledby="calculatorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="calculatorModalLabel">الآلة الحاسبة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="calculator">
                    <div class="calculator-display">
                        <input type="text" id="calc-display" class="form-control mb-2" readonly>
                    </div>
                    <div class="calculator-keys">
                        <div class="row g-2 mb-2">
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('7')">7</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('8')">8</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('9')">9</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('/')">/</button></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('4')">4</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('5')">5</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('6')">6</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('*')">×</button></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('1')">1</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('2')">2</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('3')">3</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('-')">-</button></div>
                        </div>
                        <div class="row g-2">
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('0')">0</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('.')">.</button></div>
                            <div class="col-3"><button type="button" class="btn btn-primary w-100" onclick="calculateResult()">=</button></div>
                            <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendToCalculator('+')">+</button></div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12"><button type="button" class="btn btn-danger w-100" onclick="clearCalculator()">مسح</button></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // تهيئة إعدادات SweetAlert2 للإشعارات
            const SwalCustom = Swal.mixin({
                customClass: {
                    popup: 'swal-custom-popup',
                    backdrop: 'swal-backdrop'
                },
                backdrop: true,
                allowOutsideClick: false,
                showConfirmButton: true,
                buttonsStyling: false,
                confirmButtonClass: 'btn btn-primary mx-2',
                cancelButtonClass: 'btn btn-secondary mx-2',
                confirmButtonText: 'حسناً'
            });

            // تحميل بيانات الجمعية عند فتح نافذة الملف الشخصي
            $('#profileModal').on('show.bs.modal', function() {
                // إرسال طلب AJAX لجلب بيانات الجمعية
                $.ajax({
                    url: 'ajax_handlers/profile_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getAssociationInfo'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // ملء النموذج ببيانات الجمعية
                            $('#associationId').val(response.data.id);
                            $('#username').val(response.data.username);
                            $('#email').val(response.data.email);
                            
                            // إخفاء رسالة التحديث إذا كانت ظاهرة
                            $('#profileUpdateMessage').addClass('d-none');
                        } else {
                            // عرض رسالة خطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ
                        console.error('خطأ في جلب بيانات الجمعية:', error);
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء جلب بيانات الجمعية. الرجاء المحاولة مرة أخرى لاحقًا.'
                        });
                    }
                });
            });
            
            // معالجة تحديث بيانات الملف الشخصي
            $('#updateProfile').click(function() {
                // التحقق من صحة النموذج
                if (!$('#profileForm')[0].checkValidity()) {
                    $('#profileForm')[0].reportValidity();
                    return;
                }
                
                // الحصول على قيم النموذج
                const username = $('#username').val();
                const email = $('#email').val();
                
                // إرسال طلب AJAX لتحديث بيانات الجمعية
                $.ajax({
                    url: 'ajax_handlers/profile_handler.php',
                    type: 'POST',
                    data: {
                        action: 'updateAssociationInfo',
                        username: username,
                        email: email
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // تحديث اسم الجمعية في الصفحة إذا تم تغييره
                            if ($('#systemTitle').text() !== username) {
                                $('#systemTitle').text('نظام إدارة ' + username);
                            }
                            
                            // عرض رسالة نجاح
                            SwalCustom.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: response.message
                            }).then((result) => {
                                // إغلاق النافذة بعد النقر على زر الموافقة
                                $('#profileModal').modal('hide');
                            });
                        } else if (response.status === 'no_changes' || response.status === 'info') {
                            // عرض رسالة معلومات ثم إغلاق النافذة
                            SwalCustom.fire({
                                icon: 'info',
                                title: 'معلومات',
                                text: response.message
                            }).then((result) => {
                                // إغلاق النافذة بعد النقر على زر الموافقة
                                $('#profileModal').modal('hide');
                            });
                        } else {
                            // عرض رسالة خطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ
                        console.error('خطأ في تحديث بيانات الجمعية:', error);
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء تحديث بيانات الجمعية. الرجاء المحاولة مرة أخرى لاحقًا.'
                        });
                    }
                });
            });

            // إضافة مستمع حدث للنقر على عنوان النظام لفتح نافذة نبذة عن النظام
            document.getElementById('systemTitle').addEventListener('click', function() {
                var aboutSystemModal = new bootstrap.Modal(document.getElementById('aboutSystemModal'));
                aboutSystemModal.show();
            });

            // Handle password update
            $('#updatePassword').click(function() {
                // Validate form
                if (!$('#changePasswordForm')[0].checkValidity()) {
                    $('#changePasswordForm')[0].reportValidity();
                    return;
                }
                
                // Get form values
                const currentPassword = $('#currentPassword').val();
                const newPassword = $('#newPassword').val();
                const confirmPassword = $('#confirmPassword').val();
                
                // Reset error messages
                $('#currentPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#confirmPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#passwordSuccessMessage').addClass('d-none');
                
                // Check if new password and confirmation match
                if (newPassword !== confirmPassword) {
                    $('#confirmPasswordError').text('كلمة المرور الجديدة وتأكيدها غير متطابقين');
                    $('#confirmPassword').addClass('is-invalid');
                    return;
                }
                
                // In a real application, send AJAX request to verify current password and update if correct
                $.ajax({
                    url: 'verify_password.php',
                    type: 'POST',
                    data: {
                        action: 'verifyPassword',
                        currentPassword: currentPassword,
                        newPassword: newPassword,
                        association_id: <?php echo $_SESSION['association_id']; ?>
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Show success message
                            $('#passwordSuccessMessage').removeClass('d-none');
                            
                            // Reset form after 2 seconds and close modal
                            setTimeout(function() {
                                $('#changePasswordForm')[0].reset();
                                $('#passwordSuccessMessage').addClass('d-none');
                                $('#changePasswordModal').modal('hide');
                            }, 2000);
                        } else {
                            // Show error for incorrect current password
                            $('#currentPasswordError').text('كلمة المرور الحالية غير صحيحة');
                            $('#currentPassword').addClass('is-invalid');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating password:', error);
                        $('#currentPasswordError').text('حدث خطأ أثناء تحديث كلمة المرور');
                        $('#currentPassword').addClass('is-invalid');
                    }
                });
            });
            
            // Reset form when modal is hidden
            $('#changePasswordModal').on('hidden.bs.modal', function () {
                $('#changePasswordForm')[0].reset();
                $('#currentPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#confirmPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#passwordSuccessMessage').addClass('d-none');
            });
            
            // Handle backup creation
            $('#createBackup').click(function() {
                // In a real application, you would send an AJAX request to the server
                // For now, we'll just show a success message
                alert('تم إنشاء النسخة الاحتياطية بنجاح');
            });
            
            // Handle backup restoration
            $('#restoreBackup').click(function() {
                // Check if a file is selected
                if (!$('#backupFile').val()) {
                    alert('الرجاء اختيار ملف النسخة الاحتياطية');
                    return;
                }
                
                // Confirm restoration
                if (confirm('هل أنت متأكد من استعادة هذه النسخة الاحتياطية؟ سيتم استبدال جميع البيانات الحالية.')) {
                    // In a real application, you would send the file to the server
                    // For now, we'll just show a success message
                    alert('تم استعادة النسخة الاحتياطية بنجاح');
                    
                    // Reset file input
                    $('#backupFile').val('');
                }
            });
             // Handle delete confirmation
             $('#deleteConfirmation').on('input', function() {
                if ($(this).val() === 'حذف') {
                    $('#confirmDataDelete').prop('disabled', false);
                } else {
                    $('#confirmDataDelete').prop('disabled', true);
                }
            });
            
            // Handle data deletion
            $('#confirmDataDelete').click(function() {
                // In a real application, you would send an AJAX request to the server
                // For now, we'll just show a success message and reset the form
                alert('تم حذف جميع البيانات بنجاح');
                
                // Reset form and close modal
                $('#deleteConfirmation').val('');
                $('#confirmDataDelete').prop('disabled', true);
                $('#deleteDataModal').modal('hide');
            });

    });
    </script>

    <!-- نافذة التقرير المالي المنبثقة -->
    <div class="modal fade" id="financialReportModal" tabindex="-1" aria-labelledby="financialReportModalLabel" aria-hidden="true" dir="rtl">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="financialReportModalLabel">إعدادات التقرير المالي</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <form id="financialReportForm" method="post" target="_blank">
                        <div class="mb-3">
                            <label for="electionPeriod" class="form-label">الفترة الانتدابية:</label>
                            <select class="form-select" id="electionPeriod" name="electionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <?php
                                // استعلام لجلب الفترات الانتدابية
                                require_once 'config.php';
                                try {
                                    $sql = "SELECT id, period_display FROM election_periods ORDER BY first_year DESC";
                                    $stmt = $pdo->prepare($sql);
                                    $stmt->execute();
                                    
                                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<option value='" . $row['id'] . "'>" . $row['period_display'] . "</option>";
                                    }
                                } catch(PDOException $e) {
                                    echo "<option value=''>خطأ في تحميل البيانات</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="startDate" class="form-label">من تاريخ:</label>
                                <input type="date" class="form-control" id="startDate" name="startDate" required>
                            </div>
                            <div class="col-md-6">
                                <label for="endDate" class="form-label">إلى تاريخ:</label>
                                <input type="date" class="form-control" id="endDate" name="endDate" required>
                            </div>
                        </div>
                        <!-- إضافة حقل مخفي لنوع التقرير -->
                        <input type="hidden" id="reportType" name="reportType" value="partial">
                    </form>
                </div>
                <div class="modal-footer justify-content-between">
                    <div>
                        <button type="button" class="btn btn-success me-2" onclick="submitReportForm('partial')">
                            <i class="fas fa-file-pdf"></i> التقرير الجزئي
                        </button>
                        <button type="button" class="btn btn-primary" onclick="submitReportForm('detailed')">
                            <i class="fas fa-file-pdf"></i> التقرير المفصل
                        </button>
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // وظيفة لتقديم نموذج التقرير المالي
    function submitReportForm(type) {
        // التحقق من صحة البيانات
        const electionPeriod = document.getElementById('electionPeriod').value;
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!electionPeriod || !startDate || !endDate) {
            alert('يرجى ملء جميع الحقول المطلوبة');
            return;
        }
        
        // تعيين نوع التقرير
        document.getElementById('reportType').value = type;
        
        // تحديد عنوان النموذج بناءً على نوع التقرير
        const form = document.getElementById('financialReportForm');
        if (type === 'partial') {
            form.action = 'financial_report.php';
        } else if (type === 'detailed') {
            form.action = 'financial_report_detailed.php';
        }
        
        // إرسال النموذج
        form.submit();
    }
    </script>

    <!-- نافذة التقرير الأدبي المنبثقة -->
    <div class="modal fade" id="literaryReportModal" tabindex="-1" aria-labelledby="literaryReportModalLabel" aria-hidden="true" dir="rtl">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="literaryReportModalLabel">إعدادات التقرير الأدبي</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <form id="literaryReportForm" action="literary_report.php" method="post" target="_blank">
                        <div class="mb-3">
                            <label for="literaryElectionPeriod" class="form-label">الفترة الانتدابية:</label>
                            <select class="form-select" id="literaryElectionPeriod" name="electionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <?php
                                // استعلام لجلب الفترات الانتدابية
                                require_once 'config.php';
                                try {
                                    $sql = "SELECT id, period_display FROM election_periods ORDER BY first_year DESC";
                                    $stmt = $pdo->prepare($sql);
                                    $stmt->execute();
                                    
                                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<option value='" . $row['id'] . "'>" . $row['period_display'] . "</option>";
                                    }
                                } catch(PDOException $e) {
                                    echo "<option value=''>خطأ في تحميل البيانات</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="literaryStartDate" class="form-label">من تاريخ:</label>
                                <input type="date" class="form-control" id="literaryStartDate" name="startDate" required>
                            </div>
                            <div class="col-md-6">
                                <label for="literaryEndDate" class="form-label">إلى تاريخ:</label>
                                <input type="date" class="form-control" id="literaryEndDate" name="endDate" required>
                            </div>
                        </div>
                        <input type="hidden" name="reportType" value="partial">
                    </form>
                </div>
                <div class="modal-footer justify-content-between">
                    <div>
                        <button type="button" class="btn btn-primary" onclick="submitLiteraryReportForm()">
                            <i class="fas fa-file-pdf"></i> التقرير الأدبي
                        </button>
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // وظيفة لتقديم نموذج التقرير الأدبي
    function submitLiteraryReportForm() {
        const form = document.getElementById('literaryReportForm');
        
        // التحقق من صحة النموذج قبل التقديم
        if(form.checkValidity()) {
            form.submit();
        } else {
            form.reportValidity();
        }
    }
    </script>

    <!-- تضمين ملفات JavaScript الإضافية في نهاية الصفحة -->
    <script src="js/financial_report.js"></script>
</body>
</html> 