<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// منع التخزين المؤقت للصفحة بشكل كامل
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // تاريخ في الماضي

// Redirect if not logged in
require_once 'config.php';
requireLogin();

// Include database connection
require_once 'config.php';

// Function to get election periods for the current association
function getElectionPeriods() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT id, period_display FROM election_periods 
                WHERE association_id = :association_id 
                ORDER BY second_year DESC, first_year DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching election periods: " . $e->getMessage());
        return [];
    }
}

// دالة لجلب أسماء الأنشطة للجمعية الحالية
function getActivityNames() {
    global $pdo;
    
    try {
        $associationId = $_SESSION['association_id'];
        
        $sql = "SELECT DISTINCT activity_name 
                FROM activities_list 
                WHERE association_id = :association_id 
                ORDER BY activity_name";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("خطأ في جلب أسماء الأنشطة: " . $e->getMessage());
        return [];
    }
}

// Handle AJAX request to load election periods
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getElectionPeriods') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getElectionPeriods()]);
    exit();
}

// معالجة طلب AJAX لجلب أسماء الأنشطة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getActivityNames') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getActivityNames()]);
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- منع التخزين المؤقت للصفحة -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>تفاصيل الأنشطة - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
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
            padding-bottom: 60px; /* Add padding to prevent content from being hidden behind fixed footer */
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
        /* أنماط نظام الإشعارات */
        .notification-container {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 9999;
            direction: rtl;
        }

        .notification {
            background-color: white;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            margin-bottom: 10px;
            padding: 15px;
            min-width: 300px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification > div {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notification i {
            font-size: 1.2em;
        }

        .notification.success {
            border-right: 4px solid #28a745;
        }

        .notification.success i {
            color: #28a745;
        }

        .notification.error {
            border-right: 4px solid #dc3545;
        }

        .notification.error i {
            color: #dc3545;
        }

        .notification.warning {
            border-right: 4px solid #ffc107;
        }

        .notification.warning i {
            color: #ffc107;
        }

        .notification.info {
            border-right: 4px solid #17a2b8;
        }

        .notification.info i {
            color: #17a2b8;
        }

        .notification .close-btn {
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .notification .close-btn:hover {
            opacity: 1;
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

        .content {
            padding: 2rem 0;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: #1a5f7a;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #1a5f7a;
            border-color: #1a5f7a;
        }

        .btn-primary:hover {
            background-color: #164d63;
            border-color: #164d63;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #218838;
        }

        .table-actions {
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .table-actions .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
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
        
        /* Fixed footer styles */
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 100;
        }

        .modal-lg {
            max-width: 900px;
        }

        /* إضافة تنسيقات الإشعارات */
        .notification-container {
            position: fixed;
            left: 20px;
            top: 80px;
            z-index: 9999;
            width: 300px;
        }

        .notification {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            animation: slideIn 0.5s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notification.success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .notification.error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .notification.warning {
            background-color: #fff3cd;
            border-color: #ffeeba;
            color: #856404;
        }

        .notification.info {
            background-color: #cce5ff;
            border-color: #b8daff;
            color: #004085;
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .notification i {
            margin-left: 10px;
        }

        .notification .close-btn {
            cursor: pointer;
            padding: 0 5px;
        }

        /* تعديل أزرار الإجراءات لتتطابق مع صفحة الأنشطة */
        .table-actions {
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .table-actions .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .btn-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
            color: #fff;
        }

        .btn-info:hover {
            background-color: #138496;
            border-color: #117a8b;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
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
    <!-- إضافة حاوية الإشعارات -->
    <div class="notification-container"></div>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">نظام إدارة جمعيتي</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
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
                                    لاءحة الأعضاء
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="membersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-users"></i>
                            المنخرطين
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="membersDropdown">
                            <li>
                                <a class="dropdown-item" href="members.php">
                                    <i class="fas fa-users me-2"></i>
                                    قائمة المنخرطين
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="manage_member.php">
                                    <i class="fas fa-user-cog me-2"></i>
                                    إدارة المنخرطين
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
                        <a class="nav-link dropdown-toggle active" href="#" id="activitiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                                <a class="dropdown-item active" href="activities_details.php">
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
                                <a class="dropdown-item" href="membership_requests.php">
                                    <i class="fas fa-user-plus me-2"></i>
                                    طلبات الانخراط
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="correspondence.php">
                                    <i class="fas fa-envelope me-2"></i>
                                    المراسلات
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

    <!-- Content -->
    <div class="content">
    <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>تفاصيل الأنشطة</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                        <i class="fas fa-plus me-1"></i> إضافة تفاصيل نشاط
                    </button>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i>
                    قائمة تفاصيل الأنشطة
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="activitiesTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>اسم النشاط</th>
                                    <th>أهداف النشاط</th>
                                    <th>وصف النشاط</th>
                                    <th>الفئة المستهدفة</th>
                                    <th>لائحة حضور المنخرطين</th>
                                    <th>لائحة حضور الضيوف</th>
                                    <th>الشركاء</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Dummy data for demonstration -->
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Activity Modal -->
    <div class="modal fade" id="addActivityModal" tabindex="-1" aria-labelledby="addActivityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addActivityModalLabel">إضافة تفاصيل نشاط جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addActivityForm">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="activityName" class="form-label">اسم النشاط</label>
                                <select class="form-select" id="activityName" required>
                                    <option value="">اختر اسم النشاط</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="targetGroup" class="form-label">الفئة المستهدفة</label>
                            <input type="text" class="form-control" id="targetGroup" required>
                        </div>
                        <div class="mb-3">
                            <label for="activityGoals" class="form-label">أهداف النشاط</label>
                            <textarea class="form-control" id="activityGoals" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="activityDescription" class="form-label">وصف النشاط</label>
                            <textarea class="form-control" id="activityDescription" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="membersList" class="form-label">لائحة حضور المنخرطين</label>
                                <textarea class="form-control" id="membersList" rows="2" placeholder="أدخل أسماء المنخرطين مفصولة بفواصل"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="guestsList" class="form-label">لائحة حضور الضيوف</label>
                                <textarea class="form-control" id="guestsList" rows="2" placeholder="أدخل أسماء الضيوف مفصولة بفواصل"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="partners" class="form-label">الشركاء</label>
                                <input type="text" class="form-control" id="partners">
                            </div>
                            <div class="col-md-6 mb-3">
                                    <label for="electionPeriod" class="form-label">الفترة الانتدابية</label>
                                    <select class="form-select" id="electionPeriod" required>
                                        <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                        <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                    </select>
                                </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveNewActivity">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Activity Modal -->
    <div class="modal fade" id="editActivityModal" tabindex="-1" aria-labelledby="editActivityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editActivityModalLabel">تعديل تفاصيل النشاط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editActivityForm">
                        <input type="hidden" id="editActivityId">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="editActivityName" class="form-label">اسم النشاط</label>
                                <select class="form-select" id="editActivityName" required>
                                    <option value="">اختر اسم النشاط</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editTargetGroup" class="form-label">الفئة المستهدفة</label>
                            <input type="text" class="form-control" id="editTargetGroup" required>
                        </div>
                        <div class="mb-3">
                            <label for="editActivityGoals" class="form-label">أهداف النشاط</label>
                            <textarea class="form-control" id="editActivityGoals" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editActivityDescription" class="form-label">وصف النشاط</label>
                            <textarea class="form-control" id="editActivityDescription" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editMembersList" class="form-label">لائحة حضور المنخرطين</label>
                                <textarea class="form-control" id="editMembersList" rows="2" placeholder="أدخل أسماء المنخرطين مفصولة بفواصل"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editGuestsList" class="form-label">لائحة حضور الضيوف</label>
                                <textarea class="form-control" id="editGuestsList" rows="2" placeholder="أدخل أسماء الضيوف مفصولة بفواصل"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editPartners" class="form-label">الشركاء</label>
                                <input type="text" class="form-control" id="editPartners">
                            </div>
                            <div class="col-md-6 mb-3">
                                    <label for="editElectionPeriod" class="form-label">الفترة الانتدابية</label>
                                    <select class="form-select" id="editElectionPeriod" required>
                                        <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                        <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                    </select>
                                </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateActivity">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Activity Details Modal -->
    <div class="modal fade" id="viewActivityModal" tabindex="-1" aria-labelledby="viewActivityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewActivityModalLabel">تفاصيل النشاط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <strong>اسم النشاط:</strong> <span id="viewActivityName"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>الفئة المستهدفة:</strong> <span id="viewTargetGroup"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>الفترة الانتدابية:</strong> <span id="viewElectionPeriod"></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>أهداف النشاط:</strong>
                        <p id="viewActivityGoals"></p>
                    </div>
                    <div class="mb-3">
                        <strong>وصف النشاط:</strong>
                        <p id="viewActivityDescription"></p>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>لائحة حضور المنخرطين:</strong>
                            <p id="viewMembersList"></p>
                        </div>
                        <div class="col-md-6">
                            <strong>لائحة حضور الضيوف:</strong>
                            <p id="viewGuestsList"></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>الشركاء:</strong> <span id="viewPartners"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    هل أنت متأكد من رغبتك في حذف هذا النشاط؟
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">تأكيد الحذف</button>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <!-- إضافة ملف الترجمة العربية لجدول DataTable -->
    <script src="https://cdn.datatables.net/plug-ins/1.11.5/i18n/ar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // منع التخزين المؤقت للصفحة
        document.addEventListener('DOMContentLoaded', function() {
            // إعادة تحميل الصفحة عند الرجوع إليها
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.reload(true);
            }
            
            // إضافة معلمة عشوائية لجميع الروابط في الصفحة
            document.querySelectorAll('a').forEach(function(link) {
                if (link.href && link.href.indexOf('#') === -1) {
                    link.href = link.href + (link.href.indexOf('?') === -1 ? '?' : '&') + 'nocache=' + new Date().getTime();
                }
            });
        });

        $(document).ready(function() {
            // تهيئة جدول البيانات
            var activitiesTable = $('#activitiesTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
                    "sLengthMenu": "عرض _MENU_ سجل",
                    "sSearch": "بحث:",
                    "sInfo": "عرض _START_ إلى _END_ من أصل _TOTAL_ سجل",
                    "sInfoEmpty": "عرض 0 إلى 0 من أصل 0 سجل",
                    "sInfoFiltered": "(منتقاة من مجموع _MAX_ سجل)",
                    "oPaginate": {
                        "sFirst": "الأول",
                        "sPrevious": "السابق",
                        "sNext": "التالي",
                        "sLast": "الأخير"
                    },
                    "emptyTable": "لا توجد بيانات متاحة في الجدول",
                    "zeroRecords": "لم يعثر على أية سجلات"
                },
                "responsive": true,
                "order": [[0, "desc"]],
                "columnDefs": [
                    { "orderable": false, "targets": 8 } // تعطيل الترتيب على عمود الإجراءات
                ]
            });
            
            // دالة لتحميل الفترات الانتدابية
            function loadElectionPeriods() {
                $.ajax({
                    url: 'activity_details_handler.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // تفريغ القائمة المنسدلة
                            $('#electionPeriod, #editElectionPeriod').empty();
                            
                            // إضافة خيار الافتراضي
                            $('#electionPeriod, #editElectionPeriod').append('<option value="" selected disabled>-- اختر الفترة الانتدابية --</option>');
                            
                            // إضافة خيارات من الاستجابة
                            $.each(response.data, function(i, period) {
                                $('#electionPeriod, #editElectionPeriod').append('<option value="' + period.id + '">' + period.period_display + '</option>');
                            });
                        } else {
                     Swal.fire({ // الإشعار الجديد
                       icon: 'error',
                       title: 'خطأ',
                       text: 'فشل تحميل الفترات الانتدابية: ' + response.message
                   });
                        }
                    },
                    error: function(xhr, status, error) {
                Swal.fire({ // الإشعار الجديد
                   icon: 'error',
                   title: 'خطأ',
                   text: 'خطأ في الاتصال بالخادم: ' + error
               });
                    }
                });
            }
            
            // دالة لتحميل وعرض بيانات تفاصيل الأنشطة
            function loadActivityDetails(electionPeriodId = null) {
                // تفريغ الجدول
                activitiesTable.clear();
                
                // إظهار مؤشر التحميل
                $('#activitiesTable tbody').html('<tr><td colspan="9" class="text-center">جاري تحميل البيانات...</td></tr>');
                
                $.ajax({
                    url: 'activity_details_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'load',
                        electionPeriodId: electionPeriodId
                    },
                    dataType: 'json',
                    success: function(response) {
                        // تفريغ الجدول
                        activitiesTable.clear();
                        
                        if (response.status === 'success') {
                            // إذا كانت البيانات موجودة
                            if (response.data.length > 0) {
                                // إضافة الصفوف إلى الجدول
                                $.each(response.data, function(i, activity) {
                            // تحضير أزرار الإجراءات
                                    var actions = `<div class="table-actions">
                                        <button class="btn btn-sm btn-info view-activity" data-id="${activity.id}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning edit-activity" data-id="${activity.id}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-activity" data-id="${activity.id}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <button class="btn btn-sm btn-secondary view-attendance" data-id="${activity.id}">
                                            <i class="fas fa-users"></i>
                                        </button>
                                    </div>`;
                                    
                                    // اختصار النصوص الطويلة
                                    var shortGoals = activity.activity_goals.length > 50 ? activity.activity_goals.substring(0, 50) + '...' : activity.activity_goals;
                                    var shortDesc = activity.activity_description.length > 50 ? activity.activity_description.substring(0, 50) + '...' : activity.activity_description;
                                    var shortMembersList = activity.members_list && activity.members_list.length > 50 ? activity.members_list.substring(0, 50) + '...' : activity.members_list;
                                    var shortGuestsList = activity.guests_list && activity.guests_list.length > 50 ? activity.guests_list.substring(0, 50) + '...' : activity.guests_list;
                                    
                                    // إضافة صف للجدول
                                    activitiesTable.row.add([
                                        activity.activity_name,
                                        shortGoals,
                                        shortDesc,
                                        activity.target_group,
                                        shortMembersList || '-',
                                        shortGuestsList || '-',
                                        activity.partners || '-',
                                        activity.period_display,
                                        actions
                                    ]);
                                });
                                
                                // تحديث الجدول
                                activitiesTable.draw();
                            } else {
                                // إذا لم تكن هناك بيانات
                         Swal.fire({ // الإشعار الجديد
                            icon: 'info',
                            title: 'معلومة',
                            text: 'لا توجد بيانات لعرضها'
                        });
                                $('#activitiesTable tbody').html('<tr><td colspan="9" class="text-center">لا توجد بيانات لعرضها</td></tr>');
                            }
                        } else {
                    Swal.fire({ // الإشعار الجديد
                       icon: 'error',
                       title: 'خطأ',
                       text: 'فشل تحميل البيانات: ' + response.message
                   });
                        }
                    },
                    error: function(xhr, status, error) {
                 Swal.fire({ // الإشعار الجديد
                   icon: 'error',
                   title: 'خطأ',
                   text: 'خطأ في الاتصال بالخادم: ' + error
               });
                    }
                });
            }
            
            // دالة لحفظ بيانات تفاصيل النشاط في قاعدة البيانات
            function saveActivityDetails() {
                // التحقق من صحة النموذج
                if (!validateForm('#addActivityForm')) {
                    return false;
                }
                
                // تحضير البيانات
                var formData = {
                    action: 'save',
                    activityName: $('#activityName').val(),
                    activityGoals: $('#activityGoals').val(),
                    activityDescription: $('#activityDescription').val(),
                    targetGroup: $('#targetGroup').val(),
                    membersList: $('#membersList').val(),
                    guestsList: $('#guestsList').val(),
                    partners: $('#partners').val(),
                    electionPeriod: $('#electionPeriod').val()
                };
                
                // إرسال البيانات
                $.ajax({
                    url: 'activity_details_handler.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق النافذة المنبثقة
                            $('#addActivityModal').modal('hide');
                            
                            // إعادة تحميل البيانات
                            loadActivityDetails();
                            
                            // إظهار رسالة نجاح
                    Swal.fire({ // الإشعار الجديد
                        icon: 'success',
                        title: 'تم الحفظ',
                        text: 'تم حفظ تفاصيل النشاط بنجاح'
                    });
                            
                            // إعادة تعيين النموذج
                            $('#addActivityForm')[0].reset();
                        } else {
                    Swal.fire({ // الإشعار الجديد
                        icon: 'error',
                        title: 'خطأ',
                        text: 'فشل حفظ البيانات: ' + response.message
                    });
                        }
                    },
                    error: function(xhr, status, error) {
                Swal.fire({ // الإشعار الجديد
                    icon: 'error',
                    title: 'خطأ',
                    text: 'خطأ في الاتصال بالخادم: ' + error
                });
                    }
                });
            }
            
            // دالة لتحميل تفاصيل نشاط محدد للتعديل
            function loadActivityDetailsForEdit(activityId) {
                $.ajax({
                    url: 'activity_details_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'get',
                        activityId: activityId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // ملء النموذج بالبيانات
                            $('#editActivityId').val(response.data.id);
                            $('#editActivityName').val(response.data.activity_name);
                            $('#editActivityGoals').val(response.data.activity_goals);
                            $('#editActivityDescription').val(response.data.activity_description);
                            $('#editTargetGroup').val(response.data.target_group);
                            $('#editMembersList').val(response.data.members_list);
                            $('#editGuestsList').val(response.data.guests_list);
                            $('#editPartners').val(response.data.partners);
                            
                            // تحديد الفترة الانتدابية
                            $('#editElectionPeriod').val(response.data.election_period_id);
                            
                            // عرض النافذة المنبثقة
                            $('#editActivityModal').modal('show');
                        } else {
                     Swal.fire({ // الإشعار الجديد
                        icon: 'error',
                        title: 'خطأ',
                        text: 'فشل تحميل بيانات النشاط: ' + response.message
                    });
                        }
                    },
                    error: function(xhr, status, error) {
                Swal.fire({ // الإشعار الجديد
                   icon: 'error',
                   title: 'خطأ',
                   text: 'خطأ في الاتصال بالخادم: ' + error
               });
                    }
                });
            }
            
            // دالة لتحميل تفاصيل نشاط محدد للعرض
            function loadActivityDetailsForView(activityId) {
                $.ajax({
                    url: 'activity_details_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'get',
                        activityId: activityId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // ملء النموذج بالبيانات
                            $('#viewActivityName').text(response.data.activity_name);
                            $('#viewActivityGoals').text(response.data.activity_goals);
                            $('#viewActivityDescription').text(response.data.activity_description);
                            $('#viewTargetGroup').text(response.data.target_group);
                            $('#viewMembersList').text(response.data.members_list || '-');
                            $('#viewGuestsList').text(response.data.guests_list || '-');
                            $('#viewPartners').text(response.data.partners || '-');
                            $('#viewElectionPeriod').text(response.data.period_display);
                            
                            // عرض النافذة المنبثقة
                            $('#viewActivityModal').modal('show');
                        } else {
                     Swal.fire({ // الإشعار الجديد
                        icon: 'error',
                        title: 'خطأ',
                        text: 'فشل تحميل بيانات النشاط: ' + response.message
                    });
                        }
                    },
                    error: function(xhr, status, error) {
                 Swal.fire({ // الإشعار الجديد
                   icon: 'error',
                   title: 'خطأ',
                   text: 'خطأ في الاتصال بالخادم: ' + error
               });
                    }
                });
            }
            
            // دالة لتعديل وتحديث بيانات تفاصيل النشاط
            function updateActivityDetails() {
                // التحقق من صحة النموذج
                if (!validateForm('#editActivityForm')) {
                    return false;
                }
                
                // تحضير البيانات
                var formData = {
                    action: 'update',
                    activityId: $('#editActivityId').val(),
                    activityName: $('#editActivityName').val(),
                    activityGoals: $('#editActivityGoals').val(),
                    activityDescription: $('#editActivityDescription').val(),
                    targetGroup: $('#editTargetGroup').val(),
                    membersList: $('#editMembersList').val(),
                    guestsList: $('#editGuestsList').val(),
                    partners: $('#editPartners').val(),
                    electionPeriod: $('#editElectionPeriod').val()
                };
                
                // إرسال البيانات
                $.ajax({
                    url: 'activity_details_handler.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق النافذة المنبثقة
                            $('#editActivityModal').modal('hide');
                            
                            // إعادة تحميل البيانات
                            loadActivityDetails();
                            
                            // إظهار رسالة نجاح
                    Swal.fire({ // الإشعار الجديد
                       icon: 'success',
                       title: 'تم التحديث',
                       text: 'تم تحديث تفاصيل النشاط بنجاح'
                   });
                        } else {
                    Swal.fire({ // الإشعار الجديد
                        icon: 'error',
                        title: 'خطأ',
                        text: 'فشل تحديث البيانات: ' + response.message
                    });
                        }
                    },
                    error: function(xhr, status, error) {
                Swal.fire({ // الإشعار الجديد
                   icon: 'error',
                   title: 'خطأ',
                   text: 'خطأ في الاتصال بالخادم: ' + error
               });
                    }
                });
            }
            
            // دالة لحذف سجل تفاصيل النشاط
            function deleteActivityDetails(activityId) {
        // استخدام Swal للتأكيد
        Swal.fire({
            title: 'تأكيد الحذف',
            text: "هل أنت متأكد من رغبتك في حذف تفاصيل هذا النشاط؟",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'نعم، قم بالحذف',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                // إرسال طلب الحذف
                $.ajax({
                    url: 'activity_details_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'delete',
                        activityId: activityId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إعادة تحميل البيانات
                            loadActivityDetails();
                            
                            // إظهار رسالة نجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحذف',
                                text: 'تم حذف تفاصيل النشاط بنجاح'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'فشل حذف البيانات: ' + response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'خطأ في الاتصال بالخادم: ' + error
                        });
                    }
                });
                    }
                });
            }
            
            // دالة للتحقق من صحة النموذج
            function validateForm(formSelector) {
                var isValid = true;
                
                // التحقق من الحقول المطلوبة
                $(formSelector + ' [required]').each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        $(this).addClass('is-invalid');
                // إضافة رسالة خطأ إذا لم تكن موجودة
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after('<div class="invalid-feedback">هذا الحقل مطلوب.</div>');
                }
                    } else {
                        $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove(); // إزالة رسالة الخطأ إن وجدت
                    }
                });
                
                if (!isValid) {
            Swal.fire({ // الإشعار الجديد
                icon: 'warning',
                title: 'تنبيه',
                text: 'الرجاء ملء جميع الحقول المطلوبة'
            });
                }
                
                return isValid;
            }
            
            // تحميل الفترات الانتدابية عند تحميل الصفحة
            loadElectionPeriods();
            
            // تحميل بيانات تفاصيل الأنشطة عند تحميل الصفحة
            loadActivityDetails();
            
            // حدث النقر على زر إضافة نشاط
            $('.add-activity-btn').on('click', function() {
                // إعادة تعيين النموذج
                $('#addActivityForm')[0].reset();
         // إزالة أي علامات خطأ سابقة
        $('#addActivityForm .is-invalid').removeClass('is-invalid');
        $('#addActivityForm .invalid-feedback').remove();
                // عرض النافذة المنبثقة
                $('#addActivityModal').modal('show');
            });
            
            // حدث النقر على زر حفظ نشاط جديد
            $('#saveNewActivity').on('click', function() {
                saveActivityDetails();
            });
            
            // حدث النقر على زر عرض تفاصيل النشاط
            $(document).on('click', '.view-activity', function() {
                var activityId = $(this).data('id');
                // فتح البطاقة التقنية للنشاط في نافذة جديدة
                console.log("Activity ID:", activityId); // للتصحيح
                window.open('activities_fiche_pdf.php?id=' + activityId, '_blank');
            });
            
            // حدث النقر على زر تعديل النشاط
            $(document).on('click', '.edit-activity', function() {
                var activityId = $(this).data('id');
        // إزالة أي علامات خطأ سابقة من نموذج التعديل
        $('#editActivityForm .is-invalid').removeClass('is-invalid');
        $('#editActivityForm .invalid-feedback').remove();
                loadActivityDetailsForEdit(activityId);
            });
            
            // حدث النقر على زر عرض لائحة الحضور
            $(document).on('click', '.view-attendance', function() {
                var activityId = $(this).data('id');
                // فتح صفحة لائحة الحضور في نافذة جديدة
                window.open('activities_list_presence_pdf.php?id=' + activityId, '_blank');
            });
            
            // حدث النقر على زر تحديث النشاط
            $('#updateActivity').on('click', function() {
                updateActivityDetails();
            });
            
            // حدث النقر على زر حذف النشاط
            $(document).on('click', '.delete-activity', function() {
                var activityId = $(this).data('id');
        deleteActivityDetails(activityId); // استدعاء الدالة الجديدة التي تستخدم Swal
            });
            
    // حدث تغيير فلتر الفترة الانتدابية (إذا كان موجودًا)
            $('#filterElectionPeriod').on('change', function() {
                var electionPeriodId = $(this).val();
                loadActivityDetails(electionPeriodId);
            });
            
    // إزالة الفلتر (إذا كان موجودًا)
            $('#clearFilter').on('click', function() {
                $('#filterElectionPeriod').val('');
                loadActivityDetails();
            });

    // دالة لتحميل أسماء الأنشطة
    function loadActivityNames() {
        $.ajax({
            url: 'activities_details.php',
            type: 'POST',
            data: { action: 'getActivityNames' },
            success: function(response) {
                if (response.status === 'success') {
                    const activities = response.data;
                    const activityNameSelect = $('#activityName');
                    const editActivityNameSelect = $('#editActivityName');
                    
                    // تفريغ القوائم المنسدلة
                    activityNameSelect.find('option:not(:first)').remove();
                    editActivityNameSelect.find('option:not(:first)').remove();
                    
                    // إضافة الخيارات الجديدة
                    activities.forEach(function(activity) {
                        const option = `<option value="${activity.activity_name}">${activity.activity_name}</option>`;
                        activityNameSelect.append(option);
                        editActivityNameSelect.append(option);
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('خطأ في تحميل أسماء الأنشطة:', error);
            }
        });
    }

    // تحميل أسماء الأنشطة عند فتح النوافذ
    $('#addActivityModal').on('show.bs.modal', function() {
        loadActivityNames();
    });

    $('#editActivityModal').on('show.bs.modal', function() {
        loadActivityNames();
    });

    // تحديد العناصر التي سيتم تطبيق الضبابية عليها
    const contentElements = '.navbar, .content, footer';

    // إضافة تأثير الضبابية عند فتح أي نافذة منبثقة
    $('.modal').on('show.bs.modal', function () {
        $(contentElements).addClass('blur-effect');
    });
    
    // إزالة تأثير الضبابية عند إغلاق النافذة المنبثقة
    $('.modal').on('hidden.bs.modal', function () {
        $(contentElements).removeClass('blur-effect');
    });
        });
    </script>
</body>
</html>