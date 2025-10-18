<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لإضافة أو تحديث أهداف وتقديم الجمعية
 * 
 * @param array $data بيانات الأهداف والتقديم
 * @return array النتيجة مع الرسالة
 */
function saveObjectifs($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق ما إذا كانت المعلومات موجودة بالفعل
        $checkSql = "SELECT id FROM objectifs WHERE association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute(['association_id' => $associationId]);
        $existingInfo = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingInfo) {
            // تحديث المعلومات الموجودة
            $sql = "UPDATE objectifs SET 
                    introduction = :introduction,
                    objectives = :objectives,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE association_id = :association_id";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                'introduction' => $data['introduction'],
                'objectives' => $data['objectives'],
                'association_id' => $associationId
            ]);
            
            if ($result) {
                return [
                    'status' => 'success',
                    'message' => 'تم تحديث أهداف وتقديم الجمعية بنجاح'
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'حدث خطأ أثناء تحديث أهداف وتقديم الجمعية'
                ];
            }
        } else {
            // إضافة معلومات جديدة
            $sql = "INSERT INTO objectifs (
                    association_id, introduction, objectives
                ) VALUES (
                    :association_id, :introduction, :objectives
                )";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                'association_id' => $associationId,
                'introduction' => $data['introduction'],
                'objectives' => $data['objectives']
            ]);
            
            if ($result) {
                return [
                    'status' => 'success',
                    'message' => 'تم إضافة أهداف وتقديم الجمعية بنجاح',
                    'id' => $pdo->lastInsertId()
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'حدث خطأ أثناء إضافة أهداف وتقديم الجمعية'
                ];
            }
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على أهداف وتقديم الجمعية
 * 
 * @return array أهداف وتقديم الجمعية
 */
function getObjectifs() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT id, association_id, introduction, objectives, created_at, updated_at
                FROM objectifs
                WHERE association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $objectifsInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($objectifsInfo) {
            return [
                'status' => 'success',
                'data' => $objectifsInfo
            ];
        } else {
            // إذا لم تكن هناك معلومات، قم بإرجاع قيم افتراضية
            return [
                'status' => 'not_found',
                'data' => [
                    'introduction' => 'تأسست الجمعية لخدمة المجتمع المحلي وتحقيق التنمية المستدامة من خلال العمل التطوعي والمبادرات المجتمعية.',
                    'objectives' => 'تقديم المساعدات الاجتماعية للفئات المحتاجة / تنظيم أنشطة ثقافية وتعليمية / دعم المبادرات المحلية للشباب / تعزيز قيم التطوع والعمل الاجتماعي / المساهمة في التنمية المحلية المستدامة'
                ]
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
 * دالة لحذف أهداف وتقديم الجمعية
 * 
 * @param int $id معرف السجل
 * @return array نتيجة الحذف
 */
function deleteObjectifs($id) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من أن السجل ينتمي للجمعية الحالية
        $checkSql = "SELECT id FROM objectifs WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'غير مسموح بحذف هذا السجل'
            ];
        }
        
        // حذف السجل
        $sql = "DELETE FROM objectifs WHERE id = :id AND association_id = :association_id";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        if ($result) {
            return [
                'status' => 'success',
                'message' => 'تم حذف المعلومات بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف المعلومات'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}
?> 