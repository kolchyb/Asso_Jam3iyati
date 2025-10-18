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

/**
 * Function to get all activity expenses
 * 
 * @return array Array of activity expenses
 */
function getAllActivityExpenses() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // Query to get activity expenses
        $sql = "SELECT 
                    ae.id,
                    a.id AS activity_id,
                    a.name AS activity_name,
                    ae.expense_type,
                    ae.quantity,
                    ae.unit_price,
                    (ae.quantity * ae.unit_price) AS total_price,
                    ep.period_display AS election_period,
                    ae.created_at
                FROM activity_expenses ae
                JOIN activities a ON ae.activity_id = a.id
                JOIN election_periods ep ON a.election_period_id = ep.id
                WHERE a.association_id = :association_id
                ORDER BY ae.created_at DESC";
        
        // Execute query
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Log error
        error_log('Error fetching activity expenses: ' . $e->getMessage());
        return [];
    }
}

/**
 * Function to get total activity expenses
 * 
 * @return float Total amount of activity expenses
 */
function getTotalActivityExpenses() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // Query to get sum of activity expenses
        $sql = "SELECT 
                    SUM(ae.quantity * ae.unit_price) AS total
                FROM activity_expenses ae
                JOIN activities a ON ae.activity_id = a.id
                WHERE a.association_id = :association_id";
        
        // Execute query
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?: 0;
    } catch (PDOException $e) {
        // Log error
        error_log('Error calculating total activity expenses: ' . $e->getMessage());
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
    <title>مصاريف الأنشطة - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <!-- إضافة رابط لـ SweetAlert2 CSS (اختياري، قد يتداخل مع Bootstrap) -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css"> -->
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
        
        .expenses-box {
            background-color: #dc3545;
        }
        
        /* إضافة تنسيقات مخصصة لـ SweetAlert2 إن لزم الأمر */
        .swal-custom-popup {
            font-family: 'Cairo', sans-serif;
        }
        .swal-backdrop {
             background-color: rgba(0,0,0,0.6);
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
                                <a class="dropdown-item active" href="activities_expenses.php">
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
                <h2>مصاريف الأنشطة</h2>
                <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                        <i class="fas fa-plus me-1"></i> إضافة مصروف نشاط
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
                    <div class="summary-box expenses-box">
                        <div class="icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3>مجموع مصاريف الأنشطة</h3>
                        <div class="amount" id="totalExpenses"><?php echo number_format(getTotalActivityExpenses(), 2); ?> درهم</div>
                    </div>
                </div>
            </div>
            
            <!-- Activity Expenses Table -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-money-bill-wave me-2"></i>
                    قائمة مصاريف الأنشطة
                </div>
                <div class="card-body">
                    <!-- حاوية لعرض التنبيهات (سيتم إزالتها) -->
                    <!-- <div id="alertContainer"></div> -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="activityExpensesTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم النشاط</th>
                                    <th>اسم النشاط</th>
                                    <th>نوع المصروف</th>
                                    <th>العدد</th>
                                    <th>ثمن الوحدة</th>
                                    <th>الثمن الإجمالي</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $expenses = getAllActivityExpenses();
                                foreach ($expenses as $expense) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($expense['activity_id']) . "</td>";
                                    echo "<td>" . htmlspecialchars($expense['activity_name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($expense['expense_type']) . "</td>";
                                    echo "<td>" . htmlspecialchars($expense['quantity']) . "</td>";
                                    echo "<td>" . number_format($expense['unit_price'], 2) . " درهم</td>";
                                    echo "<td>" . number_format($expense['total_price'], 2) . " درهم</td>";
                                    echo "<td>" . htmlspecialchars($expense['election_period']) . "</td>";
                                    echo "<td class='text-center'>";
                                    echo "<div class='table-actions'>";
                                    echo "<button class='btn btn-sm btn-info view-btn' data-bs-toggle='modal' data-bs-target='#viewExpenseModal'";
                                    echo " data-id='" . $expense['id'] . "'>";
                                    echo "<i class='fas fa-eye'></i>";
                                    echo "</button>";
                                    echo "<button class='btn btn-sm btn-warning edit-btn' data-bs-toggle='modal' data-bs-target='#editExpenseModal'";
                                    echo " data-id='" . $expense['id'] . "'>";
                                    echo "<i class='fas fa-edit'></i>";
                                    echo "</button>";
                                    echo "<button class='btn btn-sm btn-danger delete-btn'";
                                    echo " data-id='" . $expense['id'] . "'>";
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
            
            <!-- إحصائيات مصاريف الأنشطة -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center" id="expensesStatisticsHeader">
                    <div>
                        <i class="fas fa-chart-pie me-2"></i>
                        إحصائيات مصاريف الأنشطة
                    </div>
                    <button type="button" class="btn btn-sm btn-link" id="toggleExpensesCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="expensesStatisticsBody">
                    <div class="row">
                        <!-- مخطط نسبة المصاريف حسب الأنواع -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-info text-white">
                                    نسبة المصاريف حسب الأنواع
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="expensesByTypeChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط المصاريف حسب الأنشطة -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-success text-white">
                                    مبلغ المصاريف حسب الأنشطة
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="expensesByActivityChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط نسبة مصاريف كل نشاط من إجمالي المصاريف -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-primary text-white">
                                    نسبة كل نشاط من إجمالي المصاريف
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="activitiesPercentageChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    

    <!-- Add Activity Expense Modal -->
    <div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addExpenseModalLabel">إضافة مصروف نشاط جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addExpenseForm">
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
                                <label for="expense_type" class="form-label">نوع المصروف</label>
                                <select class="form-select" id="expense_type" name="expense_type" required>
                                    <option value="">اختر نوع المصروف</option>
                                    <option value="مواد غذائية">مواد غذائية</option>
                                    <option value="معدات">معدات</option>
                                    <option value="نقل">نقل</option>
                                    <option value="مطبوعات">مطبوعات</option>
                                    <option value="هدايا">هدايا</option>
                                    <option value="إيجار قاعة">إيجار قاعة</option>
                                    <option value="أجهزة صوتية">أجهزة صوتية</option>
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
                            <div class="col-md-6">
                                <label for="quantity" class="form-label">العدد</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="unit_price" class="form-label">ثمن الوحدة (درهم)</label>
                                <input type="number" class="form-control" id="unit_price" name="unit_price" min="0" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3" id="total_price_display">
                                    <label class="form-label">الثمن الإجمالي</label>
                                    <div class="form-control bg-light" id="calculated_total_price">0.00 درهم</div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveExpense">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Activity Expense Modal -->
    <div class="modal fade" id="viewExpenseModal" tabindex="-1" aria-labelledby="viewExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewExpenseModalLabel">تفاصيل مصروف النشاط</h5>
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
                            <strong>نوع المصروف:</strong>
                            <p id="viewExpenseType"></p>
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

    <!-- Edit Activity Expense Modal -->
    <div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editExpenseModalLabel">تعديل مصروف النشاط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editExpenseForm">
                        <input type="hidden" id="edit_expense_id" name="expense_id">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="edit_activity_id" class="form-label">النشاط</label>
                                <select class="form-select" id="edit_activity_id" name="activity_id" required>
                                    <option value="">اختر النشاط</option>
                                    <?php
                                        foreach ($activities as $activity) {
                                            echo "<option value='" . $activity['id'] . "'>" . $activity['name'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_expense_type" class="form-label">نوع المصروف</label>
                                <select class="form-select" id="edit_expense_type" name="expense_type" required>
                                    <option value="">اختر نوع المصروف</option>
                                    <option value="مواد غذائية">مواد غذائية</option>
                                    <option value="معدات">معدات</option>
                                    <option value="نقل">نقل</option>
                                    <option value="مطبوعات">مطبوعات</option>
                                    <option value="هدايا">هدايا</option>
                                    <option value="إيجار قاعة">إيجار قاعة</option>
                                    <option value="أجهزة صوتية">أجهزة صوتية</option>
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
                    <button type="button" class="btn btn-primary" id="updateExpense">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteExpenseModal" tabindex="-1" aria-labelledby="deleteExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteExpenseModalLabel">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    هل أنت متأكد من رغبتك في حذف هذا المصروف؟
                    <input type="hidden" id="delete_expense_id">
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

    <!-- نافذة إعدادات تحميل PDF المنبثقة -->
    <div class="modal fade" id="pdfExportModal" tabindex="-1" aria-labelledby="pdfExportModalLabel" aria-hidden="true" dir="rtl">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfExportModalLabel">إعدادات تحميل PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <form id="pdfExportForm" method="post" target="_blank" action="activity_expenses_pdf.php">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- إضافة مكتبة SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="activity_expenses_charts.js"></script>
    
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

            // تهيئة جدول مصاريف الأنشطة
            let expensesTable = $('#activityExpensesTable').DataTable({
                "language": {
                    "lengthMenu": "عرض _MENU_ سجلات في الصفحة",
                    "zeroRecords": "لم يتم العثور على سجلات",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ سجل",
                    "infoEmpty": "عرض 0 إلى 0 من 0 سجل",
                    "infoFiltered": "(تمت التصفية من _MAX_ سجل)",
                    "search": "بحث:",
                    "paginate": {
                        "first": "الأول",
                        "last": "الأخير",
                        "next": "التالي",
                        "previous": "السابق"
                    },
                    "loadingRecords": "جارٍ التحميل...",
                    "processing": "جارٍ المعالجة...",
                    "emptyTable": "لا توجد بيانات متاحة في الجدول"
                },
                "order": [[0, "desc"]],
                "columnDefs": [
                    { "orderable": false, "targets": 7 }
                ]
            });
            
            // تعديل إعدادات SweetAlert2 للإشعارات باللغة العربية
            const SwalCustom = Swal.mixin({
                customClass: {
                    popup: 'swal-custom-popup', // فئة CSS مخصصة للنافذة
                    confirmButton: 'btn btn-primary mx-2', // فئة CSS لزر التأكيد
                    cancelButton: 'btn btn-secondary mx-2' // فئة CSS لزر الإلغاء
                },
                buttonsStyling: false, // تعطيل التنسيق الافتراضي للأزرار لاستخدام فئات Bootstrap
                confirmButtonText: 'حسناً', // نص زر التأكيد
                cancelButtonText: 'إلغاء' // نص زر الإلغاء
            });

            // تحميل قائمة الأنشطة عند فتح نافذة إضافة مصروف
            $('#addExpenseModal').on('show.bs.modal', function() {
                // تهيئة النموذج
                $('#addExpenseForm')[0].reset();
                $('#calculated_total_price').text('0.00 درهم');
                
                // تحميل قائمة الأنشطة
                loadActivities('#activity_id');
                
                // تحميل قائمة الفترات الانتدابية
                loadElectionPeriods('#electionperiod');
            });
            
            // تحميل قائمة الأنشطة عند فتح نافذة تعديل مصروف
            $('#editExpenseModal').on('show.bs.modal', function() {
                // تحميل قائمة الأنشطة
                loadActivities('#edit_activity_id');
                
                // تحميل قائمة الفترات الانتدابية
                loadElectionPeriods('#editelectionperiod');
            });
            
            // حساب الثمن الإجمالي (نموذج الإضافة)
            $('#quantity, #unit_price').on('input', function() {
                calculateTotalPrice('#quantity', '#unit_price', '#calculated_total_price');
            });
            
            // حساب الثمن الإجمالي (نموذج التعديل)
            $('#edit_quantity, #edit_unit_price').on('input', function() {
                calculateTotalPrice('#edit_quantity', '#edit_unit_price', '#edit_calculated_total_price');
            });
            
            // حفظ مصروف نشاط جديد
            $('#saveExpense').on('click', function() {
                if (!validateExpenseForm('#addExpenseForm')) {
                    return;
                }
                
                // تجميع بيانات المصروف
                let formData = {
                    action: 'add',
                    activity_id: $('#activity_id').val(),
                    expense_type: $('#expense_type').val(),
                    quantity: $('#quantity').val(),
                    unit_price: $('#unit_price').val(),
                    election_period_id: $('#electionperiod').val()
                };
                
                // إرسال البيانات إلى المعالج
                saveActivityExpense(formData);
            });
            
            // عرض تفاصيل مصروف النشاط
            $(document).on('click', '.view-btn', function() {
                let expenseId = $(this).data('id');
                loadExpenseDetails(expenseId);
            });
            
            // تحميل بيانات المصروف للتعديل
            $(document).on('click', '.edit-btn', function() {
                let expenseId = $(this).data('id');
                loadExpenseForEdit(expenseId);
            });
            
            // تحديث بيانات المصروف
            $('#updateExpense').on('click', function() {
                if (!validateExpenseForm('#editExpenseForm')) {
                    return;
                }
                
                // تجميع بيانات المصروف المحدثة
                let formData = {
                    action: 'update',
                    expense_id: $('#edit_expense_id').val(),
                    activity_id: $('#edit_activity_id').val(),
                    expense_type: $('#edit_expense_type').val(),
                    quantity: $('#edit_quantity').val(),
                    unit_price: $('#edit_unit_price').val(),
                    election_period_id: $('#editelectionperiod').val()
                };
                
                // إرسال البيانات المحدثة إلى المعالج
                updateActivityExpense(formData);
            });
            
            // حذف مصروف النشاط
            $(document).on('click', '.delete-btn', function() {
                let expenseId = $(this).data('id');
                confirmDeleteExpense(expenseId);
            });
            
            // تحميل بيانات مصاريف الأنشطة عند تحميل الصفحة
            loadActivityExpenses();
            
            // ===== الدوال الداعمة =====
            
            /**
             * دالة تحميل قائمة الأنشطة
             * 
             * @param {string} selectElement عنصر الاختيار
             */
            function loadActivities(selectElement) {
                $.ajax({
                    url: 'activity_expenses_handler.php',
                    type: 'POST',
                    data: { action: 'getActivities' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            let activities = response.data;
                            $(selectElement).empty();
                            $(selectElement).append('<option value="">اختر النشاط</option>');
                            
                            activities.forEach(function(activity) {
                                // تعديل ليعرض اسم النشاط فقط
                                $(selectElement).append(`<option value="${activity.id}">${activity.name}</option>`);
                            });
                        } else {
                            // استخدام SweetAlert2 لعرض الخطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'حدث خطأ أثناء تحميل قائمة الأنشطة'
                            });
                        }
                    },
                    error: function() {
                        // استخدام SweetAlert2 لعرض الخطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            }

            /**
             * دالة تحميل قائمة الفترات الانتدابية
             * 
             * @param {string} selectElement عنصر الاختيار
             */
            function loadElectionPeriods(selectElement) {
                $.ajax({
                    url: 'activity_expenses_handler.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            let periods = response.data;
                            $(selectElement).empty();
                            $(selectElement).append('<option value="">اختر الفترة الانتدابية</option>');
                            
                            periods.forEach(function(period) {
                                $(selectElement).append(`<option value="${period.id}">${period.period_display}</option>`);
                            });
                        } else {
                            // استخدام SweetAlert2 لعرض الخطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'حدث خطأ أثناء تحميل قائمة الفترات الانتدابية'
                            });
                        }
                    },
                    error: function() {
                        // استخدام SweetAlert2 لعرض الخطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            }
            
            /**
             * دالة تحميل قائمة مصاريف الأنشطة
             * 
             * @param {number|null} activityId معرف النشاط (اختياري)
             * @param {number|null} periodId معرف الفترة الانتدابية (اختياري)
             */
            function loadActivityExpenses(activityId = null, periodId = null) {
                $.ajax({
                    url: 'activity_expenses_handler.php',
                    type: 'POST',
                    data: {
                        action: 'load',
                        activity_id: activityId,
                        period_id: periodId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // تفريغ الجدول
                            expensesTable.clear();
                            
                            // إضافة البيانات إلى الجدول
                            response.data.forEach(function(expense) {
                                expensesTable.row.add([
                                    expense.activity_id,
                                    expense.activity_name,
                                    expense.expense_type,
                                    expense.quantity,
                                    formatCurrency(expense.unit_price),
                                    formatCurrency(expense.total_price),
                                    expense.election_period,
                                    `<div class='table-actions'>
                                        <button class='btn btn-sm btn-info view-btn' data-bs-toggle='modal' data-bs-target='#viewExpenseModal' data-id='${expense.id}'>
                                            <i class='fas fa-eye'></i>
                                        </button>
                                        <button class='btn btn-sm btn-warning edit-btn' data-bs-toggle='modal' data-bs-target='#editExpenseModal' data-id='${expense.id}'>
                                            <i class='fas fa-edit'></i>
                                        </button>
                                        <button class='btn btn-sm btn-danger delete-btn' data-id='${expense.id}'>
                                            <i class='fas fa-trash'></i>
                                        </button>
                                    </div>`
                                ]);
                            });
                            
                            // رسم الجدول
                            expensesTable.draw();
                            
                            // تحديث إجمالي المصاريف
                            $('#totalExpenses').text(formatCurrency(response.total));
                        } else {
                            // استخدام SweetAlert2 لعرض الخطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'حدث خطأ أثناء تحميل مصاريف الأنشطة'
                            });
                        }
                    },
                    error: function() {
                        // استخدام SweetAlert2 لعرض الخطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            }
            
            /**
             * دالة حفظ مصروف نشاط جديد
             * 
             * @param {object} formData بيانات المصروف
             */
            function saveActivityExpense(formData) {
                $.ajax({
                    url: 'activity_expenses_handler.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق النافذة المنبثقة
                            $('#addExpenseModal').modal('hide');
                            
                            // عرض رسالة نجاح باستخدام SweetAlert2
                            SwalCustom.fire({
                                icon: 'success',
                                title: 'تم الحفظ بنجاح',
                                text: response.message
                            });
                            
                            // إعادة تحميل البيانات
                            loadActivityExpenses();
                        } else {
                            // استخدام SweetAlert2 لعرض الخطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ في الحفظ',
                                text: response.message || 'حدث خطأ أثناء حفظ مصروف النشاط'
                            });
                        }
                    },
                    error: function() {
                        // استخدام SweetAlert2 لعرض الخطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            }
            
            /**
             * دالة تحميل تفاصيل مصروف النشاط
             * 
             * @param {number} expenseId معرف المصروف
             */
            function loadExpenseDetails(expenseId) {
                $.ajax({
                    url: 'activity_expenses_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        expense_id: expenseId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            let expense = response.data;
                            
                            // عرض تفاصيل المصروف في النافذة المنبثقة
                            $('#viewActivityId').text(expense.activity_id);
                            $('#viewActivityName').text(expense.activity_name);
                            $('#viewExpenseType').text(expense.expense_type);
                            $('#viewQuantity').text(expense.quantity);
                            $('#viewUnitPrice').text(formatCurrency(expense.unit_price));
                            $('#viewTotalPrice').text(formatCurrency(expense.total_price));
                            $('#viewElectionPeriod').text(expense.election_period);
                            $('#viewCreatedAt').text(formatDate(expense.created_at));
                        } else {
                            // استخدام SweetAlert2 لعرض الخطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'حدث خطأ أثناء تحميل تفاصيل المصروف'
                            });
                            $('#viewExpenseModal').modal('hide');
                        }
                    },
                    error: function() {
                        // استخدام SweetAlert2 لعرض الخطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                        $('#viewExpenseModal').modal('hide');
                    }
                });
            }
            
            /**
             * دالة تحميل بيانات المصروف للتعديل
             * 
             * @param {number} expenseId معرف المصروف
             */
            function loadExpenseForEdit(expenseId) {
                $.ajax({
                    url: 'activity_expenses_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        expense_id: expenseId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            let expense = response.data;
                            
                            // ملء نموذج التعديل ببيانات المصروف
                            $('#edit_expense_id').val(expense.id);
                            
                            // يجب تحميل قوائم الاختيار أولاً ثم تحديد القيم المختارة
                            loadActivities('#edit_activity_id');
                            loadElectionPeriods('#editelectionperiod');
                            
                            // استخدام setTimeout للتأكد من تحميل القوائم قبل اختيار القيم
                            setTimeout(function() {
                                $('#edit_activity_id').val(expense.activity_id);
                                $('#edit_expense_type').val(expense.expense_type);
                                $('#edit_quantity').val(expense.quantity);
                                $('#edit_unit_price').val(expense.unit_price);
                                
                                // تحديد الفترة الانتدابية
                                $('#editelectionperiod').val(expense.election_period_id);
                                
                                // تحديث المجموع
                                calculateTotalPrice('#edit_quantity', '#edit_unit_price', '#edit_calculated_total_price');
                            }, 500);
                        } else {
                            showAlert('error', response.message || 'حدث خطأ أثناء تحميل بيانات المصروف');
                            $('#editExpenseModal').modal('hide');
                        }
                    },
                    error: function() {
                        showAlert('error', 'حدث خطأ في الاتصال بالخادم');
                        $('#editExpenseModal').modal('hide');
                    }
                });
            }
            
            /**
             * دالة تحديث بيانات المصروف
             * 
             * @param {object} formData بيانات المصروف المحدثة
             */
            function updateActivityExpense(formData) {
                $.ajax({
                    url: 'activity_expenses_handler.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق النافذة المنبثقة
                            $('#editExpenseModal').modal('hide');
                            
                            // عرض رسالة نجاح باستخدام SweetAlert2
                            SwalCustom.fire({
                                icon: 'success',
                                title: 'تم التحديث بنجاح',
                                text: response.message
                            });
                            
                            // إعادة تحميل البيانات
                            loadActivityExpenses();
                        } else {
                            // استخدام SweetAlert2 لعرض الخطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ في التحديث',
                                text: response.message || 'حدث خطأ أثناء تحديث مصروف النشاط'
                            });
                        }
                    },
                    error: function() {
                        // استخدام SweetAlert2 لعرض الخطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            }
            
            /**
             * دالة تأكيد حذف مصروف النشاط
             * 
             * @param {number} expenseId معرف المصروف
             */
            function confirmDeleteExpense(expenseId) {
                // استخدام SweetAlert2 لتأكيد الحذف
                SwalCustom.fire({
                    title: 'تأكيد الحذف',
                    text: "هل أنت متأكد من رغبتك في حذف هذا المصروف؟ لا يمكن التراجع عن هذا الإجراء.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545', // لون زر الحذف
                    cancelButtonColor: '#6c757d', // لون زر الإلغاء
                    confirmButtonText: 'نعم، قم بالحذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // إذا تم التأكيد، قم بتنفيذ الحذف
                        deleteActivityExpense(expenseId);
                    }
                });
            }
            
            /**
             * دالة حذف مصروف النشاط
             * 
             * @param {number} expenseId معرف المصروف
             */
            function deleteActivityExpense(expenseId) {
                $.ajax({
                    url: 'activity_expenses_handler.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        expense_id: expenseId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // عرض رسالة نجاح باستخدام SweetAlert2
                            SwalCustom.fire({
                                icon: 'success',
                                title: 'تم الحذف بنجاح',
                                text: response.message
                            });
                            
                            // إعادة تحميل البيانات
                            loadActivityExpenses();
                        } else {
                            // استخدام SweetAlert2 لعرض الخطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ في الحذف',
                                text: response.message || 'حدث خطأ أثناء حذف مصروف النشاط'
                            });
                        }
                    },
                    error: function() {
                        // استخدام SweetAlert2 لعرض الخطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            }
            
            /**
             * دالة حساب الثمن الإجمالي
             * 
             * @param {string} quantityElement عنصر العدد
             * @param {string} unitPriceElement عنصر ثمن الوحدة
             * @param {string} totalElement عنصر الثمن الإجمالي
             */
            function calculateTotalPrice(quantityElement, unitPriceElement, totalElement) {
                let quantity = parseFloat($(quantityElement).val()) || 0;
                let unitPrice = parseFloat($(unitPriceElement).val()) || 0;
                let total = quantity * unitPrice;
                
                $(totalElement).text(formatCurrency(total));
            }
            
            /**
             * دالة التحقق من صحة نموذج المصروف
             * 
             * @param {string} formSelector محدد النموذج
             * @return {boolean} صحة النموذج
             */
            function validateExpenseForm(formSelector) {
                let isValid = true;
                let form = $(formSelector)[0];
                
                // التحقق من صحة النموذج باستخدام الواجهة البرمجية للتحقق
                if (form.checkValidity() === false) {
                    isValid = false;
                    
                    // عرض رسائل التحقق
                    $(formSelector + ' :invalid').each(function() {
                        this.reportValidity();
                        return false; // عرض أول خطأ فقط
                    });
                }
                
                return isValid;
            }
            
            /**
             * دالة تنسيق العملة
             * 
             * @param {number} amount المبلغ
             * @return {string} المبلغ المنسق
             */
            function formatCurrency(amount) {
                return parseFloat(amount).toFixed(2) + ' درهم';
            }
            
            /**
             * دالة تنسيق التاريخ
             * 
             * @param {string} dateString سلسلة التاريخ
             * @return {string} التاريخ المنسق
             */
            function formatDate(dateString) {
                let date = new Date(dateString);
                return date.toLocaleDateString('ar-MA', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
            
            /**
             * دالة عرض تنبيه
             * 
             * @param {string} type نوع التنبيه (success, error)
             * @param {string} message نص الرسالة
             */
            function showAlert(type, message) {
                // استخدام SweetAlert2 لعرض التنبيهات
                SwalCustom.fire({
                    icon: type,
                    title: type === 'success' ? 'نجاح' : 'خطأ',
                    text: message
                });
            }
            
            // تحديث المخططات البيانية بعد كل عملية
            // عند إضافة مصروف جديد
            $('#saveExpense').on('click', function() {
                setTimeout(function() {
                    if (typeof loadExpensesChartsData === 'function') {
                        loadExpensesChartsData();
                    }
                }, 1000);
            });
            
            // عند تعديل مصروف
            $('#updateExpense').on('click', function() {
                setTimeout(function() {
                    if (typeof loadExpensesChartsData === 'function') {
                        loadExpensesChartsData();
                    }
                }, 1000);
            });
            
            // عند حذف مصروف
            $(document).on('click', '.delete-btn', function() {
                setTimeout(function() {
                    if (typeof loadExpensesChartsData === 'function') {
                        loadExpensesChartsData();
                    }
                }, 1000);
            });
            
            // تصدير البيانات إلى ملف Excel عند النقر على زر تحميل Excel
            $('#exportExcel').on('click', function() {
                exportToExcel();
            });
            
            // إظهار نافذة إعدادات تحميل PDF عند النقر على زر تحميل PDF
            $('#exportPDF').on('click', function() {
                // تحميل قائمة الأنشطة
                $.ajax({
                    url: 'activity_expenses_handler.php',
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
                            
                            // تحميل قائمة الفترات الانتدابية
                            $.ajax({
                                url: 'activity_expenses_handler.php',
                                type: 'POST',
                                data: { action: 'getElectionPeriods' },
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === 'success') {
                                        // تفريغ قائمة الفترات الانتدابية
                                        $('#pdfElectionPeriod').empty();
                                        $('#pdfElectionPeriod').append('<option value="0" selected>جميع الفترات الانتدابية</option>');
                                        
                                        // إضافة الفترات الانتدابية إلى القائمة
                                        response.data.forEach(function(period) {
                                            $('#pdfElectionPeriod').append(`<option value="${period.id}">${period.period_display}</option>`);
                                        });
                                        
                                        // عرض النافذة المنبثقة
                                        $('#pdfExportModal').modal('show');
                                    } else {
                                        // عرض رسالة خطأ
                                        SwalCustom.fire({
                                            icon: 'error',
                                            title: 'خطأ',
                                            text: 'حدث خطأ أثناء تحميل الفترات الانتدابية'
                                        });
                                    }
                                },
                                error: function() {
                                    // عرض رسالة خطأ
                                    SwalCustom.fire({
                                        icon: 'error',
                                        title: 'خطأ في الاتصال',
                                        text: 'حدث خطأ في الاتصال بالخادم'
                                    });
                                }
                            });
                        } else {
                            // عرض رسالة خطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء تحميل الأنشطة'
                            });
                        }
                    },
                    error: function() {
                        // عرض رسالة خطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            });
            
            });
    </script>
</body>
</html> 