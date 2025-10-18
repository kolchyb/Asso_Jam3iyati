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
require_once 'basic_info_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = [
                'association_name', 'founding_date', 'phone',
                'email', 'address', 'headquarters'
            ];
            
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
                'association_name' => $_POST['association_name'],
                'founding_date' => $_POST['founding_date'],
                'phone' => $_POST['phone'],
                'email' => $_POST['email'],
                'address' => $_POST['address'],
                'headquarters' => $_POST['headquarters'],
                'website' => $_POST['website'] ?? null,
                'facebook' => $_POST['facebook'] ?? null,
                'twitter' => $_POST['twitter'] ?? null,
                'instagram' => $_POST['instagram'] ?? null,
                'linkedin' => $_POST['linkedin'] ?? null
            ];
            
            // معالجة ملف الشعار إذا تم تحميله
            $logoFile = null;
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $logoFile = $_FILES['logo'];
            }
            
            // حفظ معلومات الأساسية
            $result = saveBasicInfo($data, $logoFile);
            echo json_encode($result);
            break;
            
        case 'load':
            // الحصول على المعلومات الأساسية
            $result = getBasicInfo();
            echo json_encode($result);
            break;
            
        case 'delete':
            // التحقق من توفر معرف السجل
            if (!isset($_POST['id']) || empty($_POST['id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف السجل مطلوب'
                ]);
                exit();
            }
            
            // حذف المعلومات الأساسية
            $result = deleteBasicInfo($_POST['id']);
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
    // إرجاع خطأ إذا لم يكن الطلب POST
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'طلب غير صالح'
    ]);
}
?> 