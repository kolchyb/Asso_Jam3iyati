<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Include database connection
require_once 'config.php';

// Function to get total expenses
function getTotalExpenses() {
    // In a real application, this would query the database
    // For now, using a static value matching the expenses page
    return 15750.00;
}

// Function to get total income
function getTotalIncome() {
    // In a real application, this would query the database
    // For now, using a static value matching the income page
    return 25800.00;
}

// Function to get current balance
function getCurrentBalance() {
    return getTotalIncome() - getTotalExpenses();
}

/**
 * Function to load all transactions (incomes and expenses)
 * 
 * @return array Array of all transactions
 */
function getAllTransactions() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
        // Query to get income transactions
        $incomeSql = "SELECT 
                        id,
                        description,
                        income_type AS type,
                        amount,
                        date,
                        account,
                        election_period,
                        'دخل' AS transaction_type,
                        created_at
                    FROM incomes
                    WHERE association_id = :association_id";
        
        // Query to get expense transactions
        $expenseSql = "SELECT 
                        e.id,
                        e.description,
                        e.expense_type AS type,
                        e.amount,
                        e.date,
                        e.account,
                        ep.period_display AS election_period,
                        'مصروف' AS transaction_type,
                        e.created_at
                    FROM expenses e
                    JOIN election_periods ep ON e.election_period_id = ep.id
                    WHERE e.association_id = :association_id";
        
        // Execute income query
        $incomeStmt = $pdo->prepare($incomeSql);
        $incomeStmt->execute(['association_id' => $associationId]);
        $incomes = $incomeStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Execute expense query
        $expenseStmt = $pdo->prepare($expenseSql);
        $expenseStmt->execute(['association_id' => $associationId]);
        $expenses = $expenseStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Combine both results
        $transactions = array_merge($incomes, $expenses);
        
        // Sort by date (newest first)
        usort($transactions, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        
        return $transactions;
    } catch (PDOException $e) {
        // Log error
        error_log('Error fetching transactions: ' . $e->getMessage());
        return [];
    }
}

/**
 * Function to get election periods for the current association
 * 
 * @return array Array of election periods
 */
