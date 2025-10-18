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
require_once 'documents_functions.php';

// التحقق من أن الطلب هو POST وأن الإجراء محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // تعيين رؤوس الاستجابة كـ JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // التحقق من توفر جميع الحقول المطلوبة
            if (!isset($_POST['document_name']) || empty($_POST['document_name']) || !isset($_FILES['document_file'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'الحقول التالية مطلوبة: اسم الوثيقة وملف الوثيقة'
                ]);
                exit();
            }
            
            // حفظ الوثيقة
            $result = saveDocument($_POST['document_name'], $_FILES['document_file']);
            echo json_encode($result);
            break;
            
        case 'update':
            // التحقق من توفر معرف الوثيقة واسم الوثيقة
            if (!isset($_POST['document_id']) || empty($_POST['document_id']) || !isset($_POST['document_name']) || empty($_POST['document_name'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الوثيقة واسم الوثيقة مطلوبان'
                ]);
                exit();
            }
            
            // تحديث الوثيقة
            $documentFile = isset($_FILES['document_file']) ? $_FILES['document_file'] : null;
            $result = updateDocument($_POST['document_id'], $_POST['document_name'], $documentFile);
            echo json_encode($result);
            break;
            
        case 'delete':
            // التحقق من توفر معرف الوثيقة
            if (!isset($_POST['document_id']) || empty($_POST['document_id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الوثيقة مطلوب'
                ]);
                exit();
            }
            
            // حذف الوثيقة
            $result = deleteDocument($_POST['document_id']);
            echo json_encode($result);
            break;
            
        case 'getDocuments':
            // الحصول على جميع وثائق الجمعية
            $result = getDocuments();
            echo json_encode($result);
            break;
            
        case 'getDocument':
            // التحقق من توفر معرف الوثيقة
            if (!isset($_POST['document_id']) || empty($_POST['document_id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الوثيقة مطلوب'
                ]);
                exit();
            }
            
            // الحصول على معلومات الوثيقة
            $result = getDocument($_POST['document_id']);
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

// معالجة طلب عرض الوثيقة
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'view' && isset($_GET['id'])) {
    $documentId = $_GET['id'];
    
    // الحصول على معلومات الوثيقة
    $result = getDocument($documentId);
    
    if ($result['status'] === 'success') {
        $document = $result['data'];
        $filePath = $document['file_path'];
        
        if (file_exists($filePath)) {
            // تحديد نوع الملف بناءً على الامتداد
            $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
            
            switch (strtolower($fileExtension)) {
                case 'pdf':
                    header('Content-Type: application/pdf');
                    break;
                case 'doc':
                    header('Content-Type: application/msword');
                    break;
                case 'docx':
                    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
                    break;
                default:
                    header('Content-Type: application/octet-stream');
            }
            
            header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit();
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => 'الملف غير موجود'
            ]);
        }
    } else {
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}
?> 