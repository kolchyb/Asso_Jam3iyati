<?php
// بدء الجلسة إذا لم تكن مبدوءة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل الدخول
if (!isset($_SESSION['association_id'])) {
    $response = [
        'status' => 'error',
        'message' => 'غير مصرح به'
    ];
    echo json_encode($response);
    exit();
}

// استيراد ملف الاتصال بقاعدة البيانات
require_once '../config.php';

// تحديد الإجراء المطلوب
$action = isset($_POST['action']) ? $_POST['action'] : '';

// معالجة الإجراءات
switch ($action) {
    // جلب معلومات الجمعية
    case 'getAssociationInfo':
        getAssociationInfo($pdo);
        break;
    
    // تحديث معلومات الجمعية
    case 'updateAssociationInfo':
        updateAssociationInfo($pdo);
        break;
    
    // إجراء غير معروف
    default:
        $response = [
            'status' => 'error',
            'message' => 'إجراء غير معروف'
        ];
        echo json_encode($response);
        break;
}

/**
 * دالة لجلب معلومات الجمعية من قاعدة البيانات
 * 
 * @param PDO $pdo كائن الاتصال بقاعدة البيانات
 */
function getAssociationInfo($pdo) {
    try {
        // استعلام SQL لجلب معلومات الجمعية بناءً على معرف الجمعية المخزن في الجلسة
        $sql = "SELECT id, username, email FROM associations WHERE id = :association_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'association_id' => $_SESSION['association_id']
        ]);
        
        // استرجاع البيانات
        $associationInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // التحقق من وجود البيانات
        if ($associationInfo) {
            $response = [
                'status' => 'success',
                'data' => $associationInfo
            ];
        } else {
            $response = [
                'status' => 'error',
                'message' => 'لا توجد معلومات للجمعية'
            ];
        }
        
        // إرجاع الاستجابة بتنسيق JSON
        echo json_encode($response);
    } catch (PDOException $e) {
        // معالجة الأخطاء
        $response = [
            'status' => 'error',
            'message' => 'حدث خطأ أثناء جلب المعلومات: ' . $e->getMessage()
        ];
        echo json_encode($response);
    }
}

/**
 * دالة لتحديث معلومات الجمعية في قاعدة البيانات
 * 
 * @param PDO $pdo كائن الاتصال بقاعدة البيانات
 */
function updateAssociationInfo($pdo) {
    try {
        // التحقق من وجود البيانات المطلوبة
        if (!isset($_POST['username']) || !isset($_POST['email'])) {
            $response = [
                'status' => 'error',
                'message' => 'البيانات المطلوبة غير مكتملة'
            ];
            echo json_encode($response);
            return;
        }
        
        // تنظيف البيانات
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $association_id = $_SESSION['association_id'];
        
        // التحقق من صحة البريد الإلكتروني
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response = [
                'status' => 'error',
                'message' => 'البريد الإلكتروني غير صالح'
            ];
            echo json_encode($response);
            return;
        }

        // استعلام للتحقق من البيانات الحالية قبل التحديث
        $check_sql = "SELECT username, email FROM associations WHERE id = :association_id";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([
            'association_id' => $association_id
        ]);
        $current_data = $check_stmt->fetch(PDO::FETCH_ASSOC);

        // التحقق مما إذا كان هناك تغيير فعلي
        if ($current_data && $current_data['username'] === $username && $current_data['email'] === $email) {
            $response = [
                'status' => 'no_changes',
                'message' => 'لم يتم إجراء أي تغييرات'
            ];
            echo json_encode($response);
            return;
        }
        
        // استعلام SQL لتحديث معلومات الجمعية
        $sql = "UPDATE associations SET username = :username, email = :email WHERE id = :association_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'association_id' => $association_id
        ]);
        
        // التحقق من نجاح التحديث
        if ($stmt->rowCount() > 0) {
            // تحديث بيانات الجلسة
            $_SESSION['username'] = $username;
            
            $response = [
                'status' => 'success',
                'message' => 'تم تحديث معلومات الجمعية بنجاح'
            ];
        } else {
            $response = [
                'status' => 'info',
                'message' => 'لم يتم إجراء أي تغييرات'
            ];
        }
        
        // إرجاع الاستجابة بتنسيق JSON
        echo json_encode($response);
    } catch (PDOException $e) {
        // معالجة الأخطاء
        $response = [
            'status' => 'error',
            'message' => 'حدث خطأ أثناء تحديث المعلومات: ' . $e->getMessage()
        ];
        echo json_encode($response);
    }
} 