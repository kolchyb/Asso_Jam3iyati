<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

// Handle AJAX request to load election periods
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getElectionPeriods') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getElectionPeriods()]);
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الاجتماعات - نظام إدارة الجمعية</title>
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

        /* Total meetings box styles */
        .total-meetings-box {
            background-color: #1a5f7a;
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .total-meetings-box:hover {
            transform: translateY(-5px);
        }
        
        .total-meetings-box .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .total-meetings-box h3 {
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .total-meetings-box .amount {
            font-size: 2rem;
            font-weight: 700;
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
                                <a class="dropdown-item active" href="meetings_details.php">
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
                    <li class="nav-item dropdown">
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

    <!-- Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>تفاصيل الاجتماعات</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMeetingDetailsModal">
                        <i class="fas fa-plus me-1"></i> إضافة تفاصيل اجتماع
                    </button>
                </div>
            </div>
            
            <!-- Total Meeting Details Box -->
            <div class="total-meetings-box mb-4">
                <h3>مجموع تفاصيل الاجتماعات</h3>
                <div class="amount"><span id="totalMeetingDetails">0</span> تفاصيل</div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i>
                    قائمة تفاصيل الاجتماعات
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="meetingsDetailsTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>الرقم الترتيبي</th>
                                    <th>عنوان الاجتماع</th>
                                    <th>نوع الاجتماع</th>
                                    <th>الجهة المستهدفة</th>
                                    <th>جدول الأعمال</th>
                                    <th>دراسة جدول الأعمال</th>
                                    <th>أهداف الاجتماع</th>
                                    <th>لائحة الحضور</th>
                                    <th>لائحة الضيوف</th>
                                    <th>القرارات والتوصيات</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- إحصائيات تفاصيل الاجتماعات -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center" id="meetingDetailsStatisticsHeader">
                    <div>
                        <i class="fas fa-chart-pie me-2"></i>
                        إحصائيات تفاصيل الاجتماعات
                    </div>
                    <button type="button" class="btn btn-sm btn-link" id="toggleMeetingDetailsCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="meetingDetailsStatisticsBody">
                    <div class="row">
                        <!-- مخطط نسبة أنواع الاجتماعات -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-danger text-white">
                                    نسبة أنواع الاجتماعات
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="meetingTypeChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط عدد الاجتماعات حسب النوع -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-primary text-white">
                                    عدد الاجتماعات حسب النوع
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="meetingCountByTypeChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط نسبة الفئات المستهدفة -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-success text-white">
                                    نسبة الفئات المستهدفة
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="targetGroupChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Meeting Details Modal -->
    <div class="modal fade" id="addMeetingDetailsModal" tabindex="-1" aria-labelledby="addMeetingDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addMeetingDetailsModalLabel">إضافة تفاصيل اجتماع</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addMeetingDetailsForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="meetingTitle" class="form-label">عنوان الاجتماع</label>
                                <select class="form-select" id="meetingTitle" required>
                                    <option value="" selected disabled>-- اختر الاجتماع --</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="meetingType" class="form-label">نوع الاجتماع</label>
                                <select class="form-select" id="meetingType" required>
                                    <option value="" selected disabled>-- اختر نوع الاجتماع --</option>
                                    <option value="عادي">عادي</option>
                                    <option value="استثنائي">استثنائي</option>
                                    <option value="طارئ">طارئ</option>
                                    <option value="الجمع العام العادي">الجمع العام العادي</option>
                                    <option value="الجمع العام الاستثنائي">الجمع العام الاستثنائي</option>
                                    <option value="اجتماع اللجان او لجنة">اجتماع اللجان او لجنة</option>
                                    <option value="اجتماع التنسيق">اجتماع التنسيق</option>
                                    <option value="اجتماع انتخابي">اجتماع انتخابي</option>
                                    <option value="اجتماع المصادقة">اجتماع المصادقة</option>
                                    <option value="اجتماع التقييم والمتابعة">اجتماع التقييم والمتابعة</option>
                                    <option value="اجتماع تأدبي">اجتماع تأدبي</option>
                                    <option value="اجتماع اخر">اجتماع اخر</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="targetGroup" class="form-label">الجهة المستهدفة</label>
                                <input type="text" class="form-control" id="targetGroup" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="agenda" class="form-label">جدول الأعمال</label>
                                <textarea class="form-control" id="agenda" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="agendaStudy" class="form-label">دراسة جدول الأعمال</label>
                                <textarea class="form-control" id="agendaStudy" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="meetingObjectives" class="form-label">أهداف الاجتماع</label>
                                <textarea class="form-control" id="meetingObjectives" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="attendeesList" class="form-label">لائحة الحضور</label>
                                <textarea class="form-control" id="attendeesList" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="guestsList" class="form-label">لائحة الضيوف</label>
                                <textarea class="form-control" id="guestsList" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="decisionsRecommendations" class="form-label">القرارات والتوصيات</label>
                                <textarea class="form-control" id="decisionsRecommendations" rows="3" required></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveNewMeetingDetails">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Meeting Details Modal -->
    <div class="modal fade" id="editMeetingDetailsModal" tabindex="-1" aria-labelledby="editMeetingDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMeetingDetailsModalLabel">تعديل تفاصيل الاجتماع</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editMeetingDetailsForm">
                        <input type="hidden" id="editMeetingDetailsId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editMeetingTitle" class="form-label">عنوان الاجتماع</label>
                                <select class="form-select" id="editMeetingTitle" required>
                                    <option value="" selected disabled>-- اختر الاجتماع --</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editMeetingType" class="form-label">نوع الاجتماع</label>
                                <select class="form-select" id="editMeetingType" required>
                                    <option value="" selected disabled>-- اختر نوع الاجتماع --</option>
                                    <option value="عادي">عادي</option>
                                    <option value="استثنائي">استثنائي</option>
                                    <option value="طارئ">طارئ</option>
                                    <option value="الجمع العام العادي">الجمع العام العادي</option>
                                    <option value="الجمع العام الاستثنائي">الجمع العام الاستثنائي</option>
                                    <option value="اجتماع اللجان او لجنة">اجتماع اللجان او لجنة</option>
                                    <option value="اجتماع التنسيق">اجتماع التنسيق</option>
                                    <option value="اجتماع انتخابي">اجتماع انتخابي</option>
                                    <option value="اجتماع المصادقة">اجتماع المصادقة</option>
                                    <option value="اجتماع التقييم والمتابعة">اجتماع التقييم والمتابعة</option>
                                    <option value="اجتماع تأدبي">اجتماع تأدبي</option>
                                    <option value="اجتماع اخر">اجتماع اخر</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="editTargetGroup" class="form-label">الجهة المستهدفة</label>
                                <input type="text" class="form-control" id="editTargetGroup" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editAgenda" class="form-label">جدول الأعمال</label>
                                <textarea class="form-control" id="editAgenda" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editAgendaStudy" class="form-label">دراسة جدول الأعمال</label>
                                <textarea class="form-control" id="editAgendaStudy" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editMeetingObjectives" class="form-label">أهداف الاجتماع</label>
                                <textarea class="form-control" id="editMeetingObjectives" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editAttendeesList" class="form-label">لائحة الحضور</label>
                                <textarea class="form-control" id="editAttendeesList" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editGuestsList" class="form-label">لائحة الضيوف</label>
                                <textarea class="form-control" id="editGuestsList" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDecisionsRecommendations" class="form-label">القرارات والتوصيات</label>
                                <textarea class="form-control" id="editDecisionsRecommendations" rows="3" required></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateMeetingDetails">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Meeting Details Modal -->
    <div class="modal fade" id="viewMeetingDetailsModal" tabindex="-1" aria-labelledby="viewMeetingDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewMeetingDetailsModalLabel">عرض تفاصيل الاجتماع</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>عنوان الاجتماع:</strong>
                            <p id="viewMeetingTitle"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>نوع الاجتماع:</strong>
                            <p id="viewMeetingType"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>الجهة المستهدفة:</strong>
                        <p id="viewTargetGroup"></p>
                    </div>
                    <div class="mb-3">
                        <strong>جدول الأعمال:</strong>
                        <p id="viewAgenda"></p>
                    </div>
                    <div class="mb-3">
                        <strong>دراسة جدول الأعمال:</strong>
                        <p id="viewAgendaStudy"></p>
                    </div>
                    <div class="mb-3">
                        <strong>أهداف الاجتماع:</strong>
                        <p id="viewMeetingObjectives"></p>
                    </div>
                    <div class="mb-3">
                        <strong>لائحة الحضور:</strong>
                        <p id="viewAttendeesList"></p>
                    </div>
                    <div class="mb-3">
                        <strong>لائحة الضيوف:</strong>
                        <p id="viewGuestsList"></p>
                    </div>
                    <div class="mb-3">
                        <strong>القرارات والتوصيات:</strong>
                        <p id="viewDecisionsRecommendations"></p>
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
                    هل أنت متأكد من رغبتك في حذف تفاصيل هذا الاجتماع؟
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
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="meeting_details.js"></script>
    <script>
        $(document).ready(function() {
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

            // تهيئة جدول البيانات مع البحث
            const meetingsDetailsTable = $('#meetingsDetailsTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
                    "emptyTable": "لا توجد بيانات متاحة في الجدول",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ تفاصيل",
                    "infoEmpty": "عرض 0 إلى 0 من 0 تفاصيل",
                    "infoFiltered": "(تمت تصفيته من _MAX_ تفاصيل إجمالية)",
                    "lengthMenu": "عرض _MENU_ تفاصيل",
                    "loadingRecords": "جاري التحميل...",
                    "processing": "جاري المعالجة...",
                    "search": "بحث عن تفاصيل:",
                    "zeroRecords": "لم يتم العثور على سجلات مطابقة",
                    "paginate": {
                        "first": "الأول",
                        "last": "الأخير",
                        "next": "التالي",
                        "previous": "السابق"
                    },
                    "aria": {
                        "sortAscending": ": تفعيل لفرز العمود تصاعديًا",
                        "sortDescending": ": تفعيل لفرز العمود تنازليًا"
                    }
                }
            });
            
            // تحميل الاجتماعات المتاحة للاختيار منها
            loadAvailableMeetings();
            
            // تحميل تفاصيل الاجتماعات
            loadMeetingDetails();
            
            // إضافة مستمعي الأحداث للأزرار
            $('#saveNewMeetingDetails').on('click', saveMeetingDetails);
            $(document).on('click', '.edit-details', function() {
                const detailsId = $(this).data('id');
                getMeetingDetailsForEdit(detailsId);
            });
            
            $(document).on('click', '.delete-details', function() {
                const detailsId = $(this).data('id');
                const meetingTitle = $(this).closest('tr').find('td:nth-child(2)').text();
                confirmDeleteMeetingDetails(detailsId, meetingTitle);
            });
            
            $(document).on('click', '.view-details', function() {
                const detailsId = $(this).data('id');
                viewMeetingDetails(detailsId);
            });
            
            $(document).on('click', '.view-minutes', function() {
                const detailsId = $(this).data('id');
                window.open(`meeting_minutes.php?id=${detailsId}`, '_blank');
            });
            
            $('#updateMeetingDetails').on('click', updateMeetingDetailsData);
            
            // تصدير البيانات إلى ملف Excel
            $('#exportExcel').on('click', function() {
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.table_to_sheet(document.getElementById('meetingsDetailsTable'));
                XLSX.utils.book_append_sheet(wb, ws, "تفاصيل الاجتماعات");
                XLSX.writeFile(wb, "تفاصيل_الاجتماعات.xlsx");
                
                Swal.fire({
                    icon: 'success',
                    title: 'تم التصدير',
                    text: 'تم تصدير البيانات بنجاح'
                });
            });
            
            // إعادة تعيين النماذج عند إغلاق النوافذ المنبثقة
            $('#addMeetingDetailsModal').on('hidden.bs.modal', function() {
                $('#addMeetingDetailsForm')[0].reset();
            });
            
            $('#editMeetingDetailsModal').on('hidden.bs.modal', function() {
                $('#editMeetingDetailsForm')[0].reset();
            });
        });
        
        /**
         * تحميل الاجتماعات المتاحة لإضافة تفاصيل لها
         */
        function loadAvailableMeetings() {
                $.ajax({
                url: 'meetings_details_handler.php',
                    type: 'POST',
                data: { action: 'getMeetings' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                        // إفراغ القوائم المنسدلة
                        $('#meetingTitle option:not(:first)').remove();
                        
                        // إضافة الاجتماعات إلى القائمة المنسدلة
                        if (response.data.length > 0) {
                            response.data.forEach(function(meeting) {
                                $('#meetingTitle').append(`<option value="${meeting.id}">${meeting.meeting_display}</option>`);
                                $('#editMeetingTitle').append(`<option value="${meeting.id}">${meeting.meeting_display}</option>`);
                            });
                        } else {
                            $('#meetingTitle').append('<option value="" disabled>لا توجد اجتماعات متاحة</option>');
                            Swal.fire({
                                icon: 'info',
                                title: 'معلومة',
                                text: 'لا توجد اجتماعات متاحة لإضافة تفاصيل لها'
                            });
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: response.message || 'حدث خطأ أثناء تحميل الاجتماعات'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ في الاتصال بالخادم: ' + error
                    });
                    console.error('خطأ AJAX:', error);
                }
            });
        }
        
        /**
         * تحميل تفاصيل الاجتماعات من قاعدة البيانات
 */
