<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
require_once 'config.php';
requireLogin();

// Include database connection
require_once 'config.php';

/**
 * Function to get all election periods for dropdown
 * 
 * @return array Array of election periods
 */
function getAllElectionPeriods() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // Query to get election periods
        $sql = "SELECT 
                    id,
                    period_display
                FROM election_periods
                WHERE association_id = :association_id
                ORDER BY second_year DESC, first_year DESC";
        
        // Execute query
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Log error
        error_log('Error fetching election periods: ' . $e->getMessage());
        return [];
    }
}

// Handle AJAX request to load election periods
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getElectionPeriods') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getAllElectionPeriods()]);
    exit();
}
/**
 * Function to get all activity income
 * 
 * @return array Array of activity income
 */
function getAllActivityIncome() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // Query to get activity income
        $sql = "SELECT 
                    ai.id,
                    al.activity_id AS activity_id,
                    al.activity_name AS activity_name,
                    ai.income_type,
                    ai.quantity,
                    ai.unit_price,
                    (ai.quantity * ai.unit_price) AS total_price,
                    ep.period_display AS election_period,
                    ai.created_at
                FROM activity_income ai
                JOIN activities_list al ON ai.activity_id = al.activity_id
                JOIN election_periods ep ON al.election_period_id = ep.id
                WHERE al.association_id = :association_id
                ORDER BY ai.created_at DESC";
        
        // Execute query
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Log error
        error_log('Error fetching activity income: ' . $e->getMessage());
        return [];
    }
}

/**
 * دالة لحفظ مدخول نشاط جديد في قاعدة البيانات
 * 
 * @param int $activityId رقم النشاط
 * @param string $incomeType نوع المدخول
 * @param int $quantity العدد
 * @param float $unitPrice ثمن الوحدة
 * @return bool نجاح العملية
 */
function saveActivityIncome($activityId, $incomeType, $quantity, $unitPrice) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // تحضير استعلام إضافة المدخول
        $sql = "INSERT INTO activity_income (
                    association_id, activity_id, income_type,
                    quantity, unit_price
                ) VALUES (
                    :association_id, :activity_id, :income_type,
                    :quantity, :unit_price
                )";
                
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'activity_id' => $activityId,
            'income_type' => $incomeType,
            'quantity' => $quantity,
            'unit_price' => $unitPrice
        ]);
        
        return $result;
    } catch (PDOException $e) {
        // تسجيل الخطأ
        error_log('Error saving activity income: ' . $e->getMessage());
        return false;
    }
}

/**
 * دالة لتحديث بيانات مدخول نشاط موجود
 * 
 * @param int $incomeId رقم المدخول
 * @param int $activityId رقم النشاط
 * @param string $incomeType نوع المدخول
 * @param int $quantity العدد
 * @param float $unitPrice ثمن الوحدة
 * @return bool نجاح العملية
 */
function updateActivityIncome($incomeId, $activityId, $incomeType, $quantity, $unitPrice) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE activity_income SET 
                    activity_id = :activity_id, 
                    income_type = :income_type, 
                    quantity = :quantity, 
                    unit_price = :unit_price
                WHERE id = :income_id 
                AND association_id = :association_id";
                
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'income_id' => $incomeId,
            'activity_id' => $activityId,
            'income_type' => $incomeType,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'association_id' => $associationId
        ]);
        
        return $result;
    } catch (PDOException $e) {
        // تسجيل الخطأ
        error_log('Error updating activity income: ' . $e->getMessage());
        return false;
    }
}

/**
 * دالة لحذف مدخول نشاط من قاعدة البيانات
 * 
 * @param int $incomeId رقم المدخول
 * @return bool نجاح العملية
 */
function deleteActivityIncome($incomeId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // تحضير استعلام حذف المدخول
        $sql = "DELETE FROM activity_income 
                WHERE id = :income_id 
                AND association_id = :association_id";
                
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'income_id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        return $result;
    } catch (PDOException $e) {
        // تسجيل الخطأ
        error_log('Error deleting activity income: ' . $e->getMessage());
        return false;
    }
}

