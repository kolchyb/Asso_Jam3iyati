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
        case 'getMembershipFormsByGender':
            getMembershipFormsByGender();
            break;
        case 'getMembershipFormsByStatus':
            getMembershipFormsByStatus();
            break;
        case 'getMembershipFormsByMonth':
            getMembershipFormsByMonth();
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
 * دالة للحصول على عدد استمارات الانخراط حسب الجنس
 */
function getMembershipFormsByGender() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الاستمارات لكل جنس
        $sql = "SELECT 
                    gender, 
                    COUNT(*) as count 
                FROM membership_forms 
                WHERE association_id = :association_id 
                GROUP BY gender 
                ORDER BY gender ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $membershipFormsByGender = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحويل قيم العدد إلى أعداد صحيحة
        foreach ($membershipFormsByGender as &$item) {
            $item['count'] = (int)$item['count'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $membershipFormsByGender]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد استمارات الانخراط حسب حالة الطلب
 */
function getMembershipFormsByStatus() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد الاستمارات لكل حالة
        $sql = "SELECT 
                    status, 
                    COUNT(*) as count 
                FROM membership_forms 
                WHERE association_id = :association_id 
                GROUP BY status 
                ORDER BY count DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $membershipFormsByStatus = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحويل قيم العدد إلى أعداد صحيحة
        foreach ($membershipFormsByStatus as &$item) {
            $item['count'] = (int)$item['count'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $membershipFormsByStatus]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد استمارات الانخراط حسب أشهر التقديم
 * ستعرض آخر 10 أشهر
 */
function getMembershipFormsByMonth() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // أسماء الأشهر بالعربية
        $arabicMonths = [
            1 => 'يناير',
            2 => 'فبراير',
            3 => 'مارس',
            4 => 'أبريل',
            5 => 'مايو',
            6 => 'يونيو',
            7 => 'يوليو',
            8 => 'أغسطس',
            9 => 'سبتمبر',
            10 => 'أكتوبر',
            11 => 'نوفمبر',
            12 => 'ديسمبر'
        ];
        
        // تحضير الاستعلام للحصول على عدد الاستمارات لكل شهر (آخر 10 أشهر)
        $sql = "SELECT 
                    YEAR(submission_date) as year,
                    MONTH(submission_date) as month,
                    COUNT(*) as count 
                FROM membership_forms 
                WHERE association_id = :association_id 
                AND submission_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 10 MONTH)
                GROUP BY YEAR(submission_date), MONTH(submission_date)
                ORDER BY YEAR(submission_date) ASC, MONTH(submission_date) ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $membershipFormsByMonth = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إضافة اسم الشهر بالعربية وتحويل قيم العدد إلى أعداد صحيحة
        foreach ($membershipFormsByMonth as &$item) {
            $arabicMonth = $arabicMonths[intval($item['month'])];
            $year = $item['year'];
            $item['month_ar'] = $arabicMonth . ' ' . $year;
            $item['count'] = (int)$item['count'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $membershipFormsByMonth]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} 