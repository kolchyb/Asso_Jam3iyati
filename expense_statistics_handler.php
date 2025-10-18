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
        case 'getExpensesByType':
            getExpensesByType();
            break;
        case 'getExpensesByMonth':
            getExpensesByMonth();
            break;
        case 'getExpensesByAccount':
            getExpensesByAccount();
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
 * دالة للحصول على نسبة المصاريف حسب أنواعها
 */
function getExpensesByType() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي المصاريف لكل نوع
        $sql = "SELECT 
                    expense_type, 
                    SUM(amount) as total_amount 
                FROM expenses 
                WHERE association_id = :association_id 
                GROUP BY expense_type 
                ORDER BY total_amount DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $expensesByType = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $expensesByType]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على المصاريف حسب الأشهر
 */
function getExpensesByMonth() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي المصاريف لكل شهر
        $sql = "SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month_year,
                    DATE_FORMAT(date, '%Y') as year,
                    DATE_FORMAT(date, '%m') as month,
                    SUM(amount) as total_amount 
                FROM expenses 
                WHERE association_id = :association_id 
                GROUP BY DATE_FORMAT(date, '%Y-%m')
                ORDER BY DATE_FORMAT(date, '%Y-%m') ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $expensesByMonth = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحويل أسماء الأشهر إلى العربية
        $arabic_months = [
            '01' => 'يناير',
            '02' => 'فبراير',
            '03' => 'مارس',
            '04' => 'أبريل',
            '05' => 'مايو',
            '06' => 'يونيو',
            '07' => 'يوليو',
            '08' => 'أغسطس',
            '09' => 'سبتمبر',
            '10' => 'أكتوبر',
            '11' => 'نوفمبر',
            '12' => 'ديسمبر'
        ];
        
        // تنظيم البيانات حسب الأشهر
        $monthLabels = [];
        $expenseAmounts = [];
        
        foreach ($expensesByMonth as $row) {
            // تحويل رقم الشهر إلى اسم الشهر بالعربية
            $month_name = $arabic_months[$row['month']];
            $year = $row['year'];
            $monthLabels[] = $month_name . ' ' . $year;
            $expenseAmounts[] = (float)$row['total_amount'];
        }
        
        // إعداد البيانات للمخطط
        $chartData = [
            'labels' => $monthLabels,
            'amounts' => $expenseAmounts
        ];
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $chartData]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على مبلغ المصاريف حسب نوع الحساب
 */
function getExpensesByAccount() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي المصاريف لكل نوع حساب
        $sql = "SELECT 
                    account, 
                    SUM(amount) as total_amount 
                FROM expenses 
                WHERE association_id = :association_id 
                GROUP BY account 
                ORDER BY account ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $expensesByAccount = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $expensesByAccount]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} 