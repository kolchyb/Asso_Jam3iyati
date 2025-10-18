<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ وثيقة جديدة
 * 
 * @param string $documentName اسم الوثيقة
 * @param array $documentFile ملف الوثيقة
 * @return array النتيجة مع الرسالة
 */
function saveDocument($documentName, $documentFile) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من الملف
        if ($documentFile['error'] !== UPLOAD_ERR_OK) {
            return [
                'status' => 'error',
                'message' => 'خطأ في تحميل الملف: ' . getUploadErrorMessage($documentFile['error'])
            ];
        }
        
        // التحقق من نوع الملف
        $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $fileType = mime_content_type($documentFile['tmp_name']);
        
        if (!in_array($fileType, $allowedTypes)) {
            return [
                'status' => 'error',
                'message' => 'نوع الملف غير مسموح به. يُسمح فقط بملفات PDF و Word.'
            ];
        }
        
        // إنشاء اسم فريد للملف
        $extension = pathinfo($documentFile['name'], PATHINFO_EXTENSION);
        $fileName = 'doc_' . $associationId . '_' . time() . '.' . $extension;
        $uploadDir = 'uploads/documents/';
        
        // التأكد من وجود المجلد
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $uploadPath = $uploadDir . $fileName;
        
        // نقل الملف المؤقت إلى المجلد النهائي
        if (move_uploaded_file($documentFile['tmp_name'], $uploadPath)) {
            // حفظ معلومات الوثيقة في قاعدة البيانات
            $sql = "INSERT INTO documents (association_id, document_name, file_path) 
                    VALUES (:association_id, :document_name, :file_path)";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                'association_id' => $associationId,
                'document_name' => $documentName,
                'file_path' => $uploadPath
            ]);
            
            if ($result) {
                return [
                    'status' => 'success',
                    'message' => 'تم حفظ الوثيقة بنجاح',
                    'id' => $pdo->lastInsertId(),
                    'document' => [
                        'id' => $pdo->lastInsertId(),
                        'document_name' => $documentName,
                        'file_path' => $uploadPath,
                        'upload_date' => date('Y-m-d H:i:s')
                    ]
                ];
            } else {
                // إذا فشل إدخال البيانات، قم بحذف الملف المرفوع
                unlink($uploadPath);
                
                return [
                    'status' => 'error',
                    'message' => 'حدث خطأ أثناء حفظ معلومات الوثيقة'
                ];
            }
        } else {
            return [
                'status' => 'error',
                'message' => 'فشل في تحميل الملف'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على وثائق الجمعية
 * 
 * @return array قائمة الوثائق
 */
function getDocuments() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // جلب الوثائق
        $sql = "SELECT id, document_name, file_path, upload_date, created_at 
                FROM documents 
                WHERE association_id = :association_id 
                ORDER BY upload_date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => $documents
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على معلومات وثيقة محددة
 * 
 * @param int $documentId معرف الوثيقة
 * @return array معلومات الوثيقة
 */
function getDocument($documentId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // جلب معلومات الوثيقة
        $sql = "SELECT id, document_name, file_path, upload_date, created_at 
                FROM documents 
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $documentId,
            'association_id' => $associationId
        ]);
        
        $document = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($document) {
            return [
                'status' => 'success',
                'data' => $document
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'الوثيقة غير موجودة'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة لتحديث معلومات وثيقة
 * 
 * @param int $documentId معرف الوثيقة
 * @param string $documentName اسم الوثيقة الجديد
 * @param array|null $documentFile ملف الوثيقة الجديد (اختياري)
 * @return array النتيجة مع الرسالة
 */
function updateDocument($documentId, $documentName, $documentFile = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود الوثيقة وأنها تنتمي للجمعية الحالية
        $checkSql = "SELECT id, file_path FROM documents WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $documentId,
            'association_id' => $associationId
        ]);
        
        $existingDocument = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$existingDocument) {
            return [
                'status' => 'error',
                'message' => 'الوثيقة غير موجودة أو غير مصرح بتعديلها'
            ];
        }
        
        // تحديث مسار الملف إذا تم تحميل ملف جديد
        $filePath = $existingDocument['file_path'];
        
        if ($documentFile && $documentFile['error'] === UPLOAD_ERR_OK) {
            // التحقق من نوع الملف
            $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            $fileType = mime_content_type($documentFile['tmp_name']);
            
            if (!in_array($fileType, $allowedTypes)) {
                return [
                    'status' => 'error',
                    'message' => 'نوع الملف غير مسموح به. يُسمح فقط بملفات PDF و Word.'
                ];
            }
            
            // إنشاء اسم فريد للملف
            $extension = pathinfo($documentFile['name'], PATHINFO_EXTENSION);
            $fileName = 'doc_' . $associationId . '_' . time() . '.' . $extension;
            $uploadDir = 'uploads/documents/';
            
            // التأكد من وجود المجلد
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $newFilePath = $uploadDir . $fileName;
            
            // نقل الملف المؤقت إلى المجلد النهائي
            if (move_uploaded_file($documentFile['tmp_name'], $newFilePath)) {
                // حذف الملف القديم
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                
                $filePath = $newFilePath;
            } else {
                return [
                    'status' => 'error',
                    'message' => 'فشل في تحميل الملف الجديد'
                ];
            }
        }
        
        // تحديث معلومات الوثيقة في قاعدة البيانات
        $sql = "UPDATE documents 
                SET document_name = :document_name, 
                    file_path = :file_path,
                    updated_at = CURRENT_TIMESTAMP 
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'document_name' => $documentName,
            'file_path' => $filePath,
            'id' => $documentId,
            'association_id' => $associationId
        ]);
        
        if ($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث الوثيقة بنجاح',
                'document' => [
                    'id' => $documentId,
                    'document_name' => $documentName,
                    'file_path' => $filePath,
                    'upload_date' => date('Y-m-d H:i:s')
                ]
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث الوثيقة'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة لحذف وثيقة
 * 
 * @param int $documentId معرف الوثيقة
 * @return array النتيجة مع الرسالة
 */
function deleteDocument($documentId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود الوثيقة وأنها تنتمي للجمعية الحالية
        $checkSql = "SELECT id, file_path FROM documents WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $documentId,
            'association_id' => $associationId
        ]);
        
        $existingDocument = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$existingDocument) {
            return [
                'status' => 'error',
                'message' => 'الوثيقة غير موجودة أو غير مصرح بحذفها'
            ];
        }
        
        // حذف الوثيقة من قاعدة البيانات
        $sql = "DELETE FROM documents WHERE id = :id AND association_id = :association_id";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $documentId,
            'association_id' => $associationId
        ]);
        
        if ($result) {
            // حذف ملف الوثيقة
            $filePath = $existingDocument['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            return [
                'status' => 'success',
                'message' => 'تم حذف الوثيقة بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف الوثيقة'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة مساعدة للحصول على رسالة خطأ التحميل
 * 
 * @param int $errorCode رمز الخطأ
 * @return string رسالة الخطأ
 */
function getUploadErrorMessage($errorCode) {
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
            return 'حجم الملف يتجاوز الحد المسموح به في php.ini';
        case UPLOAD_ERR_FORM_SIZE:
            return 'حجم الملف يتجاوز الحد المسموح به في النموذج';
        case UPLOAD_ERR_PARTIAL:
            return 'تم تحميل جزء من الملف فقط';
        case UPLOAD_ERR_NO_FILE:
            return 'لم يتم تحميل أي ملف';
        case UPLOAD_ERR_NO_TMP_DIR:
            return 'المجلد المؤقت مفقود';
        case UPLOAD_ERR_CANT_WRITE:
            return 'فشل في كتابة الملف على القرص';
        case UPLOAD_ERR_EXTENSION:
            return 'توقف التحميل بسبب امتداد PHP';
        default:
            return 'خطأ غير معروف';
    }
}
?> 