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
require_once 'property_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['propertyType', 'propertyQuantity', 'unitPrice', 'totalPrice', 'electionPeriod'];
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
                'propertyType' => $_POST['propertyType'],
                'propertyQuantity' => $_POST['propertyQuantity'],
                'unitPrice' => $_POST['unitPrice'],
                'totalPrice' => $_POST['totalPrice'],
                'propertyComment' => isset($_POST['propertyComment']) ? $_POST['propertyComment'] : '',
                'electionPeriod' => $_POST['electionPeriod']
            ];
            
            // حفظ الممتلكات
            $result = saveProperty($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // الحصول على فلتر الفترة الانتدابية إذا تم توفيره
            $electionPeriod = isset($_POST['electionPeriod']) ? $_POST['electionPeriod'] : null;
            
            // الحصول على الممتلكات
            $result = getProperties($electionPeriod);
            echo json_encode($result);
            break;
            
        case 'get':
            // التحقق من توفر معرف الممتلكات
            if (!isset($_POST['propertyId']) || empty($_POST['propertyId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الممتلكات مطلوب'
                ]);
                exit();
            }
            
            // الحصول على الممتلكات بواسطة المعرف
            $result = getPropertyById($_POST['propertyId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // التحقق من توفر معرف الممتلكات
            if (!isset($_POST['propertyId']) || empty($_POST['propertyId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الممتلكات مطلوب'
                ]);
                exit();
            }
            
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = ['propertyType', 'propertyQuantity', 'unitPrice', 'totalPrice', 'electionPeriod'];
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
                'propertyType' => $_POST['propertyType'],
                'propertyQuantity' => $_POST['propertyQuantity'],
                'unitPrice' => $_POST['unitPrice'],
                'totalPrice' => $_POST['totalPrice'],
                'propertyComment' => isset($_POST['propertyComment']) ? $_POST['propertyComment'] : '',
                'electionPeriod' => $_POST['electionPeriod']
            ];
            
            // تحديث الممتلكات
            $result = updateProperty($_POST['propertyId'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // التحقق من توفر معرف الممتلكات
            if (!isset($_POST['propertyId']) || empty($_POST['propertyId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الممتلكات مطلوب'
                ]);
                exit();
            }
            
            // حذف الممتلكات
            $result = deleteProperty($_POST['propertyId']);
            echo json_encode($result);
            break;
            
        case 'getElectionPeriods':
            // الحصول على الفترات الانتدابية
            $result = getElectionPeriods();
            echo json_encode($result);
            break;
            
        case 'getStatistics':
            // الحصول على إحصاءات الممتلكات
            $electionPeriod = isset($_POST['electionPeriod']) ? $_POST['electionPeriod'] : null;
            $result = getPropertiesStatistics($electionPeriod);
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