/**
 * دالة للحصول على مدخول نشاط محدد
 * 
 * @param int $incomeId رقم المدخول
 * @return array|null بيانات المدخول
 */
function getActivityIncomeById($incomeId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT 
                    ai.id, 
                    ai.activity_id, 
                    ai.income_type, 
                    ai.quantity, 
                    ai.unit_price, 
                    ai.total_price,
                    ai.created_at, 
                    al.activity_name, 
                    ep.id AS election_period_id,
                    ep.period_display AS election_period
                FROM activity_income ai
                JOIN activities_list al ON ai.activity_id = al.activity_id
                JOIN election_periods ep ON al.election_period_id = ep.id
                WHERE ai.id = :income_id 
                AND ai.association_id = :association_id";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'income_id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // تسجيل الخطأ
        error_log('Error getting activity income: ' . $e->getMessage());
        return null;
    }
}

/**
 * Function to get total activity income
 * 
 * @return float Total amount of activity income
 */
function getTotalActivityIncome() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // Query to get sum of activity income
        $sql = "SELECT 
                    SUM(ai.quantity * ai.unit_price) AS total
                FROM activity_income ai
                JOIN activities_list al ON ai.activity_id = al.activity_id
                WHERE al.association_id = :association_id";
        
        // Execute query
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?: 0;
    } catch (PDOException $e) {
        // Log error
        error_log('Error calculating total activity income: ' . $e->getMessage());
        return 0;
    }
}

/**
 * Function to get all activities for dropdown
 * 
 * @return array Array of activities
 */
function getAllActivities() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // Query to get activities
        $sql = "SELECT 
                    al.activity_id AS id,
                    al.activity_name AS name
                FROM activities_list al
                WHERE al.association_id = :association_id
                ORDER BY al.activity_date DESC";
        
        // Execute query
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Log error
        error_log('Error fetching activities: ' . $e->getMessage());
        return [];
    }
}


