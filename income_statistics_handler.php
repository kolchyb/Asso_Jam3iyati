<?php
// بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التأكد من تسجيل دخول المستخدم
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'غير مصرح بالوصول']);
    exit();
}

// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

// الاستجابة للطلبات
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    switch ($action) {
        case 'getIncomesByType':
            getIncomesByType();
            break;
        case 'getIncomesByMonth':
            getIncomesByMonth();
            break;
        case 'getIncomesByAccount':
            getIncomesByAccount();
            break;
        default:
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'إجراء غير صالح']);
            break;
    }
} else {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'طلب غير صالح']);
}

/**
 * دالة للحصول على نسبة المداخيل حسب أنواعها
 */
function getIncomesByType() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي المداخيل لكل نوع
        $sql = "SELECT 
                    income_type, 
                    SUM(amount) as total_amount 
                FROM incomes 
                WHERE association_id = :association_id 
                GROUP BY income_type 
                ORDER BY total_amount DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $incomesByType = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $incomesByType]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على المداخيل حسب الأشهر
 */
function getIncomesByMonth() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي المداخيل لكل شهر
        $sql = "SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month_year,
                    DATE_FORMAT(date, '%M %Y') as month_year_display,
                    SUM(amount) as total_amount 
                FROM incomes 
                WHERE association_id = :association_id 
                GROUP BY DATE_FORMAT(date, '%Y-%m')
                ORDER BY DATE_FORMAT(date, '%Y-%m') ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $incomesByMonth = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تنظيم البيانات حسب الأشهر
        $monthLabels = [];
        $incomeAmounts = [];
        
        foreach ($incomesByMonth as $row) {
            $monthLabels[] = $row['month_year_display'];
            $incomeAmounts[] = (float)$row['total_amount'];
        }
        
        // إعداد البيانات للمخطط
        $chartData = [
            'labels' => $monthLabels,
            'amounts' => $incomeAmounts
        ];
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $chartData]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على مبلغ المداخيل حسب نوع الحساب
 */
function getIncomesByAccount() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي المداخيل لكل نوع حساب
        $sql = "SELECT 
                    account, 
                    SUM(amount) as total_amount 
                FROM incomes 
                WHERE association_id = :association_id 
                GROUP BY account 
                ORDER BY account ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $incomesByAccount = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $incomesByAccount]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} 