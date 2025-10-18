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
require_once 'membership_requests_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['applicantName', 'submissionDate', 'membershipType', 'occupation', 'educationLevel', 'phone', 'birthDate', 'requestStatus', 'electionPeriodId'];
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
                'applicantName' => $_POST['applicantName'],
                'submissionDate' => $_POST['submissionDate'],
                'membershipType' => $_POST['membershipType'],
                'occupation' => $_POST['occupation'],
                'educationLevel' => $_POST['educationLevel'],
                'phone' => $_POST['phone'],
                'birthDate' => $_POST['birthDate'],
                'requestStatus' => $_POST['requestStatus'],
                'electionPeriodId' => $_POST['electionPeriodId'],
                'additionalNotes' => isset($_POST['additionalNotes']) ? $_POST['additionalNotes'] : ''
            ];
            
            // حفظ طلب الانخراط
            $result = saveMembershipRequest($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // الحصول على فلتر الفترة الانتدابية إذا تم توفيره
            $electionPeriodId = isset($_POST['electionPeriodId']) ? $_POST['electionPeriodId'] : null;
            
            // الحصول على قائمة طلبات الانخراط
            $result = getMembershipRequests($electionPeriodId);
            echo json_encode($result);
            break;
            
        case 'get':
            // التحقق من توفر معرف طلب الانخراط
            if (!isset($_POST['requestId']) || empty($_POST['requestId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف طلب الانخراط مطلوب'
                ]);
                exit();
            }
            
            // الحصول على تفاصيل طلب الانخراط بواسطة المعرف
            $result = getMembershipRequestById($_POST['requestId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // التحقق من توفر معرف طلب الانخراط
            if (!isset($_POST['requestId']) || empty($_POST['requestId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف طلب الانخراط مطلوب'
                ]);
                exit();
            }
            
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['applicantName', 'submissionDate', 'membershipType', 'occupation', 'educationLevel', 'phone', 'birthDate', 'requestStatus', 'electionPeriodId'];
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
                'applicantName' => $_POST['applicantName'],
                'submissionDate' => $_POST['submissionDate'],
                'membershipType' => $_POST['membershipType'],
                'occupation' => $_POST['occupation'],
                'educationLevel' => $_POST['educationLevel'],
                'phone' => $_POST['phone'],
                'birthDate' => $_POST['birthDate'],
                'requestStatus' => $_POST['requestStatus'],
                'electionPeriodId' => $_POST['electionPeriodId'],
                'additionalNotes' => isset($_POST['additionalNotes']) ? $_POST['additionalNotes'] : ''
            ];
            
            // تحديث طلب الانخراط
            $result = updateMembershipRequest($_POST['requestId'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // التحقق من توفر معرف طلب الانخراط
            if (!isset($_POST['requestId']) || empty($_POST['requestId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف طلب الانخراط مطلوب'
                ]);
                exit();
            }
            
            // حذف طلب الانخراط
            $result = deleteMembershipRequest($_POST['requestId']);
            echo json_encode($result);
            break;
            
        case 'getElectionPeriods':
            // الحصول على الفترات الانتدابية
            $result = getElectionPeriodsForMembershipRequests();
            echo json_encode($result);
            break;
            
        case 'getStatistics':
            // الحصول على إحصاءات طلبات الانخراط
            $electionPeriodId = isset($_POST['electionPeriodId']) ? $_POST['electionPeriodId'] : null;
            $result = getMembershipRequestsStatistics($electionPeriodId);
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