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
require_once 'assoc_info_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            $requiredFields = [
                'association_type', 'public_benefit', 'national_camping',
                'last_general_assembly', 'office_validity', 'bank_account',
                'cnss_number', 'tax_id'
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
                'association_type' => $_POST['association_type'],
                'public_benefit' => $_POST['public_benefit'],
                'national_camping' => $_POST['national_camping'],
                'last_general_assembly' => $_POST['last_general_assembly'],
                'office_validity' => $_POST['office_validity'],
                'bank_account' => $_POST['bank_account'],
                'cnss_number' => $_POST['cnss_number'],
                'tax_id' => $_POST['tax_id'],
                'approval_number' => $_POST['approval_number'] ?? null,
                'approval_date' => $_POST['approval_date'] ?? null
            ];
            
            // حفظ معلومات الجمعية
            $result = saveAssocInfo($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // الحصول على معلومات الجمعية
            $result = getAssocInfo();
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
            
            // حذف معلومات الجمعية
            $result = deleteAssocInfo($_POST['id']);
            echo json_encode($result);
            break;
            
        case 'generatePDF':
            // إنشاء ملف PDF لمعلومات الجمعية
            $result = generateAssocInfoPDF();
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