function loadMeetingDetails() {
            $.ajax({
                url: 'meetings_details_handler.php',
                type: 'POST',
                data: { action: 'load' },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // تحديث عدد تفاصيل الاجتماعات
                        $('#totalMeetingDetails').text(response.data.length);
                        
                        // تحديث جدول البيانات
                        const table = $('#meetingsDetailsTable').DataTable();
                        table.clear();
                        
                        if (response.data.length > 0) {
                            response.data.forEach(function(detail) {
                                table.row.add([
                                    detail.row_number,
                                    detail.meeting_title,
                                    detail.meeting_type,
                                    detail.target_group,
                                    getShortText(detail.agenda, 50),
                                    getShortText(detail.agenda_study, 50),
                                    getShortText(detail.meeting_objectives, 50),
                                    getShortText(detail.attendees_list, 50),
                                    getShortText(detail.guests_list || 'لا يوجد', 50),
                                    getShortText(detail.decisions_recommendations, 50),
                                    `<div class="table-actions">
                <button class="btn btn-sm btn-info view-details" data-id="${detail.id}">
                    <i class="fas fa-eye"></i>
                </button>
                                        <button class="btn btn-sm btn-warning edit-details" data-id="${detail.id}">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger delete-details" data-id="${detail.id}">
                                            <i class="fas fa-trash"></i>
                </button>
                <button class="btn btn-sm btn-secondary view-minutes" data-id="${detail.id}">
                                            <i class="fas fa-file-alt"></i>
                </button>
                                    </div>`
                                ]);
                            });
                        }
                        
                        table.draw();
        } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: response.message || 'حدث خطأ أثناء تحميل تفاصيل الاجتماعات'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ في الاتصال بالخادم: ' + error
                    });
                    console.error('خطأ AJAX:', error);
                }
    });
}

