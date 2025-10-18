<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ تفاصيل نشاط جديد
 * 
 * @param array $data بيانات تفاصيل النشاط
 * @return array النتيجة مع الرسالة
 */
function saveActivityDetails($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استخراج معرف الفترة الانتدابية
        $electionPeriodId = $data['electionPeriod'];
        
        // تحضير استعلام إضافة تفاصيل النشاط
        $sql = "INSERT INTO activity_details (
                association_id, activity_name, activity_goals, activity_description,
                target_group, members_list, guests_list, partners, election_period_id
            ) VALUES (
                :association_id, :activity_name, :activity_goals, :activity_description,
                :target_group, :members_list, :guests_list, :partners, :election_period_id
            )";
        
        $stmt = $pdo->prepare($sql);
        
        $result = $stmt->execute([
            'association_id' => $associationId,
            'activity_name' => $data['activityName'],
            'activity_goals' => $data['activityGoals'],
            'activity_description' => $data['activityDescription'],
            'target_group' => $data['targetGroup'],
            'members_list' => $data['membersList'],
            'guests_list' => $data['guestsList'],
            'partners' => $data['partners'],
            'election_period_id' => $electionPeriodId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة تفاصيل النشاط بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة تفاصيل النشاط'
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
 * دالة للحصول على قائمة تفاصيل الأنشطة
 * 
 * @param int|null $electionPeriodId معرّف الفترة الانتدابية (اختياري)
 * @return array قائمة تفاصيل الأنشطة
 */
function getActivityDetails($electionPeriodId = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT a.id, a.activity_name, a.activity_goals, a.activity_description, 
                a.target_group, a.members_list, a.guests_list, a.partners, 
                e.period_display, a.created_at, a.updated_at
                FROM activity_details a
                LEFT JOIN election_periods e ON a.election_period_id = e.id
                WHERE a.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($electionPeriodId) {
            $sql .= " AND a.election_period_id = :election_period_id";
            $params['election_period_id'] = $electionPeriodId;
        }
        
        // ترتيب النتائج حسب تاريخ الإنشاء تنازلياً
        $sql .= " ORDER BY a.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $activityDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => $activityDetails
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على بيانات تفاصيل نشاط محدد
 * 
 * @param int $activityId معرف النشاط
 * @return array بيانات تفاصيل النشاط
 */
function getActivityDetailsById($activityId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT a.id, a.activity_name, a.activity_goals, a.activity_description, 
                a.target_group, a.members_list, a.guests_list, a.partners, 
                a.election_period_id, e.period_display, a.created_at, a.updated_at
                FROM activity_details a
                LEFT JOIN election_periods e ON a.election_period_id = e.id
                WHERE a.id = :activity_id AND a.association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'activity_id' => $activityId,
            'association_id' => $associationId
        ]);
        
        $activityDetails = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($activityDetails) {
            return [
                'status' => 'success',
                'data' => $activityDetails
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على تفاصيل النشاط'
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
 * دالة لتحديث بيانات تفاصيل نشاط
 * 
 * @param int $activityId معرف النشاط
 * @param array $data بيانات تفاصيل النشاط المحدثة
 * @return array نتيجة التحديث
 */
function updateActivityDetails($activityId, $data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود تفاصيل النشاط
        $checkSql = "SELECT id FROM activity_details 
                    WHERE id = :activity_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'activity_id' => $activityId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على تفاصيل النشاط'
            ];
        }
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE activity_details SET 
                activity_name = :activity_name,
                activity_goals = :activity_goals,
                activity_description = :activity_description,
                target_group = :target_group,
                members_list = :members_list,
                guests_list = :guests_list,
                partners = :partners,
                election_period_id = :election_period_id
                WHERE id = :activity_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'activity_name' => $data['activityName'],
            'activity_goals' => $data['activityGoals'],
            'activity_description' => $data['activityDescription'],
            'target_group' => $data['targetGroup'],
            'members_list' => $data['membersList'],
            'guests_list' => $data['guestsList'],
            'partners' => $data['partners'],
            'election_period_id' => $data['electionPeriod'],
            'activity_id' => $activityId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث تفاصيل النشاط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث تفاصيل النشاط'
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
 * دالة لحذف تفاصيل نشاط
 * 
 * @param int $activityId معرف النشاط
 * @return array نتيجة الحذف
 */
function deleteActivityDetails($activityId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام حذف تفاصيل النشاط
        $sql = "DELETE FROM activity_details 
                WHERE id = :activity_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'activity_id' => $activityId,
            'association_id' => $associationId
        ]);
        
        if($result && $stmt->rowCount() > 0) {
            return [
                'status' => 'success',
                'message' => 'تم حذف تفاصيل النشاط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على تفاصيل النشاط أو حدث خطأ أثناء الحذف'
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
 * دالة للحصول على الفترات الانتدابية
 * 
 * @return array قائمة الفترات الانتدابية
 */
function getElectionPeriodsForActivityDetails() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT id, period_display, first_year, second_year 
                FROM election_periods 
                WHERE association_id = :association_id 
                ORDER BY first_year DESC";
        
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

/**
 * دالة لإحصاء عدد تفاصيل الأنشطة حسب الفترة الانتدابية
 * 
 * @param int|null $electionPeriodId معرف الفترة الانتدابية (اختياري)
 * @return array إحصائيات تفاصيل الأنشطة
 */
function getActivityDetailsStatistics($electionPeriodId = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // عدد تفاصيل الأنشطة
        $countSql = "SELECT COUNT(*) as total FROM activity_details WHERE association_id = :association_id";
        $countParams = ['association_id' => $associationId];
        
        if ($electionPeriodId) {
            $countSql .= " AND election_period_id = :election_period_id";
            $countParams['election_period_id'] = $electionPeriodId;
        }
        
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($countParams);
        $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // إحصائيات حسب الفترة الانتدابية
        $periodSql = "SELECT e.period_display, COUNT(*) as count
                     FROM activity_details a
                     JOIN election_periods e ON a.election_period_id = e.id
                     WHERE a.association_id = :association_id
                     GROUP BY e.period_display
                     ORDER BY e.first_year DESC";
        
        $periodStmt = $pdo->prepare($periodSql);
        $periodStmt->execute([
            'association_id' => $associationId
        ]);
        $periodStats = $periodStmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => [
                'total' => $totalCount,
                'by_period' => $periodStats
            ]
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}
?> 