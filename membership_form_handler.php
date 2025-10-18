<?php
// بدء جلسة إذا لم تكن بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل الدخول
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'غير مصرح بالوصول']);
    exit();
}

// استيراد ملف الإعدادات
require_once 'config.php';

// التحقق من وجود الإجراء المطلوب
if (!isset($_POST['action'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'لم يتم تحديد الإجراء']);
    exit();
}

// تحديد الإجراء المطلوب
$action = $_POST['action'];

// تنفيذ الإجراء المطلوب
switch ($action) {
    case 'load':
        loadMembershipForms($pdo);
        break;
    case 'save':
        saveMembershipForm($pdo);
        break;
    case 'get':
        getMembershipForm($pdo);
        break;
    case 'update':
        updateMembershipForm($pdo);
        break;
    case 'delete':
        deleteMembershipForm($pdo);
        break;
    case 'getStatusValues':
        getStatusValues($pdo);
        break;
    default:
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'إجراء غير صالح']);
        break;
}

/**
 * دالة تحميل بيانات استمارات الانخراط
 * 
 * @param PDO $pdo كائن الاتصال بقاعدة البيانات
 */
function loadMembershipForms($pdo) {
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استعلام لجلب بيانات استمارات الانخراط
        $sql = "SELECT * FROM membership_forms WHERE association_id = :association_id ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':association_id', $associationId, PDO::PARAM_INT);
        $stmt->execute();
        
        // جلب النتائج
        $forms = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إرجاع النتائج كـ JSON
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $forms]);
    } catch (PDOException $e) {
        // إرجاع رسالة الخطأ
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء تحميل البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة حفظ استمارة انخراط جديدة
 * 
 * @param PDO $pdo كائن الاتصال بقاعدة البيانات
 */
function saveMembershipForm($pdo) {
    try {
        // التحقق من وجود البيانات المطلوبة
        $requiredFields = [
            'fullName', 'educationLevel', 'gender', 'birthDate', 'birthPlace', 
            'address', 'nationality', 'idNumber', 'occupation', 'maritalStatus', 
            'phone', 'submissionDate', 'status'
        ];
        
        foreach ($requiredFields as $field) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                throw new Exception("الحقل {$field} مطلوب");
            }
        }
        
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استخراج البيانات من الطلب
        $fullName = $_POST['fullName'];
        $educationLevel = $_POST['educationLevel'];
        $gender = $_POST['gender'];
        $birthDate = $_POST['birthDate'];
        $birthPlace = $_POST['birthPlace'];
        $address = $_POST['address'];
        $nationality = $_POST['nationality'];
        $idNumber = $_POST['idNumber'];
        $occupation = $_POST['occupation'];
        $maritalStatus = $_POST['maritalStatus'];
        $phone = $_POST['phone'];
        $email = $_POST['email'] ?? '';
        $additionalNotes = $_POST['additionalNotes'] ?? '';
        $submissionDate = $_POST['submissionDate'];
        $status = $_POST['status'];
        
        // إعداد استعلام SQL لإدخال البيانات
        $sql = "INSERT INTO membership_forms (
                    association_id, full_name, education_level, gender, birth_date, 
                    birth_place, address, nationality, id_number, occupation, 
                    marital_status, phone, email, additional_notes, submission_date, status
                ) VALUES (
                    :association_id, :full_name, :education_level, :gender, :birth_date, 
                    :birth_place, :address, :nationality, :id_number, :occupation, 
                    :marital_status, :phone, :email, :additional_notes, :submission_date, :status
                )";
                
        $stmt = $pdo->prepare($sql);
        
        // ربط المعلمات
        $stmt->bindParam(':association_id', $associationId, PDO::PARAM_INT);
        $stmt->bindParam(':full_name', $fullName, PDO::PARAM_STR);
        $stmt->bindParam(':education_level', $educationLevel, PDO::PARAM_STR);
        $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
        $stmt->bindParam(':birth_date', $birthDate, PDO::PARAM_STR);
        $stmt->bindParam(':birth_place', $birthPlace, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':nationality', $nationality, PDO::PARAM_STR);
        $stmt->bindParam(':id_number', $idNumber, PDO::PARAM_STR);
        $stmt->bindParam(':occupation', $occupation, PDO::PARAM_STR);
        $stmt->bindParam(':marital_status', $maritalStatus, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':additional_notes', $additionalNotes, PDO::PARAM_STR);
        $stmt->bindParam(':submission_date', $submissionDate, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        
        // تنفيذ الاستعلام
        $stmt->execute();
        
        // إرجاع النتيجة
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'تم حفظ استمارة الانخراط بنجاح']);
    } catch (Exception $e) {
        // إرجاع رسالة الخطأ
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة جلب بيانات استمارة انخراط محددة
 * 
 * @param PDO $pdo كائن الاتصال بقاعدة البيانات
 */
function getMembershipForm($pdo) {
    try {
        // التحقق من وجود معرف الاستمارة
        if (!isset($_POST['membershipId']) || empty($_POST['membershipId'])) {
            throw new Exception("معرف الاستمارة مطلوب");
        }
        
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        $membershipId = $_POST['membershipId'];
        
        // استعلام لجلب بيانات الاستمارة
        $sql = "SELECT * FROM membership_forms WHERE id = :id AND association_id = :association_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $membershipId, PDO::PARAM_INT);
        $stmt->bindParam(':association_id', $associationId, PDO::PARAM_INT);
        $stmt->execute();
        
        // جلب النتائج
        $form = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$form) {
            throw new Exception("لم يتم العثور على استمارة الانخراط");
        }
        
        // إرجاع النتائج كـ JSON
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $form]);
    } catch (Exception $e) {
        // إرجاع رسالة الخطأ
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء جلب البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة تحديث بيانات استمارة انخراط
 * 
 * @param PDO $pdo كائن الاتصال بقاعدة البيانات
 */
function updateMembershipForm($pdo) {
    try {
        // التحقق من وجود معرف الاستمارة
        if (!isset($_POST['membershipId']) || empty($_POST['membershipId'])) {
            throw new Exception("معرف الاستمارة مطلوب");
        }
        
        // التحقق من وجود البيانات المطلوبة
        $requiredFields = [
            'fullName', 'educationLevel', 'gender', 'birthDate', 'birthPlace', 
            'address', 'nationality', 'idNumber', 'occupation', 'maritalStatus', 
            'phone', 'submissionDate', 'status'
        ];
        
        foreach ($requiredFields as $field) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                throw new Exception("الحقل {$field} مطلوب");
            }
        }
        
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        $membershipId = $_POST['membershipId'];
        
        // استخراج البيانات من الطلب
        $fullName = $_POST['fullName'];
        $educationLevel = $_POST['educationLevel'];
        $gender = $_POST['gender'];
        $birthDate = $_POST['birthDate'];
        $birthPlace = $_POST['birthPlace'];
        $address = $_POST['address'];
        $nationality = $_POST['nationality'];
        $idNumber = $_POST['idNumber'];
        $occupation = $_POST['occupation'];
        $maritalStatus = $_POST['maritalStatus'];
        $phone = $_POST['phone'];
        $email = $_POST['email'] ?? '';
        $additionalNotes = $_POST['additionalNotes'] ?? '';
        $submissionDate = $_POST['submissionDate'];
        $status = $_POST['status'];
        
        // إعداد استعلام SQL لتحديث البيانات
        $sql = "UPDATE membership_forms SET 
                    full_name = :full_name, 
                    education_level = :education_level, 
                    gender = :gender, 
                    birth_date = :birth_date, 
                    birth_place = :birth_place, 
                    address = :address, 
                    nationality = :nationality, 
                    id_number = :id_number, 
                    occupation = :occupation, 
                    marital_status = :marital_status, 
                    phone = :phone, 
                    email = :email, 
                    additional_notes = :additional_notes, 
                    submission_date = :submission_date,
                    status = :status
                WHERE id = :id AND association_id = :association_id";
                
        $stmt = $pdo->prepare($sql);
        
        // ربط المعلمات
        $stmt->bindParam(':id', $membershipId, PDO::PARAM_INT);
        $stmt->bindParam(':association_id', $associationId, PDO::PARAM_INT);
        $stmt->bindParam(':full_name', $fullName, PDO::PARAM_STR);
        $stmt->bindParam(':education_level', $educationLevel, PDO::PARAM_STR);
        $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
        $stmt->bindParam(':birth_date', $birthDate, PDO::PARAM_STR);
        $stmt->bindParam(':birth_place', $birthPlace, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':nationality', $nationality, PDO::PARAM_STR);
        $stmt->bindParam(':id_number', $idNumber, PDO::PARAM_STR);
        $stmt->bindParam(':occupation', $occupation, PDO::PARAM_STR);
        $stmt->bindParam(':marital_status', $maritalStatus, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':additional_notes', $additionalNotes, PDO::PARAM_STR);
        $stmt->bindParam(':submission_date', $submissionDate, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        
        // تنفيذ الاستعلام
        $stmt->execute();
        
        // إرجاع النتيجة
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'تم تحديث استمارة الانخراط بنجاح']);
    } catch (Exception $e) {
        // إرجاع رسالة الخطأ
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء تحديث البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة حذف استمارة انخراط
 * 
 * @param PDO $pdo كائن الاتصال بقاعدة البيانات
 */
function deleteMembershipForm($pdo) {
    try {
        // التحقق من وجود معرف الاستمارة
        if (!isset($_POST['membershipId']) || empty($_POST['membershipId'])) {
            throw new Exception("معرف الاستمارة مطلوب");
        }
        
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        $membershipId = $_POST['membershipId'];
        
        // إعداد استعلام SQL لحذف الاستمارة
        $sql = "DELETE FROM membership_forms WHERE id = :id AND association_id = :association_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $membershipId, PDO::PARAM_INT);
        $stmt->bindParam(':association_id', $associationId, PDO::PARAM_INT);
        
        // تنفيذ الاستعلام
        $stmt->execute();
        
        // التحقق من عدد الصفوف المتأثرة
        if ($stmt->rowCount() === 0) {
            throw new Exception("لم يتم العثور على استمارة الانخراط أو لا يمكن حذفها");
        }
        
        // إرجاع النتيجة
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'تم حذف استمارة الانخراط بنجاح']);
    } catch (Exception $e) {
        // إرجاع رسالة الخطأ
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء حذف البيانات: ' . $e->getMessage()]);
    }
}

/**
 * دالة جلب القيم المميزة لحالة الطلب
 * 
 * @param PDO $pdo كائن الاتصال بقاعدة البيانات
 */
function getStatusValues($pdo) {
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استعلام SQL لجلب القيم المميزة لحالة الطلب
        $sql = "SELECT DISTINCT status FROM membership_forms WHERE association_id = :association_id ORDER BY status";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':association_id', $associationId, PDO::PARAM_INT);
        $stmt->execute();
        
        // جلب النتائج كمصفوفة
        $statuses = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // إرجاع النتائج كـ JSON
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $statuses]);
    } catch (PDOException $e) {
        // إرجاع رسالة الخطأ
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء جلب قيم حالة الطلب: ' . $e->getMessage()]);
    }
} 