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
require_once 'general_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    // تنفيذ الإجراء المطلوب
    switch ($action) {
        case 'load':
            // تحميل قائمة الجموع العامة
            $result = loadGeneralAssemblies();
            echo json_encode($result);
            break;
            
        case 'save':
            // حفظ بيانات جمع عام جديد
            $data = [
                'assembly_type' => $_POST['assembly_type'] ?? '',
                'assembly_date' => $_POST['assembly_date'] ?? '',
                'assembly_location' => $_POST['assembly_location'] ?? '',
                'assembly_subject' => $_POST['assembly_subject'] ?? ''
            ];
            
            // التحقق من اكتمال البيانات
            if (empty($data['assembly_type']) || empty($data['assembly_date']) || 
                empty($data['assembly_location']) || empty($data['assembly_subject'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'جميع الحقول مطلوبة'
                ]);
                exit();
            }
            
            $result = saveGeneralAssembly($data);
            echo json_encode($result);
            break;
            
        case 'get':
            // جلب بيانات جمع عام محدد
            if (!isset($_POST['id']) || empty($_POST['id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الجمع العام مطلوب'
                ]);
                exit();
            }
            
            $result = getGeneralAssembly($_POST['id']);
            echo json_encode($result);
            break;
            
        case 'update':
            // تحديث بيانات جمع عام
            if (!isset($_POST['id']) || empty($_POST['id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الجمع العام مطلوب'
                ]);
                exit();
            }
            
            $data = [
                'id' => $_POST['id'],
                'assembly_type' => $_POST['assembly_type'] ?? '',
                'assembly_date' => $_POST['assembly_date'] ?? '',
                'assembly_location' => $_POST['assembly_location'] ?? '',
                'assembly_subject' => $_POST['assembly_subject'] ?? ''
            ];
            
            // التحقق من اكتمال البيانات
            if (empty($data['assembly_type']) || empty($data['assembly_date']) || 
                empty($data['assembly_location']) || empty($data['assembly_subject'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'جميع الحقول مطلوبة'
                ]);
                exit();
            }
            
            $result = updateGeneralAssembly($data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // حذف جمع عام
            if (!isset($_POST['id']) || empty($_POST['id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الجمع العام مطلوب'
                ]);
                exit();
            }
            
            $result = deleteGeneralAssembly($_POST['id']);
            echo json_encode($result);
            break;
            
        default:
            echo json_encode([
                'status' => 'error',
                'message' => 'إجراء غير معروف'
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