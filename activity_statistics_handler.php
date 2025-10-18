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
        case 'getActivityFieldsAttendance':
            getActivityFieldsAttendance();
            break;
        case 'getActivitiesByMonth':
            getActivitiesByMonth();
            break;
        case 'getActivitiesByField':
            getActivitiesByField();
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
 * دالة للحصول على بيانات مجالات الأنشطة وعدد الحضور
 */
function getActivityFieldsAttendance() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على إجمالي الحضور لكل مجال نشاط
        $sql = "SELECT activity_field, SUM(attendance_count) as total_attendance 
                FROM activities_list 
                WHERE association_id = :association_id 
                GROUP BY activity_field 
                ORDER BY total_attendance DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $activityFields = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $activityFields]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد الأنشطة حسب الأشهر
 */
function getActivitiesByMonth() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الأنشطة لكل شهر
        $sql = "SELECT 
                    DATE_FORMAT(activity_date, '%Y-%m') as month_year,
                    DATE_FORMAT(activity_date, '%M %Y') as month_year_display,
                    COUNT(*) as activity_count 
                FROM activities_list 
                WHERE association_id = :association_id 
                GROUP BY DATE_FORMAT(activity_date, '%Y-%m')
                ORDER BY DATE_FORMAT(activity_date, '%Y-%m') ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $activitiesByMonth = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تنظيم البيانات حسب الأشهر
        $monthLabels = [];
        $activityCounts = [];
        
        foreach ($activitiesByMonth as $row) {
            $monthLabels[] = $row['month_year_display'];
            $activityCounts[] = (int)$row['activity_count'];
        }
        
        // إعداد البيانات للمخطط
        $chartData = [
            'labels' => $monthLabels,
            'counts' => $activityCounts
        ];
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $chartData]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على توزيع الأنشطة حسب المجالات
 */
function getActivitiesByField() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الأنشطة لكل مجال
        $sql = "SELECT 
                    activity_field, 
                    COUNT(*) as activity_count 
                FROM activities_list 
                WHERE association_id = :association_id 
                GROUP BY activity_field 
                ORDER BY activity_count DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $activitiesByField = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $activitiesByField]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} 