<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
require_once 'config.php';
requireLogin();
// Include database connection
require_once 'config.php';
require_once 'expense_functions.php';
require_once 'activity_expenses_functions.php'; // إضافة استدعاء ملف دوال مصاريف الأنشطة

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

// Function to get expense types for dropdown
function getExpenseTypes() {
    return [
        'مصاريف إدارية',
        'مصاريف الموظفين والمستخدمين',
        'مصاريف التشغيل والمشاريع',
        'مصاريف قانونية وضريبية',
        'مصاريف تكنولوجية',
        'مصاريف التضامن والمساعدات',
        'مصاريف التأمين',
        'مصاريف التمويل',
        'مصاريف الشراكة والتعاون',
        'مصاريف ثقافية ودينية',
        'مصاريف لوجستكية',
        'مصاريف الاتصال والتسويق',
        'مصاريف غير متوقعة',
        'مصاريف الأنشطة',
        'مصاريف تجهيزات',
        'مصاريف أخرى'
    ];
}

// Handle AJAX request to load election periods
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getElectionPeriods') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getElectionPeriods()]);
    exit();
}

// Handle AJAX request to get expense types
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getExpenseTypes') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getExpenseTypes()]);
    exit();
}

// Get the total expenses for display
$totalExpensesResult = getTotalExpenses();
$totalExpenses = $totalExpensesResult['status'] === 'success' ? $totalExpensesResult['total'] : 0;

// Format the total for display
$formattedTotal = number_format($totalExpenses, 2, '.', ',');

// Get totals by account type
$bankAccountResult = getTotalExpensesByAccount('الحساب البنكي');
$cashAccountResult = getTotalExpensesByAccount('صندوق الجمعية');

$bankTotal = $bankAccountResult['status'] === 'success' ? 
    number_format($bankAccountResult['total'], 2, '.', ',') : '0.00';
