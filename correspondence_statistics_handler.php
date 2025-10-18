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
        case 'getCorrespondencesByRecipient':
            getCorrespondencesByRecipient();
            break;
        case 'getCorrespondencesByElectionPeriod':
            getCorrespondencesByElectionPeriod();
            break;
        case 'getCorrespondencesBySubject':
            getCorrespondencesBySubject();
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
 * دالة للحصول على عدد المراسلات حسب المرسل إليه
 */
function getCorrespondencesByRecipient() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد المراسلات لكل مرسل إليه
        $sql = "SELECT 
                    recipient, 
                    COUNT(*) as count 
                FROM correspondence 
                WHERE association_id = :association_id 
                GROUP BY recipient 
                ORDER BY count DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $correspondencesByRecipient = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحويل قيم العدد إلى أعداد صحيحة
        foreach ($correspondencesByRecipient as &$item) {
            $item['count'] = (int)$item['count'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $correspondencesByRecipient]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على عدد المراسلات حسب الفترات الانتدابية
 */
function getCorrespondencesByElectionPeriod() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد المراسلات لآخر 10 فترات انتدابية
        $sql = "SELECT 
                    ep.period_name as election_period, 
                    COUNT(c.id) as count 
                FROM correspondence c
                JOIN election_periods ep ON c.election_period_id = ep.id
                WHERE c.association_id = :association_id 
                GROUP BY c.election_period_id, ep.period_name
                ORDER BY ep.id DESC
                LIMIT 10";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $correspondencesByElectionPeriod = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحويل قيم العدد إلى أعداد صحيحة
        foreach ($correspondencesByElectionPeriod as &$item) {
            $item['count'] = (int)$item['count'];
        }
        
        // ترتيب النتائج حسب الفترة الانتدابية (الأقدم أولاً)
        $correspondencesByElectionPeriod = array_reverse($correspondencesByElectionPeriod);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $correspondencesByElectionPeriod]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة للحصول على نسبة المراسلات حسب الموضوع
 */
function getCorrespondencesBySubject() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام للحصول على عدد المراسلات لكل موضوع
        $sql = "SELECT 
                    subject, 
                    COUNT(*) as count 
                FROM correspondence 
                WHERE association_id = :association_id 
                GROUP BY subject 
                ORDER BY count DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $correspondencesBySubject = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // تحويل قيم العدد إلى أعداد صحيحة
        foreach ($correspondencesBySubject as &$item) {
            $item['count'] = (int)$item['count'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $correspondencesBySubject]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} 