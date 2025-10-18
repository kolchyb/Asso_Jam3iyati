<?php
// بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التأكد من تسجيل دخول المستخدم
if (!isLoggedIn()) {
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
        case 'getOfficesByProfession':
            getOfficesByProfession();
            break;
        case 'getOfficesByEducation':
            getOfficesByEducation();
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
 * دالة للحصول على عدد أعضاء المكتب حسب المهنة
 */
function getOfficesByProfession() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد أعضاء المكتب لكل مهنة
        $sql = "SELECT 
                    profession, 
                    COUNT(*) as count 
                FROM offices 
                WHERE association_id = :association_id 
                GROUP BY profession 
                ORDER BY count DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $officesByProfession = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $officesByProfession]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد أعضاء المكتب حسب المستوى الدراسي
 */
function getOfficesByEducation() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد أعضاء المكتب لكل مستوى دراسي
        $sql = "SELECT 
                    education_level, 
                    COUNT(*) as count 
                FROM offices 
                WHERE association_id = :association_id 
                GROUP BY education_level 
                ORDER BY FIELD(education_level, 'ابتدائي', 'اعدادي', 'ثانوي', 'جامعي', 'بدون')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $officesByEducation = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $officesByEducation]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} 