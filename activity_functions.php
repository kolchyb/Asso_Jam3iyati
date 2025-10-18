<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ نشاط جديد
 * 
 * @param array $data بيانات النشاط
 * @return array النتيجة مع الرسالة
 */
function saveActivity($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استخراج معرف الفترة الانتدابية
        $electionPeriodId = $data['electionPeriod'];
        
        // تحضير استعلام إضافة النشاط
        $sql = "INSERT INTO activities_list (
                association_id, activity_name, activity_subject, location,
                activity_date, start_time, end_time, attendance_count,
                election_period_id, activity_supervisor, activity_field
            ) VALUES (
                :association_id, :activity_name, :activity_subject, :location,
                :activity_date, :start_time, :end_time, :attendance_count,
                :election_period_id, :activity_supervisor, :activity_field
            )";
        
        $stmt = $pdo->prepare($sql);
        
        // معالجة المسؤولين عن النشاط (إذا كان هناك أكثر من مسؤول)
        $activitySupervisor = is_array($data['activityResponsible']) 
            ? implode(', ', $data['activityResponsible']) 
            : $data['activityResponsible'];
            
        $result = $stmt->execute([
            'association_id' => $associationId,
            'activity_name' => $data['activityName'],
            'activity_subject' => $data['activityTopic'],
            'location' => $data['activityLocation'],
            'activity_date' => $data['activityDate'],
            'start_time' => $data['startTime'],
            'end_time' => $data['endTime'],
            'attendance_count' => $data['attendeesCount'],
            'election_period_id' => $electionPeriodId,
            'activity_supervisor' => $activitySupervisor,
            'activity_field' => $data['activityField']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة النشاط بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة النشاط'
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
 * دالة للحصول على قائمة الأنشطة
 * 
 * @param int|null $electionPeriodId معرّف الفترة الانتدابية (اختياري)
 * @return array قائمة الأنشطة
 */
function getActivities($electionPeriodId = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT a.activity_id, a.activity_name, a.activity_subject, a.location, 
                a.activity_date, a.start_time, a.end_time, a.attendance_count, 
                e.period_display, a.activity_supervisor, a.activity_field, 
                a.created_at, a.updated_at
                FROM activities_list a
                LEFT JOIN election_periods e ON a.election_period_id = e.id
                WHERE a.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($electionPeriodId) {
            $sql .= " AND a.election_period_id = :election_period_id";
            $params['election_period_id'] = $electionPeriodId;
        }
        
        // ترتيب النتائج حسب التاريخ تنازلياً
        $sql .= " ORDER BY a.activity_date DESC, a.start_time DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إضافة رقم تسلسلي للأنشطة
        $indexedActivities = [];
        $counter = 1;
        
        foreach ($activities as $activity) {
            // تنسيق التاريخ إلى الصيغة العربية
            $activity['formatted_date'] = date('Y/m/d', strtotime($activity['activity_date']));
            // تنسيق الوقت
            $activity['formatted_start_time'] = date('H:i', strtotime($activity['start_time']));
            $activity['formatted_end_time'] = date('H:i', strtotime($activity['end_time']));
            
            $activity['row_number'] = $counter++;
            $indexedActivities[] = $activity;
        }
        
        return [
            'status' => 'success',
            'data' => $indexedActivities
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على بيانات نشاط محدد
 * 
 * @param int $activityId معرف النشاط
 * @return array بيانات النشاط
 */
function getActivityById($activityId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT a.activity_id, a.activity_name, a.activity_subject, a.location, 
                a.activity_date, a.start_time, a.end_time, a.attendance_count, 
                a.election_period_id, e.period_display, a.activity_supervisor, 
                a.activity_field, a.created_at, a.updated_at
                FROM activities_list a
                LEFT JOIN election_periods e ON a.election_period_id = e.id
                WHERE a.activity_id = :activity_id AND a.association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'activity_id' => $activityId,
            'association_id' => $associationId
        ]);
        
        $activity = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($activity) {
            // تنسيق البيانات
            $activity['formatted_date'] = date('Y-m-d', strtotime($activity['activity_date']));
            $activity['formatted_start_time'] = date('H:i', strtotime($activity['start_time']));
            $activity['formatted_end_time'] = date('H:i', strtotime($activity['end_time']));
            
            return [
                'status' => 'success',
                'data' => $activity
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على النشاط'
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
 * دالة لتحديث بيانات نشاط
 * 
 * @param int $activityId معرف النشاط
 * @param array $data بيانات النشاط المحدثة
 * @return array نتيجة التحديث
 */
function updateActivity($activityId, $data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود النشاط
        $checkSql = "SELECT activity_id FROM activities_list 
                    WHERE activity_id = :activity_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'activity_id' => $activityId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على النشاط'
            ];
        }
        
        // معالجة المسؤولين عن النشاط (إذا كان هناك أكثر من مسؤول)
        $activitySupervisor = is_array($data['activityResponsible']) 
            ? implode(', ', $data['activityResponsible']) 
            : $data['activityResponsible'];
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE activities_list SET 
                activity_name = :activity_name,
                activity_subject = :activity_subject,
                location = :location,
                activity_date = :activity_date,
                start_time = :start_time,
                end_time = :end_time,
                attendance_count = :attendance_count,
                election_period_id = :election_period_id,
                activity_supervisor = :activity_supervisor,
                activity_field = :activity_field
                WHERE activity_id = :activity_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'activity_name' => $data['activityName'],
            'activity_subject' => $data['activityTopic'],
            'location' => $data['activityLocation'],
            'activity_date' => $data['activityDate'],
            'start_time' => $data['startTime'],
            'end_time' => $data['endTime'],
            'attendance_count' => $data['attendeesCount'],
            'election_period_id' => $data['electionPeriod'],
            'activity_supervisor' => $activitySupervisor,
            'activity_field' => $data['activityField'],
            'activity_id' => $activityId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث النشاط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث النشاط'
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
 * دالة لحذف نشاط
 * 
 * @param int $activityId معرف النشاط
 * @return array نتيجة الحذف
 */
function deleteActivity($activityId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام حذف النشاط
        $sql = "DELETE FROM activities_list 
                WHERE activity_id = :activity_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'activity_id' => $activityId,
            'association_id' => $associationId
        ]);
        
        if($result && $stmt->rowCount() > 0) {
            return [
                'status' => 'success',
                'message' => 'تم حذف النشاط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على النشاط أو حدث خطأ أثناء الحذف'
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
function getElectionPeriods() {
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
 * دالة للحصول على قائمة المنخرطين للاختيار منهم كمسؤولين عن النشاط
 * 
 * @return array قائمة المنخرطين
 */
function getMembersForActivity() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // جلب المنخرطين النشطين فقط
        $sql = "SELECT id, full_name 
                FROM members 
                WHERE association_id = :association_id 
                AND membership_status = 'نشط'
                ORDER BY full_name ASC";
        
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
 * دالة لإحصاء عدد الأنشطة حسب الفترة الانتدابية
 * 
 * @param int|null $electionPeriodId معرف الفترة الانتدابية (اختياري)
 * @return array إحصائيات الأنشطة
 */
function getActivitiesStatistics($electionPeriodId = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير الاستعلام
        $sql = "SELECT COUNT(*) as total_count, 
                       activity_field, 
                       COUNT(*) * 100.0 / (SELECT COUNT(*) FROM activities_list WHERE association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($electionPeriodId) {
            $sql .= " AND election_period_id = :election_period_id";
            $params['election_period_id'] = $electionPeriodId;
        }
        
        $sql .= ") as percentage
                FROM activities_list 
                WHERE association_id = :association_id";
        
        // تكرار شرط الفترة الانتدابية
        if ($electionPeriodId) {
            $sql .= " AND election_period_id = :election_period_id";
        }
        
        $sql .= " GROUP BY activity_field
                  ORDER BY total_count DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        // إجمالي عدد الأنشطة
        $countSql = "SELECT COUNT(*) as total FROM activities_list WHERE association_id = :association_id";
        $countParams = ['association_id' => $associationId];
        
        if ($electionPeriodId) {
            $countSql .= " AND election_period_id = :election_period_id";
            $countParams['election_period_id'] = $electionPeriodId;
        }
        
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($countParams);
        $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return [
            'status' => 'success',
            'data' => [
                'statistics' => $stmt->fetchAll(PDO::FETCH_ASSOC),
                'total' => $totalCount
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