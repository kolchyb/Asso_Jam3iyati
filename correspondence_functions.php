<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ مراسلة جديدة
 * 
 * @param array $data بيانات المراسلة
 * @return array النتيجة مع الرسالة
 */
function saveCorrespondence($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام إضافة المراسلة
        $sql = "INSERT INTO correspondence (
                association_id, correspondence_type, subject,
                sender, recipient, location, correspondence_date, 
                election_period_id, details, attachments
            ) VALUES (
                :association_id, :correspondence_type, :subject,
                :sender, :recipient, :location, :correspondence_date, 
                :election_period_id, :details, :attachments
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'correspondence_type' => $data['correspondenceType'],
            'subject' => $data['subject'],
            'sender' => $data['sender'],
            'recipient' => $data['recipient'],
            'location' => $data['location'] ?? '',
            'correspondence_date' => $data['date'],
            'election_period_id' => $data['electionPeriodId'],
            'details' => $data['details'] ?? '',
            'attachments' => $data['attachments'] ?? ''
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة المراسلة بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة المراسلة'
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
 * دالة للحصول على قائمة المراسلات
 * 
 * @param int|null $period_id معرّف الفترة الانتدابية (اختياري)
 * @return array قائمة المراسلات
 */
function getCorrespondences($period_id = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT c.id, c.association_id, c.correspondence_type, c.subject, 
                c.sender, c.recipient, c.location, c.correspondence_date, 
                c.election_period_id, c.details, c.attachments,
                c.created_at, c.updated_at, ep.period_display
                FROM correspondence c
                JOIN election_periods ep ON c.election_period_id = ep.id
                WHERE c.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($period_id) {
            $sql .= " AND c.election_period_id = :period_id";
            $params['period_id'] = $period_id;
        }
        
        // ترتيب النتائج حسب تاريخ المراسلة تنازلياً
        $sql .= " ORDER BY c.correspondence_date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $correspondences = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إضافة رقم تسلسلي للنتائج
        $indexedCorrespondences = [];
        $counter = 1;
        
        foreach ($correspondences as $correspondence) {
            $correspondence['row_number'] = $counter++;
            $indexedCorrespondences[] = $correspondence;
        }
        
        return [
            'status' => 'success',
            'data' => $indexedCorrespondences
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على مراسلة محددة
 * 
 * @param int $correspondenceId معرف المراسلة
 * @return array بيانات المراسلة
 */
function getCorrespondenceById($correspondenceId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT c.id, c.association_id, c.correspondence_type, c.subject, 
                c.sender, c.recipient, c.location, c.correspondence_date, 
                c.election_period_id, c.details, c.attachments,
                c.created_at, c.updated_at, ep.period_display
                FROM correspondence c
                JOIN election_periods ep ON c.election_period_id = ep.id
                WHERE c.id = :correspondence_id AND c.association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'correspondence_id' => $correspondenceId,
            'association_id' => $associationId
        ]);
        
        $correspondence = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($correspondence) {
            return [
                'status' => 'success',
                'data' => $correspondence
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المراسلة'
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
 * دالة لتحديث مراسلة
 * 
 * @param int $correspondenceId معرف المراسلة
 * @param array $data بيانات المراسلة المحدثة
 * @return array نتيجة التحديث
 */
function updateCorrespondence($correspondenceId, $data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود المراسلة وأنها تنتمي للجمعية الحالية
        $checkSql = "SELECT id FROM correspondence 
                     WHERE id = :correspondence_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'correspondence_id' => $correspondenceId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المراسلة'
            ];
        }
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE correspondence SET 
                correspondence_type = :correspondence_type,
                subject = :subject,
                sender = :sender,
                recipient = :recipient,
                location = :location,
                correspondence_date = :correspondence_date,
                election_period_id = :election_period_id,
                details = :details,
                attachments = :attachments
                WHERE id = :correspondence_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'correspondence_type' => $data['correspondenceType'],
            'subject' => $data['subject'],
            'sender' => $data['sender'],
            'recipient' => $data['recipient'],
            'location' => $data['location'] ?? '',
            'correspondence_date' => $data['date'],
            'election_period_id' => $data['electionPeriodId'],
            'details' => $data['details'] ?? '',
            'attachments' => $data['attachments'] ?? '',
            'correspondence_id' => $correspondenceId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث المراسلة بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث المراسلة'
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
 * دالة لحذف مراسلة
 * 
 * @param int $correspondenceId معرف المراسلة
 * @return array نتيجة الحذف
 */
function deleteCorrespondence($correspondenceId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود المراسلة وأنها تنتمي للجمعية الحالية
        $checkSql = "SELECT id FROM correspondence 
                     WHERE id = :correspondence_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'correspondence_id' => $correspondenceId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المراسلة'
            ];
        }
        
        // تحضير استعلام حذف المراسلة
        $sql = "DELETE FROM correspondence WHERE id = :correspondence_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'correspondence_id' => $correspondenceId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم حذف المراسلة بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف المراسلة'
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
 * دالة للحصول على قائمة الفترات الانتدابية للاختيار منها
 * 
 * @return array قائمة الفترات الانتدابية
 */
function getElectionPeriodsForSelection() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استعلام للحصول على الفترات الانتدابية
        $sql = "SELECT id, period_display
                FROM election_periods
                WHERE association_id = :association_id
                ORDER BY created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'association_id' => $associationId
        ]);
        
        return [
            'status' => 'success',
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}
?> 