function getElectionPeriods() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
        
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
    <title>الرصيد العام - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
        
        /* Summary boxes styles */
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
        
        .income-box {
            background-color: #28a745;
        }
        
        .balance-box {
            background-color: #1a5f7a;
        }
        
        /* Positive and negative amounts */
        .positive-amount {
            color: #28a745;
        }
        
        .negative-amount {
            color: #dc3545;
        }
        
        /* البحث والتصفية */
        .filter-btn {
            border-width: 2px;
        }
        
        .filter-btn.active {
            font-weight: bold;
        }
        
        .filter-btn[data-filter="all"].active {
            background-color: #1a5f7a;
            color: white;
            border-color: #1a5f7a;
        }
        
        .filter-btn[data-filter="income"].active {
            background-color: #28a745;
            color: white;
            border-color: #28a745;
        }
        
        .filter-btn[data-filter="expense"].active {
            background-color: #dc3545;
            color: white;
            border-color: #dc3545;
        }
        
        #searchInput {
            border-width: 2px;
            border-color: #dee2e6;
        }
        
        #searchInput:focus {
            border-color: #1a5f7a;
            box-shadow: 0 0 0 0.25rem rgba(26, 95, 122, 0.25);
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
                <h2>الرصيد العام</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-danger" id="exportPdf" data-bs-toggle="modal" data-bs-target="#pdfExportModal">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                </div>
            </div>
            
            <!-- Summary Boxes -->
            <div class="row">
                <div class="col-md-2">
                    <div class="summary-box expenses-box">
                        <div class="icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3>مجموع المصاريف</h3>
                        <div class="amount"><?php 
                            // Get real total expenses from the database
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                $sql = "SELECT SUM(amount) as total FROM expenses WHERE association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['association_id' => $associationId]);
                                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                $totalExpenses = $result['total'] ?: 0;
                                echo number_format($totalExpenses, 2);
                            } catch (PDOException $e) {
                                echo number_format(getTotalExpenses(), 2);
                            }
                        ?> درهم</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="summary-box income-box">
                        <div class="icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3>مجموع المداخيل</h3>
                        <div class="amount"><?php 
                            // Get real total income from the database
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                $sql = "SELECT SUM(amount) as total FROM incomes WHERE association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['association_id' => $associationId]);
                                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                $totalIncome = $result['total'] ?: 0;
                                echo number_format($totalIncome, 2);
                            } catch (PDOException $e) {
                                echo number_format(getTotalIncome(), 2);
                            }
                        ?> درهم</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="summary-box bank-box" style="background-color: #17a2b8;">
                        <div class="icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <h3>الحساب البنكي</h3>
                        <div class="amount"><?php 
                            // Get bank account balance
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                
                                // Get total income for bank account
                                $incomeSql = "SELECT SUM(amount) as total FROM incomes WHERE association_id = :association_id AND account = 'الحساب البنكي'";
                                $incomeStmt = $pdo->prepare($incomeSql);
                                $incomeStmt->execute(['association_id' => $associationId]);
                                $incomeResult = $incomeStmt->fetch(PDO::FETCH_ASSOC);
                                $bankIncome = $incomeResult['total'] ?: 0;
                                
                                // Get total expenses for bank account
                                $expenseSql = "SELECT SUM(amount) as total FROM expenses WHERE association_id = :association_id AND account = 'الحساب البنكي'";
                                $expenseStmt = $pdo->prepare($expenseSql);
                                $expenseStmt->execute(['association_id' => $associationId]);
                                $expenseResult = $expenseStmt->fetch(PDO::FETCH_ASSOC);
                                $bankExpense = $expenseResult['total'] ?: 0;
                                
                                $bankBalance = $bankIncome - $bankExpense;
                                $bankBalanceColor = $bankBalance < 0 ? "#dc3545" : "#28a745";
                                $bankSignPrefix = $bankBalance < 0 ? "-" : "+";
                                echo "<span style='color: $bankBalanceColor; font-weight: 700;'>$bankSignPrefix" . number_format(abs($bankBalance), 2) . " درهم</span>";
                            } catch (PDOException $e) {
                                $bankBalance = getTotalIncome() * 0.7; // Approximation
                                $bankBalanceColor = $bankBalance < 0 ? "#dc3545" : "#28a745";
                                $bankSignPrefix = $bankBalance < 0 ? "-" : "+";
                                echo "<span style='color: $bankBalanceColor; font-weight: 700;'>$bankSignPrefix" . number_format(abs($bankBalance), 2) . " درهم</span>";
                            }
                        ?></div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="summary-box cash-box" style="background-color: #6f42c1;">
                        <div class="icon">
                            <i class="fas fa-cash-register"></i>
                        </div>
                        <h3>صندوق الجمعية</h3>
                        <div class="amount"><?php 
                            // Get cash balance
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                
                                // Get total income for cash account
                                $incomeSql = "SELECT SUM(amount) as total FROM incomes WHERE association_id = :association_id AND account = 'صندوق الجمعية'";
                                $incomeStmt = $pdo->prepare($incomeSql);
                                $incomeStmt->execute(['association_id' => $associationId]);
                                $incomeResult = $incomeStmt->fetch(PDO::FETCH_ASSOC);
                                $cashIncome = $incomeResult['total'] ?: 0;
                                
                                // Get total expenses for cash account
                                $expenseSql = "SELECT SUM(amount) as total FROM expenses WHERE association_id = :association_id AND account = 'صندوق الجمعية'";
                                $expenseStmt = $pdo->prepare($expenseSql);
                                $expenseStmt->execute(['association_id' => $associationId]);
                                $expenseResult = $expenseStmt->fetch(PDO::FETCH_ASSOC);
                                $cashExpense = $expenseResult['total'] ?: 0;
                                
                                $cashBalance = $cashIncome - $cashExpense;
                                $cashBalanceColor = $cashBalance < 0 ? "#dc3545" : "#28a745";
                                $cashSignPrefix = $cashBalance < 0 ? "-" : "+";
                                echo "<span style='color: $cashBalanceColor; font-weight: 700;'>$cashSignPrefix" . number_format(abs($cashBalance), 2) . " درهم</span>";
                            } catch (PDOException $e) {
                                $cashBalance = getTotalIncome() * 0.3; // Approximation
                                $cashBalanceColor = $cashBalance < 0 ? "#dc3545" : "#28a745";
                                $cashSignPrefix = $cashBalance < 0 ? "-" : "+";
                                echo "<span style='color: $cashBalanceColor; font-weight: 700;'>$cashSignPrefix" . number_format(abs($cashBalance), 2) . " درهم</span>";
                            }
                        ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="summary-box balance-box">
                        <div class="icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h3>الرصيد الحالي</h3>
                        <div class="amount"><?php 
                            // Get real current balance
                            global $pdo;
                            try {
                                $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;
                                
                                // Get total income
                                $incomeSql = "SELECT SUM(amount) as total FROM incomes WHERE association_id = :association_id";
                                $incomeStmt = $pdo->prepare($incomeSql);
                                $incomeStmt->execute(['association_id' => $associationId]);
                                $incomeResult = $incomeStmt->fetch(PDO::FETCH_ASSOC);
                                $totalIncome = $incomeResult['total'] ?: 0;
                                
                                // Get total expenses
                                $expenseSql = "SELECT SUM(amount) as total FROM expenses WHERE association_id = :association_id";
                                $expenseStmt = $pdo->prepare($expenseSql);
                                $expenseStmt->execute(['association_id' => $associationId]);
                                $expenseResult = $expenseStmt->fetch(PDO::FETCH_ASSOC);
                                $totalExpenses = $expenseResult['total'] ?: 0;
                                
                                $currentBalance = $totalIncome - $totalExpenses;
                                $balanceColor = $currentBalance < 0 ? "#dc3545" : "#28a745";
                                $signPrefix = $currentBalance < 0 ? "-" : "+";
                                echo "<span style='color: $balanceColor; font-weight: 700;'>$signPrefix" . number_format(abs($currentBalance), 2) . " درهم</span>";
                            } catch (PDOException $e) {
                                $currentBalance = getCurrentBalance();
                                $balanceColor = $currentBalance < 0 ? "#dc3545" : "#28a745";
                                $signPrefix = $currentBalance < 0 ? "-" : "+";
                                echo "<span style='color: $balanceColor; font-weight: 700;'>$signPrefix" . number_format(abs($currentBalance), 2) . " درهم</span>";
                            }
                        ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Transactions Table -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-exchange-alt me-2"></i>
                    آخر المعاملات المالية
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="input-group">
                                <input type="text" id="searchInput" class="form-control" placeholder="بحث...">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-9 text-start">
                            <div class="btn-group me-2" role="group">
                                <button type="button" class="btn btn-outline-primary filter-btn" data-filter="all">الكل</button>
                                <button type="button" class="btn btn-outline-success filter-btn" data-filter="income">المداخيل</button>
                                <button type="button" class="btn btn-outline-danger filter-btn" data-filter="expense">المصاريف</button>
                            </div>
                            <select class="form-select d-inline-block me-2" style="width: auto;">
                                <option selected>عرض 10 مداخيل</option>
                                <option>عرض 25 مدخل</option>
                                <option>عرض 50 مدخل</option>
                                <option>عرض 100 مدخل</option>
                                <option>عرض الكل</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="transactionsTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>بيان العملية</th>
                                    <th>نوع العملية</th>
                                    <th>المبلغ بالدرهم</th>
                                    <th>التاريخ</th>
                                    <th>الحساب</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $transactions = getAllTransactions();
                                foreach ($transactions as $transaction) {
                                    // Determine CSS class for amount display
                                    $amountClass = $transaction['transaction_type'] === 'دخل' ? 'positive-amount' : 'negative-amount';
                                    $amount = number_format((float)$transaction['amount'], 2);
                                    
                                    // Add plus/minus sign and style based on transaction type
                                    $formattedAmount = $transaction['transaction_type'] === 'دخل' 
                                        ? "<span class='positive-amount'>+" . $amount . " درهم</span>"
                                        : "<span class='negative-amount'>-" . $amount . " درهم</span>";
                                    
                                    // Determine transaction ID and type for delete action
                                    $id = $transaction['id'];
                                    $type = $transaction['transaction_type'] === 'دخل' ? 'income' : 'expense';
                                    
                                    // Add colored label to description
                                    $label = $transaction['transaction_type'] === 'دخل' 
                                        ? '<span style="color: #28a745;"> (مداخيل الجمعية)</span>'
                                        : '<span style="color: #dc3545;"> (مصاريف الجمعية)</span>';
                                    $description = htmlspecialchars($transaction['description']) . $label;
                                    
                                    echo "<tr>";
                                    echo "<td>" . $description . "</td>";
                                    echo "<td>" . htmlspecialchars($transaction['type']) . "</td>";
                                    echo "<td>" . $formattedAmount . "</td>";
                                    echo "<td>" . date('Y-m-d', strtotime($transaction['date'])) . "</td>";
                                    echo "<td>" . htmlspecialchars($transaction['account']) . "</td>";
                                    echo "<td>" . htmlspecialchars($transaction['election_period']) . "</td>";
                                    echo "<td class='text-center'>";
                                    echo "<div class='table-actions'>";
                                    echo "<button class='btn btn-sm btn-info view-btn' data-bs-toggle='modal' data-bs-target='#viewTransactionModal'";
                                    echo " data-id='" . $id . "' data-type='" . $type . "'>";
                                    echo "<i class='fas fa-eye'></i>";
                                    echo "</button>";
                                    echo "<button class='btn btn-sm btn-danger delete-btn'";
                                    echo " data-id='" . $id . "' data-type='" . $type . "'>";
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
        </div>
    </div>

               <!-- مخططات المقارنة - قسم جديد -->
               <div class="card mt-4" id="comparisonChartsSection">
                <div class="card-header d-flex justify-content-between align-items-center" id="comparisonChartsHeader">
                    <div>
                        <i class="fas fa-chart-bar me-2"></i>
                        مخططات المقارنة (المداخيل والمصاريف)
                    </div>
                    <button type="button" class="btn btn-sm btn-link" id="toggleComparisonCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="comparisonChartsBody">
                    <div class="row">
                        <!-- مخطط شريطي أفقي (مقارنة المداخيل والمصاريف) -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-secondary text-white">
                                    مقارنة بين مجموع المداخيل والمصاريف
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="incomeExpenseBarChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط دائري (نسب المداخيل والمصاريف) -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-warning text-dark">
                                    نسبة المداخيل مقابل المصاريف
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="incomeExpensePieChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط جدول حراري (الفروقات بين الحسابات) -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-danger text-white">
                                    الفروقات بين الحسابات (بنكي وصندوق)
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="accountBalanceHeatmap"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- View Transaction Modal -->
<div class="modal fade" id="viewTransactionModal" tabindex="-1" aria-labelledby="viewTransactionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewTransactionModalLabel">تفاصيل المعاملة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>بيان العملية:</strong>
                            <p id="viewDescription"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>نوع العملية:</strong>
                            <p id="viewType"></p>
                        </div>
                    </div>
                    <div class="row" id="invoiceRow" style="display:none;">
                        <div class="col-md-12 mb-3">
                            <strong>رقم الفاتورة:</strong>
                            <p id="viewInvoice"></p>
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
                            <p id="viewPeriod"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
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
                <form id="pdfExportForm" method="post" target="_blank" action="treasury_pdf_export.php">
                    <div class="mb-3">
                        <label for="pdfAccountType" class="form-label">نوع الحساب:</label>
                        <select class="form-select" id="pdfAccountType" name="accountType">
                            <option value="all" selected>جميع الحسابات</option>
                            <option value="الحساب البنكي">الحساب البنكي</option>
                            <option value="صندوق الجمعية">صندوق الجمعية</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pdfElectionPeriod" class="form-label">الفترة الانتدابية:</label>
                        <select class="form-select" id="pdfElectionPeriod" name="electionPeriod">
                            <option value="all" selected>جميع الفترات الانتدابية</option>
                            <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pdfTransactionType" class="form-label">نوع المعاملة:</label>
                        <select class="form-select" id="pdfTransactionType" name="transactionType">
                            <option value="all" selected>جميع المعاملات</option>
                            <option value="دخل">المداخيل</option>
                            <option value="مصروف">المصاريف</option>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="pdfStartDate" class="form-label">تاريخ المعاملة من:</label>
                            <input type="date" class="form-control" id="pdfStartDate" name="startDate">
                        </div>
                        <div class="col-md-6">
                            <label for="pdfEndDate" class="form-label">إلى:</label>
                            <input type="date" class="form-control" id="pdfEndDate" name="endDate">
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <!-- إضافة مكتبات JavaScript -->
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    
    <!-- إضافة المخططات البيانية للمداخيل -->
    <script src="income_charts.js"></script>
    
    <!-- إضافة المخططات البيانية للمقارنة -->
    <script src="comparison_charts.js"></script>
    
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
            // حالة ظهور مخططات المقارنة
            let comparisonChartsVisible = true;
            
            // التحكم في ظهور/إخفاء مخططات المقارنة
            function toggleComparisonChartsBody() {
                // عكس حالة الرؤية
                comparisonChartsVisible = !comparisonChartsVisible;
                
                // تطبيق التأثير الحركي للطي/الفتح
                $('#comparisonChartsBody').slideToggle(400);
                
                // تحديث أيقونة الزر فوراً
                if (comparisonChartsVisible) {
                    $('#toggleComparisonCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                } else {
                    $('#toggleComparisonCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
            }
            
            // إضافة وظيفة طي وفتح قسم مخططات المقارنة
            $('#toggleComparisonCharts').on('click', function(e) {
                e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
                toggleComparisonChartsBody();
            });
            
            // عند النقر على الهيدر فقط (وليس على الزر)
            $('#comparisonChartsHeader').on('click', function(e) {
                // تأكد من أن النقر ليس على الزر نفسه
                if (!$(e.target).closest('#toggleComparisonCharts').length) {
                    toggleComparisonChartsBody();
                }
            }); 
        });
        
        // إضافة مستمع حدث للنقر على عنوان النظام لفتح نافذة نبذة عن النظام
        document.getElementById('systemTitle').addEventListener('click', function() {
            var aboutSystemModal = new bootstrap.Modal(document.getElementById('aboutSystemModal'));
            aboutSystemModal.show();
        });
        
        $(document).ready(function() {
            // Initialize DataTable with search
            var table = $('#transactionsTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
                    "emptyTable": "لا توجد بيانات متاحة في الجدول",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ معاملات",
                    "infoEmpty": "عرض 0 إلى 0 من 0 معاملات",
                    "infoFiltered": "(تمت تصفيته من _MAX_ معاملات إجمالية)",
                    "lengthMenu": "عرض _MENU_ معاملات",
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
                "order": [[3, 'desc']], // Sort by date column in descending order
                "dom": 'lrtip', // Remove default search box
            });
            
            // تنفيذ البحث في الجدول باستخدام حقل البحث المخصص
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });
            
            // تنفيذ التصفية حسب نوع المعاملة
            $('.filter-btn').on('click', function() {
                const filterValue = $(this).data('filter');
                
                // تحديث التصميم لأزرار التصفية
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                
                // تطبيق التصفية على العمود الأول (بيان العملية)
                if (filterValue === 'all') {
                    table.column(0).search('').draw(); // مسح الفلتر عن العمود الأول
                } else if (filterValue === 'income') {
                    table.column(0).search('\(مداخيل الجمعية\)').draw(); // البحث عن (مداخيل الجمعية)
                } else if (filterValue === 'expense') {
                    table.column(0).search('\(مصاريف الجمعية\)').draw(); // البحث عن (مصاريف الجمعية)
                }
            });
            
            // ربط القائمة المنسدلة لعدد العناصر المعروضة بخاصية page length
            $('.form-select').on('change', function() {
                const value = $(this).val();
                let length = 10; // القيمة الافتراضية
                
                if (value.includes('25')) {
                    length = 25;
                } else if (value.includes('50')) {
                    length = 50;
                } else if (value.includes('100')) {
                    length = 100;
                } else if (value.includes('الكل')) {
                    length = -1; // عرض كل الصفوف
                }
                
                table.page.len(length).draw();
            });

            // Handle view button clicks
            $(document).on('click', '.view-btn', function() {
                const transactionId = $(this).data('id');
                const transactionType = $(this).data('type');
                
                // Load transaction details via AJAX
                $.ajax({
                    url: transactionType === 'income' ? 'income_handler.php' : 'expense_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        incomeId: transactionType === 'income' ? transactionId : null,
                        expenseId: transactionType === 'expense' ? transactionId : null
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const data = response.data;
                            
                            // Update modal title based on transaction type
                            $('#viewTransactionModalLabel').text(
                                transactionType === 'income' ? 'تفاصيل مدخول' : 'تفاصيل مصروف'
                            );
                            
                            // Add colored label to description
                            const label = transactionType === 'income'
                                ? '<span style="color: #28a745;"> (مداخيل الجمعية)</span>'
                                : '<span style="color: #dc3545;"> (مصاريف الجمعية)</span>';
                            
                            // Populate the view modal
                            $('#viewDescription').html(data.description + label);
                            $('#viewType').text(transactionType === 'income' ? data.income_type : data.expense_type);
                            
                            // Format amount with class
                            const amountClass = transactionType === 'income' ? 'positive-amount' : 'negative-amount';
                            const amount = parseFloat(data.amount).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            $('#viewAmount').html(`<span class="${amountClass}">${amount} درهم</span>`);
                            
                            $('#viewDate').text(data.date);
                            $('#viewAccount').text(data.account);
                            $('#viewPeriod').text(transactionType === 'income' ? data.election_period : data.period_display);
                            
                            // Show additional fields for expenses
                            if (transactionType === 'expense') {
                                $('#invoiceRow').show();
                                $('#viewInvoice').text(data.invoice_number);
                            } else {
                                $('#invoiceRow').hide();
                            }
                        } else {
                            // استخدام Swal لعرض رسالة الخطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء تحميل البيانات: ' + response.message
                            });
                        }
                    },
                    error: function() {
                        // استخدام Swal لعرض رسالة الخطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء الاتصال بالخادم'
                        });
                    }
                });
            });

            // Handle delete button clicks
            $(document).on('click', '.delete-btn', function() {
                const transactionId = $(this).data('id');
                const transactionType = $(this).data('type');
                
                // استخدام Swal للتأكيد قبل الحذف
                Swal.fire({
                    title: 'تأكيد الحذف',
                    text: "هل أنت متأكد من رغبتك في حذف هذه المعاملة؟",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، قم بالحذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // استدعاء دالة الحذف إذا تم التأكيد
                        deleteTransaction(transactionId, transactionType);
                    }
                });
            });
            
            // Function to handle the actual deletion after confirmation
            function deleteTransaction(transactionId, transactionType) {
                // Send AJAX request to delete transaction
                $.ajax({
                    url: transactionType === 'income' ? 'income_handler.php' : 'expense_handler.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        incomeId: transactionType === 'income' ? transactionId : null,
                        expenseId: transactionType === 'expense' ? transactionId : null
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Remove row from table
                            const row = $('.delete-btn[data-id="' + transactionId + '"][data-type="' + transactionType + '"]').closest('tr');
                            $('#transactionsTable').DataTable().row(row).remove().draw();
                            
                            // Update financial summaries
                            updateFinancialSummaries();
                            
                            // استخدام Swal لعرض رسالة النجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحذف',
                                text: 'تم حذف المعاملة بنجاح'
                            });
                        } else {
                            // استخدام Swal لعرض رسالة الخطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'حدث خطأ أثناء حذف المعاملة: ' + response.message
                            });
                        }
                    },
                    error: function() {
                        // استخدام Swal لعرض رسالة الخطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء الاتصال بالخادم'
                        });
                    }
                });
            }

            // Function to update all financial summaries
            function updateFinancialSummaries() {
                const associationId = <?php echo isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0; ?>;
                
                // Update total expenses
                $.ajax({
                    url: 'treasury_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getTotalExpenses',
                        association_id: associationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Update expenses display
                            const formattedAmount = parseFloat(response.total).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            $('.expenses-box .amount').html(formattedAmount + ' درهم');
                        }
                    }
                });
                
                // Update total income
                $.ajax({
                    url: 'treasury_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getTotalIncome',
                        association_id: associationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Update income display
                            const formattedAmount = parseFloat(response.total).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            $('.income-box .amount').html(formattedAmount + ' درهم');
                        }
                    }
                });
                
                // Update bank account
                $.ajax({
                    url: 'treasury_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getAccountBalance',
                        account_type: 'الحساب البنكي',
                        association_id: associationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Update bank account display
                            const balance = parseFloat(response.balance);
                            const formattedAmount = balance.toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            
                            // Apply color based on balance value
                            const balanceColor = balance < 0 ? "#dc3545" : "#28a745";
                            const signPrefix = balance < 0 ? "-" : "+";
                            $('.bank-box .amount').html('<span style="color: ' + balanceColor + '; font-weight: 700;">' + signPrefix + Math.abs(balance).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) + ' درهم</span>');
                        }
                    }
                });
                
                // Update cash box
                $.ajax({
                    url: 'treasury_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getAccountBalance',
                        account_type: 'صندوق الجمعية',
                        association_id: associationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Update cash box display
                            const balance = parseFloat(response.balance);
                            const formattedAmount = balance.toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            
                            // Apply color based on balance value
                            const balanceColor = balance < 0 ? "#dc3545" : "#28a745";
                            const signPrefix = balance < 0 ? "-" : "+";
                            $('.cash-box .amount').html('<span style="color: ' + balanceColor + '; font-weight: 700;">' + signPrefix + Math.abs(balance).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) + ' درهم</span>');
                        }
                    }
                });
                
                // Update current balance
                $.ajax({
                    url: 'treasury_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getCurrentBalance',
                        association_id: associationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Update balance display
                            const balance = parseFloat(response.balance);
                            const formattedAmount = balance.toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            
                            // Apply color based on balance value
                            const balanceColor = balance < 0 ? "#dc3545" : "#28a745";
                            const signPrefix = balance < 0 ? "-" : "+";
                            $('.balance-box .amount').html('<span style="color: ' + balanceColor + '; font-weight: 700;">' + signPrefix + Math.abs(balance).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) + ' درهم</span>');
                        }
                    }
                });
            }

            // Export to Excel
            $('#exportExcel').click(function() {
                // Create a new workbook
                const wb = XLSX.utils.book_new();
                
                // Convert table to worksheet
                const table = document.getElementById('transactionsTable');
                const ws = XLSX.utils.table_to_sheet(table, {raw: true});
                
                // Add the worksheet to the workbook
                XLSX.utils.book_append_sheet(wb, ws, 'المعاملات المالية');
                
                // Generate Excel file and trigger download
                XLSX.writeFile(wb, 'الرصيد_العام.xlsx');
                
                // استخدام Swal لعرض رسالة نجاح التصدير
                Swal.fire({
                    icon: 'success',
                    title: 'تم التصدير',
                    text: 'تم تصدير البيانات بنجاح إلى ملف Excel',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
            
            // تحميل الفترات الانتدابية عند فتح النافذة المنبثقة
            $('#exportPdf').on('click', function() {
                // إرسال طلب AJAX لجلب الفترات الانتدابية
                $.ajax({
                    url: 'treasury_balance.php',
                    type: 'POST',
                    data: {
                        action: 'getElectionPeriods'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // تفريغ القائمة المنسدلة وإضافة الخيار الافتراضي
                            $('#pdfElectionPeriod').empty().append('<option value="all" selected>جميع الفترات الانتدابية</option>');
                            
                            // إضافة الفترات الانتدابية إلى القائمة المنسدلة
                            $.each(response.data, function(index, period) {
                                $('#pdfElectionPeriod').append('<option value="' + period.id + '">' + period.period_display + '</option>');
                            });
                        } else {
                            console.error('فشل تحميل الفترات الانتدابية');
                        }
                    },
                    error: function() {
                        console.error('خطأ في الاتصال بالخادم');
                    }
                });
            });
            
            // معالجة النقر على زر تحميل PDF
            $('#generatePdf').on('click', function() {
                // إرسال نموذج التصدير
                $('#pdfExportForm').submit();
                
                // إغلاق النافذة المنبثقة بعد التقديم
                $('#pdfExportModal').modal('hide');
                
                // إظهار رسالة نجاح
                Swal.fire({
                    icon: 'success',
                    title: 'جاري التحميل',
                    text: 'سيتم تحميل ملف PDF للرصيد العام حسب المعايير المختارة',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        });
    </script>
</body>
</html> 