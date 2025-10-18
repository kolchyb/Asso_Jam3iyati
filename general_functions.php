<?php
// بدء جلسة إذا لم تكن بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لإضافة جمع عام جديد
 * 
 * @param array $data بيانات الجمع العام
 * @return array نتيجة العملية
 */
function saveGeneralAssembly($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // إعداد استعلام SQL للإدخال
        $sql = "INSERT INTO general_assemblies (association_id, assembly_type, assembly_date, assembly_location, assembly_subject) 
                VALUES (:association_id, :assembly_type, :assembly_date, :assembly_location, :assembly_subject)";
        
        // إعداد وتنفيذ الاستعلام
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'association_id' => $associationId,
            'assembly_type' => $data['assembly_type'],
            'assembly_date' => $data['assembly_date'],
            'assembly_location' => $data['assembly_location'],
            'assembly_subject' => $data['assembly_subject']
        ]);
        
        // إرجاع نتيجة نجاح
        return [
            'status' => 'success',
            'message' => 'تم حفظ بيانات الجمع العام بنجاح',
            'id' => $pdo->lastInsertId()
        ];
    } catch (PDOException $e) {
        // إرجاع رسالة خطأ
        return [
            'status' => 'error',
            'message' => 'خطأ في حفظ بيانات الجمع العام: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة لتحميل جميع الجموع العامة للجمعية
 * 
 * @return array قائمة الجموع العامة
 */
function loadGeneralAssemblies() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // إعداد استعلام SQL للحصول على البيانات
        $sql = "SELECT * FROM general_assemblies 
                WHERE association_id = :association_id 
                ORDER BY assembly_date DESC";
        
        // إعداد وتنفيذ الاستعلام
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        // جلب جميع النتائج
        $assemblies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إرجاع البيانات
        return [
            'status' => 'success',
            'data' => $assemblies
        ];
    } catch (PDOException $e) {
        // إرجاع رسالة خطأ
        return [
            'status' => 'error',
            'message' => 'خطأ في تحميل بيانات الجموع العامة: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على بيانات جمع عام محدد
 * 
 * @param int $id معرف الجمع العام
 * @return array بيانات الجمع العام
 */
function getGeneralAssembly($id) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // إعداد استعلام SQL للحصول على البيانات
        $sql = "SELECT * FROM general_assemblies 
                WHERE id = :id AND association_id = :association_id";
        
        // إعداد وتنفيذ الاستعلام
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        // جلب النتيجة
        $assembly = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($assembly) {
            // إرجاع البيانات
            return [
                'status' => 'success',
                'data' => $assembly
            ];
        } else {
            // إرجاع رسالة خطأ إذا لم يتم العثور على البيانات
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على بيانات الجمع العام'
            ];
        }
    } catch (PDOException $e) {
        // إرجاع رسالة خطأ
        return [
            'status' => 'error',
            'message' => 'خطأ في جلب بيانات الجمع العام: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة لتحديث بيانات جمع عام
 * 
 * @param array $data بيانات الجمع العام المحدثة
 * @return array نتيجة العملية
 */
function updateGeneralAssembly($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // إعداد استعلام SQL للتحديث
        $sql = "UPDATE general_assemblies 
                SET assembly_type = :assembly_type, 
                    assembly_date = :assembly_date, 
                    assembly_location = :assembly_location, 
                    assembly_subject = :assembly_subject 
                WHERE id = :id AND association_id = :association_id";
        
        // إعداد وتنفيذ الاستعلام
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'assembly_type' => $data['assembly_type'],
            'assembly_date' => $data['assembly_date'],
            'assembly_location' => $data['assembly_location'],
            'assembly_subject' => $data['assembly_subject'],
            'id' => $data['id'],
            'association_id' => $associationId
        ]);
        
        if ($result && $stmt->rowCount() > 0) {
            // إرجاع نتيجة نجاح
            return [
                'status' => 'success',
                'message' => 'تم تحديث بيانات الجمع العام بنجاح'
            ];
        } else {
            // إرجاع رسالة إذا لم يتم التحديث
            return [
                'status' => 'warning',
                'message' => 'لم يتم إجراء أي تغييرات على بيانات الجمع العام'
            ];
        }
    } catch (PDOException $e) {
        // إرجاع رسالة خطأ
        return [
            'status' => 'error',
            'message' => 'خطأ في تحديث بيانات الجمع العام: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة لحذف جمع عام
 * 
 * @param int $id معرف الجمع العام المراد حذفه
 * @return array نتيجة العملية
 */
function deleteGeneralAssembly($id) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // إعداد استعلام SQL للحذف
        $sql = "DELETE FROM general_assemblies 
                WHERE id = :id AND association_id = :association_id";
        
        // إعداد وتنفيذ الاستعلام
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        if ($stmt->rowCount() > 0) {
            // إرجاع نتيجة نجاح
            return [
                'status' => 'success',
                'message' => 'تم حذف الجمع العام بنجاح'
            ];
        } else {
            // إرجاع رسالة إذا لم يتم الحذف
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على الجمع العام المطلوب حذفه'
            ];
        }
    } catch (PDOException $e) {
        // إرجاع رسالة خطأ
        return [
            'status' => 'error',
            'message' => 'خطأ في حذف الجمع العام: ' . $e->getMessage()
        ];
    }
} 