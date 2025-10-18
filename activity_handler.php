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
require_once 'activity_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['activityName', 'activityTopic', 'activityLocation', 'activityDate', 
                              'startTime', 'endTime', 'attendeesCount', 'electionPeriod', 
                              'activityResponsible', 'activityField'];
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
                'activityTopic' => $_POST['activityTopic'],
                'activityLocation' => $_POST['activityLocation'],
                'activityDate' => $_POST['activityDate'],
                'startTime' => $_POST['startTime'],
                'endTime' => $_POST['endTime'],
                'attendeesCount' => $_POST['attendeesCount'],
                'electionPeriod' => $_POST['electionPeriod'],
                'activityResponsible' => $_POST['activityResponsible'],
                'activityField' => $_POST['activityField']
            ];
            
            // حفظ النشاط
            $result = saveActivity($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // الحصول على فلتر الفترة الانتدابية إذا تم توفيره
            $electionPeriodId = isset($_POST['electionPeriodId']) ? $_POST['electionPeriodId'] : null;
            
            // الحصول على الأنشطة
            $result = getActivities($electionPeriodId);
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
            
            // الحصول على النشاط بواسطة المعرف
            $result = getActivityById($_POST['activityId']);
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
            $requiredFields = ['activityName', 'activityTopic', 'activityLocation', 'activityDate', 
                              'startTime', 'endTime', 'attendeesCount', 'electionPeriod', 
                              'activityResponsible', 'activityField'];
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
                'activityTopic' => $_POST['activityTopic'],
                'activityLocation' => $_POST['activityLocation'],
                'activityDate' => $_POST['activityDate'],
                'startTime' => $_POST['startTime'],
                'endTime' => $_POST['endTime'],
                'attendeesCount' => $_POST['attendeesCount'],
                'electionPeriod' => $_POST['electionPeriod'],
                'activityResponsible' => $_POST['activityResponsible'],
                'activityField' => $_POST['activityField']
            ];
            
            // تحديث النشاط
            $result = updateActivity($_POST['activityId'], $data);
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
            
            // حذف النشاط
            $result = deleteActivity($_POST['activityId']);
            echo json_encode($result);
            break;
            
        case 'getElectionPeriods':
            // الحصول على الفترات الانتدابية
            $result = getElectionPeriods();
            echo json_encode($result);
            break;
            
        case 'getMembers':
            // الحصول على قائمة المنخرطين
            $result = getMembersForActivity();
            echo json_encode($result);
            break;
            
        case 'getStatistics':
            // الحصول على إحصاءات الأنشطة
            $electionPeriodId = isset($_POST['electionPeriodId']) ? $_POST['electionPeriodId'] : null;
            $result = getActivitiesStatistics($electionPeriodId);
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