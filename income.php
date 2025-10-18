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

// Function to get income types
function getIncomeTypes() {
    // Return an array of income types
    return [
        'رسوم العضوية' => 'رسوم العضوية والانخراطات',
        'تبرعات' => 'تبرعات',
        'دعم مؤسساتي' => 'دعم مؤسساتي',
        'عائدات الأنشطة' => 'عائدات الأنشطة',
        'التمويل العمومي' => 'التمويل العمومي',
        'التمويل الدولي' => 'التمويل الدولي',
        'الشراكات' => 'الشراكات',
        'مداخيل استثمارية' => 'مداخيل استثمارية',
        'التبرعات العينية' => 'التبرعات العينية',
        'ايرادات تأجير' => 'ايرادات تأجير',
        'المنح' => 'المنح',
        'عائدات عقود الخدمة' => 'عائدات عقود الخدمة',
        'عائدات تأجير المعدات' => 'عائدات تأجير المعدات',
        'جوائز ومكافأت' => 'جوائز ومكافأت',
        'التمويل الذاتي' => 'التمويل الذاتي',
        'مداخيل تعليمية' => 'مداخيل تعليمية',
        'مداخيل أخرى' => 'مداخيل أخرى',
    ];
}

// Function to get total income amount
function getTotalIncome() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT SUM(amount) as total FROM incomes 
                WHERE association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?: 0;
    } catch (PDOException $e) {
        error_log("Error calculating total income: " . $e->getMessage());
        return 0;
    }
}

// Function to get all incomes with period display
function getAllIncomes() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT i.*, DATE_FORMAT(i.date, '%Y-%m-%d') as formatted_date
                FROM incomes i
                WHERE i.association_id = :association_id
                ORDER BY i.date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching incomes: " . $e->getMessage());
        return [];
    }
}

// Function to save a new income
function saveNewIncome($data) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "INSERT INTO incomes (
                association_id, description, income_type, amount, 
                date, account, election_period
            ) VALUES (
                :association_id, :description, :income_type, :amount, 
                :date, :account, :election_period
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'description' => $data['description'],
            'income_type' => $data['income_type'],
            'amount' => $data['amount'],
            'date' => $data['date'],
            'account' => $data['account'],
            'election_period' => $data['election_period']
        ]);
        
        if ($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة المدخول بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'فشل في إضافة المدخول'
            ];
        }
    } catch (PDOException $e) {
        error_log("Error saving income: " . $e->getMessage());
        return [
            'status' => 'error',
            'message' => 'حدث خطأ أثناء إضافة المدخول: ' . $e->getMessage()
        ];
    }
}

// Function to update an income
function updateExistingIncome($id, $data) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "UPDATE incomes SET 
                description = :description,
                income_type = :income_type,
                amount = :amount,
                date = :date,
                account = :account,
                election_period = :election_period
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'description' => $data['description'],
            'income_type' => $data['income_type'],
            'amount' => $data['amount'],
            'date' => $data['date'],
            'account' => $data['account'],
            'election_period' => $data['election_period'],
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        if ($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث المدخول بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'فشل في تحديث المدخول'
            ];
        }
    } catch (PDOException $e) {
        error_log("Error updating income: " . $e->getMessage());
        return [
            'status' => 'error',
            'message' => 'حدث خطأ أثناء تحديث المدخول: ' . $e->getMessage()
        ];
    }
}

// Function to delete an income
function deleteIncomeById($id) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "DELETE FROM incomes 
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        if ($result && $stmt->rowCount() > 0) {
            return [
                'status' => 'success',
                'message' => 'تم حذف المدخول بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'فشل في حذف المدخول'
            ];
        }
    } catch (PDOException $e) {
        error_log("Error deleting income: " . $e->getMessage());
        return [
            'status' => 'error',
            'message' => 'حدث خطأ أثناء حذف المدخول: ' . $e->getMessage()
        ];
    }
}

// Handle AJAX request to load election periods
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getElectionPeriods') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getElectionPeriods()]);
    exit();
}