/**
         * حفظ تفاصيل الاجتماع الجديدة
 */
function saveMeetingDetails() {
            // التحقق من صحة النموذج
            const form = document.getElementById('addMeetingDetailsForm');
            if (!form.checkValidity()) {
                form.reportValidity();
        return;
    }
    
            // جمع بيانات النموذج
            const meetingId = $('#meetingTitle').val();
            const meetingTitle = $('#meetingTitle option:selected').text();
            const meetingType = $('#meetingType').val();
            const targetGroup = $('#targetGroup').val();
            const agenda = $('#agenda').val();
            const agendaStudy = $('#agendaStudy').val();
            const meetingObjectives = $('#meetingObjectives').val();
            const attendeesList = $('#attendeesList').val();
            const guestsList = $('#guestsList').val();
            const decisionsRecommendations = $('#decisionsRecommendations').val();
            
            // إرسال البيانات باستخدام Ajax
            $.ajax({
                url: 'meetings_details_handler.php',
                type: 'POST',
                data: {
                    action: 'save',
                    meetingId: meetingId,
                    meetingTitle: meetingTitle,
                    meetingType: meetingType,
                    targetGroup: targetGroup,
                    agenda: agenda,
                    agendaStudy: agendaStudy,
                    meetingObjectives: meetingObjectives,
                    attendeesList: attendeesList,
                    guestsList: guestsList,
                    decisionsRecommendations: decisionsRecommendations
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // إغلاق النافذة المنبثقة وإعادة تحميل البيانات
                        $('#addMeetingDetailsModal').modal('hide');
                        form.reset();
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'تمت الإضافة',
                            text: response.message || 'تم إضافة تفاصيل الاجتماع بنجاح'
                        });
                        
                        // إعادة تحميل الاجتماعات المتاحة وتفاصيل الاجتماعات
                        loadAvailableMeetings();
            loadMeetingDetails();
        } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: response.message || 'فشل إضافة تفاصيل الاجتماع'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ في الاتصال بالخادم: ' + error
                    });
                    console.error('خطأ AJAX:', error);
                }
    });
}

