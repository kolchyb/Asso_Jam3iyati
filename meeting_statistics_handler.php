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
        case 'getMeetingsAttendance':
            getMeetingsAttendance();
            break;
        case 'getAttendanceDistribution':
            getAttendanceDistribution();
            break;
        case 'getMeetingsByPeriod':
            getMeetingsByPeriod();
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
 * دالة للحصول على بيانات حضور الاجتماعات الأكثر حضوراً
 */
function getMeetingsAttendance() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على الاجتماعات الأكثر حضوراً (أعلى 5 اجتماعات)
        $sql = "SELECT id, title, attendees_count 
                FROM meetings 
                WHERE association_id = :association_id 
                ORDER BY attendees_count DESC 
                LIMIT 5";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $meetings = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $meetings]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على بيانات توزيع الحضور والغياب
 */
function getAttendanceDistribution() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام لحساب إجمالي الحضور والغياب
        $sql = "SELECT 
                SUM(attendees_count) as total_attendees, 
                SUM(absentees_count) as total_absentees 
                FROM meetings 
                WHERE association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // تحضير البيانات للإرجاع
        $data = [
            'totalAttendees' => (int)$result['total_attendees'],
            'totalAbsentees' => (int)$result['total_absentees']
        ];
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $data]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد الاجتماعات حسب الفترات الانتدابية
 */
function getMeetingsByPeriod() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الاجتماعات لكل فترة انتدابية
        $sql = "SELECT period_display, COUNT(*) as meeting_count 
                FROM meetings 
                WHERE association_id = :association_id 
                GROUP BY period_display 
                ORDER BY MIN(meeting_date) DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $meetingsByPeriod = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحضير البيانات للإرجاع
        $data = [];
        foreach ($meetingsByPeriod as $row) {
            $data[$row['period_display']] = (int)$row['meeting_count'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $data]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} 