// Handle AJAX request to save new income
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'saveIncome') {
    header('Content-Type: application/json');
    
    // Validate required fields
    $requiredFields = ['description', 'income_type', 'amount', 'date', 'account', 'election_period'];
    $missingFields = [];
    
    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $missingFields[] = $field;
        }
    }
    
    if (!empty($missingFields)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'الحقول التالية مطلوبة: ' . implode(', ', $missingFields)
        ]);
        exit();
    }
    
    // Prepare data
    $data = [
        'description' => $_POST['description'],
        'income_type' => $_POST['income_type'],
        'amount' => floatval($_POST['amount']),
        'date' => $_POST['date'],
        'account' => $_POST['account'],
        'election_period' => $_POST['election_period']
    ];
    
    // Save income
    $result = saveNewIncome($data);
    echo json_encode($result);
    exit();
}

// Handle AJAX request to update income
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'updateIncome') {
    header('Content-Type: application/json');
    
    // Check if ID is provided
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo json_encode([
            'status' => 'error',
            'message' => 'معرف المدخول مطلوب'
        ]);
        exit();
    }
    
    // Validate required fields
    $requiredFields = ['description', 'income_type', 'amount', 'date', 'account', 'election_period'];
    $missingFields = [];
    
    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $missingFields[] = $field;
        }
    }
    
    if (!empty($missingFields)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'الحقول التالية مطلوبة: ' . implode(', ', $missingFields)
        ]);
        exit();
    }
    
    // Prepare data
    $data = [
        'description' => $_POST['description'],
        'income_type' => $_POST['income_type'],
        'amount' => floatval($_POST['amount']),
        'date' => $_POST['date'],
        'account' => $_POST['account'],
        'election_period' => $_POST['election_period']
    ];
    
    // Update income
    $result = updateExistingIncome($_POST['id'], $data);
    echo json_encode($result);
    exit();
}

// Handle AJAX request to delete income
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'deleteIncome') {
    header('Content-Type: application/json');
    
    // Check if ID is provided
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo json_encode([
            'status' => 'error',
            'message' => 'معرف المدخول مطلوب'
        ]);
        exit();
    }
    
    // Delete income
    $result = deleteIncomeById($_POST['id']);
    echo json_encode($result);
    exit();
}

// Handle AJAX request to get incomes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getIncomes') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getAllIncomes()]);
    exit();
}