/**
         * عرض تفاصيل الاجتماع في وضع القراءة فقط
 */
function viewMeetingDetails(detailsId) {
            $.ajax({
                url: 'meetings_details_handler.php',
                type: 'POST',
                data: {
                    action: 'get',
                    detailsId: detailsId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const details = response.data;
                        
                        // عرض البيانات في النافذة المنبثقة
                        $('#viewMeetingTitle').text(details.meeting_title);
                        $('#viewMeetingType').text(details.meeting_type);
                        $('#viewTargetGroup').text(details.target_group);
                        $('#viewAgenda').text(details.agenda);
                        $('#viewAgendaStudy').text(details.agenda_study);
                        $('#viewMeetingObjectives').text(details.meeting_objectives);
                        $('#viewAttendeesList').text(details.attendees_list);
                        $('#viewGuestsList').text(details.guests_list || 'لا يوجد');
                        $('#viewDecisionsRecommendations').text(details.decisions_recommendations);
                        
                        // إظهار النافذة المنبثقة
                        $('#viewMeetingDetailsModal').modal('show');
        } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ في الاتصال بالخادم: ' + error
                    });
                    console.error('خطأ AJAX:', error);
                }
    });
}

/**
         * الحصول على بيانات تفاصيل الاجتماع للتعديل
         */
        function getMeetingDetailsForEdit(detailsId) {
            $.ajax({
                url: 'meetings_details_handler.php',
                type: 'POST',
                data: {
                    action: 'get',
                    detailsId: detailsId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const details = response.data;
                        
                        // تعيين معرف التفاصيل للتعديل
                        $('#editMeetingDetailsId').val(details.id);
                        
                        // ملء النموذج بالبيانات الحالية
                        // يجب إضافة الاجتماع إلى القائمة المنسدلة إذا لم يكن موجوداً
                        if ($('#editMeetingTitle option[value="' + details.meeting_id + '"]').length === 0) {
                            $('#editMeetingTitle').append(`<option value="${details.meeting_id}">${details.meeting_title}</option>`);
                        }
                        
                        $('#editMeetingTitle').val(details.meeting_id);
                        $('#editMeetingType').val(details.meeting_type);
                        $('#editTargetGroup').val(details.target_group);
                        $('#editAgenda').val(details.agenda);
                        $('#editAgendaStudy').val(details.agenda_study);
                        $('#editMeetingObjectives').val(details.meeting_objectives);
                        $('#editAttendeesList').val(details.attendees_list);
                        $('#editGuestsList').val(details.guests_list);
                        $('#editDecisionsRecommendations').val(details.decisions_recommendations);
                        
                        // عرض النافذة المنبثقة
                        $('#editMeetingDetailsModal').modal('show');
        } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ في الاتصال بالخادم: ' + error
                    });
                    console.error('خطأ AJAX:', error);
                }
    });
}