?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مداخيل الأنشطة - نظام إدارة الجمعية</title>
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
        
        /* Summary box styles */
        .summary-box {
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            color: white;
            transition: transform 0.3s;
        }
        
        .summary-box:hover {
            transform: translateY(-5px);
        }
        
        .summary-box h3 {
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .summary-box .amount {
            font-size: 2rem;
            font-weight: 700;
        }
        
        .summary-box .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .income-box {
            background-color: #28a745;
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
                        <a class="nav-link dropdown-toggle" href="#" id="meetingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                                <a class="dropdown-item active" href="activities_income.php">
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
                <h2>مداخيل الأنشطة</h2>
                <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addIncomeModal">
                        <i class="fas fa-plus me-1"></i> إضافة مدخول نشاط
                    </button>
                    <button class="btn btn-success" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-danger" id="exportPDF">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                </div>
            </div>
            
            <!-- Summary Box -->
            <div class="row">
                <div class="box mb-4">
                    <div class="summary-box income-box">
                        <div class="icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3>مجموع مداخيل الأنشطة</h3>
                        <div class="amount" id="totalIncome"><?php echo number_format(getTotalActivityIncome(), 2); ?> درهم</div>
                    </div>
                </div>
            </div>
            
            <!-- Activity Income Table -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-hand-holding-usd me-2"></i>
                    قائمة مداخيل الأنشطة
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="activityIncomeTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم النشاط</th>
                                    <th>اسم النشاط</th>
                                    <th>نوع المدخول</th>
                                    <th>العدد</th>
                                    <th>ثمن الوحدة</th>
                                    <th>الثمن الإجمالي</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $incomes = getAllActivityIncome();
                                foreach ($incomes as $income) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($income['activity_id']) . "</td>";
                                    echo "<td>" . htmlspecialchars($income['activity_name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($income['income_type']) . "</td>";
                                    echo "<td>" . htmlspecialchars($income['quantity']) . "</td>";
                                    echo "<td>" . number_format($income['unit_price'], 2) . " درهم</td>";
                                    echo "<td>" . number_format($income['total_price'], 2) . " درهم</td>";
                                    echo "<td>" . htmlspecialchars($income['election_period']) . "</td>";
                                    echo "<td class='text-center'>";
                                    echo "<div class='table-actions'>";
                                    echo "<button class='btn btn-sm btn-info view-btn' data-bs-toggle='modal' data-bs-target='#viewIncomeModal'";
                                    echo " data-id='" . $income['id'] . "'>";
                                    echo "<i class='fas fa-eye'></i>";
                                    echo "</button>";
                                    echo "<button class='btn btn-sm btn-warning edit-btn' data-bs-toggle='modal' data-bs-target='#editIncomeModal'";
                                    echo " data-id='" . $income['id'] . "'>";
                                    echo "<i class='fas fa-edit'></i>";
                                    echo "</button>";
                                    echo "<button class='btn btn-sm btn-danger delete-btn'";
                                    echo " data-id='" . $income['id'] . "'>";
                                    echo "<i class='fas fa-trash'></i>";
                                    echo "</button>";
                                    echo "</div>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- إحصائيات مداخيل الأنشطة -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center" id="activityIncomeStatisticsHeader">
                    <div>
                        <i class="fas fa-chart-pie me-2"></i>
                        إحصائيات مداخيل الأنشطة
                    </div>
                    <button type="button" class="btn btn-sm btn-link" id="toggleActivityIncomeCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="activityIncomeStatisticsBody">
                    <div class="row">
                        <!-- مخطط نسبة مداخيل الأنشطة حسب الأنواع -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-info text-white">
                                    نسبة المداخيل حسب الأنواع
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="activityIncomeByTypeChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط مداخيل حسب اسم النشاط -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-success text-white">
                                    مداخيل حسب اسم النشاط
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="activityIncomeByActivityChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط نسبة كل نشاط من إجمالي المداخيل -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-primary text-white">
                                    نسبة كل نشاط من إجمالي المداخيل
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="activityIncomePercentageChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Add Activity Income Modal -->
    <div class="modal fade" id="addIncomeModal" tabindex="-1" aria-labelledby="addIncomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addIncomeModalLabel">إضافة مدخول نشاط جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addIncomeForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="activity_id" class="form-label">النشاط</label>
                                <select class="form-select" id="activity_id" name="activity_id" required>
                                    <option value="">اختر النشاط</option>
                                    <?php
                                        $activities = getAllActivities();
                                        foreach ($activities as $activity) {
                                            echo "<option value='" . $activity['id'] . "'>" . $activity['name'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="income_type" class="form-label">نوع المدخول</label>
                                <select class="form-select" id="income_type" name="income_type" required>
                                    <option value="">اختر نوع المدخول</option>
                                    <option value="بيع تذاكر">بيع تذاكر</option>
                                    <option value="دعم">دعم</option>
                                    <option value="إعانات">إعانات</option>
                                    <option value="منح">منح</option>
                                    <option value="تبرعات">تبرعات</option>
                                    <option value="رسوم مشاركة">رسوم مشاركة</option>
                                    <option value="رعاية">رعاية</option>
                                    <option value="أخرى">أخرى</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="electionperiod" class="form-label">الفترة الانتدابية</label>
                                <select class="form-select" id="electionperiod" name="electionperiod" required>
                                    <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                    <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="quantity" class="form-label">العدد</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="unit_price" class="form-label">ثمن الوحدة (درهم)</label>
                                <input type="number" class="form-control" id="unit_price" name="unit_price" min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="mb-3" id="total_price_display">
                            <label class="form-label">الثمن الإجمالي</label>
                            <div class="form-control bg-light" id="calculated_total_price">0.00 درهم</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveIncome">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Activity Income Modal -->
    <div class="modal fade" id="viewIncomeModal" tabindex="-1" aria-labelledby="viewIncomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewIncomeModalLabel">تفاصيل مدخول النشاط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>رقم النشاط:</strong>
                            <p id="viewActivityId"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>اسم النشاط:</strong>
                            <p id="viewActivityName"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>نوع المدخول:</strong>
                            <p id="viewIncomeType"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>العدد:</strong>
                            <p id="viewQuantity"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>ثمن الوحدة:</strong>
                            <p id="viewUnitPrice"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>الثمن الإجمالي:</strong>
                            <p id="viewTotalPrice"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>الفترة الانتدابية:</strong>
                            <p id="viewElectionPeriod"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>تاريخ الإضافة:</strong>
                            <p id="viewCreatedAt"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Activity Income Modal -->
    <div class="modal fade" id="editIncomeModal" tabindex="-1" aria-labelledby="editIncomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editIncomeModalLabel">تعديل مدخول النشاط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editIncomeForm">
                        <input type="hidden" id="edit_income_id" name="income_id">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="edit_activity_id" class="form-label">النشاط</label>
                                <select class="form-select" id="edit_activity_id" name="activity_id" required>
                                    <option value="">اختر النشاط</option>
                                    <?php
                                        $activities = getAllActivities();
                                        foreach ($activities as $activity) {
                                            echo "<option value='" . $activity['id'] . "'>" . $activity['name'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_income_type" class="form-label">نوع المدخول</label>
                                <select class="form-select" id="edit_income_type" name="income_type" required>
                                    <option value="">اختر نوع المدخول</option>
                                    <option value="بيع تذاكر">بيع تذاكر</option>
                                    <option value="دعم">دعم</option>
                                    <option value="إعانات">إعانات</option>
                                    <option value="منح">منح</option>
                                    <option value="تبرعات">تبرعات</option>
                                    <option value="رسوم مشاركة">رسوم مشاركة</option>
                                    <option value="رعاية">رعاية</option>
                                    <option value="أخرى">أخرى</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="editelectionperiod" class="form-label">الفترة الانتدابية</label>
                                <select class="form-select" id="editelectionperiod" name="electionperiod" required>
                                    <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                    <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="edit_quantity" class="form-label">العدد</label>
                                <input type="number" class="form-control" id="edit_quantity" name="quantity" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_unit_price" class="form-label">ثمن الوحدة (درهم)</label>
                                <input type="number" class="form-control" id="edit_unit_price" name="unit_price" min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="mb-3" id="edit_total_price_display">
                            <label class="form-label">الثمن الإجمالي</label>
                            <div class="form-control bg-light" id="edit_calculated_total_price">0.00 درهم</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateIncome">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteIncomeModal" tabindex="-1" aria-labelledby="deleteIncomeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteIncomeModalLabel">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    هل أنت متأكد من رغبتك في حذف هذا المدخول؟
                    <input type="hidden" id="delete_income_id">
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    <!-- إضافة ملف الرسوم البيانية لمداخيل الأنشطة -->
    <script src="activity_income_charts.js"></script>
    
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

            // Load election periods for dropdowns
            loadElectionPeriods();
            
            // Function to load election periods
            function loadElectionPeriods() {
                $.ajax({
                    url: 'activities_expenses.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // Clear existing options except the first one
                            $('#electionperiod option:not(:first)').remove();
                            $('#editelectionperiod option:not(:first)').remove();
                            
                            // Add new options to both dropdowns
                            response.data.forEach(function(period) {
                                const option = `<option value="${period.id}">${period.period_display}</option>`;
                                $('#electionperiod').append(option);
                                $('#editelectionperiod').append(option);
                            });
                        } else {
                            console.error('No election periods found or error occurred');
                            // Add a default option if no periods found
                            const defaultOption = '<option value="0">غير محدد</option>';
                            $('#electionperiod').append(defaultOption);
                            $('#editelectionperiod').append(defaultOption);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading election periods:', error);
                        // Add a default option if error occurs
                        const defaultOption = '<option value="0">غير محدد</option>';
                        $('#electionperiod').append(defaultOption);
                        $('#editelectionperiod').append(defaultOption);
                    }
                });
            }
            // Initialize DataTable with search
            var table = $('#activityIncomeTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
                    "emptyTable": "لا توجد بيانات متاحة في الجدول",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ مداخيل",
                    "infoEmpty": "عرض 0 إلى 0 من 0 مداخيل",
                    "infoFiltered": "(تمت تصفيته من _MAX_ مداخيل إجمالية)",
                    "lengthMenu": "عرض _MENU_ مداخيل",
                    "loadingRecords": "جاري التحميل...",
                    "processing": "جاري المعالجة...",
                    "search": "بحث:",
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
                },
                "order": [[0, 'desc']] // Sort by activity ID column in descending order
            });

            // Create alert container for notifications if it doesn't exist
            if ($('#alertContainer').length === 0) {
                $('<div id="alertContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999; width: 350px;"></div>').appendTo('body');
            }
            
            // Function to show notification
            function showNotification(message, type = 'success') {
                // Create alert
                const alert = $(`
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                
                // Add to container
                $('#alertContainer').append(alert);
                
                // Auto dismiss after 5 seconds
                // setTimeout(function() {
                //     alert.alert('close');
                // }, 5000); // التعليق على الإغلاق التلقائي
            }

            // Calculate total price when quantity or unit price changes
            $('#quantity, #unit_price').on('input', function() {
                calculateTotalPrice();
            });

            function calculateTotalPrice() {
                var quantity = parseFloat($('#quantity').val()) || 0;
                var unitPrice = parseFloat($('#unit_price').val()) || 0;
                var totalPrice = quantity * unitPrice;
                $('#calculated_total_price').text(totalPrice.toFixed(2) + ' درهم');
            }

            // Calculate total price for edit form
            $('#edit_quantity, #edit_unit_price').on('input', function() {
                calculateEditTotalPrice();
            });

            function calculateEditTotalPrice() {
                var quantity = parseFloat($('#edit_quantity').val()) || 0;
                var unitPrice = parseFloat($('#edit_unit_price').val()) || 0;
                var totalPrice = quantity * unitPrice;
                $('#edit_calculated_total_price').text(totalPrice.toFixed(2) + ' درهم');
            }

            // Add new activity income
            $('#saveIncome').click(function() {
                // Validate form
                if (!$('#addIncomeForm')[0].checkValidity()) {
                    $('#addIncomeForm')[0].reportValidity();
                    return;
                }

                // Get form values
                var activityId = $('#activity_id').val();
                var incomeType = $('#income_type').val();
                var quantity = $('#quantity').val();
                var unitPrice = $('#unit_price').val();

                // Send AJAX request to add income
                $.ajax({
                    url: 'activity_income_handler.php',
                    type: 'POST',
                    data: {
                        action: 'add',
                        activity_id: activityId,
                        income_type: incomeType,
                        quantity: quantity,
                        unit_price: unitPrice
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Close modal
                            $('#addIncomeModal').modal('hide');
                            
                            // Reset form
                            $('#addIncomeForm')[0].reset();
                            $('#calculated_total_price').text('0.00 درهم');
                            
                            // Refresh page to update data
                            location.reload();
                            
                            // Show success message
                            //showNotification('تمت إضافة مدخول النشاط بنجاح'); // تم التعليق
                            Swal.fire({ // الإشعار الجديد
                                icon: 'success',
                                title: 'تم الإضافة',
                                text: 'تمت إضافة مدخول النشاط بنجاح'
                            });
                        } else {
                            // Show error message
                            //showNotification('حدث خطأ أثناء إضافة مدخول النشاط: ' + response.message, 'danger'); // تم التعليق
                            Swal.fire({ // الإشعار الجديد
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء إضافة مدخول النشاط: ' + response.message
                            });
                        }
                    },
                    error: function() {
                        //showNotification('حدث خطأ أثناء الاتصال بالخادم', 'danger'); // تم التعليق
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء الاتصال بالخادم'
                        });
                    }
                });
            });

            // View activity income details
            $(document).on('click', '.view-btn', function() {
                var incomeId = $(this).data('id');
                
                // Send AJAX request to get income details
                $.ajax({
                    url: 'activity_income_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        income_id: incomeId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            var income = response.data;
                            
                            // Populate modal with income details
                            $('#viewActivityId').text(income.activity_id);
                            $('#viewActivityName').text(income.activity_name);
                            $('#viewIncomeType').text(income.income_type);
                            $('#viewQuantity').text(income.quantity);
                            $('#viewUnitPrice').text(parseFloat(income.unit_price).toFixed(2) + ' درهم');
                            $('#viewTotalPrice').text(parseFloat(income.total_price).toFixed(2) + ' درهم');
                            $('#viewElectionPeriod').text(income.election_period);
                            $('#viewCreatedAt').text(income.created_at);
                        } else {
                            //showNotification('حدث خطأ أثناء جلب بيانات المدخول: ' + response.message, 'danger'); // تم التعليق
                            Swal.fire({ // الإشعار الجديد
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء جلب بيانات المدخول: ' + response.message
                            });
                        }
                    },
                    error: function() {
                        //showNotification('حدث خطأ أثناء الاتصال بالخادم', 'danger'); // تم التعليق
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء الاتصال بالخادم'
                        });
                    }
                });
            });

            // Prepare edit modal
            $(document).on('click', '.edit-btn', function() {
                var incomeId = $(this).data('id');
                
                // Send AJAX request to get income details
                $.ajax({
                    url: 'activity_income_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        income_id: incomeId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            var income = response.data;
                            
                            // Populate edit form with income details
                            $('#edit_income_id').val(income.id);
                            $('#edit_activity_id').val(income.activity_id);
                            $('#edit_income_type').val(income.income_type);
                            $('#edit_quantity').val(income.quantity);
                            $('#edit_unit_price').val(parseFloat(income.unit_price).toFixed(2));
                            
                            // تعيين الفترة الانتدابية المرتبطة بالمدخول
                            if (income.election_period_id) {
                                $('#editelectionperiod').val(income.election_period_id);
                            }
                            
                            // Calculate and display total price
                            calculateEditTotalPrice();
                        } else {
                            //showNotification('حدث خطأ أثناء جلب بيانات المدخول: ' + response.message, 'danger'); // تم التعليق
                            Swal.fire({ // الإشعار الجديد
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء جلب بيانات المدخول: ' + response.message
                            });
                        }
                    },
                    error: function() {
                        //showNotification('حدث خطأ أثناء الاتصال بالخادم', 'danger'); // تم التعليق
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء الاتصال بالخادم'
                        });
                    }
                });
            });

            // Update activity income
            $('#updateIncome').click(function() {
                // Validate form
                if (!$('#editIncomeForm')[0].checkValidity()) {
                    $('#editIncomeForm')[0].reportValidity();
                    return;
                }

                // Get form values
                var incomeId = $('#edit_income_id').val();
                var activityId = $('#edit_activity_id').val();
                var incomeType = $('#edit_income_type').val();
                var quantity = $('#edit_quantity').val();
                var unitPrice = $('#edit_unit_price').val();
                var electionPeriodId = $('#editelectionperiod').val();

                // Send AJAX request to update income
                $.ajax({
                    url: 'activity_income_handler.php',
                    type: 'POST',
                    data: {
                        action: 'update',
                        income_id: incomeId,
                        activity_id: activityId,
                        income_type: incomeType,
                        quantity: quantity,
                        unit_price: unitPrice,
                        election_period_id: electionPeriodId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Close modal
                            $('#editIncomeModal').modal('hide');
                            
                            // Refresh page to update data
                            location.reload();
                            
                            // Show success message
                            //showNotification('تم تحديث مدخول النشاط بنجاح'); // تم التعليق
                            Swal.fire({ // الإشعار الجديد
                                icon: 'success',
                                title: 'تم التحديث',
                                text: 'تم تحديث مدخول النشاط بنجاح'
                            });
                        } else {
                            //showNotification('حدث خطأ أثناء تحديث مدخول النشاط: ' + response.message, 'danger'); // تم التعليق
                            Swal.fire({ // الإشعار الجديد
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء تحديث مدخول النشاط: ' + response.message
                            });
                        }
                    },
                    error: function() {
                        //showNotification('حدث خطأ أثناء الاتصال بالخادم', 'danger'); // تم التعليق
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء الاتصال بالخادم'
                        });
                    }
                });
            });

            // Prepare delete modal
            $(document).on('click', '.delete-btn', function() {
                var incomeId = $(this).data('id');
                $('#delete_income_id').val(incomeId);
                $('#deleteIncomeModal').modal('show');
            });

            // Delete activity income
            $('#confirmDelete').click(function() {
                var incomeId = $('#delete_income_id').val();
                
                // استخدام Swal للتأكيد قبل الحذف
                Swal.fire({
                    title: 'تأكيد الحذف',
                    text: "هل أنت متأكد من رغبتك في حذف هذا المدخول؟",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، قم بالحذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send AJAX request to delete income
                        $.ajax({
                            url: 'activity_income_handler.php',
                            type: 'POST',
                            data: {
                                action: 'delete',
                                income_id: incomeId
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success') {
                                    // Close modal
                                    $('#deleteIncomeModal').modal('hide');
                                    
                                    // Refresh page to update data
                                    location.reload(); // يمكنك تحسين هذا لاحقًا بتحديث الجدول فقط
                                    
                                    // Show success message
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'تم الحذف',
                                        text: 'تم حذف مدخول النشاط بنجاح'
                                    });
                                } else {
                                    // Show error message
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'خطأ',
                                        text: 'حدث خطأ أثناء حذف مدخول النشاط: ' + response.message
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطأ',
                                    text: 'حدث خطأ أثناء الاتصال بالخادم'
                                });
                            }
                        });
                    }
                });
            });

            // Export to Excel
            $('#exportExcel').click(function() {
                // Create a new workbook
                var wb = XLSX.utils.book_new();
                
                // Get table headers
                var headers = [];
                $('#activityIncomeTable thead th').each(function() {
                    headers.push($(this).text());
                });
                
                // Remove the actions column header
                headers.pop();
                
                // Get table data
                var data = [headers];
                table.rows().every(function() {
                    var rowData = this.data();
                    // Remove the HTML from the actions column
                    rowData.pop();
                    data.push(rowData);
                });
                
                // Create worksheet
                var ws = XLSX.utils.aoa_to_sheet(data);
                
                // Add the worksheet to the workbook
                XLSX.utils.book_append_sheet(wb, ws, 'مداخيل_الأنشطة');
                
                // Generate Excel file and trigger download
                XLSX.writeFile(wb, 'مداخيل_الأنشطة.xlsx');
                
                // Show success notification
                //showNotification('تم تصدير البيانات بنجاح إلى ملف Excel'); // تم التعليق
                Swal.fire({ // الإشعار الجديد
                    icon: 'success',
                    title: 'تم التصدير',
                    text: 'تم تصدير البيانات بنجاح إلى ملف Excel'
                });
            });
            
            // Export to PDF
            $('#exportPDF').click(function() {
                // تحميل قائمة الأنشطة
                $.ajax({
                    url: 'activity_income_handler.php',
                    type: 'POST',
                    data: { action: 'getActivities' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // تفريغ قائمة الأنشطة
                            $('#pdfActivity').empty();
                            $('#pdfActivity').append('<option value="0" selected>جميع الأنشطة</option>');
                            
                            // إضافة الأنشطة إلى القائمة
                            response.data.forEach(function(activity) {
                                $('#pdfActivity').append(`<option value="${activity.id}">${activity.name}</option>`);
                            });
                            
                            // عرض النافذة المنبثقة
                            $('#pdfExportModal').modal('show');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء تحميل الأنشطة: ' + response.message
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء الاتصال بالخادم'
                        });
                    }
                });
            });
            
            // ====== تحميل البيانات للعرض في الجدول ======
            function loadActivityIncomeData() {
                $.ajax({
                    url: 'activity_income_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getAll'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Clear current table data
                            table.clear();
                            
                            // Add new data to table
                            response.data.forEach(function(income) {
                                var actionsButtons = `
                                    <div class="table-actions">
                                        <button class="btn btn-sm btn-info view-btn" data-bs-toggle="modal" data-bs-target="#viewIncomeModal" data-id="${income.id}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning edit-btn" data-bs-toggle="modal" data-bs-target="#editIncomeModal" data-id="${income.id}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-btn" data-id="${income.id}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                `;
                                
                                table.row.add([
                                    income.activity_id,
                                    income.activity_name,
                                    income.income_type,
                                    income.quantity,
                                    parseFloat(income.unit_price).toFixed(2) + ' درهم',
                                    parseFloat(income.total_price).toFixed(2) + ' درهم',
                                    income.election_period,
                                    actionsButtons
                                ]).draw(false);
                            });
                            
                            // Update total income
                            updateTotalIncome();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء تحميل بيانات مداخيل الأنشطة: ' + response.message
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء الاتصال بالخادم'
                        });
                    }
                });
            }
            
            // تحديث إجمالي المداخيل
            function updateTotalIncome() {
                $.ajax({
                    url: 'activity_income_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getTotalIncome'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#totalIncome').text(parseFloat(response.data.total).toFixed(2) + ' درهم');
                        }
                    }
                });
            }
            
            // Load activities for selection
            function loadActivities() {
                $.ajax({
                    url: 'activity_income_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getActivities'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Clear existing options except the first one
                            $('#activity_id option:not(:first)').remove();
                            $('#edit_activity_id option:not(:first)').remove();
                            
                            // Add new options to both dropdowns
                            response.data.forEach(function(activity) {
                                const option = `<option value="${activity.id}">${activity.name}</option>`;
                                $('#activity_id').append(option);
                                $('#edit_activity_id').append(option);
                            });
                        }
                    }
                });
            }
            
            // تحميل البيانات عند تحميل الصفحة
            loadActivityIncomeData();
            loadActivities();
            
            // Handle about system button
            $('#systemTitle').on('click', function() {
                var aboutSystemModal = new bootstrap.Modal(document.getElementById('aboutSystemModal'));
                aboutSystemModal.show();
            });
        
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
            
            // إضافة ودمج ملف مخططات مداخيل الأنشطة
            $.getScript('activity_income_charts.js', function() {
                console.log('تم تحميل ملف مخططات مداخيل الأنشطة بنجاح');
                // تهيئة المخططات إذا كانت مكتبة Chart.js متوفرة
                if (typeof Chart !== 'undefined') {
                    initializeActivityIncomeCharts();
                } else {
                    // إضافة مكتبة Chart.js إذا لم تكن موجودة
                    const chartScript = document.createElement('script');
                    chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                    document.head.appendChild(chartScript);
                    
                    chartScript.onload = function() {
                        initializeActivityIncomeCharts();
                    };
                }
            });
    </script>

    <!-- نافذة إعدادات تحميل PDF المنبثقة -->
    <div class="modal fade" id="pdfExportModal" tabindex="-1" aria-labelledby="pdfExportModalLabel" aria-hidden="true" dir="rtl">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfExportModalLabel">إعدادات تحميل PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <form id="pdfExportForm" method="post" target="_blank" action="activity_income_pdf.php">
                        <div class="mb-3">
                            <label for="pdfActivity" class="form-label">اسم النشاط:</label>
                            <select class="form-select" id="pdfActivity" name="activityId">
                                <option value="0" selected>جميع الأنشطة</option>
                                <!-- سيتم تحميل الأنشطة هنا بواسطة JavaScript -->
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 