// Handle AJAX request to get total income
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getTotalIncome') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'total' => getTotalIncome()]);
    exit();
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        // Get income types
        if ($_POST['action'] === 'getIncomeTypes') {
            $incomeTypes = getIncomeTypes();
            echo json_encode([
                'status' => 'success',
                'data' => $incomeTypes
            ]);
            exit;
        }
        
        // Get election periods
        if ($_POST['action'] === 'getElectionPeriods') {
            $periods = getElectionPeriods();
            echo json_encode([
                'status' => 'success',
                'data' => $periods
            ]);
            exit;
        }
        
        // Add income
        // ... existing action handlers ...
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المداخيل - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
      
        .positive-amount {
            color: #28a745;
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
        
        /* Total income box styles */
        .total-income-box {
            background-color: #28a745;
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .total-income-box h3 {
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .total-income-box .amount {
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
                <h2>المداخيل</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-danger me-2" id="exportPdf">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addIncomeModal">
                        <i class="fas fa-plus me-1"></i> إضافة مدخول جديد
                    </button>
                </div>
            </div>
            
            <!-- Total Income Boxes -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="total-income-box">
                        <h3><i class="fas fa-money-bill-wave me-2"></i>مجموع المداخيل</h3>
                        <div class="amount" data-total="all"><i class="fas ms-2"></i></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="total-income-box" style="background-color: #17a2b8;">
                        <h3><i class="fas fa-university me-2"></i>الحساب البنكي</h3>
                        <div class="amount" data-total="bank">0.00 درهم <i class="fas fa-credit-card ms-2"></i></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="total-income-box" style="background-color: #6f42c1;">
                        <h3><i class="fas fa-cash-register me-2"></i>صندوق الجمعية</h3>
                        <div class="amount" data-total="cash">0.00 درهم <i class="fas fa-coins ms-2"></i></div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-hand-holding-usd me-2"></i>
                    قائمة المداخيل
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="incomeTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم المدخول</th>
                                    <th>بيان العملية</th>
                                    <th>نوع المداخيل</th>
                                    <th>المبلغ بالدرهم</th>
                                    <th>التاريخ</th>
                                    <th>الحساب</th>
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

            <!-- إحصائيات المداخيل -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center" id="incomeStatisticsHeader">
                    <div>
                        <i class="fas fa-chart-pie me-2"></i>
                        إحصائيات المداخيل
                    </div>
                    <button type="button" class="btn btn-sm btn-link" id="toggleIncomeCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="incomeStatisticsBody">
                    <div class="row">
                        <!-- مخطط نسبة المداخيل حسب الأنواع -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-info text-white">
                                    نسبة المداخيل حسب الأنواع
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="incomesByTypeChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط المداخيل حسب الأشهر -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-success text-white">
                                    مبلغ المداخيل حسب الأشهر
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="incomesByMonthChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط مبلغ المداخيل حسب نوع الحساب -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-primary text-white">
                                    مبلغ المداخيل حسب نوع الحساب
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="incomesByAccountChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- نافذة إعدادات تحميل PDF المنبثقة -->
    <div class="modal fade" id="pdfExportModal" tabindex="-1" aria-labelledby="pdfExportModalLabel" aria-hidden="true" dir="rtl">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfExportModalLabel">إعدادات تحميل PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <form id="pdfExportForm" method="post" target="_blank" action="income_pdf_export.php">
                        <div class="mb-3">
                            <label for="pdfElectionPeriod" class="form-label">الفترة الانتدابية:</label>
                            <select class="form-select" id="pdfElectionPeriod" name="electionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="pdfIncomeType" class="form-label">نوع المداخيل:</label>
                            <select class="form-select" id="pdfIncomeType" name="incomeType">
                                <option value="all" selected>جميع أنواع المداخيل</option>
                                <!-- سيتم تحميل أنواع المداخيل هنا بواسطة JavaScript -->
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
                    <button type="button" class="btn btn-success" id="generatePdf">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Income Modal -->
    <div class="modal fade" id="addIncomeModal" tabindex="-1" aria-labelledby="addIncomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addIncomeModalLabel">إضافة مدخول جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addIncomeForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="description" class="form-label">بيان العملية</label>
                                <input type="text" class="form-control" id="description" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="incomeType" class="form-label">نوع المداخيل</label>
                                <select class="form-select" id="incomeType" required>
                                    <option value="" selected disabled>اختر نوع المداخيل</option>
                                    <option value="رسوم العضوية">رسوم العضوية والانخراطات</option>
                                    <option value="تبرعات">تبرعات</option>
                                    <option value="دعم مؤسساتي">دعم مؤسساتي</option>
                                    <option value="عائدات الأنشطة">عائدات الأنشطة</option>
                                    <option value="التمويل العمومي">التمويل العمومي</option>
                                    <option value="التمويل الدلي">التمويل الدولي</option>
                                    <option value="الشراكات">الشراكات</option>
                                    <option value="مداخيل استثمارية">مداخيل استثمارية</option>
                                    <option value="التبرعات العينية">التبرعات العينية</option>
                                    <option value="ايرادات تأجير">ايرادات تأجير</option>
                                    <option value="المنح">المنح</option>
                                    <option value="عائدات عقود الخدمة">عائدات عقود الخدمة</option>
                                    <option value="عائدات تأجير المعدات">عائدات تأجير المعدات</option>
                                    <option value="جوائز ومكافأت">جوائز ومكافأت</option>
                                    <option value="التمويل الذاتي">التمويل الذاتي</option>
                                    <option value="مداخيل تعليمية">مداخيل تعليمية</option>
                                    <option value="مداخيل أخرى">مداخيل أخرى</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">المبلغ بالدرهم</label>
                                <input type="text" class="form-control" id="amount" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">التاريخ</label>
                                <input type="date" class="form-control" id="date" required>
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
                                <label for="electionPeriod" class="form-label">الفترة الانتدابية</label>
                                <select class="form-select" id="electionPeriod" required>
                                    <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                    <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-danger">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>معلومة مهمة:</strong> في حالة اختيار نوع المدخول: رسوم العضوية والانخراطات سيتم عرض تتلقائيا مجموع انخراطات المنخرطين في حقل مبلغ المدخول
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveNewIncome">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Income Modal -->
    <div class="modal fade" id="editIncomeModal" tabindex="-1" aria-labelledby="editIncomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editIncomeModalLabel">تعديل المدخول</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editIncomeForm">
                        <input type="hidden" id="editIncomeId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editDescription" class="form-label">بيان العملية</label>
                                <input type="text" class="form-control" id="editDescription" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editIncomeType" class="form-label">نوع المداخيل</label>
                                <select class="form-select" id="editIncomeType" required>
                                <option value="" selected disabled>اختر نوع المداخيل</option>
                                    <option value="رسوم العضوية">رسوم العضوية والانخراطات</option>
                                    <option value="تبرعات">تبرعات</option>
                                    <option value="دعم مؤسساتي">دعم مؤسساتي</option>
                                    <option value="عائدات الأنشطة">عائدات الأنشطة</option>
                                    <option value="التمويل العمومي">التمويل العمومي</option>
                                    <option value="التمويل الدلي">التمويل الدولي</option>
                                    <option value="الشراكات">الشراكات</option>
                                    <option value="مداخيل استثمارية">مداخيل استثمارية</option>
                                    <option value="التبرعات العينية">التبرعات العينية</option>
                                    <option value="ايرادات تأجير">ايرادات تأجير</option>
                                    <option value="المنح">المنح</option>
                                    <option value="عائدات عقود الخدمة">عائدات عقود الخدمة</option>
                                    <option value="عائدات تأجير المعدات">عائدات تأجير المعدات</option>
                                    <option value="جوائز ومكافأت">جوائز ومكافأت</option>
                                    <option value="التمويل الذاتي">التمويل الذاتي</option>
                                    <option value="مداخيل تعليمية">مداخيل تعليمية</option>
                                    <option value="مداخيل أخرى">مداخيل أخرى</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editAmount" class="form-label">المبلغ بالدرهم</label>
                                <input type="text" class="form-control" id="editAmount" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDate" class="form-label">التاريخ</label>
                                <input type="date" class="form-control" id="editDate" required>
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
                                <label for="editElectionPeriod" class="form-label">الفترة الانتدابية</label>
                                <select class="form-select" id="editElectionPeriod" required>
                                    <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                    <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-danger">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>معلومة مهمة:</strong> في حالة اختيار نوع المدخول: رسوم العضوية والانخراطات سيتم عرض تتلقائيا مجموع انخراطات المنخرطين في حقل مبلغ المدخول
                                </div>
                            </div>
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

    <!-- View Income Modal -->
    <div class="modal fade" id="viewIncomeModal" tabindex="-1" aria-labelledby="viewIncomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewIncomeModalLabel">تفاصيل المدخول</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>بيان العملية:</strong>
                            <p id="viewDescription"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>نوع المداخيل:</strong>
                            <p id="viewIncomeType"></p>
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
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>الحساب:</strong>
                            <p id="viewAccount"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>الفترة الانتدابية:</strong>
                            <p id="viewElectionPeriod"></p>
                        </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="income_charts.js"></script>

    <script>
        
        $(document).ready(function() {
             // Initialize DataTable with search
             let incomeTable = $('#incomeTable').DataTable({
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
                "columnDefs": [
                    {
                        "targets": 0,
                        "searchable": false,
                        "orderable": true,
                        "render": function(data, type, full, meta) {
                            // Add 1 to meta.row to start count from 1 instead of 0
                            return meta.row + 1;
                        }
                    }
                ]
            });
            
            // Load election periods for dropdowns
            loadElectionPeriods();
            
            // Load incomes data
            loadIncomes();
            
            // Load total income
            updateTotalIncome();
            
            // Function to load election periods
            function loadElectionPeriods() {
                $.ajax({
                    url: 'income.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // Clear existing options except the first one
                            $('#electionPeriod option:not(:first)').remove();
                            $('#editElectionPeriod option:not(:first)').remove();
                            
                            // Add new options to both dropdowns
                            response.data.forEach(function(period) {
                                const option = `<option value="${period.period_display}">${period.period_display}</option>`;
                                $('#electionPeriod').append(option);
                                $('#editElectionPeriod').append(option);
                            });
                        } else {
                            console.error('No election periods found or error occurred');
                            // Add a default option if no periods found
                            const defaultOption = '<option value="غير محدد">غير محدد</option>';
                            $('#electionPeriod').append(defaultOption);
                            $('#editElectionPeriod').append(defaultOption);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading election periods:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء تحميل الفترات الانتدابية'
                        });
                        // Add a default option if error occurs
                        const defaultOption = '<option value="غير محدد">غير محدد</option>';
                        $('#electionPeriod').append(defaultOption);
                        $('#editElectionPeriod').append(defaultOption);
                    }
                });
            }

            // Function to load incomes
            function loadIncomes() {
                $.ajax({
                    url: 'income.php',
                    type: 'POST',
                    data: { action: 'getIncomes' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Clear existing table data
                            incomeTable.clear();
                            
                            // Add rows to the table
                            if (response.data && response.data.length > 0) {
                                response.data.forEach(function(income, index) {
                                    // Use the amount directly as stored in the database
                                    // This preserves the original formatting with commas, decimal points, etc.
                                    const formattedAmount = parseFloat(income.amount).toLocaleString('ar-MA', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                    
                                    // Use null for the first column to let the columnDefs handle the numbering
                                    incomeTable.row.add([
                                        null, // This will be replaced by the sequence number via columnDefs
                                        income.description,
                                        income.income_type,
                                        `<span class="positive-amount">+${formattedAmount} درهم</span>`,
                                        income.formatted_date || income.date,
                                        income.account,
                                        income.election_period,
                                        `<div class="table-actions">
                                            <button class="btn btn-sm btn-info view-btn" data-id="${income.id}" data-bs-toggle="modal" data-bs-target="#viewIncomeModal">
                                    <i class="fas fa-eye"></i>
                                </button>
                                            <button class="btn btn-sm btn-warning edit-btn" data-id="${income.id}" data-bs-toggle="modal" data-bs-target="#editIncomeModal">
                                    <i class="fas fa-edit"></i>
                                </button>
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="${income.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                        </div>`
                                    ]);
                                });
                                
                                // Draw the table
                                incomeTable.draw();
                
                                // Update total income
                                updateTotalIncome();
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء تحميل المداخيل: ' + (response.message || 'خطأ غير معروف')
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading incomes:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            }
            
            // Function to calculate totals from the table data directly
            function calculateTotalFromTable() {
                let total = 0;
                let bankTotal = 0;
                let cashTotal = 0;
                
                // Calculate total and subtotals by account from the table
                incomeTable.rows().every(function() {
                    let data = this.data();
                    let amount = data[3]; // Amount column
                    let account = data[5]; // Account column
                    
                    // Clean the amount value for calculation
                    let numericText = amount;
                    if (typeof amount === 'string') {
                        numericText = amount.replace(/[^\d,\.]/g, '').trim();
                    }
                    
                    // Determine the format (is decimal separator a . or ,)
                    let lastChar = numericText.charAt(numericText.length - 3);
                    let decimalSeparator = '.';
                    let thousandSeparator = ',';
                    
                    if (lastChar === ',') {
                        // If format is #.###,## (European style)
                        decimalSeparator = ',';
                        thousandSeparator = '.';
                    }
                    
                    // Remove thousand separators
                    let cleanValue = numericText.replace(new RegExp('\\' + thousandSeparator, 'g'), '');
                    
                    // Convert decimal separator to dot if it's a comma
                    if (decimalSeparator !== '.') {
                        cleanValue = cleanValue.replace(new RegExp('\\' + decimalSeparator, 'g'), '.');
                    }
                    
                    // Add to appropriate total
                    const numValue = parseFloat(cleanValue) || 0;
                    total += numValue;
                    
                    // Add to account-specific total
                    if (account === 'الحساب البنكي') {
                        bankTotal += numValue;
                    } else if (account === 'صندوق الجمعية') {
                        cashTotal += numValue;
                    }
                });
                
                // Format totals for display - use Arabic formatting with 2 decimal places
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
                
                // Update the total displays in the UI
                $('.total-income-box .amount[data-total="all"]').text(formattedTotal + ' درهم');
                $('.total-income-box .amount[data-total="bank"]').html(formattedBankTotal + ' درهم <i class="fas fa-credit-card ms-2"></i>');
                $('.total-income-box .amount[data-total="cash"]').html(formattedCashTotal + ' درهم <i class="fas fa-coins ms-2"></i>');
            }
            
            // Function to update total income (replaced by calculateTotalFromTable)
            function updateTotalIncome() {
                // Calculate totals directly from the table
                calculateTotalFromTable();
            }
            
            // Save new income
            $('#saveNewIncome').click(function() {
                // Validate form
                if (!$('#addIncomeForm')[0].checkValidity()) {
                    $('#addIncomeForm')[0].reportValidity();
                    return;
                }
                
                // Get form values
                const data = {
                    action: 'saveIncome',
                    description: $('#description').val(),
                    income_type: $('#incomeType').val(),
                    amount: $('#amount').val(),
                    date: $('#date').val(),
                    account: $('#account').val(),
                    election_period: $('#electionPeriod').val()
                };
                
                // Save via AJAX
                $.ajax({
                    url: 'income.php',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Show success notification
                            Swal.fire({
                                icon: 'success',
                                title: 'تمت الإضافة',
                                text: 'تم إضافة المدخول بنجاح'
                            });
                            
                            // Reset form and close modal
                            $('#addIncomeForm')[0].reset();
                            $('#addIncomeModal').modal('hide');
                            
                            // Reload incomes
                            loadIncomes();
                        } else {
                            // Show error notification
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ: ' + (response.message || 'خطأ غير معروف')
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error saving income:', error);
                        // Show error notification
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            });

            // Handle edit button clicks
            $(document).on('click', '.edit-btn', function() {
                const incomeId = $(this).data('id');
                const row = $(this).closest('tr');
                const cells = row.find('td');
                
                // Populate the edit form
                $('#editIncomeId').val(incomeId);
                $('#editDescription').val($(cells[1]).text());
                $('#editIncomeType').val($(cells[2]).text());
                
                // Get the formatted amount without the درهم text or any trailing/leading spaces
                let formattedAmount = $(cells[3]).text().replace(/درهم/g, '').trim();
                
                // Set the amount as-is, preserving the formatting with commas, dots, etc.
                $('#editAmount').val(formattedAmount);
                
                $('#editDate').val($(cells[4]).text());
                $('#editAccount').val($(cells[5]).text());
                
                // Set the election period in the dropdown
                const electionPeriodText = $(cells[6]).text().trim();
                $('#editElectionPeriod option').each(function() {
                    if ($(this).text() === electionPeriodText) {
                        $(this).prop('selected', true);
                        return false; // Break the loop
                    }
                });
                
                // If no matching option found, try to select by value
                if (!$('#editElectionPeriod').val()) {
                    $('#editElectionPeriod').val(electionPeriodText);
                }
                
                // If still no match, add the current value as a new option
                if (!$('#editElectionPeriod').val()) {
                    $('#editElectionPeriod').append(`<option value="${electionPeriodText}">${electionPeriodText}</option>`);
                    $('#editElectionPeriod').val(electionPeriodText);
                }
            });

            // Handle view button clicks
            $(document).on('click', '.view-btn', function() {
                const incomeId = $(this).data('id');
                const row = $(this).closest('tr');
                const cells = row.find('td');
                
                // Populate the view modal
                $('#viewDescription').text($(cells[1]).text());
                $('#viewIncomeType').text($(cells[2]).text());
                $('#viewAmount').text($(cells[3]).text() + ' درهم');
                $('#viewDate').text($(cells[4]).text());
                $('#viewAccount').text($(cells[5]).text());
                $('#viewElectionPeriod').text($(cells[6]).text());
            });

            // Update income
            $('#updateIncome').click(function() {
                // Validate form
                if (!$('#editIncomeForm')[0].checkValidity()) {
                    $('#editIncomeForm')[0].reportValidity();
                    return;
                }
                
                // Get form values
                const data = {
                    action: 'updateIncome',
                    id: $('#editIncomeId').val(),
                    description: $('#editDescription').val(),
                    income_type: $('#editIncomeType').val(),
                    amount: $('#editAmount').val(),
                    date: $('#editDate').val(),
                    account: $('#editAccount').val(),
                    election_period: $('#editElectionPeriod').val()
                };
                
                // Update via AJAX
                $.ajax({
                    url: 'income.php',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Show success notification
                            Swal.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: 'تم تحديث المدخول بنجاح'
                            });
                            
                            // Close modal
                            $('#editIncomeModal').modal('hide');
                            
                            // Reload incomes
                            loadIncomes();
                        } else {
                            // Show error notification
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ: ' + (response.message || 'خطأ غير معروف')
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating income:', error);
                        // Show error notification
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ في الاتصال بالخادم'
                        });
                    }
                });
            });

            // Handle delete button clicks
            $(document).on('click', '.delete-btn', function() {
                const incomeId = $(this).data('id');

                // Show confirmation modal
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
                        // Send delete request
                        $.ajax({
                            url: 'income.php',
                            type: 'POST',
                            data: {
                                action: 'deleteIncome',
                                id: incomeId
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success') {
                                    // Show success notification
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'تم الحذف',
                                        text: 'تم حذف المدخول بنجاح'
                                    });

                                    // Reload incomes
                                    loadIncomes();
                                } else {
                                    // Show error notification
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'خطأ',
                                        text: 'حدث خطأ: ' + (response.message || 'خطأ غير معروف')
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Error deleting income:', error);
                                // Show error notification
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطأ',
                                    text: 'حدث خطأ في الاتصال بالخادم'
                                });
                            }
                        });
                    }
                });
            });

            // Export to Excel
            $('#exportExcel').click(function() {
                // Create a new workbook
                const wb = XLSX.utils.book_new();
                
                // Convert table to worksheet
                const table = document.getElementById('incomeTable');
                const ws = XLSX.utils.table_to_sheet(table, {raw: true});
                
                // Add the worksheet to the workbook
                XLSX.utils.book_append_sheet(wb, ws, 'المداخيل');
                
                // Generate Excel file and trigger download
                XLSX.writeFile(wb, 'المداخيل.xlsx');
            
                // Show success notification
                Swal.fire({
                    icon: 'success',
                    title: 'تم التصدير',
                    text: 'تم تصدير المداخيل بنجاح',
                    timer: 1500, // Auto-close after 1.5 seconds
                    showConfirmButton: false
                });
        });
            
            // Set today's date as default for new income
            const today = new Date().toISOString().split('T')[0];
            $('#date').val(today);
            
        
        }); // نهاية $(document).ready
    </script>

    <script>
        // Auto-fill amount with total membership fees when رسوم العضوية is selected
        $(document).ready(function() {
            // Function to get the total membership fees value
            function getTotalMembershipFees() {
                // Make an AJAX request to get the total membership fees from members.php
                return new Promise((resolve, reject) => {
                    $.ajax({
                        url: 'member_handler.php',
                        type: 'POST',
                        data: { 
                            action: 'getTotalMembershipFees'
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                resolve(response.total_fees);
                            } else {
                                resolve(0); // Default to 0 if there's an error
                            }
                        },
                        error: function() {
                            resolve(0); // Default to 0 if there's an error
                        }
                    });
                });
            }
            
            // For Add Income Modal
            $('#incomeType').on('change', async function() {
                if ($(this).val() === 'رسوم العضوية') {
                    // Get the value from members page
                    try {
                        const totalFees = await getTotalMembershipFees();
                        $('#amount').val(totalFees);
                        // Make the amount field read-only
                        $('#amount').prop('readonly', true);
                    } catch (error) {
                        console.error('Error getting total membership fees:', error);
                    }
                } else {
                    // Make the amount field editable again
                    $('#amount').prop('readonly', false);
                    // Clear the field if it previously contained membership fees
                    if ($('#amount').data('wasMembershipFees')) {
                        $('#amount').val('');
                    }
                    $('#amount').data('wasMembershipFees', false);
                }
                
                // Mark if this field contains membership fees
                $('#amount').data('wasMembershipFees', $(this).val() === 'رسوم العضوية');
            });
            
            // For Edit Income Modal
            $('#editIncomeType').on('change', async function() {
                if ($(this).val() === 'رسوم العضوية') {
                    // Get the value from members page
                    try {
                        const totalFees = await getTotalMembershipFees();
                        $('#editAmount').val(totalFees);
                        // Make the amount field read-only
                        $('#editAmount').prop('readonly', true);
                    } catch (error) {
                        console.error('Error getting total membership fees:', error);
                    }
                } else {
                    // Make the amount field editable again
                    $('#editAmount').prop('readonly', false);
                    // Clear the field if it previously contained membership fees
                    if ($('#editAmount').data('wasMembershipFees')) {
                        $('#editAmount').val('');
                    }
                    $('#editAmount').data('wasMembershipFees', false);
                }
                
                // Mark if this field contains membership fees
                $('#editAmount').data('wasMembershipFees', $(this).val() === 'رسوم العضوية');
            });
            
            // Check initial value of select elements when the modals are shown
            $('#addIncomeModal').on('shown.bs.modal', function() {
                if ($('#incomeType').val() === 'رسوم العضوية') {
                    $('#amount').prop('readonly', true);
                } else {
                    $('#amount').prop('readonly', false);
                }
            });
            
            $('#editIncomeModal').on('shown.bs.modal', function() {
                if ($('#editIncomeType').val() === 'رسوم العضوية') {
                    $('#editAmount').prop('readonly', true);
                } else {
                    $('#editAmount').prop('readonly', false);
                }
            });
            
            // Reset form fields when the add income modal is hidden (closed)
            $('#addIncomeModal').on('hidden.bs.modal', function() {
                // Reset the form completely
                $('#addIncomeForm')[0].reset();
                // Make the amount field editable again
                $('#amount').prop('readonly', false);
            });
            
            // Reset fields when the edit income modal is hidden (closed)
            $('#editIncomeModal').on('hidden.bs.modal', function() {
                // Make the amount field editable again
                $('#editAmount').prop('readonly', false);
            });
        });
                    // Reset fields when the edit income modal is hidden (closed)
                    $('#editIncomeModal').on('hidden.bs.modal', function() {
                // Make the amount field editable again
                $('#editAmount').prop('readonly', false);
            });
            
  
    </script>

    <script>
        // Handle adding a new income
        $('#addIncomeForm').submit(function(e) {
            e.preventDefault();
            // Rest of the function...
        });
        
        // تحميل أنواع المداخيل في نافذة تصدير PDF
        function loadIncomeTypesForPdf() {
            $.ajax({
                url: 'income.php',
                type: 'POST',
                data: { action: 'getIncomeTypes' },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data) {
                        // Clear existing options except the first one
                        $('#pdfIncomeType option:not(:first)').remove();
                        
                        // Add new options
                        $.each(response.data, function(key, value) {
                            const option = `<option value="${key}">${value}</option>`;
                            $('#pdfIncomeType').append(option);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading income types:', error);
                }
            });
        }
        
        // إعداد نافذة تصدير PDF عند التحميل
        $(document).ready(function() {
            // تحميل أنواع المداخيل
            loadIncomeTypesForPdf();
            
            // تحميل الفترات الانتدابية لنافذة PDF
            $.ajax({
                url: 'income.php',
                type: 'POST',
                data: { action: 'getElectionPeriods' },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data.length > 0) {
                        // إضافة الخيارات إلى حقل الفترة الانتدابية
                        $.each(response.data, function(index, period) {
                            $('#pdfElectionPeriod').append(`<option value="${period.id}">${period.period_display}</option>`);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading election periods:', error);
                }
            });
            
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

        // Function to get income
        // ... existing code ...
    </script>
    
    <!-- تضمين ملف جافا سكريبت صفحة المداخيل -->
    <script src="incomes.js"></script>
</body>
</html> 