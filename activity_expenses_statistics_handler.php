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
        case 'getExpensesByActivity':
            getExpensesByActivity();
            break;
        case 'getActivitiesExpensesPercentage':
            getActivitiesExpensesPercentage();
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
                    SUM(total_price) as total_amount 
                FROM activity_expenses 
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
 * دالة للحصول على المصاريف حسب أنشطة الجمعية
 */
function getExpensesByActivity() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي المصاريف لكل نشاط
        $sql = "SELECT 
                    a.activity_name, 
                    SUM(e.total_price) as total_amount 
                FROM activity_expenses e
                JOIN activities_list a ON e.activity_id = a.activity_id
                WHERE e.association_id = :association_id 
                GROUP BY e.activity_id, a.activity_name 
                ORDER BY total_amount DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $expensesByActivity = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $expensesByActivity]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على نسبة مصاريف كل نشاط من إجمالي المصاريف
 */
function getActivitiesExpensesPercentage() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي المصاريف لكل نشاط ونسبته المئوية
        $sql = "SELECT 
                    a.activity_name,
                    SUM(e.total_price) as total_amount,
                    (SUM(e.total_price) / (
                        SELECT SUM(total_price) 
                        FROM activity_expenses 
                        WHERE association_id = :association_id
                    )) * 100 as percentage
                FROM activity_expenses e
                JOIN activities_list a ON e.activity_id = a.activity_id
                WHERE e.association_id = :association_id 
                GROUP BY e.activity_id, a.activity_name
                ORDER BY total_amount DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $activitiesPercentage = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $activitiesPercentage]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}