/**
         * تحديث بيانات تفاصيل الاجتماع
         */
        function updateMeetingDetailsData() {
            // التحقق من صحة النموذج
            const form = document.getElementById('editMeetingDetailsForm');
            if (!form.checkValidity()) {
                form.reportValidity();
        return;
    }
    
            // جمع بيانات النموذج
            const detailsId = $('#editMeetingDetailsId').val();
            const meetingTitle = $('#editMeetingTitle option:selected').text();
            const meetingType = $('#editMeetingType').val();
            const targetGroup = $('#editTargetGroup').val();
            const agenda = $('#editAgenda').val();
            const agendaStudy = $('#editAgendaStudy').val();
            const meetingObjectives = $('#editMeetingObjectives').val();
            const attendeesList = $('#editAttendeesList').val();
            const guestsList = $('#editGuestsList').val();
            const decisionsRecommendations = $('#editDecisionsRecommendations').val();
            
            // إرسال البيانات باستخدام Ajax
            $.ajax({
                url: 'meetings_details_handler.php',
                type: 'POST',
                data: {
                    action: 'update',
                    detailsId: detailsId,
                    meetingTitle: meetingTitle,
                    meetingType: meetingType,
                    targetGroup: targetGroup,
                    agenda: agenda,
                    agendaStudy: agendaStudy,
                    meetingObjectives: meetingObjectives,
                    attendeesList: attendeesList,
                    guestsList: guestsList,
                    decisionsRecommendations: decisionsRecommendations
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // إغلاق النافذة المنبثقة وإعادة تحميل البيانات
                        $('#editMeetingDetailsModal').modal('hide');
                        form.reset();
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'تم التحديث',
                            text: response.message || 'تم تحديث تفاصيل الاجتماع بنجاح'
                        });
                        
                        // إعادة تحميل تفاصيل الاجتماعات
                        loadMeetingDetails();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: response.message || 'فشل تحديث تفاصيل الاجتماع'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ في الاتصال بالخادم: ' + error
                    });
                    console.error('خطأ AJAX:', error);
                }
    });
}

