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
require_once 'meetings_details_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['meetingId', 'meetingTitle', 'meetingType', 'targetGroup', 
                              'agenda', 'agendaStudy', 'meetingObjectives', 
                              'attendeesList', 'decisionsRecommendations'];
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
                'meetingId' => $_POST['meetingId'],
                'meetingTitle' => $_POST['meetingTitle'],
                'meetingType' => $_POST['meetingType'],
                'targetGroup' => $_POST['targetGroup'],
                'agenda' => $_POST['agenda'],
                'agendaStudy' => $_POST['agendaStudy'],
                'meetingObjectives' => $_POST['meetingObjectives'],
                'attendeesList' => $_POST['attendeesList'],
                'guestsList' => $_POST['guestsList'] ?? '',
                'decisionsRecommendations' => $_POST['decisionsRecommendations']
            ];
            
            // حفظ تفاصيل الاجتماع
            $result = saveMeetingDetails($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // الحصول على معرف الاجتماع إذا تم توفيره
            $meetingId = isset($_POST['meetingId']) ? $_POST['meetingId'] : null;
            
            // الحصول على تفاصيل الاجتماعات
            $result = getMeetingsDetails($meetingId);
            echo json_encode($result);
            break;
            
        case 'get':
            // التحقق من توفر معرف تفاصيل الاجتماع
            if (!isset($_POST['detailsId']) || empty($_POST['detailsId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف تفاصيل الاجتماع مطلوب'
                ]);
                exit();
            }
            
            // الحصول على تفاصيل الاجتماع بواسطة المعرف
            $result = getMeetingDetailsById($_POST['detailsId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // التحقق من توفر معرف تفاصيل الاجتماع
            if (!isset($_POST['detailsId']) || empty($_POST['detailsId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف تفاصيل الاجتماع مطلوب'
                ]);
                exit();
            }
            
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['meetingTitle', 'meetingType', 'targetGroup', 
                              'agenda', 'agendaStudy', 'meetingObjectives', 
                              'attendeesList', 'decisionsRecommendations'];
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
                'meetingTitle' => $_POST['meetingTitle'],
                'meetingType' => $_POST['meetingType'],
                'targetGroup' => $_POST['targetGroup'],
                'agenda' => $_POST['agenda'],
                'agendaStudy' => $_POST['agendaStudy'],
                'meetingObjectives' => $_POST['meetingObjectives'],
                'attendeesList' => $_POST['attendeesList'],
                'guestsList' => $_POST['guestsList'] ?? '',
                'decisionsRecommendations' => $_POST['decisionsRecommendations']
            ];
            
            // تحديث تفاصيل الاجتماع
            $result = updateMeetingDetails($_POST['detailsId'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // التحقق من توفر معرف تفاصيل الاجتماع
            if (!isset($_POST['detailsId']) || empty($_POST['detailsId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف تفاصيل الاجتماع مطلوب'
                ]);
                exit();
            }
            
            // حذف تفاصيل الاجتماع
            $result = deleteMeetingDetails($_POST['detailsId']);
            echo json_encode($result);
            break;
            
        case 'getMeetings':
            // الحصول على قائمة الاجتماعات للاختيار منها
            $result = getMeetingsForSelection();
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