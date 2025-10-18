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
        case 'getRequestsByStatus':
            getRequestsByStatus();
            break;
        case 'getRequestsByPeriod':
            getRequestsByPeriod();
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
 * دالة للحصول على عدد طلبات الانخراط حسب حالة الطلب
 */
function getRequestsByStatus() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الطلبات لكل حالة
        $sql = "SELECT 
                    CASE 
                        WHEN request_status = 'accepted' THEN 'مقبول'
                        WHEN request_status = 'rejected' THEN 'غير مقبول'
                        WHEN request_status = 'pending' THEN 'في طور المعالجة'
                        WHEN request_status = 'restricted' THEN 'مقيد'
                        ELSE request_status
                    END as request_status,
                    COUNT(*) as count 
                FROM membership_requests 
                WHERE association_id = :association_id 
                GROUP BY request_status 
                ORDER BY 
                    CASE 
                        WHEN request_status = 'accepted' THEN 1
                        WHEN request_status = 'rejected' THEN 2
                        WHEN request_status = 'restricted' THEN 3
                        WHEN request_status = 'pending' THEN 4
                        ELSE 5
                    END";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $requestsByStatus = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $requestsByStatus]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد طلبات الانخراط حسب الفترات الانتدابية
 */
function getRequestsByPeriod() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الطلبات لكل فترة انتدابية
        $sql = "SELECT 
                    ep.period_name, 
                    COUNT(mr.id) as count 
                FROM membership_requests mr
                JOIN election_periods ep ON mr.election_period_id = ep.id
                WHERE mr.association_id = :association_id 
                GROUP BY mr.election_period_id, ep.period_name
                ORDER BY ep.start_date ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $requestsByPeriod = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $requestsByPeriod]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}