/**
         * تأكيد حذف تفاصيل الاجتماع
 */
        function confirmDeleteMeetingDetails(detailsId, meetingTitle) {
            Swal.fire({
                title: 'تأكيد الحذف',
                text: `هل أنت متأكد من حذف تفاصيل الاجتماع "${meetingTitle}"؟`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteMeetingDetails(detailsId);
                }
            });
        }

        /**
         * حذف تفاصيل الاجتماع
         */
        function deleteMeetingDetails(detailsId) {
            $.ajax({
                url: 'meetings_details_handler.php',
                type: 'POST',
                data: {
                    action: 'delete',
                    detailsId: detailsId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'تم الحذف',
                            text: response.message || 'تم حذف تفاصيل الاجتماع بنجاح'
                        });
                        
                        // إعادة تحميل الاجتماعات المتاحة وتفاصيل الاجتماعات
                        loadAvailableMeetings();
                        loadMeetingDetails();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: response.message || 'فشل حذف تفاصيل الاجتماع'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ في الاتصال بالخادم: ' + error
                    });
                    console.error('خطأ AJAX:', error);
                }
            });
        }

        /**
         * عرض نص مختصر مع إضافة علامة "..." للنصوص الطويلة
         */
        function getShortText(text, maxLength) {
            if (!text) return '';
            if (text.length <= maxLength) return text;
            return text.substring(0, maxLength) + '...';
        }
    </script>
    
</body>
</html> 