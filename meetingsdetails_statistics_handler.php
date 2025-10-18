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
        case 'getMeetingTypeStats':
            getMeetingTypeStats();
            break;
        case 'getMeetingCountByType':
            getMeetingCountByType();
            break;
        case 'getTargetGroupStats':
            getTargetGroupStats();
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
 * دالة للحصول على نسبة كل نوع اجتماع من إجمالي الاجتماعات
 */
function getMeetingTypeStats() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الاجتماعات لكل نوع
        $sql = "SELECT 
                    md.meeting_type, 
                    COUNT(*) as meeting_count 
                FROM meeting_details md
                JOIN meetings m ON md.meeting_id = m.id 
                WHERE m.association_id = :association_id 
                GROUP BY md.meeting_type 
                ORDER BY meeting_count DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $meetingTypeStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $meetingTypeStats]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد الاجتماعات حسب كل نوع
 */
function getMeetingCountByType() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الاجتماعات لكل نوع
        $sql = "SELECT 
                    md.meeting_type, 
                    COUNT(*) as meeting_count 
                FROM meeting_details md
                JOIN meetings m ON md.meeting_id = m.id 
                WHERE m.association_id = :association_id 
                GROUP BY md.meeting_type 
                ORDER BY md.meeting_type ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $meetingCountByType = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تنظيم البيانات حسب أنواع الاجتماعات
        $typeLabels = [];
        $meetingCounts = [];
        
        foreach ($meetingCountByType as $row) {
            $typeLabels[] = $row['meeting_type'];
            $meetingCounts[] = (int)$row['meeting_count'];
        }
        
        // إعداد البيانات للمخطط
        $chartData = [
            'labels' => $typeLabels,
            'counts' => $meetingCounts
        ];
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $chartData]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على نسبة كل فئة مستهدفة من اجمالي الاجتماعات
 */
function getTargetGroupStats() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الاجتماعات لكل فئة مستهدفة
        $sql = "SELECT 
                    md.target_group, 
                    COUNT(*) as group_count 
                FROM meeting_details md
                JOIN meetings m ON md.meeting_id = m.id 
                WHERE m.association_id = :association_id 
                GROUP BY md.target_group 
                ORDER BY group_count DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $targetGroupStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $targetGroupStats]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}