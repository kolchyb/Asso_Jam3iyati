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
        case 'getActivityIncomeByType':
            getActivityIncomeByType();
            break;
        case 'getActivityIncomeByActivity':
            getActivityIncomeByActivity();
            break;
        case 'getActivityIncomePercentage':
            getActivityIncomePercentage();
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
 * دالة للحصول على نسبة مداخيل الأنشطة حسب أنواعها
 */
function getActivityIncomeByType() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي مداخيل الأنشطة لكل نوع
        $sql = "SELECT 
                    ai.income_type, 
                    SUM(ai.quantity * ai.unit_price) as total_amount 
                FROM activity_income ai
                JOIN activities_list al ON ai.activity_id = al.activity_id
                WHERE al.association_id = :association_id 
                GROUP BY ai.income_type 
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
 * دالة للحصول على مداخيل حسب اسم النشاط
 */
function getActivityIncomeByActivity() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي مداخيل كل نشاط
        $sql = "SELECT 
                    al.activity_name, 
                    SUM(ai.quantity * ai.unit_price) as total_amount 
                FROM activity_income ai
                JOIN activities_list al ON ai.activity_id = al.activity_id
                WHERE al.association_id = :association_id 
                GROUP BY al.activity_id, al.activity_name 
                ORDER BY total_amount DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $incomesByActivity = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $incomesByActivity]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على نسبة كل نشاط من إجمالي مداخيل الأنشطة
 */
function getActivityIncomePercentage() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي مداخيل كل نشاط مع النسبة المئوية
        $sql = "SELECT 
                    al.activity_name, 
                    SUM(ai.quantity * ai.unit_price) as total_amount
                FROM activity_income ai
                JOIN activities_list al ON ai.activity_id = al.activity_id
                WHERE al.association_id = :association_id 
                GROUP BY al.activity_id, al.activity_name 
                ORDER BY total_amount DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $incomesByActivity = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $incomesByActivity]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}