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
require_once 'correspondence_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['correspondenceType', 'subject', 'sender', 'recipient', 
                              'date', 'electionPeriodId'];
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
                'correspondenceType' => $_POST['correspondenceType'],
                'subject' => $_POST['subject'],
                'sender' => $_POST['sender'],
                'recipient' => $_POST['recipient'],
                'location' => $_POST['location'] ?? '',
                'date' => $_POST['date'],
                'electionPeriodId' => $_POST['electionPeriodId'],
                'details' => $_POST['details'] ?? '',
                'attachments' => $_POST['attachments'] ?? ''
            ];
            
            // حفظ المراسلة
            $result = saveCorrespondence($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // الحصول على معرف الفترة الانتدابية إذا تم توفيره
            $periodId = isset($_POST['periodId']) ? $_POST['periodId'] : null;
            
            // الحصول على قائمة المراسلات
            $result = getCorrespondences($periodId);
            echo json_encode($result);
            break;
            
        case 'get':
            // التحقق من توفر معرف المراسلة
            if (!isset($_POST['correspondenceId']) || empty($_POST['correspondenceId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المراسلة مطلوب'
                ]);
                exit();
            }
            
            // الحصول على بيانات المراسلة بواسطة المعرف
            $result = getCorrespondenceById($_POST['correspondenceId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // التحقق من توفر معرف المراسلة
            if (!isset($_POST['correspondenceId']) || empty($_POST['correspondenceId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المراسلة مطلوب'
                ]);
                exit();
            }
            
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['correspondenceType', 'subject', 'sender', 'recipient', 
                              'date', 'electionPeriodId'];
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
                'correspondenceType' => $_POST['correspondenceType'],
                'subject' => $_POST['subject'],
                'sender' => $_POST['sender'],
                'recipient' => $_POST['recipient'],
                'location' => $_POST['location'] ?? '',
                'date' => $_POST['date'],
                'electionPeriodId' => $_POST['electionPeriodId'],
                'details' => $_POST['details'] ?? '',
                'attachments' => $_POST['attachments'] ?? ''
            ];
            
            // تحديث المراسلة
            $result = updateCorrespondence($_POST['correspondenceId'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // التحقق من توفر معرف المراسلة
            if (!isset($_POST['correspondenceId']) || empty($_POST['correspondenceId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المراسلة مطلوب'
                ]);
                exit();
            }
            
            // حذف المراسلة
            $result = deleteCorrespondence($_POST['correspondenceId']);
            echo json_encode($result);
            break;
            
        case 'getElectionPeriods':
            // الحصول على قائمة الفترات الانتدابية للاختيار منها
            $result = getElectionPeriodsForSelection();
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