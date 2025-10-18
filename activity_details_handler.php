<?php
// بدء الجلسة إذا لم تكن قد بدأت
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إعادة التوجيه إذا لم يتم تسجيل الدخول
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'غير مصرح بالوصول']);
    exit();
}

// تضمين ملف الاتصال بقاعدة البيانات والدوال
require_once 'config.php';
require_once 'activity_details_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['activityName', 'activityGoals', 'activityDescription', 'targetGroup', 'electionPeriod'];
            $missingFields = [];
            
            foreach ($requiredFields as $field) {
                if (!isset($_POST[$field]) || empty($_POST[$field])) {
                    $missingFields[] = $field;
                }
            }
            
            if (!empty($missingFields)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'الحقول التالية مطلوبة: ' . implode(', ', $missingFields)
                ]);
                exit();
            }
            
            // تحضير مصفوفة البيانات
            $data = [
                'activityName' => $_POST['activityName'],
                'activityGoals' => $_POST['activityGoals'],
                'activityDescription' => $_POST['activityDescription'],
                'targetGroup' => $_POST['targetGroup'],
                'membersList' => isset($_POST['membersList']) ? $_POST['membersList'] : '',
                'guestsList' => isset($_POST['guestsList']) ? $_POST['guestsList'] : '',
                'partners' => isset($_POST['partners']) ? $_POST['partners'] : '',
                'electionPeriod' => $_POST['electionPeriod']
            ];
            
            // حفظ تفاصيل النشاط
            $result = saveActivityDetails($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // الحصول على فلتر الفترة الانتدابية إذا تم توفيره
            $electionPeriodId = isset($_POST['electionPeriodId']) ? $_POST['electionPeriodId'] : null;
            
            // الحصول على تفاصيل الأنشطة
            $result = getActivityDetails($electionPeriodId);
            echo json_encode($result);
            break;
            
        case 'get':
            // التحقق من توفر معرف النشاط
            if (!isset($_POST['activityId']) || empty($_POST['activityId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف النشاط مطلوب'
                ]);
                exit();
            }
            
            // الحصول على تفاصيل النشاط بواسطة المعرف
            $result = getActivityDetailsById($_POST['activityId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // التحقق من توفر معرف النشاط
            if (!isset($_POST['activityId']) || empty($_POST['activityId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف النشاط مطلوب'
                ]);
                exit();
            }
            
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['activityName', 'activityGoals', 'activityDescription', 'targetGroup', 'electionPeriod'];
            $missingFields = [];
            
            foreach ($requiredFields as $field) {
                if (!isset($_POST[$field]) || empty($_POST[$field])) {
                    $missingFields[] = $field;
                }
            }
            
            if (!empty($missingFields)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'الحقول التالية مطلوبة: ' . implode(', ', $missingFields)
                ]);
                exit();
            }
            
            // تحضير مصفوفة البيانات
            $data = [
                'activityName' => $_POST['activityName'],
                'activityGoals' => $_POST['activityGoals'],
                'activityDescription' => $_POST['activityDescription'],
                'targetGroup' => $_POST['targetGroup'],
                'membersList' => isset($_POST['membersList']) ? $_POST['membersList'] : '',
                'guestsList' => isset($_POST['guestsList']) ? $_POST['guestsList'] : '',
                'partners' => isset($_POST['partners']) ? $_POST['partners'] : '',
                'electionPeriod' => $_POST['electionPeriod']
            ];
            
            // تحديث تفاصيل النشاط
            $result = updateActivityDetails($_POST['activityId'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // التحقق من توفر معرف النشاط
            if (!isset($_POST['activityId']) || empty($_POST['activityId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف النشاط مطلوب'
                ]);
                exit();
            }
            
            // حذف تفاصيل النشاط
            $result = deleteActivityDetails($_POST['activityId']);
            echo json_encode($result);
            break;
            
        case 'getElectionPeriods':
            // الحصول على الفترات الانتدابية
            $result = getElectionPeriodsForActivityDetails();
            echo json_encode($result);
            break;
            
        case 'getStatistics':
            // الحصول على إحصاءات تفاصيل الأنشطة
            $electionPeriodId = isset($_POST['electionPeriodId']) ? $_POST['electionPeriodId'] : null;
            $result = getActivityDetailsStatistics($electionPeriodId);
            echo json_encode($result);
            break;
            
        default:
            echo json_encode([
                'status' => 'error',
                'message' => 'الإجراء غير معروف'
            ]);
            break;
    }
} else {
    // إرجاع خطأ إذا لم يكن الطلب POST أو لم يتم تحديد الإجراء
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'طلب غير صالح'
    ]);
}
?> 