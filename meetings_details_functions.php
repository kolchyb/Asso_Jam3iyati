<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ تفاصيل اجتماع جديد
 * 
 * @param array $data بيانات تفاصيل الاجتماع
 * @return array النتيجة مع الرسالة
 */
function saveMeetingDetails($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود الاجتماع وأنه ينتمي للجمعية الحالية
        $checkSql = "SELECT m.id FROM meetings m 
                    WHERE m.id = :meeting_id AND m.association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'meeting_id' => $data['meetingId'],
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'الاجتماع غير موجود أو لا ينتمي للجمعية الحالية'
            ];
        }
        
        // التحقق من عدم وجود تفاصيل مسجلة بالفعل لهذا الاجتماع
        $existsSql = "SELECT id FROM meeting_details WHERE meeting_id = :meeting_id";
        $existsStmt = $pdo->prepare($existsSql);
        $existsStmt->execute(['meeting_id' => $data['meetingId']]);
        
        if ($existsStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'يوجد بالفعل تفاصيل مسجلة لهذا الاجتماع'
            ];
        }
        
        // تحضير استعلام إضافة تفاصيل الاجتماع
        $sql = "INSERT INTO meeting_details (
                meeting_id, meeting_title, meeting_type, target_group,
                agenda, agenda_study, meeting_objectives,
                attendees_list, guests_list, decisions_recommendations
            ) VALUES (
                :meeting_id, :meeting_title, :meeting_type, :target_group,
                :agenda, :agenda_study, :meeting_objectives,
                :attendees_list, :guests_list, :decisions_recommendations
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'meeting_id' => $data['meetingId'],
            'meeting_title' => $data['meetingTitle'],
            'meeting_type' => $data['meetingType'],
            'target_group' => $data['targetGroup'],
            'agenda' => $data['agenda'],
            'agenda_study' => $data['agendaStudy'],
            'meeting_objectives' => $data['meetingObjectives'],
            'attendees_list' => $data['attendeesList'],
            'guests_list' => $data['guestsList'] ?? '',
            'decisions_recommendations' => $data['decisionsRecommendations']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة تفاصيل الاجتماع بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة تفاصيل الاجتماع'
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
 * دالة للحصول على قائمة تفاصيل الاجتماعات
 * 
 * @param int|null $meetingId معرّف الاجتماع (اختياري)
 * @return array قائمة تفاصيل الاجتماعات
 */
function getMeetingsDetails($meetingId = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT md.id, md.meeting_id, md.meeting_title, md.meeting_type, md.target_group, 
                md.agenda, md.agenda_study, md.meeting_objectives, md.attendees_list, 
                md.guests_list, md.decisions_recommendations, md.created_at, md.updated_at
                FROM meeting_details md
                JOIN meetings m ON md.meeting_id = m.id
                WHERE m.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للاجتماع إذا تم تمريره
        if ($meetingId) {
            $sql .= " AND md.meeting_id = :meeting_id";
            $params['meeting_id'] = $meetingId;
        }
        
        // ترتيب النتائج حسب تاريخ الإضافة تنازلياً
        $sql .= " ORDER BY md.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $meetingsDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إضافة رقم تسلسلي للنتائج
        $indexedMeetingsDetails = [];
        $counter = 1;
        
        foreach ($meetingsDetails as $details) {
            $details['row_number'] = $counter++;
            $indexedMeetingsDetails[] = $details;
        }
        
        return [
            'status' => 'success',
            'data' => $indexedMeetingsDetails
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على تفاصيل اجتماع محدد
 * 
 * @param int $detailsId معرف تفاصيل الاجتماع
 * @return array بيانات تفاصيل الاجتماع
 */
function getMeetingDetailsById($detailsId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT md.id, md.meeting_id, md.meeting_title, md.meeting_type, md.target_group, 
                md.agenda, md.agenda_study, md.meeting_objectives, md.attendees_list, 
                md.guests_list, md.decisions_recommendations, md.created_at, md.updated_at
                FROM meeting_details md
                JOIN meetings m ON md.meeting_id = m.id
                WHERE md.id = :details_id AND m.association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'details_id' => $detailsId,
            'association_id' => $associationId
        ]);
        
        $details = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($details) {
            return [
                'status' => 'success',
                'data' => $details
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على تفاصيل الاجتماع'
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
 * دالة لتحديث تفاصيل اجتماع
 * 
 * @param int $detailsId معرف تفاصيل الاجتماع
 * @param array $data بيانات تفاصيل الاجتماع المحدثة
 * @return array نتيجة التحديث
 */
function updateMeetingDetails($detailsId, $data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود تفاصيل الاجتماع وأنها تنتمي للجمعية الحالية
        $checkSql = "SELECT md.id 
                     FROM meeting_details md
                     JOIN meetings m ON md.meeting_id = m.id
                     WHERE md.id = :details_id AND m.association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'details_id' => $detailsId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على تفاصيل الاجتماع'
            ];
        }
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE meeting_details SET 
                meeting_title = :meeting_title,
                meeting_type = :meeting_type,
                target_group = :target_group,
                agenda = :agenda,
                agenda_study = :agenda_study,
                meeting_objectives = :meeting_objectives,
                attendees_list = :attendees_list,
                guests_list = :guests_list,
                decisions_recommendations = :decisions_recommendations
                WHERE id = :details_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'meeting_title' => $data['meetingTitle'],
            'meeting_type' => $data['meetingType'],
            'target_group' => $data['targetGroup'],
            'agenda' => $data['agenda'],
            'agenda_study' => $data['agendaStudy'],
            'meeting_objectives' => $data['meetingObjectives'],
            'attendees_list' => $data['attendeesList'],
            'guests_list' => $data['guestsList'] ?? '',
            'decisions_recommendations' => $data['decisionsRecommendations'],
            'details_id' => $detailsId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث تفاصيل الاجتماع بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث تفاصيل الاجتماع'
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
 * دالة لحذف تفاصيل اجتماع
 * 
 * @param int $detailsId معرف تفاصيل الاجتماع
 * @return array نتيجة الحذف
 */
function deleteMeetingDetails($detailsId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود تفاصيل الاجتماع وأنها تنتمي للجمعية الحالية
        $checkSql = "SELECT md.id 
                     FROM meeting_details md
                     JOIN meetings m ON md.meeting_id = m.id
                     WHERE md.id = :details_id AND m.association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'details_id' => $detailsId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على تفاصيل الاجتماع'
            ];
        }
        
        // تحضير استعلام حذف التفاصيل
        $sql = "DELETE FROM meeting_details WHERE id = :details_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'details_id' => $detailsId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم حذف تفاصيل الاجتماع بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف تفاصيل الاجتماع'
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
 * دالة للحصول على قائمة الاجتماعات للاختيار منها
 * 
 * @return array قائمة الاجتماعات
 */
function getMeetingsForSelection() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استعلام للحصول على الاجتماعات التي ليس لها تفاصيل مسجلة بعد
        $sql = "SELECT m.id, CONCAT(m.title, ' (', DATE_FORMAT(m.meeting_date, '%Y-%m-%d'), ')') AS meeting_display
                FROM meetings m
                LEFT JOIN meeting_details md ON m.id = md.meeting_id
                WHERE m.association_id = :association_id AND md.id IS NULL
                ORDER BY m.meeting_date DESC";
        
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