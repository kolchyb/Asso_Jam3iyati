<?php
// بدء الجلسة إذا لم تكن قد بدأت
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إعادة التوجيه إذا لم يتم تسجيل الدخول
if (!isset($_SESSION['username']))  {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'غير مصرح بالوصول']);
    exit();
}

// تضمين ملف الاتصال بقاعدة البيانات والدوال
require_once 'config.php';
require_once 'activity_income_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'add':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['activity_id', 'income_type', 'quantity', 'unit_price'];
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
                'activity_id' => $_POST['activity_id'],
                'income_type' => $_POST['income_type'],
                'quantity' => $_POST['quantity'],
                'unit_price' => $_POST['unit_price']
            ];
            
            // حفظ المدخول
            $result = saveActivityIncome($data);
            echo json_encode($result);
            break;
            
        case 'get':
            // التحقق من توفر معرف المدخول
            if (!isset($_POST['income_id']) || empty($_POST['income_id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المدخول مطلوب'
                ]);
                exit();
            }
            
            // الحصول على بيانات المدخول بواسطة المعرف
            $result = getActivityIncomeById($_POST['income_id']);
            echo json_encode($result);
            break;
            
        case 'update':
            // التحقق من توفر معرف المدخول
            if (!isset($_POST['income_id']) || empty($_POST['income_id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المدخول مطلوب'
                ]);
                exit();
            }
            
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['activity_id', 'income_type', 'quantity', 'unit_price'];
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
                'activity_id' => $_POST['activity_id'],
                'income_type' => $_POST['income_type'],
                'quantity' => $_POST['quantity'],
                'unit_price' => $_POST['unit_price']
            ];
            
            // إضافة معرف الفترة الانتدابية إذا تم توفيره
            if (isset($_POST['election_period_id']) && !empty($_POST['election_period_id'])) {
                $data['election_period_id'] = $_POST['election_period_id'];
            }
            
            // تحديث المدخول
            $result = updateActivityIncome($_POST['income_id'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // التحقق من توفر معرف المدخول
            if (!isset($_POST['income_id']) || empty($_POST['income_id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المدخول مطلوب'
                ]);
                exit();
            }
            
            // حذف المدخول
            $result = deleteActivityIncome($_POST['income_id']);
            echo json_encode($result);
            break;
            
        case 'getAll':
            // الحصول على قائمة المداخيل
            $result = getAllActivityIncome();
            echo json_encode($result);
            break;
            
        case 'getActivities':
            // الحصول على قائمة الأنشطة للاختيار منها
            $result = getActivitiesForSelection();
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