$cashTotal = $cashAccountResult['status'] === 'success' ? 
    number_format($cashAccountResult['total'], 2, '.', ',') : '0.00';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المصاريف - نظام إدارة جمعيتي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .negative-amount {
            color: #dc3545;
            font-weight: 600;
        }
        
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
        
        /* Total expenses box styles */
        .total-expense-box {
            background-color: #dc3545;
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .total-expense-box h3 {
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .total-expense-box .amount {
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
                        <a class="nav-link dropdown-toggle active" hr <i class="fas fa-handshake"></i>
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
                <h2>المصاريف</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-danger me-2" id="exportPdf">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                        <i class="fas fa-plus me-1"></i> إضافة مصروف جديد
                    </button>
                </div>
            </div>
            
            <!-- Total Expenses Boxes -->
            <div class="row">
                <div class="col-md-6">
            <div class="total-expense-box">
                        <h3><i class="fas fa-chart-pie me-2"></i>مجموع المصاريف</h3>
                        <div class="amount" data-total="all"><?php echo $formattedTotal; ?> درهم <i class="fas fa-money-bill-wave ms-2"></i></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="total-expense-box" style="background-color: #17a2b8;">
                        <h3><i class="fas fa-university me-2"></i>الحساب البنكي</h3>
                        <div class="amount" data-total="bank"><?php echo $bankTotal; ?> درهم <i class="fas fa-credit-card ms-2"></i></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="total-expense-box" style="background-color: #6f42c1;">
                        <h3><i class="fas fa-cash-register me-2"></i>صندوق الجمعية</h3>
                        <div class="amount" data-total="cash"><?php echo $cashTotal; ?> درهم <i class="fas fa-coins ms-2"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" id="expensesTableHeader" style="cursor: pointer;">
                    <div>
                        <i class="fas fa-money-bill-wave me-2"></i>
                        قائمة المصاريف
                    </div>
                    <button class="btn btn-sm btn-light" id="toggleExpensesTable">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="expensesTableBody">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="expensesTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم المصروف</th>
                                    <th>بيان العملية</th>
                                    <th>رقم الفاتورة</th>
                                    <th>المبلغ بالدرهم</th>
                                    <th>التاريخ</th>
                                    <th>الحساب</th>
                                    <th>نوع المصاريف</th>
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
            
            <!-- قسم الإحصائيات والمخططات البيانية للمصاريف -->
            <div class="card mt-4 mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" id="expensesStatisticsHeader" style="cursor: pointer;">
                    <div>
                        <i class="fas fa-chart-pie me-2"></i>
                        إحصائيات ومخططات المصاريف
                    </div>
                    <button class="btn btn-sm btn-light" id="toggleExpenseCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="expensesStatisticsBody">
                    <div class="row">
                        <!-- مخطط دائري يعرض نسبة كل نوع من المصروفات من إجمالي المصاريف -->
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                    <canvas id="expensesByTypeChart"></canvas>
                                </div>
                                <div class="card-footer text-center">
                                    <h6 class="text-muted fw-bold">نسبة المصاريف حسب الأنواع</h6>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط خطي يعرض مبلغ المصاريف حسب أشهر -->
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                    <canvas id="expensesByMonthChart"></canvas>
                                </div>
                                <div class="card-footer text-center">
                                    <small class="text-muted fw-bold">مبلغ المصاريف حسب الأشهر</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط أعمدة يعرض قيمة مبلغ المصاريف حسب نوع الحساب -->
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                    <canvas id="expensesByAccountChart"></canvas>
                                </div>
                                <div class="card-footer text-center">
                                    <small class="text-muted fw-bold">مبلغ المصاريف حسب نوع الحساب</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Expense Modal -->
    <div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addExpenseModalLabel">إضافة مصروف جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addExpenseForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="description" class="form-label">بيان العملية</label>
                                <input type="text" class="form-control" id="description" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="invoiceNumber" class="form-label">رقم الفاتورة</label>
                                <input type="text" class="form-control" id="invoiceNumber" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="account" class="form-label">الحساب</label>
                                <select class="form-select" id="account" required>
                                    <option value="" selected disabled>اختر الحساب</option>
                                    <option value="الحساب البنكي">الحساب البنكي</option>
                                    <option value="صندوق الجمعية">صندوق الجمعية</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="expenseType" class="form-label">نوع المصاريف</label>
                                <select class="form-select" id="expenseType" required>
                                    <option value="" selected disabled>اختر نوع المصاريف</option>
                                    <option value="مصاريف إدارية">مصاريف إدارية</option>
                                    <option value="مصاريف الموظفين والمستخدمين">مصاريف الموظفين والمستخدمين</option>
                                    <option value="مصاريف التشغيل والمشاريع">مصاريف التشغيل والمشاريع</option>
                                    <option value="مصاريف قانونية وضريبية">مصاريف قانونية وضريبية</option>
                                    <option value="مصاريف تكنولوجية">مصاريف تكنولوجية</option>
                                    <option value="مصاريف التضامن والمساعدات">مصاريف التضامن والمساعدات</option>
                                    <option value="مصاريف التأمين">مصاريف التأمين</option>
                                    <option value="مصاريف التمويل">مصاريف التمويل</option>
                                    <option value="مصاريف الشراكة والتعاون">مصاريف الشراكة والتعاون</option>
                                    <option value="مصاريف ثقافية ودينية">مصاريف ثقافية ودينية</option>
                                    <option value="مصاريف لوجستكية">مصاريف لوجستكية</option>
                                    <option value="مصاريف الاتصال والتسويق">مصاريف الاتصال والتسويق</option>
                                    <option value="مصاريف غير متوقعة">مصاريف غير متوقعة</option>
                                    <option value="مصاريف الأنشطة">مصاريف الأنشطة</option>
                                    <option value="مصاريف تجهيزات">مصاريف تجهيزات</option>
                                    <option value="مصاريف أخرى">مصاريف أخرى</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">المبلغ بالدرهم</label>
                                <input type="number" class="form-control" id="amount" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">التاريخ</label>
                                <input type="date" class="form-control" id="date" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="electionPeriod" class="form-label">الفترة الانتدابية</label>
                            <select class="form-select" id="electionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveNewExpense">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Expense Modal -->
    <div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editExpenseModalLabel">تعديل المصروف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editExpenseForm">
                        <input type="hidden" id="editExpenseId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editDescription" class="form-label">بيان العملية</label>
                                <input type="text" class="form-control" id="editDescription" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editInvoiceNumber" class="form-label">رقم الفاتورة</label>
                                <input type="text" class="form-control" id="editInvoiceNumber" required>
                            </div>
                        </div>
                       
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editAccount" class="form-label">الحساب</label>
                                <select class="form-select" id="editAccount" required>
                                    <option value="" selected disabled>اختر الحساب</option>
                                    <option value="الحساب البنكي">الحساب البنكي</option>
                                    <option value="صندوق الجمعية">صندوق الجمعية</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editExpenseType" class="form-label">نوع المصاريف</label>
                                <select class="form-select" id="editExpenseType" required>
                                    <option value="" selected disabled>اختر نوع المصاريف</option>
                                    <option value="مصاريف إدارية">مصاريف إدارية</option>
                                    <option value="مصاريف الموظفين والمستخدمين">مصاريف الموظفين والمستخدمين</option>
                                    <option value="مصاريف التشغيل والمشاريع">مصاريف التشغيل والمشاريع</option>
                                    <option value="مصاريف قانونية وضريبية">مصاريف قانونية وضريبية</option>
                                    <option value="مصاريف تكنولوجية">مصاريف تكنولوجية</option>
                                    <option value="مصاريف التضامن والمساعدات">مصاريف التضامن والمساعدات</option>
                                    <option value="مصاريف التأمين">مصاريف التأمين</option>
                                    <option value="مصاريف التمويل">مصاريف التمويل</option>
                                    <option value="مصاريف الشراكة والتعاون">مصاريف الشراكة والتعاون</option>
                                    <option value="مصاريف ثقافية ودينية">مصاريف ثقافية ودينية</option>
                                    <option value="مصاريف لوجستكية">مصاريف لوجستكية</option>
                                    <option value="مصاريف الاتصال والتسويق">مصاريف الاتصال والتسويق</option>
                                    <option value="مصاريف غير متوقعة">مصاريف غير متوقعة</option>
                                    <option value="مصاريف الأنشطة">مصاريف الأنشطة</option>
                                    <option value="مصاريف تجهيزات">مصاريف تجهيزات</option>
                                    <option value="مصاريف أخرى">مصاريف أخرى</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editAmount" class="form-label">المبلغ بالدرهم</label>
                                <input type="number" class="form-control" id="editAmount" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDate" class="form-label">التاريخ</label>
                                <input type="date" class="form-control" id="editDate" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editElectionPeriod" class="form-label">الفترة الانتدابية</label>
                            <select class="form-select" id="editElectionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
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

    <!-- View Expense Modal -->
    <div class="modal fade" id="viewExpenseModal" tabindex="-1" aria-labelledby="viewExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewExpenseModalLabel">تفاصيل المصروف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>بيان العملية:</strong>
                            <p id="viewDescription"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>رقم الفاتورة:</strong>
                            <p id="viewInvoiceNumber"></p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>الحساب:</strong>
                            <p id="viewAccount"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>نوع المصاريف:</strong>
                            <p id="viewExpenseType"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>المبلغ بالدرهم:</strong>
                            <p id="viewAmount"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>التاريخ:</strong>
                            <p id="viewDate"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>الفترة الانتدابية:</strong>
                        <p id="viewElectionPeriod"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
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

    <!-- Include Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    
    <script>
             // حل مشكلة تحرك الصفحة عند فتح المودال
             $(document).ready(function() {
            // معالجة مشكلة تحرك الصفحة عند فتح المودال
            const scrollBarWidth = window.innerWidth - document.documentElement.clientWidth;
            
            $('.modal').on('show.bs.modal', function () {
                // حفظ وضع التمرير الحالي
                const scrollY = window.scrollY;
                
                // إضافة تباعد يساوي عرض شريط التمرير للحفاظ على ثبات المحتوى
                document.body.style.paddingRight = scrollBarWidth + 'px';
                
                // تثبيت الصفحة في مكانها
                document.body.style.position = 'fixed';
                document.body.style.top = `-${scrollY}px`;
                document.body.style.width = '100%';
            });
            
            $('.modal').on('hidden.bs.modal', function () {
                // استعادة وضع التمرير الأصلي
                const scrollY = parseInt(document.body.style.top || '0') * -1;
                
                // إعادة الصفحة إلى وضعها الطبيعي
                document.body.style.position = '';
                document.body.style.top = '';
                document.body.style.paddingRight = '';
                document.body.style.width = '';
                
                // التمرير إلى الموضع السابق
                window.scrollTo(0, scrollY);
            });
        });
        $(document).ready(function() {
            // متغير لتخزين مجموع مصاريف الأنشطة
            let totalActivityExpenses = <?php echo getTotalActivityExpenses(); ?>;
            
            // دالة لإعادة تعيين نموذج إضافة مصروف جديد
            function resetAddExpenseForm() {
                // إعادة تعيين النموذج
                $('#addExpenseForm')[0].reset();
                // إعادة تعيين حقل المبلغ ليكون قابل للتعديل
                $('#amount').prop('readonly', false);
            }
            
            // دالة لإعادة تعيين نموذج تعديل المصروف
            function resetEditExpenseForm() {
                // إعادة تعيين النموذج
                $('#editExpenseForm')[0].reset();
                // إعادة تعيين حقل المبلغ ليكون قابل للتعديل
                $('#editAmount').prop('readonly', false);
            }
            
            // تنفيذ إعادة تعيين النماذج عند إغلاق النوافذ
            $('#addExpenseModal').on('hidden.bs.modal', function() {
                resetAddExpenseForm();
            });
            
            $('#editExpenseModal').on('hidden.bs.modal', function() {
                resetEditExpenseForm();
            });
            
            // تنفيذ إعادة تعيين النماذج عند الضغط على زر الإلغاء
            $('.btn-secondary').on('click', function() {
                resetAddExpenseForm();
                resetEditExpenseForm();
            });
            
            // Handle expenseType change in add modal
            $('#expenseType').on('change', function() {
                let selectedType = $(this).val();
                let amountField = $('#amount');
                
                if (selectedType === 'مصاريف الأنشطة') {
                    // إظهار مجموع مصاريف الأنشطة وجعل الحقل للقراءة فقط
                    amountField.val(totalActivityExpenses);
                    amountField.prop('readonly', true);
                } else {
                    // إزالة القيمة وجعل الحقل قابل للتعديل
                    amountField.val('');
                    amountField.prop('readonly', false);
                }
            });
            
            // Handle expenseType change in edit modal
            $('#editExpenseType').on('change', function() {
                let selectedType = $(this).val();
                let amountField = $('#editAmount');
                
                if (selectedType === 'مصاريف الأنشطة') {
                    // إظهار مجموع مصاريف الأنشطة وجعل الحقل للقراءة فقط
                    amountField.val(totalActivityExpenses);
                    amountField.prop('readonly', true);
                } else {
                    // إزالة القيمة وجعل الحقل قابل للتعديل
                    amountField.val('');
                    amountField.prop('readonly', false);
                }
            });
            
            // Initialize DataTable with search
            var expensesTable = $('#expensesTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
                    "emptyTable": "لا توجد بيانات متاحة في الجدول",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ مصاريف",
                    "infoEmpty": "عرض 0 إلى 0 من 0 مصاريف",
                    "infoFiltered": "(تمت تصفيته من _MAX_ مصاريف إجمالية)",
                    "lengthMenu": "عرض _MENU_ مصاريف",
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
                "columnDefs": [
                    {
                        "targets": 0,
                        "render": function (data, type, row, meta) {
                            return meta.row + 1;
                        }
                    }
                ]
            });

            // Load election periods
            loadElectionPeriods();

            // Load expenses
            loadExpenses();

            // Function to load election periods
            function loadElectionPeriods() {
                $.ajax({
                    url: 'expenses.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // Clear existing options except the first one
                            $('#electionPeriod option:not(:first)').remove();
                            $('#editElectionPeriod option:not(:first)').remove();
                            $('#pdfElectionPeriod option:not(:first)').remove();
                            
                            // Add new options to all dropdowns
                            response.data.forEach(function(period) {
                                const option = `<option value="${period.id}">${period.period_display}</option>`;
                                $('#electionPeriod').append(option);
                                $('#editElectionPeriod').append(option);
                                $('#pdfElectionPeriod').append(option);
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading election periods:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'خطأ في تحميل الفترات الانتدابية'
                        });
                    }
                });
            }
            
            // تحميل أنواع المصاريف في نافذة تصدير PDF
            function loadExpenseTypesForPdf() {
                $.ajax({
                    url: 'expenses.php',
                    type: 'POST',
                    data: { action: 'getExpenseTypes' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // Clear existing options except the first one
                            $('#pdfExpenseType option:not(:first)').remove();
                            
                            // Add new options
                            response.data.forEach(function(type) {
                                const option = `<option value="${type}">${type}</option>`;
                                $('#pdfExpenseType').append(option);
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading expense types:', error);
                    }
                });
            }
            
            // إعداد نافذة تصدير PDF عند التحميل
            $(document).ready(function() {
                // تحميل أنواع المصاريف
                loadExpenseTypesForPdf();
                
                // تعيين التاريخ الحالي كقيمة افتراضية لحقول التاريخ
                const today = new Date().toISOString().split('T')[0];
                $('#pdfStartDate').val(today);
                $('#pdfEndDate').val(today);
                
                // تعيين حدث النقر على زر تحميل PDF
                $('#exportPdf').on('click', function() {
                    $('#pdfExportModal').modal('show');
                });
                
                // تعيين حدث النقر على زر إنشاء PDF
                $('#generatePdf').on('click', function() {
                    // التحقق من صحة النموذج
                    if ($('#pdfExportForm')[0].checkValidity()) {
                        $('#pdfExportForm').submit();
                        $('#pdfExportModal').modal('hide');
                    } else {
                        // تنفيذ التحقق من صحة النموذج إذا لم يكن صالحًا
                        $('#pdfExportForm')[0].reportValidity();
                    }
                });
            });

            // Function to load expenses
            function loadExpenses() {
                $.ajax({
                    url: 'expense_handler.php',
                    type: 'POST',
                    data: { action: 'load' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Clear the table
                            expensesTable.clear();
                            
                            // Add rows to the table
                            if (response.data && response.data.length > 0) {
                                response.data.forEach(function(expense, index) {
                                    // Format the amount with commas
                                    const formattedAmount = parseFloat(expense.amount).toLocaleString('ar-MA', { 
                                        minimumFractionDigits: 2, 
                                        maximumFractionDigits: 2 
                                    });
                                    
                                    expensesTable.row.add([
                                        expense.id,
                                        expense.description,
                                        expense.invoice_number,
                                        `<span class="negative-amount">-${formattedAmount} درهم</span>`,
                                        expense.date,
                                        expense.account,
                                        expense.expense_type,
                                        expense.period_display,
                                        `<div class="table-actions">
                                            <button class="btn btn-sm btn-info view-btn" data-id="${expense.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                            <button class="btn btn-sm btn-warning edit-btn" data-id="${expense.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="${expense.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                        </div>`
                                    ]);
                                });
                                
                                // Draw the table
                                expensesTable.draw();
                                
                                // حساب وتحديث إجمالي المصاريف من الجدول
                                calculateTotalFromTable();
                            } else {
                                // تصفير إجمالي المصاريف إذا لم يكن هناك بيانات
                                $('.total-expense-box .amount').text('0.00 درهم');
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'خطأ في تحميل المصاريف'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading expenses:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'خطأ في تحميل المصاريف'
                        });
                    }
                });
            }

            // حساب إجمالي المصاريف من الجدول مباشرة
            function calculateTotalFromTable() {
                let total = 0;
                let bankTotal = 0;
                let cashTotal = 0;
                
                // حساب المجموع الكلي والمجاميع حسب نوع الحساب
                expensesTable.rows().every(function() {
                    let data = this.data();
                    let amount = data[3]; // عمود المبلغ بالدرهم
                    let account = data[5]; // عمود الحساب
                    
                    // تنظيف قيمة المبلغ وتحويلها إلى رقم
                    let numericText = amount;
                    if (typeof amount === 'string') {
                        numericText = amount.replace(/[^\d,\.]/g, '').trim();
                    }
                    
                    // نحدد نوع التنسيق (هل الفاصلة العشرية هي . أم ,)
                    let lastChar = numericText.charAt(numericText.length - 3);
                    let decimalSeparator = '.';
                    let thousandSeparator = ',';
                    
                    if (lastChar === ',') {
                        // إذا كان التنسيق هو #.###,## (النمط الأوروبي)
                        decimalSeparator = ',';
                        thousandSeparator = '.';
                    }
                    
                    // نزيل فواصل الآلاف
                    let cleanValue = numericText.replace(new RegExp('\\' + thousandSeparator, 'g'), '');
                    
                    // نحول الفاصلة العشرية إلى نقطة إذا كانت فاصلة
                    if (decimalSeparator !== '.') {
                        cleanValue = cleanValue.replace(new RegExp('\\' + decimalSeparator, 'g'), '.');
                    }
                    
                    // نضيف القيمة إلى المجموع المناسب
                    const numValue = parseFloat(cleanValue) || 0;
                    total += numValue;
                    
                    // إضافة المبلغ إلى الحساب المناسب
                    if (account === 'الحساب البنكي') {
                        bankTotal += numValue;
                    } else if (account === 'صندوق الجمعية') {
                        cashTotal += numValue;
                    }
                });
                
                // تنسيق المجاميع وعرضها - نستخدم تنسيق الأرقام العربية مع فاصلتين عشريتين
                const formattedTotal = total.toLocaleString('ar-MA', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                
                const formattedBankTotal = bankTotal.toLocaleString('ar-MA', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                
                const formattedCashTotal = cashTotal.toLocaleString('ar-MA', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                
                // تحديث مجاميع المصاريف في الواجهة
                $('[data-total="all"]').text(formattedTotal + ' درهم');
                $('[data-total="bank"]').text(formattedBankTotal + ' درهم');
                $('[data-total="cash"]').text(formattedCashTotal + ' درهم');
            }

            // Function to update total expenses - REPLACED by calculateTotalFromTable
            // This function is kept for reference in case server-side calculation is needed
            function updateTotalExpenses() {
                $.ajax({
                    url: 'expense_handler.php',
                    type: 'POST',
                    data: { action: 'getTotalExpenses' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const total = parseFloat(response.total || 0);
                            const formattedTotal = total.toLocaleString('ar-MA', { 
                                minimumFractionDigits: 2, 
                                maximumFractionDigits: 2 
                            });
                            $('.total-expense-box .amount').text(formattedTotal + ' درهم');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating total expenses:', error);
                    }
                });
            }

            // Handle adding a new expense
            $('#saveNewExpense').click(function() {
                // Validate form
                if (!$('#addExpenseForm')[0].checkValidity()) {
                    $('#addExpenseForm')[0].reportValidity();
                    return;
                }
                
                // Get form values
                const data = {
                    action: 'save',
                    description: $('#description').val(),
                    invoice_number: $('#invoiceNumber').val(),
                    amount: $('#amount').val(),
                    date: $('#date').val(),
                    account: $('#account').val(),
                    expense_type: $('#expenseType').val(),
                    period_display: $('#electionPeriod').val()
                };
                
                // Send AJAX request
                $.ajax({
                    url: 'expense_handler.php',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Hide modal
                            $('#addExpenseModal').modal('hide');
                            
                            // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'تمت الإضافة',
                                text: response.message || 'تم إضافة المصروف بنجاح'
                            });

                            // Reload expenses
                            loadExpenses();
                            
                            // تحديث المخططات البيانية
                            loadChartsData();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'خطأ أثناء إضافة المصروف'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error adding expense:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'خطأ أثناء إضافة المصروف'
                        });
                    }
                });
            });

            // Handle view button clicks
            $(document).on('click', '.view-btn', function() {
                const expenseId = $(this).data('id');
                
                // Send AJAX request to get expense details
                $.ajax({
                    url: 'expense_handler.php',
                    type: 'POST',
                    data: { action: 'get', expenseId: expenseId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const expense = response.data;
                
                // Populate the view modal
                            $('#viewDescription').text(expense.description);
                            $('#viewInvoiceNumber').text(expense.invoice_number);
                            const formattedViewAmount = parseFloat(expense.amount).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            $('#viewAmount').html(`<span class="negative-amount">-${formattedViewAmount} درهم</span>`);
                            $('#viewDate').text(expense.date);
                            $('#viewAccount').text(expense.account);
                            $('#viewExpenseType').text(expense.expense_type);
                            $('#viewElectionPeriod').text(expense.period_display);
                            
                            // Show the modal
                            $('#viewExpenseModal').modal('show');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'خطأ في استرجاع بيانات المصروف'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error getting expense details:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'خطأ في استرجاع بيانات المصروف'
                        });
                    }
                });
            });

            // Handle edit button clicks
            $(document).on('click', '.edit-btn', function() {
                const expenseId = $(this).data('id');
                
                // Send AJAX request to get expense details
                $.ajax({
                    url: 'expense_handler.php',
                    type: 'POST',
                    data: { action: 'get', expenseId: expenseId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const expense = response.data;
                
                // Populate the edit form
                            $('#editExpenseId').val(expense.id);
                            $('#editDescription').val(expense.description);
                            $('#editInvoiceNumber').val(expense.invoice_number);
                            $('#editAmount').val(parseFloat(expense.amount));
                            $('#editDate').val(expense.date);
                            $('#editAccount').val(expense.account);
                            $('#editExpenseType').val(expense.expense_type);
                            $('#editElectionPeriod').val(expense.period_display);
                            
                            // Show the modal
                            $('#editExpenseModal').modal('show');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'خطأ في استرجاع بيانات المصروف'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error getting expense details:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'خطأ في استرجاع بيانات المصروف'
                        });
                    }
                });
            });

            // Handle updating an expense
            $('#updateExpense').click(function() {
                // Validate form
                if (!$('#editExpenseForm')[0].checkValidity()) {
                    $('#editExpenseForm')[0].reportValidity();
                    return;
                }
                
                // Get form values
                const data = {
                    action: 'update',
                    expenseId: $('#editExpenseId').val(),
                    description: $('#editDescription').val(),
                    invoice_number: $('#editInvoiceNumber').val(),
                    amount: $('#editAmount').val(),
                    date: $('#editDate').val(),
                    account: $('#editAccount').val(),
                    expense_type: $('#editExpenseType').val(),
                    period_display: $('#editElectionPeriod').val()
                };
                
                // Send AJAX request
                $.ajax({
                    url: 'expense_handler.php',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: response.message || 'تم تحديث المصروف بنجاح'
                            });

                            // إعادة تعيين النموذج
                            resetEditExpenseForm();
                            
                            // Close modal
                            $('#editExpenseModal').modal('hide');
                            
                            // Reload expenses
                            loadExpenses();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'خطأ أثناء تحديث المصروف'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating expense:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'خطأ أثناء تحديث المصروف'
                        });
                    }
                });
            });

            // Handle delete button clicks
            $(document).on('click', '.delete-btn', function() {
                const expenseId = $(this).data('id');
                
                // استخدام Swal للتأكيد قبل الحذف
                Swal.fire({
                    title: 'تأكيد الحذف',
                    text: "هل أنت متأكد من رغبتك في حذف هذا المصروف؟",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، قم بالحذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // استدعاء دالة الحذف إذا تم التأكيد
                        deleteExpense(expenseId);
                    }
                });
            });

            // Function to handle the actual deletion after confirmation
            function deleteExpense(expenseId) {
                // إرسال طلب الحذف
                $.ajax({
                    url: 'expense_handler.php',
                    type: 'POST',
                    data: { action: 'delete', expenseId: expenseId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحذف',
                                text: response.message || 'تم حذف المصروف بنجاح'
                            });

                            // Reload expenses
                            loadExpenses();
                            
                            // تحديث المخططات البيانية
                            loadChartsData();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'خطأ أثناء حذف المصروف'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting expense:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'خطأ أثناء حذف المصروف'
                        });
                    }
                });
            }

            // Export to Excel
            $('#exportExcel').click(function() {
                // Create a new workbook
                const wb = XLSX.utils.book_new();
                
                // Convert table to worksheet
                const table = document.getElementById('expensesTable');
                const ws = XLSX.utils.table_to_sheet(table, {raw: true});
                
                // Add the worksheet to the workbook
                XLSX.utils.book_append_sheet(wb, ws, 'المصاريف');
                
                // Generate Excel file and trigger download
                XLSX.writeFile(wb, 'المصاريف.xlsx');
            });
        // إضافة مكتبة Chart.js
        if (typeof Chart === 'undefined') {
                const chartScript = document.createElement('script');
                chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                document.head.appendChild(chartScript);
                
                chartScript.onload = function() {
                    // تهيئة المخططات البيانية بعد تحميل مكتبة Chart.js
                    initializeCharts();
                };
            } else {
                // إذا كانت مكتبة Chart.js محملة بالفعل
                initializeCharts();
            }

            // متغيرات للمخططات البيانية
            let expensesByTypeChart;
            let expensesByMonthChart;
            let expensesByAccountChart;

            // دالة تهيئة المخططات البيانية
            function initializeCharts() {
                // تهيئة مخطط نسبة المصاريف حسب الأنواع (مخطط دائري)
                const expensesByTypeCtx = document.getElementById('expensesByTypeChart').getContext('2d');
                expensesByTypeChart = new Chart(expensesByTypeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: [],
                        datasets: [{
                            data: [],
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                                'rgba(75, 192, 192, 0.7)',
                                'rgba(153, 102, 255, 0.7)',
                                'rgba(255, 159, 64, 0.7)',
                                'rgba(201, 203, 207, 0.7)',
                                'rgba(94, 233, 133, 0.7)',
                                'rgba(242, 140, 40, 0.7)',
                                'rgba(166, 85, 215, 0.7)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)',
                                'rgba(201, 203, 207, 1)',
                                'rgba(94, 233, 133, 1)',
                                'rgba(242, 140, 40, 1)',
                                'rgba(166, 85, 215, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'right',
                                labels: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    padding: 15
                                }
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                bodyFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                                        const percentage = Math.round((value / total) * 100);
                                        return `${label}: ${value} درهم (${percentage}%)`;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'نسبة المصاريف حسب الأنواع',
                                font: {
                                    family: 'Cairo',
                                    size: 16,
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                });

                // تهيئة مخطط المصاريف حسب الأشهر (مخطط خطي)
                const expensesByMonthCtx = document.getElementById('expensesByMonthChart').getContext('2d');
                expensesByMonthChart = new Chart(expensesByMonthCtx, {
                    type: 'line',
                    data: {
                        labels: [],
                        datasets: [{
                            label: 'مبلغ المصاريف',
                            data: [],
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            borderWidth: 3,
                            tension: 0.1,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                }
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                bodyFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                callbacks: {
                                    label: function(context) {
                                        return `المبلغ: ${context.raw} درهم`;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'مبلغ المصاريف حسب الأشهر',
                                font: {
                                    family: 'Cairo',
                                    size: 16,
                                    weight: 'bold'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'المبلغ (درهم)',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'الأشهر',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    }
                                }
                            }
                        }
                    }
                });

                // تهيئة مخطط مبلغ المصاريف حسب نوع الحساب (مخطط أعمدة)
                const expensesByAccountCtx = document.getElementById('expensesByAccountChart').getContext('2d');
                expensesByAccountChart = new Chart(expensesByAccountCtx, {
                    type: 'bar',
                    data: {
                        labels: [],
                        datasets: [{
                            label: 'مبلغ المصاريف',
                            data: [],
                            backgroundColor: [
                                'rgba(54, 162, 235, 0.7)',  // لون للحساب البنكي
                                'rgba(153, 102, 255, 0.7)'   // لون لصندوق الجمعية
                            ],
                            borderColor: [
                                'rgba(54, 162, 235, 1)',
                                'rgba(153, 102, 255, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                }
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                bodyFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                callbacks: {
                                    label: function(context) {
                                        const value = parseFloat(context.raw).toLocaleString('ar-MA', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        });
                                        return `المبلغ: ${value} درهم`;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'مبلغ المصاريف حسب نوع الحساب',
                                font: {
                                    family: 'Cairo',
                                    size: 16,
                                    weight: 'bold'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    callback: function(value) {
                                        return value.toLocaleString('ar-MA', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }) + ' درهم';
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'المبلغ (درهم)',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'نوع الحساب',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    }
                                }
                            }
                        }
                    }
                });

                // تحميل بيانات المخططات
                loadChartsData();
            }

            // دالة لتحميل بيانات المخططات
            function loadChartsData() {
                // تحميل بيانات نسبة المصاريف حسب الأنواع
                $.ajax({
                    url: 'expense_statistics_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getExpensesByType'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            updateExpensesByTypeChart(response.data);
                        } else {
                            console.error('خطأ في تحميل بيانات نسبة المصاريف حسب الأنواع:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في طلب AJAX لنسبة المصاريف حسب الأنواع:', error);
                    }
                });

                // تحميل بيانات المصاريف حسب الأشهر
                $.ajax({
                    url: 'expense_statistics_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getExpensesByMonth'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            updateExpensesByMonthChart(response.data);
                        } else {
                            console.error('خطأ في تحميل بيانات المصاريف حسب الأشهر:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في طلب AJAX للمصاريف حسب الأشهر:', error);
                    }
                });

                // تحميل بيانات مبلغ المصاريف حسب نوع الحساب
                $.ajax({
                    url: 'expense_statistics_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getExpensesByAccount'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            updateExpensesByAccountChart(response.data);
                        } else {
                            console.error('خطأ في تحميل بيانات المصاريف حسب نوع الحساب:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في طلب AJAX للمصاريف حسب نوع الحساب:', error);
                    }
                });
            }

            // دالة لتحديث مخطط نسبة المصاريف حسب الأنواع
            function updateExpensesByTypeChart(data) {
                if (!expensesByTypeChart || !data || data.length === 0) return;

                const labels = data.map(item => item.expense_type);
                const amounts = data.map(item => parseFloat(item.total_amount));

                expensesByTypeChart.data.labels = labels;
                expensesByTypeChart.data.datasets[0].data = amounts;
                expensesByTypeChart.update();
            }

            // دالة لتحديث مخطط المصاريف حسب الأشهر
            function updateExpensesByMonthChart(data) {
                if (!expensesByMonthChart || !data || !data.labels || data.labels.length === 0) return;

                // تعيين الأشهر كمحور سيني
                expensesByMonthChart.data.labels = data.labels;

                // إنشاء مجموعة بيانات لمبالغ المصاريف
                expensesByMonthChart.data.datasets = [{
                    label: 'مبلغ المصاريف',
                    data: data.amounts,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderWidth: 2,
                    tension: 0.1,
                    fill: true
                }];

                expensesByMonthChart.update();
            }

            // دالة لتحديث مخطط مبلغ المصاريف حسب نوع الحساب
            function updateExpensesByAccountChart(data) {
                if (!expensesByAccountChart || !data || data.length === 0) return;

                const labels = data.map(item => item.account);
                const amounts = data.map(item => parseFloat(item.total_amount));

                expensesByAccountChart.data.labels = labels;
                expensesByAccountChart.data.datasets[0].data = amounts;
                expensesByAccountChart.update();
            }

            // متغير لتتبع حالة ظهور المخططات البيانية
            let chartsVisible = true;
            // متغير لتتبع حالة ظهور جدول المصاريف
            let expensesTableVisible = true;

            // إضافة وظيفة طي وفتح قسم الإحصائيات
            $('#toggleExpenseCharts').on('click', function(e) {
                e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
                toggleStatisticsBody();
            });
            
            // عند النقر على الهيدر فقط (وليس على الزر)
            $('#expensesStatisticsHeader').on('click', function(e) {
                // تأكد من أن النقر ليس على الزر نفسه
                if (!$(e.target).closest('#toggleExpenseCharts').length) {
                    toggleStatisticsBody();
                }
            });

            // إضافة وظيفة طي وفتح قائمة المصاريف
            $('#toggleExpensesTable').on('click', function(e) {
                e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
                toggleExpensesTableBody();
            });
            
            // عند النقر على الهيدر فقط (وليس على الزر)
            $('#expensesTableHeader').on('click', function(e) {
                // تأكد من أن النقر ليس على الزر نفسه
                if (!$(e.target).closest('#toggleExpensesTable').length) {
                    toggleExpensesTableBody();
                }
            });
            
            // دالة لتبديل حالة عرض/إخفاء المخططات البيانية
            function toggleStatisticsBody() {
                // عكس حالة الرؤية
                chartsVisible = !chartsVisible;
                
                // تطبيق التأثير الحركي للطي/الفتح
                $('#expensesStatisticsBody').slideToggle(400);
                
                // تحديث أيقونة الزر فوراً
                if (chartsVisible) {
                    // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
                    $('#toggleExpenseCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                } else {
                    // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
                    $('#toggleExpenseCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
            }

            // دالة لتبديل حالة عرض/إخفاء جدول المصاريف
            function toggleExpensesTableBody() {
                // عكس حالة الرؤية
                expensesTableVisible = !expensesTableVisible;
                
                // تطبيق التأثير الحركي للطي/الفتح
                $('#expensesTableBody').slideToggle(400);
                
                // تحديث أيقونة الزر فوراً
                if (expensesTableVisible) {
                    // إذا كان الجدول سيكون مرئياً بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
                    $('#toggleExpensesTable i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                } else {
                    // إذا كان الجدول سيكون مخفياً بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
                    $('#toggleExpensesTable i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
            }

            // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل أو الحذف
            $('#saveExpense, #updateExpense').on('click', function() {
                // استدعاء دالة تحديث المخططات بعد النجاح في العملية
                setTimeout(function() {
                    loadChartsData();
                }, 1000);
            });

            // تحديث المخططات عند حذف مصروف
            $(document).on('click', '.delete-expense', function() {
                // سيتم تنفيذ هذا بعد تأكيد الحذف
                setTimeout(function() {
                    loadChartsData();
                }, 1000);
            });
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
                    <form id="pdfExportForm" method="post" target="_blank" action="expense_pdf_export.php">
                        <div class="mb-3">
                            <label for="pdfElectionPeriod" class="form-label">الفترة الانتدابية:</label>
                            <select class="form-select" id="pdfElectionPeriod" name="electionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="pdfExpenseType" class="form-label">نوع المصاريف:</label>
                            <select class="form-select" id="pdfExpenseType" name="expenseType">
                                <option value="all" selected>جميع أنواع المصاريف</option>
                                <!-- سيتم تحميل أنواع المصاريف هنا بواسطة JavaScript -->
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="pdfStartDate" class="form-label">من تاريخ:</label>
                                <input type="date" class="form-control" id="pdfStartDate" name="startDate" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pdfEndDate" class="form-label">إلى تاريخ:</label>
                                <input type="date" class="form-control" id="pdfEndDate" name="endDate" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" id="generatePdf">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- زر تصدير PDF في مكان مناسب ضمن شريط الأدوات -->
    <div class="d-flex justify-content-between mb-3">
        <div>
            <!-- أي أزرار موجودة مسبقاً -->
        </div>
        <div>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#pdfExportModal">
                <i class="fas fa-file-pdf me-1"></i> تحميل تقرير المصاريف
            </button>
        </div>
    </div>

    <!-- تضمين ملف جافا سكريبت صفحة المصاريف -->
    <script src="expenses.js"></script>

</body>
</html> 