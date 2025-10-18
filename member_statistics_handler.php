<?php
// بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التأكد من تسجيل دخول المستخدم
if (!isset($_SESSION['user_id'])) {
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
        case 'getMembersByStatus':
            getMembersByStatus();
            break;
        case 'getFeesByPeriod':
            getFeesByPeriod();
            break;
        case 'getMembersByPeriod':
            getMembersByPeriod();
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
 * دالة للحصول على عدد المنخرطين حسب حالة الانخراط
 */
function getMembersByStatus() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد المنخرطين لكل حالة انخراط
        $sql = "SELECT 
                    membership_status, 
                    COUNT(*) as count 
                FROM members 
                WHERE association_id = :association_id 
                GROUP BY membership_status 
                ORDER BY membership_status ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $membersByStatus = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحويل قيم العدد إلى أعداد صحيحة
        foreach ($membersByStatus as &$item) {
            $item['count'] = (int)$item['count'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $membersByStatus]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على مجموع الانخراطات حسب الفترات الانتدابية
 */
function getFeesByPeriod() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على مجموع رسوم الانخراط لكل فترة انتدابية
        $sql = "SELECT 
                    period_display, 
                    SUM(membership_fee) as total_fees 
                FROM members 
                WHERE association_id = :association_id 
                GROUP BY period_display 
                ORDER BY period_display ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $feesByPeriod = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تنظيم البيانات حسب الفترات
        $periodLabels = [];
        $feeAmounts = [];
        
        foreach ($feesByPeriod as $row) {
            $periodLabels[] = $row['period_display'];
            $feeAmounts[] = (int)$row['total_fees'];
        }
        
        // إعداد البيانات للمخطط
        $chartData = [
            'labels' => $periodLabels,
            'amounts' => $feeAmounts
        ];
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $chartData]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد المنخرطين حسب الفترات الانتدابية
 */
function getMembersByPeriod() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد المنخرطين لكل فترة انتدابية
        $sql = "SELECT 
                    period_display, 
                    COUNT(*) as count 
                FROM members 
                WHERE association_id = :association_id 
                GROUP BY period_display 
                ORDER BY period_display ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $membersByPeriod = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحويل قيم العدد إلى أعداد صحيحة
        foreach ($membersByPeriod as &$item) {
            $item['count'] = (int)$item['count'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $membersByPeriod]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}